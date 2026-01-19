@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold">Dashboard Perusahaan</h1>
<p class="mt-1 text-slate-600">{{ $company->nama_perusahaan }}</p>

<div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2">
    <div class="rounded-2xl bg-white p-5 shadow-sm">
        <div class="text-sm text-slate-500">Total Lowongan</div>
        <div class="mt-2 text-2xl font-bold">{{ $lowonganCount }}</div>
        <div class="mt-4">
            <a href="{{ route('perusahaan.lowongans.index') }}" class="underline">Kelola Lowongan</a>
        </div>
    </div>
    <div class="rounded-2xl bg-white p-5 shadow-sm">
        <div class="text-sm text-slate-500">Total Lamaran Masuk</div>
        <div class="mt-2 text-2xl font-bold">{{ $lamaranCount }}</div>
    </div>
</div>

<div class="mt-6 rounded-2xl bg-white p-6 shadow-sm">
    <div class="flex items-center justify-between">
        <h2 class="text-lg font-semibold">Lamaran Terbaru</h2>
    </div>

    <div class="mt-4 overflow-hidden rounded-xl border">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-4 py-3 text-left">Pelamar</th>
                    <th class="px-4 py-3 text-left">Lowongan</th>
                    <th class="px-4 py-3 text-left">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($latestLamarans as $a)
                    <tr class="border-t">
                        <td class="px-4 py-3">{{ $a->pelamar->name ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $a->lowongan->judul ?? '-' }}</td>
                        <td class="px-4 py-3">{{ strtoupper($a->status) }}</td>
                    </tr>
                @endforeach
                @if($latestLamarans->isEmpty())
                    <tr class="border-t">
                        <td class="px-4 py-3 text-slate-500" colspan="3">Belum ada lamaran.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
