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
                'site_name' => 'Twinning for Health Support Initiative Nigeria (THSIN)',
                'site_short_name' => 'THSIN',
                'site_registration' => 'RC 66993',
                'site_email' => 'info@tfhsin.org',
                'site_phone' => '+234 803 431 2049',
                'site_phone_2' => '+234 806 623 3694',
                'site_address' => '112 Ogui Road, Asata, Enugu State, Nigeria',
                'site_website' => 'tfhsin.org',
                'footer_summary' => 'Twinning for Health Support Initiative Nigeria (THSIN), RC 66993, strengthens health and social services for vulnerable children and their families across Nigeria.',
                'footer_campaigns_heading' => 'What We Do',
                'footer_contact_heading' => 'Head Office',
                'donate_button_label' => 'Partner With Us',
                'donate_button_url' => '/contact',
                'footer_link_1_label' => 'About Us',
                'footer_link_1_url' => '/about',
                'footer_link_2_label' => 'Projects',
                'footer_link_2_url' => '/projects',
                'footer_link_3_label' => 'Contact',
                'footer_link_3_url' => '/contact',
                'social_facebook_url' => '#',
                'social_twitter_url' => '#',
                'social_instagram_url' => '#',
                'social_pinterest_url' => '#',
                'social_linkedin_url' => '#',
                'impact_stat_1_icon' => 'ti-map-alt',
                'impact_stat_1_value' => '18',
                'impact_stat_1_label' => 'States Reached',
                'impact_stat_2_icon' => 'ti-user',
                'impact_stat_2_value' => '18580',
                'impact_stat_2_label' => 'Beneficiaries Served',
                'impact_stat_3_icon' => 'ti-medall',
                'impact_stat_3_value' => '3000',
                'impact_stat_3_label' => 'Frontline Workers Trained',
                'impact_stat_4_icon' => 'ti-id-badge',
                'impact_stat_4_value' => '5856',
                'impact_stat_4_label' => 'Birth Certificates Issued',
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
