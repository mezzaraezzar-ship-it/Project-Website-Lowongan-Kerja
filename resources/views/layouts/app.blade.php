<!doctype html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'JobFinder - Karir Impian' }}</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="min-h-screen bg-slate-50 text-slate-900 antialiased selection:bg-blue-100 selection:text-blue-900">

    @php
        $role = auth()->check() ? auth()->user()->role : null;
        $is = fn($name) => request()->routeIs($name);

        // Style untuk menu Sidebar
        $item = fn($active = false) => $active
            ? 'group flex items-center gap-3 rounded-xl bg-blue-50 px-4 py-3.5 text-sm font-bold text-blue-600 shadow-sm ring-1
            ring-blue-100 transition-all'
            : 'group flex items-center gap-3 rounded-xl px-4 py-3.5 text-sm font-medium text-slate-600 transition-all
            hover:bg-white hover:text-blue-600 hover:shadow-md hover:shadow-blue-900/5 hover:ring-1 hover:ring-slate-100';
    @endphp

    <div class="flex min-h-screen w-full">

        {{-- SIDEBAR (Desktop Only) --}}
        @auth
            <aside class="hidden w-72 shrink-0 flex-col border-r border-slate-200/60 bg-white/50 backdrop-blur-xl md:flex">

                {{-- BRAND --}}
                <div class="flex items-center gap-3 px-6 py-6">
                    <div
                        class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-blue-600 to-indigo-600 text-white shadow-lg shadow-blue-500/30">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                            stroke="currentColor" class="h-6 w-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <div class="font-extrabold tracking-tight text-slate-900">JobFinder</div>
                        <div class="text-[10px] font-semibold uppercase tracking-wider text-blue-600">Dashboard</div>
                    </div>
                </div>

                {{-- USER PROFILE CARD --}}
                <div class="px-4 pb-2">
                    <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
                        <div class="text-xs font-medium text-slate-400">Login sebagai</div>
                        <div class="mt-0.5 truncate font-bold text-slate-800">{{ auth()->user()->name }}</div>
                        <span
                            class="mt-2 inline-flex items-center rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-bold uppercase tracking-wide text-blue-700 ring-1 ring-blue-100">
                            {{ $role }}
                        </span>
                    </div>
                </div>

                {{-- MENU LIST --}}
                <nav class="flex-1 space-y-1 overflow-y-auto px-4 py-4 scrollbar-hide">

                    {{-- ADMIN --}}
                    @if ($role === 'admin')
                        <div class="mb-2 px-4 text-xs font-bold uppercase tracking-wider text-slate-400">Admin Menu</div>
                        <a href="{{ route('admin.dashboard') }}" class="{{ $item($is('admin.dashboard')) }}">
                            <svg class="h-5 w-5 opacity-70 transition-colors group-hover:text-blue-500" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                            </svg>
                            Dashboard
                        </a>
                        <a href="{{ route('admin.perusahaans.index') }}" class="{{ $item($is('admin.perusahaans.*')) }}">
                            <svg class="h-5 w-5 opacity-70 transition-colors group-hover:text-blue-500" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Verifikasi Perusahaan
                        </a>

                        {{-- PERUSAHAAN --}}
                    @elseif ($role === 'perusahaan')
                        <div class="mb-2 px-4 text-xs font-bold uppercase tracking-wider text-slate-400">Employer Menu</div>
                        <a href="{{ route('perusahaan.dashboard') }}" class="{{ $item($is('perusahaan.dashboard')) }}">
                            <svg class="h-5 w-5 opacity-70 transition-colors group-hover:text-blue-500" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            Dashboard
                        </a>
                        <a href="{{ route('perusahaan.lowongans.index') }}" class="{{ $item($is('perusahaan.lowongans.*')) }}">
                            <svg class="h-5 w-5 opacity-70 transition-colors group-hover:text-blue-500" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            Lowongan Saya
                        </a>
                        <a href="{{ route('perusahaan.kandidat.index') }}" class="{{ $item($is('perusahaan.kandidat.*')) }}">
                            <svg class="h-5 w-5 opacity-70 transition-colors group-hover:text-blue-500" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            Kandidat
                        </a>

                        {{-- PELAMAR --}}
                    @else
                        <div class="mb-2 px-4 text-xs font-bold uppercase tracking-wider text-slate-400">Job Seeker</div>
                        <a href="{{ route('pelamar.dashboard') }}" class="{{ $item($is('pelamar.dashboard')) }}">
                            <svg class="h-5 w-5 opacity-70 transition-colors group-hover:text-blue-500" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            Home
                        </a>
                        <a href="{{ route('pelamar.lamarans.index') }}" class="{{ $item($is('pelamar.lamarans.*')) }}">
                            <svg class="h-5 w-5 opacity-70 transition-colors group-hover:text-blue-500" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Lamaran Saya
                        </a>
                        <a href="{{ route('pelamar.saved.index') }}" class="{{ $item($is('pelamar.saved.*')) }}">
                            <svg class="h-5 w-5 opacity-70 transition-colors group-hover:text-blue-500" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                            </svg>
                            Disimpan
                        </a>
                        <a href="{{ route('pelamar.profile.edit') }}" class="{{ $item($is('pelamar.profile.*')) }}">
                            <svg class="h-5 w-5 opacity-70 transition-colors group-hover:text-blue-500" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            Profil Saya
                        </a>
                    @endif
                </nav>

                {{-- FOOTER SIDEBAR --}}

            </aside>
        @endauth

        {{-- MAIN CONTENT WRAPPER --}}
        <div class="flex min-w-0 flex-1 flex-col">

            {{-- HEADER / NAVBAR --}}
            <header class="sticky top-0 z-40 w-full border-b border-slate-200/60 bg-white/80 backdrop-blur-md">
                <div class="flex h-20 items-center justify-between px-4 sm:px-6 lg:px-8">

                    {{-- Logo Area (Link to Home) --}}
                    <a href="{{ route('home') }}" class="group flex items-center gap-2.5">
                        <span
                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-blue-600 to-indigo-600 text-white shadow-lg shadow-blue-500/30 transition-transform group-hover:scale-110 group-hover:rotate-3">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                                stroke="currentColor" class="h-6 w-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </span>
                        <span
                            class="text-xl font-extrabold tracking-tight text-slate-900 group-hover:text-blue-600 transition-colors">
                            JobFinder
                        </span>
                    </a>

                    {{-- Right Side Actions --}}
                    <div class="flex items-center gap-4">
                        @guest
                            <div class="hidden items-center gap-2 sm:flex">
                                <a href="{{ route('login') }}"
                                    class="rounded-xl px-5 py-2.5 text-sm font-bold text-slate-600 hover:bg-slate-50 hover:text-blue-600 transition-colors">
                                    Masuk
                                </a>
                                <a href="{{ route('register') }}"
                                    class="rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-blue-600/20 transition-all hover:bg-blue-700 hover:scale-105 hover:shadow-blue-600/40">
                                    Daftar Sekarang
                                </a>
                            </div>

                            {{-- Mobile Menu Button (Mockup) --}}
                            <a href="{{ route('login') }}"
                                class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 sm:hidden">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                                </svg>
                            </a>
                        @else
                            {{-- Mobile Toggle / User Name --}}
                            <div class="border-t flex items-center justify-center gap-2 border-slate-100 px-4 py-4">
                                <div class="flex justify-start ml-6">
                                    <a href="{{ route('lowongans.index') }}"
                                        class="group flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-700 transition-all hover:border-blue-300 hover:text-blue-600 hover:shadow-md -translate-x-8">

                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            class="h-4 w-4 text-slate-400 group-hover:text-blue-500" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                        Cari Lowongan
                                    </a>
                                </div>


                                <form method="POST" action="{{ route('logout') }}" class="">
                                    @csrf
                                    <button
                                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-slate-900 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-slate-900/10 transition-all hover:bg-red-600 hover:shadow-red-600/20">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                        </svg>
                                        Logout
                                    </button>
                                </form>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="hidden text-sm font-medium text-slate-500 sm:block">Halo, <span
                                        class="font-bold text-slate-900">{{ auth()->user()->name }}</span></span>
                                <div
                                    class="h-10 w-10 overflow-hidden rounded-full bg-slate-100 ring-2 ring-white shadow-sm">
                                    <svg class="h-full w-full text-slate-400" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                </div>
                            </div>

                        @endguest
                    </div>
                </div>
            </header>

            {{-- CONTENT --}}
            <main class="flex-1 px-4 py-8 sm:px-6 lg:px-8">
                @yield('content')
            </main>

            {{-- FOOTER --}}
            <footer class="mt-auto border-t border-slate-200 bg-white py-8">
                <div class="px-4 text-center sm:px-6 lg:px-8">
                    <p class="text-sm text-slate-500">
                        &copy; {{ date('Y') }} <span class="font-bold text-slate-700">JobFinder Inc</span>. All rights
                        reserved.
                    </p>
                </div>
            </footer>
        </div>
    </div>
</body>

</html>