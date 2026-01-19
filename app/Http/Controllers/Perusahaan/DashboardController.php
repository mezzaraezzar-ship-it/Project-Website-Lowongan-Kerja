<?php

namespace App\Http\Controllers\Perusahaan;

use App\Models\Lamaran;
use App\Models\Lowongan;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $company = Auth::user()->perusahaan;

        $lowonganCount = Lowongan::where('perusahaan_id', $company->id)->count();

        $lamaranCount = Lamaran::whereHas('lowongan', fn($q) => $q->where('perusahaan_id', $company->id))->count();

        $latestLamarans = Lamaran::with(['pelamar', 'lowongan'])
            ->whereHas('lowongan', fn($q) => $q->where('perusahaan_id', $company->id))
            ->latest()
            ->limit(10)
            ->get();

        return view('perusahaan.dashboard', compact('company', 'lowonganCount', 'lamaranCount', 'latestLamarans'));
    }
}
