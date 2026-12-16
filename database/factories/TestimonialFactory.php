<?php

namespace Database\Factories;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Testimonial>
 */
class TestimonialFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'quote' => '"'.fake()->sentence(16).'"',
            'name' => fake()->name(),
            'role' => fake()->jobTitle(),
            'is_published' => true,
            'sort_order' => fake()->numberBetween(0, 10),
        ];
    }

    /**
     * Tandai testimoni sebagai belum terbit.
     */
    public function unpublished(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
        ]);
    }
}
