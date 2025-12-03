<?php

namespace App\Filament\Resources\Questionnaires\RelationManagers;

use App\Filament\Resources\Questionnaires\QuestionnaireResource;
use Filament\Actions\CreateAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Checkbox;
use Filament\Resources\Form;


class QuestionsRelationManager extends RelationManager
{
    protected static string $relationship = 'questions';

    protected static ?string $relatedResource = QuestionnaireResource::class;

    public function table(Table $table): Table
    {
        return $table
            ->schema([
                TextInput::make('text')
                    ->label('Question Text')
                    ->required()
                    ->maxLength(255),

                Repeater::make('options')
                    ->label('Options')
                    ->relationship() // links to options relationship on Question model
                    ->schema([
                        TextInput::make('text')
                            ->label('Option Text')
                            ->required()
                            ->maxLength(255),
                        Checkbox::make('is_correct')
                            ->label('Is Correct Option'),
                    ])
                    ->minItems(1)
                    ->required(),
            ]);
    }
}
