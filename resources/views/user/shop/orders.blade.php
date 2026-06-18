@extends('user.base')
@section('title', 'My Orders')
@section('subtitle', 'My Orders')
@section('caption', 'Your purchase history')

@section('content')
@if(session('success'))
    <div class="mb-4 text-sm text-green-700 bg-green-50 border border-green-200 p-3 rounded-lg">{{ session('success') }}</div>
@endif

{{-- Summary --}}
@php
    $pending = $orders->whereIn('status', ['pending'])->count();
    $ongoing = $orders->whereIn('status', ['process', 'shipped', 'delivered'])->count();
    $finished = $orders->where('status', 'finished')->count();
@endphp
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-xl shadow p-5 border-l-4 border-yellow-400">
        <p class="text-xs text-slate-500 uppercase tracking-wide font-semibold">Pending</p>
        <p class="text-2xl font-extrabold text-slate-800 mt-1">{{ $pending }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-5 border-l-4 border-blue-400">
        <p class="text-xs text-slate-500 uppercase tracking-wide font-semibold">Ongoing</p>
        <p class="text-2xl font-extrabold text-slate-800 mt-1">{{ $ongoing }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-5 border-l-4 border-green-400">
        <p class="text-xs text-slate-500 uppercase tracking-wide font-semibold">Finished</p>
        <p class="text-2xl font-extrabold text-slate-800 mt-1">{{ $finished }}</p>
    </div>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100">
        <h3 class="font-bold text-slate-800">All Orders</h3>
    </div>
    <table class="w-full text-sm text-left text-slate-700">
        <thead class="bg-slate-50 text-xs uppercase text-slate-400 tracking-wide">
            <tr>
                <th class="px-6 py-3">#</th>
                <th class="px-6 py-3">Seller</th>
                <th class="px-6 py-3">Total</th>
                <th class="px-6 py-3">Status</th>
                <th class="px-6 py-3">Date</th>
                <th class="px-6 py-3">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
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
            <tr class="border-t border-slate-50 hover:bg-slate-50 transition">
                <td class="px-6 py-3.5 text-slate-400 text-xs">{{ $loop->iteration }}</td>
                <td class="px-6 py-3.5">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-full bg-slate-200 flex items-center justify-center text-xs font-bold text-slate-600">
                            {{ strtoupper(substr($order->seller->name, 0, 1)) }}
                        </div>
                        <span class="font-semibold text-slate-800">{{ $order->seller->name }}</span>
                    </div>
                </td>
                <td class="px-6 py-3.5 font-bold text-slate-800">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                <td class="px-6 py-3.5">
                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $badge }}">{{ ucfirst($order->status) }}</span>
                </td>
                <td class="px-6 py-3.5 text-slate-500">{{ $order->created_at->format('d M Y') }}</td>
                <td class="px-6 py-3.5">
                    <a href="{{ route('user.shop.order.show', $order->id) }}"
                        class="bg-blue-50 text-blue-600 hover:bg-blue-100 px-3 py-1 rounded-lg text-xs font-semibold transition">
                        View →
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                    <p class="text-2xl mb-2">📦</p>
                    <p class="font-medium">No orders yet</p>
                    <a href="{{ route('user.shop.index') }}" class="mt-2 inline-block text-blue-600 text-sm hover:underline">Start shopping</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection