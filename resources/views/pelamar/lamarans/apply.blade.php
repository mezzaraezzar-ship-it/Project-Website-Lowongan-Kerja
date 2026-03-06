@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-3xl px-4 py-12">

        <div class="mb-8">
            <h1 class="text-3xl font-extrabold text-slate-900">
                Lamar Pekerjaan
            </h1>
            <p class="mt-2 text-slate-500">
                {{ $lowongan->judul }} — {{ $lowongan->perusahaan->nama_perusahaan }}
            </p>
        </div>

        <form method="POST" action="{{ route('lowongans.apply', $lowongan) }}" enctype="multipart/form-data"
            class="space-y-6 rounded-2xl bg-white p-8 shadow">

            @csrf

            {{-- DATA DIRI --}}
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">
                    Nama Lengkap
                </label>
                <input type="text" name="nama" class="w-full rounded-xl border-slate-200 p-3"
                    value="{{ auth()->user()->name }}" required readonly>
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">
                    Email
                </label>
                <input type="email" name="email" class="w-full rounded-xl border-slate-200 p-3"
                    value="{{ auth()->user()->email }}" required readonly>
            </div>

            {{-- UPLOAD SURAT LAMARAN --}}
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">
                    Upload Surat Lamaran (PDF/DOC)
                </label>
                <input type="file" name="surat_lamaran_file" accept=".pdf,.doc,.docx"
                    class="w-full rounded-xl border-slate-200 p-3">
            </div>

            {{-- UPLOAD CV --}}
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">
                    Upload CV (PDF)
                </label>
                <input type="file" name="cv" accept=".pdf" class="w-full rounded-xl border-slate-200 p-3" required>
            </div>

            {{-- BUTTON --}}
            <button type="submit"
                class="w-full rounded-xl bg-blue-600 py-4 text-lg font-bold text-white hover:bg-blue-700 transition">
                Kirim Lamaran
            </button>

        </form>

    </div>
@endsection