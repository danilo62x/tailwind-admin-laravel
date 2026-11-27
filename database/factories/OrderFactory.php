<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        return [
            'number'           => 'ORD-' . strtoupper(Str::random(8)),
            'customer_id'      => Customer::factory(),
            'subtotal'         => 0,
            'shipping'         => $this->faker->randomElement([0, 0, 19.9, 29.9, 49.9]),
            'total'            => 0,
            'status'           => $this->faker->randomElement(['pending', 'paid', 'paid', 'shipped', 'cancelled']),
            'payment_method'   => $this->faker->randomElement(['credit_card', 'pix', 'boleto', 'paypal']),
            'shipping_address' => $this->faker->streetAddress() . ', ' . $this->faker->city(),
            'notes'            => $this->faker->optional()->sentence(),
            'placed_at'        => $this->faker->dateTimeBetween('-6 months', 'now'),
        ];
    }
}
