<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Support\Facades\DB;

class SaleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::transaction(function () {
            $products = Product::take(3)->get();

            $quantities = [3, 2, 5];

            $subtotal = 0;
            foreach ($products as $index => $product) {
                $subtotal += $product->sell_price * $quantities[$index];
            }

            $discount = 100;
            $afterDiscount = $subtotal - $discount;
            $vat = $afterDiscount * 0.05;
            $total = $afterDiscount + $vat;

            $sale = Sale::create([
                'customer_id' => 1, // Assuming customer with ID 1 exists
                'sale_date' => now(),
                'subtotal' => $subtotal,
                'discount' => $discount,
                'vat' => $vat,
                'total' => $total,
            ]);

            foreach ($products as $index => $product) {
                $qty = $quantities[$index];

                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'unit_price' => $product->sell_price,
                    'total_price' => $product->sell_price * $qty,
                ]);

                $product->decrement('stock', $qty);
            }

            
        });
    }
}
