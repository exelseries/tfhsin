<?php

namespace App\Filament\Resources\EmailCampaignRecipients\Pages;

use App\Filament\Resources\EmailCampaignRecipients\EmailCampaignRecipientResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditEmailCampaignRecipient extends EditRecord
{
    protected static string $resource = EmailCampaignRecipientResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
