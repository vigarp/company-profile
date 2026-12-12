<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->words(3, true);

        return [
            'title' => ucwords($title),
            'slug' => Str::slug($title),
            'category' => fake()->randomElement(['Software Engineering', 'Mobile Development', 'Cloud & DevOps', 'UI/UX Design', 'Cybersecurity']),
            'description' => fake()->paragraph(3),
            'technologies' => fake()->randomElement(['Laravel, Vue.js', 'Flutter, Firebase', 'AWS, Docker', 'Figma, Tailwind']),
            'status' => 'Tersedia',
            'image' => '/images/services/web-development.svg',
            'features' => [
                fake()->sentence(4),
                fake()->sentence(4),
                fake()->sentence(4),
            ],
            'is_active' => true,
        ];
    }
}
