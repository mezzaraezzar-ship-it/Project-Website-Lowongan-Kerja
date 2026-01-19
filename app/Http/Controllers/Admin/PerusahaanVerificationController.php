<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Perusahaan;
use Illuminate\Http\Request;

class PerusahaanVerificationController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'pending');

        $items = Perusahaan::query()
            ->with('user')
            ->when(in_array($status, ['pending', 'active', 'rejected'], true), fn ($q) => $q->where('verification_status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.perusahaans.index', compact('items', 'status'));
    }

    public function show(Perusahaan $perusahaan)
    {
        $perusahaan->load('user', 'verifier');

        return view('admin.perusahaans.show', compact('perusahaan'));
    }

    public function verify(Request $request, Perusahaan $perusahaan)
    {
        $request->validate([
            'verification_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $perusahaan->update([
            'verification_status' => 'active',
            'verified_at' => now(),
            'verification_note' => $request->input('verification_note'),
            'verified_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('admin.perusahaans.show', $perusahaan)
            ->with('success', 'Perusahaan berhasil diverifikasi (ACTIVE).');
    }

    public function reject(Request $request, Perusahaan $perusahaan)
    {
        $request->validate([
            'verification_note' => ['required', 'string', 'max:2000'],
        ]);

        $perusahaan->update([
            'verification_status' => 'rejected',
            'verified_at' => now(),
            'verification_note' => $request->input('verification_note'),
            'verified_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('admin.perusahaans.show', $perusahaan)
            ->with('success', 'Perusahaan ditolak (REJECTED).');
    }
}
