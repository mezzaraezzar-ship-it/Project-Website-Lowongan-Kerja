<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Public\HomeController as PublicHomeController;
use App\Http\Controllers\Public\LowonganController as PublicLowonganController;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PerusahaanVerificationController;

use App\Http\Controllers\Perusahaan\DashboardController as PerusahaanDashboardController;
use App\Http\Controllers\Perusahaan\LowonganController as PerusahaanLowonganController;
use App\Http\Controllers\Perusahaan\KandidatController;

use App\Http\Controllers\Pelamar\DashboardController as PelamarDashboardController;
use App\Http\Controllers\Pelamar\LamaranController as PelamarLamaranController;
use App\Http\Controllers\Pelamar\ProfileController as PelamarProfileController;
use App\Http\Controllers\Pelamar\SavedLowonganController as PelamarSavedLowonganController;

Route::get('/', [PublicHomeController::class, 'index'])->name('home');
Route::get('/lowongans', [PublicLowonganController::class, 'index'])->name('lowongans.index');
Route::get('/lowongans/{lowongan:slug}', [PublicLowonganController::class, 'show'])->name('lowongans.show');

// Breeze default routes (auth) tetap kamu pakai dari routes/auth.php
// require __DIR__.'/auth.php';

Route::middleware(['auth'])->group(function () {
    // ===== PELAMAR =====
    Route::middleware(['role:pelamar'])->prefix('pelamar')->name('pelamar.')->group(function () {
        Route::get('/dashboard', [PelamarDashboardController::class, 'index'])->name('dashboard');
        Route::get('/lamarans', [PelamarLamaranController::class, 'index'])->name('lamarans.index');

        Route::get('/saved', [PelamarSavedLowonganController::class, 'index'])->name('saved.index');
        Route::get('/profile', [PelamarProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [PelamarProfileController::class, 'update'])->name('profile.update');
    });

    // Apply lowongan (POST) untuk pelamar
    Route::middleware(['role:pelamar'])->post('/lowongans/{lowongan:slug}/apply', [PelamarLamaranController::class, 'store'])->name('lowongans.apply');

    // Save / Unsave lowongan (bookmark)
    Route::middleware(['role:pelamar'])->post('/lowongans/{lowongan:slug}/save', [PelamarSavedLowonganController::class, 'toggle'])->name('lowongans.save');

    // ===== PERUSAHAAN =====
    Route::middleware(['role:perusahaan', 'company.verified'])->prefix('perusahaan')->name('perusahaan.')->group(function () {
        Route::get('/dashboard', [PerusahaanDashboardController::class, 'index'])->name('dashboard');

        // lowongan CRUD
        Route::get('/lowongans', [PerusahaanLowonganController::class, 'index'])->name('lowongans.index');
        Route::get('/lowongans/create', [PerusahaanLowonganController::class, 'create'])->name('lowongans.create');
        Route::post('/lowongans', [PerusahaanLowonganController::class, 'store'])->name('lowongans.store');
        Route::get('/lowongans/{id}/edit', [PerusahaanLowonganController::class, 'edit'])->name('lowongans.edit');
        Route::put('/lowongans/{id}', [PerusahaanLowonganController::class, 'update'])->name('lowongans.update');
        Route::delete('/lowongans/{id}', [PerusahaanLowonganController::class, 'destroy'])->name('lowongans.destroy');

        // kandidat / lamaran per lowongan



        Route::get('/kandidat', [KandidatController::class, 'indexAll'])->name('kandidat.index'); // semua kandidat
        Route::get('/lowongans/{lowonganId}/kandidat', [KandidatController::class, 'index'])->name('kandidat.byLowongan'); // kandidat per lowongan
        Route::patch('/kandidat/{lamaranId}/status', [KandidatController::class, 'updateStatus'])->name('kandidat.updateStatus');
    });

    // ===== ADMIN =====
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/perusahaans', [PerusahaanVerificationController::class, 'index'])->name('perusahaans.index');
        Route::get('/perusahaans/{perusahaan}', [PerusahaanVerificationController::class, 'show'])->name('perusahaans.show');
        Route::put('/perusahaans/{perusahaan}/verify', [PerusahaanVerificationController::class, 'verify'])->name('perusahaans.verify');
        Route::put('/perusahaans/{perusahaan}/reject', [PerusahaanVerificationController::class, 'reject'])->name('perusahaans.reject');
    });
});
Route::middleware(['auth','role:pelamar'])->group(function () {

    Route::get('/lowongans/{lowongan:slug}/apply',
        [PelamarLamaranController::class, 'create']
    )->name('lowongans.apply.form');

    Route::post('/lowongans/{lowongan:slug}/apply',
        [PelamarLamaranController::class, 'store']
    )->name('lowongans.apply');
});