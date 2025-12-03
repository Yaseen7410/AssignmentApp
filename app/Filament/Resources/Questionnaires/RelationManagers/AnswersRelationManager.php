<?php

namespace App\Filament\Resources\Questionnaires\RelationManagers;

use Filament\Resources\RelationManager;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Columns\TextColumn;

class AnswersRelationManager extends RelationManager
{
    protected static string $relationship = 'answers';

    public static function form($form)
    {
        return $form->schema([
            TextInput::make('selected_option_id')
                ->label('Selected Option ID')
                ->required(),

            Toggle::make('is_correct')
                ->label('Correct Option'),
        ]);
    }

    public static function table($table)
    {
        return $table->columns([
            TextColumn::make('id')->label('ID')->sortable(),
            TextColumn::make('selected_option_id')->label('Selected Option ID')->sortable(),
            TextColumn::make('is_correct')->label('Is Correct')->boolean()->sortable(),
        ]);
    }
}
