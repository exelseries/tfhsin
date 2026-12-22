<?php

namespace App\Filament\Resources\StaffMembers\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class StaffMemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('employee_no'),
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email(),
                TextInput::make('phone')
                    ->tel(),
                TextInput::make('department'),
                TextInput::make('job_title'),
                TextInput::make('employment_type')
                    ->required()
                    ->default('full_time'),
                DatePicker::make('hire_date'),
                TextInput::make('status')
                    ->required()
                    ->default('active'),
                Textarea::make('emergency_contact')
                    ->columnSpanFull(),
                Textarea::make('documents')
                    ->columnSpanFull(),
            ]);
    }
}
