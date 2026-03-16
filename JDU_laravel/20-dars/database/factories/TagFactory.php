<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tag>
 */
class TagFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement(['PHP', 'Laravel', 'Vue.js', 'JavaScript', 'Python', 'React', 'Node.js', 'Remote', 'Full-time', 'Part-time'])
        ];
    }
}
