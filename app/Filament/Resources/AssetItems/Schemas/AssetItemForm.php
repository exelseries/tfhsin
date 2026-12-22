<?php

namespace App\Filament\Resources\AssetItems\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class AssetItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('staff_member_id')
                    ->numeric(),
                TextInput::make('asset_tag'),
                TextInput::make('name')
                    ->required(),
                TextInput::make('category'),
                TextInput::make('location'),
                DatePicker::make('purchase_date'),
                TextInput::make('value')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('status')
                    ->required()
                    ->default('in_use'),
                Textarea::make('notes')
                    ->columnSpanFull(),
            ]);
    }
}
