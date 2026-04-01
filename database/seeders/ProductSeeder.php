<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['vendor_id' => 1, 'name' => 'Wireless Earbuds',   'price' => 1499.00, 'stock' => 50,  'description' => 'Premium wireless earbuds'],
            ['vendor_id' => 1, 'name' => 'Mechanical Keyboard', 'price' => 2999.00, 'stock' => 30,  'description' => 'RGB mechanical keyboard'],
            ['vendor_id' => 1, 'name' => 'USB-C Hub',           'price' => 799.00,  'stock' => 100, 'description' => '7-in-1 USB hub'],

            ['vendor_id' => 2, 'name' => 'Cotton T-Shirt',      'price' => 399.00,  'stock' => 200, 'description' => 'Premium cotton tee'],
            ['vendor_id' => 2, 'name' => 'Denim Jeans',         'price' => 1299.00, 'stock' => 80,  'description' => 'Slim fit jeans'],
            ['vendor_id' => 2, 'name' => 'Running Shoes',       'price' => 2499.00, 'stock' => 60,  'description' => 'Lightweight runners'],

            ['vendor_id' => 3, 'name' => 'Coffee Maker',        'price' => 3499.00, 'stock' => 25,  'description' => 'Drip coffee machine'],
            ['vendor_id' => 3, 'name' => 'Air Purifier',        'price' => 5999.00, 'stock' => 15,  'description' => 'HEPA filter purifier'],
            ['vendor_id' => 3, 'name' => 'Bedside Lamp',        'price' => 699.00,  'stock' => 70,  'description' => 'LED bedside lamp'],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
