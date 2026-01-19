@extends('layouts.app')

@section('title', 'Kandidat')

@section('content')
    <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
        <div>
            <h1 class="text-2xl font-bold">Kandidat</h1>
            <p class="mt-1 text-slate-600">Daftar pelamar dari semua lowongan perusahaanmu.</p>
        </div>

        <form method="GET" class="flex flex-col gap-2 md:flex-row md:items-center">
            <select name="lowongan_id" class="px-4 py-3 text-sm bg-white border rounded-xl">
                <option value="">Semua Lowongan</option>
                @foreach ($lowongans as $l)
                    <option value="{{ $l->id }}" @selected(request('lowongan_id') == $l->id)>{{ $l->judul }}</option>
                @endforeach
            </select>

            <select name="status" class="px-4 py-3 text-sm bg-white border rounded-xl">
                <option value="">Semua Status</option>
                @foreach (['submitted' => 'Submitted', 'review' => 'Review', 'interview' => 'Interview', 'accepted' => 'Accepted', 'rejected' => 'Rejected'] as $k => $v)
                    <option value="{{ $k }}" @selected(request('status') == $k)>{{ $v }}</option>
                @endforeach
            </select>

            <button class="px-4 py-3 text-sm font-semibold text-white rounded-xl bg-slate-900 hover:bg-slate-800">
                Terapkan
            </button>
        </form>
    </div>

    <div class="mt-6 overflow-hidden bg-white border shadow-sm rounded-2xl">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Pelamar</th>
                        <th class="px-5 py-4 font-semibold">Lowongan</th>
                        <th class="px-5 py-4 font-semibold">Status</th>
                        <th class="px-5 py-4 font-semibold">Tanggal</th>
                        <th class="px-5 py-4 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($items as $it)
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-5 py-4">
                                <div class="font-semibold">{{ $it->pelamar->name ?? '-' }}</div>
                                <div class="text-xs text-slate-500">{{ $it->pelamar->email ?? '-' }}</div>
                            </td>

                            <td class="px-5 py-4">
                                <div class="font-medium">{{ $it->lowongan->judul ?? '-' }}</div>
                                <div class="text-xs text-slate-500">{{ $it->lowongan->lokasi ?? '-' }}</div>
                            </td>

                            <td class="px-5 py-4">
                                @php
                                    $badge = match ($it->status) {
                                        'accepted' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
                                        'interview' => 'bg-amber-50 text-amber-700 border-amber-200',
                                        'review' => 'bg-sky-50 text-sky-700 border-sky-200',
                                        default => 'bg-slate-50 text-slate-700 border-slate-200',
                                    };
                                @endphp
                                <span
                                    class="inline-flex rounded-full border px-3 py-1 text-xs font-semibold {{ $badge }}">
                                    {{ strtoupper($it->status) }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ optional($it->created_at)->format('d M Y') }}
                            </td>

                            <td class="px-5 py-4 text-right">
                                {{-- Kalau kamu punya halaman detail kandidat --}}
                                @if (Route::has('perusahaan.kandidat.show'))
                                    <a href="{{ route('perusahaan.kandidat.show', $it->id) }}"
                                        class="px-3 py-2 text-sm border rounded-xl hover:bg-slate-50">
                                        Detail
                                    </a>
                                @else
                                    {{-- fallback: link ke lowongan (biar tetap ada aksi) --}}
                                    <a href="{{ route('perusahaan.lowongans.index') }}"
                                        class="px-3 py-2 text-sm border rounded-xl hover:bg-slate-50">
                                        Lihat
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-slate-600">
                                Belum ada kandidat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $items->links() }}
    </div>
@endsection
