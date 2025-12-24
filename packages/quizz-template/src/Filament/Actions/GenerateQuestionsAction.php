<?php

namespace QuizzTemplate\Quizz\Filament\Actions;

use Filament\Actions\Action;
use Filament\Forms;
use QuizzTemplate\Quizz\Contracts\AiQuestionGenerator;
use QuizzTemplate\Quizz\Models\Question;
use QuizzTemplate\Quizz\Models\QuestionOption;
use QuizzTemplate\Quizz\Models\Quiz;

class GenerateQuestionsAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'generateQuestions';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label('Generate Questions with AI')
            ->icon('heroicon-o-sparkles')
            ->color('success')
            ->requiresConfirmation()
            ->modalHeading('Generate Questions with AI')
            ->modalDescription('Select source content and options to generate questions')
            ->form([
                Forms\Components\Select::make('source')
                    ->label('Source Content')
                    ->options(function () {
                        $sourceModel = config('quizz.source_model');

                        if (! $sourceModel || ! class_exists($sourceModel)) {
                            return [];
                        }

                        return $sourceModel::query()
                            ->pluck(config('quizz.source_content_field', 'content'), 'id')
                            ->map(fn ($content) => substr($content, 0, 100))
                            ->toArray();
                    })
                    ->required()
                    ->searchable()
                    ->preload(),
                Forms\Components\TextInput::make('question_count')
                    ->label('Number of Questions')
                    ->numeric()
                    ->default(5)
                    ->minValue(1)
                    ->maxValue(20)
                    ->required(),
                Forms\Components\CheckboxList::make('types')
                    ->label('Question Types')
                    ->options([
                        'multiple_choice' => 'Multiple Choice',
                        'true_false' => 'True/False',
                        'short_answer' => 'Short Answer',
                    ])
                    ->default(config('quizz.default_question_types', ['multiple_choice', 'true_false', 'short_answer']))
                    ->required()
                    ->columns(3),
            ])
            ->action(function (array $data, Quiz $record): void {
                $aiGenerator = app(AiQuestionGenerator::class);
                $sourceModel = config('quizz.source_model');

                if (! $sourceModel || ! class_exists($sourceModel)) {
                    throw new \RuntimeException('Source model not configured. Please set QUIZZ_SOURCE_MODEL in your .env file.');
                }

                $sourceRecord = $sourceModel::find($data['source']);

                if (! $sourceRecord) {
                    throw new \RuntimeException('Source record not found.');
                }

                $contentField = config('quizz.source_content_field', 'content');
                $sourceContent = $sourceRecord->{$contentField};

                if (empty($sourceContent)) {
                    throw new \RuntimeException('Source content is empty.');
                }

                $questions = $aiGenerator->generateQuestions($sourceContent, [
                    'question_count' => $data['question_count'],
                    'types' => $data['types'],
                ]);

                $order = $record->questions()->max('order') ?? 0;

                foreach ($questions as $questionData) {
                    $question = Question::create([
                        'quiz_id' => $record->id,
                        'type' => $questionData['type'],
                        'question_text' => $questionData['question_text'],
                        'points' => 1,
                        'order' => ++$order,
                        'explanation' => $questionData['explanation'] ?? null,
                    ]);

                    if (isset($questionData['options']) && is_array($questionData['options'])) {
                        $optionOrder = 0;
                        foreach ($questionData['options'] as $optionData) {
                            QuestionOption::create([
                                'question_id' => $question->id,
                                'option_text' => $optionData['option_text'] ?? '',
                                'is_correct' => $optionData['is_correct'] ?? false,
                                'order' => $optionOrder++,
                            ]);
                        }
                    }
                }

                $this->success();
            })
            ->successNotificationTitle('Questions generated successfully!');
    }
}

