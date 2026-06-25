<?php

namespace App\Http\Controllers\CS;

use App\Http\Controllers\Controller;
use App\Models\SupportChat;
use App\Models\SupportMessage;
use Illuminate\Http\Request;

class SupportChatController extends Controller
{
    public function index()
    {
        $chats = SupportChat::with('user', 'latestMessage')
            ->where(function ($q) {
                $q->where('cs_id', auth()->id())
                    ->orWhereNull('cs_id');
            })
            ->latest()->get();

        return view('cs.chats.index', compact('chats'));
    }

    public function show($id)
    {
        $chat = SupportChat::with('messages.sender', 'user')->findOrFail($id);
        if (! $chat->cs_id) {
            $chat->update(['cs_id' => auth()->id()]);
        }

        return view('cs.chats.show', compact('chat'));
    }

    public function send(Request $request, $id)
    {
        $request->validate(['message' => 'required|string|max:1000']);
        SupportMessage::create([
            'support_chat_id' => $id,
            'sender_id' => auth()->id(),
            'message' => $request->message,
        ]);

        return back();
    }

    public function poll($id)
    {
        $messages = SupportMessage::where('support_chat_id', $id)
            ->with('sender')
            ->latest()
            ->take(50)
            ->get()
            ->reverse()
            ->values();

        return response()->json($messages);
    }
}
