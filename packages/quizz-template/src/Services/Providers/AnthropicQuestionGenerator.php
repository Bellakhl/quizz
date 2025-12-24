<?php

namespace QuizzTemplate\Quizz\Services\Providers;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use QuizzTemplate\Quizz\Services\AiQuestionGeneratorService;

class AnthropicQuestionGenerator extends AiQuestionGeneratorService
{
    public function __construct(
        private readonly Client $client,
        private readonly string $apiKey,
        private readonly string $model = 'claude-3-sonnet-20240229'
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
            $response = $this->client->post('https://api.anthropic.com/v1/messages', [
                'headers' => [
                    'x-api-key' => $this->apiKey,
                    'anthropic-version' => '2023-06-01',
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'model' => $this->model,
                    'max_tokens' => 4000,
                    'messages' => [
                        [
                            'role' => 'user',
                            'content' => $prompt,
                        ],
                    ],
                ],
            ]);

            $body = json_decode($response->getBody()->getContents(), true);
            $content = $body['content'][0]['text'] ?? '{}';
            $jsonData = json_decode($content, true);

            $questions = $jsonData['questions'] ?? $jsonData ?? [];

            return $this->formatQuestions($questions);
        } catch (GuzzleException $e) {
            throw new \RuntimeException('Failed to generate questions from Anthropic: '.$e->getMessage(), 0, $e);
        }
    }
}

