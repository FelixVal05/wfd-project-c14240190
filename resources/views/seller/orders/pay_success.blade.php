<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Payment Successful</title>
</head>
<body class="bg-slate-50 flex items-center justify-center min-h-screen">
    <div class="bg-white rounded-2xl shadow-lg p-10 max-w-sm w-full text-center mx-4">
        <div class="w-20 h-20 bg-green-50 rounded-full flex items-center justify-center mx-auto mb-6">
            <span class="text-4xl">✅</span>
        </div>
        <h2 class="text-2xl font-extrabold text-slate-800 mb-1">Payment Successful!</h2>
        <p class="text-slate-400 text-sm mb-4">Order #{{ $order->id }}</p>

        <div class="bg-blue-50 rounded-xl px-6 py-4 mb-6">
            <p class="text-xs text-blue-400 uppercase tracking-wide font-semibold mb-1">Amount Paid</p>
            <p class="text-blue-600 font-extrabold text-2xl">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
        </div>

        <p class="text-slate-400 text-xs mb-8">Your balance has been deducted. The admin will process your order shortly.</p>

        <a href="{{ route('seller.orders.index') }}"
            class="block w-full bg-blue-600 text-white px-6 py-3 rounded-xl text-sm font-bold hover:bg-blue-700 transition shadow-sm">
            View My Orders
        </a>
        <a href="{{ route('seller.orders.products') }}"
            class="block mt-3 text-sm text-slate-400 hover:text-slate-600 transition">
            Continue Shopping
        </a>
    </div>
</body>
</html>