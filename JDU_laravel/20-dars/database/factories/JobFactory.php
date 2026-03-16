<?php

namespace Database\Factories;

use App\Models\Employer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Job>
 */
class JobFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->jobTitle(),
            'salary' => fake()->randomElement(['$50,000', '$75,000', '$100,000', '$125,000']),
            'location' => fake()->randomElement(['Remote', 'New York', 'San Francisco', 'London']),
            'featured' => fake()->boolean(20), // 20% chance to be featured
            'url' => fake()->url(),
            'schedule' => fake()->randomElement(['Full Time', 'Part Time', 'Contract']),
            'employer_id' => Employer::factory(),
        ];
    }
}
