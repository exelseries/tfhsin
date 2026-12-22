<?php

namespace App\Filament\Resources\EmailLists\Pages;

use App\Filament\Resources\EmailLists\EmailListResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewEmailList extends ViewRecord
{
    protected static string $resource = EmailListResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
