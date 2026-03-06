@extends('layouts.app')

@section('title', 'Daftar Akun Baru')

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
                    <div
                        class="mx-auto inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-600 text-white shadow-lg shadow-blue-500/30">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                            stroke="currentColor" class="h-8 w-8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                    </div>
                    <h1 class="mt-6 text-2xl font-extrabold text-slate-900">Buat Akun Baru</h1>
                    <p class="mt-2 text-sm text-slate-500">Mulai perjalanan karirmu bersama JobFinder.</p>
                </div>

                {{-- Error Summary --}}
                @if ($errors->any())
                <div class="mt-6 rounded-xl border border-red-100 bg-red-50 p-4 text-sm text-red-600">
                    <div class="flex items-center gap-2 font-bold">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        Pendaftaran Gagal
                    </div>
                    <ul class="mt-2 list-inside list-disc space-y-1 pl-1 text-xs opacity-90">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                {{-- Form --}}
                <form class="mt-8 space-y-5" method="POST" action="{{ route('register.store') }}">
                    @csrf

                    {{-- Nama Lengkap --}}
                    <div>
                        <label class="mb-1.5 block text-sm font-bold text-slate-700">Nama Lengkap</label>
                        <div class="relative">
                            <div
                                class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <input type="text" name="name" value="{{ old('name') }}" required autofocus
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3.5 pl-11 pr-4 text-sm font-medium text-slate-900 placeholder-slate-400 transition-colors focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-blue-500/10"
                                placeholder="Contoh: Budi Santoso">
                        </div>
                    </div>

                    {{-- Email --}}
                    <div>
                        <label class="mb-1.5 block text-sm font-bold text-slate-700">Alamat Email</label>
                        <div class="relative">
                            <div
                                class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                                </svg>
                            </div>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3.5 pl-11 pr-4 text-sm font-medium text-slate-900 placeholder-slate-400 transition-colors focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-blue-500/10"
                                placeholder="nama@email.com">
                        </div>
                    </div>

                    {{-- PILIH ROLE --}}
                    <div>
                        <label class="mb-2 block text-sm font-bold text-slate-700">
                            Daftar Sebagai
                        </label>

                        <div class="grid grid-cols-2 gap-3">

                            {{-- PELAMAR --}}
                            <label
                                class="relative flex cursor-pointer items-center gap-3 rounded-xl border p-4 text-sm font-semibold transition
            {{ old('role','pelamar') == 'pelamar' ? 'border-blue-500 bg-blue-50' : 'border-slate-200 bg-slate-50/50' }}">
                                <input type="radio" name="role" id="role-pelamar" value="pelamar" class="peer hidden"
                                    {{ old('role','pelamar') == 'pelamar' ? 'checked' : '' }} required>

                                <span
                                    class="h-4 w-4 rounded-full border-2 peer-checked:bg-blue-600 peer-checked:border-blue-600"></span>

                                <div>
                                    <div class="font-bold">Pelamar</div>
                                    <div class="text-xs text-slate-500">Cari & lamar pekerjaan</div>
                                </div>
                            </label>

                            {{-- PERUSAHAAN --}}
                            <label class="relative flex cursor-pointer items-center gap-3 rounded-xl border p-4 text-sm font-semibold transition
            {{ old('role') == 'perusahaan' ? 'border-indigo-500 bg-indigo-50' : 'border-slate-200 bg-slate-50/50' }}">
                                <input type="radio" name="role" id="role-perusahaan" value="perusahaan"
                                    class="peer hidden" {{ old('role') == 'perusahaan' ? 'checked' : '' }} required>

                                <span
                                    class="h-4 w-4 rounded-full border-2 peer-checked:bg-indigo-600 peer-checked:border-indigo-600"></span>

                                <div>
                                    <div class="font-bold">Perusahaan</div>
                                    <div class="text-xs text-slate-500">Pasang lowongan kerja</div>
                                </div>
                            </label>

                        </div>
                    </div>

                    {{-- FORM PERUSAHAAN (MUNCUL JIKA ROLE = PERUSAHAAN) --}}
                    <div id="form-perusahaan" class="mt-6 hidden space-y-5">

                        <h3 class="text-sm font-extrabold text-slate-800">
                            Informasi Perusahaan
                        </h3>

                        {{-- Nama Perusahaan --}}
                        <div>
                            <label class="block text-sm font-bold text-slate-700">Nama Perusahaan</label>
                            <input type="text" name="nama_perusahaan" value="{{ old('nama_perusahaan') }}"
                                class="mt-1 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                                placeholder="PT Contoh Sukses Makmur">
                        </div>

                        {{-- Email Kantor --}}
                        <div>
                            <label class="block text-sm font-bold text-slate-700">Email Kantor</label>
                            <input type="email" name="email_kantor" value="{{ old('email_kantor') }}"
                                class="mt-1 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm"
                                placeholder="hr@perusahaan.com">
                        </div>

                        {{-- Telepon --}}
                        <div>
                            <label class="block text-sm font-bold text-slate-700">Telepon</label>
                            <input type="text" name="telepon" value="{{ old('telepon') }}"
                                class="mt-1 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm"
                                placeholder="08xxxxxxxxxx">
                        </div>

                        {{-- Alamat --}}
                        <div>
                            <label class="block text-sm font-bold text-slate-700">Alamat</label>
                            <textarea name="alamat" rows="3"
                                class="mt-1 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm"
                                placeholder="Alamat lengkap perusahaan">{{ old('alamat') }}</textarea>
                        </div>

                        {{-- Kota & Provinsi --}}
                        <div class="grid grid-cols-2 gap-4">
                            <input type="text" name="kota" placeholder="Kota" value="{{ old('kota') }}"
                                class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm">
                            <input type="text" name="provinsi" placeholder="Provinsi" value="{{ old('provinsi') }}"
                                class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm">
                        </div>

                        {{-- Website --}}
                        <div>
                            <label class="block text-sm font-bold text-slate-700">Website (Opsional)</label>
                            <input type="url" name="website" value="{{ old('website') }}"
                                class="mt-1 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm"
                                placeholder="https://perusahaan.com">
                        </div>

                        {{-- Deskripsi --}}
                        <div>
                            <label class="block text-sm font-bold text-slate-700">Deskripsi Perusahaan</label>
                            <textarea name="deskripsi" rows="4"
                                class="mt-1 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm"
                                placeholder="Jelaskan singkat tentang perusahaan">{{ old('deskripsi') }}</textarea>
                        </div>

                    </div>



                    {{-- Password --}}
                    <div>
                        <label class="mb-1.5 block text-sm font-bold text-slate-700">Password</label>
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
                                placeholder="Minimal 8 karakter">
                        </div>
                    </div>

                    {{-- Konfirmasi Password --}}
                    <div>
                        <label class="mb-1.5 block text-sm font-bold text-slate-700">Konfirmasi Password</label>
                        <div class="relative">
                            <div
                                class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                            </div>
                            <input type="password" name="password_confirmation" required
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-3.5 pl-11 pr-4 text-sm font-medium text-slate-900 placeholder-slate-400 transition-colors focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-blue-500/10"
                                placeholder="Ulangi password">
                        </div>
                    </div>

                    {{-- Submit Button --}}
                    <button type="submit"
                        class="group relative flex w-full justify-center rounded-xl bg-blue-600 py-3.5 text-sm font-bold text-white shadow-lg shadow-blue-600/30 transition-all hover:bg-blue-700 hover:shadow-blue-600/40 active:scale-[0.98]">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                            <svg class="h-5 w-5 text-blue-300 group-hover:text-blue-200"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                            </svg>
                        </span>
                        Daftar Sekarang
                    </button>
                </form>

                {{-- Footer --}}
                <div class="mt-8 text-center text-sm text-slate-500">
                    Sudah punya akun?
                    <a href="{{ route('login') }}"
                        class="font-bold text-blue-600 transition-colors hover:text-blue-700 hover:underline">
                        Masuk disini
                    </a>
                </div>
            </div>
        </div>

        {{-- Terms Text --}}
        <p class="mt-8 text-center text-xs text-slate-400">
            Dengan mendaftar, Anda menyetujui <a href="#" class="underline hover:text-slate-500">Syarat & Ketentuan</a>
            kami.
        </p>
    </div>
</div>
@endsection
<script>
document.addEventListener('DOMContentLoaded', function() {
    const roleInputs = document.querySelectorAll('input[name="role"]');
    const formPerusahaan = document.getElementById('form-perusahaan');

    function toggleForm() {
        const selected = document.querySelector('input[name="role"]:checked');
        if (selected && selected.value === 'perusahaan') {
            formPerusahaan.classList.remove('hidden');
        } else {
            formPerusahaan.classList.add('hidden');
        }
    }

    roleInputs.forEach(input => {
        input.addEventListener('change', toggleForm);
    });

    toggleForm(); // run saat load
});
</script>