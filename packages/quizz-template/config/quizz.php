<?php

return [
    'ai_provider' => env('QUIZZ_AI_PROVIDER', 'openai'),

    'ai_api_key' => env('QUIZZ_AI_API_KEY'),

    'source_model' => env('QUIZZ_SOURCE_MODEL'),

    'source_content_field' => env('QUIZZ_SOURCE_CONTENT_FIELD', 'content'),

    'default_question_types' => [
        'multiple_choice',
        'true_false',
        'short_answer',
    ],

    'openai' => [
        'model' => env('QUIZZ_OPENAI_MODEL', 'gpt-4'),
        'max_tokens' => env('QUIZZ_OPENAI_MAX_TOKENS', 2000),
    ],

    'anthropic' => [
        'model' => env('QUIZZ_ANTHROPIC_MODEL', 'claude-3-sonnet-20240229'),
        'max_tokens' => env('QUIZZ_ANTHROPIC_MAX_TOKENS', 2000),
    ],
];

