<?php

namespace App\Http\Controllers\Perusahaan;

use App\Http\Controllers\Controller;
use App\Models\Lamaran;
use App\Models\LamaranStatusHistory;
use App\Models\Lowongan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\StatusLamaranUpdatedMail;


class KandidatController extends Controller
{
    private const ALLOWED_STATUS = ['submitted', 'review', 'interview', 'accepted', 'rejected'];

    /**
     * Menampilkan semua kandidat dari semua lowongan milik perusahaan login.
     */
    public function indexAll(Request $request)
    {
        $user = $request->user();

        // pastikan perusahaan ada
        if (!$user->perusahaan) {
            abort(403, 'Akun ini belum memiliki data perusahaan.');
        }

        $perusahaanId = $user->perusahaan->id;

        $q = Lamaran::query()
            ->with(['pelamar', 'pelamar.pelamarProfile', 'lowongan'])
            ->whereHas('lowongan', function ($x) use ($perusahaanId) {
                $x->where('perusahaan_id', $perusahaanId);
            });

        // filter lowongan
        if ($request->filled('lowongan_id')) {
            $q->where('lowongan_id', $request->lowongan_id);
        }

        // filter status
        if ($request->filled('status') && in_array($request->status, self::ALLOWED_STATUS, true)) {
            $q->where('status', $request->status);
        }

        // search pelamar
        if ($request->filled('q')) {
            $search = $request->q;

            $q->whereHas('pelamar', function ($sub) use ($search) {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $items = $q->latest()->paginate(15)->withQueryString();

        $lowongans = Lowongan::where('perusahaan_id', $perusahaanId)
            ->orderByDesc('created_at')
            ->get(['id', 'judul']);

        return view('perusahaan.kandidat.indexall', compact('items', 'lowongans'));
    }

    /**
     * Menampilkan kandidat berdasarkan lowongan tertentu.
     */
    public function index(Request $request, int $lowonganId)
    {
        $company = Auth::user()->perusahaan;

        if (!$company) {
            abort(403, 'Akun ini belum memiliki data perusahaan.');
        }

        $lowongan = Lowongan::where('perusahaan_id', $company->id)->findOrFail($lowonganId);

        $status = $request->query('status');

        $items = Lamaran::query()
            ->with(['pelamar', 'pelamar.pelamarProfile'])
            ->where('lowongan_id', $lowongan->id)
            ->when(in_array($status, self::ALLOWED_STATUS, true), function ($q) use ($status) {
                $q->where('status', $status);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('perusahaan.kandidat.index', compact('lowongan', 'items', 'status'));
    }

    /**
     * Detail kandidat / detail lamaran.
     */
    public function detail(int $lamaranId)
    {
        $company = Auth::user()->perusahaan;

        if (!$company) {
            abort(403, 'Akun ini belum memiliki data perusahaan.');
        }

        $lamaran = Lamaran::with([
            'pelamar',
            'pelamar.pelamarProfile',
            'lowongan',
            'lowongan.perusahaan',
        ])
            ->whereHas('lowongan', function ($q) use ($company) {
                $q->where('perusahaan_id', $company->id);
            })
            ->findOrFail($lamaranId);

        return view('perusahaan.kandidat.detail', compact('lamaran'));
    }

    /**
     * Update status satu kandidat.
     */
    public function updateStatus(Request $request, int $lamaranId)
    {
        $company = Auth::user()->perusahaan;

        if (!$company) {
            abort(403, 'Akun ini belum memiliki data perusahaan.');
        }

        $lamaran = Lamaran::with('lowongan')
            ->whereHas('lowongan', function ($q) use ($company) {
                $q->where('perusahaan_id', $company->id);
            })
            ->findOrFail($lamaranId);

        $data = $request->validate([
            'status' => ['required', 'in:submitted,review,interview,accepted,rejected'],
            'note' => ['nullable', 'string', 'max:2000'],
        ]);

        $from = $lamaran->status;
        $to = $data['status'];

        // kalau status sama
        if ($from === $to) {
            return back()->with('success', 'Status tidak berubah.');
        }

        $lamaran->update([
            'status' => $to,
            'company_note' => $data['note'] ?? $lamaran->company_note,
            'decided_at' => in_array($to, ['accepted', 'rejected'], true) ? now() : null,
        ]);

        LamaranStatusHistory::create([
            'lamaran_id' => $lamaran->id,
            'from_status' => $from,
            'to_status' => $to,
            'note' => $data['note'] ?? null,
            'changed_by' => $request->user()->id,
        ]);

        return back()->with('success', 'Status kandidat diperbarui.');
    }

    /**
     * BULK UPDATE status kandidat (update banyak kandidat sekaligus).
     * Dipakai kalau kamu pakai tombol update di kanan bawah.
     */
   public function bulkUpdate(Request $request)
{
    $company = Auth::user()->perusahaan;

    if (!$company) {
        abort(403, 'Akun ini belum memiliki data perusahaan.');
    }

    $data = $request->validate([
        'lamaran' => ['required', 'array'],
        'lamaran.*.status' => ['required', 'in:submitted,review,interview,accepted,rejected'],
        'lamaran.*.note' => ['nullable', 'string', 'max:2000'],
    ]);

    foreach ($data['lamaran'] as $lamaranId => $val) {

        $lamaran = Lamaran::with(['lowongan', 'pelamar'])
            ->whereHas('lowongan', function ($q) use ($company) {
                $q->where('perusahaan_id', $company->id);
            })
            ->find($lamaranId);

        if (!$lamaran) {
            continue;
        }

        $from = $lamaran->status;
        $to = $val['status'];

        if ($from === $to) {
            continue;
        }

        $lamaran->update([
            'status' => $to,
            'company_note' => $val['note'] ?? $lamaran->company_note,
            'decided_at' => in_array($to, ['accepted', 'rejected'], true) ? now() : null,
        ]);

        LamaranStatusHistory::create([
            'lamaran_id' => $lamaran->id,
            'from_status' => $from,
            'to_status' => $to,
            'note' => $val['note'] ?? null,
            'changed_by' => Auth::id(),
        ]);

        // ✅ kirim email ke pelamar langsung saat status berubah
        Mail::to($lamaran->pelamar->email)->send(new StatusLamaranUpdatedMail($lamaran));
    }

    return back()->with('success', 'Semua kandidat berhasil diperbarui.');
}

}