<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\User;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name'),
                TextEntry::make('email')
                    ->label('Email address'),
                IconEntry::make('is_super_admin')
                    ->label('Super admin')
                    ->boolean(),
                IconEntry::make('is_ghost')
                    ->label('Ghost admin')
                    ->boolean()
                    ->visible(fn (): bool => auth()->user() instanceof User && auth()->user()->isGhost()),
                TextEntry::make('created_at')
                    ->dateTime(),
            ]);
    }
}
