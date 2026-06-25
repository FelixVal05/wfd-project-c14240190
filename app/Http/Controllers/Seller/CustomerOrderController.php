<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\SellerOrder;
use Illuminate\Http\Request;

class CustomerOrderController extends Controller
{
    public function index()
    {
        $orders = SellerOrder::where('seller_id', auth()->id())
            ->where('payment_verified', true)
            ->with('user', 'items.sellerStock.product')
            ->latest()->get();

        return view('seller.customer_orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = SellerOrder::where('seller_id', auth()->id())
            ->with('user', 'items.sellerStock.product', 'confirmation')
            ->findOrFail($id);

        return view('seller.customer_orders.show', compact('order'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:process,shipped,delivered,finished']);
        $order = SellerOrder::where('seller_id', auth()->id())
            ->whereIn('status', ['pending', 'process', 'shipped', 'delivered'])
            ->findOrFail($id);
        $order->update(['status' => $request->status]);

        return back()->with('success', 'Status updated.');
    }

    public function accept($id)
    {
        $order = SellerOrder::where('seller_id', auth()->id())
            ->where('status', 'pending')
            ->findOrFail($id);

        $order->update(['status' => 'process']);

        return back()->with('success', 'Order accepted.');
    }

    public function reject($id)
    {
        $order = SellerOrder::where('seller_id', auth()->id())
            ->where('status', 'pending')
            ->findOrFail($id);

        // Kembalikan saldo user
        $order->user->wallet->increment('balance', $order->total_price);

        // Kurangi saldo seller
        auth()->user()->wallet->decrement('balance', $order->total_price);

        // Kembalikan stock seller
        foreach ($order->items as $item) {
            $item->sellerStock->increment('stock', $item->quantity);
        }

        $order->update(['status' => 'cancelled']);

        return back()->with('success', 'Order rejected. Customer balance refunded.');
    }
}
