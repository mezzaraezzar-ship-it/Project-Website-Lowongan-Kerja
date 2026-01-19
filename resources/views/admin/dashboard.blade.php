@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold">Admin Dashboard</h1>

<div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-4">
    <div class="rounded-2xl bg-white p-5 shadow-sm">
        <div class="text-sm text-slate-500">Perusahaan Pending</div>
        <div class="mt-2 text-2xl font-bold">{{ $pending }}</div>
    </div>
    <div class="rounded-2xl bg-white p-5 shadow-sm">
        <div class="text-sm text-slate-500">Total Perusahaan</div>
        <div class="mt-2 text-2xl font-bold">{{ $companies }}</div>
    </div>
    <div class="rounded-2xl bg-white p-5 shadow-sm">
        <div class="text-sm text-slate-500">Total Lowongan</div>
        <div class="mt-2 text-2xl font-bold">{{ $lowongans }}</div>
    </div>
    <div class="rounded-2xl bg-white p-5 shadow-sm">
        <div class="text-sm text-slate-500">Total Lamaran</div>
        <div class="mt-2 text-2xl font-bold">{{ $lamarans }}</div>
    </div>
</div>

<div class="mt-6">
    <a href="{{ route('admin.perusahaans.index') }}" class="rounded-xl bg-slate-900 px-4 py-3 text-white">Verifikasi Perusahaan</a>
</div>
@endsection
