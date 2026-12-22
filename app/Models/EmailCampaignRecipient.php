<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class EmailCampaignRecipient extends Model
{
    protected $guarded = [];

    protected static function booted(): void
    {
        static::creating(function (EmailCampaignRecipient $recipient): void {
            if (blank($recipient->tracking_token)) {
                $recipient->tracking_token = (string) Str::uuid();
            }
        });
    }

    protected function casts(): array
    {
        return [
            'sent_at' => 'datetime',
            'opened_at' => 'datetime',
            'clicked_at' => 'datetime',
        ];
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(EmailCampaign::class, 'email_campaign_id');
    }

    public function subscriber(): BelongsTo
    {
        return $this->belongsTo(EmailSubscriber::class, 'email_subscriber_id');
    }
}
