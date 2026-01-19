@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-7xl px-4 pb-16 sm:px-6">

        {{-- HERO --}}
        <div class="relative overflow-hidden rounded-[2.5rem] bg-blue-900 p-8 shadow-2xl md:p-12"
            style="background: radial-gradient(circle at top right, #3b82f6 0%, #1e3a8a 100%);">

            <div class="absolute inset-0 opacity-10"
                style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 24px 24px;">
            </div>

            <div class="relative z-10 flex flex-col gap-8 md:flex-row md:items-end">

                {{-- LEFT --}}
                <div class="flex-1 space-y-6">

                    {{-- BADGE --}}
                    <div class="flex flex-wrap gap-3">
                        <span
                            class="rounded-full bg-blue-500/20 px-4 py-1.5 text-xs font-bold text-blue-100 border border-blue-400/20">
                            {{ $lowongan->tipe_kerja ?? 'Full Time' }}
                        </span>
                        <span
                            class="rounded-full bg-indigo-500/20 px-4 py-1.5 text-xs font-bold text-indigo-100 border border-indigo-400/20">
                            {{ strtoupper($lowongan->tipe_lokasi ?? 'ONSITE') }}
                        </span>
                    </div>

                    {{-- TITLE --}}
                    <div>
                        <h1 class="text-4xl font-extrabold text-white md:text-5xl">
                            {{ $lowongan->judul }}
                        </h1>

                        <div class="mt-4 flex items-center gap-3">
                            <div
                                class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 text-lg font-bold text-white">
                                {{ substr($lowongan->perusahaan->nama_perusahaan ?? 'P', 0, 1) }}
                            </div>
                            <span class="text-xl text-blue-100">
                                {{ $lowongan->perusahaan->nama_perusahaan ?? 'Perusahaan' }}
                            </span>
                        </div>
                    </div>

                    {{-- META --}}
                    <div class="flex flex-wrap gap-6 text-sm font-medium text-blue-200/80">
                        <div>📍 {{ $lowongan->lokasi }}</div>
                        <div>🕒 {{ $lowongan->created_at->diffForHumans() }}</div>

                        {{-- GAJI --}}
                        <div>
                            💰
                            @if($lowongan->gaji_min && $lowongan->gaji_max)
                                Rp {{ number_format($lowongan->gaji_min, 0, ',', '.') }}
                                – Rp {{ number_format($lowongan->gaji_max, 0, ',', '.') }}
                            @elseif($lowongan->gaji_min)
                                Mulai Rp {{ number_format($lowongan->gaji_min, 0, ',', '.') }}
                            @else
                                Gaji dirahasiakan
                            @endif
                        </div>
                    </div>
                </div>

                {{-- ACTION --}}
                <div class="flex-shrink-0">
                    @auth
                        @if(auth()->user()->role === 'pelamar')
                            <div class="flex items-center gap-3">

                                {{-- SIMPAN --}}
                                <form method="POST" action="{{ route('lowongans.save', $lowongan) }}">
                                    @csrf
                                    <button type="submit"
                                        class="flex h-14 w-14 items-center justify-center rounded-xl border border-white/30 bg-white/10 text-white backdrop-blur hover:bg-white hover:text-blue-900 transition">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            class="h-6 w-6 {{ $isSaved ? 'fill-yellow-400 text-yellow-400' : '' }}"
                                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                                        </svg>
                                    </button>
                                </form>

                                {{-- LAMAR --}}
                                <a href="{{ route('lowongans.apply.form', $lowongan) }}"
                                    class="rounded-xl bg-white px-8 py-4 text-lg font-bold text-blue-900 shadow hover:bg-blue-50 transition">
                                    Lamar Sekarang
                                </a>
                            </div>
                        @else
                            <div class="rounded-xl bg-amber-50 px-6 py-4 text-amber-800 border border-amber-100">
                                Hanya akun <b>Pelamar</b> yang dapat melamar.
                            </div>
                        @endif
                    @else
                        <a href="{{ route('login') }}"
                            class="rounded-xl bg-white px-8 py-4 text-lg font-bold text-blue-900 shadow">
                            Login untuk Melamar
                        </a>
                    @endauth
                </div>

            </div>
        </div>

        {{-- CONTENT --}}
        <div class="mt-12 grid grid-cols-1 gap-10 lg:grid-cols-12">

            {{-- LEFT CONTENT --}}
            <div class="lg:col-span-8 space-y-8">

                <div class="rounded-[2rem] bg-white p-8 shadow">
                    <h2 class="mb-4 text-xl font-bold">Deskripsi Pekerjaan</h2>
                    <div class="prose text-slate-600 max-w-none">
                        {!! nl2br(e($lowongan->deskripsi)) !!}
                    </div>
                </div>

                <div class="rounded-[2rem] bg-white p-8 shadow">
                    <h2 class="mb-4 text-xl font-bold">Kualifikasi</h2>
                    <div class="prose text-slate-600 max-w-none">
                        {!! nl2br(e($lowongan->kualifikasi)) !!}
                    </div>
                </div>

            </div>

            {{-- SIDEBAR --}}
            <div class="lg:col-span-4">
                <div class="sticky top-24 space-y-4">

                    <h3 class="text-lg font-bold">Lowongan Lainnya</h3>

                    @forelse($relatedLowongans ?? [] as $related)
                        <a href="{{ route('lowongans.show', $related) }}"
                            class="block rounded-xl border bg-white p-4 shadow hover:border-blue-300 transition">
                            <div class="font-bold">{{ $related->judul }}</div>
                            <div class="text-sm text-slate-500">
                                {{ $related->perusahaan->nama_perusahaan }}
                            </div>
                            <div class="text-xs text-slate-400 mt-1">
                                📍 {{ $related->lokasi }}
                            </div>
                        </a>
                    @empty
                        <div class="text-sm text-slate-400">
                            Tidak ada lowongan lain.
                        </div>
                    @endforelse

                </div>
            </div>

        </div>
    </div>
@endsection