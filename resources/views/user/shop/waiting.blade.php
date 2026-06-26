@extends('user.base')
@section('title', 'Complete Payment')
@section('subtitle', 'Complete Your Payment')
@section('caption', 'Scan the QR code from your phone')

@section('content')
<script src="https://unpkg.com/@zxing/library@0.19.1/umd/index.min.js"></script>

<div class="max-w-md mt-6 mx-auto">
    <div class="bg-white rounded-2xl shadow overflow-hidden">
        {{-- Header --}}
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-6 text-white text-center">
            <p class="text-blue-100 text-xs uppercase tracking-wide font-semibold mb-1">Total Payment</p>
            <p class="text-3xl font-extrabold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
            <p class="text-blue-200 text-xs mt-1">Order #{{ $order->id }}</p>
        </div>

        <div class="p-6">
            <p class="text-center text-sm text-slate-500 mb-4">
                Point your laptop camera at the QR code shown on your phone's email.
            </p>

            {{-- Camera --}}
            <div class="relative rounded-2xl overflow-hidden bg-slate-900">
                <video id="video" class="w-full rounded-2xl" autoplay muted playsinline></video>
                {{-- Scan overlay --}}
                <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                    <div class="w-48 h-48 border-4 border-white border-opacity-60 rounded-2xl"></div>
                </div>
            </div>

            {{-- Status --}}
            <div class="mt-4 flex items-center justify-center gap-2">
                <div id="statusDot" class="w-2 h-2 rounded-full bg-yellow-400 animate-pulse"></div>
                <p id="status" class="text-xs text-slate-500">Starting camera...</p>
            </div>

            <div class="mt-6 pt-4 border-t border-slate-100 text-center">
                <form method="POST" action="{{ route('user.shop.cancel', $order->id) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs text-red-400 hover:text-red-600 hover:underline transition">
                        Cancel Order
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
const status = document.getElementById('status');
const statusDot = document.getElementById('statusDot');
let scanning = true;

const codeReader = new ZXing.BrowserQRCodeReader();

codeReader.decodeFromVideoDevice(null, 'video', (result, err) => {
    if (!scanning) return;
    if (result) {
        scanning = false;
        codeReader.reset();
        status.textContent = 'QR detected! Processing...';
        statusDot.classList.remove('bg-yellow-400');
        statusDot.classList.add('bg-blue-500');

        fetch(result.getText())
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    status.textContent = 'Payment successful!';
                    statusDot.classList.remove('bg-blue-500');
                    statusDot.classList.add('bg-green-500');
                    setTimeout(() => window.location.href = '{{ route('user.orders.index') }}', 1500);
                } else {
                    status.textContent = 'Payment failed: ' + data.message;
                    statusDot.classList.remove('bg-blue-500');
                    statusDot.classList.add('bg-red-500');
                    scanning = true;
                }
            })
            .catch(() => {
                status.textContent = 'Payment successful!';
                statusDot.classList.remove('bg-blue-500');
                statusDot.classList.add('bg-green-500');
                setTimeout(() => window.location.href = '{{ route('user.orders.index') }}', 1500);
            });
    }
});

status.textContent = 'Camera ready. Show the QR code from your phone.';
statusDot.classList.remove('bg-yellow-400');
statusDot.classList.add('bg-green-400');
</script>
@endsection