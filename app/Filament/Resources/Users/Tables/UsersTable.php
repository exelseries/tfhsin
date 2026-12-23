<?php

namespace App\Filament\Resources\Users\Tables;

use App\Models\User;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email address')
                    ->searchable(),
                IconColumn::make('is_super_admin')
                    ->label('Super admin')
                    ->boolean(),
                IconColumn::make('is_ghost')
                    ->label('Ghost')
                    ->boolean()
                    ->visible(fn (): bool => auth()->user() instanceof User && auth()->user()->isGhost()),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                // No bulk delete: protects self / last super admin / ghost
                // accounts from mass deletion. Delete is per-record only.
            ]);
    }
}
