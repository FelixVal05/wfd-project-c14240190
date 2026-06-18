@extends('admin.base')
@section('title')
News Create Page
@endsection
@section('subtitle')
News Create
@endsection
@section('caption')
Start creating news about blokees
@endsection
@section('content')

@if ($errors->any())
    <div class="mb-5 text-sm text-danger-strong bg-danger-soft px-4 py-3 rounded-lg animate-pulse border border-danger-strong/20">
        @foreach ($errors->all() as $error)
            <p>⚠️ {{ $error }}</p>
        @endforeach
    </div>
@endif

<form action="{{ route('news.insert') }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="px-5 grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <div class="lg:col-span-2 space-y-6">
            <div class="space-y-6 bg-white p-6 rounded-xl border border-default shadow-sm">
                <div>
                    <label for="title" class="block mb-2.5 text-sm font-medium text-heading">🏷️ Title</label>
                    <input type="text" name="title" id="title" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" placeholder="Ex: New Collaboration with Transformers" required />
                </div>

                <div>
                    <label for="link" class="block mb-2.5 text-sm font-medium text-heading">🌐 Reference Link</label>
                    <input type="url" name="link" id="link" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" placeholder="https://..." >
                </div>

                <div>
                    <label for="content" class="block mb-2.5 text-sm font-medium text-heading">📝 Content News</label>
                    <textarea name="content" id="content" rows="8" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" placeholder="Write news detail here..." required></textarea>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white p-6 rounded-xl border border-default shadow-sm">
                <label class="block mb-4 text-sm font-medium text-heading" for="file_input">🖼️ News Thumbnail</label>
                
                <div id="preview-container" class="hidden relative mb-4 w-full aspect-video overflow-hidden rounded-base border border-default-medium">
                    <img id="image-preview" src="#" alt="Preview" class="w-full h-full object-cover">
                    <button type="button" onclick="cancelImage()" class="absolute top-2 right-2 bg-danger text-white rounded-full w-6 h-6 flex items-center justify-center text-xs hover:bg-danger-strong shadow-md transition-transform hover:scale-110">✕</button>
                </div>

                <div class="flex items-center justify-center w-full">
                    <label for="file_input" class="flex flex-col items-center justify-center w-full h-32 border-2 border-default-medium border-dashed rounded-base cursor-pointer bg-neutral-secondary-medium hover:bg-neutral-secondary-soft transition-colors">
                        <div class="flex flex-col items-center justify-center pt-5 pb-6 text-center">
                            <svg class="w-8 h-8 mb-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                            <p class="text-xs text-slate-500 px-2"><span class="font-bold text-brand">Click to upload</span> or drag and drop</p>
                        </div>
                        <input name="thumbnail" id="file_input" type="file" class="hidden" accept="image/*" onchange="previewImage(event)" required />
                    </label>
                </div>
            </div>

            <div class="bg-slate-900 p-6 rounded-xl shadow-lg space-y-3">
                <button type="submit" class="w-full inline-flex items-center justify-center text-white bg-blue-600 hover:bg-blue-700 shadow-lg font-bold rounded-lg text-sm px-5 py-3 transition-all transform hover:scale-105 active:scale-95">
                    <svg class="w-5 h-5 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Save News
                </button>
                
                <button type="reset" onclick="cancelImage()" class="w-full inline-flex items-center justify-center text-white bg-warning hover:bg-warning-strong shadow-lg font-bold rounded-lg text-sm px-5 py-3 transition-all transform hover:scale-105 active:scale-95">
                    <svg class="w-5 h-5 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    Reset Form
                </button>
            </div>
        </div>
    </div>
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