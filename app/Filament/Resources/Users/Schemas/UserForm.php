<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\User;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                TextInput::make('password')
                    ->password()
                    ->revealable()
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->helperText('Leave blank when editing to keep the current password.')
                    ->dehydrateStateUsing(fn (?string $state): ?string => filled($state) ? Hash::make($state) : null)
                    ->dehydrated(fn (?string $state): bool => filled($state)),
                Toggle::make('is_super_admin')
                    ->label('Super admin')
                    ->helperText('Full privileges, including managing admin users.'),
                Toggle::make('is_ghost')
                    ->label('Ghost admin')
                    ->helperText('Full privileges, hidden from all non-ghost admins.')
                    ->visible(fn (): bool => auth()->user() instanceof User && auth()->user()->isGhost()),
            ]);
    }
}
