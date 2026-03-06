@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-7xl px-4 pb-20 sm:px-6 lg:px-8">

        {{-- HEADER --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">Kandidat</h1>
                <p class="text-slate-600">
                    Lowongan: <b>{{ $lowongan->judul }}</b>
                </p>
            </div>

            {{-- FILTER STATUS --}}
            <form method="GET" action="{{ route('perusahaan.kandidat.byLowongan', $lowongan->id) }}">
                <select name="status" class="rounded-xl border px-4 py-3 text-sm font-semibold"
                    onchange="this.form.submit()">
                    <option value="">Semua status</option>
                    <option value="submitted" @selected($status === 'submitted')>SUBMITTED</option>
                    <option value="review" @selected($status === 'review')>REVIEW</option>
                    <option value="interview" @selected($status === 'interview')>INTERVIEW</option>
                    <option value="accepted" @selected($status === 'accepted')>ACCEPTED</option>
                    <option value="rejected" @selected($status === 'rejected')>REJECTED</option>
                </select>
            </form>
        </div>

        {{-- ALERT SUCCESS --}}
        @if(session('success'))
            <div class="mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        {{-- ALERT ERROR --}}
        @if ($errors->any())
            <div class="mt-6 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800">
                <div class="mb-2 font-bold">Validasi gagal:</div>
                <ul class="space-y-1 pl-5 text-xs list-disc">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- FORM GLOBAL (BULK UPDATE SEMUA KANDIDAT) --}}
        <form method="POST" action="{{ route('perusahaan.kandidat.bulkUpdate') }}">
            @csrf
            @method('PATCH')

            {{-- LIST CARD --}}
            <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">

                @forelse($items as $a)
                    @php
                        $pelamar = $a->pelamar;
                        $profile = $pelamar?->pelamarProfile;
                    @endphp

                    <div
                        class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl hover:shadow-blue-900/5">

                        {{-- TOP PROFILE --}}
                        <div class="flex items-center gap-4 border-b border-slate-100 bg-slate-50 px-5 py-4">
                            <div
                                class="flex h-14 w-14 items-center justify-center overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">

                                @if($profile && $profile->foto_path)
                                    <img src="{{ asset('storage/' . $profile->foto_path) }}" class="h-full w-full object-cover"
                                        alt="Foto Pelamar">
                                @else
                                    <span class="text-lg font-extrabold text-slate-600">
                                        {{ strtoupper(substr($pelamar->name ?? 'P', 0, 1)) }}
                                    </span>
                                @endif
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="truncate text-base font-extrabold text-slate-900">
                                    {{ $pelamar->name ?? '-' }}
                                </div>
                                <div class="truncate text-xs text-slate-500">
                                    {{ $pelamar->email ?? '-' }}
                                </div>
                            </div>
                        </div>

                        {{-- BODY --}}
                        <div class="space-y-4 px-5 py-5">

                            {{-- NO HP --}}
                            <div class="flex items-center justify-between gap-2">
                                <div class="text-xs font-semibold text-slate-500">No HP</div>
                                <div class="text-sm font-bold text-slate-800">
                                    {{ $pelamar->phone ?? '-' }}
                                </div>
                            </div>

                            {{-- STATUS BADGE --}}
                            <div class="flex items-center justify-between gap-2">
                                <div class="text-xs font-semibold text-slate-500">Status</div>

                                <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold
                                                                                                        @if($a->status === 'submitted') bg-blue-50 text-blue-700 ring-1 ring-blue-200
                                                                                                        @elseif($a->status === 'review') bg-yellow-50 text-yellow-700 ring-1 ring-yellow-200
                                                                                                        @elseif($a->status === 'interview') bg-indigo-50 text-indigo-700 ring-1 ring-indigo-200
                                                                                                        @elseif($a->status === 'accepted') bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200
                                                                                                        @elseif($a->status === 'rejected') bg-red-50 text-red-700 ring-1 ring-red-200
                                                                                                        @else bg-slate-50 text-slate-700 ring-1 ring-slate-200
                                                                                                        @endif">
                                    {{ strtoupper($a->status) }}
                                </span>
                            </div>

                            {{-- BUTTON LINKS --}}
                            <div class="space-y-2 pt-2">

                                {{-- CV --}}
                                <a href="{{ $a->cv_path ? asset('storage/' . $a->cv_path) : '#' }}" target="_blank"
                                    class="flex w-full items-center justify-between rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-700 transition hover:border-blue-400 hover:text-blue-600 hover:shadow-md {{ !$a->cv_path ? 'pointer-events-none opacity-50' : '' }}">
                                    <span>📄 Lihat CV</span>
                                    <span>→</span>
                                </a>

                                {{-- PORTOFOLIO --}}
                                <a href="{{ $profile?->portfolio_url ?? '#' }}" target="_blank"
                                    class="flex w-full items-center justify-between rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-700 transition hover:border-indigo-400 hover:text-indigo-600 hover:shadow-md {{ !$profile?->portfolio_url ? 'pointer-events-none opacity-50' : '' }}">
                                    <span>🌐 Lihat Portofolio</span>
                                    <span>→</span>
                                </a>

                                {{-- LIHAT LAMARAN --}}
                                <a href="{{ $a->surat_lamaran_path ? asset('storage/' . $a->surat_lamaran_path) : '#' }}"
                                    target="_blank"
                                    class="flex w-full items-center justify-between rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-700 transition hover:border-emerald-400 hover:text-emerald-700 hover:shadow-md {{ !$a->surat_lamaran_path ? 'pointer-events-none opacity-50' : '' }}">
                                    <span>📌 Lihat Surat Lamaran</span>
                                    <span>→</span>
                                </a>


                                {{-- PESAN KANDIDAT --}}
                                <a href="{{ route('chat.show', $a->id) }}"
                                    class="flex w-full items-center justify-between rounded-xl bg-cyan-600 px-4 py-3 text-sm font-bold text-white shadow transition hover:bg-cyan-700 hover:shadow-lg">
                                    <span class="flex items-center gap-2">
                                        💬 Pesan Pelamar
                                    </span>

                                </a>


                            </div>

                            {{-- FORM STATUS + NOTE --}}
                            <div class="mt-4 space-y-3 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                <div class="text-xs font-bold uppercase tracking-wider text-slate-500">
                                    Ubah Status Kandidat
                                </div>

                                <select name="lamaran[{{ $a->id }}][status]"
                                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">

                                    <option value="submitted" @selected(
                                        old("lamaran.$a->id.status", $a->status) ===
                                        'submitted'
                                    )>SUBMITTED</option>
                                    <option value="review" @selected(
                                        old("lamaran.$a->id.status", $a->status) ===
                                        'review'
                                    )>REVIEW</option>
                                    <option value="interview" @selected(
                                        old("lamaran.$a->id.status", $a->status) ===
                                        'interview'
                                    )>INTERVIEW</option>
                                    <option value="accepted" @selected(
                                        old("lamaran.$a->id.status", $a->status) ===
                                        'accepted'
                                    )>ACCEPTED</option>
                                    <option value="rejected" @selected(
                                        old("lamaran.$a->id.status", $a->status) ===
                                        'rejected'
                                    )>REJECTED</option>
                                </select>

                                <textarea name="lamaran[{{ $a->id }}][note]" rows="2"
                                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"
                                    placeholder="Catatan (opsional)">{{ old("lamaran.$a->id.note", $a->company_note) }}</textarea>

                            </div>

                        </div>
                    </div>
                @empty
                    <div class="col-span-full">
                        <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">
                            <div class="text-lg font-bold text-slate-800">Belum ada kandidat</div>
                            <p class="mt-2 text-sm text-slate-500">
                                Kandidat akan muncul setelah ada pelamar yang mengirim lamaran.
                            </p>
                        </div>
                    </div>
                @endforelse

            </div>

            {{-- FLOATING BUTTON SAVE --}}
            @if(!$items->isEmpty())
                <div class="fixed bottom-6 right-6 z-50">
                    <button type="submit"
                        class="flex items-center gap-2 rounded-2xl bg-blue-600 px-6 py-4 text-sm font-extrabold text-white shadow-2xl shadow-blue-600/30 transition hover:scale-[1.03] hover:bg-blue-700 active:scale-95">
                        💾 Simpan Semua Perubahan
                    </button>
                </div>
            @endif
        </form>

        {{-- PAGINATION --}}
        <div class="mt-10">
            {{ $items->links() }}
        </div>

        {{-- BACK --}}
        <div class="mt-6">
            <a class="font-semibold text-blue-600 hover:underline" href="{{ route('perusahaan.lowongans.index') }}">
                ← Kembali ke Lowongan
            </a>
        </div>

    </div>
@endsection