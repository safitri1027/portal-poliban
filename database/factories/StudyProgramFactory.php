<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<StudyProgram>
 */
class StudyProgramFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $departments = [
            'sipil' => 'Jurusan Teknik Sipil & Kebumian',
            'mesin' => 'Jurusan Teknik Mesin',
            'elektro' => 'Jurusan Teknik Elektro',
            'bisnis' => 'Jurusan Administrasi Bisnis',
        ];

        $department = fake()->randomElement(array_keys($departments));
        $name = fake()->unique()->jobTitle();

        return [
            'department' => $department,
            'department_name' => $departments[$department],
            'name' => $name,
            'slug' => Str::slug($name),
            'degree' => fake()->randomElement(['Diploma III (D3)', 'Sarjana Terapan (D4)']),
            'accreditation' => 'Akreditasi Baik Sekali',
            'duration' => '8 Semester',
            'description' => fake()->paragraph(),
            'image' => 'images/prodi_sipil.jpg',
            'image_alt' => $name,
            'is_published' => true,
            'sort_order' => fake()->numberBetween(0, 20),
        ];
    }

    /**
     * Tandai program studi sebagai belum terbit.
     */
    public function unpublished(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
        ]);
    }
}
