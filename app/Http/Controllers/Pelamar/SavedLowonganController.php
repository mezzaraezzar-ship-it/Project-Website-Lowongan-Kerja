<?php

namespace App\Http\Controllers\Pelamar;

use App\Http\Controllers\Controller;
use App\Models\Lowongan;
use Illuminate\Http\Request;

class SavedLowonganController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $items = $user->savedLowongans()
            ->with(['perusahaan', 'categories'])
            ->where('status', 'published')
            ->latest('saved_lowongans.created_at')
            ->paginate(12);

        return view('pelamar.saved.index', compact('items'));
    }

    public function toggle(Request $request, Lowongan $lowongan)
    {
        abort_unless($lowongan->status === 'published', 404);

        $user = $request->user();
        $exists = $user->savedLowongans()->where('lowongan_id', $lowongan->id)->exists();

        if ($exists) {
            $user->savedLowongans()->detach($lowongan->id);
            return back()->with('success', 'Lowongan dihapus dari tersimpan.');
        }

        $user->savedLowongans()->attach($lowongan->id);
        return back()->with('success', 'Lowongan disimpan.');
    }
}
