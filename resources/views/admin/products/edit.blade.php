@extends('layouts.admin')

@section('title', 'Edit Produk')

@section('content')
<h1 class="text-2xl font-bold mb-6">Edit Produk</h1>

<form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-lg shadow">
    @csrf
    @method('PUT')
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2">Nama Produk *</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-transparent" required>
            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2">Kode Produk</label>
            <input type="text" name="product_code" value="{{ old('product_code', $product->product_code) }}" placeholder="Contoh: 00317" class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
            <p class="text-xs text-gray-500 mt-1">Kode unik untuk produk (opsional)</p>
            @error('product_code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2">Kategori *</label>
            <select name="category_id" class="w-full border rounded px-3 py-2" required>
                <option value="">Pilih Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2">Brand *</label>
            <select name="brand_id" class="w-full border rounded px-3 py-2" required>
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
            <div id="colors-container" class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-3 p-4 border rounded-lg bg-gray-50 max-h-64 overflow-y-auto">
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
            <select name="color_id" class="w-full border rounded px-3 py-2">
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
            <input type="text" name="type" value="{{ old('type', $product->type) }}" class="w-full border rounded px-3 py-2">
        </div>

        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2">Ukuran Kemasan</label>
            <input type="text" name="package_size" value="{{ old('package_size', $product->package_size) }}" class="w-full border rounded px-3 py-2">
        </div>

        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2">Harga</label>
            <input type="number" name="price" value="{{ old('price', $product->price) }}" class="w-full border rounded px-3 py-2">
        </div>

        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2">Status</label>
            <select name="is_active" class="w-full border rounded px-3 py-2">
                <option value="1" {{ old('is_active', $product->is_active) == 1 ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ old('is_active', $product->is_active) == 0 ? 'selected' : '' }}>Tidak Aktif</option>
            </select>
        </div>

        <div class="md:col-span-2">
            <label class="block text-gray-700 text-sm font-bold mb-2">Deskripsi</label>
            <textarea name="description" rows="4" class="w-full border rounded px-3 py-2">{{ old('description', $product->description) }}</textarea>
        </div>

        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2">Gambar Utama</label>
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="mb-2 h-32">
            @endif
            <input type="file" name="image" accept="image/*" class="w-full border rounded px-3 py-2">
        </div>

        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2">Galeri (Multiple)</label>
            @if($product->gallery)
                <div class="grid grid-cols-4 gap-2 mb-2">
                    @foreach($product->gallery as $img)
                        <img src="{{ asset('storage/' . $img) }}" alt="Gallery" class="h-20 object-cover">
                    @endforeach
                </div>
            @endif
            <input type="file" name="gallery[]" accept="image/*" multiple class="w-full border rounded px-3 py-2">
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
        } else {
            alert('Gagal menambahkan warna. Silakan coba lagi.');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Terjadi kesalahan. Silakan coba lagi.');
    }
});
</script>
@endsection

