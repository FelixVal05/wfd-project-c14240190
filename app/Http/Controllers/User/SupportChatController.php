<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\SupportChat;
use App\Models\SupportMessage;
use Illuminate\Http\Request;

class SupportChatController extends Controller
{
    public function index()
    {
        $chat = SupportChat::firstOrCreate(
            ['user_id' => auth()->id(), 'status' => 'open'],
            ['cs_id' => null]
        );

        return redirect()->route('user.support.show', $chat->id);
    }

    public function show($id)
    {
        $chat = SupportChat::where('user_id', auth()->id())->findOrFail($id);

        return view('user.support.show', compact('chat'));
    }

    public function send(Request $request, $id)
    {
        $request->validate(['message' => 'required|string|max:1000']);
        SupportMessage::create([
            'support_chat_id' => $id,
            'sender_id' => auth()->id(),
            'message' => $request->message,
        ]);

        return response()->json(['success' => true]);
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
