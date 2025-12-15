@extends('layouts.admin')

@section('title', 'Tambah Warna')

@section('content')
<h1 class="text-2xl font-bold mb-6">Tambah Warna</h1>

<form action="{{ route('admin.colors.store') }}" method="POST" class="bg-white p-6 rounded-lg shadow max-w-2xl">
    @csrf
    
    <div class="mb-4">
        <label class="block text-gray-700 text-sm font-bold mb-2">Nama Warna *</label>
        <input type="text" name="name" value="{{ old('name') }}" class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-transparent" required>
        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 text-sm font-bold mb-2">Kode Warna (Hex Code)</label>
        <div class="flex items-center space-x-4">
            <div class="flex-1">
                <input 
                    type="color" 
                    id="colorPicker" 
                    name="hex_code" 
                    value="{{ old('hex_code', '#000000') }}" 
                    class="w-full h-12 border rounded-lg cursor-pointer"
                    onchange="updateHexCode(this.value)"
                >
            </div>
            <div class="flex-1">
                <input 
                    type="text" 
                    id="hexCodeInput" 
                    name="hex_code" 
                    value="{{ old('hex_code', '#000000') }}" 
                    placeholder="#FF5733" 
                    pattern="^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$"
                    class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-transparent uppercase"
                    onchange="updateColorPicker(this.value)"
                >
            </div>
        </div>
        <p class="text-xs text-gray-500 mt-2">Pilih warna menggunakan color picker atau masukkan kode hex (contoh: #FF5733)</p>
        @error('hex_code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        
        <!-- Color Preview -->
        <div class="mt-4">
            <label class="block text-sm text-gray-600 mb-2">Preview Warna:</label>
            <div class="flex items-center space-x-4">
                <div id="colorPreview" class="w-20 h-20 rounded-lg border-2 border-gray-300 shadow-md" style="background-color: {{ old('hex_code', '#000000') }}"></div>
                <div>
                    <p class="text-sm font-semibold text-gray-700">Nama: <span id="colorNamePreview">{{ old('name', 'Warna') }}</span></p>
                    <p class="text-sm text-gray-600">Hex: <span id="hexCodePreview">{{ old('hex_code', '#000000') }}</span></p>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 text-sm font-bold mb-2">Status</label>
        <select name="is_active" class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
            <option value="1" {{ old('is_active', 1) == 1 ? 'selected' : '' }}>Aktif</option>
            <option value="0" {{ old('is_active') == 0 ? 'selected' : '' }}>Tidak Aktif</option>
        </select>
    </div>

    <div>
        <button type="submit" class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-3 rounded-lg hover:from-indigo-700 hover:to-purple-700 transition-all font-semibold shadow-lg hover:shadow-xl">Simpan</button>
        <a href="{{ route('admin.colors.index') }}" class="bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600 ml-2 font-semibold">Batal</a>
    </div>
</form>

<script>
    function updateHexCode(color) {
        document.getElementById('hexCodeInput').value = color.toUpperCase();
        document.getElementById('colorPreview').style.backgroundColor = color;
        document.getElementById('hexCodePreview').textContent = color.toUpperCase();
    }

    function updateColorPicker(hex) {
        if (/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/.test(hex)) {
            // Convert 3-digit hex to 6-digit
            if (hex.length === 4) {
                hex = '#' + hex[1] + hex[1] + hex[2] + hex[2] + hex[3] + hex[3];
            }
            document.getElementById('colorPicker').value = hex;
            document.getElementById('colorPreview').style.backgroundColor = hex;
            document.getElementById('hexCodePreview').textContent = hex.toUpperCase();
        }
    }

    // Update preview when name changes
    document.querySelector('input[name="name"]').addEventListener('input', function(e) {
        document.getElementById('colorNamePreview').textContent = e.target.value || 'Warna';
    });

    // Initialize preview
    document.addEventListener('DOMContentLoaded', function() {
        const hexCode = document.getElementById('hexCodeInput').value;
        if (hexCode) {
            updateColorPicker(hexCode);
        }
    });
</script>
@endsection
