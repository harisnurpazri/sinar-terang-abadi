<?php

namespace Database\Seeders;

use App\Models\Color;
use Illuminate\Database\Seeder;

class ColorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $colors = [
            ['name' => 'Putih', 'hex_code' => '#FFFFFF'],
            ['name' => 'Hitam', 'hex_code' => '#000000'],
            ['name' => 'Merah', 'hex_code' => '#FF0000'],
            ['name' => 'Biru', 'hex_code' => '#0000FF'],
            ['name' => 'Hijau', 'hex_code' => '#00FF00'],
            ['name' => 'Kuning', 'hex_code' => '#FFFF00'],
            ['name' => 'Abu-abu', 'hex_code' => '#808080'],
            ['name' => 'Coklat', 'hex_code' => '#A52A2A'],
        ];

        foreach ($colors as $color) {
            Color::create($color);
        }
    }
}
