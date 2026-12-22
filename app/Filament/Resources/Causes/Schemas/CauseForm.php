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
                    ->required()
                    ->maxLength(255),
                TextInput::make('slug')
                    ->required()
                    ->helperText('Use lowercase words separated by hyphens, e.g. clean-water-project.'),
                Textarea::make('excerpt')
                    ->columnSpanFull(),
                Textarea::make('body')
                    ->columnSpanFull(),
                FileUpload::make('image_path')
                    ->image()
                    ->directory('causes')
                    ->visibility('public'),
                TextInput::make('goal_amount')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('raised_amount')
                    ->required()
                    ->numeric()
                    ->default(0),
                Select::make('currency')
                    ->options([
                        'NGN' => 'NGN - Nigerian Naira',
                        'USD' => 'USD - US Dollar',
                        'GBP' => 'GBP - British Pound',
                        'EUR' => 'EUR - Euro',
                    ])
                    ->required()
                    ->default('NGN'),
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
