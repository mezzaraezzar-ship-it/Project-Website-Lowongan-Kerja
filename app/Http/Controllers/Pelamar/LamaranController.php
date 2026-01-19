<?php

namespace App\Http\Controllers\Pelamar;

use App\Http\Controllers\Controller;
use App\Models\Lamaran;
use App\Models\LamaranStatusHistory;
use App\Models\Lowongan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LamaranController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $items = Lamaran::with(['lowongan.perusahaan', 'histories'])
            ->where('pelamar_id', $user->id)
            ->latest()
            ->paginate(15);

        return view('pelamar.lamarans.index', compact('items'));
    }

    public function store(Request $request, Lowongan $lowongan)
    {
        abort_unless($lowongan->status === 'published', 404);

        $user = $request->user();

        // anti-duplicate apply
        $exists = Lamaran::where('lowongan_id', $lowongan->id)
            ->where('pelamar_id', $user->id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Kamu sudah melamar lowongan ini.');
        }

        $data = $request->validate([
            'cv' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            'surat_lamaran' => ['nullable', 'string', 'max:5000'],
        ]);

        $path = Storage::disk('public')->putFile('cv', $request->file('cv'));

        $lamaran = Lamaran::create([
            'lowongan_id' => $lowongan->id,
            'pelamar_id' => $user->id,
            'cv_path' => $path,
            'surat_lamaran' => $data['surat_lamaran'] ?? null,
            'status' => 'submitted',
        ]);

        LamaranStatusHistory::create([
            'lamaran_id' => $lamaran->id,
            'from_status' => null,
            'to_status' => 'submitted',
            'note' => null,
            'changed_by' => $user->id,
        ]);

        return redirect()
            ->route('pelamar.lamarans.index')
            ->with('success', 'Lamaran berhasil dikirim.');
    }
    public function create($slug)
    {
        $lowongan = \App\Models\Lowongan::where('slug', $slug)
            ->with('perusahaan')
            ->firstOrFail();

        return view('pelamar.lamarans.apply', compact('lowongan'));
    }

}