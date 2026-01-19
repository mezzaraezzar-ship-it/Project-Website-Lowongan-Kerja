<?php

namespace App\Http\Controllers\Pelamar;

use App\Http\Controllers\Controller;
use App\Models\Lamaran;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $total = Lamaran::where('pelamar_id', $user->id)->count();
        $recent = Lamaran::with('lowongan.perusahaan')
            ->where('pelamar_id', $user->id)
            ->latest()
            ->limit(10)
            ->get();

        return view('pelamar.dashboard', compact('total', 'recent'));
    }
}
