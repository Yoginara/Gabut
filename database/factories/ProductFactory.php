<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->words(2, true),
            'brand' => $this->faker->randomElement(['Nike', 'Adidas', 'Puma', 'Converse', 'Vans']),
            'price' => $this->faker->numberBetween(200000, 1500000),
            'description' => $this->faker->sentence(10),
            'image' => null, // biar kosong dulu, nanti bisa upload manual
        ];
    }
}
