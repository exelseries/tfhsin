<?php

namespace App\Filament\Resources\PageSections\Schemas;

use App\Support\Media;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class PageSectionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('page.title')
                    ->label('Page'),
                TextEntry::make('section_key'),
                TextEntry::make('name'),
                TextEntry::make('type'),
                TextEntry::make('heading')
                    ->placeholder('-'),
                TextEntry::make('subheading')
                    ->placeholder('-'),
                TextEntry::make('body')
                    ->placeholder('-')
                    ->columnSpanFull(),
                ImageEntry::make('image_path')
                    ->getStateUsing(fn ($record): ?string => Media::optionalUrl($record->image_path))
                    ->placeholder('-'),
                TextEntry::make('button_label')
                    ->placeholder('-'),
                TextEntry::make('button_url')
                    ->placeholder('-'),
                TextEntry::make('content')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('sort_order')
                    ->numeric(),
                IconEntry::make('is_visible')
                    ->boolean(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
