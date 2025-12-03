<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Questionnaire;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Attempt>
 */
class AttemptFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'questionnaire_id' => Questionnaire::factory(),
            'started_at' => $this->faker->dateTimeBetween('-1 week', 'now'),
            'submitted_at' => $this->faker->dateTimeBetween('now', '+1 week'),
            'score_cached' => $this->faker->numberBetween(0, 100),
            'wrong_count_cached' => $this->faker->numberBetween(0, 10),
            'passed' => $this->faker->boolean(),
        ];
    }
}
