<?php

namespace Database\Seeders;

use App\Models\StoreInfo;
use Illuminate\Database\Seeder;

class StoreInfoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        StoreInfo::create([
            'name' => 'Sinarterang Abadi',
            'address' => 'Jl. Contoh No. 123, Jakarta Selatan, DKI Jakarta 12345',
            'phone' => '+62 21 1234 5678',
            'email' => 'info@sinarterangabadi.co.id',
            'whatsapp' => '+62 812 3456 7890',
            'description' => 'Toko cat terpercaya menyediakan berbagai macam cat berkualitas tinggi untuk kebutuhan rumah dan industri Anda.',
        ]);
    }
}
