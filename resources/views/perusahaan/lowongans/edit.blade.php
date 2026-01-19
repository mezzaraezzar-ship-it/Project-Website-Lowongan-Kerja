@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold">Edit Lowongan</h1>

<form class="mt-6 space-y-4 rounded-2xl bg-white p-6 shadow-sm" method="POST" action="{{ route('perusahaan.lowongans.update', $lowongan->id) }}">
    @csrf
    @method('PUT')

    <div>
        <label class="text-sm font-medium">Judul</label>
        <input name="judul" class="mt-1 w-full rounded-xl border px-4 py-3" value="{{ old('judul', $lowongan->judul) }}" required />
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
        <div>
            <label class="text-sm font-medium">Lokasi</label>
            <input name="lokasi" class="mt-1 w-full rounded-xl border px-4 py-3" value="{{ old('lokasi', $lowongan->lokasi) }}" required />
        </div>
        <div>
            <label class="text-sm font-medium">Tipe Lokasi</label>
            <select name="tipe_lokasi" class="mt-1 w-full rounded-xl border px-4 py-3" required>
                <option value="onsite" @selected(old('tipe_lokasi', $lowongan->tipe_lokasi)==='onsite')>Onsite</option>
                <option value="hybrid" @selected(old('tipe_lokasi', $lowongan->tipe_lokasi)==='hybrid')>Hybrid</option>
                <option value="remote" @selected(old('tipe_lokasi', $lowongan->tipe_lokasi)==='remote')>Remote</option>
            </select>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
        <div>
            <label class="text-sm font-medium">Tipe Kerja</label>
            <select name="tipe_kerja" class="mt-1 w-full rounded-xl border px-4 py-3">
                <option value="" @selected(old('tipe_kerja', $lowongan->tipe_kerja)==='')>-</option>
                <option value="full_time" @selected(old('tipe_kerja', $lowongan->tipe_kerja)==='full_time')>Full-time</option>
                <option value="part_time" @selected(old('tipe_kerja', $lowongan->tipe_kerja)==='part_time')>Part-time</option>
                <option value="internship" @selected(old('tipe_kerja', $lowongan->tipe_kerja)==='internship')>Internship</option>
                <option value="contract" @selected(old('tipe_kerja', $lowongan->tipe_kerja)==='contract')>Contract</option>
            </select>
        </div>
        <div>
            <label class="text-sm font-medium">Gaji Min</label>
            <input type="number" name="gaji_min" class="mt-1 w-full rounded-xl border px-4 py-3" value="{{ old('gaji_min', $lowongan->gaji_min) }}" />
        </div>
        <div>
            <label class="text-sm font-medium">Gaji Max</label>
            <input type="number" name="gaji_max" class="mt-1 w-full rounded-xl border px-4 py-3" value="{{ old('gaji_max', $lowongan->gaji_max) }}" />
        </div>
    </div>

    <div>
        <label class="text-sm font-medium">Deadline (opsional)</label>
        <input type="date" name="deadline" class="mt-1 w-full rounded-xl border px-4 py-3" value="{{ old('deadline', optional($lowongan->deadline)->format('Y-m-d')) }}" />
    </div>

    <div>
        <label class="text-sm font-medium">Deskripsi</label>
        <textarea name="deskripsi" rows="5" class="mt-1 w-full rounded-xl border px-4 py-3" required>{{ old('deskripsi', $lowongan->deskripsi) }}</textarea>
    </div>

    <div>
        <label class="text-sm font-medium">Kualifikasi</label>
        <textarea name="kualifikasi" rows="5" class="mt-1 w-full rounded-xl border px-4 py-3" required>{{ old('kualifikasi', $lowongan->kualifikasi) }}</textarea>
    </div>

    <div>
        <label class="text-sm font-medium">Kategori</label>
        <div class="mt-2 grid grid-cols-1 gap-2 md:grid-cols-3">
            @foreach($categories as $c)
                <label class="flex items-center gap-2 rounded-xl border bg-white px-3 py-2">
                    <input type="checkbox" name="categories[]" value="{{ $c->id }}" @checked(in_array($c->id, old('categories', $selected), true)) />
                    <span>{{ $c->name }}</span>
                </label>
            @endforeach
        </div>
    </div>

    <div>
        <label class="text-sm font-medium">Status</label>
        <select name="status" class="mt-1 w-full rounded-xl border px-4 py-3" required>
            <option value="draft" @selected(old('status', $lowongan->status)==='draft')>Draft</option>
            <option value="published" @selected(old('status', $lowongan->status)==='published')>Published</option>
            <option value="closed" @selected(old('status', $lowongan->status)==='closed')>Closed</option>
        </select>
    </div>

    <div class="flex gap-3">
        <button class="rounded-xl bg-slate-900 px-4 py-3 text-white">Simpan</button>
        <a href="{{ route('perusahaan.lowongans.index') }}" class="rounded-xl border px-4 py-3">Batal</a>
    </div>
</form>
@endsection
