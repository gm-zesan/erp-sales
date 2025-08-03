<?php
namespace App\Services;

use App\Models\Customer;
use App\Models\Journal;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class SaleService
{
    public function createSale($data)
    {
        return DB::transaction(function () use ($data) {
            [$subtotal, $saleItems] = $this->calculateSubtotal($data['products'], $data['quantities']);
            if ($subtotal <= 0) {
                throw new \Exception('Subtotal must be greater than zero.');
            }
            $customer = Customer::findOrFail($data['customer_id']);
            $discount = $data['discount'] ?? 0;
            $afterDiscount = $subtotal - $discount;
            $vat = $afterDiscount * 0.05;
            $total = $afterDiscount + $vat;

            $sale = Sale::create([
                'customer_id' => $customer->id,
                'sale_date'   => now(),
                'subtotal' => $subtotal,
                'discount' => $discount,
                'vat'      => $vat,
                'total'    => $total,
            ]);

            foreach ($saleItems as $item) {
                $item['sale_id'] = $sale->id;
                SaleItem::create($item);
                Product::find($item['product_id'])->decrement('stock', $item['quantity']);
            }

            return $sale;
        });
    }

    public function updateSale(Sale $sale, $data)
    {
        return DB::transaction(function () use ($sale, $data) {
            foreach ($sale->saleItems as $item) {
                Product::find($item->product_id)->increment('stock', $item->quantity);
            }

            $sale->saleItems()->delete();

            [$subtotal, $saleItems] = $this->calculateSubtotal($data['products'], $data['quantities']);

            if ($subtotal <= 0) {
                throw new \Exception('Subtotal must be greater than zero.');
            }
            $customer = Customer::findOrFail($data['customer_id']);
            $discount = $data['discount'] ?? 0;
            $afterDiscount = $subtotal - $discount;
            $vat = $afterDiscount * 0.05;
            $total = $afterDiscount + $vat;

            $sale->update([
                'customer_id' => $customer->id,
                'sale_date'   => now(),
                'subtotal' => $subtotal,
                'discount' => $discount,
                'vat'      => $vat,
                'total'    => $total,
            ]);

            foreach ($saleItems as $item) {
                $item['sale_id'] = $sale->id;
                SaleItem::create($item);
                Product::find($item['product_id'])->decrement('stock', $item['quantity']);
            }
            return $sale;
        });
    }

    public function deleteSale(Sale $sale)
    {
        DB::transaction(function () use ($sale) {
            foreach ($sale->saleItems as $item) {
                Product::find($item->product_id)->increment('stock', $item->quantity);
                $item->delete();
            }
            $sale->delete();
        });
    }

    private function calculateSubtotal($products, $quantities)
    {
        $subtotal = 0;
        $items = [];

        foreach ($products as $key => $productId) {
            $product = Product::findOrFail($productId);
            $quantity = $quantities[$key];

            $lineTotal = $product->sell_price * $quantity;
            $subtotal += $lineTotal;

            $items[] = [
                'product_id'  => $productId,
                'quantity'    => $quantity,
                'unit_price'  => $product->sell_price,
                'total_price' => $lineTotal,
            ];
        }

        return [$subtotal, $items];
    }

}