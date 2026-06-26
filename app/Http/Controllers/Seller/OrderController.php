<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Mail\PaymentQrMail;
use App\Models\AdminOrder;
use App\Models\AdminOrderItem;
use App\Models\OrderConfirmation;
use App\Models\Product;
use App\Models\SellerStock;
use App\Models\User;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function products()
    {
        AdminOrder::where('seller_id', auth()->id())
            ->where('payment_verified', false)
            ->where('created_at', '<', now()->subMinutes(10))
            ->delete();
        $products = Product::where('stock', '>', 0)->with('images')->get();

        return view('seller.orders.products', compact('products'));
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:0',
        ]);

        // Filter hanya yang qty > 0
        $filteredItems = array_filter($request->items, fn ($i) => $i['quantity'] > 0);

        if (empty($filteredItems)) {
            return back()->withErrors(['items' => 'Please select at least one product.']);
        }

        $items = [];
        $total = 0;

        foreach ($filteredItems as $item) {
            $product = Product::findOrFail($item['product_id']);
            if ($product->stock < $item['quantity']) {
                return back()->withErrors(['stock' => "Insufficient stock for {$product->name_product}."]);
            }
            $subtotal = $product->price_product * $item['quantity'];
            $total += $subtotal;
            $items[] = ['product' => $product, 'quantity' => $item['quantity'], 'subtotal' => $subtotal];
        }

        session(['checkout_items' => array_values($filteredItems), 'checkout_total' => $total]);

        return view('seller.orders.checkout', compact('items', 'total'));
    }

    // Submit — buat order dulu, kirim QR ke email, BELUM kurangi saldo
    public function submit(Request $request)
    {
        $items = session('checkout_items');
        $total = session('checkout_total');

        if (! $items) {
            return redirect()->route('seller.orders.products');
        }

        $seller = auth()->user();

        if ($seller->wallet->balance < $total) {
            return redirect()->route('seller.orders.products')
                ->withErrors(['balance' => 'Insufficient balance. Please top up first.']);
        }

        // Buat token unik
        $token = Str::uuid()->toString();

        // Buat order dengan status pending, belum verified
        $order = AdminOrder::create([
            'seller_id' => $seller->id,
            'total_price' => $total,
            'status' => 'pending',
            'payment_token' => $token,
            'payment_verified' => false,
        ]);

        foreach ($items as $item) {
            $product = Product::findOrFail($item['product_id']); // ambil dari session item
            AdminOrderItem::create([
                'admin_order_id' => $order->id,
                'product_id' => $product->id, // ganti ini
                'quantity' => $item['quantity'],
                'price' => $product->price_product,
            ]);
        }

        session()->forget(['checkout_items', 'checkout_total']);

        // Generate QR Code berisi link verifikasi
        $verifyUrl = route('seller.orders.pay', $token);
        $qrCode = new QrCode($verifyUrl);
        $writer = new PngWriter;
        $result = $writer->write($qrCode);
        $qrCodePng = base64_encode($result->getString());
        Mail::to($seller->email)->send(new PaymentQrMail($qrCodePng, $total, $seller->name, $verifyUrl));

        return redirect()->route('seller.orders.waiting', $order->id);
    }

    // Verifikasi saat QR discan
    public function verifyPayment($token)
    {
        try {
            \DB::transaction(function () use ($token) {
                $order = AdminOrder::where('payment_token', $token)
                    ->where('payment_verified', false)
                    ->where('status', 'pending')
                    ->where('created_at', '>=', now()->subMinutes(10))
                    ->lockForUpdate()
                    ->firstOrFail();

                $seller = $order->seller;

                if ($seller->wallet->balance < $order->total_price) {
                    throw new \Exception('Insufficient balance.');
                }

                $seller->wallet->decrement('balance', $order->total_price);

                $admin = User::where('role', 'admin')->first();
                $admin->wallet->increment('balance', $order->total_price);

                $order->update(['payment_verified' => true]);
            });

            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function index()
    {
        $orders = AdminOrder::where('seller_id', auth()->id())->latest()->get();

        return view('seller.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = AdminOrder::where('seller_id', auth()->id())
            ->with('items.product', 'confirmation')
            ->findOrFail($id);

        return view('seller.orders.show', compact('order'));
    }

    public function confirm(Request $request, $id)
    {
        $order = AdminOrder::where('seller_id', auth()->id())
            ->where('status', 'delivered')
            ->findOrFail($id);

        $request->validate([
            'photo' => 'required|image|max:2048',
            'review' => 'nullable|string|max:500',
        ]);

        $path = $request->file('photo')->store('confirmations', 'public');

        OrderConfirmation::create([
            'admin_order_id' => $order->id,
            'photo' => $path,
            'review' => $request->review,
        ]);

        foreach ($order->items as $item) {
            $stock = SellerStock::firstOrCreate(
                ['seller_id' => auth()->id(), 'product_id' => $item->product_id],
                ['stock' => 0, 'selling_price' => $item->price * 1.2]
            );
            $stock->increment('stock', $item->quantity);
        }

        $order->update(['status' => 'finished']);

        return redirect()->route('seller.orders.show', $id)->with('success', 'Order confirmed! Stock added.');
    }

    public function cancel($id)
    {
        $order = AdminOrder::where('seller_id', auth()->id())
            ->where('payment_verified', false)
            ->findOrFail($id);

        $order->delete();

        return redirect()->route('seller.orders.products')->with('success', 'Order cancelled.');
    }
}
