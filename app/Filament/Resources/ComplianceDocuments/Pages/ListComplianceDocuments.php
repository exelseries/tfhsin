<?php

namespace App\Filament\Resources\ComplianceDocuments\Pages;

use App\Filament\Resources\ComplianceDocuments\ComplianceDocumentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListComplianceDocuments extends ListRecords
{
    protected static string $resource = ComplianceDocumentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
