@extends('layouts.app')

@section('title', 'Masuk - JobFinder')

@section('content')
<div class="relative flex min-h-[80vh] items-center justify-center overflow-hidden py-10">

    {{-- Background Decoration (Blobs) --}}
    <div class="absolute -left-10 top-20 h-72 w-72 rounded-full bg-blue-400/20 blur-[100px]"></div>
    <div class="absolute -right-10 bottom-20 h-72 w-72 rounded-full bg-indigo-400/20 blur-[100px]"></div>

    <div class="relative w-full max-w-md px-4">
        <div class="overflow-hidden rounded-[2rem] border border-slate-100 bg-white shadow-2xl shadow-blue-900/10">
            <div class="p-8 sm:p-10">

                {{-- Header / Logo --}}
                <div class="text-center">
                    <a href="{{ route('home') }}"
                        class="mx-auto inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-600 text-white shadow-lg shadow-blue-500/30 transition-transform hover:scale-105">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                            stroke="currentColor" class="h-8 w-8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </a>
                    <h1 class="mt-6 text-2xl font-extrabold text-slate-900">Selamat Datang Kembali!</h1>
                    <p class="mt-2 text-sm text-slate-500">Silakan login untuk mengelola karirmu.</p>
                </div>

                {{-- Alert Messages --}}
                @if (session('status'))
                <div
                    class="mt-6 flex items-center gap-3 rounded-xl border border-emerald-100 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    {{ session('status') }}
                </div>
                @endif

                @if ($errors->any())
                <div class="mt-6 rounded-xl border border-red-100 bg-red-50 p-4 text-sm text-red-600">
                    <div class="flex items-center gap-2 font-bold">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Login Gagal
                    </div>
                    <ul class="mt-2 list-inside list-disc space-y-1 pl-1 text-xs opacity-90">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                {{-- Form --}}
                <form class="mt-8 space-y-5" method="POST" action="{{ route('login') }}">
                    @csrf

                    {{-- Email Input --}}
                    <div>
                        <label class="mb-1.5 block text-sm font-bold text-slate-700">Email Address</label>
                        <div class="relative">
                            <div
                                class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                                </svg>
                            </div>
                            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3.5 pl-11 pr-4 text-sm font-medium text-slate-900 placeholder-slate-400 transition-colors focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-blue-500/10"
                                placeholder="nama@email.com">
                        </div>
                    </div>

                    {{-- Password Input --}}
                    <div>
                        <div class="mb-1.5 flex items-center justify-between">
                            <label class="text-sm font-bold text-slate-700">Password</label>
                            @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                                class="text-xs font-semibold text-blue-600 hover:text-blue-700 hover:underline">
                                Lupa password?
                            </a>
                            @endif
                        </div>
                        <div class="relative">
                            <div
                                class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <input type="password" name="password" required
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3.5 pl-11 pr-4 text-sm font-medium text-slate-900 placeholder-slate-400 transition-colors focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-blue-500/10"
                                placeholder="••••••••">
                        </div>
                    </div>

                    {{-- Remember Me --}}
                    <div class="flex items-center">
                        <input id="remember-me" name="remember" type="checkbox"
                            class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                        <label for="remember-me" class="ml-2 block text-sm text-slate-600">
                            Ingat saya di perangkat ini
                        </label>
                    </div>

                    {{-- Submit Button --}}
                    <button type="submit"
                        class="group relative flex w-full justify-center rounded-xl bg-blue-600 py-3.5 text-sm font-bold text-white shadow-lg shadow-blue-600/30 transition-all hover:bg-blue-700 hover:shadow-blue-600/40 active:scale-[0.98]">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                            <svg class="h-5 w-5 text-blue-300 group-hover:text-blue-200"
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                                aria-hidden="true">
                                <path fill-rule="evenodd"
                                    d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z"
                                    clip-rule="evenodd" />
                            </svg>
                        </span>
                        Masuk Sekarang
                    </button>
                </form>

                {{-- Footer --}}
                <div class="mt-8 text-center text-sm text-slate-500">
                    Belum memiliki akun?
                    <a href="{{ route('register') }}"
                        class="font-bold text-blue-600 transition-colors hover:text-blue-700 hover:underline">
                        Daftar Gratis
                    </a>
                </div>
            </div>
        </div>

        {{-- Copyright Text --}}
        <p class="mt-8 text-center text-xs text-slate-400">
            &copy; {{ date('Y') }} JobFinder Inc. Aman & Terpercaya.
        </p>
    </div>
</div>
@endsection