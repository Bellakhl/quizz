<?php

namespace QuizzTemplate\Quizz\Filament\Resources;

use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section as SchemaSection;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use QuizzTemplate\Quizz\Filament\Resources\QuestionResource\Pages;
use QuizzTemplate\Quizz\Models\Question;

class QuestionResource extends Resource
{
    protected static ?string $model = Question::class;

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                SchemaSection::make()
                    ->schema([
                        Forms\Components\Select::make('quiz_id')
                            ->relationship('quiz', 'title')
                            ->required()
                            ->searchable()
                            ->preload(),
                        Forms\Components\Select::make('type')
                            ->options([
                                'multiple_choice' => 'Multiple Choice',
                                'true_false' => 'True/False',
                                'short_answer' => 'Short Answer',
                            ])
                            ->required()
                            ->live()
                            ->afterStateUpdated(fn ($state, Forms\Set $set) => $set('options', [])),
                        Forms\Components\Textarea::make('question_text')
                            ->required()
                            ->rows(3)
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('points')
                            ->numeric()
                            ->default(1)
                            ->minValue(1)
                            ->required(),
                        Forms\Components\TextInput::make('order')
                            ->numeric()
                            ->default(0)
                            ->required(),
                        Forms\Components\Textarea::make('explanation')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),
                SchemaSection::make('Options')
                    ->schema([
                        Forms\Components\Repeater::make('options')
                            ->relationship('options')
                            ->schema([
                                Forms\Components\TextInput::make('option_text')
                                    ->required()
                                    ->columnSpan(2),
                                Forms\Components\Toggle::make('is_correct')
                                    ->label('Correct Answer')
                                    ->required(),
                                Forms\Components\Hidden::make('order')
                                    ->default(fn ($get, $state) => $state ?? 0),
                            ])
                            ->columns(3)
                            ->defaultItems(2)
                            ->visible(fn (Forms\Get $get) => in_array($get('type'), ['multiple_choice', 'true_false']))
                            ->hidden(fn (Forms\Get $get) => $get('type') === 'short_answer')
                            ->required(fn (Forms\Get $get) => in_array($get('type'), ['multiple_choice', 'true_false'])),
                    ])
                    ->visible(fn (Forms\Get $get) => in_array($get('type'), ['multiple_choice', 'true_false'])),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('quiz.title')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('question_text')
                    ->limit(50)
                    ->searchable(),
                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'multiple_choice' => 'Multiple Choice',
                        'true_false' => 'True/False',
                        'short_answer' => 'Short Answer',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'multiple_choice' => 'primary',
                        'true_false' => 'success',
                        'short_answer' => 'warning',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('points')
                    ->sortable(),
                Tables\Columns\TextColumn::make('order')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('quiz_id')
                    ->relationship('quiz', 'title')
                    ->label('Quiz'),
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'multiple_choice' => 'Multiple Choice',
                        'true_false' => 'True/False',
                        'short_answer' => 'Short Answer',
                    ]),
            ])
            ->actions([
                \Filament\Actions\EditAction::make(),
            ])
            ->bulkActions([
                \Filament\Actions\BulkActionGroup::make([
                    \Filament\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListQuestions::route('/'),
            'create' => Pages\CreateQuestion::route('/create'),
            'edit' => Pages\EditQuestion::route('/{record}/edit'),
        ];
    }
}

