<?php

namespace QuizzTemplate\Quizz\Tests\Feature;

use App\Models\User;
use QuizzTemplate\Quizz\Models\Answer;
use QuizzTemplate\Quizz\Models\Question;
use QuizzTemplate\Quizz\Models\QuestionOption;
use QuizzTemplate\Quizz\Models\Quiz;
use QuizzTemplate\Quizz\Models\QuizAttempt;
use QuizzTemplate\Quizz\Tests\TestCase;

class QuizTakingTest extends TestCase
{
    public function test_can_create_quiz_attempt(): void
    {
        $user = User::factory()->create();
        $quiz = Quiz::create([
            'title' => 'Test Quiz',
            'description' => 'Test',
            'is_published' => true,
        ]);

        $attempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'user_id' => $user->id,
            'started_at' => now(),
        ]);

        $this->assertDatabaseHas('quiz_attempts', [
            'id' => $attempt->id,
            'quiz_id' => $quiz->id,
            'user_id' => $user->id,
        ]);
    }

    public function test_can_create_answer_for_attempt(): void
    {
        $user = User::factory()->create();
        $quiz = Quiz::create([
            'title' => 'Test Quiz',
            'description' => 'Test',
            'is_published' => true,
        ]);

        $question = Question::create([
            'quiz_id' => $quiz->id,
            'type' => 'multiple_choice',
            'question_text' => 'What is 2+2?',
            'points' => 1,
            'order' => 1,
        ]);

        $correctOption = QuestionOption::create([
            'question_id' => $question->id,
            'option_text' => '4',
            'is_correct' => true,
            'order' => 0,
        ]);

        $attempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'user_id' => $user->id,
            'started_at' => now(),
        ]);

        $answer = Answer::create([
            'quiz_attempt_id' => $attempt->id,
            'question_id' => $question->id,
            'answer_text' => '4',
            'is_correct' => true,
            'points_earned' => 1,
        ]);

        $this->assertDatabaseHas('answers', [
            'id' => $answer->id,
            'quiz_attempt_id' => $attempt->id,
            'question_id' => $question->id,
            'is_correct' => true,
            'points_earned' => 1,
        ]);
    }
}

