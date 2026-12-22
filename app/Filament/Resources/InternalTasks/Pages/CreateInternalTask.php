<?php

namespace App\Filament\Resources\InternalTasks\Pages;

use App\Filament\Resources\InternalTasks\InternalTaskResource;
use Filament\Resources\Pages\CreateRecord;

class CreateInternalTask extends CreateRecord
{
    protected static string $resource = InternalTaskResource::class;
}
