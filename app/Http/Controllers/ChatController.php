<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\ChatMessage;
use App\Models\Lamaran;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'pelamar') {
            $chats = Chat::with(['lamaran.lowongan.perusahaan'])
                ->where('pelamar_id', $user->id)
                ->latest()
                ->get();
        } elseif ($user->role === 'perusahaan') {
            if (!$user->perusahaan) {
                abort(403, 'Akun perusahaan belum memiliki data perusahaan.');
            }

            $chats = Chat::with(['lamaran.lowongan', 'lamaran.pelamar'])
                ->where('perusahaan_id', $user->perusahaan->id)
                ->latest()
                ->get();
        } else {
            abort(403);
        }

        return view('chat.index', compact('chats'));
    }

    public function show($lamaranId)
    {
        $user = auth()->user();

        $lamaran = Lamaran::with(['lowongan.perusahaan', 'pelamar'])
            ->findOrFail($lamaranId);

        $isPelamar = ($user->role === 'pelamar' && $lamaran->pelamar_id == $user->id);

        $isPerusahaan = (
            $user->role === 'perusahaan'
            && $user->perusahaan
            && $lamaran->lowongan->perusahaan_id == $user->perusahaan->id
        );

        abort_unless($isPelamar || $isPerusahaan, 403);

        $chat = Chat::firstOrCreate(
            ['lamaran_id' => $lamaran->id],
            [
                'pelamar_id' => $lamaran->pelamar_id,
                'perusahaan_id' => $lamaran->lowongan->perusahaan_id,
            ]
        );

        $messages = ChatMessage::with('sender')
            ->where('chat_id', $chat->id)
            ->oldest()
            ->get();

        return view('chat.show', compact('chat', 'lamaran', 'messages'));
    }

    public function send(Request $request, $lamaranId)
    {
        $user = auth()->user();

        $lamaran = Lamaran::with(['lowongan', 'pelamar'])
            ->findOrFail($lamaranId);

        $isPelamar = ($user->role === 'pelamar' && $lamaran->pelamar_id == $user->id);

        $isPerusahaan = (
            $user->role === 'perusahaan'
            && $user->perusahaan
            && $lamaran->lowongan->perusahaan_id == $user->perusahaan->id
        );

        abort_unless($isPelamar || $isPerusahaan, 403);

        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $chat = Chat::firstOrCreate(
            ['lamaran_id' => $lamaran->id],
            [
                'pelamar_id' => $lamaran->pelamar_id,
                'perusahaan_id' => $lamaran->lowongan->perusahaan_id,
            ]
        );

        ChatMessage::create([
            'chat_id' => $chat->id,
            'sender_id' => $user->id,
            'message' => $data['message'],
            'is_read' => false,
        ]);

        return back();
    }
}