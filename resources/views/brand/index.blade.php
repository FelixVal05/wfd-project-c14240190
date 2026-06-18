@extends('admin.base')
@section('title')
Brand Management Page
@endsection

@section('subtitle')
Brand Management
@endsection

@section('search')
<div class="flex flex-col md:flex-row items-center gap-4 w-full lg:justify-end">       
    <form onsubmit="return false;" class="w-full max-w-md">
        <div class="relative shadow-sm rounded-lg overflow-hidden">
            <div class="absolute inset-y-0 start-0 flex items-center ps-3.5 pointer-events-none">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/>
                </svg>
            </div>
            
            <input type="search" name="search" class="block w-full p-3 ps-10 text-sm text-white bg-slate-800 border border-slate-700 rounded-lg focus:ring-blue-500 focus:border-blue-500 placeholder-slate-500 transition-all" placeholder="Search brand name..." autocomplete="off">
        </div>
    </form>

    <button type="button" class="shrink-0 inline-flex items-center text-white bg-blue-600 hover:bg-blue-700 shadow-lg font-bold rounded-lg text-sm px-5 py-3 transition-all transform hover:scale-105 active:scale-95" onclick="window.location.href='{{ route('brands.create')}}'">
        <svg class="w-5 h-5 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
        Add New Brand
    </button>
</div>
@endsection

@section('caption')
Manage and organize your partner brands
@endsection

@section('content')
@if (session('message'))
    <div class="mb-5 text-sm text-success-strong bg-success-soft px-3 py-1 rounded-full animate-pulse">{{session('message')}}</div>
@endif

<div id="brand-container" class="px-5 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
@forelse ($brands as $i)
<div class="card-blokees mb-6 brand-card" data-name="{{ strtolower($i->name_brand) }}">
    <div class="bg-white border border-default rounded-xl shadow-sm overflow-hidden flex flex-col h-full">
        
        <div class="bg-brand px-6 py-4 border-b border-default">
            <h5 class="text-xl font-bold tracking-tight text-white line-clamp-1">
                {{$i->name_brand}}
            </h5>
        </div>

        <div class="p-6 flex-grow">
            <div class="flex justify-center mb-6 bg-gray-50 rounded-lg p-4 border border-dashed border-default">
                <img src="{{ asset($i->logo_brand)}}" alt="{{ $i->name_brand }} logo" class="h-20 object-contain">
            </div>

            <div class="overflow-hidden bg-white rounded-lg border border-default shadow-sm mb-4">
                <table class="w-full text-sm text-left">
                    <tbody>
                        <tr class="border-b border-default hover:bg-gray-50 transition-colors">
                            <th class="px-4 py-3 bg-neutral-secondary-soft w-1/2 font-bold text-gray-500 uppercase text-[10px]">
                                📅 Year Production
                            </th>
                            <td class="px-4 py-3 text-heading font-semibold text-right">
                                {{$i->year_production}}
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <th class="px-4 py-3 bg-neutral-secondary-soft font-bold text-gray-500 uppercase text-[10px]">
                                🌍 Origin Country
                            </th>
                            <td class="px-4 py-3 text-heading text-right">
                                {{$i->origin_country}}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="space-y-1">
                <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Description</label>
                <p class="text-xs text-gray-600 leading-relaxed line-clamp-3 italic">
                    "{{$i->description_brand}}"
                </p>
            </div>
        </div>

        <div class="px-4 py-4 bg-slate-900 border-t border-default flex flex-wrap justify-center sm:justify-start gap-2 mt-auto">
            <button type="button" class="inline-flex items-center text-white bg-brand hover:bg-brand-strong shadow-lg font-bold rounded-lg text-sm px-2 py-2 transition-all transform hover:scale-105 active:scale-95" onclick="window.location.href='{{ route('brands.view',['id'=>$i->id])}}'">
                <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                View
            </button>

            <button type="button" class="inline-flex items-center text-white bg-warning hover:bg-warning-strong shadow-lg font-bold rounded-lg text-sm px-2 py-2 transition-all transform hover:scale-105 active:scale-95" onclick="window.location.href='{{ route('brands.edit',['id'=>$i->id])}}'">
                <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Edit
            </button>

            <form id="delete{{ $i->id }}" action="{{ route('brands.delete') }}" method="post" class="inline">
                @csrf
                <input type="hidden" name="id" value="{{ $i->id }}">
                <button type="button" class="inline-flex items-center text-white bg-danger hover:bg-danger-strong shadow-lg font-bold rounded-lg text-sm px-2 py-2 transition-all transform hover:scale-105 active:scale-95" onclick="if (confirm('Delete {{ $i->name_brand }}?')) { document.getElementById('delete{{ $i->id }}').submit();}">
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
    <h3 class="text-xl font-bold text-slate-800">No Brands Found</h3>
    <p class="text-slate-500 mb-6">You haven't added any brands yet.</p>
</div>
@endforelse
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.querySelector('input[name="search"]');
    const brandCards = document.querySelectorAll('.brand-card');

    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase().trim();

        brandCards.forEach(card => {
            const brandName = card.getAttribute('data-name');
            
            if (brandName.includes(searchTerm)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });
});
</script>

@endsection