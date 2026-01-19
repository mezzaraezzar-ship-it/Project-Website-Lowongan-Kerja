<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Perusahaan;
use App\Models\Lowongan;
use App\Models\Lamaran;

class DashboardController extends Controller
{
    public function index()
    {
        $pending = Perusahaan::where('verification_status', 'pending')->count();
        $companies = Perusahaan::count();
        $lowongans = Lowongan::count();
        $lamarans = Lamaran::count();

        return view('admin.dashboard', compact('pending', 'companies', 'lowongans', 'lamarans'));
    }
}
