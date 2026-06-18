<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Payment Failed</title>
</head>
<body class="bg-slate-50 flex items-center justify-center min-h-screen">
    <div class="bg-white rounded-2xl shadow-lg p-10 max-w-sm w-full text-center mx-4">
        <div class="w-20 h-20 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-6">
            <span class="text-4xl">❌</span>
        </div>
        <h2 class="text-2xl font-extrabold text-slate-800 mb-2">Payment Failed</h2>
        <p class="text-slate-500 text-sm mb-8">{{ $message }}</p>
        <a href="{{ route('seller.orders.products') }}"
            class="block w-full bg-blue-600 text-white px-6 py-3 rounded-xl text-sm font-bold hover:bg-blue-700 transition shadow-sm">
            Back to Products
        </a>
        <a href="{{ route('seller.orders.index') }}"
            class="block mt-3 text-sm text-slate-400 hover:text-slate-600 transition">
            View My Orders
        </a>
    </div>
</body>
</html>