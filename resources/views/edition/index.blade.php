@extends('admin.base')
@section('title')
Edition Management Page
@endsection
@section('subtitle')
Edition Management
@endsection

@section('caption')
Manage and keep track of your editions
@endsection

@section('search')
<div class="flex flex-col md:flex-row items-center gap-4 w-full lg:justify-end">
    <form onsubmit="return false;" class="w-full max-w-xl">
        <div class="flex shadow-xs rounded-lg overflow-hidden -space-x-px">
            
            <button id="dropdown-button" data-dropdown-toggle="dropdown" type="button" class="inline-flex items-center shrink-0 z-10 text-slate-300 bg-slate-800 border border-slate-700 hover:bg-slate-700 hover:text-white font-medium text-sm px-4 py-2.5 focus:outline-none rounded-s-lg">
                <svg class="w-3 h-4 me-2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h10M7 12h10m-10 5h10"/></svg>
                <span>All Brands</span>
                <svg class="w-3 h-3 ms-2 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7"/></svg>
            </button>

            <div id="dropdown" class="z-10 hidden bg-slate-800 border border-slate-700 rounded-lg shadow-xl w-44 overflow-hidden">
                <ul class="p-1 text-sm text-slate-300 font-medium">
                    <li><a href="#" class="block p-2.5 hover:bg-slate-700 hover:text-white rounded-md">All Brands</a></li>
                    @foreach($brands as $brand)
                        <li><a href="#" class="block p-2.5 hover:bg-slate-700 hover:text-white rounded-md">{{ $brand->name_brand }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div class="relative w-full">
                <input type="search" name="search" class="block p-2.5 w-full z-20 text-sm text-white bg-slate-800 border-y border-slate-700 border-x-0 focus:ring-blue-500 focus:border-blue-500 placeholder-slate-500" placeholder="Search edition name..." autocomplete="off">
            </div>

            <div class="p-2.5 text-sm font-bold text-slate-400 bg-slate-800 border-y border-r border-slate-700 rounded-e-lg">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/></svg>
            </div>
        </div>
    </form>

    <button type="button" class="shrink-0 inline-flex items-center text-white bg-blue-600 hover:bg-blue-700 shadow-lg font-bold rounded-lg text-sm px-5 py-3 transition-all transform hover:scale-105 active:scale-95" onclick="window.location.href='{{ route('editions.create')}}'">
        <svg class="w-5 h-5 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
        Add New Edition
    </button>
</div>
@endsection

@section('content')
@if (session('message'))
    <div class="mb-5 text-sm text-success-strong bg-success-soft px-3 py-1 rounded-full animate-pulse">{{session('message')}}</div>
@endif

<div id="edition-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
@forelse ($editions as $i)
<div class="card-blokees flex flex-col h-full bg-white border border-default rounded-xl shadow-sm overflow-hidden edition-card" 
     data-name="{{ strtolower($i->name_edition) }}" 
     data-brand="{{ strtolower($i->brand->name_brand) }}">
    
    <div class="bg-brand px-6 py-4 border-b border-default">
        <h5 class="text-lg font-bold text-white leading-tight line-clamp-1">
            {{$i->name_edition}}
        </h5>
    </div>

    <div class="p-6 flex-grow">
        <div class="overflow-hidden bg-white rounded-lg border border-default mb-5 shadow-inner">
            <table class="w-full text-xs text-left">
                <tbody>
                    <tr class="border-b border-default hover:bg-gray-50 transition-colors">
                        <th class="px-4 py-3 bg-neutral-secondary-soft w-1/3 font-bold text-gray-400 uppercase tracking-wider">
                            🆔 Brand
                        </th>
                        <td class="px-4 py-3 text-heading font-bold text-blue-600 brand-name-label">
                            {{$i->brand->name_brand}}
                        </td>
                    </tr>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <th class="px-4 py-3 bg-neutral-secondary-soft font-bold text-gray-400 uppercase tracking-wider">
                            📦 Size
                        </th>
                        <td class="px-4 py-3 text-heading font-semibold">
                            <span class="px-2 py-0.5 bg-slate-100 rounded border border-slate-200 uppercase text-[10px]">
                                {{$i->size}}
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="space-y-1">
            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Story / Info</span>
            <p class="text-sm text-gray-600 leading-relaxed italic line-clamp-3">
                "{{$i->description_edition}}"
            </p>
        </div>
    </div>

    <div class="px-4 py-4 bg-slate-900 border-t border-default flex flex-wrap justify-center sm:justify-start gap-2 mt-auto">
            <button type="button" class="inline-flex items-center text-white bg-brand hover:bg-brand-strong shadow-lg font-bold rounded-lg text-sm px-2 py-2 transition-all transform hover:scale-105 active:scale-95" onclick="window.location.href='{{ route('editions.view',['id'=>$i->id])}}'">
                <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                View
            </button>

            <button type="button" class="inline-flex items-center text-white bg-warning hover:bg-warning-strong shadow-lg font-bold rounded-lg text-sm px-3 py-2 transition-all transform hover:scale-105 active:scale-95" onclick="window.location.href='{{ route('editions.edit',['id'=>$i->id])}}'">
                <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Edit
            </button>

            <form id="delete{{ $i->id }}" action="{{ route('editions.delete') }}" method="post" class="inline">
                @csrf
                <input type="hidden" name="id" value="{{ $i->id }}">
                <button type="button" class="inline-flex items-center text-white bg-danger hover:bg-danger-strong shadow-lg font-bold rounded-lg text-sm px-3 py-2 transition-all transform hover:scale-105 active:scale-95" onclick="if (confirm('Delete {{ $i->name_edition }}?')) { document.getElementById('delete{{ $i->id }}').submit();}">
                    <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    Delete
                </button>
            </form>
    </div>
</div>
@empty
<div class="col-span-full flex flex-col items-center justify-center py-20 bg-white rounded-2xl border-2 border-dashed border-slate-200">
    <div class="text-6xl mb-4">📦</div>
    <h3 class="text-xl font-bold text-slate-800">No Editions Found</h3>
    <p class="text-slate-500 mb-6">You haven't added any editions yet.</p>
</div>
@endforelse
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.querySelector('input[name="search"]');
    const editionCards = document.querySelectorAll('.edition-card');
    const dropdownLinks = document.querySelectorAll('#dropdown a');
    const dropdownText = document.querySelector('#dropdown-button span');
    
    let activeBrand = 'all brands';

    function filterEditions() {
        const searchTerm = searchInput.value.toLowerCase().trim();

        editionCards.forEach(card => {
            const name = card.getAttribute('data-name');
            const brand = card.getAttribute('data-brand');

            const nameMatches = name.includes(searchTerm);
            const brandMatches = (activeBrand === 'all brands' || brand === activeBrand);

            if (nameMatches && brandMatches) {
                card.style.display = 'flex'; 
            } else {
                card.style.display = 'none';
            }
        });
    }

    searchInput.addEventListener('input', filterEditions);

    dropdownLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const selectedBrand = this.innerText.toLowerCase().trim();
            activeBrand = selectedBrand;
            dropdownText.innerText = this.innerText;
            filterEditions();
            document.getElementById('dropdown').classList.add('hidden');
        });
    });
});
</script>
@endsection