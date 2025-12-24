<?php

namespace QuizzTemplate\Quizz\Contracts;

interface AiQuestionGenerator
{
    /**
     * Generate quiz questions from source content.
     *
     * @param  string  $sourceContent  The content to generate questions from
     * @param  array<string, mixed>  $options  Generation options (question_count, types, etc.)
     * @return array<int, array{type: string, question_text: string, options?: array<int, array{option_text: string, is_correct: bool}>, explanation?: string}>
     */
    public function generateQuestions(string $sourceContent, array $options = []): array;
}

