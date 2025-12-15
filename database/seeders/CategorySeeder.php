<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Cat Tembok', 'description' => 'Cat untuk dinding tembok interior dan eksterior'],
            ['name' => 'Cat Kayu', 'description' => 'Cat khusus untuk permukaan kayu'],
            ['name' => 'Cat Besi', 'description' => 'Cat anti karat untuk besi dan logam'],
            ['name' => 'Cat Epoxy', 'description' => 'Cat epoxy untuk lantai dan permukaan khusus'],
            ['name' => 'Cat Duco', 'description' => 'Cat duco untuk finishing halus'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
