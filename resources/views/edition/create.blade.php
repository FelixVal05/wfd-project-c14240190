@extends('admin.base')
@section('title')
Edition Create Page
@endsection

@section('subtitle')
Edition Create
@endsection

@section('caption')
Create new and various editions
@endsection

@section('content')
@if ($message)
    <div class="mb-5 text-sm text-danger-strong bg-danger-soft px-3 py-1 rounded-full animate-pulse">{{$message}}</div>
@endif

<form action="{{ route('editions.insert') }}" method="post">
    @csrf
    <div class="grid gap-6 mb-6 md:grid-cols-2">
        <div class="space-y-6">
            <div>
                <label for="name_edition" class="block mb-2.5 text-sm font-medium text-heading">Edition Name</label>
                <input type="text" name="name_edition" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" placeholder="Ex:Classic Class" required />
            </div>
            <div>
                <label for="size" class="block mb-2.5 text-sm font-medium text-heading">Size</label>
                <select name="size" required class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs appearance-none cursor-pointer">
                    <option value="" disabled selected>Select Size</option>
                    <option value="small">Small</option>
                    <option value="medium">Medium</option>
                    <option value="large">Large</option>
                </select>
            </div>
            @if ($brands->isNotEmpty())
            <div>
                <label for="brand_id" class="block mb-2.5 text-sm font-medium text-heading">Brand</label>
                <select name="brand_id" required class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs appearance-none cursor-pointer">
                    <option value="" disabled selected>Select Brand</option>
                    @foreach ($brands as $i)
                        <option value="{{ $i->id }}">{{$i->name_brand}}</option>
                    @endforeach
                </select>
            </div>
            @endif
            <button type="button" class="mb-5 inline-flex items-center text-white bg-brand hover:bg-brand-strong shadow-lg font-bold rounded-lg text-sm px-5 py-3 transition-all transform hover:scale-105 active:scale-95" onclick="window.location.href='{{ route('brands.create')}}'">
                <svg class="w-5 h-5 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Add New Brand
            </button>
            
            
        </div>
        <div class="space-y-6">
            <div>
                <label for="description_edition" class="block mb-2.5 text-sm font-medium text-heading">Description</label>
                <textarea name="description_edition" rows="11" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" placeholder="Description about the brand" required/></textarea>
            </div>
        </div>
    </div>   
    <button type="submmit" class="inline-flex items-center text-white bg-danger hover:bg-danger-strong shadow-lg font-bold rounded-lg text-sm px-3 py-2 transition-all transform hover:scale-105 active:scale-95">
        <svg class="w-5 h-5 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        Save
    </button>
    <button type="reset" value="Clear Form" class="inline-flex items-center text-white bg-warning hover:bg-warning-strong shadow-lg font-bold rounded-lg text-sm px-3 py-2 transition-all transform hover:scale-105 active:scale-95"> 
        <svg class="w-5 h-5 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
        </svg>
        Clear
    </button>
</form>

@endsection