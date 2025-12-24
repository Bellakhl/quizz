<?php

namespace QuizzTemplate\Quizz\Services;

use QuizzTemplate\Quizz\Contracts\AiQuestionGenerator;

abstract class AiQuestionGeneratorService implements AiQuestionGenerator
{
    protected function formatQuestions(array $rawResponse): array
    {
        $questions = [];

        foreach ($rawResponse as $item) {
            $question = [
                'type' => $item['type'] ?? 'multiple_choice',
                'question_text' => $item['question_text'] ?? '',
                'explanation' => $item['explanation'] ?? null,
            ];

            if (isset($item['options']) && is_array($item['options'])) {
                $question['options'] = $item['options'];
            }

            $questions[] = $question;
        }

        return $questions;
    }

    protected function buildPrompt(string $sourceContent, array $options): string
    {
        $questionCount = $options['question_count'] ?? 5;
        $types = $options['types'] ?? ['multiple_choice', 'true_false', 'short_answer'];
        $typesList = implode(', ', $types);

        return "Based on the following content, generate {$questionCount} quiz questions. 
        The questions should be a mix of: {$typesList}.
        
        For each question, provide:
        - type: one of 'multiple_choice', 'true_false', or 'short_answer'
        - question_text: the question text
        - options: (for multiple_choice and true_false) an array with option_text and is_correct (boolean)
        - explanation: optional explanation for the answer
        
        Content:
        {$sourceContent}
        
        Return a JSON array of questions.";
    }
}

