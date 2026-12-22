<?php

namespace Database\Seeders;

use App\Models\AssetItem;
use App\Models\Beneficiary;
use App\Models\BlogPost;
use App\Models\Cause;
use App\Models\CmsPage;
use App\Models\ComplianceDocument;
use App\Models\Donation;
use App\Models\Donor;
use App\Models\EmailCampaign;
use App\Models\EmailList;
use App\Models\EmailSubscriber;
use App\Models\EmailTag;
use App\Models\Event;
use App\Models\GalleryItem;
use App\Models\InternalTask;
use App\Models\NavigationItem;
use App\Models\NgoProject;
use App\Models\PageSection;
use App\Models\ProcurementRequest;
use App\Models\ProjectMilestone;
use App\Models\SiteSetting;
use App\Models\Sponsor;
use App\Models\StaffMember;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\Volunteer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class NgoDemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@xngo.test'],
            ['name' => 'X-NGO Admin', 'password' => Hash::make('Password123!')]
        );

        $settings = [
            ['key' => 'site_name', 'label' => 'Site Name', 'value' => 'X-NGO Foundation'],
            ['key' => 'site_email', 'label' => 'Public Email', 'value' => 'info@xngo.org.ng'],
            ['key' => 'site_phone', 'label' => 'Public Phone', 'value' => '+234 803 000 1200'],
            ['key' => 'site_address', 'label' => 'Office Address', 'value' => 'Plot 18, Community Impact Close, Abuja, Nigeria'],
            ['key' => 'donation_bank', 'label' => 'Donation Bank Details', 'value' => 'X-NGO Foundation | 0123456789 | Demo Bank'],
            ['key' => 'site_website', 'label' => 'Public Website', 'value' => 'xngo.org.ng', 'group' => 'contact', 'type' => 'url'],
            ['key' => 'footer_summary', 'label' => 'Footer Summary', 'value' => 'X-NGO Foundation mobilizes volunteers, donors, and partners to deliver accountable education, health, livelihood, and community support programs across Nigeria.', 'group' => 'general', 'type' => 'textarea'],
            ['key' => 'footer_campaigns_heading', 'label' => 'Footer Campaigns Heading', 'value' => 'Recent Campaigns'],
            ['key' => 'footer_contact_heading', 'label' => 'Footer Contact Heading', 'value' => 'X-NGO Location'],
            ['key' => 'donate_button_label', 'label' => 'Donate Button Label', 'value' => 'Donate Now'],
            ['key' => 'donate_button_url', 'label' => 'Donate Button URL', 'value' => '/causes', 'type' => 'url'],
            ['key' => 'footer_link_1_label', 'label' => 'Footer Link 1 Label', 'value' => 'Privacy'],
            ['key' => 'footer_link_1_url', 'label' => 'Footer Link 1 URL', 'value' => '/privacy', 'type' => 'url'],
            ['key' => 'footer_link_2_label', 'label' => 'Footer Link 2 Label', 'value' => 'Terms'],
            ['key' => 'footer_link_2_url', 'label' => 'Footer Link 2 URL', 'value' => '/terms', 'type' => 'url'],
            ['key' => 'footer_link_3_label', 'label' => 'Footer Link 3 Label', 'value' => 'Report Problem'],
            ['key' => 'footer_link_3_url', 'label' => 'Footer Link 3 URL', 'value' => '/contact', 'type' => 'url'],
            ['key' => 'social_facebook_url', 'label' => 'Facebook URL', 'value' => '#', 'group' => 'social', 'type' => 'url'],
            ['key' => 'social_twitter_url', 'label' => 'Twitter URL', 'value' => '#', 'group' => 'social', 'type' => 'url'],
            ['key' => 'social_instagram_url', 'label' => 'Instagram URL', 'value' => '#', 'group' => 'social', 'type' => 'url'],
            ['key' => 'social_pinterest_url', 'label' => 'Pinterest URL', 'value' => '#', 'group' => 'social', 'type' => 'url'],
            ['key' => 'social_linkedin_url', 'label' => 'LinkedIn URL', 'value' => '#', 'group' => 'social', 'type' => 'url'],
            ['key' => 'impact_stat_1_icon', 'label' => 'Impact Stat 1 Icon', 'value' => 'ti-money'],
            ['key' => 'impact_stat_1_value', 'label' => 'Impact Stat 1 Value', 'value' => '85389'],
            ['key' => 'impact_stat_1_label', 'label' => 'Impact Stat 1 Label', 'value' => 'Money Donated'],
            ['key' => 'impact_stat_2_icon', 'label' => 'Impact Stat 2 Icon', 'value' => 'ti-face-smile'],
            ['key' => 'impact_stat_2_value', 'label' => 'Impact Stat 2 Value', 'value' => '10693'],
            ['key' => 'impact_stat_2_label', 'label' => 'Impact Stat 2 Label', 'value' => 'Volunteers Mobilized'],
            ['key' => 'impact_stat_3_icon', 'label' => 'Impact Stat 3 Icon', 'value' => 'ti-user'],
            ['key' => 'impact_stat_3_value', 'label' => 'Impact Stat 3 Value', 'value' => '50177'],
            ['key' => 'impact_stat_3_label', 'label' => 'Impact Stat 3 Label', 'value' => 'People Impacted'],
            ['key' => 'impact_stat_4_icon', 'label' => 'Impact Stat 4 Icon', 'value' => 'ti-comments'],
            ['key' => 'impact_stat_4_value', 'label' => 'Impact Stat 4 Value', 'value' => '669'],
            ['key' => 'impact_stat_4_label', 'label' => 'Impact Stat 4 Label', 'value' => 'Positive Feedbacks'],
        ];

        foreach ($settings as $index => $setting) {
            SiteSetting::query()->updateOrCreate(
                ['key' => $setting['key']],
                $setting + ['group' => 'general', 'type' => 'text', 'sort_order' => $index + 1, 'is_public' => true]
            );
        }

        $newsletterList = EmailList::query()->updateOrCreate(
            ['slug' => 'newsletter'],
            ['name' => 'Newsletter', 'description' => 'General X-NGO public updates.', 'is_active' => true]
        );
        $donorList = EmailList::query()->updateOrCreate(
            ['slug' => 'donor-updates'],
            ['name' => 'Donor Updates', 'description' => 'Donation appeals, reports, and appreciation emails.', 'is_active' => true]
        );
        $volunteerList = EmailList::query()->updateOrCreate(
            ['slug' => 'volunteer-callups'],
            ['name' => 'Volunteer Call-ups', 'description' => 'Volunteer invitations and field coordination updates.', 'is_active' => true]
        );

        $educationTag = EmailTag::query()->updateOrCreate(
            ['slug' => 'education-donor'],
            ['name' => 'Education Donor', 'color' => '#2563eb']
        );
        $healthTag = EmailTag::query()->updateOrCreate(
            ['slug' => 'health-volunteer'],
            ['name' => 'Health Volunteer', 'color' => '#16a34a']
        );
        $lagosTag = EmailTag::query()->updateOrCreate(
            ['slug' => 'lagos'],
            ['name' => 'Lagos', 'color' => '#f59e0b']
        );

        $subscriberRows = [
            ['name' => 'Adaeze Okonkwo', 'email' => 'adaeze@example.com', 'phone' => '+234 803 100 0001', 'state' => 'Lagos', 'lists' => [$newsletterList->id, $donorList->id], 'tags' => [$educationTag->id, $lagosTag->id]],
            ['name' => 'Musa Abdullahi', 'email' => 'musa@example.com', 'phone' => '+234 803 100 0002', 'state' => 'FCT', 'lists' => [$newsletterList->id, $volunteerList->id], 'tags' => [$healthTag->id]],
            ['name' => 'Blessing Udo', 'email' => 'blessing@example.com', 'phone' => '+234 803 100 0003', 'state' => 'Rivers', 'lists' => [$newsletterList->id], 'tags' => [$educationTag->id]],
            ['name' => 'Tunde Bakare', 'email' => 'tunde@example.com', 'phone' => '+234 803 100 0004', 'state' => 'Lagos', 'lists' => [$newsletterList->id, $volunteerList->id], 'tags' => [$lagosTag->id]],
        ];

        foreach ($subscriberRows as $subscriberRow) {
            $lists = $subscriberRow['lists'];
            $tags = $subscriberRow['tags'];
            unset($subscriberRow['lists'], $subscriberRow['tags']);

            $subscriber = EmailSubscriber::query()->updateOrCreate(
                ['email' => $subscriberRow['email']],
                $subscriberRow + [
                    'source' => 'demo_seed',
                    'status' => 'subscribed',
                    'unsubscribe_token' => (string) Str::uuid(),
                    'subscribed_at' => now(),
                ]
            );
            $subscriber->lists()->syncWithoutDetaching($lists);
            $subscriber->tags()->syncWithoutDetaching($tags);
        }

        EmailCampaign::query()->updateOrCreate(
            ['name' => 'July Community Impact Newsletter'],
            [
                'subject' => 'See how X-NGO is supporting communities this month',
                'preview_text' => 'Education kits, health outreach, and volunteer opportunities across Nigeria.',
                'from_name' => 'X-NGO Foundation',
                'from_email' => 'info@xngo.org.ng',
                'reply_to' => 'info@xngo.org.ng',
                'status' => 'draft',
                'audience_type' => 'list',
                'email_list_id' => $newsletterList->id,
                'email_tag_id' => null,
                'banner_image_path' => 'assets/demo-images/hero/hero-school-kits.webp',
                'body' => '<p>Dear friend,</p><p>This month, X-NGO is supporting pupils with learning kits, helping primary health centres with clean water access, and preparing new volunteers for field activities.</p><p>Your support keeps these interventions organized, transparent, and accountable.</p>',
                'button_label' => 'Support a Cause',
                'button_url' => '/causes',
            ]
        );

        NavigationItem::query()->delete();

        $navItems = [
            [
                'label' => 'Home',
                'url' => '/',
                'sort_order' => 1,
                'children' => [
                    ['label' => 'Home Default', 'url' => '/', 'sort_order' => 1],
                    ['label' => 'Home Modern', 'url' => '/home-modern', 'sort_order' => 2],
                ],
            ],
            ['label' => 'About', 'url' => '/about', 'sort_order' => 2],
            ['label' => 'Causes', 'url' => '/causes', 'sort_order' => 3],
            ['label' => 'Events', 'url' => '/events', 'sort_order' => 4],
            [
                'label' => 'Pages',
                'url' => '#',
                'sort_order' => 5,
                'children' => [
                    ['label' => 'Gallery', 'url' => '/gallery', 'sort_order' => 1],
                    ['label' => 'Volunteers', 'url' => '/volunteers', 'sort_order' => 2],
                    ['label' => '404 Not Found', 'url' => '/not-found', 'sort_order' => 3],
                ],
            ],
            [
                'label' => 'Blog',
                'url' => '/blog',
                'sort_order' => 6,
                'children' => [
                    ['label' => 'Blog Grid', 'url' => '/blog', 'sort_order' => 1],
                    ['label' => 'Blog Left Sidebar', 'url' => '/blog-left-sidebar', 'sort_order' => 2],
                    ['label' => 'Blog Right Sidebar', 'url' => '/blog-right-sidebar', 'sort_order' => 3],
                    ['label' => 'Blog Single', 'url' => '/blog/sample-story', 'sort_order' => 4],
                ],
            ],
            ['label' => 'Contact', 'url' => '/contact', 'sort_order' => 7],
        ];

        foreach ($navItems as $item) {
            $children = $item['children'] ?? [];
            unset($item['children']);

            $navigationItem = NavigationItem::query()->updateOrCreate(
                ['label' => $item['label'], 'parent_id' => null],
                $item + ['is_active' => true]
            );

            foreach ($children as $child) {
                NavigationItem::query()->updateOrCreate(
                    ['label' => $child['label'], 'parent_id' => $navigationItem->id],
                    $child + ['is_active' => true]
                );
            }
        }

        $pages = [
            ['title' => 'Home', 'slug' => 'home', 'template' => 'index'],
            ['title' => 'Home Modern', 'slug' => 'home-modern', 'template' => 'index-2'],
            ['title' => 'About Us', 'slug' => 'about', 'template' => 'about'],
            ['title' => 'Causes', 'slug' => 'causes', 'template' => 'causes'],
            ['title' => 'Events', 'slug' => 'events', 'template' => 'event'],
            ['title' => 'Gallery', 'slug' => 'gallery', 'template' => 'gallery'],
            ['title' => 'Volunteers', 'slug' => 'volunteers', 'template' => 'team'],
            ['title' => 'Blog', 'slug' => 'blog', 'template' => 'blog-grid'],
            ['title' => 'Contact', 'slug' => 'contact', 'template' => 'contact'],
            ['title' => 'Page Not Found', 'slug' => 'not-found', 'template' => '404'],
        ];

        $pageModels = [];

        foreach ($pages as $pageData) {
            $page = CmsPage::query()->updateOrCreate(
                ['slug' => $pageData['slug']],
                $pageData + ['is_published' => true, 'published_at' => now()]
            );

            $pageModels[$page->slug] = $page;
        }

        $sectionSets = [
            'home' => [
                ['section_key' => 'hero-slide-1', 'name' => 'Homepage Slider 1', 'type' => 'hero', 'subheading' => 'Join Us Today', 'heading' => 'Better Life for People', 'body' => 'Help today because tomorrow you may be the one who needs helping!'.PHP_EOL.'Forget what you can get and see what you can give.', 'image_path' => 'assets/demo-images/hero/hero-school-kits.webp', 'button_label' => 'Join With Us', 'button_url' => '/volunteers', 'content' => ['secondary_button_label' => 'Donate Now', 'secondary_button_url' => '/causes'], 'sort_order' => 1],
                ['section_key' => 'hero-slide-2', 'name' => 'Homepage Slider 2', 'type' => 'hero', 'heading' => 'Together we can make a Difference', 'body' => 'Help today because tomorrow you may be the one who needs helping!'.PHP_EOL.'Forget what you can get and see what you can give.', 'image_path' => 'assets/demo-images/hero/hero-clean-water-outreach.webp', 'button_label' => 'Join With Us', 'button_url' => '/volunteers', 'content' => ['secondary_button_label' => 'Donate Now', 'secondary_button_url' => '/causes'], 'sort_order' => 2],
                ['section_key' => 'hero-slide-3', 'name' => 'Homepage Slider 3', 'type' => 'hero', 'subheading' => 'Join Us Today', 'heading' => 'Give a little. Change a lot.', 'body' => 'Help today because tomorrow you may be the one who needs helping!'.PHP_EOL.'Forget what you can get and see what you can give.', 'image_path' => 'assets/demo-images/hero/hero-volunteer-team.webp', 'button_label' => 'Join With Us', 'button_url' => '/volunteers', 'content' => ['secondary_button_label' => 'Donate Now', 'secondary_button_url' => '/causes'], 'sort_order' => 3],
                ['section_key' => 'promo-1', 'name' => 'Promo Card 1', 'type' => 'content', 'heading' => 'Make Donation', 'body' => 'Support transparent Nigerian causes through the CMS with bank details, giving records, and campaign reporting.', 'button_label' => 'Read More', 'button_url' => '/causes', 'sort_order' => 4],
                ['section_key' => 'promo-2', 'name' => 'Promo Card 2', 'type' => 'content', 'heading' => 'Fundraising', 'body' => 'Organize donor-backed appeals for education, health, livelihood, and emergency community support.', 'button_label' => 'Read More', 'button_url' => '/causes', 'sort_order' => 5],
                ['section_key' => 'promo-3', 'name' => 'Promo Card 3', 'type' => 'content', 'heading' => 'Become A Volunteer', 'body' => 'Join field activities with clear tasks, safeguarding guidance, and local coordination.', 'button_label' => 'Read More', 'button_url' => '/volunteers', 'sort_order' => 6],
                ['section_key' => 'causes-heading', 'name' => 'Recent Causes Heading', 'type' => 'heading', 'heading' => 'Recent Causes', 'body' => 'Nigeria-focused campaigns you can support through transparent giving and field reporting.', 'sort_order' => 10],
                ['section_key' => 'leader-profile', 'name' => 'Leader Profile', 'type' => 'content', 'heading' => 'Amina Bello', 'subheading' => 'Executive Director of X-NGO Foundation.', 'body' => 'We coordinate community programs with transparency, volunteer care, and measurable impact for Nigerian families.', 'image_path' => 'assets/demo-images/team/team-executive-director.webp', 'sort_order' => 12],
                ['section_key' => 'history-card', 'name' => 'History Card', 'type' => 'content', 'heading' => 'Our History', 'body' => 'X-NGO began as a volunteer-led response to community education and health needs, then grew into a structured foundation with field reporting and donor accountability.', 'image_path' => 'assets/demo-images/about/about-history-outreach.webp', 'button_label' => 'Read More', 'button_url' => '/about', 'sort_order' => 13],
                ['section_key' => 'mission-card', 'name' => 'Mission Card', 'type' => 'content', 'heading' => 'Our Mission', 'body' => 'We connect people, funding, and local knowledge to practical community projects in education, health, livelihood, and protection.', 'image_path' => 'assets/demo-images/about/about-mission-planning.webp', 'button_label' => 'Read More', 'button_url' => '/about', 'sort_order' => 14],
                ['section_key' => 'campaign-feature', 'name' => 'Featured Campaign', 'type' => 'campaign', 'subheading' => 'Featured Campaigns', 'heading' => 'Build inclusive learning spaces for rural children.', 'body' => 'Support school supplies, reading corners, teacher aids, and safe classroom upgrades for underserved communities.', 'image_path' => 'assets/demo-images/causes/campaign-inclusive-learning.webp', 'button_label' => 'Donate Now', 'button_url' => '/causes', 'content' => ['progress' => '42', 'goal' => 'NGN 15,000,000', 'raised' => 'NGN 6,300,000', 'video_url' => 'https://www.youtube.com/watch?v=_IlLwfC2dNc'], 'sort_order' => 20],
                ['section_key' => 'team-heading', 'name' => 'Volunteer Heading', 'type' => 'heading', 'heading' => 'Meet Our Volunteers', 'body' => 'Our field volunteers, coordinators, and partners keep community service moving.', 'sort_order' => 30],
                ['section_key' => 'volunteer-cta', 'name' => 'Volunteer Call To Action', 'type' => 'content', 'heading' => 'Become a Volunteer?', 'subheading' => 'Join hands with us for a better life and beautiful future.', 'body' => 'Your time, skill, and local knowledge can help X-NGO reach communities with dignity and accountability.', 'button_label' => 'Join With Us', 'button_url' => '/volunteers', 'content' => ['bullet_1' => 'Community-first orientation and safeguarding guidance.', 'bullet_2' => 'Training and clear task ownership before deployment.', 'bullet_3' => 'Opportunities across education, health, livelihood, and outreach.', 'bullet_4' => 'No joining fee. Service is open to committed volunteers.'], 'sort_order' => 31],
                ['section_key' => 'events-heading', 'name' => 'Events Heading', 'type' => 'heading', 'heading' => 'Upcoming Events', 'body' => 'Join our outreaches, orientations, and public accountability sessions.', 'sort_order' => 40],
                ['section_key' => 'testimonials-heading', 'name' => 'Testimonials Heading', 'type' => 'heading', 'heading' => 'What People Say', 'body' => 'Partners, donors, and volunteers share how organized field work builds trust.', 'sort_order' => 50],
                ['section_key' => 'blog-heading', 'name' => 'Stories Heading', 'type' => 'heading', 'heading' => 'Our Stories', 'body' => 'Read updates from programs, communities, and impact reporting.', 'sort_order' => 60],
            ],
            'home-modern' => [
                ['section_key' => 'modern-hero', 'name' => 'Home Modern Hero', 'type' => 'hero', 'subheading' => 'Join Us Today', 'heading' => 'Give a little. Change a lot.', 'body' => 'Help today because tomorrow you may be the one who needs helping!'.PHP_EOL.'Forget what you can get and see what you can give.', 'button_label' => 'Join With Us', 'button_url' => '/volunteers', 'sort_order' => 1],
                ['section_key' => 'promo-1', 'name' => 'Promo Card 1', 'type' => 'content', 'heading' => 'Make Donation', 'body' => 'Support transparent Nigerian causes through the CMS with bank details, giving records, and campaign reporting.', 'button_label' => 'Read More', 'button_url' => '/causes', 'sort_order' => 4],
                ['section_key' => 'promo-2', 'name' => 'Promo Card 2', 'type' => 'content', 'heading' => 'Fundraising', 'body' => 'Organize donor-backed appeals for education, health, livelihood, and emergency community support.', 'button_label' => 'Read More', 'button_url' => '/causes', 'sort_order' => 5],
                ['section_key' => 'promo-3', 'name' => 'Promo Card 3', 'type' => 'content', 'heading' => 'Become A Volunteer', 'body' => 'Join field activities with clear tasks, safeguarding guidance, and local coordination.', 'button_label' => 'Read More', 'button_url' => '/volunteers', 'sort_order' => 6],
                ['section_key' => 'causes-heading', 'name' => 'Recent Causes Heading', 'type' => 'heading', 'heading' => 'Recent Causes', 'body' => 'Nigeria-focused campaigns you can support through transparent giving and field reporting.', 'sort_order' => 10],
                ['section_key' => 'leader-profile', 'name' => 'Leader Profile', 'type' => 'content', 'heading' => 'Amina Bello', 'subheading' => 'Executive Director of X-NGO Foundation.', 'body' => 'We coordinate community programs with transparency, volunteer care, and measurable impact for Nigerian families.', 'image_path' => 'assets/demo-images/team/team-executive-director.webp', 'sort_order' => 12],
                ['section_key' => 'history-card', 'name' => 'History Card', 'type' => 'content', 'heading' => 'Our History', 'body' => 'X-NGO began as a volunteer-led response to community education and health needs, then grew into a structured foundation with field reporting and donor accountability.', 'image_path' => 'assets/demo-images/about/about-history-outreach.webp', 'button_label' => 'Read More', 'button_url' => '/about', 'sort_order' => 13],
                ['section_key' => 'mission-card', 'name' => 'Mission Card', 'type' => 'content', 'heading' => 'Our Mission', 'body' => 'We connect people, funding, and local knowledge to practical community projects in education, health, livelihood, and protection.', 'image_path' => 'assets/demo-images/about/about-mission-planning.webp', 'button_label' => 'Read More', 'button_url' => '/about', 'sort_order' => 14],
                ['section_key' => 'campaign-feature', 'name' => 'Featured Campaign', 'type' => 'campaign', 'subheading' => 'Featured Campaigns', 'heading' => 'Build inclusive learning spaces for rural children.', 'body' => 'Support school supplies, reading corners, teacher aids, and safe classroom upgrades for underserved communities.', 'image_path' => 'assets/demo-images/causes/campaign-inclusive-learning.webp', 'button_label' => 'Donate Now', 'button_url' => '/causes', 'content' => ['progress' => '42', 'goal' => 'NGN 15,000,000', 'raised' => 'NGN 6,300,000', 'video_url' => 'https://www.youtube.com/watch?v=_IlLwfC2dNc'], 'sort_order' => 20],
                ['section_key' => 'team-heading', 'name' => 'Volunteer Heading', 'type' => 'heading', 'heading' => 'Meet Our Volunteers', 'body' => 'Our field volunteers, coordinators, and partners keep community service moving.', 'sort_order' => 30],
                ['section_key' => 'volunteer-cta', 'name' => 'Volunteer Call To Action', 'type' => 'content', 'heading' => 'Become a Volunteer?', 'subheading' => 'Join hands with us for a better life and beautiful future.', 'body' => 'Your time, skill, and local knowledge can help X-NGO reach communities with dignity and accountability.', 'button_label' => 'Join With Us', 'button_url' => '/volunteers', 'content' => ['bullet_1' => 'Community-first orientation and safeguarding guidance.', 'bullet_2' => 'Training and clear task ownership before deployment.', 'bullet_3' => 'Opportunities across education, health, livelihood, and outreach.', 'bullet_4' => 'No joining fee. Service is open to committed volunteers.'], 'sort_order' => 31],
                ['section_key' => 'events-heading', 'name' => 'Events Heading', 'type' => 'heading', 'heading' => 'Upcoming Events', 'body' => 'Join our outreaches, orientations, and public accountability sessions.', 'sort_order' => 40],
                ['section_key' => 'testimonials-heading', 'name' => 'Testimonials Heading', 'type' => 'heading', 'heading' => 'What People Say', 'body' => 'Partners, donors, and volunteers share how organized field work builds trust.', 'sort_order' => 50],
                ['section_key' => 'blog-heading', 'name' => 'Stories Heading', 'type' => 'heading', 'heading' => 'Our Stories', 'body' => 'Read updates from programs, communities, and impact reporting.', 'sort_order' => 60],
            ],
            'about' => [
                ['section_key' => 'page-header', 'name' => 'About Page Header', 'type' => 'heading', 'heading' => 'About Us', 'body' => 'Learn how X-NGO organizes people, resources, and programs for measurable community impact.', 'sort_order' => 1],
                ['section_key' => 'about-intro', 'name' => 'About Intro', 'type' => 'content', 'heading' => 'Community impact with accountable systems.', 'body' => 'X-NGO works with community leaders, volunteers, donors, and public partners to identify priority needs and deliver practical support across Nigeria.', 'image_path' => 'assets/demo-images/about/about-community-meeting.webp', 'button_label' => 'More About Us', 'button_url' => '/about', 'sort_order' => 5],
                ['section_key' => 'team-heading', 'name' => 'Volunteer Heading', 'type' => 'heading', 'heading' => 'Meet Our Volunteers', 'body' => 'Our field volunteers, coordinators, and partners keep community service moving.', 'sort_order' => 30],
                ['section_key' => 'volunteer-cta', 'name' => 'Volunteer Call To Action', 'type' => 'content', 'heading' => 'Become a Volunteer?', 'subheading' => 'Join hands with us for a better life and beautiful future.', 'body' => 'Your time, skill, and local knowledge can help X-NGO reach communities with dignity and accountability.', 'button_label' => 'Join With Us', 'button_url' => '/volunteers', 'content' => ['bullet_1' => 'Community-first orientation and safeguarding guidance.', 'bullet_2' => 'Training and clear task ownership before deployment.', 'bullet_3' => 'Opportunities across education, health, livelihood, and outreach.', 'bullet_4' => 'No joining fee. Service is open to committed volunteers.'], 'sort_order' => 31],
            ],
            'causes' => [
                ['section_key' => 'page-header', 'name' => 'Causes Page Header', 'type' => 'heading', 'heading' => 'Recent Causes', 'body' => 'Support transparent Nigerian community campaigns managed from the admin.', 'sort_order' => 1],
                ['section_key' => 'campaign-feature', 'name' => 'Featured Campaign', 'type' => 'campaign', 'subheading' => 'Featured Campaigns', 'heading' => 'Build inclusive learning spaces for rural children.', 'body' => 'Support school supplies, reading corners, teacher aids, and safe classroom upgrades for underserved communities.', 'image_path' => 'assets/demo-images/causes/campaign-inclusive-learning.webp', 'button_label' => 'Donate Now', 'button_url' => '/causes', 'content' => ['progress' => '42', 'goal' => 'NGN 15,000,000', 'raised' => 'NGN 6,300,000', 'video_url' => 'https://www.youtube.com/watch?v=_IlLwfC2dNc'], 'sort_order' => 20],
                ['section_key' => 'testimonials-heading', 'name' => 'Testimonials Heading', 'type' => 'heading', 'heading' => 'What People Say', 'body' => 'Partners, donors, and volunteers share how organized field work builds trust.', 'sort_order' => 50],
                ['section_key' => 'blog-heading', 'name' => 'Stories Heading', 'type' => 'heading', 'heading' => 'Recent Stories', 'body' => 'Read updates from campaigns, communities, and transparent impact reporting.', 'sort_order' => 60],
            ],
            'events' => [
                ['section_key' => 'page-header', 'name' => 'Events Page Header', 'type' => 'heading', 'heading' => 'Upcoming Events', 'body' => 'Follow X-NGO outreaches, orientations, and donor briefings.', 'sort_order' => 1],
                ['section_key' => 'event-cta', 'name' => 'Events Call To Action', 'type' => 'content', 'heading' => 'Ready to join with us?', 'body' => 'Volunteer for upcoming outreaches, attend accountability sessions, or partner with X-NGO on local programs.', 'button_label' => 'Contact With Us', 'button_url' => '/contact', 'sort_order' => 30],
                ['section_key' => 'blog-heading', 'name' => 'Stories Heading', 'type' => 'heading', 'heading' => 'Recent Stories', 'body' => 'Read updates from events, communities, and impact reporting.', 'sort_order' => 60],
            ],
            'gallery' => [
                ['section_key' => 'page-header', 'name' => 'Gallery Page Header', 'type' => 'heading', 'heading' => 'Image Gallery', 'body' => 'See field activities, volunteer moments, and community project evidence.', 'sort_order' => 1],
            ],
            'volunteers' => [
                ['section_key' => 'page-header', 'name' => 'Volunteers Page Header', 'type' => 'heading', 'heading' => 'Our Volunteers', 'body' => 'Meet the people who help programs reach communities with care.', 'sort_order' => 1],
                ['section_key' => 'leader-profile', 'name' => 'Leader Profile', 'type' => 'content', 'heading' => 'Amina Bello', 'subheading' => 'Executive Director of X-NGO Foundation.', 'body' => 'We coordinate community programs with transparency, volunteer care, and measurable impact for Nigerian families.', 'image_path' => 'assets/demo-images/team/team-executive-director.webp', 'sort_order' => 12],
                ['section_key' => 'history-card', 'name' => 'History Card', 'type' => 'content', 'heading' => 'Our History', 'body' => 'X-NGO began as a volunteer-led response to community education and health needs, then grew into a structured foundation with field reporting and donor accountability.', 'image_path' => 'assets/demo-images/about/about-history-outreach.webp', 'button_label' => 'Read More', 'button_url' => '/about', 'sort_order' => 13],
                ['section_key' => 'mission-card', 'name' => 'Mission Card', 'type' => 'content', 'heading' => 'Our Mission', 'body' => 'We connect people, funding, and local knowledge to practical community projects in education, health, livelihood, and protection.', 'image_path' => 'assets/demo-images/about/about-mission-planning.webp', 'button_label' => 'Read More', 'button_url' => '/about', 'sort_order' => 14],
            ],
            'blog' => [
                ['section_key' => 'page-header', 'name' => 'Blog Page Header', 'type' => 'heading', 'heading' => 'Impact Stories', 'body' => 'News, field updates, and practical accountability notes from X-NGO.', 'sort_order' => 1],
            ],
            'contact' => [
                ['section_key' => 'page-header', 'name' => 'Contact Page Header', 'type' => 'heading', 'heading' => 'Contact With Us', 'body' => 'Reach the X-NGO team for partnerships, volunteering, program support, and donor enquiries.', 'sort_order' => 1],
                ['section_key' => 'contact-intro', 'name' => 'Contact Intro', 'type' => 'content', 'heading' => 'Get in touch', 'body' => 'Speak with X-NGO about partnerships, donations, volunteer deployment, community referrals, or project collaboration in Nigeria.', 'subheading' => 'Messages submitted here are saved in the admin inbox for follow-up.', 'sort_order' => 5],
                ['section_key' => 'contact-form', 'name' => 'Contact Form Text', 'type' => 'content', 'heading' => 'Drop us a line', 'body' => 'Send a clear message and the right X-NGO team member will follow up.', 'button_label' => 'Send Message', 'sort_order' => 6],
            ],
            'not-found' => [
                ['section_key' => 'error-content', 'name' => '404 Error Content', 'type' => 'content', 'heading' => '404!', 'subheading' => 'Oops! Page Not Found', 'body' => 'The page you were looking for could not be found.', 'button_label' => 'Back to Home', 'button_url' => '/', 'sort_order' => 1],
            ],
        ];

        foreach ($sectionSets as $slug => $sections) {
            foreach ($sections as $section) {
                PageSection::query()->updateOrCreate(
                    ['cms_page_id' => $pageModels[$slug]->id, 'section_key' => $section['section_key']],
                    $section + ['is_visible' => true]
                );
            }
        }

        $causes = [
            ['title' => 'Back-to-School Kits for Rural Pupils', 'slug' => 'back-to-school-kits', 'image_path' => 'assets/demo-images/causes/cause-school-kits.webp', 'goal_amount' => 15000000, 'raised_amount' => 4200000],
            ['title' => 'Clean Water for Primary Health Centres', 'slug' => 'clean-water-health-centres', 'image_path' => 'assets/demo-images/causes/cause-clean-water-health-centre.webp', 'goal_amount' => 28000000, 'raised_amount' => 10300000],
            ['title' => 'Women Livelihood Support Fund', 'slug' => 'women-livelihood-support', 'image_path' => 'assets/demo-images/causes/cause-women-livelihood.webp', 'goal_amount' => 22000000, 'raised_amount' => 7600000],
        ];

        foreach ($causes as $cause) {
            Cause::query()->updateOrCreate(
                ['slug' => $cause['slug']],
                $cause + [
                    'excerpt' => 'Nigeria-focused campaign managed from the CMS.',
                    'body' => 'This cause can track public content, images, funding goal, raised amount, and donation status.',
                    'currency' => 'NGN',
                    'status' => 'active',
                    'is_featured' => true,
                    'published_at' => now(),
                ]
            );
        }

        $events = [
            ['title' => 'Community Health Outreach', 'slug' => 'community-health-outreach', 'venue' => 'Kuje Primary Health Centre', 'state' => 'FCT', 'starts_at' => now()->addWeeks(2), 'image_path' => 'assets/demo-images/events/event-health-outreach.webp'],
            ['title' => 'Volunteer Orientation', 'slug' => 'volunteer-orientation', 'venue' => 'Lagos Coordination Office', 'state' => 'Lagos', 'starts_at' => now()->addMonth(), 'image_path' => 'assets/demo-images/events/event-volunteer-orientation.webp'],
            ['title' => 'Donor Impact Briefing', 'slug' => 'donor-impact-briefing', 'venue' => 'Online', 'state' => 'Nationwide', 'starts_at' => now()->addWeeks(6), 'image_path' => 'assets/demo-images/events/event-donor-briefing.webp'],
        ];

        foreach ($events as $event) {
            Event::query()->updateOrCreate(
                ['slug' => $event['slug']],
                $event + ['description' => 'Editable event record for public calendar and internal coordination.', 'is_published' => true]
            );
        }

        $posts = [
            ['title' => 'How local giving changes communities', 'slug' => 'local-giving-communities', 'image_path' => 'assets/demo-images/blog/blog-local-giving.webp'],
            ['title' => 'Field notes from our education program', 'slug' => 'field-notes-education-program', 'image_path' => 'assets/demo-images/blog/blog-education-field-notes.webp'],
            ['title' => 'What transparent impact reporting looks like', 'slug' => 'transparent-impact-reporting', 'image_path' => 'assets/demo-images/blog/blog-impact-reporting.webp'],
        ];

        foreach ($posts as $post) {
            BlogPost::query()->updateOrCreate(
                ['slug' => $post['slug']],
                $post + [
                    'excerpt' => 'Short CMS-managed article excerpt.',
                    'body' => 'Full article content can be edited in the admin panel.',
                    'author' => 'Communications Team',
                    'is_published' => true,
                    'published_at' => now(),
                ]
            );
        }

        $team = [
            ['name' => 'Amina Bello', 'role' => 'Executive Director', 'image_path' => 'assets/demo-images/team/team-amina-bello.webp'],
            ['name' => 'Chinedu Okafor', 'role' => 'Programs Lead', 'image_path' => 'assets/demo-images/team/team-chinedu-okafor.webp'],
            ['name' => 'Mariam Yusuf', 'role' => 'Finance and Compliance', 'image_path' => 'assets/demo-images/team/team-mariam-yusuf.webp'],
            ['name' => 'Tomi Adeyemi', 'role' => 'Volunteer Coordinator', 'image_path' => 'assets/demo-images/team/team-tomi-adeyemi.webp'],
        ];

        foreach ($team as $index => $member) {
            TeamMember::query()->updateOrCreate(
                ['name' => $member['name']],
                $member + ['bio' => 'Leadership profile editable from admin.', 'sort_order' => $index + 1, 'is_active' => true]
            );
        }

        foreach ([
            ['name' => 'Dr. Funmi Adebayo', 'role' => 'Community Partner', 'quote' => 'X-NGO keeps field impact visible and accountable.'],
            ['name' => 'Ibrahim Musa', 'role' => 'Donor', 'quote' => 'The project reporting makes it easy to see where support goes.'],
            ['name' => 'Grace Eze', 'role' => 'Volunteer', 'quote' => 'The volunteer process is organized and respectful of communities.'],
        ] as $index => $testimonial) {
            Testimonial::query()->updateOrCreate(['name' => $testimonial['name']], $testimonial + ['sort_order' => $index + 1, 'is_active' => true]);
        }

        foreach ([
            ['name' => 'Impact Africa Network', 'logo_path' => 'theme/img/sponsor-1.png'],
            ['name' => 'Demo Bank Foundation', 'logo_path' => 'theme/img/sponsor-2.png'],
            ['name' => 'Health Access Initiative', 'logo_path' => 'theme/img/sponsor-3.png'],
            ['name' => 'Education First Trust', 'logo_path' => 'theme/img/sponsor-4.png'],
        ] as $index => $sponsor) {
            Sponsor::query()->updateOrCreate(['name' => $sponsor['name']], $sponsor + ['sort_order' => $index + 1, 'is_active' => true]);
        }

        foreach ([
            ['title' => 'School support outreach', 'category' => 'Education', 'image_path' => 'assets/demo-images/gallery/gallery-school-support.webp'],
            ['title' => 'Community health visit', 'category' => 'Health', 'image_path' => 'assets/demo-images/gallery/gallery-health-visit.webp'],
            ['title' => 'Clean water project site', 'category' => 'Water', 'image_path' => 'assets/demo-images/gallery/gallery-clean-water-project.webp'],
            ['title' => 'Volunteer field team', 'category' => 'Volunteers', 'image_path' => 'assets/demo-images/gallery/gallery-volunteer-field-team.webp'],
            ['title' => 'Women livelihood session', 'category' => 'Livelihood', 'image_path' => 'assets/demo-images/gallery/gallery-women-livelihood.webp'],
            ['title' => 'Impact monitoring visit', 'category' => 'Monitoring', 'image_path' => 'assets/demo-images/gallery/gallery-impact-monitoring.webp'],
        ] as $index => $item) {
            GalleryItem::query()->updateOrCreate(
                ['title' => $item['title']],
                $item + ['caption' => 'Gallery item editable from the admin panel.', 'sort_order' => $index + 1, 'is_visible' => true]
            );
        }

        $donor = Donor::query()->updateOrCreate(
            ['email' => 'donor@example.org'],
            ['name' => 'Northstar Giving Circle', 'phone' => '+234 809 111 2200', 'donor_type' => 'organization', 'state' => 'Lagos']
        );

        Donation::query()->updateOrCreate(
            ['reference' => 'XCF-2026-0001'],
            ['donor_id' => $donor->id, 'cause_id' => Cause::query()->first()?->id, 'amount' => 1500000, 'currency' => 'NGN', 'channel' => 'bank_transfer', 'status' => 'confirmed', 'donated_at' => now()]
        );

        foreach ([
            ['name' => 'Sade Johnson', 'email' => 'sade@example.com', 'phone' => '+234 805 333 4444', 'skills' => 'Community mobilization, data collection', 'state' => 'Oyo'],
            ['name' => 'Emeka Nwosu', 'email' => 'emeka@example.com', 'phone' => '+234 806 777 8888', 'skills' => 'Logistics, photography', 'state' => 'Enugu'],
        ] as $volunteer) {
            Volunteer::query()->updateOrCreate(['email' => $volunteer['email']], $volunteer + ['availability' => 'Weekends', 'status' => 'approved']);
        }

        foreach ([
            ['code' => 'BEN-0001', 'name' => 'Community Household A', 'gender' => 'family', 'state' => 'Kaduna', 'lga' => 'Chikun', 'community' => 'Sabon Tasha'],
            ['code' => 'BEN-0002', 'name' => 'Community Household B', 'gender' => 'family', 'state' => 'FCT', 'lga' => 'Kuje', 'community' => 'Kwaku'],
        ] as $beneficiary) {
            Beneficiary::query()->updateOrCreate(['code' => $beneficiary['code']], $beneficiary + ['needs_assessment' => 'Needs assessment captured during intake.', 'consent_given' => true]);
        }

        $project = NgoProject::query()->updateOrCreate(
            ['slug' => 'rural-education-support'],
            [
                'title' => 'Rural Education Support',
                'program_area' => 'Education',
                'summary' => 'School supplies, community mentoring, and classroom support.',
                'description' => 'Project record for budgets, milestones, tasks, and impact reporting.',
                'state' => 'Nasarawa',
                'budget_amount' => 35000000,
                'start_date' => now()->startOfMonth()->toDateString(),
                'end_date' => now()->addMonths(8)->toDateString(),
                'status' => 'active',
                'manager_name' => 'Chinedu Okafor',
                'image_path' => 'assets/demo-images/about/about-community-meeting.webp',
            ]
        );

        ProjectMilestone::query()->updateOrCreate(
            ['ngo_project_id' => $project->id, 'title' => 'Baseline assessment completed'],
            ['due_date' => now()->addMonth()->toDateString(), 'status' => 'open', 'sort_order' => 1]
        );

        $staff = StaffMember::query()->updateOrCreate(
            ['employee_no' => 'XCF-STAFF-001'],
            ['name' => 'Mariam Yusuf', 'email' => 'mariam@xngo.org.ng', 'department' => 'Finance', 'job_title' => 'Finance and Compliance Officer', 'employment_type' => 'full_time', 'hire_date' => now()->subYear()->toDateString()]
        );

        InternalTask::query()->updateOrCreate(
            ['title' => 'Prepare Q3 donor expenditure report'],
            ['staff_member_id' => $staff->id, 'ngo_project_id' => $project->id, 'priority' => 'high', 'status' => 'todo', 'due_date' => now()->addWeeks(2)->toDateString()]
        );

        ProcurementRequest::query()->updateOrCreate(
            ['reference' => 'PR-2026-001'],
            ['title' => 'Purchase 250 school bags', 'requested_by' => 'Programs Team', 'amount' => 2750000, 'currency' => 'NGN', 'status' => 'pending_review', 'needed_by' => now()->addWeeks(3)->toDateString()]
        );

        AssetItem::query()->updateOrCreate(
            ['asset_tag' => 'XCF-LAP-001'],
            ['staff_member_id' => $staff->id, 'name' => 'Program laptop', 'category' => 'ICT', 'location' => 'Abuja Office', 'purchase_date' => now()->subMonths(5)->toDateString(), 'value' => 650000, 'status' => 'in_use']
        );

        foreach ([
            ['title' => 'CAC Incorporated Trustees Certificate', 'regulator' => 'Corporate Affairs Commission', 'document_type' => 'Registration', 'reference_no' => 'IT-000000'],
            ['title' => 'SCUML NPO Registration Evidence', 'regulator' => 'SCUML/EFCC', 'document_type' => 'AML/CFT Compliance', 'reference_no' => 'SCUML-DEMO'],
            ['title' => 'Nigeria Data Protection Compliance File', 'regulator' => 'NDPC', 'document_type' => 'Data Protection', 'reference_no' => 'NDPA-DEMO'],
        ] as $document) {
            ComplianceDocument::query()->updateOrCreate(
                ['title' => $document['title']],
                $document + ['issue_date' => now()->subYear()->toDateString(), 'reminder_date' => now()->addMonths(10)->toDateString(), 'status' => 'active']
            );
        }
    }
}
