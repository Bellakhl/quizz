<?php

namespace QuizzTemplate\Quizz\Tests\Unit;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use QuizzTemplate\Quizz\Services\Providers\OpenAiQuestionGenerator;
use QuizzTemplate\Quizz\Tests\TestCase;

class AiServiceTest extends TestCase
{
    public function test_openai_generator_formats_questions_correctly(): void
    {
        $mockResponse = [
            'choices' => [
                [
                    'message' => [
                        'content' => json_encode([
                            'questions' => [
                                [
                                    'type' => 'multiple_choice',
                                    'question_text' => 'What is 2+2?',
                                    'options' => [
                                        ['option_text' => '3', 'is_correct' => false],
                                        ['option_text' => '4', 'is_correct' => true],
                                    ],
                                    'explanation' => 'Basic addition',
                                ],
                            ],
                        ]),
                    ],
                ],
            ],
        ];

        $mock = new MockHandler([
            new Response(200, [], json_encode($mockResponse)),
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new Client(['handler' => $handlerStack]);

        $generator = new OpenAiQuestionGenerator($client, 'test-key', 'gpt-4');

        $questions = $generator->generateQuestions('Test content', ['question_count' => 1]);

        $this->assertIsArray($questions);
        $this->assertCount(1, $questions);
        $this->assertEquals('multiple_choice', $questions[0]['type']);
        $this->assertEquals('What is 2+2?', $questions[0]['question_text']);
        $this->assertArrayHasKey('options', $questions[0]);
    }

    public function test_openai_generator_handles_api_errors(): void
    {
        $mock = new MockHandler([
            new RequestException('API Error', new Request('POST', 'test')),
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new Client(['handler' => $handlerStack]);

        $generator = new OpenAiQuestionGenerator($client, 'test-key', 'gpt-4');

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Failed to generate questions from OpenAI');

        $generator->generateQuestions('Test content');
    }
}

