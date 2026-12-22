<?php

namespace App\Filament\Resources\EmailSubscribers\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EmailSubscriberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name'),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                TextInput::make('phone')
                    ->tel(),
                TextInput::make('state'),
                Select::make('source')
                    ->options([
                        'manual' => 'Manual entry',
                        'public_newsletter_form' => 'Website newsletter form',
                        'donor_import' => 'Donor import',
                        'volunteer_import' => 'Volunteer import',
                        'event_signup' => 'Event signup',
                    ])
                    ->required()
                    ->default('manual'),
                Select::make('status')
                    ->options([
                        'subscribed' => 'Subscribed',
                        'unsubscribed' => 'Unsubscribed',
                        'bounced' => 'Bounced',
                        'complained' => 'Complained',
                    ])
                    ->required()
                    ->default('subscribed'),
                Select::make('lists')
                    ->relationship('lists', 'name')
                    ->multiple()
                    ->preload()
                    ->searchable(),
                Select::make('tags')
                    ->relationship('tags', 'name')
                    ->multiple()
                    ->preload()
                    ->searchable(),
                KeyValue::make('metadata')
                    ->columnSpanFull(),
                DateTimePicker::make('subscribed_at'),
                DateTimePicker::make('unsubscribed_at'),
            ]);
    }
}
