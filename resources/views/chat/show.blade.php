@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-4xl px-4 pb-20 sm:px-6">

        {{-- HEADER --}}
        <div class="flex items-center justify-between rounded-2xl bg-white p-6 shadow-sm border">
            <div>
                <h1 class="text-xl font-extrabold text-slate-900">Chat Lamaran</h1>
                <p class="text-sm text-slate-500">
                    Lowongan: <b>{{ $lamaran->lowongan->judul }}</b>
                </p>
            </div>

            <a href="{{ url()->previous() }}"
                class="rounded-xl border px-4 py-2 text-sm font-bold text-slate-700 hover:bg-slate-50 transition">
                ← Kembali
            </a>
        </div>

        {{-- CHAT BOX --}}
        <div class="mt-6 rounded-2xl border bg-white shadow-sm overflow-hidden flex flex-col">

            {{-- LIST MESSAGE --}}
            <div id="chatBox" class="h-[500px] overflow-y-auto p-6 space-y-4 bg-slate-50">

                @forelse($messages as $msg)
                    @php
                        $isMe = $msg->sender_id === auth()->id();
                    @endphp

                    <div class="flex {{ $isMe ? 'justify-end' : 'justify-start' }}">
                        <div class="max-w-[75%] rounded-2xl px-5 py-3 text-sm shadow-sm
                                {{ $isMe ? 'bg-blue-600 text-white' : 'bg-white border text-slate-700' }}">

                            <div class="text-xs font-bold mb-1 opacity-80">
                                {{ $msg->sender->name }}
                            </div>

                            <div class="leading-relaxed whitespace-pre-line">
                                {{ $msg->message }}
                            </div>

                            <div class="mt-2 text-[10px] opacity-70 text-right">
                                {{ $msg->created_at->format('d M Y H:i') }}
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-slate-400 text-sm py-10">
                        Belum ada pesan. Mulai chat sekarang.
                    </div>
                @endforelse

            </div>

            {{-- FORM INPUT --}}
            <form method="POST" action="{{ route('chat.send', $lamaran->id) }}"
                class="border-t bg-white p-4 flex items-center gap-3">
                @csrf

                <input type="text" name="message" required placeholder="Tulis pesan..."
                    class="flex-1 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-700 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none">

                <button type="submit"
                    class="rounded-xl bg-blue-600 px-6 py-3 text-sm font-bold text-white shadow hover:bg-blue-700 transition">
                    Kirim
                </button>
            </form>

        </div>

    </div>

    {{-- AUTO SCROLL KE PESAN TERAKHIR --}}
    <script>
        const chatBox = document.getElementById("chatBox");
        if (chatBox) {
            chatBox.scrollTop = chatBox.scrollHeight;
        }
    </script>
@endsection