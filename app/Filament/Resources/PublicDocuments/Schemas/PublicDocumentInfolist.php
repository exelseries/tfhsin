<?php

namespace App\Filament\Resources\PublicDocuments\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class PublicDocumentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('title'),
                TextEntry::make('category')->placeholder('-'),
                TextEntry::make('description')->placeholder('-')->columnSpanFull(),
                TextEntry::make('file_path')->placeholder('-'),
                IconEntry::make('is_published')->boolean(),
                TextEntry::make('published_at')->dateTime()->placeholder('-'),
            ]);
    }
}
