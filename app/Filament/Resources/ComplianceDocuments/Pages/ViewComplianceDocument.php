<?php

namespace App\Filament\Resources\ComplianceDocuments\Pages;

use App\Filament\Resources\ComplianceDocuments\ComplianceDocumentResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewComplianceDocument extends ViewRecord
{
    protected static string $resource = ComplianceDocumentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
