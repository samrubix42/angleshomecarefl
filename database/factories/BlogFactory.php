<?php

namespace Database\Factories;

use App\Models\Blog;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Blog>
 */
class BlogFactory extends Factory
{
    public function definition(): array
    {
        $title = rtrim(fake()->sentence(6), '.');

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(5)),
            'meta_title' => null,
            'meta_description' => fake()->sentence(18),
            'image' => fake()->randomElement(['images/blog-alzheimers.jpg', 'images/blog-recovery.jpg', 'images/blog-5-signs.jpg']),
            'content' => '<p>'.fake()->paragraph().'</p><h2>'.fake()->sentence(4).'</h2><p>'.fake()->paragraph().'</p>',
            'published_at' => fake()->dateTimeBetween('-1 year'),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(['is_active' => false]);
    }
}
