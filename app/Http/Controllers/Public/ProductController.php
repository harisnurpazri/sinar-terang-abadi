<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Brand;
use App\Models\Color;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'brand', 'color', 'colors'])->active();

        // Advanced search - bisa dari jenis, kategori, merk, atau warna
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%")
                  ->orWhereHas('category', function($catQuery) use ($search) {
                      $catQuery->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('brand', function($brandQuery) use ($search) {
                      $brandQuery->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('color', function($colorQuery) use ($search) {
                      $colorQuery->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('colors', function($colorQuery) use ($search) {
                      $colorQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by category
        if ($request->has('category') && !empty($request->category)) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // Filter by brand
        if ($request->has('brand') && !empty($request->brand)) {
            $query->whereHas('brand', function($q) use ($request) {
                $q->where('slug', $request->brand);
            });
        }

        // Filter by color (check both color_id and colors relationship)
        if ($request->has('color') && !empty($request->color)) {
            $query->where(function($q) use ($request) {
                $q->whereHas('color', function($colorQuery) use ($request) {
                    $colorQuery->where('id', $request->color);
                })->orWhereHas('colors', function($colorsQuery) use ($request) {
                    $colorsQuery->where('colors.id', $request->color);
                });
            });
        }

        // Filter by type
        if ($request->has('type') && !empty($request->type)) {
            $query->where('type', 'like', "%{$request->type}%");
        }

        $products = $query->latest()->paginate(12);
        $categories = Category::where('is_active', true)->get();
        $brands = Brand::where('is_active', true)->get();
        $colors = Color::where('is_active', true)->get();

        return view('public.products.index', compact('products', 'categories', 'brands', 'colors'));
    }

    public function show($slug)
    {
        $product = Product::with(['category', 'brand', 'color', 'colors'])
            ->where('slug', $slug)
            ->active()
            ->firstOrFail();

        $product->incrementViewCount();

        $relatedProducts = Product::with(['category', 'brand', 'color', 'colors'])
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->active()
            ->take(4)
            ->get();

        return view('public.products.show', compact('product', 'relatedProducts'));
    }
}
