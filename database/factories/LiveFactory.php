<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class LiveFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(),
            'description' => $this->faker->paragraph(),
            'status' => 'ended',
            'started_at' => now()->subHours(2),
            'ended_at' => now(),
            'duration' => $this->faker->numberBetween(600, 3600),
            'viewers_count' => $this->faker->numberBetween(0, 1000),
            'likes_count' => $this->faker->numberBetween(0, 5000),
            'shares_count' => $this->faker->numberBetween(0, 500),
        ];
    }
}
