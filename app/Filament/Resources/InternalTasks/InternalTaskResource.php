<?php

namespace App\Filament\Resources\InternalTasks;

use App\Filament\Resources\InternalTasks\Pages\CreateInternalTask;
use App\Filament\Resources\InternalTasks\Pages\EditInternalTask;
use App\Filament\Resources\InternalTasks\Pages\ListInternalTasks;
use App\Filament\Resources\InternalTasks\Pages\ViewInternalTask;
use App\Filament\Resources\InternalTasks\Schemas\InternalTaskForm;
use App\Filament\Resources\InternalTasks\Schemas\InternalTaskInfolist;
use App\Filament\Resources\InternalTasks\Tables\InternalTasksTable;
use App\Models\InternalTask;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class InternalTaskResource extends Resource
{
    protected static ?string $model = InternalTask::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return InternalTaskForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return InternalTaskInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return InternalTasksTable::configure($table);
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
            'index' => ListInternalTasks::route('/'),
            'create' => CreateInternalTask::route('/create'),
            'view' => ViewInternalTask::route('/{record}'),
            'edit' => EditInternalTask::route('/{record}/edit'),
        ];
    }
}
