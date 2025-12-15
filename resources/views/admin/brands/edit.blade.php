@extends('layouts.admin')

@section('title', 'Edit Brand')

@section('content')
<h1 class="text-2xl font-bold mb-6">Edit Brand</h1>

<form action="{{ route('admin.brands.update', $brand) }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-lg shadow max-w-2xl">
    @csrf
    @method('PUT')
    
    <div class="mb-4">
        <label class="block text-gray-700 text-sm font-bold mb-2">Nama Brand *</label>
        <input type="text" name="name" value="{{ old('name', $brand->name) }}" class="w-full border rounded px-3 py-2" required>
        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 text-sm font-bold mb-2">Deskripsi</label>
        <textarea name="description" rows="4" class="w-full border rounded px-3 py-2">{{ old('description', $brand->description) }}</textarea>
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 text-sm font-bold mb-2">Logo</label>
        @if($brand->logo)
            <img src="{{ asset('storage/' . $brand->logo) }}" alt="{{ $brand->name }}" class="mb-2 h-20">
        @endif
        <input type="file" name="logo" accept="image/*" class="w-full border rounded px-3 py-2">
        @error('logo') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="mb-4">
        <label class="block text-gray-700 text-sm font-bold mb-2">Status</label>
        <select name="is_active" class="w-full border rounded px-3 py-2">
            <option value="1" {{ old('is_active', $brand->is_active) == 1 ? 'selected' : '' }}>Aktif</option>
            <option value="0" {{ old('is_active', $brand->is_active) == 0 ? 'selected' : '' }}>Tidak Aktif</option>
        </select>
    </div>

    <div>
        <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600">Update</button>
        <a href="{{ route('admin.brands.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600 ml-2">Batal</a>
    </div>
</form>
@endsection









