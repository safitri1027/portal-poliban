<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(4);

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'category' => fake()->randomElement([
                Event::CATEGORY_SEMINAR,
                Event::CATEGORY_WORKSHOP,
                Event::CATEGORY_LOMBA,
                Event::CATEGORY_MAHASISWA,
            ]),
            'description' => fake()->paragraph(),
            'location' => 'Auditorium POLIBAN',
            'event_date' => fake()->dateTimeBetween('now', '+3 months')->format('Y-m-d'),
            'start_time' => '09:00:00',
            'end_time' => '12:00:00',
            'cta_label' => 'Daftar Kegiatan',
            'cta_url' => null,
            'is_published' => true,
        ];
    }

    /**
     * Tandai agenda sebagai belum terbit.
     */
    public function unpublished(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
        ]);
    }
}
