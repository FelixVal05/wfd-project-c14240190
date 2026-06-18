@extends('admin.base')

@section('title')
    Brand View Page
@endsection

@section('subtitle')
Brand View
@endsection

@section('caption')
View more details about the collaborations brand
@endsection

@section('content')
@if ($message)
    <div class="mb-5 text-sm text-success-strong bg-success-soft px-3 py-1 rounded-full animate-pulse">
        {{$message}}
    </div>
@endif

<div class="max-w-4xl mx-auto">
    <div class="bg-white border border-default rounded-base shadow-sm overflow-hidden">
        <div class="relative h-40 bg-gradient-to-r from-brand to-brand-strong overflow-visible">
            <div class="absolute inset-0 opacity-15 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>
            <div class="absolute -bottom-10 left-8">
                <div class="w-28 h-28 bg-white border-4 border-white rounded-xl shadow-md overflow-hidden flex items-center justify-center">
                    <img src="{{ asset($brand->logo_brand) }}" alt="{{ $brand->name_brand }}" class="max-h-full max-w-full object-contain p-2">
                </div>
            </div>
        </div>

        <div class="pt-12 p-8">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-heading">{{ $brand->name_brand }}</h1>
                    <p class="text-brand font-medium">Official Blokees Partner</p>
                </div>
                <a href="{{ $brand->website_brand }}" target="_blank" class="inline-flex items-center text-white bg-brand hover:bg-brand-strong shadow-lg font-bold rounded-lg text-sm px-3 py-2 transition-all transform hover:scale-105 active:scale-95">
                    Visit Website
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 border-t border-default pt-6">
                <div>
                    <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Origin Country</h4>
                    <p class="text-lg text-heading flex items-center">
                        <span class="me-2 text-xl">🌍</span> {{ $brand->origin_country }}
                    </p>
                </div>
                <div>
                    <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Year Production</h4>
                    <p class="text-lg text-heading flex items-center">
                        <span class="me-2 text-xl">📅</span> {{ $brand->year_production }}
                    </p>
                </div>
                <div class="md:col-span-2">
                    <div class="md:col-span-2">
                        <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Edition Story / Info</h4>
                        <div class="p-5 bg-white rounded-base border border-default shadow-inner italic text-gray-700 leading-relaxed">
                            "{{ $brand->description_brand }}"
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection