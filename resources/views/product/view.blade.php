@extends('admin.base')
@section('title')
    Product View Page
@endsection
@section('subtitle')
Product Details
@endsection

@section('caption')
Full overview of {{ $product->name_product }}
@endsection

@section('content')
<div class="max-w-5xl mx-auto px-4 pb-12">
    <div class="bg-white border border-default rounded-2xl shadow-xl overflow-hidden">
        
        <div class="grid grid-cols-1 lg:grid-cols-2">
            
            <div class="p-6 bg-gray-50 border-e border-default">
                <div class="relative group">
                    <div class="flex overflow-x-auto snap-x snap-mandatory scrollbar-hide gap-4 rounded-xl items-center" style="scroll-behavior: smooth;">
                        @forelse ($product->images as $img)
                            <div class="snap-center shrink-0 w-full flex justify-center bg-white border border-default rounded-xl overflow-hidden shadow-inner">
                                <img src="{{ asset($img->image_path) }}" alt="Product Image" class="h-80 w-full object-contain p-4">
                            </div>
                        @empty
                            <div class="w-full h-80 flex flex-col items-center justify-center text-gray-400">
                                <span class="text-5xl mb-2">🖼️</span>
                                <p>No images available</p>
                            </div>
                        @endforelse
                    </div>

                    @if($product->images->count() > 1)
                        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 bg-black/20 backdrop-blur-md px-3 py-1 rounded-full">
                            <p class="text-[10px] text-white font-bold uppercase tracking-widest">↔ Swipe to explore ↔</p>
                        </div>
                    @endif
                </div>
                
                <div class="flex gap-2 mt-4 overflow-x-auto pb-2 scrollbar-hide">
                    @foreach ($product->images as $img)
                        <div class="w-16 h-16 shrink-0 rounded-lg border border-default overflow-hidden bg-white">
                            <img src="{{ asset($img->image_path) }}" class="w-full h-full object-cover opacity-60 hover:opacity-100 transition-opacity cursor-pointer">
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="p-8 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider 
                            {{ $product->rarity_product == 'srare' ? 'bg-purple-100 text-purple-700 border border-purple-200' : 
                               ($product->rarity_product == 'rare' ? 'bg-blue-100 text-blue-700 border border-blue-200' : 'bg-gray-100 text-gray-600 border border-gray-200') }}">
                            ✨ {{ $product->rarity_product }}
                        </span>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-brand-soft text-brand border border-brand/20">
                            🎫 {{ $product->edition->name_edition }}
                        </span>
                    </div>

                    <h1 class="text-4xl font-black text-heading mb-4 leading-tight">{{ $product->name_product }}</h1>
                    
                    <div class="bg-slate-900 rounded-xl p-5 mb-6 shadow-lg transform -rotate-1">
                        <p class="text-slate-400 text-xs font-bold uppercase tracking-widest mb-1">Current Value</p>
                        <h2 class="text-3xl font-extrabold text-white">Rp {{ number_format($product->price_product, 0, ',', '.') }}</h2>
                    </div>

                    <div class="space-y-4">
                        <div class="flex items-center p-3 bg-neutral-secondary-soft rounded-lg border border-default">
                            <span class="text-2xl me-4">🗓️</span>
                            <div>
                                <h4 class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Production Date</h4>
                                <p class="text-sm font-bold text-heading">{{ \Carbon\Carbon::parse($product->production_date)->format('d M Y') }}</p>
                            </div>
                        </div>

                        <div class="flex items-center p-3 bg-neutral-secondary-soft rounded-lg border border-default">
                            <span class="text-2xl me-4">📦</span>
                            <div>
                                <h4 class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Stock</h4>
                                <p class="text-sm font-bold {{ $product->stock == 0 ? 'text-red-500' : 'text-heading' }}">
                                    {{ $product->stock }} pcs{{ $product->stock == 0 ? ' — Out of Stock' : '' }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center p-3 bg-neutral-secondary-soft rounded-lg border border-default">
                            <span class="text-2xl me-4">🏢</span>
                            <div>
                                <h4 class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Brand Partner</h4>
                                <p class="text-sm font-bold text-heading">{{ $product->edition->brand->name_brand }}</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
    .scrollbar-hide::-webkit-scrollbar { display: none; }
    .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
</style>

@endsection