@extends('layouts.public')

@section('title', 'Katalog Produk')

@section('content')
<div class="bg-white py-8">
    <div class="max-w-7xl mx-auto px-4">
        <!-- Header Section with Background Image -->
        <div class="relative mb-12 rounded-2xl overflow-hidden">
            @php $storeInfo = \App\Models\StoreInfo::getStoreInfo(); @endphp
            @if($storeInfo->banner && file_exists(public_path('storage/' . $storeInfo->banner)))
            <div class="absolute inset-0">
                <img src="{{ asset('storage/' . $storeInfo->banner) }}" alt="Banner" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-r from-emerald-900/80 via-teal-900/80 to-cyan-900/80"></div>
            </div>
            @else
            <div class="absolute inset-0 bg-gradient-to-r from-emerald-600 via-teal-600 to-cyan-600"></div>
            @endif
            
            <div class="relative z-10 text-center py-16 px-4">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-4 drop-shadow-lg">
                    Katalog Produk
                </h1>
                <p class="text-lg md:text-xl text-emerald-50 max-w-2xl mx-auto">
                    Temukan berbagai macam produk cat berkualitas tinggi untuk kebutuhan Anda
                </p>
            </div>
        </div>

        <!-- Search Bar - Simple & Elegant -->
        <div class="bg-white border border-gray-200 rounded-xl p-6 mb-8 shadow-sm">
            <form method="GET" action="{{ route('products.index') }}" class="flex flex-col md:flex-row gap-3">
                <div class="flex-1 relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}" 
                        placeholder="Cari produk, kategori, merk, atau warna..." 
                        class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"
                    >
                </div>
                <button type="submit" class="bg-gradient-to-r from-emerald-600 to-teal-600 text-white px-8 py-3 rounded-lg hover:from-emerald-700 hover:to-teal-700 transition-all font-semibold shadow-md hover:shadow-lg whitespace-nowrap">
                    Cari
                </button>
            </form>
        </div>

        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Sidebar Filter -->
            <aside class="lg:w-64 flex-shrink-0">
                <div class="bg-white border border-gray-200 rounded-xl p-6 sticky top-24 shadow-sm">
                    <h2 class="text-lg font-bold text-gray-900 mb-6 pb-3 border-b border-gray-200 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                        </svg>
                        Filter Produk
                    </h2>
                    
                    <form method="GET" action="{{ route('products.index') }}" class="space-y-6">
                        @if(request('search'))
                            <input type="hidden" name="search" value="{{ request('search') }}">
                        @endif

                        <!-- Kategori -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Kategori</label>
                            <select name="category" class="w-full border-2 border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                <option value="">Semua Kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->slug }}" {{ request('category') == $category->slug ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Brand -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Merk</label>
                            <select name="brand" class="w-full border-2 border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                <option value="">Semua Merk</option>
                                @foreach($brands as $brand)
                                    <option value="{{ $brand->slug }}" {{ request('brand') == $brand->slug ? 'selected' : '' }}>{{ $brand->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Warna -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Warna</label>
                            <select name="color" class="w-full border-2 border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                <option value="">Semua Warna</option>
                                @foreach($colors as $color)
                                    <option value="{{ $color->id }}" {{ request('color') == $color->id ? 'selected' : '' }}>{{ $color->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex gap-2 pt-2">
                            <button type="submit" class="flex-1 bg-gradient-to-r from-emerald-600 to-teal-600 text-white px-4 py-2.5 rounded-lg hover:from-emerald-700 hover:to-teal-700 transition-all font-semibold text-sm shadow-md hover:shadow-lg">
                                Terapkan Filter
                            </button>
                            <a href="{{ route('products.index') }}" class="flex-1 bg-gray-100 text-gray-700 px-4 py-2.5 rounded-lg hover:bg-gray-200 transition-colors font-semibold text-sm text-center border border-gray-200">
                                Reset
                            </a>
                        </div>
                    </form>
                </div>
            </aside>

            <!-- Main Content -->
            <main class="flex-1">
                @if(request()->anyFilled(['search', 'category', 'brand', 'color']))
                <div class="bg-emerald-50 border-l-4 border-emerald-600 p-4 rounded-lg mb-6">
                    <p class="text-sm text-gray-700">
                        <span class="font-semibold">Filter aktif:</span>
                        @if(request('search'))
                            Pencarian "{{ request('search') }}"
                        @endif
                        @if(request('category'))
                            | Kategori: {{ $categories->where('slug', request('category'))->first()->name ?? '' }}
                        @endif
                        @if(request('brand'))
                            | Merk: {{ $brands->where('slug', request('brand'))->first()->name ?? '' }}
                        @endif
                        @if(request('color'))
                            | Warna: {{ $colors->where('id', request('color'))->first()->name ?? '' }}
                        @endif
                    </p>
                </div>
                @endif

                <!-- Product Catalog Grid - Enhanced & Consistent -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    @forelse($products as $product)
                    <div class="group relative bg-white border-2 border-gray-100 rounded-2xl overflow-hidden hover:shadow-2xl hover:border-emerald-300 transition-all duration-500 transform hover:-translate-y-2">
                        <!-- Hover Shine Effect -->
                        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/50 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-1000 ease-in-out pointer-events-none z-10"></div>
                        
                        <div class="flex flex-col md:flex-row h-full">
                            <!-- Image Section - Fixed Size & Centered -->
                            <div class="md:w-2/5 bg-gradient-to-br from-gray-50 to-gray-100 p-6 flex items-center justify-center group-hover:from-emerald-50 group-hover:to-teal-50 transition-colors duration-500 relative overflow-hidden">
                                <!-- Premium Badge -->
                                @if($product->is_featured ?? false)
                                <div class="absolute top-4 right-4 bg-emerald-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-lg z-10">
                                    ⭐ Unggulan
                                </div>
                                @endif
                                
                                <div class="relative w-full h-48 flex items-center justify-center">
                                    @if($product->image && file_exists(public_path('storage/' . $product->image)))
                                        <img src="{{ asset('storage/' . $product->image) }}" 
                                            alt="{{ $product->name }}" 
                                            class="w-full h-full object-contain group-hover:scale-110 transition-transform duration-700 filter group-hover:drop-shadow-2xl">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center bg-gray-100 rounded-lg">
                                            <svg class="w-20 h-20 text-gray-300 group-hover:text-gray-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            
                            <!-- Information Section -->
                            <div class="md:w-3/5 p-6 flex flex-col relative">
                                <!-- Header -->
                                <div class="mb-4">
                                    <div class="flex items-start justify-between mb-2">
                                        <div class="flex-1 pr-2">
                                            <h3 class="text-lg font-bold text-gray-900 mb-1 group-hover:text-emerald-600 transition-colors duration-300 line-clamp-2 leading-snug">
                                                {{ $product->name }}
                                            </h3>
                                            @if($product->product_code)
                                                <p class="text-xs text-gray-500 font-mono mt-1 flex items-center">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                                                    </svg>
                                                    {{ $product->product_code }}
                                                </p>
                                            @endif
                                        </div>
                                        <span class="bg-emerald-50 text-emerald-700 px-3 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap shadow-sm border border-emerald-100 group-hover:bg-emerald-100 transition-colors">
                                            {{ $product->category->name }}
                                        </span>
                                    </div>
                                    
                                    <div class="flex items-center space-x-3 text-sm">
                                        <span class="flex items-center text-gray-600">
                                            <svg class="w-4 h-4 mr-1.5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            <span class="font-semibold text-gray-700">{{ $product->brand->name }}</span>
                                        </span>
                                        @if($product->type)
                                            <span class="text-gray-400">•</span>
                                            <span class="text-gray-600">{{ $product->type }}</span>
                                        @endif
                                    </div>
                                </div>
                                
                                <!-- Colors Section -->
                                @if($product->colors && $product->colors->count() > 0)
                                <div class="mb-4 pb-4 border-b border-gray-100">
                                    <p class="text-xs font-bold text-gray-700 mb-3 uppercase tracking-wide flex items-center">
                                        <svg class="w-4 h-4 mr-1.5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path>
                                        </svg>
                                        Warna ({{ $product->colors->count() }})
                                    </p>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($product->colors->take(5) as $color)
                                            <div class="group/color relative">
                                                <div class="w-8 h-8 rounded-lg border-2 border-gray-200 shadow-sm hover:scale-125 hover:shadow-lg hover:z-10 transition-all cursor-pointer" 
                                                    style="background-color: {{ $color->hex_code }}"
                                                    title="{{ $color->name }}">
                                                </div>
                                                <!-- Tooltip -->
                                                <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 hidden group-hover/color:block bg-gray-900 text-white text-xs rounded-lg px-3 py-1.5 whitespace-nowrap z-20 shadow-xl">
                                                    {{ $color->name }}
                                                    <div class="absolute top-full left-1/2 transform -translate-x-1/2 border-4 border-transparent border-t-gray-900"></div>
                                                </div>
                                            </div>
                                        @endforeach
                                        @if($product->colors->count() > 5)
                                            <div class="w-8 h-8 rounded-lg border-2 border-emerald-200 flex items-center justify-center bg-emerald-50 shadow-sm hover:bg-emerald-100 transition-colors">
                                                <span class="text-xs font-bold text-emerald-600">+{{ $product->colors->count() - 5 }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                @endif
                                
                                <!-- Description Preview -->
                                @if($product->description)
                                <div class="mb-4 flex-1">
                                    <p class="text-sm text-gray-600 line-clamp-2 leading-relaxed">
                                        {{ Str::limit($product->description, 100) }}
                                    </p>
                                </div>
                                @endif
                                
                                <!-- Footer -->
                                <div class="flex items-center justify-between mt-auto pt-4 border-t border-gray-100">
                                    <!-- Package Size -->
                                    @if($product->package_size)
                                    <div class="flex items-center text-xs text-gray-600">
                                        <svg class="w-4 h-4 mr-1.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                        </svg>
                                        <span class="font-medium">{{ $product->package_size }}</span>
                                    </div>
                                    @endif
                                    
                                    <!-- CTA Button -->
                                    <a href="{{ route('products.show', $product->slug) }}" 
                                    class="inline-flex items-center space-x-2 bg-gradient-to-r from-emerald-600 to-teal-600 text-white px-6 py-2.5 rounded-xl font-semibold text-sm shadow-lg hover:shadow-xl hover:from-emerald-700 hover:to-teal-700 group-hover:translate-x-1 transition-all duration-300">
                                        <span>Lihat Detail</span>
                                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <!-- Empty State -->
                    <div class="col-span-full text-center py-20">
                        <div class="max-w-md mx-auto">
                            <!-- Animated Icon -->
                            <div class="mb-6 relative">
                                <svg class="w-24 h-24 text-gray-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                                </svg>
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <div class="w-32 h-32 bg-gray-100 rounded-full animate-ping opacity-20"></div>
                                </div>
                            </div>
                            
                            <h3 class="text-2xl font-bold text-gray-900 mb-3">Tidak ada produk ditemukan</h3>
                            <p class="text-gray-500 mb-6 leading-relaxed">
                                Coba ubah kata kunci pencarian atau filter yang Anda gunakan untuk menemukan produk yang sesuai
                            </p>
                            
                            <a href="{{ route('products.index') }}" 
                            class="inline-flex items-center space-x-2 bg-gradient-to-r from-emerald-600 to-teal-600 text-white px-8 py-3 rounded-xl hover:from-emerald-700 hover:to-teal-700 transition-all font-semibold shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                </svg>
                                <span>Lihat Semua Produk</span>
                            </a>
                        </div>
                    </div>
                    @endforelse
                </div>

                <div class="mt-8">
                    {{ $products->links() }}
                </div>
            </main>
        </div>
    </div>
</div>
@endsection
