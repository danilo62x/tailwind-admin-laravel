<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Customer>
 */
class CustomerFactory extends Factory
{
    protected $model = Customer::class;

    public function definition(): array
    {
        $name = $this->faker->name();

        return [
            'name'     => $name,
            'email'    => $this->faker->unique()->safeEmail(),
            'phone'    => $this->faker->phoneNumber(),
            'company'  => $this->faker->company(),
            'avatar'   => 'https://ui-avatars.com/api/?background=465fff&color=fff&name=' . urlencode($name),
            'city'     => $this->faker->city(),
            'country'  => 'Brasil',
            'birthday' => $this->faker->dateTimeBetween('-60 years', '-18 years')->format('Y-m-d'),
            'notes'    => $this->faker->optional()->sentence(),
            'status'   => $this->faker->randomElement(['active', 'active', 'active', 'inactive']),
        ];
    }
}
