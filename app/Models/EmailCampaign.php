<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EmailCampaign extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'queued_at' => 'datetime',
            'sent_at' => 'datetime',
        ];
    }

    public function list(): BelongsTo
    {
        return $this->belongsTo(EmailList::class, 'email_list_id');
    }

    public function tag(): BelongsTo
    {
        return $this->belongsTo(EmailTag::class, 'email_tag_id');
    }

    public function recipients(): HasMany
    {
        return $this->hasMany(EmailCampaignRecipient::class);
    }

    public function imageUrl(): ?string
    {
        return $this->banner_image_path ? Media::url($this->banner_image_path, '') : null;
    }

    public function clickUrl(string $trackingToken): ?string
    {
        if (blank($this->button_url)) {
            return null;
        }

        return route('email-campaigns.click', [
            'token' => $trackingToken,
            'url' => base64_encode($this->button_url),
        ]);
    }
}
