<?php

namespace App\Filament\Resources\ProcurementRequests\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ProcurementRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('reference'),
                TextInput::make('title')
                    ->required(),
                TextInput::make('vendor'),
                TextInput::make('requested_by'),
                TextInput::make('amount')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('currency')
                    ->required()
                    ->default('NGN'),
                TextInput::make('status')
                    ->required()
                    ->default('draft'),
                DatePicker::make('needed_by'),
                Textarea::make('notes')
                    ->columnSpanFull(),
            ]);
    }
}
