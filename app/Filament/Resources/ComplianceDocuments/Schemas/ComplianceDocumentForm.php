<?php

namespace App\Filament\Resources\ComplianceDocuments\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ComplianceDocumentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                TextInput::make('regulator'),
                TextInput::make('document_type'),
                TextInput::make('reference_no'),
                DatePicker::make('issue_date'),
                DatePicker::make('expiry_date'),
                DatePicker::make('reminder_date'),
                TextInput::make('file_path'),
                TextInput::make('status')
                    ->required()
                    ->default('active'),
                Textarea::make('notes')
                    ->columnSpanFull(),
            ]);
    }
}
