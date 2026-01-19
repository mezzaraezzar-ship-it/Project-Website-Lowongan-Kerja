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
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $a)
            <tr class="align-top border-t">
                <td class="px-4 py-3 font-medium">{{ $a->lowongan->judul ?? '-' }}</td>
                <td class="px-4 py-3">{{ $a->lowongan->perusahaan->nama_perusahaan ?? '-' }}</td>
                <td class="px-4 py-3">{{ strtoupper($a->status) }}</td>
                <td class="px-4 py-3">
                    <ol class="pl-4 list-decimal text-slate-700">
                        @foreach ($a->histories->sortBy('created_at') as $h)
                        <li>
                            <span class="font-medium">{{ strtoupper($h->to_status) }}</span>
                            <span class="text-xs text-slate-500">({{ $h->created_at->format('d M Y H:i') }})</span>
                            @if ($h->note)
                            — <span class="text-slate-600">{{ $h->note }}</span>
                            @endif
                        </li>
                        @endforeach
                    </ol>

                    @if ($a->histories->isEmpty())
                    <span class="text-slate-500">-</span>
                    @endif
                </td>
            </tr>
            @endforeach
            @if ($items->isEmpty())
            <tr class="border-t">
                <td class="px-4 py-3 text-slate-500" colspan="4">Belum ada lamaran.</td>
            </tr>
            @endif
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $items->links() }}
</div>
@endsection