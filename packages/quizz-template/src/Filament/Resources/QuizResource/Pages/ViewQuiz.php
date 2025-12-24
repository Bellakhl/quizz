<?php

namespace QuizzTemplate\Quizz\Filament\Resources\QuizResource\Pages;

use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use QuizzTemplate\Quizz\Filament\Resources\QuizResource;

class ViewQuiz extends ViewRecord
{
    protected static string $resource = QuizResource::class;

    protected function getHeaderActions(): array
    {
        return [
            \QuizzTemplate\Quizz\Filament\Actions\GenerateQuestionsAction::make(),
            Actions\EditAction::make(),
        ];
    }
}

