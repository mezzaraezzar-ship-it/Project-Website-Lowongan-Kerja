@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl px-4 pb-20 sm:px-6 lg:px-8">

    {{-- HEADER --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Detail Lamaran</h1>
            <p class="mt-1 text-sm text-slate-500">
                Pelamar: <b>{{ $lamaran->pelamar->name ?? '-' }}</b>
                • Lowongan: <b>{{ $lamaran->lowongan->judul ?? '-' }}</b>
            </p>
        </div>

        <a href="{{ url()->previous() }}"
            class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-bold text-slate-700 shadow-sm transition hover:bg-slate-50">
            ← Kembali
        </a>
    </div>


    {{-- GRID --}}
    <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-12">

        {{-- LEFT SIDE (PROFIL PELAMAR) --}}
        <div class="lg:col-span-4 space-y-6">

            <div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">

                {{-- TOP --}}
                <div class="flex items-center gap-4 border-b bg-slate-50 px-6 py-5">
                    <div
                        class="h-16 w-16 overflow-hidden rounded-2xl bg-white ring-1 ring-slate-200 shadow-sm flex items-center justify-center">

                        @if(optional($lamaran->pelamar->pelamarProfile)->foto_path)
                        <img src="{{ asset('storage/' . $lamaran->pelamar->pelamarProfile->foto_path) }}"
                            class="h-full w-full object-cover" alt="Foto Pelamar">
                        @else
                        <span class="text-xl font-extrabold text-slate-600">
                            {{ strtoupper(substr($lamaran->pelamar->name ?? 'P', 0, 1)) }}
                        </span>
                        @endif

                    </div>

                    <div class="min-w-0 flex-1">
                        <div class="truncate text-base font-extrabold text-slate-900">
                            {{ $lamaran->pelamar->name ?? '-' }}
                        </div>
                        <div class="truncate text-xs text-slate-500">
                            {{ $lamaran->pelamar->email ?? '-' }}
                        </div>
                    </div>
                </div>

                {{-- INFO --}}
                <div class="px-6 py-5 space-y-3 text-sm">

                    <div class="flex items-center justify-between gap-2">
                        <span class="text-slate-500">No HP</span>
                        <span class="font-bold text-slate-800">
                            {{ $lamaran->pelamar->phone ?? '-' }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between gap-2">
                        <span class="text-slate-500">Kota</span>
                        <span class="font-bold text-slate-800">
                            {{ optional($lamaran->pelamar->pelamarProfile)->kota ?? '-' }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between gap-2">
                        <span class="text-slate-500">Pendidikan</span>
                        <span class="font-bold text-slate-800">
                            {{ optional($lamaran->pelamar->pelamarProfile)->pendidikan_terakhir ?? '-' }}
                        </span>
                    </div>

                </div>

                {{-- BUTTONS --}}
                <div class="border-t bg-white px-6 py-5 space-y-3">

                    {{-- CV --}}
                    <a href="{{ $lamaran->cv_path ? asset('storage/' . $lamaran->cv_path) : '#' }}" target="_blank"
                        class="flex w-full items-center justify-between rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-700 transition hover:border-blue-400 hover:text-blue-600 hover:shadow-md {{ !$lamaran->cv_path ? 'pointer-events-none opacity-50' : '' }}">
                        <span class="flex items-center gap-2">
                            📄 Lihat CV
                        </span>
                        <span>→</span>
                    </a>

                    {{-- SURAT LAMARAN FILE --}}
                    <a href="{{ $lamaran->surat_lamaran_path ? asset('storage/' . $lamaran->surat_lamaran_path) : '#' }}"
                        target="_blank"
                        class="flex w-full items-center justify-between rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-700 transition hover:border-indigo-400 hover:text-indigo-600 hover:shadow-md {{ !$lamaran->surat_lamaran_path ? 'pointer-events-none opacity-50' : '' }}">
                        <span class="flex items-center gap-2">
                            📝 Lihat Surat Lamaran
                        </span>
                        <span>→</span>
                    </a>

                    {{-- PORTOFOLIO --}}
                    <a href="{{ optional($lamaran->pelamar->pelamarProfile)->portfolio_url ?? '#' }}" target="_blank"
                        class="flex w-full items-center justify-between rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-700 transition hover:border-emerald-400 hover:text-emerald-700 hover:shadow-md {{ !optional($lamaran->pelamar->pelamarProfile)->portfolio_url ? 'pointer-events-none opacity-50' : '' }}">
                        <span class="flex items-center gap-2">
                            🌐 Portofolio
                        </span>
                        <span>→</span>
                    </a>

                    {{-- CHAT --}}
                    <a href="{{ route('chat.show', $lamaran->id) }}"
                        class="flex w-full items-center justify-between rounded-xl bg-cyan-600 px-4 py-3 text-sm font-extrabold text-white shadow-md transition hover:bg-cyan-700">
                        <span class="flex items-center gap-2">
                            💬 Chat Pelamar
                        </span>
                        <span>→</span>
                    </a>

                </div>
            </div>
        </div>


        {{-- RIGHT SIDE (DETAIL LAMARAN) --}}
        <div class="lg:col-span-8 space-y-6">

            {{-- STATUS --}}
            <div class="rounded-2xl border border-slate-200 bg-white shadow-sm p-6">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                    <div>
                        <div class="text-xs font-bold text-slate-500 uppercase tracking-wider">
                            Status Lamaran
                        </div>

                        <div class="mt-2 text-2xl font-extrabold text-slate-900">
                            {{ strtoupper($lamaran->status) }}
                        </div>
                    </div>

                    <div class="text-sm text-slate-500">
                        Dikirim:
                        <b class="text-slate-800">
                            {{ optional($lamaran->created_at)->format('d M Y H:i') }}
                        </b>
                    </div>
                </div>
            </div>

            {{-- SURAT LAMARAN PREVIEW --}}



            {{-- RIWAYAT STATUS --}}
            <div class="rounded-2xl border border-slate-200 bg-white shadow-sm p-6">
                <h2 class="text-lg font-extrabold text-slate-900">Riwayat Status</h2>

                <div class="mt-5 space-y-4">
                    @forelse($lamaran->histories->sortBy('created_at') as $h)
                    <div class="rounded-xl border border-slate-200 bg-white px-5 py-4">
                        <div class="flex items-center justify-between">
                            <div class="font-bold text-slate-800">
                                {{ strtoupper($h->to_status) }}
                            </div>
                            <div class="text-xs text-slate-500">
                                {{ $h->created_at->format('d M Y H:i') }}
                            </div>
                        </div>

                        @if($h->note)
                        <div class="mt-2 text-sm text-slate-600">
                            Catatan: {{ $h->note }}
                        </div>
                        @endif
                    </div>
                    @empty
                    <div class="text-sm text-slate-500">
                        Belum ada riwayat status.
                    </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>

</div>
@endsection