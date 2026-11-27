<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $customers = Customer::factory()->count(18)->create();
        $products = Product::factory()->count(24)->create();

        Order::factory()
            ->count(40)
            ->recycle($customers)
            ->create()
            ->each(function (Order $order) use ($products) {
                $lineProducts = $products->random(rand(1, 4));

                foreach ($lineProducts as $product) {
                    OrderItem::factory()->create([
                        'order_id'    => $order->id,
                        'product_id'  => $product->id,
                        'description' => $product->name,
                        'quantity'    => rand(1, 4),
                        'unit_price'  => $product->price,
                    ]);
                }

                $order->recalculateTotals();
            });
    }
}
