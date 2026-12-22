<?php

namespace App\Filament\Resources\EmailLists;

use App\Filament\Resources\EmailLists\Pages\CreateEmailList;
use App\Filament\Resources\EmailLists\Pages\EditEmailList;
use App\Filament\Resources\EmailLists\Pages\ListEmailLists;
use App\Filament\Resources\EmailLists\Pages\ViewEmailList;
use App\Filament\Resources\EmailLists\Schemas\EmailListForm;
use App\Filament\Resources\EmailLists\Schemas\EmailListInfolist;
use App\Filament\Resources\EmailLists\Tables\EmailListsTable;
use App\Models\EmailList;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class EmailListResource extends Resource
{
    protected static ?string $model = EmailList::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Communications';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return EmailListForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return EmailListInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EmailListsTable::configure($table);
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
            'index' => ListEmailLists::route('/'),
            'create' => CreateEmailList::route('/create'),
            'view' => ViewEmailList::route('/{record}'),
            'edit' => EditEmailList::route('/{record}/edit'),
        ];
    }
}
