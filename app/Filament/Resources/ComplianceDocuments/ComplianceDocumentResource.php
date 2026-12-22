<?php

namespace App\Filament\Resources\ComplianceDocuments;

use App\Filament\Resources\ComplianceDocuments\Pages\CreateComplianceDocument;
use App\Filament\Resources\ComplianceDocuments\Pages\EditComplianceDocument;
use App\Filament\Resources\ComplianceDocuments\Pages\ListComplianceDocuments;
use App\Filament\Resources\ComplianceDocuments\Pages\ViewComplianceDocument;
use App\Filament\Resources\ComplianceDocuments\Schemas\ComplianceDocumentForm;
use App\Filament\Resources\ComplianceDocuments\Schemas\ComplianceDocumentInfolist;
use App\Filament\Resources\ComplianceDocuments\Tables\ComplianceDocumentsTable;
use App\Models\ComplianceDocument;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ComplianceDocumentResource extends Resource
{
    protected static ?string $model = ComplianceDocument::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return ComplianceDocumentForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ComplianceDocumentInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ComplianceDocumentsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListComplianceDocuments::route('/'),
            'create' => CreateComplianceDocument::route('/create'),
            'view' => ViewComplianceDocument::route('/{record}'),
            'edit' => EditComplianceDocument::route('/{record}/edit'),
        ];
    }
}
