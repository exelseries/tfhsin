<?php

namespace App\Filament\Resources\NgoProjects;

use App\Filament\Resources\NgoProjects\Pages\CreateNgoProject;
use App\Filament\Resources\NgoProjects\Pages\EditNgoProject;
use App\Filament\Resources\NgoProjects\Pages\ListNgoProjects;
use App\Filament\Resources\NgoProjects\Pages\ViewNgoProject;
use App\Filament\Resources\NgoProjects\Schemas\NgoProjectForm;
use App\Filament\Resources\NgoProjects\Schemas\NgoProjectInfolist;
use App\Filament\Resources\NgoProjects\Tables\NgoProjectsTable;
use App\Models\NgoProject;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class NgoProjectResource extends Resource
{
    protected static ?string $model = NgoProject::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'Projects';

    protected static ?string $modelLabel = 'Project';

    protected static ?string $pluralModelLabel = 'Projects';

    protected static string|\UnitEnum|null $navigationGroup = 'Website';

    public static function form(Schema $schema): Schema
    {
        return NgoProjectForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return NgoProjectInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return NgoProjectsTable::configure($table);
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
            'index' => ListNgoProjects::route('/'),
            'create' => CreateNgoProject::route('/create'),
            'view' => ViewNgoProject::route('/{record}'),
            'edit' => EditNgoProject::route('/{record}/edit'),
        ];
    }
}
