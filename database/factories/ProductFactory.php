<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $price = $this->faker->randomFloat(2, 10, 2000);
        $status = $this->faker->randomElement(['published', 'published', 'published', 'draft']);

        return [
            'name'         => Str::title($this->faker->words(rand(2, 3), true)),
            'sku'          => strtoupper($this->faker->bothify('??-####')),
            'category'     => $this->faker->randomElement(['Eletrônicos', 'Vestuário', 'Casa', 'Esporte', 'Livros']),
            'image'        => 'https://picsum.photos/seed/' . Str::random(8) . '/400/300',
            'description'  => '<p>' . $this->faker->paragraph() . '</p>',
            'price'        => $price,
            'cost'         => round($price * $this->faker->randomFloat(2, 0.4, 0.7), 2),
            'stock'        => $this->faker->numberBetween(0, 500),
            'is_featured'  => $this->faker->boolean(20),
            'status'       => $status,
            'published_at' => $status === 'published' ? $this->faker->dateTimeBetween('-1 year', 'now') : null,
        ];
    }
}
