<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\HouseType;
use Illuminate\Database\Seeder;

final class HouseTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            [
                'name' => 'Rumah Banglo Setingkat',
                'slug' => 'rumah-banglo-setingkat',
                'description' => 'Rumah banglo satu tingkat yang luas dan selesa. Sesuai untuk keluarga kecil hingga sederhana.',
                'min_sqft' => 800,
                'max_sqft' => 2500,
                'default_rooms' => 3,
                'default_bathrooms' => 2,
                'floors' => 1,
                'sort_order' => 1,
            ],
            [
                'name' => 'Rumah Banglo Dua Tingkat',
                'slug' => 'rumah-banglo-dua-tingkat',
                'description' => 'Rumah banglo dua tingkat dengan ruang lebih luas. Sesuai untuk keluarga besar.',
                'min_sqft' => 1200,
                'max_sqft' => 5000,
                'default_rooms' => 4,
                'default_bathrooms' => 3,
                'floors' => 2,
                'sort_order' => 2,
            ],
            [
                'name' => 'Rumah Teres',
                'slug' => 'rumah-teres',
                'description' => 'Rumah teres setingkat atau dua tingkat. Pilihan ekonomi untuk lot kecil.',
                'min_sqft' => 600,
                'max_sqft' => 1800,
                'default_rooms' => 3,
                'default_bathrooms' => 2,
                'floors' => 1,
                'sort_order' => 3,
            ],
            [
                'name' => 'Rumah Berkembar (Semi-D)',
                'slug' => 'rumah-berkembar',
                'description' => 'Rumah berkembar dengan satu dinding dikongsi. Lebih luas daripada teres.',
                'min_sqft' => 800,
                'max_sqft' => 2500,
                'default_rooms' => 4,
                'default_bathrooms' => 2,
                'floors' => 1,
                'sort_order' => 4,
            ],
            [
                'name' => 'Rumah Kampung Moden',
                'slug' => 'rumah-kampung-moden',
                'description' => 'Reka bentuk moden dengan sentuhan tradisional Pantai Timur. Bumbung tinggi, beranda luas.',
                'min_sqft' => 800,
                'max_sqft' => 2000,
                'default_rooms' => 3,
                'default_bathrooms' => 2,
                'floors' => 1,
                'sort_order' => 5,
            ],
            [
                'name' => 'Rumah Banglo (Bungalow)',
                'slug' => 'rumah-banglo',
                'description' => 'Banglo mewah dengan rekaan kontemporari. Ruang tamu luas dan taman sekeliling.',
                'min_sqft' => 1500,
                'max_sqft' => 5000,
                'default_rooms' => 5,
                'default_bathrooms' => 3,
                'floors' => 1,
                'sort_order' => 6,
            ],
            [
                'name' => 'Rumah Kontena',
                'slug' => 'rumah-kontena',
                'description' => 'Rumah daripada kontena yang diubahsuai. Kos rendah, pembinaan cepat.',
                'min_sqft' => 400,
                'max_sqft' => 1200,
                'default_rooms' => 2,
                'default_bathrooms' => 1,
                'floors' => 1,
                'sort_order' => 7,
            ],
        ];

        foreach ($types as $type) {
            HouseType::updateOrCreate(['slug' => $type['slug']], $type);
        }
    }
}
