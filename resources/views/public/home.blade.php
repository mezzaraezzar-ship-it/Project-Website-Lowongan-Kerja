@extends('layouts.app')

@section('content')
{{-- HERO SECTION --}}
<div class="relative overflow-hidden rounded-[2.5rem] bg-slate-900 px-6 pb-24 pt-20 text-center shadow-2xl sm:px-12"
    style="background: radial-gradient(125% 125% at 50% 10%, #1e1e2f 40%, #1e3a8a 100%);">

    {{-- Animated Background Elements --}}
    <div class="absolute inset-0 z-0 opacity-20"
        style="background-image: radial-gradient(#60a5fa 1px, transparent 1px); background-size: 32px 32px;"></div>
    <div class="absolute -right-24 -top-24 h-96 w-96 rounded-full bg-blue-600/30 blur-[100px]"></div>
    <div class="absolute -bottom-24 -left-24 h-96 w-96 rounded-full bg-indigo-600/30 blur-[100px]"></div>

    <div class="relative z-10 mx-auto max-w-5xl">
        {{-- Badge --}}
        <span
            class="inline-flex items-center gap-2 rounded-full border border-blue-400/30 bg-blue-500/10 px-5 py-2 text-sm font-medium text-blue-200 backdrop-blur-md transition hover:bg-blue-500/20">
            <span class="relative flex h-2 w-2">
                <span
                    class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-500"></span>
            </span>
            Platform Karir #1 Indonesia
        </span>

        {{-- Headline --}}
        <h1 class="mt-8 text-5xl font-extrabold tracking-tight text-white md:text-7xl">
            Temukan Karir <span
                class="bg-gradient-to-r from-blue-400 to-indigo-400 bg-clip-text text-transparent">Impianmu</span><br>
            Bersama JobFinder
        </h1>

        <p class="mx-auto mt-6 max-w-2xl text-lg text-slate-300 md:text-xl">
            Akses ribuan lowongan kerja dari startup hingga korporat global.<br class="hidden md:block">
            Bangun masa depan profesionalmu sekarang.
        </p>

        {{-- Search Bar --}}
        <div class="mx-auto mt-12 max-w-4xl">
            <form
                class="group relative flex flex-col gap-2 rounded-3xl bg-white/5 p-2 ring-1 ring-white/10 backdrop-blur-xl transition-all focus-within:bg-white/10 focus-within:ring-blue-400/50 hover:bg-white/10 md:flex-row md:items-center"
                method="GET" action="{{ route('home') }}">

                {{-- Input Keyword --}}
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-5 flex items-center text-blue-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input name="q" value="{{ $q }}" placeholder="Posisi, skill, atau perusahaan..."
                        class="w-full border-none bg-transparent py-4 pl-14 pr-4 text-white placeholder-slate-400 focus:ring-0 sm:text-lg" />
                </div>

                {{-- Divider --}}
                <div class="hidden h-10 w-px bg-white/10 md:block"></div>

                {{-- Input Lokasi (Readonly mockup) --}}
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-5 flex items-center text-blue-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        </svg>
                    </div>
                    <input placeholder="Semua Lokasi"
                        class="w-full border-none bg-transparent py-4 pl-14 pr-4 text-white placeholder-slate-400 focus:ring-0 sm:text-lg"
                        readonly />
                </div>

                {{-- Button --}}
                <button
                    class="rounded-2xl bg-blue-600 px-8 py-4 font-bold text-white shadow-lg shadow-blue-600/30 transition-all hover:scale-[1.02] hover:bg-blue-500 hover:shadow-blue-500/40 active:scale-95">
                    Cari Kerja
                </button>
            </form>
        </div>
    </div>
</div>

{{-- LOWONGAN LIST --}}
<div class="mt-20 px-4 sm:px-6 lg:px-8">
    <div class="mb-10 flex flex-col items-end justify-between gap-4 border-b border-slate-200 pb-4 sm:flex-row">
        <div>
            <h2 class="text-3xl font-bold text-slate-900">Lowongan Terbaru</h2>
            <p class="mt-2 text-slate-500">Rekomendasi pekerjaan berdasarkan profilmu</p>
        </div>
        <a href="#"
            class="group flex items-center gap-1 text-sm font-semibold text-blue-600 transition-colors hover:text-blue-700">
            Lihat Semua Lowongan
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform group-hover:translate-x-1"
                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
            </svg>
        </a>
    </div>

    <div class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
        @foreach($lowongans as $l)
        <div
            class="group relative flex flex-col justify-between rounded-[2rem] border border-slate-100 bg-white p-2 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-blue-100 hover:shadow-2xl hover:shadow-blue-900/5">

            {{-- Card Body --}}
            <div class="p-6">
                <div class="mb-6 flex items-start justify-between">
                    <div
                        class="flex h-16 w-16 flex-shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-50 to-indigo-50 text-2xl font-bold text-blue-600 shadow-sm ring-1 ring-blue-100">
                        {{ substr($l->perusahaan->nama_perusahaan ?? 'J', 0, 1) }}
                    </div>
                    <span
                        class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold uppercase tracking-wider text-blue-600 ring-1 ring-blue-100">
                        {{ $l->tipe_lokasi ?? 'Remote' }}
                    </span>
                </div>

                <a href="{{ route('lowongans.show', $l) }}" class="block">
                    <h3
                        class="line-clamp-2 text-xl font-bold text-slate-900 transition-colors group-hover:text-blue-600">
                        {{ $l->judul }}
                    </h3>
                    <p class="mt-2 text-sm font-medium text-slate-500">
                        {{ $l->perusahaan->nama_perusahaan ?? 'Perusahaan Anonim' }}
                    </p>
                </a>

                <div class="mt-6 flex flex-wrap gap-2">
                    <div
                        class="inline-flex items-center gap-1.5 rounded-lg bg-slate-50 px-2.5 py-1.5 text-xs font-medium text-slate-600 ring-1 ring-slate-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-slate-400" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        </svg>
                        {{ $l->lokasi }}
                    </div>
                    <div
                        class="inline-flex items-center gap-1.5 rounded-lg bg-slate-50 px-2.5 py-1.5 text-xs font-medium text-slate-600 ring-1 ring-slate-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-slate-400" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        {{ optional($l->published_at)->diffForHumans() }}
                    </div>
                </div>
            </div>

            {{-- Card Footer --}}
            <div class="mt-2 p-2">
                <a href="{{ route('lowongans.show', $l) }}"
                    class="flex w-full items-center justify-center gap-2 rounded-2xl bg-slate-900 py-3.5 text-sm font-bold text-white transition-all hover:bg-blue-600 group-hover:shadow-lg group-hover:shadow-blue-500/25">
                    Lihat Detail
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>
            </div>
        </div>
        @endforeach
    </div>
</div>

{{-- PAGINATION MANUAL (INLINE) --}}
@if ($lowongans->hasPages())
<div class="mt-20 flex flex-col items-center justify-center pb-24">

    <div class="flex items-center gap-3 rounded-full bg-white p-2 shadow-lg shadow-blue-900/5 ring-1 ring-slate-100">

        @if ($lowongans->onFirstPage())
        <span
            class="flex h-12 w-12 items-center justify-center rounded-full bg-slate-50 text-slate-300 cursor-not-allowed">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
            </svg>
        </span>
        @else
        <a href="{{ $lowongans->previousPageUrl() }}"
            class="group flex h-12 w-12 items-center justify-center rounded-full bg-white text-slate-600 transition-all hover:bg-blue-600 hover:text-white hover:shadow-md ring-1 ring-slate-200 hover:ring-blue-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transition-transform group-hover:-translate-x-1"
                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
            </svg>
        </a>
        @endif

        <div class="hidden px-6 text-center sm:block">
            <span class="block text-xs font-bold uppercase tracking-wider text-slate-400">Halaman</span>
            <span class="text-lg font-extrabold text-blue-600">
                {{ $lowongans->currentPage() }}
                <span class="mx-1 text-slate-300">/</span>
                {{ $lowongans->lastPage() }}
            </span>
        </div>

        <div class="block px-4 sm:hidden">
            <span class="text-sm font-bold text-slate-700">
                {{ $lowongans->currentPage() }} <span class="text-slate-400">/</span> {{ $lowongans->lastPage() }}
            </span>
        </div>

        @if ($lowongans->hasMorePages())
        <a href="{{ $lowongans->nextPageUrl() }}"
            class="group flex h-12 w-12 items-center justify-center rounded-full bg-white text-slate-600 transition-all hover:bg-blue-600 hover:text-white hover:shadow-md ring-1 ring-slate-200 hover:ring-blue-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transition-transform group-hover:translate-x-1"
                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
            </svg>
        </a>
        @else
        <span
            class="flex h-12 w-12 items-center justify-center rounded-full bg-slate-50 text-slate-300 cursor-not-allowed">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
            </svg>
        </span>
        @endif

    </div>

    <p class="mt-4 text-sm font-medium text-slate-400">
        Menampilkan <span class="text-slate-700">{{ $lowongans->firstItem() }}-{{ $lowongans->lastItem() }}</span> dari
        <span class="text-slate-700">{{ $lowongans->total() }}</span> lowongan
    </p>
</div>
@endif
@endsection