<?php

namespace App\Filament\Resources\EmailTags\Pages;

use App\Filament\Resources\EmailTags\EmailTagResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditEmailTag extends EditRecord
{
    protected static string $resource = EmailTagResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
