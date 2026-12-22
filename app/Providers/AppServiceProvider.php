<?php

namespace App\Providers;

use App\Models\Cause;
use App\Models\NavigationItem;
use App\Models\SiteSetting;
use App\Models\Sponsor;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('site.*', function ($view): void {
            $settings = [
                'site_name' => config('app.name', 'X-NGO'),
                'site_email' => 'info@xngo.org.ng',
                'site_phone' => '+234 803 000 1200',
                'site_address' => 'Plot 18, Community Impact Close, Abuja, Nigeria',
                'donation_bank' => 'X-NGO Foundation | 0123456789 | Demo Bank',
                'site_website' => 'xngo.org.ng',
                'footer_summary' => 'X-NGO Foundation mobilizes volunteers, donors, and partners to deliver accountable education, health, livelihood, and community support programs across Nigeria.',
                'footer_campaigns_heading' => 'Recent Campaigns',
                'footer_contact_heading' => 'X-NGO Location',
                'donate_button_label' => 'Donate Now',
                'donate_button_url' => '/causes',
                'footer_link_1_label' => 'Privacy',
                'footer_link_1_url' => '/privacy',
                'footer_link_2_label' => 'Terms',
                'footer_link_2_url' => '/terms',
                'footer_link_3_label' => 'Report Problem',
                'footer_link_3_url' => '/contact',
                'social_facebook_url' => '#',
                'social_twitter_url' => '#',
                'social_instagram_url' => '#',
                'social_pinterest_url' => '#',
                'social_linkedin_url' => '#',
                'impact_stat_1_icon' => 'ti-money',
                'impact_stat_1_value' => '85389',
                'impact_stat_1_label' => 'Money Donated',
                'impact_stat_2_icon' => 'ti-face-smile',
                'impact_stat_2_value' => '10693',
                'impact_stat_2_label' => 'Volunteers Mobilized',
                'impact_stat_3_icon' => 'ti-user',
                'impact_stat_3_value' => '50177',
                'impact_stat_3_label' => 'People Impacted',
                'impact_stat_4_icon' => 'ti-comments',
                'impact_stat_4_value' => '669',
                'impact_stat_4_label' => 'Positive Feedbacks',
            ];

            $navigationItems = collect();
            $footerCauses = collect();
            $sponsors = collect();

            try {
                if (Schema::hasTable('site_settings')) {
                    $settings = array_replace(
                        $settings,
                        SiteSetting::query()
                            ->where('is_public', true)
                            ->pluck('value', 'key')
                            ->filter(fn ($value) => filled($value))
                            ->all()
                    );
                }

                if (Schema::hasTable('navigation_items')) {
                    $navigationItems = NavigationItem::query()
                        ->with(['children' => fn ($query) => $query
                            ->where('is_active', true)
                            ->orderBy('sort_order')])
                        ->whereNull('parent_id')
                        ->where('is_active', true)
                        ->orderBy('sort_order')
                        ->get();
                }

                if (Schema::hasTable('causes')) {
                    $footerCauses = Cause::query()
                        ->where('status', 'active')
                        ->latest('published_at')
                        ->take(4)
                        ->get();
                }

                if (Schema::hasTable('sponsors')) {
                    $sponsors = Sponsor::query()
                        ->where('is_active', true)
                        ->orderBy('sort_order')
                        ->get();
                }
            } catch (Throwable) {
                // Keep public pages renderable while the database is being prepared.
            }

            $socialLinks = [
                ['label' => 'Facebook', 'icon' => 'facebook', 'url' => $settings['social_facebook_url'] ?? '#'],
                ['label' => 'Twitter', 'icon' => 'twitter', 'url' => $settings['social_twitter_url'] ?? '#'],
                ['label' => 'Instagram', 'icon' => 'instagram', 'url' => $settings['social_instagram_url'] ?? '#'],
                ['label' => 'Pinterest', 'icon' => 'pinterest', 'url' => $settings['social_pinterest_url'] ?? '#'],
                ['label' => 'LinkedIn', 'icon' => 'linkedin', 'url' => $settings['social_linkedin_url'] ?? '#'],
            ];

            $impactStats = collect(range(1, 4))
                ->map(fn (int $index): array => [
                    'icon' => $settings["impact_stat_{$index}_icon"] ?? 'ti-user',
                    'value' => $settings["impact_stat_{$index}_value"] ?? '0',
                    'label' => $settings["impact_stat_{$index}_label"] ?? 'Impact Metric',
                ])
                ->all();

            $view->with([
                'site' => $settings,
                'primaryNavigation' => $navigationItems,
                'footerCauses' => $footerCauses,
                'sponsors' => $sponsors,
                'socialLinks' => $socialLinks,
                'impactStats' => $impactStats,
            ]);
        });
    }
}
