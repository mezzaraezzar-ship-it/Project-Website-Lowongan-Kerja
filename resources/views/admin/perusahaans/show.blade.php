@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold">Detail Perusahaan</h1>

<div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2">
    <div class="rounded-2xl bg-white p-6 shadow-sm">
        <div class="text-sm text-slate-500">Nama Perusahaan</div>
        <div class="mt-1 text-lg font-semibold">{{ $perusahaan->nama_perusahaan }}</div>

        <div class="mt-4 text-sm text-slate-500">Email Akun</div>
        <div class="mt-1">{{ $perusahaan->user->email ?? '-' }}</div>

        <div class="mt-4 text-sm text-slate-500">Kontak</div>
        <div class="mt-1">{{ $perusahaan->telepon ?? '-' }}</div>

        <div class="mt-4 text-sm text-slate-500">Alamat</div>
        <div class="mt-1">{{ $perusahaan->alamat ?? '-' }}</div>

        <div class="mt-4 text-sm text-slate-500">Status</div>
        <div class="mt-1 font-semibold">{{ strtoupper($perusahaan->verification_status) }}</div>

        <div class="mt-4 text-sm text-slate-500">Catatan</div>
        <div class="mt-1 whitespace-pre-wrap text-slate-700">{{ $perusahaan->verification_note ?? '-' }}</div>
    </div>

    <div class="rounded-2xl bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold">Aksi Verifikasi</h2>

        <form class="mt-4 space-y-3" method="POST" action="{{ route('admin.perusahaans.verify', $perusahaan) }}">
            @csrf
            @method('PUT')
            <label class="text-sm font-medium">Catatan (opsional)</label>
            <textarea name="verification_note" rows="4" class="mt-1 w-full rounded-xl border px-4 py-3"></textarea>
            <button class="rounded-xl bg-emerald-600 px-4 py-3 text-white">Set ACTIVE</button>
        </form>

        <hr class="my-6" />

        <form class="space-y-3" method="POST" action="{{ route('admin.perusahaans.reject', $perusahaan) }}">
            @csrf
            @method('PUT')
            <label class="text-sm font-medium">Catatan (wajib untuk reject)</label>
            <textarea name="verification_note" rows="4" class="mt-1 w-full rounded-xl border px-4 py-3" required></textarea>
            <button class="rounded-xl bg-rose-600 px-4 py-3 text-white">Set REJECTED</button>
        </form>
    </div>
</div>

<div class="mt-6">
    <a class="underline" href="{{ route('admin.perusahaans.index') }}">Kembali</a>
</div>
@endsection
