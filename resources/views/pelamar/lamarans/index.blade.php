@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold">Daftar Lamaran</h1>
<p class="mt-1 text-slate-600">Semua lamaran yang pernah kamu kirim beserta statusnya.</p>

<div class="mt-6 overflow-hidden bg-white border rounded-2xl">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600">
            <tr>
                <th class="px-4 py-3 text-left">Lowongan</th>
                <th class="px-4 py-3 text-left">Perusahaan</th>
                <th class="px-4 py-3 text-left">Status</th>
                <th class="px-4 py-3 text-left">Riwayat</th>
                <th class="px-4 py-3 text-left">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($items as $a)
            <tr class="align-top border-t">
                <td class="px-4 py-3 font-medium">
                    {{ $a->lowongan->judul ?? '-' }}
                </td>

                <td class="px-4 py-3">
                    {{ $a->lowongan->perusahaan->nama_perusahaan ?? '-' }}
                </td>

                <td class="px-4 py-3">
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
                </td>

                <td class="px-4 py-3">
                    @if ($a->histories->isNotEmpty())
                    <ol class="pl-4 list-decimal text-slate-700 space-y-1">
                        @foreach ($a->histories->sortBy('created_at') as $h)
                        <li>
                            <span class="font-medium">{{ strtoupper($h->to_status) }}</span>
                            <span class="text-xs text-slate-500">
                                ({{ $h->created_at->format('d M Y H:i') }})
                            </span>

                            @if ($h->note)
                            — <span class="text-slate-600">{{ $h->note }}</span>
                            @endif
                        </li>
                        @endforeach
                    </ol>
                    @else
                    <span class="text-slate-500">-</span>
                    @endif
                </td>

                {{-- AKSI CHAT --}}
                <td class="px-4 py-3">
                    <a href="{{ route('chat.show', $a->id) }}"
                        class="inline-flex items-center justify-center rounded-xl bg-cyan-500 px-4 py-2 text-xs font-bold text-white shadow hover:bg-cyan-600 transition">
                        💬 Pesan
                    </a>
                </td>
            </tr>
            @endforeach

            @if ($items->isEmpty())
            <tr class="border-t">
                <td class="px-4 py-3 text-slate-500 text-center" colspan="5">
                    Belum ada lamaran.
                </td>
            </tr>
            @endif
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $items->links() }}
</div>
@endsection