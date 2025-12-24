<?php

namespace QuizzTemplate\Quizz\Filament\Resources\QuizResource\Pages;

use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use QuizzTemplate\Quizz\Filament\Resources\QuizResource;

class ListQuizzes extends ListRecords
{
    protected static string $resource = QuizResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

