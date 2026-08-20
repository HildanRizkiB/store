<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Nasi Goreng Spesial',
                'description' => 'Nasi goreng dengan telur, ayam, sosis, dan sayuran.',
                'price' => 25000,
                'stock' => 50,
                'image' => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b',
            ],
            [
                'name' => 'Ayam Geprek',
                'description' => 'Ayam crispy dengan sambal geprek pedas dan nasi putih.',
                'price' => 22000,
                'stock' => 40,
                'image' => 'https://images.unsplash.com/photo-1603073163308-9654c3fbf9c7',
            ],
            [
                'name' => 'Mie Goreng Spesial',
                'description' => 'Mie goreng dengan telur, ayam, sayuran, dan bumbu khas.',
                'price' => 20000,
                'stock' => 35,
                'image' => 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624',
            ],
            [
                'name' => 'Sate Ayam',
                'description' => 'Sate ayam dengan bumbu kacang dan lontong.',
                'price' => 28000,
                'stock' => 30,
                'image' => 'https://images.unsplash.com/photo-1529563021893-cc83c992d75d',
            ],
            [
                'name' => 'Bakso Urat',
                'description' => 'Bakso urat dengan mie, tahu, sayuran, dan kuah gurih.',
                'price' => 18000,
                'stock' => 45,
                'image' => 'https://images.unsplash.com/photo-1628208065125-8c7b8c1f1c6b',
            ],
            [
                'name' => 'Seblak Pedas',
                'description' => 'Seblak dengan kerupuk, telur, bakso, dan berbagai topping.',
                'price' => 17000,
                'stock' => 25,
                'image' => 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38',
            ],
            [
                'name' => 'Burger Beef',
                'description' => 'Burger dengan patty sapi, keju, selada, tomat, dan saus spesial.',
                'price' => 30000,
                'stock' => 20,
                'image' => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd',
            ],
            [
                'name' => 'Kentang Goreng',
                'description' => 'Kentang goreng renyah dengan saus sambal dan tomat.',
                'price' => 15000,
                'stock' => 50,
                'image' => 'https://images.unsplash.com/photo-1573080496219-bb080dd4f877',
            ],
            [
                'name' => 'Es Teh Manis',
                'description' => 'Es teh manis segar dengan gula asli.',
                'price' => 7000,
                'stock' => 100,
                'image' => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc',
            ],
            [
                'name' => 'Es Jeruk',
                'description' => 'Minuman jeruk segar dengan rasa manis dan sedikit asam.',
                'price' => 10000,
                'stock' => 80,
                'image' => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}