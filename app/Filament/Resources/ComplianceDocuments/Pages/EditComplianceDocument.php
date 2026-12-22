<?php

namespace App\Filament\Resources\ComplianceDocuments\Pages;

use App\Filament\Resources\ComplianceDocuments\ComplianceDocumentResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditComplianceDocument extends EditRecord
{
    protected static string $resource = ComplianceDocumentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
