<?php

namespace App\Filament\Resources\NgoProjects\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class NgoProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Project Title')
                    ->required()
                    ->maxLength(255),
                TextInput::make('slug')
                    ->label('Web Address Slug')
                    ->required()
                    ->helperText('Lowercase words separated by hyphens, e.g. access-ovc-project.')
                    ->maxLength(255),
                Select::make('program_area')
                    ->label('Thematic Area')
                    ->options([
                        'Nutrition and Health' => 'Nutrition and Health',
                        'Gender-Based Violence (GBV) and Post-Violence Care' => 'Gender-Based Violence (GBV) and Post-Violence Care',
                        'Household Economic Strengthening (HES)' => 'Household Economic Strengthening (HES)',
                        'Schooled (Education Support)' => 'Schooled (Education Support)',
                        'Capacity Building, Systems Strengthening & Workforce Training' => 'Capacity Building, Systems Strengthening & Workforce Training',
                    ]),
                TextInput::make('funder')
                    ->label('Funder / Lead Partner')
                    ->maxLength(255),
                Textarea::make('partners')
                    ->label('Other Partners')
                    ->columnSpanFull(),
                TextInput::make('coverage')
                    ->label('Geographic Coverage')
                    ->helperText('e.g. Enugu State (Enugu North & South LGAs)')
                    ->maxLength(255),
                TextInput::make('period_label')
                    ->label('Period')
                    ->helperText('e.g. 2023–Present')
                    ->maxLength(255),
                Textarea::make('summary')
                    ->label('Short Summary (shown on cards)')
                    ->columnSpanFull(),
                Textarea::make('description')
                    ->label('Full Description')
                    ->columnSpanFull(),
                Textarea::make('achievements')
                    ->label('Key Achievements (one per line)')
                    ->formatStateUsing(fn ($state) => is_array($state) ? implode("\n", $state) : $state)
                    ->dehydrateStateUsing(fn ($state) => collect(explode("\n", (string) $state))->map(fn ($line) => trim($line))->filter()->values()->all())
                    ->columnSpanFull(),
                FileUpload::make('image_path')
                    ->label('Main Project Photo')
                    ->image()
                    ->directory('projects')
                    ->visibility('public'),
                Repeater::make('gallery')
                    ->label('Project Gallery Photos')
                    ->schema([
                        FileUpload::make('path')
                            ->label('Photo')
                            ->image()
                            ->directory('projects/gallery')
                            ->visibility('public')
                            ->required(),
                        TextInput::make('caption')
                            ->label('Caption')
                            ->maxLength(255),
                    ])
                    ->columnSpanFull(),
                Select::make('status')
                    ->options([
                        'active' => 'Active',
                        'completed' => 'Completed',
                        'planned' => 'Planned',
                    ])
                    ->required()
                    ->default('active'),
                Toggle::make('is_published')
                    ->label('Published on Website')
                    ->helperText('Only published projects appear on the public Projects page.')
                    ->default(false),
                TextInput::make('sort_order')
                    ->label('Display Order')
                    ->numeric()
                    ->default(0),
                DatePicker::make('start_date'),
                DatePicker::make('end_date'),
                TextInput::make('state')->label('State (internal)'),
                TextInput::make('lga')->label('LGA (internal)'),
                TextInput::make('manager_name')->label('Project Manager (internal)'),
                TextInput::make('budget_amount')
                    ->label('Budget Amount (internal — never published)')
                    ->numeric()
                    ->default(0),
            ]);
    }
}
