<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $brands = [
            ['name' => 'Dulux', 'description' => 'Merek cat premium dari ICI Paints'],
            ['name' => 'Nippon Paint', 'description' => 'Cat berkualitas tinggi dari Jepang'],
            ['name' => 'Avian', 'description' => 'Cat lokal berkualitas'],
            ['name' => 'Jotun', 'description' => 'Cat internasional dari Norwegia'],
            ['name' => 'Propan', 'description' => 'Cat berkualitas dengan harga terjangkau'],
        ];

        foreach ($brands as $brand) {
            Brand::create($brand);
        }
    }
}
