@extends('layouts.app')

@section('content')
<div class="flex items-end justify-between">
    <div>
        <h1 class="text-2xl font-bold">Lowongan Tersimpan</h1>
        <p class="mt-1 text-slate-600">Daftar lowongan yang kamu simpan untuk dilihat nanti.</p>
    </div>
    <a href="{{ route('lowongans.index') }}" class="underline">Cari Lowongan</a>
</div>

<div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-3">
    @forelse($items as $l)
        <div class="rounded-2xl border bg-white p-5 shadow-sm">
            <a href="{{ route('lowongans.show', $l) }}" class="block">
                <div class="text-lg font-semibold">{{ $l->judul }}</div>
                <div class="mt-1 text-sm text-slate-600">{{ $l->perusahaan->nama_perusahaan ?? '-' }}</div>
                <div class="mt-2 text-sm text-slate-500">{{ $l->lokasi }} • {{ strtoupper($l->tipe_lokasi) }}</div>
            </a>

            <div class="mt-4 flex gap-2">
                <form method="POST" action="{{ route('lowongans.save', $l) }}">
                    @csrf
                    <button class="rounded-xl border px-4 py-2">Unsave</button>
                </form>
                <a href="{{ route('lowongans.show', $l) }}" class="rounded-xl bg-slate-900 px-4 py-2 text-white">Detail</a>
            </div>
        </div>
    @empty
        <div class="rounded-2xl border bg-white p-6 text-slate-600">Belum ada lowongan yang tersimpan.</div>
    @endforelse
</div>

<div class="mt-6">
    {{ $items->links() }}
</div>
@endsection
