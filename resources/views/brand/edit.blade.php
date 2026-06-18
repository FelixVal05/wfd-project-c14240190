@extends('admin.base')

@section('title')
    Brand Edit Page
@endsection

@section('content')

@section('subtitle')
Brand Edit
@endsection

@section('caption')
Edit information of your collaboration brands
@endsection

@if ($message)
    <div class="mb-5 text-sm text-danger-strong bg-danger-soft px-3 py-1 rounded-full animate-pulse">
        {{$message}}
    </div>
@endif

<form action="{{ route('brands.update') }}" method="post" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="id" value="{{ $brand->id }}">
    <div class="px-5 grid gap-6 mb-6 md:grid-cols-2">
        <div class="space-y-6">
            <div>
                <label for="name_brand" class="block mb-2.5 text-sm font-medium text-heading">🏷️Brand Name</label>
                <input type="text" name="name_brand" value="{{ $brand->name_brand }}" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" placeholder="Ex:Transformers" required />
            </div>

            <div>
                <label for="year_production" class="block mb-2.5 text-sm font-medium text-heading">📅Year Production</label>
                <input type="number" min="2023" max="2026" step="1" name="year_production" value="{{ $brand->year_production }}" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" placeholder="Year" required />
            </div>

            <div>
                <label for="origin_country" class="block mb-2.5 text-sm font-medium text-heading">🌍Origin Country</label>
                <input type="text" name="origin_country" value="{{ $brand->origin_country }}" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" placeholder="Ex:America" required />
            </div>

            <div>
                <label for="website_brand" class="block mb-2.5 text-sm font-medium text-heading">🌐Website</label>
                <input type="text" name="website_brand" value="{{ $brand->website_brand }}" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" placeholder="http:/...."/>
            </div>
        </div>

        <div class="space-y-6">
            <div>
                <label for="description_brand" class="block mb-2.5 text-sm font-medium text-heading">📝Description</label>
                <textarea type="text" name="description_brand" rows="4" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" placeholder="Description" required>{{ $brand->description_brand }}</textarea>
            </div>

            <div>
                <p class="text-sm text-gray-500 mb-2">🖼️Current Logo:</p>
                <img id="preview" src="{{ asset($brand->logo_brand) }}" class="w-50">
            </div>

            <input name="logo_brand" type="file" onchange="previewImage(this)">
        </div>
    </div> 
    
    <button type="submit" class="inline-flex items-center text-white bg-danger hover:bg-danger-strong shadow-lg font-bold rounded-lg text-sm px-3 py-2 transition-all transform hover:scale-105 active:scale-95">
        <svg class="w-5 h-5 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        Save
    </button>  
</form>


<script>
    function previewImage(input){
        if (input.files && input.files[0]){
            var reader = new FileReader();
            reader.onload = function(e){
                document.getElementById('preview').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection