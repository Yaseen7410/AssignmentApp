<?php

namespace App\Filament\Resources\Questionnaires\RelationManagers;

use App\Filament\Resources\Questionnaires\QuestionnaireResource;
use Filament\Actions\CreateAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;
use Filament\Resources\Form;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\DateTimeColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Toggle;

class AttemptsRelationManager extends RelationManager
{
    protected static string $relationship = 'attempts';

    protected static ?string $relatedResource = QuestionnaireResource::class;

    public function table(Table $table): Table
    {
        return $table
            ->schema([
                TextInput::make('name')
                    ->label('Attempt Name')
                    ->required()
                    ->maxLength(255),

                DateTimePicker::make('started_at')
                    ->label('Started At'),

                DateTimePicker::make('submitted_at')
                    ->label('Submitted At'),

                TextInput::make('score_cached')
                    ->label('Score')
                    ->numeric(),

                TextInput::make('wrong_count_cached')
                    ->label('Wrong Count')
                    ->numeric(),

                Toggle::make('passed')
                    ->label('Passed'),
            ]);
    }
}
