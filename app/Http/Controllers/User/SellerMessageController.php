<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\SellerMessage;
use App\Models\SellerStock;
use Illuminate\Http\Request;

class SellerMessageController extends Controller
{
    public function show($sellerStockId)
    {
        $stock = SellerStock::with('seller', 'product')->findOrFail($sellerStockId);
        $messages = SellerMessage::where('seller_stock_id', $sellerStockId)
            ->where(function ($q) {
                $q->where('sender_id', auth()->id())
                    ->orWhere('receiver_id', auth()->id());
            })
            ->with('sender')
            ->oldest()
            ->get();

        return view('user.messages.show', compact('stock', 'messages'));
    }

    public function send(Request $request, $sellerStockId)
    {
        $request->validate(['message' => 'required|string|max:1000']);
        $stock = SellerStock::findOrFail($sellerStockId);

        SellerMessage::create([
            'seller_stock_id' => $sellerStockId,
            'sender_id' => auth()->id(),
            'receiver_id' => $stock->seller_id,
            'message' => $request->message,
        ]);

        return response()->json(['success' => true]);
    }

    public function poll($sellerStockId)
    {
        $messages = SellerMessage::where('seller_stock_id', $sellerStockId)
            ->where(function ($q) {
                $q->where('sender_id', auth()->id())
                    ->orWhere('receiver_id', auth()->id());
            })
            ->with('sender')
            ->oldest()
            ->get();

        return response()->json($messages);
    }
}
