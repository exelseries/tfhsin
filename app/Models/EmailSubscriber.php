<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class EmailSubscriber extends Model
{
    protected $guarded = [];

    protected static function booted(): void
    {
        static::creating(function (EmailSubscriber $subscriber): void {
            if (blank($subscriber->unsubscribe_token)) {
                $subscriber->unsubscribe_token = (string) Str::uuid();
            }

            if (blank($subscriber->subscribed_at)) {
                $subscriber->subscribed_at = now();
            }
        });
    }

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
            'subscribed_at' => 'datetime',
            'unsubscribed_at' => 'datetime',
        ];
    }

    public function lists(): BelongsToMany
    {
        return $this->belongsToMany(EmailList::class, 'email_list_subscriber')->withTimestamps();
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(EmailTag::class, 'email_subscriber_tag')->withTimestamps();
    }

    public function campaignRecipients(): HasMany
    {
        return $this->hasMany(EmailCampaignRecipient::class);
    }

    public function unsubscribe(): void
    {
        $this->forceFill([
            'status' => 'unsubscribed',
            'unsubscribed_at' => now(),
        ])->save();
    }
}
