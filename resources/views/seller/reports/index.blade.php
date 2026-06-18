@extends('seller.base')
@section('title', 'Transaction Report')
@section('subtitle', 'Transaction Report')
@section('caption', 'Your sales report')

@section('content')
{{-- Filter --}}
<div class="bg-white rounded-lg shadow p-4 mt-2 mb-4">
    <form method="GET" action="{{ route('seller.reports.index') }}" class="flex flex-wrap gap-3 items-end">
        <div>
            <label class="block text-xs text-slate-500 mb-1">From</label>
            <input type="date" name="from" value="{{ request('from') }}"
                class="border border-slate-300 rounded px-3 py-1.5 text-sm">
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">To</label>
            <input type="date" name="to" value="{{ request('to') }}"
                class="border border-slate-300 rounded px-3 py-1.5 text-sm">
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Status</label>
            <select name="status" class="border border-slate-300 rounded px-3 py-1.5 text-sm">
                <option value="">All</option>
                @foreach(['pending','process','shipped','delivered','finished','cancelled'] as $s)
                <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Product</label>
            <input type="text" name="product" value="{{ request('product') }}" placeholder="Product name..."
                class="border border-slate-300 rounded px-3 py-1.5 text-sm">
        </div>
        <button type="submit" class="bg-blue-600 text-white px-4 py-1.5 rounded text-sm font-semibold hover:bg-blue-700">Filter</button>
        <a href="{{ route('seller.reports.index') }}" class="text-sm text-slate-500 hover:underline py-1.5">Reset</a>
        <a href="{{ route('seller.reports.export', request()->query()) }}" class="ml-auto bg-green-600 text-white px-4 py-1.5 rounded text-sm font-semibold hover:bg-green-700">
            ⬇ Export Excel
        </a>
    </form>
</div>

{{-- Summary --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
    <div class="bg-white rounded-lg shadow p-4">
        <p class="text-xs text-slate-500">Total Orders</p>
        <p class="text-2xl font-extrabold text-slate-800">{{ $orders->count() }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <p class="text-xs text-slate-500">Total Revenue (Finished)</p>
        <p class="text-2xl font-extrabold text-slate-800">Rp {{ number_format($total, 0, ',', '.') }}</p>
    </div>
</div>

{{-- Table --}}
<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full text-sm text-left text-slate-700">
        <thead class="bg-slate-100 text-xs uppercase text-slate-500">
            <tr>
                <th class="px-6 py-3">#</th>
                <th class="px-6 py-3">Customer</th>
                <th class="px-6 py-3">Products</th>
                <th class="px-6 py-3">Total</th>
                <th class="px-6 py-3">Status</th>
                <th class="px-6 py-3">Date</th>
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
            <tr class="border-t border-slate-100">
                <td class="px-6 py-3">{{ $order->id }}</td>
                <td class="px-6 py-3">{{ $order->user->name }}</td>
                <td class="px-6 py-3 text-xs text-slate-500">
                    {{ $order->items->map(fn($i) => $i->sellerStock->product->name_product . ' x' . $i->quantity)->join(', ') }}
                </td>
                <td class="px-6 py-3 font-semibold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                <td class="px-6 py-3">
                    <span class="px-2 py-1 rounded text-xs font-semibold {{ $badge }}">{{ ucfirst($order->status) }}</span>
                </td>
                <td class="px-6 py-3">{{ $order->created_at->format('d M Y') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-8 text-center text-slate-400">No data found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection