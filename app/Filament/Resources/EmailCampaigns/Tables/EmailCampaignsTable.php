<?php

namespace App\Filament\Resources\EmailCampaigns\Tables;

use App\Models\EmailCampaign;
use App\Services\EmailCampaignService;
use App\Support\Media;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class EmailCampaignsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('subject')
                    ->searchable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'gray',
                        'scheduled' => 'warning',
                        'sending' => 'info',
                        'sent' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    })
                    ->searchable(),
                TextColumn::make('audience_type')
                    ->badge()
                    ->searchable(),
                TextColumn::make('list.name')
                    ->label('List')
                    ->toggleable(),
                TextColumn::make('tag.name')
                    ->label('Tag')
                    ->toggleable(),
                ImageColumn::make('banner_image_path')
                    ->getStateUsing(fn ($record): ?string => Media::optionalUrl($record->banner_image_path)),
                TextColumn::make('scheduled_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('queued_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('sent_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('total_recipients')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('total_sent')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('total_opened')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('total_clicked')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'scheduled' => 'Scheduled',
                        'sending' => 'Sending',
                        'sent' => 'Sent',
                        'cancelled' => 'Cancelled',
                    ]),
            ])
            ->recordActions([
                Action::make('queue')
                    ->label('Queue / Send')
                    ->requiresConfirmation()
                    ->visible(fn (EmailCampaign $record): bool => in_array($record->status, ['draft', 'scheduled', 'cancelled'], true))
                    ->action(function (EmailCampaign $record): void {
                        $count = app(EmailCampaignService::class)->queueCampaign($record);

                        Notification::make()
                            ->title("Campaign prepared for {$count} recipient(s).")
                            ->success()
                            ->send();
                    }),
                Action::make('sendTest')
                    ->label('Send test')
                    ->schema([
                        TextInput::make('email')
                            ->label('Test email')
                            ->email()
                            ->required(),
                    ])
                    ->action(function (array $data, EmailCampaign $record): void {
                        app(EmailCampaignService::class)->sendTest($record, $data['email']);

                        Notification::make()
                            ->title('Test email sent.')
                            ->success()
                            ->send();
                    }),
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
