<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\SellerMessage;
use App\Models\SellerStock;
use App\Models\User;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    // Daftar semua user yang pernah chat
    public function index()
    {
        $sellerStockIds = SellerStock::where('seller_id', auth()->id())->pluck('id');

        $conversations = SellerMessage::whereIn('seller_stock_id', $sellerStockIds)
            ->with('sender', 'sellerStock.product')
            ->get()
            ->groupBy(fn ($m) => $m->seller_stock_id.'_'.($m->sender_id === auth()->id() ? $m->receiver_id : $m->sender_id));

        $chats = $conversations->map(fn ($messages) => $messages->last());

        return view('seller.messages.index', compact('chats'));
    }

    public function show($sellerStockId, $userId)
    {
        $stock = SellerStock::where('seller_id', auth()->id())->findOrFail($sellerStockId);
        $user = User::findOrFail($userId);

        $messages = SellerMessage::where('seller_stock_id', $sellerStockId)
            ->where(function ($q) use ($userId) {
                $q->where('sender_id', $userId)->orWhere('receiver_id', $userId);
            })
            ->with('sender')
            ->oldest()
            ->get();

        return view('seller.messages.show', compact('stock', 'user', 'messages'));
    }

    public function send(Request $request, $sellerStockId, $userId)
    {
        $request->validate(['message' => 'required|string|max:1000']);
        $stock = SellerStock::where('seller_id', auth()->id())->findOrFail($sellerStockId);

        SellerMessage::create([
            'seller_stock_id' => $sellerStockId,
            'sender_id' => auth()->id(),
            'receiver_id' => $userId,
            'message' => $request->message,
        ]);

        return response()->json(['success' => true]);
    }

    public function poll($sellerStockId, $userId)
    {
        $messages = SellerMessage::where('seller_stock_id', $sellerStockId)
            ->where(function ($q) use ($userId) {
                $q->where('sender_id', $userId)->orWhere('receiver_id', $userId);
            })
            ->with('sender')
            ->oldest()
            ->get();

        return response()->json($messages);
    }
}
