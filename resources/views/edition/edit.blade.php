@extends('admin.base')

@section('title')
    Edition Edit Page
@endsection

@section('subtitle')
Edition Edit
@endsection

@section('caption')
Edit your edition's related information
@endsection

@section('content')

@if ($message)
    <div class="mb-5 text-sm text-danger-strong bg-danger-soft px-3 py-1 rounded-full animate-pulse">
        {{$message}}
    </div>
@endif

<form action="{{ route('editions.update') }}" method="post">
    @csrf
    <input type="hidden" name="id" value="{{ $edition->id }}">
    <div class="grid gap-6 mb-6 md:grid-cols-2">
        <div class="space-y-6">
            <div>
                <label for="name_edition" class="block mb-2.5 text-sm font-medium text-heading">Edition Name</label>
                <input type="text" name="name_edition" value="{{ $edition->name_edition }}" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" placeholder="Ex:Transformers" required />
            </div>
            <div>
                <label for="size" class="block mb-2.5 text-sm font-medium text-heading">Size</label>
                <select name="size" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs appearance-none cursor-pointer">
                    <option value="small" {{ $edition->size == 'small' ? 'selected' : '' }}>Small</option>
                    <option value="medium" {{ $edition->size == 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="large" {{ $edition->size == 'large' ? 'selected' : '' }}>Large</option>
                </select>
            </div>
            <div>
                <label for="brand_id" class="block mb-2.5 text-sm font-medium text-heading">Brand</label>
                <select name="brand_id" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs appearance-none cursor-pointer">
                    @foreach ($brands as $i)
                        <option value="{{ $i->id }}" {{ $i->id == $edition->brand_id ? 'selected' : '' }}>
                            {{ $i->name_brand }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="space-y-6">
            <div>
                <label for="description_edition" class="block mb-2.5 text-sm font-medium text-heading">Description</label>
                <textarea type="text" name="description_edition" rows="4" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" placeholder="Description" required>{{ $edition->description_edition }}</textarea>
            </div>
        </div>
    </div> 
    <button type="submit" class="inline-flex items-center text-white bg-danger hover:bg-danger-strong shadow-lg font-bold rounded-lg text-sm px-3 py-2 transition-all transform hover:scale-105 active:scale-95">
        <svg class="w-5 h-5 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        Save
    </button>  
</form>

@endsection