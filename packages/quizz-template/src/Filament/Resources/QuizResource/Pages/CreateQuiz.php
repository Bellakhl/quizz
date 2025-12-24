<?php

namespace QuizzTemplate\Quizz\Filament\Resources\QuizResource\Pages;

use Filament\Resources\Pages\CreateRecord;
use QuizzTemplate\Quizz\Filament\Resources\QuizResource;

class CreateQuiz extends CreateRecord
{
    protected static string $resource = QuizResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = auth()->id();

        return $data;
    }
}

