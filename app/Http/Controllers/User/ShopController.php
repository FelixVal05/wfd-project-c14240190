<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Mail\UserPaymentQrMail;
use App\Models\ProductReview;
use App\Models\SellerOrder;
use App\Models\SellerOrderConfirmation;
use App\Models\SellerOrderItem;
use App\Models\SellerStock;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ShopController extends Controller
{
    // Browse produk seller lain
    public function index()
    {
        $stocks = SellerStock::where('stock', '>', 0)
            ->where('seller_id', '!=', auth()->id()) // exclude seller sendiri
            ->with('product.images', 'seller', 'reviews')
            ->get();

        return view('user.shop.index', compact('stocks'));
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.seller_stock_id' => 'required|exists:seller_stocks,id',
            'items.*.quantity' => 'required|integer|min:0',
        ]);

        $filteredItems = array_filter($request->items, fn ($i) => $i['quantity'] > 0);

        if (empty($filteredItems)) {
            return back()->withErrors(['items' => 'Please select at least one product.']);
        }

        // Pastikan semua dari seller yang sama
        $sellerIds = collect($filteredItems)->map(function ($item) {
            return SellerStock::find($item['seller_stock_id'])->seller_id;
        })->unique();

        if ($sellerIds->count() > 1) {
            return back()->withErrors(['items' => 'You can only buy from one seller at a time.']);
        }

        $items = [];
        $total = 0;
        $sellerId = $sellerIds->first();

        foreach ($filteredItems as $item) {
            $stock = SellerStock::with('product.images')->findOrFail($item['seller_stock_id']);
            if ($stock->stock < $item['quantity']) {
                return back()->withErrors(['stock' => "Insufficient stock for {$stock->product->name_product}."]);
            }
            $subtotal = $stock->selling_price * $item['quantity'];
            $total += $subtotal;
            $items[] = ['stock' => $stock, 'quantity' => $item['quantity'], 'subtotal' => $subtotal];
        }

        session([
            'user_checkout_items' => array_values($filteredItems),
            'user_checkout_total' => $total,
            'user_checkout_seller' => $sellerId,
        ]);

        return view('user.shop.checkout', compact('items', 'total'));
    }

    public function submit(Request $request)
    {
        $items = session('user_checkout_items');
        $total = session('user_checkout_total');
        $sellerId = session('user_checkout_seller');

        if (! $items) {
            return redirect()->route('user.shop.index');
        }

        $user = auth()->user();

        if ($user->wallet->balance < $total) {
            return redirect()->route('user.shop.index')
                ->withErrors(['balance' => 'Insufficient balance. Please top up first.']);
        }

        $token = Str::uuid()->toString();

        $order = SellerOrder::create([
            'user_id' => $user->id,
            'seller_id' => $sellerId,
            'total_price' => $total,
            'status' => 'pending',
            'payment_token' => $token,
            'payment_verified' => false,
        ]);

        foreach ($items as $item) {
            $stock = SellerStock::findOrFail($item['seller_stock_id']);
            SellerOrderItem::create([
                'seller_order_id' => $order->id,
                'seller_stock_id' => $stock->id,
                'quantity' => $item['quantity'],
                'price' => $stock->selling_price,
            ]);
        }

        session()->forget(['user_checkout_items', 'user_checkout_total', 'user_checkout_seller']);

        $verifyUrl = route('user.shop.pay', $token);
        $qrCode = new QrCode($verifyUrl);
        $writer = new PngWriter;
        $result = $writer->write($qrCode);
        $qrCodePng = base64_encode($result->getString());

        Mail::to($user->email)->send(new UserPaymentQrMail($qrCodePng, $total, $user->name, $verifyUrl));

        return redirect()->route('user.shop.waiting', $order->id);
    }

    public function verifyPayment($token)
    {
        try {
            \DB::transaction(function () use ($token) {
                $order = SellerOrder::where('payment_token', $token)
                    ->where('payment_verified', false)
                    ->where('status', 'pending')
                    ->where('created_at', '>=', now()->subMinutes(10))
                    ->lockForUpdate()
                    ->firstOrFail();

                $user = $order->user;

                if ($user->wallet->balance < $order->total_price) {
                    throw new \Exception('Insufficient balance.');
                }

                $user->wallet->decrement('balance', $order->total_price);
                $order->seller->wallet->increment('balance', $order->total_price);

                foreach ($order->items as $item) {
                    $item->sellerStock->decrement('stock', $item->quantity);
                }

                $order->update(['payment_verified' => true]);
            });

            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function waiting($id)
    {
        $order = SellerOrder::where('user_id', auth()->id())->findOrFail($id);

        return view('user.shop.waiting', compact('order'));
    }

    public function paymentStatus($id)
    {
        $order = SellerOrder::where('user_id', auth()->id())->findOrFail($id);

        return response()->json(['verified' => $order->payment_verified]);
    }

    public function cancel($id)
    {
        $order = SellerOrder::where('user_id', auth()->id())
            ->where('payment_verified', false)
            ->findOrFail($id);
        $order->delete();

        return redirect()->route('user.shop.index')->with('success', 'Order cancelled.');
    }

    public function orders()
    {
        $orders = SellerOrder::where('user_id', auth()->id())->latest()->get();

        return view('user.shop.orders', compact('orders'));
    }

    public function orderShow($id)
    {
        $order = SellerOrder::where('user_id', auth()->id())
            ->with('items.sellerStock.product', 'confirmation', 'seller')
            ->findOrFail($id);

        return view('user.shop.order_show', compact('order'));
    }

    public function confirm(Request $request, $id)
    {
        $order = SellerOrder::where('user_id', auth()->id())
            ->whereIn('status', ['delivered', 'finished'])
            ->findOrFail($id);

        $request->validate([
            'photo' => 'required|image|max:2048',
            'reviews' => 'nullable|array',
            'reviews.*.rating' => 'required|integer|min:1|max:5',
            'reviews.*.review' => 'nullable|string|max:500',
        ]);

        $path = $request->file('photo')->store('user_confirmations', 'public');

        SellerOrderConfirmation::create([
            'seller_order_id' => $order->id,
            'photo' => $path,
        ]);

        // Simpan review per item
        foreach ($order->items as $item) {
            $reviewData = $request->reviews[$item->id] ?? null;
            if ($reviewData) {
                ProductReview::create([
                    'user_id' => auth()->id(),
                    'seller_stock_id' => $item->seller_stock_id,
                    'rating' => $reviewData['rating'],
                    'review' => $reviewData['review'] ?? null,
                ]);
            }
        }

        $order->update(['status' => 'finished']);

        return redirect()->route('user.shop.order.show', $id)->with('success', 'Order confirmed!');
    }
}
