@extends('seller.base')
@section('title', 'Order Detail')
@section('subtitle', 'Order Detail')
@section('caption')Order #{{ $order->id }}@endsection

@section('content')
@if(session('success'))
    <div class="mb-4 text-sm text-green-700 bg-green-50 border border-green-200 p-3 rounded-lg">{{ session('success') }}</div>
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
                        <td class="px-4 py-3 font-medium text-slate-800">{{ $item->product->name_product }}</td>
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
    @if($order->status === 'delivered' && !$order->confirmation)
    <div class="bg-white rounded-2xl shadow p-6">
        <h3 class="font-bold text-slate-800 text-lg mb-1">Confirm Delivery</h3>
        <p class="text-sm text-slate-500 mb-5">Upload proof that you received the order.</p>
        <form method="POST" action="{{ route('seller.orders.confirm', $order->id) }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-bold text-slate-700 mb-1.5">Proof Photo</label>
                <input type="file" name="photo" accept="image/*" required
                    class="w-full border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 transition">
            </div>
            <div class="mb-6">
                <label class="block text-sm font-bold text-slate-700 mb-1.5">Review <span class="text-slate-400 font-normal">(optional)</span></label>
                <textarea name="review" rows="3" placeholder="Share your experience..."
                    class="w-full border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500 transition"></textarea>
            </div>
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
@endsection