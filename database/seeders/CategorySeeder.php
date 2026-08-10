<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Makanan', 'slug' => 'makanan'],
            ['name' => 'Minuman', 'slug' => 'minuman'],
            ['name' => 'Kerajinan', 'slug' => 'kerajinan'],
            ['name' => 'Fashion', 'slug' => 'fashion'],
            ['name' => 'Kecantikan', 'slug' => 'kecantikan'],
            ['name' => 'Elektronik', 'slug' => 'elektronik'],
            ['name' => 'Furniture', 'slug' => 'furniture'],
            ['name' => 'Peralatan Rumah', 'slug' => 'peralatan-rumah'],
            ['name' => 'Mainan Anak', 'slug' => 'mainan-anak'],
            ['name' => 'Olahraga', 'slug' => 'olahraga'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                ['name' => $category['name']]
            );
        }
    }
}
