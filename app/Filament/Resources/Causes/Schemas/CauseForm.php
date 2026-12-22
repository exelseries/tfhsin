<?php

namespace App\Filament\Resources\Causes\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CauseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Thematic Area Title')
                    ->required()
                    ->maxLength(255),
                TextInput::make('slug')
                    ->required()
                    ->helperText('Use lowercase words separated by hyphens, e.g. nutrition-and-health.'),
                Textarea::make('excerpt')
                    ->columnSpanFull(),
                Textarea::make('body')
                    ->label('Full Description & Key Interventions')
                    ->columnSpanFull(),
                FileUpload::make('image_path')
                    ->image()
                    ->directory('causes')
                    ->visibility('public'),
                Select::make('status')
                    ->options([
                        'active' => 'Active',
                        'draft' => 'Draft',
                        'completed' => 'Completed',
                        'paused' => 'Paused',
                    ])
                    ->required()
                    ->default('active'),
                Toggle::make('is_featured')
                    ->required(),
                DateTimePicker::make('published_at'),
            ]);
    }
}
