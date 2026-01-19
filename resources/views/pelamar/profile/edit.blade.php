@extends('layouts.app')

@section('content')
<div class="flex items-end justify-between">
    <div>
        <h1 class="text-2xl font-bold">Profil Pelamar</h1>
        <p class="mt-1 text-slate-600">Lengkapi data agar lamaranmu lebih meyakinkan.</p>
    </div>
    <a href="{{ route('pelamar.dashboard') }}" class="underline">Kembali</a>
</div>

<form class="mt-6 space-y-4 rounded-2xl bg-white p-6 shadow-sm" method="POST" action="{{ route('pelamar.profile.update') }}">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
        <div>
            <label class="text-sm font-medium">Nama</label>
            <input name="name" class="mt-1 w-full rounded-xl border px-4 py-3" value="{{ old('name', $user->name) }}" required />
        </div>
        <div>
            <label class="text-sm font-medium">No. HP (opsional)</label>
            <input name="phone" class="mt-1 w-full rounded-xl border px-4 py-3" value="{{ old('phone', $user->phone) }}" />
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
        <div>
            <label class="text-sm font-medium">Kota (opsional)</label>
            <input name="kota" class="mt-1 w-full rounded-xl border px-4 py-3" value="{{ old('kota', $profile->kota) }}" />
        </div>
        <div>
            <label class="text-sm font-medium">Pendidikan Terakhir (opsional)</label>
            <input name="pendidikan_terakhir" class="mt-1 w-full rounded-xl border px-4 py-3" value="{{ old('pendidikan_terakhir', $profile->pendidikan_terakhir) }}" />
        </div>
    </div>

    <div>
        <label class="text-sm font-medium">Alamat (opsional)</label>
        <input name="alamat" class="mt-1 w-full rounded-xl border px-4 py-3" value="{{ old('alamat', $profile->alamat) }}" />
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
        <div>
            <label class="text-sm font-medium">LinkedIn URL (opsional)</label>
            <input name="linkedin_url" class="mt-1 w-full rounded-xl border px-4 py-3" value="{{ old('linkedin_url', $profile->linkedin_url) }}" placeholder="https://linkedin.com/in/..." />
        </div>
        <div>
            <label class="text-sm font-medium">Portfolio URL (opsional)</label>
            <input name="portfolio_url" class="mt-1 w-full rounded-xl border px-4 py-3" value="{{ old('portfolio_url', $profile->portfolio_url) }}" placeholder="https://..." />
        </div>
    </div>

    <div class="flex gap-3">
        <button class="rounded-xl bg-slate-900 px-4 py-3 text-white">Simpan</button>
        <a href="{{ route('pelamar.dashboard') }}" class="rounded-xl border px-4 py-3">Batal</a>
    </div>
</form>
@endsection
