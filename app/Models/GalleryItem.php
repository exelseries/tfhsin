<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Model;

class GalleryItem extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'is_visible' => 'boolean',
        ];
    }

    public function imageUrl(string $fallback = 'images/thsin/logo.png'): string
    {
        return Media::url($this->image_path, $fallback);
    }
}
