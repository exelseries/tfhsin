<?php

namespace App\Filament\Resources\EmailTags\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EmailTagForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('slug')
                    ->required()
                    ->helperText('Short audience tag key, e.g. education-donor.'),
                TextInput::make('color')
                    ->helperText('Optional label color, e.g. #16a34a.'),
            ]);
    }
}
