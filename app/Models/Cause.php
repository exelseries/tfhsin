<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Model;

class Cause extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'goal_amount' => 'decimal:2',
            'raised_amount' => 'decimal:2',
            'is_featured' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function imageUrl(string $fallback = 'images/thsin/logo.png'): string
    {
        return Media::url($this->image_path, $fallback);
    }
}
