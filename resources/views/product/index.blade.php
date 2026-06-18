@extends('admin.base')
@section('title')
Product Management Page
@endsection
@section('subtitle')
Product Management
@endsection

@section('caption')
Organize all of your current products
@endsection

@section('search')
<div class="flex flex-col md:flex-row items-center gap-4 w-full lg:justify-end">         
    <form onsubmit="return false;" class="w-full max-w-xl">
        <div class="flex shadow-xs rounded-lg overflow-hidden -space-x-px">
            
            <button id="dropdown-button" data-dropdown-toggle="dropdown" type="button" class="inline-flex items-center shrink-0 z-10 text-slate-300 bg-slate-800 border border-slate-700 hover:bg-slate-700 hover:text-white font-medium text-sm px-4 py-2.5 focus:outline-none rounded-s-lg transition-colors">
                <svg class="w-4 h-4 me-2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                <span>All Editions</span>
                <svg class="w-3 h-3 ms-2 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7"/></svg>
            </button>

            <div id="dropdown" class="z-10 hidden bg-slate-800 border border-slate-700 rounded-lg shadow-xl w-44 overflow-hidden">
                <ul class="p-1 text-sm text-slate-300 font-medium">
                    <li><a href="#" class="block p-2.5 hover:bg-slate-700 hover:text-white rounded-md transition-all">All Editions</a></li>
                    @foreach($editions as $edition)
                        <li><a href="#" class="block p-2.5 hover:bg-slate-700 hover:text-white rounded-md transition-all">{{ $edition->name_edition }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div class="relative w-full">
                <input type="search" name="search" class="block p-2.5 w-full z-20 text-sm text-white bg-slate-800 border-y border-slate-700 border-x-0 focus:ring-blue-500 focus:border-blue-500 placeholder-slate-500" placeholder="Search product name..." autocomplete="off">
            </div>

            <div class="p-2.5 text-sm font-bold text-slate-400 bg-slate-800 border-y border-r border-slate-700 rounded-e-lg">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/></svg>
            </div>
        </div>
    </form>

    <button type="button" class="shrink-0 inline-flex items-center text-white bg-blue-600 hover:bg-blue-700 shadow-lg font-bold rounded-lg text-sm px-5 py-2.5 transition-all transform hover:scale-105 active:scale-95" onclick="window.location.href='{{ route('products.create')}}'">
        <svg class="w-3 h-5 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        Add New Product
    </button>
</div>
@endsection
@section('content')


@if (session('message'))
    <div class="mb-5 text-sm text-success-strong bg-success-soft px-3 py-1 rounded-full animate-pulse">{{session('message')}}</div>
@endif

<div id="product-container" class="px-5 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse ($products as $i)
    <div class="card-blokees mb-6 product-card" data-name="{{ strtolower($i->name_product) }}" data-edition="{{ strtolower($i->edition->name_edition) }}">
        <div class="bg-white border border-default rounded-xl shadow-sm overflow-hidden flex flex-col h-full">
            
            <div class="bg-brand px-6 py-4 border-b border-default">
                <h5 class="text-xl font-bold tracking-tight text-white line-clamp-1">
                    {{$i->name_product}}
                </h5>
            </div>

            <div class="flex flex-col mb-6 bg-gray-50 rounded-lg p-4 border border-dashed border-default mx-4 mt-4">
                <div class="mb-5 flex overflow-x-auto snap-x snap-mandatory gap-2 scrollbar-hide" style="scroll-behavior: smooth;">
                    @foreach ($images as $j)
                        @if ($j->product_id == $i->id)
                            <div class="snap-center shrink-0 w-full flex justify-center items-center">
                                <img src="{{ asset($j->image_path)}}" alt="{{ $i->name_product }}" class="h-32 w-full object-contain">
                            </div>
                        @endif
                    @endforeach          
                </div>

                <div class="overflow-hidden bg-white rounded-lg border border-default shadow-sm mb-4">
                    <table class="w-full text-sm text-left">
                        <tbody>
                            <tr class="hover:bg-gray-50 transition-colors border-b border-gray-100">
                                <th class="px-4 py-3 bg-neutral-secondary-soft font-bold text-gray-500 uppercase text-[10px]">📦 Edition</th>
                                <td class="px-4 py-3 text-heading text-right font-medium">{{$i->edition->name_edition}}</td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <th class="px-4 py-3 bg-neutral-secondary-soft font-bold text-gray-500 uppercase text-[10px]">💰 Price</th>
                                <td class="px-4 py-3 text-heading text-right font-bold text-blue-600">Rp {{ number_format($i->price_product, 0, ',', '.') }}</td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition-colors border-b border-gray-100">
                                <th class="px-4 py-3 bg-neutral-secondary-soft font-bold text-gray-500 uppercase text-[10px]">📦 Stock</th>
                                <td class="px-4 py-3 text-heading text-right font-bold {{ $i->stock == 0 ? 'text-red-500' : 'text-green-600' }}">
                                    {{ $i->stock }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="px-4 py-4 bg-slate-900 border-t border-default flex flex-wrap justify-center sm:justify-start gap-2 mt-auto">
                <button type="button" class="inline-flex items-center text-white bg-brand hover:bg-brand-strong shadow-lg font-bold rounded-lg text-[12px] px-3 py-2 transition-all transform hover:scale-105" onclick="window.location.href='{{ route('products.view',['id'=>$i->id])}}'">
                    <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    View
                </button>

                <button type="button" class="inline-flex items-center text-white bg-warning hover:bg-warning-strong shadow-lg font-bold rounded-lg text-[12px] px-3 py-2 transition-all transform hover:scale-105" onclick="window.location.href='{{ route('products.edit',['id'=>$i->id])}}'">
                    <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Edit
                </button>

                <form id="delete{{ $i->id }}" action="{{ route('products.delete') }}" method="post" class="inline">
                    @csrf
                    <input type="hidden" name="id" value="{{ $i->id }}">
                    <button type="button" class="inline-flex items-center text-white bg-danger hover:bg-danger-strong shadow-lg font-bold rounded-lg text-[12px] px-3 py-2 transition-all transform hover:scale-105" onclick="if (confirm('Delete {{ $i->name_product }}?')) { document.getElementById('delete{{ $i->id }}').submit();}">
                        <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-full flex flex-col items-center justify-center py-20 bg-white rounded-2xl border-2 border-dashed border-slate-200">
        <div class="text-6xl mb-4">📦</div>
        <h3 class="text-xl font-bold text-slate-800">No Products Found</h3>
        <p class="text-slate-500 mb-6">You haven't added any products yet.</p>
    </div>
    @endforelse
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.querySelector('input[name="search"]');
    const productCards = document.querySelectorAll('.product-card');
    const dropdownLinks = document.querySelectorAll('#dropdown a');
    const dropdownText = document.querySelector('#dropdown-button span');
    
    let activeEdition = 'all editions';

    function filterProducts() {
        const searchTerm = searchInput.value.toLowerCase().trim();

        productCards.forEach(card => {
            const name = card.getAttribute('data-name');
            const edition = card.getAttribute('data-edition');

            const nameMatches = name.includes(searchTerm);
            const editionMatches = (activeEdition === 'all editions' || edition === activeEdition);

            if (nameMatches && editionMatches) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    }

    searchInput.addEventListener('input', filterProducts);

    dropdownLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            const selectedEdition = this.innerText.toLowerCase().trim();
            activeEdition = selectedEdition;

            dropdownText.innerText = this.innerText;

            filterProducts();
            
            document.getElementById('dropdown').classList.add('hidden');
        });
    });
});
</script>
@endsection