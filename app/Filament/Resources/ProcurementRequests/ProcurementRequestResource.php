<?php

namespace App\Filament\Resources\ProcurementRequests;

use App\Filament\Resources\ProcurementRequests\Pages\CreateProcurementRequest;
use App\Filament\Resources\ProcurementRequests\Pages\EditProcurementRequest;
use App\Filament\Resources\ProcurementRequests\Pages\ListProcurementRequests;
use App\Filament\Resources\ProcurementRequests\Pages\ViewProcurementRequest;
use App\Filament\Resources\ProcurementRequests\Schemas\ProcurementRequestForm;
use App\Filament\Resources\ProcurementRequests\Schemas\ProcurementRequestInfolist;
use App\Filament\Resources\ProcurementRequests\Tables\ProcurementRequestsTable;
use App\Models\ProcurementRequest;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ProcurementRequestResource extends Resource
{
    protected static ?string $model = ProcurementRequest::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return ProcurementRequestForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ProcurementRequestInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProcurementRequestsTable::configure($table);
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
            'index' => ListProcurementRequests::route('/'),
            'create' => CreateProcurementRequest::route('/create'),
            'view' => ViewProcurementRequest::route('/{record}'),
            'edit' => EditProcurementRequest::route('/{record}/edit'),
        ];
    }
}
