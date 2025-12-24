<?php

namespace QuizzTemplate\Quizz\Filament\Resources;

use Filament\Forms;
use Filament\Infolists;
use Filament\Infolists\Components\Section as InfolistSection;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section as SchemaSection;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use QuizzTemplate\Quizz\Filament\Resources\QuizAttemptResource\Pages;
use QuizzTemplate\Quizz\Models\QuizAttempt;

class QuizAttemptResource extends Resource
{
    protected static ?string $model = QuizAttempt::class;

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                SchemaSection::make()
                    ->schema([
                        Forms\Components\Select::make('quiz_id')
                            ->relationship('quiz', 'title')
                            ->disabled()
                            ->dehydrated(false),
                        Forms\Components\Select::make('user_id')
                            ->relationship('user', 'name')
                            ->disabled()
                            ->dehydrated(false),
                        Forms\Components\DateTimePicker::make('started_at')
                            ->disabled()
                            ->dehydrated(false),
                        Forms\Components\DateTimePicker::make('completed_at')
                            ->disabled()
                            ->dehydrated(false),
                        Forms\Components\TextInput::make('score')
                            ->disabled()
                            ->dehydrated(false),
                        Forms\Components\Toggle::make('passed')
                            ->disabled()
                            ->dehydrated(false),
                    ]),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->schema([
                InfolistSection::make('Attempt Details')
                    ->schema([
                        Infolists\Components\TextEntry::make('quiz.title')
                            ->label('Quiz'),
                        Infolists\Components\TextEntry::make('user.name')
                            ->label('User'),
                        Infolists\Components\TextEntry::make('started_at')
                            ->dateTime(),
                        Infolists\Components\TextEntry::make('completed_at')
                            ->dateTime()
                            ->placeholder('Not completed'),
                        Infolists\Components\TextEntry::make('score')
                            ->formatStateUsing(fn ($state) => $state !== null ? number_format($state, 2).'%' : 'N/A'),
                        Infolists\Components\IconEntry::make('passed')
                            ->boolean()
                            ->trueIcon('heroicon-o-check-circle')
                            ->falseIcon('heroicon-o-x-circle'),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('quiz.title')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('user.name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('started_at')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('completed_at')
                    ->dateTime()
                    ->sortable()
                    ->placeholder('In Progress'),
                Tables\Columns\TextColumn::make('score')
                    ->formatStateUsing(fn ($state) => $state !== null ? number_format($state, 2).'%' : 'N/A')
                    ->sortable(),
                Tables\Columns\IconColumn::make('passed')
                    ->boolean()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('quiz_id')
                    ->relationship('quiz', 'title')
                    ->label('Quiz'),
                Tables\Filters\TernaryFilter::make('passed')
                    ->label('Passed'),
            ])
            ->actions([
                \Filament\Actions\ViewAction::make(),
            ])
            ->defaultSort('started_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListQuizAttempts::route('/'),
            'view' => Pages\ViewQuizAttempt::route('/{record}'),
        ];
    }
}

