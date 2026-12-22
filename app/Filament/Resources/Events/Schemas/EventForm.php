<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                TextInput::make('slug')
                    ->required()
                    ->helperText('Public URL slug for the event.'),
                Textarea::make('description')
                    ->columnSpanFull(),
                TextInput::make('venue'),
                TextInput::make('state'),
                TextInput::make('lga'),
                DateTimePicker::make('starts_at'),
                DateTimePicker::make('ends_at'),
                FileUpload::make('image_path')
                    ->image()
                    ->directory('events')
                    ->visibility('public'),
                Toggle::make('is_published')
                    ->required()
                    ->default(true),
            ]);
    }
}
