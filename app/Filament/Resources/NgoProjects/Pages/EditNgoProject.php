<?php

namespace App\Filament\Resources\NgoProjects\Pages;

use App\Filament\Resources\NgoProjects\NgoProjectResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditNgoProject extends EditRecord
{
    protected static string $resource = NgoProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
