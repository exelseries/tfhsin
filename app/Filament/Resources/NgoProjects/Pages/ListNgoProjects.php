<?php

namespace App\Filament\Resources\NgoProjects\Pages;

use App\Filament\Resources\NgoProjects\NgoProjectResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListNgoProjects extends ListRecords
{
    protected static string $resource = NgoProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
