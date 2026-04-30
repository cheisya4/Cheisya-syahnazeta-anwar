<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product; 

class ProductSeeder extends Seeder 
{ // <--- KURUNG KURAWAL INI TADI HILANG

    public function run()
    {
        Product::create([
            'name' => 'Donat Coklat',
            'description' => 'Manis & lembut',
            'image' => 'donat coklat.jpg', 
            'price' => 10000
        ]);

        Product::create([
            'name' => 'Roti Tawar',
            'description' => 'Fresh setiap hari',
            'image' => 'roti tawar.jpg', 
            'price' => 15000
        ]);

        Product::create([
            'name' => 'Sweet Bun',
            'description' => 'Roti manis premium',
            'image' => 'sweet bun.jpg', 
            'price' => 12000
        ]);

        Product::create([
            'name' => 'Brioche',
            'description' => 'French style bread',
            'image' => 'brioche2.jpg', 
            'price' => 20000
        ]);

        Product::create([
            'name' => 'Croissant',
            'description' => 'Crispy & buttery',
            'image' => 'croissant2.jpg',
            'price' => 18000
        ]);

        Product::create([
            'name' => 'Bagel',
            'description' => 'Healthy bakery',
            'image' => 'bagel2.jpg',
            'price' => 17000
        ]);
    }
} // <--- JANGAN LUPA PENUTUPNYA JUGA