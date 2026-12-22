<?php

namespace App\Filament\Resources\EmailTags;

use App\Filament\Resources\EmailTags\Pages\CreateEmailTag;
use App\Filament\Resources\EmailTags\Pages\EditEmailTag;
use App\Filament\Resources\EmailTags\Pages\ListEmailTags;
use App\Filament\Resources\EmailTags\Pages\ViewEmailTag;
use App\Filament\Resources\EmailTags\Schemas\EmailTagForm;
use App\Filament\Resources\EmailTags\Schemas\EmailTagInfolist;
use App\Filament\Resources\EmailTags\Tables\EmailTagsTable;
use App\Models\EmailTag;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class EmailTagResource extends Resource
{
    protected static ?string $model = EmailTag::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Communications';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return EmailTagForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return EmailTagInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EmailTagsTable::configure($table);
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
            'index' => ListEmailTags::route('/'),
            'create' => CreateEmailTag::route('/create'),
            'view' => ViewEmailTag::route('/{record}'),
            'edit' => EditEmailTag::route('/{record}/edit'),
        ];
    }
}
