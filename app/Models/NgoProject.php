<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Model;

class NgoProject extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'budget_amount' => 'decimal:2',
            'start_date' => 'date',
            'end_date' => 'date',
            'achievements' => 'array',
            'gallery' => 'array',
            'is_published' => 'boolean',
        ];
    }

    public function imageUrl(string $fallback = 'images/thsin/logo.png'): string
    {
        return Media::url($this->image_path, $fallback);
    }

    /** @return array<int, array{path: string, caption: string}> */
    public function galleryItems(): array
    {
        return collect($this->gallery ?? [])
            ->map(fn ($item) => is_array($item)
                ? ['path' => (string) ($item['path'] ?? ''), 'caption' => (string) ($item['caption'] ?? '')]
                : ['path' => (string) $item, 'caption' => ''])
            ->filter(fn (array $item) => $item['path'] !== '')
            ->values()
            ->all();
    }
}
