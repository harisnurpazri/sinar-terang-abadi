@extends('layouts.admin')

@section('title', 'Informasi Toko')

@section('content')
<h1 class="text-2xl font-bold mb-6">Informasi Toko</h1>

<form action="{{ route('admin.store.update') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-lg shadow max-w-3xl">
    @csrf
    @method('PUT')
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="md:col-span-2">
            <label class="block text-gray-700 text-sm font-bold mb-2">Nama Toko *</label>
            <input type="text" name="name" value="{{ old('name', $storeInfo->name) }}" class="w-full border rounded px-3 py-2" required>
            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="md:col-span-2">
            <label class="block text-gray-700 text-sm font-bold mb-2">Alamat *</label>
            <textarea name="address" rows="3" class="w-full border rounded px-3 py-2" required>{{ old('address', $storeInfo->address) }}</textarea>
            @error('address') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2">Telepon</label>
            <input type="text" name="phone" value="{{ old('phone', $storeInfo->phone) }}" class="w-full border rounded px-3 py-2">
        </div>

        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
            <input type="email" name="email" value="{{ old('email', $storeInfo->email) }}" class="w-full border rounded px-3 py-2">
            @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-gray-700 text-sm font-bold mb-2">WhatsApp</label>
            <input type="text" name="whatsapp" value="{{ old('whatsapp', $storeInfo->whatsapp) }}" class="w-full border rounded px-3 py-2">
        </div>

        <div class="md:col-span-2">
            <label class="block text-gray-700 text-sm font-bold mb-2">Deskripsi</label>
            <textarea name="description" rows="4" class="w-full border rounded px-3 py-2">{{ old('description', $storeInfo->description) }}</textarea>
        </div>

        <div class="md:col-span-2">
            <label class="block text-gray-700 text-sm font-bold mb-2">Banner</label>
            @if($storeInfo->banner)
                <img src="{{ asset('storage/' . $storeInfo->banner) }}" alt="Banner" class="mb-2 h-32">
            @endif
            <input type="file" name="banner" accept="image/*" class="w-full border rounded px-3 py-2">
            @error('banner') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="mt-6">
        <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600">Update</button>
    </div>
</form>
@endsection









