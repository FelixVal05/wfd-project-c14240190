@extends('user.base')
@section('title', 'Order Detail')
@section('subtitle', 'Order Detail')
@section('caption')Order #{{ $order->id }}@endsection

@section('content')
@if(session('success'))
    <div class="mb-4 text-sm text-green-700 bg-green-50 border border-green-200 p-3 rounded-lg">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="mb-4 text-sm text-red-600 bg-red-50 border border-red-200 p-3 rounded-lg">{{ $errors->first() }}</div>
@endif

@php
    $badge = match($order->status) {
        'pending' => 'bg-yellow-100 text-yellow-700',
        'process' => 'bg-blue-100 text-blue-700',
        'shipped' => 'bg-purple-100 text-purple-700',
        'delivered' => 'bg-orange-100 text-orange-700',
        'finished' => 'bg-green-100 text-green-700',
        'cancelled' => 'bg-red-100 text-red-700',
        default => 'bg-slate-100 text-slate-700',
    };
@endphp

<div class="max-w-xl mt-2 space-y-4 mx-auto">
    {{-- Order Info --}}
    <div class="bg-white rounded-2xl shadow p-6">
        <div class="flex justify-between items-start mb-6">
            <div>
                <p class="text-xs text-slate-400 uppercase tracking-wide font-semibold mb-1">Order</p>
                <h3 class="text-xl font-extrabold text-slate-800">#{{ $order->id }}</h3>
                <div class="flex items-center gap-2 mt-1">
                    <div class="w-6 h-6 rounded-full bg-slate-200 flex items-center justify-center text-xs font-bold text-slate-600">
                        {{ strtoupper(substr($order->seller->name, 0, 1)) }}
                    </div>
                    <p class="text-sm text-slate-500">{{ $order->seller->name }}</p>
                </div>
            </div>
            <span class="px-3 py-1.5 rounded-full text-xs font-bold {{ $badge }}">{{ ucfirst($order->status) }}</span>
        </div>

        <div class="border border-slate-100 rounded-xl overflow-hidden mb-4">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-400">
                    <tr>
                        <th class="px-4 py-3 text-left">Product</th>
                        <th class="px-4 py-3 text-center">Qty</th>
                        <th class="px-4 py-3 text-right">Price</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                    <tr class="border-t border-slate-50">
                        <td class="px-4 py-3 font-medium text-slate-800">{{ $item->sellerStock->product->name_product }}</td>
                        <td class="px-4 py-3 text-center text-slate-500">{{ $item->quantity }}</td>
                        <td class="px-4 py-3 text-right font-semibold">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="flex justify-between items-center bg-slate-50 rounded-xl px-4 py-3">
            <span class="font-bold text-slate-700">Total</span>
            <span class="font-extrabold text-slate-800 text-lg">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
        </div>
    </div>

    {{-- Confirm Delivery --}}
    @if(in_array($order->status, ['delivered', 'finished']) && !$order->confirmation)
    <div class="bg-white rounded-2xl shadow p-6">
        <h3 class="font-bold text-slate-800 text-lg mb-1">Confirm Delivery</h3>
        <p class="text-sm text-slate-500 mb-5">Please upload proof and rate the products you received.</p>

        <form method="POST" action="{{ route('user.shop.confirm', $order->id) }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-5">
                <label class="block text-sm font-bold text-slate-700 mb-1.5">Proof Photo</label>
                <input type="file" name="photo" accept="image/*" required
                    class="w-full border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 transition">
            </div>

            @foreach($order->items as $item)
            <div class="mb-4 p-4 bg-slate-50 rounded-xl border border-slate-100">
                <p class="text-sm font-bold text-slate-800 mb-3">{{ $item->sellerStock->product->name_product }}</p>
                <div class="flex gap-2 mb-3">
                    @for($i = 1; $i <= 5; $i++)
                    <button type="button" onclick="setRating({{ $item->id }}, {{ $i }})" id="star_{{ $item->id }}_{{ $i }}"
                        class="text-2xl text-slate-300 hover:text-yellow-400 transition">★</button>
                    @endfor
                </div>
                <input type="hidden" name="reviews[{{ $item->id }}][rating]" id="rating_{{ $item->id }}" required>
                <textarea name="reviews[{{ $item->id }}][review]" rows="2" placeholder="Write a review (optional)..."
                    class="w-full border-2 border-slate-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-blue-500 transition"></textarea>
            </div>
            @endforeach

            <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-xl text-sm font-bold hover:bg-blue-700 transition shadow-sm">
                Confirm & Submit
            </button>
        </form>
    </div>
    @endif

    {{-- Confirmation Result --}}
    @if($order->confirmation)
    <div class="bg-white rounded-2xl shadow p-6">
        <h3 class="font-bold text-slate-800 mb-4">📦 Delivery Confirmation</h3>
        <img src="{{ asset('storage/' . $order->confirmation->photo) }}" class="w-full rounded-xl mb-4 max-h-60 object-cover">
        @if($order->confirmation->review)
            <div class="bg-slate-50 rounded-xl p-4">
                <p class="text-sm text-slate-600 italic">"{{ $order->confirmation->review }}"</p>
            </div>
        @endif
    </div>
    @endif
</div>

<script>
function setRating(itemId, val) {
    document.getElementById('rating_' + itemId).value = val;
    for (let i = 1; i <= 5; i++) {
        const star = document.getElementById('star_' + itemId + '_' + i);
        star.classList.toggle('text-yellow-400', i <= val);
        star.classList.toggle('text-slate-300', i > val);
    }
}
</script>
@endsection