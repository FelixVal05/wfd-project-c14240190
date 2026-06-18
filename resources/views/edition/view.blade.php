@extends('admin.base')

@section('title')
    Edition View Page
@endsection
@section('subtitle')
Edition View
@endsection

@section('caption')
View more details about your editions
@endsection

@section('content')
@if ($message)
    <div class="mb-5 text-sm text-success-strong bg-success-soft px-3 py-1 rounded-full animate-pulse">
        {{$message}}
    </div>
@endif

<div class="max-w-4xl mx-auto">
    <div class="bg-white border border-default rounded-base shadow-sm overflow-hidden">
        <div class="relative h-24 bg-brand border-b border-default">
            <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>
        </div>

        <div class="p-8">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-heading">{{ $edition->name_edition }}</h1>
                    <p class="text-brand font-medium flex items-center mt-1">
                        <span class="me-1">🏷️</span> Part of {{ $edition->brand->name_brand }}
                    </p>
                </div>
                <span class="px-3 py-1 bg-brand-soft text-brand text-xs font-bold uppercase tracking-widest rounded-full border border-brand-medium">
                    Edition Info
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 border-t border-default pt-6">
                <div class="bg-neutral-secondary-soft p-4 rounded-base border border-default-light">
                    <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Figure Size</h4>
                    <p class="text-lg text-heading font-semibold flex items-center">
                        <span class="me-2 text-xl">📏</span> {{ ucfirst($edition->size) }}
                    </p>
                </div>

                <div class="bg-neutral-secondary-soft p-4 rounded-base border border-default-light">
                    <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Brand Manufacturer</h4>
                    <p class="text-lg text-heading font-semibold flex items-center">
                        <span class="me-2 text-xl">🏢</span> {{ $edition->brand->name_brand }}
                    </p>
                </div>

                <div class="md:col-span-2">
                    <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Edition Story / Info</h4>
                    <div class="p-5 bg-white rounded-base border border-default shadow-inner italic text-gray-700 leading-relaxed">
                        "{{ $edition->description_edition }}"
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection