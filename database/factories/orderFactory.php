<?php

namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class orderFactory extends Factory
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
        'price' => fake()->randomFloat(2, 10, 500),
        'user_id' => \App\Models\User::factory(), // إضافة هذا السطر لجلب أو إنشاء مستخدم وإرفاقه بالطلب
    ];
}
}
