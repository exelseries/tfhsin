<?php

namespace App\Models;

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
        ];
    }
}
