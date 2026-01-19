@extends('layouts.app')

@section('content')
    <div class="flex items-end justify-between">
        <div>
            <h1 class="text-2xl font-bold">Kandidat</h1>
            <p class="text-slate-600">Lowongan: <b>{{ $lowongan->judul }}</b></p>
        </div>

        <form method="GET" action="{{ route('perusahaan.kandidat.index', $lowongan->id) }}">
            <select name="status" class="px-4 py-3 border rounded-xl" onchange="this.form.submit()">
                <option value="">Semua status</option>
                <option value="submitted" @selected($status === 'submitted')>SUBMITTED</option>
                <option value="review" @selected($status === 'review')>REVIEW</option>
                <option value="interview" @selected($status === 'interview')>INTERVIEW</option>
                <option value="accepted" @selected($status === 'accepted')>ACCEPTED</option>
                <option value="rejected" @selected($status === 'rejected')>REJECTED</option>
            </select>
        </form>
    </div>

    <div class="mt-6 overflow-hidden bg-white border rounded-2xl">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-4 py-3 text-left">Pelamar</th>
                    <th class="px-4 py-3 text-left">Email</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-left">CV</th>
                    <th class="px-4 py-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($items as $a)
                    <tr class="align-top border-t">
                        <td class="px-4 py-3 font-medium">{{ $a->pelamar->name ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $a->pelamar->email ?? '-' }}</td>
                        <td class="px-4 py-3">{{ strtoupper($a->status) }}</td>
                        <td class="px-4 py-3">
                            @if ($a->cv_path)
                                <a class="underline" href="{{ asset('storage/' . $a->cv_path) }}" target="_blank">Lihat
                                    CV</a>
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <form class="space-y-2" method="POST"
                                action="{{ route('perusahaan.kandidat.updateStatus', $a->id) }}">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="w-full px-3 py-2 border rounded-xl">
                                    <option value="submitted" @selected($a->status === 'submitted')>SUBMITTED</option>
                                    <option value="review" @selected($a->status === 'review')>REVIEW</option>
                                    <option value="interview" @selected($a->status === 'interview')>INTERVIEW</option>
                                    <option value="accepted" @selected($a->status === 'accepted')>ACCEPTED</option>
                                    <option value="rejected" @selected($a->status === 'rejected')>REJECTED</option>
                                </select>
                                <textarea name="note" rows="2" class="w-full px-3 py-2 border rounded-xl" placeholder="Catatan (opsional)">{{ old('note', $a->company_note) }}</textarea>
                                <button class="px-3 py-2 text-white rounded-xl bg-slate-900">Update</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                @if ($items->isEmpty())
                    <tr class="border-t">
                        <td class="px-4 py-3 text-slate-500" colspan="5">Belum ada kandidat.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $items->links() }}
    </div>

    <div class="mt-6">
        <a class="underline" href="{{ route('perusahaan.lowongans.index') }}">Kembali ke Lowongan</a>
    </div>
@endsection
