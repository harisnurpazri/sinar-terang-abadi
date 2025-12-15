<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Color;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $category = Category::first();
        $brand = Brand::first();
        $color = Color::first();

        if ($category && $brand) {
            Product::create([
                'name' => 'Cat Tembok Dulux Premium',
                'category_id' => $category->id,
                'brand_id' => $brand->id,
                'color_id' => $color->id,
                'type' => 'Water Based',
                'package_size' => '5 Liter',
                'price' => 250000,
                'description' => 'Cat tembok premium dengan daya tutup tinggi dan tahan lama. Cocok untuk interior dan eksterior.',
                'is_active' => true,
            ]);

            Product::create([
                'name' => 'Cat Kayu Nippon Paint',
                'category_id' => Category::skip(1)->first()->id ?? $category->id,
                'brand_id' => Brand::skip(1)->first()->id ?? $brand->id,
                'color_id' => Color::skip(1)->first()->id ?? $color->id,
                'type' => 'Oil Based',
                'package_size' => '1 Liter',
                'price' => 85000,
                'description' => 'Cat khusus untuk kayu dengan perlindungan anti rayap dan tahan cuaca.',
                'is_active' => true,
            ]);
        }
    }
}
