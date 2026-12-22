<?php

namespace App\Filament\Resources\EmailCampaignRecipients;

use App\Filament\Resources\EmailCampaignRecipients\Pages\CreateEmailCampaignRecipient;
use App\Filament\Resources\EmailCampaignRecipients\Pages\EditEmailCampaignRecipient;
use App\Filament\Resources\EmailCampaignRecipients\Pages\ListEmailCampaignRecipients;
use App\Filament\Resources\EmailCampaignRecipients\Pages\ViewEmailCampaignRecipient;
use App\Filament\Resources\EmailCampaignRecipients\Schemas\EmailCampaignRecipientForm;
use App\Filament\Resources\EmailCampaignRecipients\Schemas\EmailCampaignRecipientInfolist;
use App\Filament\Resources\EmailCampaignRecipients\Tables\EmailCampaignRecipientsTable;
use App\Models\EmailCampaignRecipient;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class EmailCampaignRecipientResource extends Resource
{
    protected static ?string $model = EmailCampaignRecipient::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Communications';

    protected static ?int $navigationSort = 5;

    protected static ?string $navigationLabel = 'Campaign Reports';

    protected static ?string $recordTitleAttribute = 'email';

    public static function form(Schema $schema): Schema
    {
        return EmailCampaignRecipientForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return EmailCampaignRecipientInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EmailCampaignRecipientsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListEmailCampaignRecipients::route('/'),
            'create' => CreateEmailCampaignRecipient::route('/create'),
            'view' => ViewEmailCampaignRecipient::route('/{record}'),
            'edit' => EditEmailCampaignRecipient::route('/{record}/edit'),
        ];
    }
}
