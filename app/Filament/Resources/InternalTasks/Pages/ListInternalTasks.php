<?php

namespace App\Filament\Resources\InternalTasks\Pages;

use App\Filament\Resources\InternalTasks\InternalTaskResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListInternalTasks extends ListRecords
{
    protected static string $resource = InternalTaskResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
