@extends('seller.base')
@section('title', 'My Stock')
@section('subtitle', 'My Stock')
@section('caption', 'Products available to sell to users')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 mt-2">
    @forelse($stocks as $stock)
    <div class="bg-white rounded-2xl shadow hover:shadow-lg transition overflow-hidden flex flex-col">
        @if($stock->product->images->first())
            <img src="{{ asset($stock->product->images->first()->image_path) }}" class="w-full h-48 object-cover">
        @else
            <div class="w-full h-48 bg-slate-100 flex items-center justify-center text-slate-400 text-sm">No Image</div>
        @endif
        <div class="p-4 flex flex-col flex-1">
            <h3 class="font-bold text-slate-800 text-sm leading-tight">{{ $stock->product->name_product }}</h3>

            <div class="flex items-center justify-between mt-2">
                <p class="text-blue-600 font-extrabold">Rp {{ number_format($stock->selling_price, 0, ',', '.') }}</p>
                <span class="text-xs {{ $stock->stock > 0 ? 'text-green-600 bg-green-50' : 'text-red-500 bg-red-50' }} px-2 py-0.5 rounded-full font-semibold">
                    {{ $stock->stock > 0 ? 'Stock: ' . $stock->stock : 'Out of Stock' }}
                </span>
            </div>

            <div class="mt-3 pt-3 border-t border-slate-50">
                <div class="flex items-center justify-between text-xs text-slate-400">
                    <span>Selling Price</span>
                    <span class="font-semibold text-slate-600">Rp {{ number_format($stock->selling_price, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-4 text-center py-16">
        <p class="text-4xl mb-3">📦</p>
        <p class="text-slate-400 font-medium">No stock yet.</p>
        <a href="{{ route('seller.orders.products') }}" class="mt-2 inline-block text-blue-600 text-sm hover:underline">Buy products from admin</a>
    </div>
    @endforelse
</div>
@endsection