<?php

namespace QuizzTemplate\Quizz\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use QuizzTemplate\Quizz\Models\Quiz;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\QuizzTemplate\Quizz\Models\Quiz>
 */
class QuizFactory extends Factory
{
    protected $model = Quiz::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(),
            'description' => fake()->paragraph(),
            'is_published' => false,
            'time_limit' => null,
            'max_attempts' => null,
            'passing_score' => null,
            'created_by' => null,
        ];
    }
}

