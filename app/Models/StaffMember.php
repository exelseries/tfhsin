<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffMember extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'hire_date' => 'date',
            'documents' => 'array',
        ];
    }
}
