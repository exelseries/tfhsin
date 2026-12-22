<?php

namespace App\Filament\Resources\Causes;

use App\Filament\Resources\Causes\Pages\CreateCause;
use App\Filament\Resources\Causes\Pages\EditCause;
use App\Filament\Resources\Causes\Pages\ListCauses;
use App\Filament\Resources\Causes\Pages\ViewCause;
use App\Filament\Resources\Causes\Schemas\CauseForm;
use App\Filament\Resources\Causes\Schemas\CauseInfolist;
use App\Filament\Resources\Causes\Tables\CausesTable;
use App\Models\Cause;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CauseResource extends Resource
{
    protected static ?string $model = Cause::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'Thematic Areas (What We Do)';

    protected static ?string $modelLabel = 'Thematic Area';

    protected static ?string $pluralModelLabel = 'Thematic Areas';

    protected static string|\UnitEnum|null $navigationGroup = 'Website';

    public static function form(Schema $schema): Schema
    {
        return CauseForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CauseInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CausesTable::configure($table);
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
            'index' => ListCauses::route('/'),
            'create' => CreateCause::route('/create'),
            'view' => ViewCause::route('/{record}'),
            'edit' => EditCause::route('/{record}/edit'),
        ];
    }
}
