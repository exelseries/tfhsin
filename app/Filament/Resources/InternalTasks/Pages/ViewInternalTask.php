<?php

namespace App\Filament\Resources\InternalTasks\Pages;

use App\Filament\Resources\InternalTasks\InternalTaskResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewInternalTask extends ViewRecord
{
    protected static string $resource = InternalTaskResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
