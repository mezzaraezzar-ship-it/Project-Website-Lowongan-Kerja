@extends('layouts.app')

@section('content')
<div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
    <div>
        <h1 class="text-2xl font-bold">Daftar Lowongan</h1>
        <p class="text-slate-600">Filter berdasarkan kata kunci dan kategori.</p>
    </div>

    <form class="flex w-full gap-2 md:w-auto" method="GET" action="{{ route('lowongans.index') }}">
        <input name="q" value="{{ $q }}" placeholder="Cari..." class="w-full rounded-xl border px-4 py-3 md:w-72" />
        <select name="category" class="rounded-xl border px-4 py-3">
            <option value="">Semua kategori</option>
            @foreach($categories as $c)
                <option value="{{ $c->slug }}" @selected($cat === $c->slug)>{{ $c->name }}</option>
            @endforeach
        </select>
        <button class="rounded-xl bg-slate-900 px-4 py-3 text-white">Terapkan</button>
    </form>
</div>

<div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-3">
    @forelse($lowongans as $l)
        <a href="{{ route('lowongans.show', $l) }}" class="rounded-2xl border bg-white p-5 shadow-sm hover:shadow">
            <div class="text-lg font-semibold">{{ $l->judul }}</div>
            <div class="mt-1 text-sm text-slate-600">{{ $l->perusahaan->nama_perusahaan ?? '-' }}</div>
            <div class="mt-2 text-sm text-slate-500">{{ $l->lokasi }} • {{ strtoupper($l->tipe_lokasi) }}</div>
        </a>
    @empty
        <div class="rounded-2xl border bg-white p-6 text-slate-600">Belum ada lowongan.</div>
    @endforelse
</div>

<div class="mt-6">
    {{ $lowongans->links() }}
</div>
@endsection
