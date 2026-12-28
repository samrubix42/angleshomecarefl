<?php

namespace Database\Factories;

use App\Models\JobApplication;
use App\Models\JobOpening;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<JobApplication>
 */
class JobApplicationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'job_opening_id' => JobOpening::factory(),
            'job_title' => fn (array $attributes) => JobOpening::whereKey($attributes['job_opening_id'])->value('title') ?? 'Caregiver',
            'name' => fake()->name(),
            'phone' => fake()->numerify('(352) 555-####'),
            'email' => fake()->optional(0.8)->safeEmail(),
            'status' => 'new',
        ];
    }
}
