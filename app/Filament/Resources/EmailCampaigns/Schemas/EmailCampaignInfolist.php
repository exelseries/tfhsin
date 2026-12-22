<?php

namespace App\Filament\Resources\EmailCampaigns\Schemas;

use App\Support\Media;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class EmailCampaignInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name'),
                TextEntry::make('subject'),
                TextEntry::make('preview_text')
                    ->placeholder('-'),
                TextEntry::make('from_name'),
                TextEntry::make('from_email'),
                TextEntry::make('reply_to')
                    ->placeholder('-'),
                TextEntry::make('status'),
                TextEntry::make('audience_type'),
                TextEntry::make('email_list_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('email_tag_id')
                    ->numeric()
                    ->placeholder('-'),
                ImageEntry::make('banner_image_path')
                    ->getStateUsing(fn ($record): ?string => Media::optionalUrl($record->banner_image_path))
                    ->placeholder('-'),
                TextEntry::make('body')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('button_label')
                    ->placeholder('-'),
                TextEntry::make('button_url')
                    ->placeholder('-'),
                TextEntry::make('scheduled_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('queued_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('sent_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('total_recipients')
                    ->numeric(),
                TextEntry::make('total_sent')
                    ->numeric(),
                TextEntry::make('total_opened')
                    ->numeric(),
                TextEntry::make('total_clicked')
                    ->numeric(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
