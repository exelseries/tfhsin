<?php

namespace App\Filament\Widgets;

use App\Models\EmailCampaign;
use App\Models\EmailCampaignRecipient;
use App\Models\EmailSubscriber;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CommunicationsOverview extends StatsOverviewWidget
{
    protected ?string $heading = 'Communications';

    protected ?string $description = 'Mini MailerLite campaign and subscriber health.';

    protected function getStats(): array
    {
        $totalRecipients = max(1, (int) EmailCampaign::query()->sum('total_recipients'));
        $opened = (int) EmailCampaign::query()->sum('total_opened');
        $clicked = (int) EmailCampaign::query()->sum('total_clicked');

        return [
            Stat::make('Subscribers', EmailSubscriber::query()->where('status', 'subscribed')->count())
                ->description('Active email audience')
                ->color('success'),
            Stat::make('Draft Campaigns', EmailCampaign::query()->where('status', 'draft')->count())
                ->description('Waiting for review')
                ->color('gray'),
            Stat::make('Queued Recipients', EmailCampaignRecipient::query()->where('status', 'queued')->count())
                ->description('Prepared for sending')
                ->color('warning'),
            Stat::make('Open Rate', round(($opened / $totalRecipients) * 100, 1).'%')
                ->description($opened.' opens tracked')
                ->color('info'),
            Stat::make('Click Rate', round(($clicked / $totalRecipients) * 100, 1).'%')
                ->description($clicked.' clicks tracked')
                ->color('primary'),
        ];
    }
}
