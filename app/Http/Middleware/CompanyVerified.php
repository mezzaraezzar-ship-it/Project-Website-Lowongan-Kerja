<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CompanyVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || $user->role !== 'perusahaan') {
            abort(403, 'Akses ditolak.');
        }

        $company = $user->perusahaan;
        if (!$company) {
            abort(403, 'Profil perusahaan belum dibuat.');
        }

        if ($company->verification_status !== 'active') {
            abort(403, 'Akun perusahaan belum diverifikasi admin.');
        }

        return $next($request);
    }
}
