<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function getFormSchema(): array
    {
        return [
            TextInput::make('name')
                ->required()
                ->label('Name'),

            TextInput::make('email')
                ->required()
                ->email()
                ->label('Email address')
                ->unique('users', 'email')
                ->reactive(),

            TextInput::make('password')
                ->password()
                ->required()
                ->label('Password'),

            Select::make('role')
                ->label('Role')
                ->options([
                    'admin' => 'Admin',
                    'editor' => 'Editor',
                    'user' => 'User',
                ])
                ->required()
                ->default('user')
                ->disabled(fn() => Auth::user()?->role !== 'admin')
                ->visible(fn() => Auth::user()?->role === 'admin'),
        ];
    }

    protected function handleRecordCreation(array $data): \App\Models\User
    {
        try {
            $data['password'] = bcrypt($data['password']);
            return parent::handleRecordCreation($data);
        } catch (\Exception $e) {
            Notification::make()
                ->title('Error updating user')
                ->body($e->getMessage())
                ->danger()
                ->send();


            throw $e;
        }
    }
}
