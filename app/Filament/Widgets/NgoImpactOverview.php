<?php

namespace App\Filament\Widgets;

use App\Models\Beneficiary;
use App\Models\Cause;
use App\Models\Donation;
use App\Models\NgoProject;
use App\Models\Volunteer;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class NgoImpactOverview extends StatsOverviewWidget
{
    protected ?string $heading = 'NGO Impact Snapshot';

    protected ?string $description = 'Nigeria-focused program, donor, volunteer, and beneficiary indicators.';

    protected function getStats(): array
    {
        $confirmedDonationTotal = (float) Donation::query()
            ->where('status', 'confirmed')
            ->sum('amount');

        return [
            Stat::make('Active Causes', Cause::query()->where('status', 'active')->count())
                ->description('Published public campaigns')
                ->color('success'),
            Stat::make('Confirmed Donations', 'NGN '.number_format($confirmedDonationTotal))
                ->description(Donation::query()->where('status', 'confirmed')->count().' confirmed gifts')
                ->color('warning'),
            Stat::make('Active Projects', NgoProject::query()->where('status', 'active')->count())
                ->description('Program implementation records')
                ->color('info'),
            Stat::make('Approved Volunteers', Volunteer::query()->where('status', 'approved')->count())
                ->description('Ready for assignments')
                ->color('success'),
            Stat::make('Beneficiaries', Beneficiary::query()->where('status', 'active')->count())
                ->description('Active community records')
                ->color('primary'),
        ];
    }
}
