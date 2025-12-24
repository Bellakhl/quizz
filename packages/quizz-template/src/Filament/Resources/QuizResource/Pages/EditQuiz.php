<?php

namespace QuizzTemplate\Quizz\Filament\Resources\QuizResource\Pages;

use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use QuizzTemplate\Quizz\Filament\Resources\QuizResource;

class EditQuiz extends EditRecord
{
    protected static string $resource = QuizResource::class;

    protected function getHeaderActions(): array
    {
        return [
            \QuizzTemplate\Quizz\Filament\Actions\GenerateQuestionsAction::make(),
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}

