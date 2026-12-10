<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class productFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
          'name' => fake()->name(),
           'price' => fake()->randomFloat(),
           'statuse' => fake()->randomElement(),
           'photo' => fake()->imageUrl(),
           'category_id' => \App\Models\Category::factory(),
            //
        ];
    }
}
