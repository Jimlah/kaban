<?php

namespace Database\Factories;

use App\Models\Column;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Card>
 */
class CardFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'column_id' => Column::factory(),
            'user_id' => fake()->boolean(70) ? User::factory() : null,
            'title' => fake()->sentence(4),
            'description' => fake()->boolean(60) ? fake()->paragraph() : null,
            'position' => 0,
            'due_date' => fake()->boolean(40) ? fake()->dateTimeBetween('now', '+30 days') : null,
        ];
    }
}
