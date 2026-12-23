<?php

namespace App\Filament\Resources\CmsPages\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CmsPageForm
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
                    ->helperText('Public page key, e.g. home, causes, projects, events, gallery.'),
                Select::make('template')
                    ->options([
                        'index' => 'Home default',
                        'about' => 'About',
                        'causes' => 'What We Do',
                        'projects' => 'Projects',
                        'event' => 'Events',
                        'gallery' => 'Gallery',
                        'team' => 'Our Team',
                        'blog-grid' => 'News',
                        'contact' => 'Contact',
                    ])
                    ->searchable()
                    ->helperText('Blade template used by the public route.'),
                Textarea::make('excerpt')
                    ->columnSpanFull(),
                TextInput::make('meta_title'),
                Textarea::make('meta_description')
                    ->columnSpanFull(),
                Toggle::make('is_published')
                    ->required()
                    ->default(true),
                DateTimePicker::make('published_at'),
            ]);
    }
}
