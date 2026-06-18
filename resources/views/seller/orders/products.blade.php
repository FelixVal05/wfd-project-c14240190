@extends('seller.base')
@section('title', 'Buy Products')
@section('subtitle', 'Available Products')
@section('caption', 'Purchase products from admin')

@section('content')
<form method="POST" action="{{ route('seller.orders.checkout') }}">
    @csrf
    @if($errors->any())
        <div class="mb-4 text-sm text-red-600 bg-red-50 p-3 rounded">{{ $errors->first() }}</div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 mt-2">
        @forelse($products as $index => $product)
        <div class="bg-white rounded-xl shadow hover:shadow-md transition overflow-hidden">
            @if($product->images->first())
                <img src="{{ asset($product->images->first()->image_path) }}" class="w-full h-48 object-cover">
            @else
                <div class="w-full h-48 bg-slate-100 flex items-center justify-center text-slate-400 text-sm">No Image</div>
            @endif

            <div class="p-4">
                <h3 class="font-bold text-slate-800 text-sm">{{ $product->name_product }}</h3>
                <p class="text-xs text-slate-400 mt-0.5">Stock: {{ $product->stock }}</p>
                <p class="text-blue-600 font-bold mt-1">Rp {{ number_format($product->price_product, 0, ',', '.') }}</p>

                <input type="hidden" name="items[{{ $index }}][product_id]" value="{{ $product->id }}">

                <div class="flex items-center gap-2 mt-3">
                    <button type="button" onclick="decrement({{ $index }})"
                        class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-lg flex items-center justify-center">−</button>
                    <input type="number" id="qty_{{ $index }}" name="items[{{ $index }}][quantity]"
                        value="0" min="0" max="{{ $product->stock }}" readonly
                        class="w-12 text-center border border-slate-200 rounded-lg text-sm font-semibold py-1">
                    <button type="button" onclick="increment({{ $index }}, {{ $product->stock }})"
                        class="w-8 h-8 rounded-full bg-blue-600 hover:bg-blue-700 text-white font-bold text-lg flex items-center justify-center">+</button>
                </div>
            </div>
        </div>
        @empty
        <p class="text-slate-400 col-span-4 text-center py-8">No products available.</p>
        @endforelse
    </div>

    @if($products->count())
    <div class="fixed bottom-6 right-6">
        <button type="submit"
            class="bg-blue-600 text-white px-6 py-3 rounded-full shadow-lg text-sm font-semibold hover:bg-blue-700 transition">
            🛒 Proceed to Checkout
        </button>
    </div>
    @endif
</form>

<script>
function increment(index, max) {
    const input = document.getElementById('qty_' + index);
    if (parseInt(input.value) < max) input.value = parseInt(input.value) + 1;
}
function decrement(index) {
    const input = document.getElementById('qty_' + index);
    if (parseInt(input.value) > 0) input.value = parseInt(input.value) - 1;
}
</script>
@endsection