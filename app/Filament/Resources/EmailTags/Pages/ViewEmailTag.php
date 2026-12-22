<?php

namespace App\Filament\Resources\EmailTags\Pages;

use App\Filament\Resources\EmailTags\EmailTagResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewEmailTag extends ViewRecord
{
    protected static string $resource = EmailTagResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
