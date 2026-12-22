<?php

namespace App\Filament\Resources\NgoProjects\Pages;

use App\Filament\Resources\NgoProjects\NgoProjectResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewNgoProject extends ViewRecord
{
    protected static string $resource = NgoProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
