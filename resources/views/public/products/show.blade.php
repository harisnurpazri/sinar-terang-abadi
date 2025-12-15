@extends('layouts.public')

@section('title', $product->name)

@section('content')
<div class="bg-gradient-to-b from-gray-50 to-white py-12">
    <div class="max-w-7xl mx-auto px-4">
        <!-- Breadcrumb -->
        <nav class="mb-8">
            <ol class="flex items-center space-x-2 text-sm text-gray-600">
                <li><a href="{{ route('home') }}" class="hover:text-emerald-600 transition-colors">Beranda</a></li>
                <li><span class="mx-2">/</span></li>
                <li><a href="{{ route('products.index') }}" class="hover:text-emerald-600 transition-colors">Produk</a></li>
                <li><span class="mx-2">/</span></li>
                <li class="text-gray-900 font-medium">{{ $product->name }}</li>
            </ol>
        </nav>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-0">
                <!-- Image Section -->
                <div class="bg-gray-50 p-8 lg:p-10 flex items-center justify-center">
                    @if($product->image && file_exists(public_path('storage/' . $product->image)))
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full max-w-md object-contain">
                    @else
                        <div class="w-full h-96 flex items-center justify-center">
                            <svg class="w-20 h-20 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                    @endif
                </div>

                <!-- Information Section -->
                <div class="p-8 lg:p-10">
                    <!-- Header -->
                    <div class="mb-6">
                        <div class="flex items-start justify-between mb-3">
                            <div class="flex-1">
                                <h1 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-2">{{ $product->name }}</h1>
                                @if($product->product_code)
                                    <p class="text-sm text-gray-500 font-mono">Kode Produk: {{ $product->product_code }}</p>
                                @endif
                            </div>
                            <span class="bg-emerald-50 text-emerald-700 px-4 py-2 rounded-lg text-sm font-semibold whitespace-nowrap ml-4">
                                {{ $product->category->name }}
                            </span>
                        </div>
                        
                        <div class="flex flex-wrap items-center gap-4 text-sm text-gray-600">
                            <span class="flex items-center">
                                <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path>
                                </svg>
                                <strong class="text-gray-700 mr-1">Merk:</strong> {{ $product->brand->name }}
                            </span>
                            @if($product->type)
                            <span class="flex items-center">
                                <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                </svg>
                                <strong class="text-gray-700 mr-1">Jenis:</strong> {{ $product->type }}
                            </span>
                            @endif
                        </div>
                    </div>

                    <!-- Specifications Card -->
                    <div class="bg-gray-50 rounded-lg p-5 mb-6 border border-gray-200">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Spesifikasi Produk</h3>
                        <div class="space-y-3">
                            @if($product->package_size)
                            <div class="flex items-center justify-between py-2 border-b border-gray-200">
                                <span class="text-sm text-gray-600">Ukuran Kemasan</span>
                                <span class="text-sm font-semibold text-gray-900">{{ $product->package_size }}</span>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Colors Section -->
                    @if($product->colors && $product->colors->count() > 0)
                    <div class="mb-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Kode Warna yang Tersedia</h3>
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                            @foreach($product->colors as $color)
                                <div class="bg-white border border-gray-200 rounded-lg p-3 hover:border-emerald-300 transition-colors">
                                    <div class="w-full h-14 rounded border border-gray-300 mb-2" style="background-color: {{ $color->hex_code }}"></div>
                                    <p class="text-xs font-semibold text-gray-900 mb-1">{{ $color->name }}</p>
                                    <p class="text-xs font-mono text-gray-600">{{ $color->hex_code }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @elseif($product->color)
                    <div class="mb-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Warna</h3>
                        <div class="flex items-center space-x-4 bg-gray-50 rounded-lg p-4 border border-gray-200">
                            <div class="w-16 h-16 rounded-lg border-2 border-gray-300 shadow-md" style="background-color: {{ $product->color->hex_code ?? '#ccc' }}"></div>
                            <div>
                                <p class="font-semibold text-gray-900">{{ $product->color->name }}</p>
                                @if($product->color->hex_code)
                                    <p class="text-sm font-mono text-gray-600">{{ $product->color->hex_code }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Description -->
                    @if($product->description)
                    <div class="mb-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-3">Deskripsi Produk</h3>
                        <div class="prose prose-sm max-w-none">
                            <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $product->description }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        @<!-- Related Products Section - Enhanced -->
        @if($relatedProducts->count() > 0)
        <div class="mt-16">
            <div class="text-center mb-10">
                <div class="inline-block mb-3">
                    <span class="bg-emerald-100 text-emerald-700 px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wider">
                        Rekomendasi
                    </span>
                </div>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-3">
                    <span class="bg-gradient-to-r from-emerald-600 to-teal-600 bg-clip-text text-transparent">Produk Terkait</span>
                </h2>
                <p class="text-gray-600">Produk lain yang mungkin Anda sukai</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedProducts as $related)
                <a href="{{ route('products.show', $related->slug) }}" 
                class="group bg-white border-2 border-gray-100 rounded-2xl overflow-hidden hover:shadow-2xl hover:border-emerald-300 transition-all duration-500 transform hover:-translate-y-2">
                    
                    <!-- Hover Shine Effect -->
                    <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/50 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-1000 ease-in-out pointer-events-none z-10"></div>
                    
                    <!-- Image Section -->
                    <div class="bg-gradient-to-br from-gray-50 to-gray-100 p-6 flex items-center justify-center h-48 group-hover:from-emerald-50 group-hover:to-teal-50 transition-colors duration-500 relative overflow-hidden">
                        <div class="relative w-full h-full flex items-center justify-center">
                            @if($related->image && file_exists(public_path('storage/' . $related->image)))
                                <img src="{{ asset('storage/' . $related->image) }}" 
                                    alt="{{ $related->name }}" 
                                    class="w-full h-full object-contain group-hover:scale-110 transition-transform duration-700 filter group-hover:drop-shadow-xl">
                            @else
                                <svg class="w-16 h-16 text-gray-300 group-hover:text-gray-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Info Section -->
                    <div class="p-5">
                        <div class="mb-3">
                            <h3 class="font-bold text-gray-900 mb-2 group-hover:text-emerald-600 transition-colors line-clamp-2 text-base leading-snug min-h-[3rem]">
                                {{ $related->name }}
                            </h3>
                            <div class="flex items-center justify-between">
                                <p class="text-sm text-gray-600 flex items-center">
                                    <svg class="w-3.5 h-3.5 mr-1.5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    <span class="font-medium">{{ $related->brand->name }}</span>
                                </p>
                                <span class="bg-emerald-50 text-emerald-700 px-2 py-1 rounded text-xs font-semibold">
                                    {{ $related->category->name }}
                                </span>
                            </div>
                        </div>
                        
                        <!-- Colors Preview -->
                        @if($related->colors && $related->colors->count() > 0)
                        <div class="flex items-center gap-1.5 pt-3 border-t border-gray-100">
                            @foreach($related->colors->take(4) as $color)
                                <div class="w-6 h-6 rounded border-2 border-gray-200 shadow-sm hover:scale-125 transition-transform" 
                                    style="background-color: {{ $color->hex_code }}"
                                    title="{{ $color->name }}">
                                </div>
                            @endforeach
                            @if($related->colors->count() > 4)
                                <div class="w-6 h-6 rounded border-2 border-emerald-200 flex items-center justify-center bg-emerald-50 text-xs font-bold text-emerald-600">
                                    +{{ $related->colors->count() - 4 }}
                                </div>
                            @endif
                        </div>
                        @endif
                        
                        <!-- View Button -->
                        <div class="mt-4 pt-4 border-t border-gray-100">
                            <span class="text-emerald-600 font-semibold text-sm flex items-center group-hover:translate-x-1 transition-transform">
                                Lihat Detail
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </span>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
