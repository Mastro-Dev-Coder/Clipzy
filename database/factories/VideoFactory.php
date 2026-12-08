<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class VideoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(),
            'slug' => $this->faker->unique()->slug(),
            'description' => $this->faker->paragraph(),
            'video_path' => 'videos/sample.mp4',
            'thumbnail_path' => 'thumbnails/sample.jpg',
            'original_filename' => $this->faker->word() . '.mp4',
            'file_size' => $this->faker->numberBetween(1000000, 100000000),
            'duration' => $this->faker->numberBetween(15, 600),
            'width' => $this->faker->randomElement([1080, 720, 480]),
            'height' => $this->faker->randomElement([1920, 1280, 854]),
            'aspect_ratio' => $this->faker->randomElement([0.56, 1.78, 1.0]),
            'orientation' => $this->faker->randomElement(['vertical', 'horizontal']),
            'is_reel' => $this->faker->boolean(),
            'visibility' => $this->faker->randomElement(['public', 'private', 'followers']),
            'status' => 'published',
            'is_approved' => true,
            'published_at' => now(),
            'views_count' => $this->faker->numberBetween(100, 50000),
            'likes_count' => $this->faker->numberBetween(10, 5000),
            'comments_count' => $this->faker->numberBetween(0, 1000),
            'shares_count' => $this->faker->numberBetween(0, 500),
        ];
    }
}
