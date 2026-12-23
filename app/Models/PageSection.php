<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PageSection extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'content' => 'array',
            'is_visible' => 'boolean',
        ];
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(CmsPage::class, 'cms_page_id');
    }

    public function contentValue(string $key, mixed $default = null): mixed
    {
        return data_get($this->content ?? [], $key, $default);
    }

    public function imageUrl(string $fallback = 'images/thsin/logo.png'): string
    {
        return Media::url($this->image_path, $fallback);
    }

    public function linkUrl(string $fallback = '#'): string
    {
        $url = $this->button_url ?: $fallback;

        if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://') || str_starts_with($url, '#')) {
            return $url;
        }

        return url($url);
    }
}
