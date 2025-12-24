<?php

namespace QuizzTemplate\Quizz;

use GuzzleHttp\Client;
use Illuminate\Support\ServiceProvider;
use QuizzTemplate\Quizz\Contracts\AiQuestionGenerator;
use QuizzTemplate\Quizz\Services\Providers\AnthropicQuestionGenerator;
use QuizzTemplate\Quizz\Services\Providers\OpenAiQuestionGenerator;

class QuizzServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/quizz.php',
            'quizz'
        );

        $this->app->singleton(AiQuestionGenerator::class, function ($app) {
            $provider = config('quizz.ai_provider', 'openai');
            $apiKey = config('quizz.ai_api_key');

            if (! $apiKey) {
                throw new \RuntimeException('AI API key not configured. Please set QUIZZ_AI_API_KEY in your .env file.');
            }

            $client = new Client();

            return match ($provider) {
                'openai' => new OpenAiQuestionGenerator(
                    $client,
                    $apiKey,
                    config('quizz.openai.model', 'gpt-4')
                ),
                'anthropic' => new AnthropicQuestionGenerator(
                    $client,
                    $apiKey,
                    config('quizz.anthropic.model', 'claude-3-sonnet-20240229')
                ),
                default => throw new \RuntimeException("Unsupported AI provider: {$provider}"),
            };
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        $this->publishes([
            __DIR__.'/../config/quizz.php' => config_path('quizz.php'),
        ], 'quizz-config');
    }
}

