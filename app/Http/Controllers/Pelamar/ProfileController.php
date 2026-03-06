<?php

namespace App\Http\Controllers\Pelamar;

use App\Http\Controllers\Controller;
use App\Models\PelamarProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = auth()->user();
        $profile = $user->pelamarProfile ?: new PelamarProfile(['user_id' => $user->id]);

        return view('pelamar.profile.edit', compact('user', 'profile'));
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            // user
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],

            // profile
            'alamat' => ['nullable', 'string', 'max:255'],
            'kota' => ['nullable', 'string', 'max:80'],
            'pendidikan_terakhir' => ['nullable', 'string', 'max:80'],

            // URL
            'cv_url' => ['nullable', 'url', 'max:255'],
            'portfolio_url' => ['nullable', 'url', 'max:255'],

            // tambahan revisi
            'hobi' => ['nullable', 'string', 'max:255'],
            'pengalaman_organisasi' => ['nullable', 'string', 'max:2000'],
            'pengalaman_pkl' => ['nullable', 'string', 'max:2000'],

            // foto
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        // update tabel users
        $user->update([
            'name' => $data['name'],
            'phone' => $data['phone'] ?? null,
        ]);

        // ambil profile lama kalau ada
        $profile = PelamarProfile::where('user_id', $user->id)->first();

        // upload foto jika ada
        $fotoPath = $profile?->foto_path;

        if ($request->hasFile('foto')) {

            // hapus foto lama kalau ada
            if ($fotoPath && Storage::disk('public')->exists($fotoPath)) {
                Storage::disk('public')->delete($fotoPath);
            }

            $fotoPath = $request->file('foto')->store('pelamar/foto', 'public');
        }

        // update/create profil pelamar
        PelamarProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'alamat' => $data['alamat'] ?? null,
                'kota' => $data['kota'] ?? null,
                'pendidikan_terakhir' => $data['pendidikan_terakhir'] ?? null,

                'cv_url' => $data['cv_url'] ?? null,
                'portfolio_url' => $data['portfolio_url'] ?? null,

                'hobi' => $data['hobi'] ?? null,
                'pengalaman_organisasi' => $data['pengalaman_organisasi'] ?? null,
                'pengalaman_pkl' => $data['pengalaman_pkl'] ?? null,

                'foto_path' => $fotoPath,
            ]
        );

        return redirect()
            ->route('pelamar.dashboard')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}