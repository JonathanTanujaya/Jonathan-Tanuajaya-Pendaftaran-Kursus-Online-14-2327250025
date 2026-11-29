<?php

namespace Database\Factories;

use App\Enums\CourseStatus;
use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = 'Kursus '.fake()->unique()->words(3, true);

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(100, 999),
            'description' => fake()->paragraph(3),
            'price' => fake()->randomElement([250000, 350000, 500000, 750000]),
            'quota' => fake()->numberBetween(10, 30),
            'schedule' => 'Sabtu & Minggu, 09.00 - 11.30 WIB',
            'thumbnail_path' => null,
            'video_url' => 'https://www.youtube.com/embed/ImtZ5yENzgE',
            'status' => CourseStatus::ACTIVE,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn () => [
            'status' => CourseStatus::INACTIVE,
        ]);
    }
}
