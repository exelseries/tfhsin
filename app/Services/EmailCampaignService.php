<?php

namespace App\Services;

use App\Jobs\SendCampaignEmail;
use App\Mail\CampaignMessage;
use App\Models\EmailCampaign;
use App\Models\EmailCampaignRecipient;
use App\Models\EmailSubscriber;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class EmailCampaignService
{
    public function queueCampaign(EmailCampaign $campaign): int
    {
        $recipientIds = $this->prepareRecipients($campaign);

        if ($campaign->scheduled_at?->isFuture()) {
            $campaign->forceFill([
                'status' => 'scheduled',
                'total_recipients' => count($recipientIds),
            ])->save();

            return count($recipientIds);
        }

        $campaign->forceFill([
            'status' => 'sending',
            'queued_at' => now(),
            'total_recipients' => count($recipientIds),
            'total_sent' => 0,
            'total_opened' => 0,
            'total_clicked' => 0,
        ])->save();

        foreach ($recipientIds as $recipientId) {
            SendCampaignEmail::dispatch($recipientId);
        }

        return count($recipientIds);
    }

    public function sendDueScheduledCampaigns(): int
    {
        $count = 0;

        EmailCampaign::query()
            ->where('status', 'scheduled')
            ->whereNotNull('scheduled_at')
            ->where('scheduled_at', '<=', now())
            ->get()
            ->each(function (EmailCampaign $campaign) use (&$count): void {
                $count += $this->queueCampaign($campaign);
            });

        return $count;
    }

    public function sendRecipient(EmailCampaignRecipient $recipient): void
    {
        $recipient->loadMissing(['campaign', 'subscriber']);

        if ($recipient->status !== 'queued') {
            return;
        }

        if ($recipient->subscriber?->status !== 'subscribed') {
            $recipient->forceFill(['status' => 'unsubscribed'])->save();

            return;
        }

        try {
            Mail::to($recipient->email)->send(new CampaignMessage($recipient->campaign, $recipient));

            $recipient->forceFill([
                'status' => 'sent',
                'sent_at' => now(),
            ])->save();

            $recipient->campaign->increment('total_sent');
            $this->markCampaignSentIfFinished($recipient->campaign);
        } catch (\Throwable $exception) {
            $recipient->forceFill([
                'status' => 'failed',
                'failure_reason' => $exception->getMessage(),
            ])->save();
        }
    }

    public function sendTest(EmailCampaign $campaign, string $email): void
    {
        $recipient = new EmailCampaignRecipient([
            'name' => 'Test Recipient',
            'email' => $email,
            'status' => 'queued',
            'tracking_token' => 'preview-'.Str::uuid(),
        ]);
        $recipient->setRelation('campaign', $campaign);

        Mail::to($email)->send(new CampaignMessage($campaign, $recipient));
    }

    /**
     * @return array<int>
     */
    private function prepareRecipients(EmailCampaign $campaign): array
    {
        return $this->audienceQuery($campaign)
            ->get()
            ->map(function (EmailSubscriber $subscriber) use ($campaign): int {
                $recipient = EmailCampaignRecipient::query()->updateOrCreate(
                    [
                        'email_campaign_id' => $campaign->id,
                        'email_subscriber_id' => $subscriber->id,
                    ],
                    [
                        'name' => $subscriber->name,
                        'email' => $subscriber->email,
                        'status' => 'queued',
                        'tracking_token' => (string) Str::uuid(),
                        'sent_at' => null,
                        'opened_at' => null,
                        'clicked_at' => null,
                        'failure_reason' => null,
                    ]
                );

                return $recipient->id;
            })
            ->all();
    }

    private function audienceQuery(EmailCampaign $campaign): Builder
    {
        $query = EmailSubscriber::query()
            ->where('status', 'subscribed')
            ->orderBy('email');

        if ($campaign->audience_type === 'list' && $campaign->email_list_id) {
            $query->whereHas('lists', fn (Builder $listQuery) => $listQuery->whereKey($campaign->email_list_id));
        }

        if ($campaign->audience_type === 'tag' && $campaign->email_tag_id) {
            $query->whereHas('tags', fn (Builder $tagQuery) => $tagQuery->whereKey($campaign->email_tag_id));
        }

        return $query;
    }

    private function markCampaignSentIfFinished(EmailCampaign $campaign): void
    {
        $remaining = $campaign->recipients()
            ->whereIn('status', ['queued', 'sending'])
            ->exists();

        if (! $remaining) {
            $campaign->forceFill([
                'status' => 'sent',
                'sent_at' => now(),
            ])->save();
        }
    }
}
