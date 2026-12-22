<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Services\EmailCampaignService;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('email-campaigns:send-scheduled', function (EmailCampaignService $campaignService) {
    $queued = $campaignService->sendDueScheduledCampaigns();

    $this->info("Queued {$queued} campaign recipient emails.");
})->purpose('Queue due scheduled email campaigns');
