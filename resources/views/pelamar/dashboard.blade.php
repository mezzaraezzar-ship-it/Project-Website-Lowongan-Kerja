@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold">Dashboard Pelamar</h1>
<p class="mt-1 text-slate-600">Ringkasan aktivitas lamaranmu.</p>

<div class="mt-6 rounded-2xl bg-white p-5 shadow-sm">
    <div class="text-sm text-slate-500">Total Lamaran</div>
    <div class="mt-2 text-2xl font-bold">{{ $total }}</div>
    <div class="mt-4 flex flex-wrap gap-4">
        <a class="underline" href="{{ route('pelamar.lamarans.index') }}">Lihat Daftar Lamaran</a>
        <a class="underline" href="{{ route('pelamar.saved.index') }}">Lowongan Tersimpan</a>
        <a class="underline" href="{{ route('pelamar.profile.edit') }}">Edit Profil</a>
    </div>
</div>

<div class="mt-6 rounded-2xl bg-white p-6 shadow-sm">
    <h2 class="text-lg font-semibold">Lamaran Terbaru</h2>
    <div class="mt-4 overflow-hidden rounded-xl border">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-4 py-3 text-left">Lowongan</th>
                    <th class="px-4 py-3 text-left">Perusahaan</th>
                    <th class="px-4 py-3 text-left">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recent as $a)
                    <tr class="border-t">
                        <td class="px-4 py-3">{{ $a->lowongan->judul ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $a->lowongan->perusahaan->nama_perusahaan ?? '-' }}</td>
                        <td class="px-4 py-3">{{ strtoupper($a->status) }}</td>
                    </tr>
                @endforeach
                @if($recent->isEmpty())
                    <tr class="border-t"><td class="px-4 py-3 text-slate-500" colspan="3">Belum ada lamaran.</td></tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
