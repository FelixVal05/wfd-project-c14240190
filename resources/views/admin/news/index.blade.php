@extends('admin.base')
@section('title')
News page
@endsection

@section('subtitle')
News Management
@endsection
@section('caption')
See all your news about Blokees
@endsection

@section('search')
<div class="flex flex-col md:flex-row items-center gap-4 w-full lg:justify-end">       
    <form onsubmit="return false;" class="w-full max-w-xl">
        <div class="flex shadow-xs rounded-lg overflow-hidden -space-x-px">

            <div class="relative w-full">
                <input type="search" name="search" class="block p-2.5 w-full z-20 text-sm text-white bg-slate-800 border-y border-slate-700 border-x-0 focus:ring-blue-500 focus:border-blue-500 placeholder-slate-500" placeholder="Search news name..." autocomplete="off">
            </div>

            <div class="p-2.5 text-sm font-bold text-slate-400 bg-slate-800 border-y border-r border-slate-700 rounded-e-lg">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/></svg>
            </div>
        </div>
    </form>

    <button type="button" class="shrink-0 inline-flex items-center text-white bg-blue-600 hover:bg-blue-700 shadow-lg font-bold rounded-lg text-sm px-5 py-2.5 transition-all transform hover:scale-105 active:scale-95" onclick="window.location.href='{{ route('news.create')}}'">
        <svg class="w-3 h-5 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        Add 
    </button>
</div>
@endsection

@section('content')
@if (session('message'))
    <div class="mb-5 text-sm text-success-strong bg-success-soft px-3 py-1 rounded-full animate-pulse">{{session('message')}}</div>
@endif

<div id="news-container" class="px-5 flex flex-col gap-8 max-w-7xl mx-auto">
    @forelse ($news as $i)
    <div class="news-card w-full" data-name="{{ strtolower($i->title) }}">
        <div class="bg-white border border-default rounded-xl shadow-sm overflow-hidden flex flex-col h-full">
            
            <div class="bg-slate-200 w-full relative h-64 md:h-80 lg:h-96"> 
                <img src="{{ asset($i->thumbnail) }}" 
                     alt="{{ $i->title }}" 
                     class="absolute inset-0 w-full h-full object-cover">
            </div>

            <div class="flex-grow flex flex-col p-8 bg-white">
                <div class="mb-6">
                    <h5 class="text-2xl font-bold tracking-tight text-slate-900 mb-3">
                        {{$i->title}}
                    </h5>

                    <p class="text-gray-600 text-base leading-relaxed">
                        {{ strip_tags($i->content) }}
                    </p>
                </div>

                <div class="mt-auto pt-6 border-t border-gray-100 flex flex-wrap gap-3">
                    <button type="button" class="inline-flex items-center text-white bg-brand hover:bg-brand-strong shadow-md font-bold rounded-lg text-sm px-6 py-2.5 transition-all transform hover:scale-105" onclick="window.location.href='{{ route('news.view',['id'=>$i->id])}}'">
                        <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        View Detail
                    </button>

                    <button type="button" class="inline-flex items-center text-white bg-warning hover:bg-warning-strong shadow-md font-bold rounded-lg text-sm px-6 py-2.5 transition-all transform hover:scale-105" onclick="window.location.href='{{ route('news.edit',['id'=>$i->id])}}'">
                        <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        Edit
                    </button>

                    <form id="delete{{ $i->id }}" action="{{ route('news.delete') }}" method="post" class="inline">
                        @csrf
                        <input type="hidden" name="id" value="{{ $i->id }}">
                        <button type="button" class="inline-flex items-center text-white bg-danger hover:bg-danger-strong shadow-md font-bold rounded-lg text-sm px-6 py-2.5 transition-all transform hover:scale-105" onclick="if (confirm('Delete this news?')) { document.getElementById('delete{{ $i->id }}').submit();}">
                            <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-full flex flex-col items-center justify-center py-20 bg-white rounded-2xl border-2 border-dashed border-slate-200">
        <div class="text-6xl mb-4">📦</div>
        <h3 class="text-xl font-bold text-slate-800">No News Found</h3>
    </div>
    @endforelse
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.querySelector('input[name="search"]');
        const newsCards = document.querySelectorAll('.news-card');
        const newsContainer = document.getElementById('news-container');

        // Fungsi Search
        searchInput.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            let hasResults = false;

            newsCards.forEach(card => {
                const newsName = card.getAttribute('data-name');
                
                if (newsName.includes(searchTerm)) {
                    card.style.display = 'block';
                    hasResults = true;
                } else {
                    card.style.display = 'none';
                }
            });

            // Logika untuk menampilkan pesan "Not Found" jika hasil search kosong
            let noResultMsg = document.getElementById('no-search-result');
            if (!hasResults) {
                if (!noResultMsg) {
                    const msg = document.createElement('div');
                    msg.id = 'no-search-result';
                    msg.className = 'text-center py-10 bg-white rounded-xl border border-dashed border-slate-300 w-full';
                    msg.innerHTML = `<p class="text-slate-500">No news found matching "${searchTerm}"</p>`;
                    newsContainer.appendChild(msg);
                }
            } else {
                if (noResultMsg) noResultMsg.remove();
            }
        });
    });
</script>

@endsection