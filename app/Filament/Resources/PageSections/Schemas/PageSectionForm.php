<?php

namespace App\Filament\Resources\PageSections\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PageSectionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('cms_page_id')
                    ->relationship('page', 'title')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->label('Page'),
                TextInput::make('section_key')
                    ->required()
                    ->helperText('Stable template key, e.g. hero-slide-1 or page-header.'),
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Select::make('type')
                    ->options([
                        'hero' => 'Hero / slider',
                        'heading' => 'Section heading',
                        'content' => 'Content block',
                        'campaign' => 'Campaign / CTA',
                        'media' => 'Media block',
                        'stats' => 'Impact statistics',
                    ])
                    ->required()
                    ->default('content'),
                TextInput::make('heading'),
                TextInput::make('subheading'),
                Textarea::make('body')
                    ->columnSpanFull(),
                FileUpload::make('image_path')
                    ->image()
                    ->directory('page-sections')
                    ->visibility('public'),
                TextInput::make('button_label'),
                TextInput::make('button_url')
                    ->helperText('Use internal paths like /causes, #, or a full https:// link.'),
                KeyValue::make('content')
                    ->keyLabel('Field')
                    ->valueLabel('Value')
                    ->helperText('Optional extra fields used by some blocks, such as secondary_button_label, progress, goal, or stat_1_value.')
                    ->columnSpanFull(),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
                Toggle::make('is_visible')
                    ->required()
                    ->default(true),
            ]);
    }
}
