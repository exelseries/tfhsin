<?php

namespace App\Filament\Resources\EmailCampaignRecipients\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class EmailCampaignRecipientForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('email_campaign_id')
                    ->relationship('campaign', 'name')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->label('Campaign'),
                Select::make('email_subscriber_id')
                    ->relationship('subscriber', 'email')
                    ->searchable()
                    ->preload()
                    ->label('Subscriber'),
                TextInput::make('name'),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                Select::make('status')
                    ->options([
                        'queued' => 'Queued',
                        'sent' => 'Sent',
                        'opened' => 'Opened',
                        'clicked' => 'Clicked',
                        'unsubscribed' => 'Unsubscribed',
                        'failed' => 'Failed',
                    ])
                    ->required()
                    ->default('queued'),
                DateTimePicker::make('sent_at'),
                DateTimePicker::make('opened_at'),
                DateTimePicker::make('clicked_at'),
                Textarea::make('failure_reason')
                    ->columnSpanFull(),
            ]);
    }
}
