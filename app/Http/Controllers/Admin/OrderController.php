<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminOrder;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = AdminOrder::with('seller', 'items.product')->latest()->get();

        return view('admin.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = AdminOrder::with('seller', 'items.product', 'confirmation')->findOrFail($id);

        return view('admin.orders.show', compact('order'));
    }

    public function accept($id)
    {
        $order = AdminOrder::where('status', 'pending')->findOrFail($id);

        // Kurangi stock produk
        foreach ($order->items as $item) {
            $product = Product::findOrFail($item->product_id);
            if ($product->stock < $item->quantity) {
                return back()->withErrors(['stock' => "Insufficient stock for {$product->name}."]);
            }
            $product->decrement('stock', $item->quantity);
        }

        $order->update(['status' => 'process']);

        return back()->with('success', 'Order accepted.');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:process,shipped,delivered,finished']);
        $order = AdminOrder::whereIn('status', ['process', 'shipped', 'delivered'])->findOrFail($id);
        $order->update(['status' => $request->status]);

        return back()->with('success', 'Status updated.');
    }

    public function reject($id)
    {
        $order = AdminOrder::where('status', 'pending')->findOrFail($id);

        // Kembalikan saldo seller
        $order->seller->wallet->increment('balance', $order->total_price);

        // Kurangi saldo admin
        $admin = User::where('role', 'admin')->first();
        $admin->wallet->decrement('balance', $order->total_price);

        $order->update(['status' => 'cancelled']);

        return back()->with('success', 'Order rejected. Seller balance refunded.');
    }
}
