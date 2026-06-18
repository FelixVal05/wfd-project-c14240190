@extends('admin.base')

@section('title')
    News View Page
@endsection

@section('subtitle')
News View
@endsection
@section('caption')
Reading full details of the news article
@endsection

@section('content')
<div class="max-w-5xl mx-auto px-5 pb-10">
    <div class="bg-white border border-default rounded-xl shadow-sm overflow-hidden">
        
        <div class="relative h-[400px] w-full bg-slate-200">
            <img src="{{ asset($news->thumbnail) }}" alt="{{ $news->title }}" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
            
            <div class="absolute bottom-8 left-8 right-8">
                <span class="px-3 py-1 bg-brand text-white text-xs font-bold rounded-full uppercase tracking-wider shadow-lg">
                    Latest News
                </span>
                <h1 class="text-4xl font-black text-white mt-3 leading-tight drop-shadow-md">
                    {{ $news->title }}
                </h1>
            </div>
        </div>

        <div class="p-8 lg:p-12">
            <div class="flex flex-wrap items-center justify-between gap-4 mb-8 pb-6 border-b border-default">
                <div class="flex items-center gap-6">
                    <div class="flex flex-col">
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Published On</span>
                        <span class="text-slate-700 font-semibold">{{ $news->created_at->format('d M Y') }}</span>
                    </div>
                    <div class="h-8 w-px bg-default"></div>
                    <div class="flex flex-col">
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Reference</span>
                        <a href="{{ $news->link }}" target="_blank" class="text-blue-600 font-semibold hover:underline flex items-center">
                            Original Source <svg class="w-3 h-3 ms-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </a>
                    </div>
                </div>
            </div>

            <div class="prose prose-slate max-w-none">
                <div class="text-slate-700 leading-relaxed text-lg space-y-6">
                    {!! nl2br(e($news->content)) !!}
                </div>
            </div>

            <div class="mt-12 pt-8 border-t border-default flex justify-center">
                <div class="text-center">
                    <p class="text-slate-400 text-sm italic">End of Article</p>
                    <div class="flex justify-center gap-2 mt-4">
                        <span class="w-2 h-2 rounded-full bg-brand"></span>
                        <span class="w-2 h-2 rounded-full bg-brand/50"></span>
                        <span class="w-2 h-2 rounded-full bg-brand/20"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection