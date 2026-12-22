<?php

namespace App\Filament\Resources\Donations\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class DonationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('donor_id')
                    ->numeric(),
                TextInput::make('cause_id')
                    ->numeric(),
                TextInput::make('amount')
                    ->required()
                    ->numeric(),
                TextInput::make('currency')
                    ->required()
                    ->default('NGN'),
                TextInput::make('channel')
                    ->required()
                    ->default('bank_transfer'),
                TextInput::make('status')
                    ->required()
                    ->default('pending'),
                TextInput::make('reference'),
                DateTimePicker::make('donated_at'),
                Textarea::make('metadata')
                    ->columnSpanFull(),
            ]);
    }
}
