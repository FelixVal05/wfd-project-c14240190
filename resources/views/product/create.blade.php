@extends('admin.base')
@section('title')
Product Create Page
@endsection

@section('subtitle')
Product Create
@endsection

@section('caption')
Create your products here
@endsection

@section('content')
<form action="{{ route('products.insert') }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="px-5 grid gap-6 mb-6 md:grid-cols-2">
        <div class="space-y-6">
            <div>
                <label for="name_product" class="block mb-2.5 text-sm font-medium text-heading">🏷️Product Name</label>
                <input type="text" name="name_product" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" placeholder="Ex:Iron Man" required />
            </div>
            <div>
                <label for="rarity_product" class="block mb-2.5 text-sm font-medium text-heading">✨Rarity Product</label>
                <select name="rarity_product" required class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs appearance-none cursor-pointer">
                    <option value="" disabled selected>Select Rarity</option>
                    <option value="common">Common</option>
                    <option value="rare">Rare</option>
                    <option value="srare">Super Rare</option>
                </select>
            </div>
            <div>
                <label for="price_product" class="block mb-2.5 text-sm font-medium text-heading">💰Price</label>
                <input type="number" name="price_product" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" placeholder="Rp..." required />
            </div>
            <div>
                <label class="block mb-2.5 text-sm font-medium text-heading">📦 Stock</label>
                <input type="number" name="stock" min="0" value="0"
                    class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs"
                    placeholder="0" required />
            </div>
            <div>
                <label for="production_date" class="block mb-2.5 text-sm font-medium text-heading">🗓️Production Date</label>
                <input type="date" name="production_date" required class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body"/>
            </div>
        </div>

        <div class="space-y-6">
            @if ($editions->isNotEmpty())
            <div>
                <label for="edition_id" class="block mb-2.5 text-sm font-medium text-heading">🎫Edition</label>
                <select name="edition_id" required class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs appearance-none cursor-pointer">
                    <option value="" disabled selected>Select Edition</option>
                    @foreach ($editions as $i)
                        <option value="{{ $i->id }}">{{$i->name_edition}}</option>
                    @endforeach
                </select>
            </div>
            @endif
            <button type="button" class="mb-5 inline-flex items-center text-white bg-brand hover:bg-brand-strong shadow-lg font-bold rounded-lg text-sm px-5 py-3 transition-all transform hover:scale-105 active:scale-95" onclick="window.location.href='{{ route('editions.create')}}'">
                <svg class="w-5 h-5 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Add New Edition
            </button>
            
                
            <label class="block mb-2.5 text-sm font-medium text-heading">🖼️Upload Product Image</label>
            
            <div id="preview-container" class="flex flex-wrap gap-4 mb-4"></div>
            
            <input name="image_product[]" id="file_input" type="file" accept="image/*" multiple class="hidden" onchange="handleFiles(this.files)" required/>
            
            <div class="flex gap-2">
                <button type="button" onclick="document.getElementById('file_input').click()" class="inline-flex items-center text-white bg-brand hover:bg-brand-strong shadow-lg font-bold rounded-lg text-sm px-3 py-2 transition-all transform hover:scale-105 active:scale-95">
                    ➕ Add Images
                </button>
                <button type="button" onclick="clearAllImages()" class="inline-flex items-center text-white bg-slate-500 hover:bg-slate-600 shadow-lg font-bold rounded-lg text-sm px-3 py-2 transition-all transform hover:scale-105 active:scale-95">
                    🗑️ Clear All
                </button>
            </div>
        </div>
    </div>   

    <button type="submit" class="inline-flex items-center text-white bg-danger hover:bg-danger-strong shadow-lg font-bold rounded-lg text-sm px-3 py-2 transition-all transform hover:scale-105 active:scale-95">
        <svg class="w-5 h-5 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        Save
    </button>
    
    <button type="reset" onclick="clearAllImages()" class="inline-flex items-center text-white bg-warning hover:bg-warning-strong shadow-lg font-bold rounded-lg text-sm px-3 py-2 transition-all transform hover:scale-105 active:scale-95">
        <svg class="w-5 h-5 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
        </svg>
        Reset
    </button>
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
                div.className = "relative w-24 h-24 group";
                const fileId = file.name + file.lastModified;
                div.setAttribute('data-id', fileId);

                div.innerHTML = `
                    <img src="${e.target.result}" class="w-full h-full object-cover rounded-base border border-default-medium shadow-sm">
                    <button type="button" onclick="removeSingleImage('${fileId}')" 
                        class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-[10px] shadow-md hover:bg-red-700">
                        ✕
                    </button>
                `;
                container.appendChild(div);
            };
            reader.readAsDataURL(file);
        });
        fileInput.files = fileStorage.files;
    }

    function removeSingleImage(id) {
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

    function clearAllImages() {
        fileStorage = new DataTransfer();
        fileInput.files = fileStorage.files;
        container.innerHTML = '';
        fileInput.value = '';
    }
</script>
@endsection