@extends('user.base')
@section('title', 'Shop')
@section('subtitle', 'Shop')
@section('caption', 'Browse products from sellers')

@section('content')
<form method="POST" action="{{ route('user.shop.checkout') }}">
    @csrf
    @if($errors->any())
        <div class="mb-4 text-sm text-red-600 bg-red-50 p-3 rounded">{{ $errors->first() }}</div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 mt-2">
        @forelse($stocks as $index => $stock)
        <div class="bg-white rounded-xl shadow hover:shadow-md transition overflow-hidden">
            @if($stock->product->images->first())
                <img src="{{ asset($stock->product->images->first()->image_path) }}" class="w-full h-48 object-cover">
            @else
                <div class="w-full h-48 bg-slate-100 flex items-center justify-center text-slate-400 text-sm">No Image</div>
            @endif
            <div class="p-4">
                <h3 class="font-bold text-slate-800 text-sm">{{ $stock->product->name_product }}</h3>
                <p class="text-xs text-slate-400 mt-0.5">Seller: {{ $stock->seller->name }}</p>
                <p class="text-xs text-slate-400">Stock: {{ $stock->stock }}</p>
                <p class="text-blue-600 font-bold mt-1">Rp {{ number_format($stock->selling_price, 0, ',', '.') }}</p>
                @php $avg = $stock->averageRating(); @endphp
                <div class="flex items-center gap-1 mt-1">
                    @for($i = 1; $i <= 5; $i++)
                        <span class="text-sm {{ $i <= $avg ? 'text-yellow-400' : 'text-slate-300' }}">★</span>
                    @endfor
                    <span class="text-xs text-slate-400">({{ $stock->reviews->count() }})</span>
                </div>
                <div class="flex gap-2 mt-3">
                    <a href="{{ route('user.messages.show', $stock->id) }}"
                        class="flex-1 text-center text-xs bg-slate-100 text-slate-700 py-1.5 rounded-lg hover:bg-slate-200">
                        💬 Ask Seller
                    </a>
                    <button type="button" onclick="openReport({{ $stock->id }})"
                        class="text-xs bg-red-50 text-red-600 px-2 py-1.5 rounded-lg hover:bg-red-100">
                        🚨
                    </button>
                </div>


                <input type="hidden" name="items[{{ $index }}][seller_stock_id]" value="{{ $stock->id }}">

                <div class="flex items-center gap-2 mt-3">
                    <button type="button" onclick="decrement({{ $index }})"
                        class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-lg flex items-center justify-center">−</button>
                    <input type="number" id="qty_{{ $index }}" name="items[{{ $index }}][quantity]"
                        value="0" min="0" max="{{ $stock->stock }}" readonly
                        class="w-12 text-center border border-slate-200 rounded-lg text-sm font-semibold py-1">
                    <button type="button" onclick="increment({{ $index }}, {{ $stock->stock }})"
                        class="w-8 h-8 rounded-full bg-blue-600 hover:bg-blue-700 text-white font-bold text-lg flex items-center justify-center">+</button>
                </div>
            </div>
        </div>
        @empty
        <p class="text-slate-400 col-span-4 text-center py-8">No products available.</p>
        @endforelse
    </div>

    @if($stocks->count())
    <div class="fixed bottom-6 right-6">
        <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-full shadow-lg text-sm font-semibold hover:bg-blue-700 transition">
            🛒 Proceed to Checkout
        </button>
    </div>
    @endif
</form>
<div id="reportModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-xl p-6 w-full max-w-md">
        <h3 class="font-bold text-slate-800 mb-4">Report Product</h3>
        <form method="POST" action="{{ route('user.report.store') }}" id="reportForm">
            @csrf
            <input type="hidden" name="seller_stock_id" id="reportStockId">
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700 mb-1">Reason</label>
                <textarea name="reason" rows="3" required
                    class="w-full border border-slate-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500"></textarea>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="flex-1 bg-red-600 text-white py-2 rounded-lg text-sm font-semibold hover:bg-red-700">Submit Report</button>
                <button type="button" onclick="closeReport()" class="flex-1 bg-slate-100 text-slate-700 py-2 rounded-lg text-sm font-semibold">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
function increment(index, max) {
    const input = document.getElementById('qty_' + index);
    if (parseInt(input.value) < max) input.value = parseInt(input.value) + 1;
}
function decrement(index) {
    const input = document.getElementById('qty_' + index);
    if (parseInt(input.value) > 0) input.value = parseInt(input.value) - 1;
}
function openReport(stockId) {
    document.getElementById('reportStockId').value = stockId;
    document.getElementById('reportModal').classList.remove('hidden');
}
function closeReport() {
    document.getElementById('reportModal').classList.add('hidden');
}
</script>
@endsection