<?php

namespace App\Filament\Resources\EmailCampaignRecipients\Pages;

use App\Filament\Resources\EmailCampaignRecipients\EmailCampaignRecipientResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewEmailCampaignRecipient extends ViewRecord
{
    protected static string $resource = EmailCampaignRecipientResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
