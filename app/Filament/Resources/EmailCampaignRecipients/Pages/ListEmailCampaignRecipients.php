<?php

namespace App\Filament\Resources\EmailCampaignRecipients\Pages;

use App\Filament\Resources\EmailCampaignRecipients\EmailCampaignRecipientResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListEmailCampaignRecipients extends ListRecords
{
    protected static string $resource = EmailCampaignRecipientResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
