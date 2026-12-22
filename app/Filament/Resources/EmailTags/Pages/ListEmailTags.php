<?php

namespace App\Filament\Resources\EmailTags\Pages;

use App\Filament\Resources\EmailTags\EmailTagResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListEmailTags extends ListRecords
{
    protected static string $resource = EmailTagResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
