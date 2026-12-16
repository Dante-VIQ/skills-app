<?php

namespace Database\Factories;

use App\Models\LearningResource;
use App\Models\User;
use App\Models\UserInteraction;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UserInteraction>
 */
class UserInteractionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'learning_resource_id' => LearningResource::factory(),
            'interaction_type' => $this->faker->randomElement(['view', 'watch_start', 'watch_progress', 'watch_complete', 'like']),
            'watch_duration' => $this->faker->numberBetween(30, 1200),
            'watch_percentage' => $this->faker->numberBetween(1, 100),
            'completed' => $this->faker->boolean(),
            'rating' => $this->faker->optional()->numberBetween(1, 5),
        ];
    }
}
