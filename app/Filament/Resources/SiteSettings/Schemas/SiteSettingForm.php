<?php

namespace App\Filament\Resources\SiteSettings\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class SiteSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('key')
                    ->required(),
                TextInput::make('label')
                    ->required(),
                Select::make('group')
                    ->options([
                        'general' => 'General',
                        'contact' => 'Contact',
                        'donation' => 'Donation',
                        'social' => 'Social',
                        'seo' => 'SEO',
                    ])
                    ->required()
                    ->default('general'),
                Select::make('type')
                    ->options([
                        'text' => 'Text',
                        'textarea' => 'Long Text',
                        'image' => 'Image Path',
                        'url' => 'URL',
                        'email' => 'Email',
                        'phone' => 'Phone',
                    ])
                    ->required()
                    ->default('text'),
                Textarea::make('value')
                    ->columnSpanFull(),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
                Toggle::make('is_public')
                    ->required(),
            ]);
    }
}
