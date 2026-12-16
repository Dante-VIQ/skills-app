<?php

namespace Database\Factories;

use App\Models\ContentCategory;
use App\Models\LearningResource;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<LearningResource>
 */
class LearningResourceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = ucfirst($this->faker->unique()->words(3, true));

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.$this->faker->unique()->numberBetween(1, 1000000),
            'description' => $this->faker->paragraph(),
            'content_type' => $this->faker->randomElement(['video', 'article', 'interactive', 'quiz', 'robotics_project']),
            'source_type' => $this->faker->randomElement(['youtube', 'khan_academy', 'w3schools', 'original', 'robotics_kit']),
            'difficulty_level' => $this->faker->randomElement(['Beginner', 'Intermediate', 'Advanced']),
            'estimated_minutes' => $this->faker->numberBetween(5, 60),
            'points' => $this->faker->numberBetween(5, 50),
            'tags' => $this->faker->words(3),
            'content_category_id' => ContentCategory::factory(),
            'is_published' => true,
            'is_free' => true,
        ];
    }
}
