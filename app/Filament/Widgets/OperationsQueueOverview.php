<?php

namespace App\Filament\Widgets;

use App\Models\ComplianceDocument;
use App\Models\ContactMessage;
use App\Models\InternalTask;
use App\Models\ProcurementRequest;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OperationsQueueOverview extends StatsOverviewWidget
{
    protected ?string $heading = 'Operations Queue';

    protected ?string $description = 'Work that needs back-office attention.';

    protected function getStats(): array
    {
        return [
            Stat::make('New Messages', ContactMessage::query()->where('status', 'new')->count())
                ->description('Public contact inbox')
                ->color('warning'),
            Stat::make('Open Tasks', InternalTask::query()->whereIn('status', ['todo', 'in_progress', 'open'])->count())
                ->description('HR and project task follow-ups')
                ->color('info'),
            Stat::make('Procurement Reviews', ProcurementRequest::query()->whereIn('status', ['pending_review', 'draft'])->count())
                ->description('Requests awaiting action')
                ->color('warning'),
            Stat::make('Compliance Reminders', ComplianceDocument::query()
                ->where('status', 'active')
                ->whereNotNull('reminder_date')
                ->whereDate('reminder_date', '<=', now()->addDays(60)->toDateString())
                ->count())
                ->description('Due in the next 60 days')
                ->color('danger'),
        ];
    }
}
