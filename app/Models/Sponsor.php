<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Model;

class Sponsor extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function imageUrl(string $fallback = 'images/thsin/logo.png'): string
    {
        return Media::url($this->logo_path, $fallback);
    }
}
