<?php

namespace App\Jobs;

use App\Models\EmailCampaignRecipient;
use App\Services\EmailCampaignService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendCampaignEmail implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public int $recipientId)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(EmailCampaignService $campaignService): void
    {
        $recipient = EmailCampaignRecipient::query()->find($this->recipientId);

        if ($recipient) {
            $campaignService->sendRecipient($recipient);
        }
    }
}
