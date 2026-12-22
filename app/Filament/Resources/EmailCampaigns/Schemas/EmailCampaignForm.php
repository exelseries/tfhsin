<?php

namespace App\Filament\Resources\EmailCampaigns\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EmailCampaignForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('subject')
                    ->required()
                    ->maxLength(255),
                TextInput::make('preview_text')
                    ->helperText('Short inbox preview text shown by many email clients.'),
                TextInput::make('from_name')
                    ->required()
                    ->default('X-NGO Foundation'),
                TextInput::make('from_email')
                    ->email()
                    ->required()
                    ->default('info@xngo.org.ng'),
                TextInput::make('reply_to')
                    ->email(),
                Select::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'scheduled' => 'Scheduled',
                        'sending' => 'Sending',
                        'sent' => 'Sent',
                        'cancelled' => 'Cancelled',
                    ])
                    ->required()
                    ->default('draft'),
                Select::make('audience_type')
                    ->options([
                        'all' => 'All subscribed contacts',
                        'list' => 'A specific email list',
                        'tag' => 'A tagged segment',
                    ])
                    ->required()
                    ->default('all'),
                Select::make('email_list_id')
                    ->relationship('list', 'name')
                    ->searchable()
                    ->preload()
                    ->label('Target list'),
                Select::make('email_tag_id')
                    ->relationship('tag', 'name')
                    ->searchable()
                    ->preload()
                    ->label('Target tag'),
                FileUpload::make('banner_image_path')
                    ->image()
                    ->directory('email-campaigns')
                    ->visibility('public'),
                RichEditor::make('body')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('button_label'),
                TextInput::make('button_url')
                    ->helperText('Use an internal path like /causes or a full https:// URL.'),
                DateTimePicker::make('scheduled_at')
                    ->helperText('Leave blank to send as soon as you queue the campaign.'),
            ]);
    }
}
