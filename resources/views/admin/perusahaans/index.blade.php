@extends('layouts.app')

@section('content')
<div class="flex items-end justify-between">
    <div>
        <h1 class="text-2xl font-bold">Perusahaan</h1>
        <p class="text-slate-600">Kelola status verifikasi perusahaan.</p>
    </div>
    <form method="GET" action="{{ route('admin.perusahaans.index') }}">
        <select name="status" class="rounded-xl border px-4 py-3" onchange="this.form.submit()">
            <option value="pending" @selected($status==='pending')>Pending</option>
            <option value="active" @selected($status==='active')>Active</option>
            <option value="rejected" @selected($status==='rejected')>Rejected</option>
        </select>
    </form>
</div>

<div class="mt-6 overflow-hidden rounded-2xl border bg-white">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600">
            <tr>
                <th class="px-4 py-3 text-left">Perusahaan</th>
                <th class="px-4 py-3 text-left">Email Akun</th>
                <th class="px-4 py-3 text-left">Status</th>
                <th class="px-4 py-3 text-left">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $p)
                <tr class="border-t">
                    <td class="px-4 py-3 font-medium">{{ $p->nama_perusahaan }}</td>
                    <td class="px-4 py-3">{{ $p->user->email ?? '-' }}</td>
                    <td class="px-4 py-3">{{ strtoupper($p->verification_status) }}</td>
                    <td class="px-4 py-3">
                        <a class="underline" href="{{ route('admin.perusahaans.show', $p) }}">Detail</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $items->links() }}
</div>
@endsection
