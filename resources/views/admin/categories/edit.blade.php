@extends('layouts.admin')

@section('title', 'Edit Produk')

@section('content')
<h1 class="text-2xl font-bold mb-6">Edit Produk</h1>

{{-- Error Messages --}}
@if(session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 relative" role="alert">
        <strong class="font-bold">Error!</strong>
        <span class="block sm:inline">{{ session('error') }}</span>
    </div>
@endif

@if ($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 relative" role="alert">
        <strong class="font-bold">Terdapat beberapa kesalahan:</strong>
        <ul class="list-disc list-inside mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-lg shadow">
    @csrf
    @method('PUT')
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2">Nama Produk *</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('name') border-red-500 @enderror" required>
            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2">Kode Produk</label>
            <input type="text" name="product_code" value="{{ old('product_code', $product->product_code) }}" placeholder="Contoh: 00317" class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('product_code') border-red-500 @enderror">
            <p class="text-xs text-gray-500 mt-1">Kode unik untuk produk (opsional)</p>
            @error('product_code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2">Kategori *</label>
            <select name="category_id" class="w-full border rounded px-3 py-2 @error('category_id') border-red-500 @enderror" required>
                <option value="">Pilih Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2">Brand *</label>
            <select name="brand_id" class="w-full border rounded px-3 py-2 @error('brand_id') border-red-500 @enderror" required>
                <option value="">Pilih Brand</option>
                @foreach($brands as $brand)
                    <option value="{{ $brand->id }}" {{ old('brand_id', $product->brand_id) == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                @endforeach
            </select>
            @error('brand_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="md:col-span-2">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Kode Warna yang Tersedia *</label>
                    <p class="text-xs text-gray-500">Pilih satu atau lebih kode warna yang tersedia untuk produk ini</p>
                </div>
                <button type="button" onclick="openAddColorModal()" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors flex items-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Tambah Warna Baru</span>
                </button>
            </div>
            <div id="colors-container" class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-3 p-4 border rounded-lg bg-gray-50 max-h-64 overflow-y-auto @error('colors') border-red-500 @enderror">
                @php
                    $selectedColors = old('colors', $product->colors->pluck('id')->toArray());
                @endphp
                @foreach($colors as $color)
                    <label class="flex items-center space-x-2 p-2 rounded hover:bg-white cursor-pointer border border-gray-200 hover:border-indigo-400 transition {{ in_array($color->id, $selectedColors) ? 'bg-indigo-50 border-indigo-400' : '' }}">
                        <input type="checkbox" name="colors[]" value="{{ $color->id }}" {{ in_array($color->id, $selectedColors) ? 'checked' : '' }} class="rounded text-indigo-600 focus:ring-indigo-500">
                        <div class="flex-1 flex items-center space-x-2">
                            <div class="w-6 h-6 rounded border border-gray-300" style="background-color: {{ $color->hex_code }}"></div>
                            <div class="flex-1">
                                <div class="text-sm font-medium text-gray-900">{{ $color->name }}</div>
                                <div class="text-xs text-gray-500">{{ $color->hex_code }}</div>
                            </div>
                        </div>
                    </label>
                @endforeach
            </div>
            @error('colors') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            @error('colors.*') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2">Warna Utama (Opsional)</label>
            <select name="color_id" class="w-full border rounded px-3 py-2 @error('color_id') border-red-500 @enderror">
                <option value="">Pilih Warna Utama</option>
                @foreach($colors as $color)
                    <option value="{{ $color->id }}" {{ old('color_id', $product->color_id) == $color->id ? 'selected' : '' }}>{{ $color->name }}</option>
                @endforeach
            </select>
            <p class="text-xs text-gray-500 mt-1">Warna utama untuk display (opsional, untuk backward compatibility)</p>
            @error('color_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2">Jenis Cat</label>
            <input type="text" name="type" value="{{ old('type', $product->type) }}" class="w-full border rounded px-3 py-2 @error('type') border-red-500 @enderror">
            @error('type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2">Ukuran Kemasan</label>
            <input type="text" name="package_size" value="{{ old('package_size', $product->package_size) }}" class="w-full border rounded px-3 py-2 @error('package_size') border-red-500 @enderror">
            @error('package_size') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2">Harga</label>
            <input type="number" name="price" value="{{ old('price', $product->price) }}" step="0.01" min="0" class="w-full border rounded px-3 py-2 @error('price') border-red-500 @enderror">
            @error('price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2">Status</label>
            <select name="is_active" class="w-full border rounded px-3 py-2 @error('is_active') border-red-500 @enderror">
                <option value="1" {{ old('is_active', $product->is_active) == 1 ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ old('is_active', $product->is_active) == 0 ? 'selected' : '' }}>Tidak Aktif</option>
            </select>
            @error('is_active') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="md:col-span-2">
            <label class="block text-gray-700 text-sm font-bold mb-2">Deskripsi</label>
            <textarea name="description" rows="4" class="w-full border rounded px-3 py-2 @error('description') border-red-500 @enderror">{{ old('description', $product->description) }}</textarea>
            @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2">Gambar Utama</label>
            @if($product->image && file_exists(public_path('storage/' . $product->image)))
                <div class="mb-3">
                    <p class="text-sm text-gray-600 mb-1">Gambar saat ini:</p>
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="h-32 rounded border">
                </div>
            @endif
            <input type="file" name="image" accept="image/jpeg,image/jpg,image/png,image/gif,image/webp" class="w-full border rounded px-3 py-2 @error('image') border-red-500 @enderror" onchange="previewMainImage(event)">
            <p class="text-xs text-gray-500 mt-1">Format: JPEG, JPG, PNG, GIF, WEBP. Maksimal 5MB. Kosongkan jika tidak ingin mengubah gambar.</p>
            @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            
            <!-- Preview Main Image -->
            <div id="mainImagePreview" class="mt-3 hidden">
                <p class="text-sm text-gray-600 mb-1">Preview gambar baru:</p>
                <img id="mainImagePreviewImg" src="" alt="Preview" class="h-32 rounded border">
            </div>
        </div>

        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2">Galeri (Multiple)</label>
            @if($product->gallery && is_array($product->gallery) && count($product->gallery) > 0)
                <div class="mb-3">
                    <p class="text-sm text-gray-600 mb-1">Gambar galeri saat ini:</p>
                    <div class="grid grid-cols-4 gap-2">
                        @foreach($product->gallery as $img)
                            @if(file_exists(public_path('storage/' . $img)))
                                <img src="{{ asset('storage/' . $img) }}" alt="Gallery" class="h-20 object-cover rounded border">
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif
            <input type="file" name="gallery[]" accept="image/jpeg,image/jpg,image/png,image/gif,image/webp" multiple class="w-full border rounded px-3 py-2 @error('gallery') border-red-500 @enderror @error('gallery.*') border-red-500 @enderror" onchange="previewGalleryImages(event)">
            <p class="text-xs text-gray-500 mt-1">Anda bisa memilih beberapa gambar sekaligus. Maksimal 5MB per gambar. Upload gambar baru akan mengganti semua gambar lama.</p>
            @error('gallery') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            @error('gallery.*') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            
            <!-- Preview Gallery Images -->
            <div id="galleryPreview" class="mt-3 hidden">
                <p class="text-sm text-gray-600 mb-1">Preview galeri baru:</p>
                <div id="galleryPreviewContainer" class="grid grid-cols-4 gap-2"></div>
            </div>
        </div>
    </div>

    <div class="mt-6">
        <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600">Update</button>
        <a href="{{ route('admin.products.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600 ml-2">Batal</a>
    </div>
</form>

<!-- Modal Tambah Warna Baru -->
<div id="addColorModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white rounded-lg shadow-xl p-6 max-w-md w-full mx-4">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold text-gray-900">Tambah Warna Baru</h3>
            <button onclick="closeAddColorModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        
        <form id="addColorForm" class="space-y-4">
            @csrf
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Nama Warna *</label>
                <input type="text" id="colorName" name="name" required class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
            </div>
            
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Kode Warna (Hex Code) *</label>
                <div class="flex items-center space-x-4">
                    <div class="flex-1">
                        <input type="color" id="colorPicker" value="#000000" onchange="updateHexCode(this.value)" class="w-full h-12 border rounded-lg cursor-pointer">
                    </div>
                    <div class="flex-1">
                        <input type="text" id="hexCodeInput" name="hex_code" value="#000000" pattern="^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$" required class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-transparent uppercase" onchange="updateColorPicker(this.value)">
                    </div>
                </div>
                <div class="mt-3 flex items-center space-x-4">
                    <div id="colorPreview" class="w-16 h-16 rounded-lg border-2 border-gray-300 shadow-md" style="background-color: #000000"></div>
                    <div>
                        <p class="text-sm font-semibold text-gray-700">Preview</p>
                        <p class="text-xs text-gray-600" id="hexCodePreview">#000000</p>
                    </div>
                </div>
            </div>
            
            <div class="flex space-x-3 pt-4">
                <button type="submit" class="flex-1 bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-3 rounded-lg hover:from-indigo-700 hover:to-purple-700 transition-all font-semibold">
                    Simpan
                </button>
                <button type="button" onclick="closeAddColorModal()" class="flex-1 bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600 font-semibold">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Preview Main Image
function previewMainImage(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('mainImagePreview').classList.remove('hidden');
            document.getElementById('mainImagePreviewImg').src = e.target.result;
        }
        reader.readAsDataURL(file);
    }
}

// Preview Gallery Images
function previewGalleryImages(event) {
    const files = event.target.files;
    const preview = document.getElementById('galleryPreview');
    const container = document.getElementById('galleryPreviewContainer');
    container.innerHTML = '';
    
    if (files.length > 0) {
        preview.classList.remove('hidden');
        
        Array.from(files).forEach(file => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'h-20 object-cover rounded border';
                container.appendChild(img);
            }
            reader.readAsDataURL(file);
        });
    }
}

// Color Modal Functions
function openAddColorModal() {
    document.getElementById('addColorModal').classList.remove('hidden');
}

function closeAddColorModal() {
    document.getElementById('addColorModal').classList.add('hidden');
    document.getElementById('addColorForm').reset();
    document.getElementById('colorPicker').value = '#000000';
    document.getElementById('hexCodeInput').value = '#000000';
    document.getElementById('colorPreview').style.backgroundColor = '#000000';
    document.getElementById('hexCodePreview').textContent = '#000000';
}

function updateHexCode(color) {
    document.getElementById('hexCodeInput').value = color.toUpperCase();
    document.getElementById('colorPreview').style.backgroundColor = color;
    document.getElementById('hexCodePreview').textContent = color.toUpperCase();
}

function updateColorPicker(hex) {
    if (/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/.test(hex)) {
        if (hex.length === 4) {
            hex = '#' + hex[1] + hex[1] + hex[2] + hex[2] + hex[3] + hex[3];
        }
        document.getElementById('colorPicker').value = hex;
        document.getElementById('colorPreview').style.backgroundColor = hex;
        document.getElementById('hexCodePreview').textContent = hex.toUpperCase();
    }
}

// Add Color Form Submit
document.getElementById('addColorForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    try {
        const response = await fetch('{{ route("admin.products.store-color") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            // Add new color to the colors container
            const colorsContainer = document.getElementById('colors-container');
            const newColorHtml = `
                <label class="flex items-center space-x-2 p-2 rounded hover:bg-white cursor-pointer border border-gray-200 hover:border-indigo-400 transition">
                    <input type="checkbox" name="colors[]" value="${data.color.id}" checked class="rounded text-indigo-600 focus:ring-indigo-500">
                    <div class="flex-1 flex items-center space-x-2">
                        <div class="w-6 h-6 rounded border border-gray-300" style="background-color: ${data.color.hex_code}"></div>
                        <div class="flex-1">
                            <div class="text-sm font-medium text-gray-900">${data.color.name}</div>
                            <div class="text-xs text-gray-500">${data.color.hex_code}</div>
                        </div>
                    </div>
                </label>
            `;
            colorsContainer.insertAdjacentHTML('beforeend', newColorHtml);
            
            // Update color select dropdown
            const colorSelect = document.querySelector('select[name="color_id"]');
            if (colorSelect) {
                const option = document.createElement('option');
                option.value = data.color.id;
                option.textContent = data.color.name;
                colorSelect.appendChild(option);
            }
            
            closeAddColorModal();
            
            // Show success message
            alert('Warna berhasil ditambahkan!');
        } else {
            alert('Gagal menambahkan warna: ' + (data.message || 'Unknown error'));
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Terjadi kesalahan. Silakan coba lagi.');
    }
});
</script>
@endsection