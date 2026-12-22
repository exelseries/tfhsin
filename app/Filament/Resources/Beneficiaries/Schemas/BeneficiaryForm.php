<?php

namespace App\Filament\Resources\Beneficiaries\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class BeneficiaryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('code'),
                TextInput::make('name')
                    ->required(),
                TextInput::make('gender'),
                DatePicker::make('date_of_birth'),
                TextInput::make('phone')
                    ->tel(),
                TextInput::make('state'),
                TextInput::make('lga'),
                TextInput::make('community'),
                Textarea::make('needs_assessment')
                    ->columnSpanFull(),
                Toggle::make('consent_given')
                    ->required(),
                TextInput::make('status')
                    ->required()
                    ->default('active'),
            ]);
    }
}
