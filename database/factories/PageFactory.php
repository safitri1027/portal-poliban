<?php

namespace Database\Factories;

use App\Models\Page;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Page>
 */
class PageFactory extends Factory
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
            'slug' => Str::slug($title),
            'eyebrow' => 'TENTANG INSTITUSI',
            'title' => $title,
            'content' => fake()->paragraph(),
            'meta' => [
                'vision' => fake()->sentence(),
                'missions' => [fake()->sentence(), fake()->sentence()],
            ],
            'image' => null,
            'image_alt' => null,
            'is_published' => true,
        ];
    }

    /**
     * Tandai halaman sebagai belum terbit.
     */
    public function unpublished(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
        ]);
    }
}
