<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TicketFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->firstName(),
            'description' => fake()->sentence(),
        ];
    }
}