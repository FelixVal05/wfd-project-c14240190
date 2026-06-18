@extends('admin.base')

@section('title')
    News Edit Page
@endsection

@section('subtitle')
News Edit
@endsection
@section('caption')
Update your news content information
@endsection

@section('content')
@if ($message)
    <div class="mb-5 text-sm text-danger-strong bg-danger-soft px-4 py-3 rounded-lg animate-pulse border border-danger-strong/20">
        {{$message}}
    </div>
@endif

<form action="{{ route('news.update') }}" method="post" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="id" value="{{ $news->id }}">

    <div class="px-5 grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <div class="lg:col-span-2 space-y-6">
            <div class="space-y-6 bg-white p-6 rounded-xl border border-default shadow-sm">
                <div>
                    <label for="title" class="block mb-2.5 text-sm font-medium text-heading">🏷️ Title</label>
                    <input type="text" name="title" id="title" value="{{ $news->title }}" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" placeholder="Ex: New Collaboration with Transformers" required />
                </div>

                <div>
                    <label for="link" class="block mb-2.5 text-sm font-medium text-heading">🌐 Reference Link</label>
                    <input type="url" name="link" id="link" value="{{ $news->link }}" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" placeholder="https://...">
                </div>

                <div>
                    <label for="content" class="block mb-2.5 text-sm font-medium text-heading">📝 Content News</label>
                    <textarea name="content" id="content" rows="10" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" placeholder="Write news detail here..." required>{{ $news->content }}</textarea>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white p-6 rounded-xl border border-default shadow-sm">
                <label class="block mb-4 text-sm font-medium text-heading">🖼️ News Thumbnail</label>
                
                <div id="preview-container" class="relative mb-4 w-full aspect-video overflow-hidden rounded-base border border-default-medium">
                    <img id="image-preview" src="{{ asset($news->thumbnail) }}" alt="Preview" class="w-full h-full object-cover">
                </div>

                <div class="flex items-center justify-center w-full">
                    <label for="file_input" class="flex flex-col items-center justify-center w-full h-32 border-2 border-default-medium border-dashed rounded-base cursor-pointer bg-neutral-secondary-medium hover:bg-neutral-secondary-soft transition-colors text-center">
                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                            <svg class="w-8 h-8 mb-2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <p class="text-[10px] font-bold text-brand uppercase">Change Image</p>
                        </div>
                        <input name="thumbnail" id="file_input" type="file" class="hidden" accept="image/*" onchange="previewImage(event)" />
                    </label>
                </div>
                <p class="mt-2 text-[10px] text-slate-400 italic">Leave empty if you don't want to change the image.</p>
            </div>

            <div class="bg-slate-900 p-6 rounded-xl shadow-lg">
                <button type="submit" class="w-full inline-flex items-center justify-center text-white bg-blue-600 hover:bg-blue-700 shadow-lg font-bold rounded-lg text-sm px-5 py-3 transition-all transform hover:scale-105 active:scale-95">
                    <svg class="w-5 h-5 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                    Update News
                </button>
            </div>
        </div>
    </div>
</form>

<script>
    function previewImage(event) {
        const input = event.target;
        const previewImage = document.getElementById('image-preview');

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImage.src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection