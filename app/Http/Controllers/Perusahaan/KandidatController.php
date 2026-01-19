<?php

namespace App\Http\Controllers\Perusahaan;

use App\Models\Lamaran;
use App\Models\Lowongan;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\LamaranStatusHistory;
use Illuminate\Support\Facades\Auth;

class KandidatController extends Controller
{
    private const ALLOWED_STATUS = ['submitted', 'review', 'interview', 'accepted', 'rejected'];

    public function indexAll(Request $request)
    {
        $user = $request->user();
        $perusahaanId = $user->perusahaan->id;

        $q = \App\Models\Lamaran::query()
            ->with(['pelamar', 'lowongan'])
            ->whereHas('lowongan', fn($x) => $x->where('perusahaan_id', $perusahaanId));

        // optional filter: lowongan_id, status, search
        if ($request->filled('lowongan_id')) $q->where('lowongan_id', $request->lowongan_id);
        if ($request->filled('status')) $q->where('status', $request->status);

        $items = $q->latest()->paginate(15);

        $lowongans = \App\Models\Lowongan::where('perusahaan_id', $perusahaanId)
            ->orderByDesc('created_at')->get(['id', 'judul']);

        return view('perusahaan.kandidat.indexall', compact('items', 'lowongans'));
    }


    public function index(Request $request, int $lowonganId)
    {
        $company = Auth::user()->perusahaan;

        $lowongan = Lowongan::where('perusahaan_id', $company->id)->findOrFail($lowonganId);

        $status = $request->query('status');

        $items = Lamaran::query()
            ->with(['pelamar'])
            ->where('lowongan_id', $lowongan->id)
            ->when(in_array($status, self::ALLOWED_STATUS, true), fn($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('perusahaan.kandidat.index', compact('lowongan', 'items', 'status'));
    }

    public function updateStatus(Request $request, int $lamaranId)
    {
        $company = Auth::user()->perusahaan;

        $lamaran = Lamaran::with('lowongan')
            ->whereHas('lowongan', fn($q) => $q->where('perusahaan_id', $company->id))
            ->findOrFail($lamaranId);

        $data = $request->validate([
            'status' => ['required', 'in:submitted,review,interview,accepted,rejected'],
            'note' => ['nullable', 'string', 'max:2000'],
        ]);

        $from = $lamaran->status;
        $to = $data['status'];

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
}
