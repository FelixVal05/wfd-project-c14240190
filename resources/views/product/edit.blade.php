@extends('admin.base')

@section('title')
    Product Edit Page
@endsection
@section('subtitle')
Product Edit
@endsection

@section('caption')
Update your product details and images
@endsection
@section('content')

@if (session('message'))
    <div class="mb-5 text-sm text-success-strong bg-success-soft px-3 py-1 rounded-full animate-pulse">
        {{ session('message') }}
    </div>
@endif

<form action="{{ route('products.update') }}" method="post" enctype="multipart/form-data" id="editProductForm">
    @csrf
    <input type="hidden" name="id" value="{{ $product->id }}">
    
    <div class="px-5 grid gap-6 mb-6 md:grid-cols-2">
        <div class="space-y-6">
            <div>
                <label for="name_product" class="block mb-2.5 text-sm font-medium text-heading">🏷️ Product Name</label>
                <input type="text" name="name_product" value="{{ $product->name_product }}" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs" required />
            </div>
            
            <div>
                <label for="rarity_product" class="block mb-2.5 text-sm font-medium text-heading">✨ Rarity</label>
                <select name="rarity_product" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs cursor-pointer">
                    <option value="common" {{ $product->rarity_product == 'common' ? 'selected' : '' }}>Common</option>
                    <option value="rare" {{ $product->rarity_product == 'rare' ? 'selected' : '' }}>Rare</option>
                    <option value="srare" {{ $product->rarity_product == 'srare' ? 'selected' : '' }}>Super Rare</option>
                </select>
            </div>

            <div>
                <label for="price_product" class="block mb-2.5 text-sm font-medium text-heading">💰 Price</label>
                <input type="number" name="price_product" value="{{ $product->price_product }}" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs" required />
            </div>

            <div>
                <label class="block mb-2.5 text-sm font-medium text-heading">📦 Stock</label>
                <input type="number" name="stock" min="0" value="{{ $product->stock }}"
                    class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs"
                    required />
            </div>
            
            <div>
                <label for="edition_id" class="block mb-2.5 text-sm font-medium text-heading">🎫 Edition</label>
                <select name="edition_id" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs cursor-pointer">
                    @foreach ($editions as $ed)
                        <option value="{{ $ed->id }}" {{ $ed->id == $product->edition_id ? 'selected' : '' }}>
                            {{ $ed->name_edition }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="space-y-6">
            <div>
                <label for="production_date" class="block mb-2.5 text-sm font-medium text-heading">🗓️ Production Date</label>
                <input type="date" name="production_date" value="{{ $product->production_date }}" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs" />
            </div>
            
            <label class="block mb-2.5 text-sm font-medium text-heading">🖼️ Product Images</label>
            
            <div id="preview-container" class="flex flex-wrap gap-4 mb-4">
                @foreach($product->images as $img)
                    <div class="relative w-24 h-24 group old-image" data-image-id="{{ $img->id }}">
                        <img src="{{ asset($img->image_path) }}" class="w-full h-full object-cover rounded-lg border border-slate-300 shadow-md">
                        <button type="button" onclick="removeOldImage(this, {{ $img->id }})" 
                            class="absolute -top-2 -right-2 bg-red-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs shadow-xl hover:bg-red-700 transition-all">
                            ✕
                        </button>
                        <input type="hidden" name="delete_images[]" value="" class="delete-input">
                    </div>
                @endforeach
            </div>

            <input name="image_product[]" id="file_input" type="file" accept="image/*" multiple class="hidden" onchange="handleFiles(this.files)">
            
            <div class="flex gap-2">
                <button type="button" onclick="document.getElementById('file_input').click()" class="inline-flex items-center text-white bg-brand hover:bg-brand-strong shadow-lg font-bold rounded-lg text-sm px-3 py-2 transition-all transform hover:scale-105 active:scale-95">
                    ➕ Add More Images
                </button>
            </div>
            <p class="text-xs text-slate-400 italic">*New images will be added to the existing collection.</p>
        </div>
    </div> 

    <div class="px-5">
        <button type="submit" class="inline-flex items-center text-white bg-danger hover:bg-danger-strong shadow-lg font-bold rounded-lg text-sm px-6 py-3 transition-all transform hover:scale-105 active:scale-95">
            <svg class="w-5 h-5 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Save
        </button>
    </div>
</form>

<script>
    let fileStorage = new DataTransfer();
    const container = document.getElementById('preview-container');
    const fileInput = document.getElementById('file_input');

    function handleFiles(files) {
        Array.from(files).forEach(file => {
            fileStorage.items.add(file);
            const reader = new FileReader();
            reader.onload = (e) => {
                const div = document.createElement('div');
                div.className = "relative w-24 h-24 group animate-in fade-in zoom-in duration-300";
                const fileId = file.name + file.lastModified;
                div.setAttribute('data-id', fileId);

                div.innerHTML = `
                    <img src="${e.target.result}" class="w-full h-full object-cover rounded-lg border-2 border-brand shadow-md">
                    <button type="button" onclick="removeSingleNewImage('${fileId}')" 
                        class="absolute -top-2 -right-2 bg-red-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs shadow-xl">
                        ✕
                    </button>
                `;
                container.appendChild(div);
            };
            reader.readAsDataURL(file);
        });
        fileInput.files = fileStorage.files;
    }

    function removeSingleNewImage(id) {
        const newDataTransfer = new DataTransfer();
        Array.from(fileStorage.files).forEach(file => {
            if ((file.name + file.lastModified) !== id) {
                newDataTransfer.items.add(file);
            }
        });
        fileStorage = newDataTransfer;
        fileInput.files = fileStorage.files;
        document.querySelector(`[data-id="${id}"]`).remove();
    }

    function removeOldImage(btn, imageId) {
        if(confirm('Delete this existing image?')) {
            const parent = btn.parentElement;
            parent.querySelector('.delete-input').value = imageId;
            parent.classList.add('hidden');
        }
    }
</script>

@endsection