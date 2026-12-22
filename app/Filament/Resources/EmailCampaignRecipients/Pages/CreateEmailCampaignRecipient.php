<?php

namespace App\Filament\Resources\EmailCampaignRecipients\Pages;

use App\Filament\Resources\EmailCampaignRecipients\EmailCampaignRecipientResource;
use Filament\Resources\Pages\CreateRecord;

class CreateEmailCampaignRecipient extends CreateRecord
{
    protected static string $resource = EmailCampaignRecipientResource::class;
}
