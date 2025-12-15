<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\StoreInfo;
use App\Models\Color;

class HomeController extends Controller
{
    public function index()
    {
        $storeInfo = StoreInfo::getStoreInfo();
        $categories = Category::where('is_active', true)->get();
        $products = Product::where('is_active', true)->get();
        $featuredProducts = Product::with(['category', 'brand', 'color', 'colors'])
            ->active()
            ->latest()
            ->take(8)
            ->get();

        // Get available colors per category (from many-to-many relationship)
        $categoriesWithColors = $categories->map(function($category) {
            $colors = Color::whereHas('productColors', function($query) use ($category) {
                $query->whereHas('category', function($catQuery) use ($category) {
                    $catQuery->where('id', $category->id)->where('is_active', true);
                })->where('is_active', true);
            })->where('is_active', true)->distinct()->get();
            
            return [
                'category' => $category,
                'colors' => $colors
            ];
        });

        return view('public.home', compact('storeInfo', 'categories', 'products', 'featuredProducts', 'categoriesWithColors'));
    }
}
