<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'category' => 'makanan',
                'name' => 'Kue Lapindo Tradisional',
                'description' => 'Kue lokal dengan cita rasa manis dan tekstur lembut, cocok untuk oleh-oleh.',
                'price' => 45000,
                'stock' => 25,
                'image' => 'products/kue.jpg',
                'is_active' => true,
            ],
            [
                'category' => 'makanan',
                'name' => 'Kecap Manis Majalengka',
                'description' => 'Kecap khas lokal dengan rasa gurih manis yang pas untuk masakan sehari-hari.',
                'price' => 28000,
                'stock' => 40,
                'image' => 'products/kecap.jpeg',
                'is_active' => true,
            ],
            [
                'category' => 'makanan',
                'name' => 'Simeut Basah Premium',
                'description' => 'Simeut hasil petani lokal, segar dan siap saji untuk camilan keluarga.',
                'price' => 22000,
                'stock' => 30,
                'image' => 'products/simeut.jpeg',
                'is_active' => true,
            ],
            [
                'category' => 'fashion',
                'name' => 'Tas Tenun Modern',
                'description' => 'Tas anyaman lokal dengan desain modern, cocok untuk aktivitas sehari-hari.',
                'price' => 125000,
                'stock' => 18,
                'image' => 'products/kue.jpg',
                'is_active' => true,
            ],
            [
                'category' => 'kerajinan',
                'name' => 'Keranjang Rotan Serbaguna',
                'description' => 'Keranjang rotan buatan tangan, ideal untuk dekorasi dan penyimpanan rumah.',
                'price' => 90000,
                'stock' => 22,
                'image' => 'products/simeut.jpeg',
                'is_active' => true,
            ],
            [
                'category' => 'kecantikan',
                'name' => 'Lulur Tradisional Herbal',
                'description' => 'Lulur perawatan kulit berbahan herbal lokal, membersihkan dan melembapkan.',
                'price' => 55000,
                'stock' => 16,
                'image' => 'products/kecap.jpeg',
                'is_active' => true,
            ],
            [
                'category' => 'peralatan-rumah',
                'name' => 'Set Piring Keramik',
                'description' => 'Set piring keramik isi 4 dengan motif elegan, cocok untuk meja makan modern.',
                'price' => 175000,
                'stock' => 14,
                'image' => 'products/kue.jpg',
                'is_active' => true,
            ],
            [
                'category' => 'elektronik',
                'name' => 'Speaker Bluetooth Portable',
                'description' => 'Speaker kecil dengan suara jernih dan konektivitas Bluetooth stabil.',
                'price' => 225000,
                'stock' => 12,
                'image' => 'products/simeut.jpeg',
                'is_active' => true,
            ],
            [
                'category' => 'mainan-anak',
                'name' => 'Puzzle Kayu Edukatif',
                'description' => 'Puzzle kayu anak-anak yang edukatif, melatih logika dan kreativitas.',
                'price' => 85000,
                'stock' => 20,
                'image' => 'products/kue.jpg',
                'is_active' => true,
            ],
            [
                'category' => 'olahraga',
                'name' => 'Matras Yoga Premium',
                'description' => 'Matras yoga anti selip dengan ketebalan nyaman untuk latihan di rumah.',
                'price' => 160000,
                'stock' => 10,
                'image' => 'products/kecap.jpeg',
                'is_active' => true,
            ],
        ];

        foreach ($products as $productData) {
            $category = Category::where('slug', $productData['category'])->first();

            if (!$category) {
                continue;
            }

            Product::updateOrCreate(
                ['slug' => 
                    strtolower(str_replace(' ', '-', $productData['name']))],
                [
                    'category_id' => $category->id,
                    'name' => $productData['name'],
                    'description' => $productData['description'],
                    'price' => $productData['price'],
                    'stock' => $productData['stock'],
                    'image' => $productData['image'],
                    'is_active' => $productData['is_active'],
                ]
            );
        }
    }
}
