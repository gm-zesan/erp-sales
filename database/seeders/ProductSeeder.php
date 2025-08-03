<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Product A',
                'description' => 'High-quality Product A.',
                'sell_price' => 200,
                'stock' => 50
            ],
            [
                'name' => 'Product B',
                'description' => 'Popular Product B for daily use.',
                'sell_price' => 250,
                'stock' => 30
            ],
            [
                'name' => 'Product C',
                'description' => 'Affordable Product C.',
                'sell_price' => 220,
                'stock' => 40
            ],
            [
                'name' => 'Product D',
                'description' => 'Limited edition Product D.',
                'sell_price' => 190,
                'stock' => 20
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
