<?php

namespace QuizzTemplate\Quizz\Services\Providers;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use QuizzTemplate\Quizz\Services\AiQuestionGeneratorService;

class OpenAiQuestionGenerator extends AiQuestionGeneratorService
{
    public function __construct(
        private readonly Client $client,
        private readonly string $apiKey,
        private readonly string $model = 'gpt-4'
    ) {
    }

    /**
     * @param  array<string, mixed>  $options
     * @return array<int, array{type: string, question_text: string, options?: array<int, array{option_text: string, is_correct: bool}>, explanation?: string}>
     */
    public function generateQuestions(string $sourceContent, array $options = []): array
    {
        $prompt = $this->buildPrompt($sourceContent, $options);

        try {
            $response = $this->client->post('https://api.openai.com/v1/chat/completions', [
                'headers' => [
                    'Authorization' => "Bearer {$this->apiKey}",
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'model' => $this->model,
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'You are a helpful assistant that generates quiz questions in JSON format.',
                        ],
                        [
                            'role' => 'user',
                            'content' => $prompt,
                        ],
                    ],
                    'response_format' => ['type' => 'json_object'],
                    'temperature' => 0.7,
                ],
            ]);

            $body = json_decode($response->getBody()->getContents(), true);
            $content = $body['choices'][0]['message']['content'] ?? '{}';
            $jsonData = json_decode($content, true);

            $questions = $jsonData['questions'] ?? $jsonData ?? [];

            return $this->formatQuestions($questions);
        } catch (GuzzleException $e) {
            throw new \RuntimeException('Failed to generate questions from OpenAI: '.$e->getMessage(), 0, $e);
        }
    }
}

