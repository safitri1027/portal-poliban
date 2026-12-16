<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(6);

        return [
            'author_id' => User::factory(),
            'type' => Post::TYPE_NEWS,
            'title' => $title,
            'slug' => Str::slug($title),
            'excerpt' => fake()->sentence(20),
            'body' => collect(fake()->paragraphs(4))->implode("\n\n"),
            'category' => fake()->randomElement(['Akademik', 'Prestasi', 'Kerja Sama', 'Kemahasiswaan']),
            'image' => 'images/berita_expo.jpg',
            'image_alt' => $title,
            'is_featured' => false,
            'published_at' => fake()->dateTimeBetween('-6 months', 'now'),
        ];
    }

    /**
     * Jadikan postingan sebagai berita.
     */
    public function news(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => Post::TYPE_NEWS,
        ]);
    }

    /**
     * Jadikan postingan sebagai pengumuman.
     */
    public function announcement(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => Post::TYPE_ANNOUNCEMENT,
        ]);
    }

    /**
     * Tandai postingan sebagai unggulan.
     */
    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }

    /**
     * Postingan belum terbit.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'published_at' => null,
        ]);
    }
}
