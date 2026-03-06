@extends('layouts.app')

@section('content')
<div class="flex items-end justify-between">
    <div>
        <h1 class="text-2xl font-bold">Profil Pelamar</h1>
        <p class="mt-1 text-slate-600">
            Lengkapi data agar lamaranmu lebih meyakinkan.
        </p>
    </div>
    <a href="{{ route('pelamar.dashboard') }}" class="underline">Kembali</a>
</div>

<form class="mt-6 space-y-6 rounded-2xl bg-white p-6 shadow-sm" method="POST"
    action="{{ route('pelamar.profile.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    {{-- FOTO PROFIL --}}
    <div>
        <label class="text-sm font-medium">Foto Profil</label>
        <div class="mt-2 flex items-center gap-4">
            @if($profile->foto_path)
            <img src="{{ asset('storage/' . $profile->foto_path) }}" class="h-20 w-20 rounded-full object-cover">
            @else
            <div class="flex h-20 w-20 items-center justify-center rounded-full bg-slate-200 text-slate-500">
                Foto
            </div>
            @endif
            <input type="file" name="foto" class="text-sm">
        </div>
        <p class="mt-1 text-xs text-slate-500">JPG / PNG, max 2MB</p>
    </div>

    {{-- DATA DASAR --}}
    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
        <div>
            <label class="text-sm font-medium">Nama</label>
            <input name="name" class="mt-1 w-full rounded-xl border px-4 py-3" value="{{ old('name', $user->name) }}"
                required>
        </div>

        <div>
            <label class="text-sm font-medium">No. HP (opsional)</label>
            <input name="phone" class="mt-1 w-full rounded-xl border px-4 py-3"
                value="{{ old('phone', $user->phone) }}">
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
        <div>
            <label class="text-sm font-medium">Kota</label>
            <input name="kota" class="mt-1 w-full rounded-xl border px-4 py-3"
                value="{{ old('kota', $profile->kota) }}">
        </div>

        <div>
            <label class="text-sm font-medium">Pendidikan Terakhir</label>
            <input name="pendidikan_terakhir" class="mt-1 w-full rounded-xl border px-4 py-3"
                value="{{ old('pendidikan_terakhir', $profile->pendidikan_terakhir) }}">
        </div>
    </div>

    <div>
        <label class="text-sm font-medium">Alamat</label>
        <input name="alamat" class="mt-1 w-full rounded-xl border px-4 py-3"
            value="{{ old('alamat', $profile->alamat) }}">
    </div>

    {{-- PENGALAMAN --}}
    <div>
        <label class="text-sm font-medium">Pengalaman Organisasi</label>
        <textarea name="pengalaman_organisasi" rows="3" class="mt-1 w-full rounded-xl border px-4 py-3"
            placeholder="Contoh: OSIS, Pramuka, BEM, dll">{{ old('pengalaman_organisasi', $profile->pengalaman_organisasi) }}</textarea>
    </div>

    <div>
        <label class="text-sm font-medium">Pengalaman PKL</label>
        <textarea name="pengalaman_pkl" rows="3" class="mt-1 w-full rounded-xl border px-4 py-3"
            placeholder="Contoh: PKL di PT ABC sebagai Web Developer">{{ old('pengalaman_pkl', $profile->pengalaman_pkl) }}</textarea>
    </div>

    <div>
        <label class="text-sm font-medium">Hobi</label>
        <input name="hobi" class="mt-1 w-full rounded-xl border px-4 py-3"
            placeholder="Contoh: Ngoding, desain, olahraga" value="{{ old('hobi', $profile->hobi) }}">
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

        {{-- CV URL --}}
        <div>
            <label class="text-sm font-medium">CV URL (opsional)</label>
            <input name="cv_url" class="mt-1 w-full rounded-xl border px-4 py-3"
                value="{{ old('cv_url', $profile->cv_url) }}"
                placeholder="https://drive.google.com/... atau https://..." />
            <small class="text-slate-500">
                Masukkan link CV PDF dari Google Drive / Dropbox.
            </small>
        </div>

        {{-- Portfolio URL --}}
        <div>
            <label class="text-sm font-medium">Portfolio URL (opsional)</label>
            <input name="portfolio_url" class="mt-1 w-full rounded-xl border px-4 py-3"
                value="{{ old('portfolio_url', $profile->portfolio_url) }}"
                placeholder="https://github.com/... atau https://..." />
            <small class="text-slate-500">
                Bisa GitHub / Website / Behance.
            </small>
        </div>

    </div>


    {{-- ACTION --}}
    <div class="flex gap-3">
        <button class="rounded-xl bg-slate-900 px-4 py-3 text-white">
            Simpan
        </button>
        <a href="{{ route('pelamar.dashboard') }}" class="rounded-xl border px-4 py-3">
            Batal
        </a>
    </div>
</form>
@endsection