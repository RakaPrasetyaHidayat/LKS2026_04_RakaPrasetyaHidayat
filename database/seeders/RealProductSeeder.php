<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RealProductSeeder extends Seeder
{
    public function run(): void
    {
        $catFood = Category::create(['name' => 'Makanan', 'slug' => 'makanan']);
        $catSauce = Category::create(['name' => 'Bumbu Dapur', 'slug' => 'bumbu-dapur']);

        Product::create([
            'category_id' => $catFood->id,
            'name' => 'Kue Tradisional Pink',
            'slug' => Str::slug('Kue Tradisional Pink'),
            'description' => 'Kue tradisional manis dengan warna pink yang cerah. Tekstur lembut dan rasa yang legit, cocok untuk hidangan tamu atau camilan keluarga.',
            'price' => 15000,
            'stock' => 50,
            'image' => 'images/assets/kue.jpg',
            'is_active' => true
        ]);

        Product::create([
            'category_id' => $catSauce->id,
            'name' => 'Kecap Majalengka Ban Bersayap',
            'slug' => Str::slug('Kecap Majalengka Ban Bersayap'),
            'description' => 'Kecap asli Majalengka dengan resep turun temurun. Rasa manis gurih yang unik dan khas, sangat pas untuk masakan tumisan atau cocolan.',
            'price' => 25000,
            'stock' => 100,
            'image' => 'images/assets/kecap.jpg',
            'is_active' => true
        ]);

        Product::create([
            'category_id' => $catFood->id,
            'name' => 'Goreng Simeut Abah Geyot',
            'slug' => Str::slug('Goreng Simeut Abah Geyot'),
            'description' => 'Camilan ekstrim khas Majalengka yang kaya akan protein. Simeut (belalang) goreng yang renyah dengan varian rasa pedas dan original.',
            'price' => 20000,
            'stock' => 30,
            'image' => 'images/assets/simeut.jpg',
            'is_active' => true
        ]);
    }
}
