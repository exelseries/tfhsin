<?php

namespace App\Filament\Resources\PublicDocuments\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PublicDocumentForm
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
                    ->helperText('Lowercase words separated by hyphens, e.g. thsin-profile-2026.')
                    ->maxLength(255),
                TextInput::make('category')
                    ->helperText('e.g. Profile, Annual Report, Policy')
                    ->maxLength(255),
                Textarea::make('description')
                    ->columnSpanFull(),
                FileUpload::make('file_path')
                    ->label('PDF File')
                    ->acceptedFileTypes(['application/pdf'])
                    ->directory('public-documents')
                    ->visibility('public')
                    ->helperText('Only upload external/public-facing documents. Internal reports must not be published here.'),
                Toggle::make('is_published')
                    ->label('Published on Website')
                    ->default(false),
                TextInput::make('sort_order')
                    ->label('Display Order')
                    ->numeric()
                    ->default(0),
                DateTimePicker::make('published_at'),
            ]);
    }
}
