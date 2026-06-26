@extends('admin.base')
@section('title')
Brand Create Page
@endsection

@section('subtitle')
Brand Create
@endsection

@section('caption')
Start and create collaboration with various brands
@endsection

@section('content')
@if ($message)
    <div class="mb-5 text-sm text-danger-strong bg-danger-soft px-3 py-1 rounded-full animate-pulse">{{$message}}</div>
@endif

<form action="{{ route('brands.insert') }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="px-5 grid gap-6 mb-6 md:grid-cols-2">
        <div class="space-y-6">
            <div>
                <label for="name_brand" class="block mb-2.5 text-sm font-medium text-heading">🏷️Brand Name</label>
                <input type="text" name="name_brand" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" placeholder="Ex:Transformers" required />
            </div>

            <div>
                <label for="year_production" class="block mb-2.5 text-sm font-medium text-heading">📅Year Production</label>
                <input type="number" min="2023" max="2026" step="1" name="year_production" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" placeholder="Year" required />
            </div>

            <div>
                <label for="origin_country" class="block mb-2.5 text-sm font-medium text-heading">🌍Origin Country</label>
                <input type="text" name="origin_country" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" placeholder="Ex:America" required />
            </div>

            <div>
                <label for="website_brand" class="block mb-2.5 text-sm font-medium text-heading">🌐Website</label>
                <input type="text" name="website_brand" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" placeholder="http:/...."/>
            </div>
        </div>

        <div class="space-y-6">
            <div>
                <label for="description_brand" class="block mb-2.5 text-sm font-medium text-heading">📝Description</label>
                <textarea name="description_brand" rows="4" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" placeholder="Description about the brand" required></textarea>
            </div>

            <label class="block mb-2.5 text-sm font-medium text-heading" for="file_input">🖼️Upload Brand Logo</label>
            <div id="preview-container" class="hidden relative mb-4 w-32 h-32">
                <img id="image-preview" src="#" alt="Preview" class="w-full h-full object-cover rounded-base border border-default-medium">
                <button type="button" onclick="cancelImage()" class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs hover:bg-red-600 shadow-md">✕</button>
            </div>

            <input name="logo_brand" onchange="previewImage(event)" class="cursor-pointer bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full shadow-xs placeholder:text-body" id="file_input" type="file" accept="image/*" required>
        </div>
    </div>   

    <button type="submit" class="inline-flex items-center text-white bg-danger hover:bg-danger-strong shadow-lg font-bold rounded-lg text-sm px-3 py-2 transition-all transform hover:scale-105 active:scale-95">
        <svg class="w-5 h-5 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        Save
    </button>
    
    <button type="reset" value="Clear Form" class="inline-flex items-center text-white bg-warning hover:bg-warning-strong shadow-lg font-bold rounded-lg text-sm px-3 py-2 transition-all transform hover:scale-105 active:scale-95">
        <svg class="w-5 h-5 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
        </svg>
        Reset
    </button>
</form>


<script>
    function previewImage(event) {
        const input = event.target;
        const previewContainer = document.getElementById('preview-container');
        const previewImage = document.getElementById('image-preview');

        if (input.files && input.files[0]) {
            const reader = new FileReader();

            reader.onload = function(e) {
                previewImage.src = e.target.result;
                previewContainer.classList.remove('hidden'); 
            }

            reader.readAsDataURL(input.files[0]);
        }
    }

    function cancelImage() {
        const input = document.getElementById('file_input');
        const previewContainer = document.getElementById('preview-container');
        const previewImage = document.getElementById('image-preview');

        input.value = ""; 
        previewImage.src = "#";
        previewContainer.classList.add('hidden'); 
    }
</script>
@endsection