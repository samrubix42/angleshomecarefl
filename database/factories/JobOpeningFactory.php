<?php

namespace Database\Factories;

use App\Models\JobOpening;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<JobOpening>
 */
class JobOpeningFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->randomElement(['Home Health Aide', 'Certified Nursing Assistant', 'Companion Caregiver', 'Live-in Caregiver', 'Care Coordinator']);

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(5)),
            'experience' => fake()->randomElement(['Fresher', '1+ years', '2+ years', '3-5 years']),
            'location' => 'Mount Dora, FL',
            'working_hours' => fake()->randomElement(['Mon-Fri, 8:00 AM - 4:30 PM', 'Flexible shifts', 'Weekends, 12-hour shifts']),
            'description' => '<p>'.fake()->paragraph().'</p><h3>Responsibilities</h3><ul><li>'.implode('</li><li>', array_map(fn () => fake()->sentence(), range(1, 4))).'</li></ul>',
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(['is_active' => false]);
    }
}
