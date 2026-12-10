<?php

namespace Database\Factories;

use App\Models\Shope;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Shope>
 */
class shopeFactory extends Factory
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
          'address' => fake()->address(),
          'time' => fake()->time(),
          'phone' => fake()->phoneNumber(),
          'photo' => fake()->imageUrl(),
          'city_id' => \App\Models\City::factory() ,
          
          
            //
        ];
    }
}
