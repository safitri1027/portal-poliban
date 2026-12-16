<?php

namespace Database\Factories;

use App\Models\Facility;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Facility>
 */
class FacilityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(3);

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'category' => fake()->randomElement(['LITERASI & RISET', 'WORKSHOP INDUSTRI', 'TEKNOLOGI & IOT']),
            'icon' => fake()->randomElement(['menu_book', 'precision_manufacturing', 'memory', 'architecture']),
            'description' => fake()->paragraph(),
            'image' => 'images/fasilitas_perpustakaan.jpg',
            'image_alt' => $title,
            'is_published' => true,
            'sort_order' => fake()->numberBetween(0, 10),
        ];
    }

    /**
     * Tandai fasilitas sebagai belum terbit.
     */
    public function unpublished(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
        ]);
    }
}
