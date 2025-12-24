<?php

namespace QuizzTemplate\Quizz\Tests\Feature;

use QuizzTemplate\Quizz\Models\Question;
use QuizzTemplate\Quizz\Models\QuestionOption;
use QuizzTemplate\Quizz\Models\Quiz;
use QuizzTemplate\Quizz\Tests\TestCase;

class QuizManagementTest extends TestCase
{
    public function test_can_create_quiz(): void
    {
        $quiz = Quiz::create([
            'title' => 'Test Quiz',
            'description' => 'This is a test quiz',
            'is_published' => false,
        ]);

        $this->assertDatabaseHas('quizzes', [
            'id' => $quiz->id,
            'title' => 'Test Quiz',
            'description' => 'This is a test quiz',
            'is_published' => false,
        ]);
    }

    public function test_quiz_has_questions_relationship(): void
    {
        $quiz = Quiz::factory()->create();

        $question = Question::create([
            'quiz_id' => $quiz->id,
            'type' => 'multiple_choice',
            'question_text' => 'What is 2+2?',
            'points' => 1,
            'order' => 1,
        ]);

        $this->assertTrue($quiz->questions->contains($question));
        $this->assertEquals($quiz->id, $question->quiz_id);
    }

    public function test_question_has_options_relationship(): void
    {
        $quiz = Quiz::factory()->create();

        $question = Question::create([
            'quiz_id' => $quiz->id,
            'type' => 'multiple_choice',
            'question_text' => 'What is 2+2?',
            'points' => 1,
            'order' => 1,
        ]);

        $option = QuestionOption::create([
            'question_id' => $question->id,
            'option_text' => '4',
            'is_correct' => true,
            'order' => 0,
        ]);

        $this->assertTrue($question->options->contains($option));
        $this->assertEquals($question->id, $option->question_id);
        $this->assertTrue($option->is_correct);
    }
}

