@extends('layouts.app')

@section('content')
<div class="flex items-end justify-between">
    <div>
        <h1 class="text-2xl font-bold">Lowongan Saya</h1>
        <p class="text-slate-600">Buat dan kelola lowongan.</p>
    </div>
    <a href="{{ route('perusahaan.lowongans.create') }}" class="px-4 py-3 text-white rounded-xl bg-slate-900">+ Buat
        Lowongan</a>
</div>

<div class="mt-6 overflow-hidden bg-white border rounded-2xl">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600">
            <tr>
                <th class="px-4 py-3 text-left">Judul</th>
                <th class="px-4 py-3 text-left">Status</th>
                <th class="px-4 py-3 text-left">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $l)
            <tr class="border-t">
                <td class="px-4 py-3 font-medium">{{ $l->judul }}</td>
                <td class="px-4 py-3">{{ strtoupper($l->status) }}</td>
                <td class="flex gap-3 px-4 py-3">
                    <a class="underline" href="{{ route('perusahaan.kandidat.byLowongan', $l->id) }}">Kandidat</a>
                    <a class="underline" href="{{ route('perusahaan.lowongans.edit', $l->id) }}">Edit</a>
                    <form method="POST" action="{{ route('perusahaan.lowongans.destroy', $l->id) }}"
                        onsubmit="return confirm('Hapus lowongan ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="underline text-rose-600">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
            @if($items->isEmpty())
            <tr class="border-t">
                <td class="px-4 py-3 text-slate-500" colspan="3">Belum ada lowongan.</td>
            </tr>
            @endif
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $items->links() }}
</div>
@endsection