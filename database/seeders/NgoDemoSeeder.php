<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Models\Cause;
use App\Models\CmsPage;
use App\Models\EmailList;
use App\Models\Event;
use App\Models\GalleryItem;
use App\Models\NavigationItem;
use App\Models\NgoProject;
use App\Models\PageSection;
use App\Models\SiteSetting;
use App\Models\Sponsor;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * THSIN public website content seeder.
 *
 * Content is drawn only from external/public-facing THSIN documents
 * (docs/content-architecture.md, docs/projects-and-impact.md,
 * docs/success-stories.md and the public profile/thematic-area documents).
 * Internal monthly/donor/activity/budget reports are not published here,
 * and no funding amounts are seeded into public fields.
 *
 * Idempotent and non-destructive: records are updateOrCreate()d by slug/key
 * and known demo placeholder records are deactivated, never deleted, so
 * re-seeding does not wipe staff edits or user accounts.
 */
class NgoDemoSeeder extends Seeder
{
    public function run(): void
    {
        // Local/testing convenience admin only. Production admins are never
        // created or password-reset by this seeder.
        if (app()->environment(['local', 'testing'])) {
            User::query()->firstOrCreate(
                ['email' => 'admin@tfhsin.org'],
                ['name' => 'THSIN Admin', 'password' => Hash::make('Password123!')]
            );
        }

        $this->seedSettings();
        $this->seedNavigation();
        $this->seedPagesAndSections();
        $this->seedThematicAreas();
        $this->seedProjects();
        $this->seedNews();
        $this->seedEvents();
        $this->seedTeamTestimonialsPartners();
        $this->seedGallery();
        $this->deactivateDemoPlaceholders();
    }

    private function seedSettings(): void
    {
        $settings = [
            ['key' => 'site_name', 'label' => 'Site Name', 'value' => 'Twinning for Health Support Initiative Nigeria (THSIN)'],
            ['key' => 'site_short_name', 'label' => 'Short Name', 'value' => 'THSIN'],
            ['key' => 'site_registration', 'label' => 'Registration', 'value' => 'RC 66993'],
            ['key' => 'site_email', 'label' => 'Public Email', 'value' => 'info@tfhsin.org'],
            ['key' => 'site_phone', 'label' => 'Public Phone / WhatsApp', 'value' => '+234 803 431 2049'],
            ['key' => 'site_phone_2', 'label' => 'Second Phone / WhatsApp', 'value' => '+234 806 623 3694'],
            ['key' => 'site_address', 'label' => 'Head Office Address', 'value' => '112 Ogui Road, Asata, Enugu State, Nigeria'],
            ['key' => 'site_website', 'label' => 'Public Website', 'value' => 'tfhsin.org', 'group' => 'contact', 'type' => 'url'],
            ['key' => 'footer_summary', 'label' => 'Footer Summary', 'value' => 'Twinning for Health Support Initiative Nigeria (THSIN), RC 66993, strengthens health and social services for vulnerable children and their families across Nigeria.', 'type' => 'textarea'],
            ['key' => 'footer_campaigns_heading', 'label' => 'Footer Thematic Areas Heading', 'value' => 'What We Do'],
            ['key' => 'footer_contact_heading', 'label' => 'Footer Contact Heading', 'value' => 'Head Office'],
            ['key' => 'donate_button_label', 'label' => 'Header Button Label', 'value' => 'Partner With Us'],
            ['key' => 'donate_button_url', 'label' => 'Header Button URL', 'value' => '/contact', 'type' => 'url'],
            ['key' => 'footer_link_1_label', 'label' => 'Footer Link 1 Label', 'value' => 'About Us'],
            ['key' => 'footer_link_1_url', 'label' => 'Footer Link 1 URL', 'value' => '/about', 'type' => 'url'],
            ['key' => 'footer_link_2_label', 'label' => 'Footer Link 2 Label', 'value' => 'Projects'],
            ['key' => 'footer_link_2_url', 'label' => 'Footer Link 2 URL', 'value' => '/projects', 'type' => 'url'],
            ['key' => 'footer_link_3_label', 'label' => 'Footer Link 3 Label', 'value' => 'Contact'],
            ['key' => 'footer_link_3_url', 'label' => 'Footer Link 3 URL', 'value' => '/contact', 'type' => 'url'],
            ['key' => 'impact_stat_1_icon', 'label' => 'Impact Stat 1 Icon', 'value' => 'ti-map-alt'],
            ['key' => 'impact_stat_1_value', 'label' => 'Impact Stat 1 Value', 'value' => '18'],
            ['key' => 'impact_stat_1_label', 'label' => 'Impact Stat 1 Label', 'value' => 'States Reached'],
            ['key' => 'impact_stat_2_icon', 'label' => 'Impact Stat 2 Icon', 'value' => 'ti-user'],
            ['key' => 'impact_stat_2_value', 'label' => 'Impact Stat 2 Value', 'value' => '18580'],
            ['key' => 'impact_stat_2_label', 'label' => 'Impact Stat 2 Label', 'value' => 'Beneficiaries Served'],
            ['key' => 'impact_stat_3_icon', 'label' => 'Impact Stat 3 Icon', 'value' => 'ti-medall'],
            ['key' => 'impact_stat_3_value', 'label' => 'Impact Stat 3 Value', 'value' => '3000'],
            ['key' => 'impact_stat_3_label', 'label' => 'Impact Stat 3 Label', 'value' => 'Frontline Workers Trained'],
            ['key' => 'impact_stat_4_icon', 'label' => 'Impact Stat 4 Icon', 'value' => 'ti-id-badge'],
            ['key' => 'impact_stat_4_value', 'label' => 'Impact Stat 4 Value', 'value' => '5856'],
            ['key' => 'impact_stat_4_label', 'label' => 'Impact Stat 4 Label', 'value' => 'Birth Certificates Issued'],
        ];

        foreach ($settings as $index => $setting) {
            SiteSetting::query()->updateOrCreate(
                ['key' => $setting['key']],
                $setting + ['group' => 'general', 'type' => 'text', 'sort_order' => $index + 1, 'is_public' => true]
            );
        }

        // Retire the demo donation-bank setting from public view.
        SiteSetting::query()->where('key', 'donation_bank')->update(['value' => '', 'is_public' => false]);

        foreach ([
            ['slug' => 'newsletter', 'name' => 'Newsletter', 'description' => 'THSIN public updates and programme milestones.'],
            ['slug' => 'partner-updates', 'name' => 'Partner Updates', 'description' => 'Updates for government, institutional and development partners.'],
        ] as $list) {
            EmailList::query()->updateOrCreate(['slug' => $list['slug']], $list + ['is_active' => true]);
        }
    }

    private function seedNavigation(): void
    {
        $items = [
            ['label' => 'Home', 'url' => '/', 'sort_order' => 1],
            ['label' => 'About Us', 'url' => '/about', 'sort_order' => 2],
            ['label' => 'What We Do', 'url' => '/what-we-do', 'sort_order' => 3],
            ['label' => 'Projects', 'url' => '/projects', 'sort_order' => 4],
            ['label' => 'Gallery', 'url' => '/gallery', 'sort_order' => 5],
            ['label' => 'News', 'url' => '/blog', 'sort_order' => 6],
            ['label' => 'Events', 'url' => '/events', 'sort_order' => 7],
            ['label' => 'Contact', 'url' => '/contact', 'sort_order' => 8],
        ];

        foreach ($items as $item) {
            NavigationItem::query()->updateOrCreate(
                ['label' => $item['label'], 'parent_id' => null],
                $item + ['is_active' => true]
            );
        }

        NavigationItem::query()
            ->whereIn('label', ['About', 'Causes', 'Pages', 'Blog', 'Volunteers', 'Home Default', 'Home Modern', 'Blog Grid', 'Blog Left Sidebar', 'Blog Right Sidebar', 'Blog Single', '404 Not Found'])
            ->update(['is_active' => false]);
    }

    private function seedPagesAndSections(): void
    {
        $pages = [
            ['title' => 'Home', 'slug' => 'home', 'template' => 'index'],
            ['title' => 'About Us', 'slug' => 'about', 'template' => 'about'],
            ['title' => 'What We Do', 'slug' => 'causes', 'template' => 'causes'],
            ['title' => 'Projects', 'slug' => 'projects', 'template' => 'projects'],
            ['title' => 'Events', 'slug' => 'events', 'template' => 'event'],
            ['title' => 'Gallery', 'slug' => 'gallery', 'template' => 'gallery'],
            ['title' => 'Our Team', 'slug' => 'volunteers', 'template' => 'team'],
            ['title' => 'News', 'slug' => 'blog', 'template' => 'blog-grid'],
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

        $leaderBody = "Welcome to Twinning for Health Support Initiative Nigeria (THSIN). Since our founding in February 2014, building on work begun in Enugu in 2009, we have partnered with government, communities and development partners to strengthen health and social services for vulnerable children and their families.\n\nAcross our thematic areas — nutrition and health, protection from gender-based violence, household economic strengthening, education support, and workforce capacity building — we work where need is greatest. We invite partners, institutions and communities to work with us toward a sustainable health and social service system that leaves no child behind.";

        $sectionSets = [
            'home' => [
                ['section_key' => 'hero-slide-1', 'name' => 'Homepage Slider 1', 'type' => 'hero', 'subheading' => 'THSIN · RC 66993', 'heading' => 'Strengthening Health & Social Services in Nigeria', 'body' => 'More, and better-trained, community-level social workers serving vulnerable children and their families.', 'image_path' => 'images/thsin/borno-stresw2-advocacy/report-stakeholders-foru-01.jpg', 'button_label' => 'Our Projects', 'button_url' => '/projects', 'content' => ['secondary_button_label' => 'About THSIN', 'secondary_button_url' => '/about'], 'sort_order' => 1],
                ['section_key' => 'hero-slide-2', 'name' => 'Homepage Slider 2', 'type' => 'hero', 'subheading' => '18 States · 3,000+ Workers Trained', 'heading' => 'A Professional Frontline Workforce', 'body' => 'THSIN pioneered Nigeria\'s Auxiliary Social Work training and certified over 2,000 community case managers across 18 states in 2024.', 'image_path' => 'images/thsin/training-18-states-2024/harmonized-report-traini-04.jpg', 'button_label' => 'What We Do', 'button_url' => '/what-we-do', 'content' => ['secondary_button_label' => 'Partner With Us', 'secondary_button_url' => '/contact'], 'sort_order' => 2],
                ['section_key' => 'hero-slide-3', 'name' => 'Homepage Slider 3', 'type' => 'hero', 'subheading' => 'Enugu · Borno · Nationwide', 'heading' => 'Children Healthy, Safe and in School', 'body' => 'Integrated health, protection, education and household economic support for vulnerable children and caregivers.', 'image_path' => 'images/thsin/startup-kits-2022/retirement-presentation--03.jpg', 'button_label' => 'Our Projects', 'button_url' => '/projects', 'content' => ['secondary_button_label' => 'Latest News', 'secondary_button_url' => '/blog'], 'sort_order' => 3],
                ['section_key' => 'promo-1', 'name' => 'Promo Card 1', 'type' => 'content', 'heading' => 'What We Do', 'image_path' => 'images/thsin/training-18-states-2024/harmonized-report-traini-04.jpg', 'body' => 'Five thematic areas: nutrition and health, GBV and post-violence care, household economic strengthening, Schooled education support, and workforce capacity building.', 'button_label' => 'Read More', 'button_url' => '/what-we-do', 'sort_order' => 4],
                ['section_key' => 'promo-2', 'name' => 'Promo Card 2', 'type' => 'content', 'heading' => 'Our Projects', 'image_path' => 'images/thsin/borno-stresw2-advocacy/report-stakeholders-foru-01.jpg', 'body' => 'Funded projects delivered with US CDC, UNICEF, USAID and other partners across Nigeria since 2014.', 'button_label' => 'Read More', 'button_url' => '/projects', 'sort_order' => 5],
                ['section_key' => 'promo-3', 'name' => 'Promo Card 3', 'type' => 'content', 'heading' => 'Partner With Us', 'image_path' => 'images/thsin/borno-stresw2-advocacy/report-advocacy-meeting--06.jpg', 'body' => 'Government agencies, institutions and development partners — work with THSIN to strengthen health and social services.', 'button_label' => 'Contact Us', 'button_url' => '/contact', 'sort_order' => 6],
                ['section_key' => 'leader-profile', 'name' => 'Executive Director Welcome', 'type' => 'content', 'heading' => 'Justice Ulunta', 'subheading' => 'Executive Director, THSIN', 'image_path' => 'images/thsin/training-18-states-2024/harmonized-report-traini-01.jpg', 'body' => $leaderBody, 'sort_order' => 12],
                ['section_key' => 'history-card', 'name' => 'History Card', 'type' => 'content', 'heading' => 'Our History', 'body' => 'THSIN was founded in February 2014 (RC 66993), transitioning from AIHA Nigeria operations begun in Enugu in 2009, when Auxiliary Social Work curriculum development started.', 'image_path' => 'images/thsin/borno-stresw2-advocacy/report-stakeholders-foru-01.jpg', 'button_label' => 'Read More', 'button_url' => '/about', 'sort_order' => 13],
                ['section_key' => 'mission-card', 'name' => 'Mandate Card', 'type' => 'content', 'heading' => 'Our Mandate', 'body' => 'To support health and social service systems strengthening and capacity building across Nigeria, increasing the number and quality of community-level social workers serving vulnerable children.', 'image_path' => 'images/thsin/training-18-states-2024/harmonized-report-traini-11.jpg', 'button_label' => 'What We Do', 'button_url' => '/what-we-do', 'sort_order' => 14],
                ['section_key' => 'causes-heading', 'name' => 'Thematic Areas Heading', 'type' => 'heading', 'heading' => 'What We Do', 'body' => 'Five thematic areas guiding THSIN programmes for vulnerable children and their families.', 'sort_order' => 10],
                ['section_key' => 'projects-heading', 'name' => 'Projects Heading', 'type' => 'heading', 'heading' => 'Featured Projects', 'body' => 'Funded projects delivered with government, community and development partners since 2014.', 'sort_order' => 20],
                ['section_key' => 'events-heading', 'name' => 'Events Heading', 'type' => 'heading', 'heading' => 'Events & Programme Highlights', 'body' => 'Trainings, advocacy meetings and programme milestones.', 'sort_order' => 40],
                ['section_key' => 'testimonials-heading', 'name' => 'Stories Heading', 'type' => 'heading', 'heading' => 'Success Stories & Testimonials', 'body' => 'Voices from the frontline workers and communities THSIN serves.', 'sort_order' => 50],
                ['section_key' => 'blog-heading', 'name' => 'News Heading', 'type' => 'heading', 'heading' => 'Latest News', 'body' => 'Programme milestones and updates from THSIN.', 'sort_order' => 60],
                ['section_key' => 'volunteer-cta', 'name' => 'Partner Call To Action', 'type' => 'content', 'heading' => 'Partner With THSIN', 'body' => 'Government agencies, institutions, communities and development partners — work with us to strengthen health and social services for vulnerable children across Nigeria.', 'button_label' => 'Contact Us', 'button_url' => '/contact', 'sort_order' => 70],
            ],
            'about' => [
                ['section_key' => 'page-header', 'name' => 'About Page Header', 'type' => 'heading', 'heading' => 'About Us', 'body' => 'Twinning for Health Support Initiative Nigeria (THSIN), RC 66993', 'sort_order' => 1],
                ['section_key' => 'about-intro', 'name' => 'About Intro', 'type' => 'content', 'heading' => 'Who We Are', 'body' => "Twinning for Health Support Initiative Nigeria (THSIN) is a registered Nigerian non-profit organisation (RC 66993) founded in February 2014. We transitioned from the American International Health Alliance (AIHA), which operated in Enugu State from 2009 before transferring its Nigerian programmes and technical expertise to THSIN.\n\nFrom our head office at 112 Ogui Road, Asata, Enugu, we work with government, communities and development partners across Nigeria. Since 2009 we have pioneered Nigeria's Auxiliary Social Work (ASW) training, preparing a community-based cadre to identify, assess and support children in need.", 'image_path' => 'images/thsin/training-18-states-2024/harmonized-report-traini-04.jpg', 'sort_order' => 5],
                ['section_key' => 'vision', 'name' => 'Vision', 'type' => 'content', 'heading' => 'Our Vision', 'body' => 'To collaborate with the Nigerian government to establish a sustainable health and social service system that increases the number and quality of health professionals at the community level.', 'sort_order' => 6],
                ['section_key' => 'core-values', 'name' => 'Core Values', 'type' => 'content', 'heading' => 'Core Values', 'body' => "Accountability — the highest level of ethical behaviour, responsibility and integrity.\nProfessionalism, Teamwork and Excellence — high-standard services through strong collaboration.\nGender and Diversity — respect for gender equity and diversity in every intervention.\nSocial Justice and Equity — championing equality, dignity and good governance for vulnerable children.", 'sort_order' => 7],
                ['section_key' => 'structure', 'name' => 'Organisational Structure', 'type' => 'content', 'heading' => 'Our Structure', 'body' => 'Board of Directors → Executive Director (Justice Ulunta) → Project Manager → departmental leads for Programme, Monitoring & Evaluation, HR & Admin, Finance/Compliance and Internal Audit. THSIN has 16 technical staff and 3 non-technical staff, supported by trained Community Case Managers and community volunteers. THSIN is a registered member of CS-SUNN (Civil Society Scaling Up Nutrition in Nigeria) and AONN (Association of OVC NGOs in Nigeria).', 'sort_order' => 8],
                ['section_key' => 'partner-universities', 'name' => 'Partner Universities', 'type' => 'content', 'heading' => 'Partner Universities & Institutions', 'body' => "THSIN has engaged 14 universities in national social-work curriculum advocacy: University of Lagos, Lagos State University, University of Ibadan, Obafemi Awolowo University, University of Benin, University of Calabar, University of Ilorin, Ladoke Akintola University of Technology, Federal University Lafia, Nasarawa State University, University of Jos, Ebonyi State University, Enugu State University of Science and Technology (ESUT) and Nnamdi Azikiwe University.\n\nCore institutional partners include the University of Nigeria, Nsukka (UNN), Federal School of Social Work, Emene, Benue State University, Makurdi, and Ramat Polytechnic, Maiduguri.", 'sort_order' => 9],
                ['section_key' => 'leader-profile', 'name' => 'Executive Director Welcome', 'type' => 'content', 'heading' => 'Justice Ulunta', 'subheading' => 'Executive Director, THSIN', 'image_path' => 'images/thsin/training-18-states-2024/harmonized-report-traini-01.jpg', 'body' => $leaderBody, 'sort_order' => 12],
                ['section_key' => 'history-card', 'name' => 'History Card', 'type' => 'content', 'heading' => 'Our History', 'body' => '2009: AIHA operates in Enugu and ASW curriculum development begins. February 2014: THSIN is established (RC 66993) as AIHA\'s local Nigerian partner. 2014–present: STEER, SMILE, ASWIP, STRES-W2, 4GATES, ACCESS OVC and the 18-state national ASW training.', 'image_path' => 'images/thsin/borno-stresw2-advocacy/report-stakeholders-foru-01.jpg', 'button_label' => 'Our Projects', 'button_url' => '/projects', 'sort_order' => 13],
                ['section_key' => 'mission-card', 'name' => 'Mandate Card', 'type' => 'content', 'heading' => 'Our Mandate', 'body' => 'Support health and social service systems strengthening and capacity building across Nigeria; support government efforts to create a sustainable, high-quality and accessible health system; and improve community-level social work for vulnerable children in underserved grassroots communities.', 'image_path' => 'images/thsin/training-18-states-2024/harmonized-report-traini-11.jpg', 'button_label' => 'What We Do', 'button_url' => '/what-we-do', 'sort_order' => 14],
                ['section_key' => 'team-heading', 'name' => 'Leadership Heading', 'type' => 'heading', 'heading' => 'Our Leadership', 'body' => 'THSIN is led by its Executive Director, supported by technical and non-technical staff, Community Case Managers and volunteers.', 'sort_order' => 30],
                ['section_key' => 'volunteer-cta', 'name' => 'Partner Call To Action', 'type' => 'content', 'heading' => 'Partner With THSIN', 'body' => 'Work with us to strengthen health and social services for vulnerable children across Nigeria.', 'button_label' => 'Contact Us', 'button_url' => '/contact', 'sort_order' => 70],
            ],
            'causes' => [
                ['section_key' => 'page-header', 'name' => 'What We Do Page Header', 'type' => 'heading', 'heading' => 'What We Do', 'body' => 'Five thematic areas guiding THSIN programmes', 'sort_order' => 1],
                ['section_key' => 'testimonials-heading', 'name' => 'Stories Heading', 'type' => 'heading', 'heading' => 'Success Stories & Testimonials', 'body' => 'Voices from the frontline workers and communities THSIN serves.', 'sort_order' => 50],
                ['section_key' => 'blog-heading', 'name' => 'News Heading', 'type' => 'heading', 'heading' => 'Latest News', 'body' => 'Programme milestones and updates from THSIN.', 'sort_order' => 60],
            ],
            'projects' => [
                ['section_key' => 'page-header', 'name' => 'Projects Page Header', 'type' => 'heading', 'heading' => 'Projects', 'body' => 'Funded projects delivered with government, community and development partners since 2014', 'sort_order' => 1],
            ],
            'events' => [
                ['section_key' => 'page-header', 'name' => 'Events Page Header', 'type' => 'heading', 'heading' => 'Events', 'body' => 'Trainings, advocacy meetings and programme milestones', 'sort_order' => 1],
                ['section_key' => 'events-heading', 'name' => 'Events Heading', 'type' => 'heading', 'heading' => 'Events & Programme Highlights', 'body' => 'Trainings, advocacy meetings and programme milestones.', 'sort_order' => 2],
                ['section_key' => 'blog-heading', 'name' => 'News Heading', 'type' => 'heading', 'heading' => 'Latest News', 'body' => 'Programme milestones and updates from THSIN.', 'sort_order' => 60],
            ],
            'gallery' => [
                ['section_key' => 'page-header', 'name' => 'Gallery Page Header', 'type' => 'heading', 'heading' => 'Gallery', 'body' => 'Real THSIN programme photography, matched to the projects where it was taken', 'sort_order' => 1],
            ],
            'volunteers' => [
                ['section_key' => 'page-header', 'name' => 'Team Page Header', 'type' => 'heading', 'heading' => 'Our Team', 'body' => 'Leadership, staff, Community Case Managers and volunteers', 'sort_order' => 1],
                ['section_key' => 'leader-profile', 'name' => 'Executive Director Welcome', 'type' => 'content', 'heading' => 'Justice Ulunta', 'subheading' => 'Executive Director, THSIN', 'image_path' => 'images/thsin/training-18-states-2024/harmonized-report-traini-01.jpg', 'body' => $leaderBody, 'sort_order' => 12],
                ['section_key' => 'history-card', 'name' => 'History Card', 'type' => 'content', 'heading' => 'Our History', 'body' => 'THSIN was founded in February 2014 (RC 66993), transitioning from AIHA Nigeria operations begun in Enugu in 2009.', 'image_path' => 'images/thsin/borno-stresw2-advocacy/report-stakeholders-foru-01.jpg', 'button_label' => 'Read More', 'button_url' => '/about', 'sort_order' => 13],
                ['section_key' => 'mission-card', 'name' => 'Mandate Card', 'type' => 'content', 'heading' => 'Our Mandate', 'body' => 'We increase the number and quality of community-level social workers serving vulnerable children across Nigeria.', 'image_path' => 'images/thsin/training-18-states-2024/harmonized-report-traini-11.jpg', 'button_label' => 'What We Do', 'button_url' => '/what-we-do', 'sort_order' => 14],
                ['section_key' => 'team-heading', 'name' => 'Leadership Heading', 'type' => 'heading', 'heading' => 'Our Leadership', 'body' => 'THSIN is led by its Executive Director, supported by 16 technical staff, 3 non-technical staff, Community Case Managers and volunteers.', 'sort_order' => 30],
                ['section_key' => 'volunteer-cta', 'name' => 'Partner Call To Action', 'type' => 'content', 'heading' => 'Partner With THSIN', 'body' => 'Work with us to strengthen health and social services for vulnerable children across Nigeria.', 'button_label' => 'Contact Us', 'button_url' => '/contact', 'sort_order' => 70],
            ],
            'blog' => [
                ['section_key' => 'page-header', 'name' => 'News Page Header', 'type' => 'heading', 'heading' => 'News', 'body' => 'Programme milestones and updates from THSIN', 'sort_order' => 1],
                ['section_key' => 'blog-heading', 'name' => 'News Heading', 'type' => 'heading', 'heading' => 'Latest News', 'body' => 'Programme milestones and updates from THSIN.', 'sort_order' => 2],
            ],
            'contact' => [
                ['section_key' => 'page-header', 'name' => 'Contact Page Header', 'type' => 'heading', 'heading' => 'Contact Us', 'body' => 'Partnerships, referrals, training and general enquiries', 'sort_order' => 1],
                ['section_key' => 'contact-intro', 'name' => 'Contact Intro', 'type' => 'content', 'heading' => 'Get in Touch', 'body' => 'Speak with THSIN about partnerships, community referrals, training programmes or project collaboration in Nigeria. Messages submitted here are saved in the admin inbox for follow-up.', 'sort_order' => 5],
            ],
            'not-found' => [
                ['section_key' => 'error-content', 'name' => '404 Error Content', 'type' => 'content', 'heading' => '404', 'subheading' => 'Page Not Found', 'body' => 'The page you were looking for could not be found.', 'button_label' => 'Back to Home', 'button_url' => '/', 'sort_order' => 1],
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
    }

    private function seedThematicAreas(): void
    {
        $areas = [
            [
                'title' => 'Nutrition and Health',
                'slug' => 'nutrition-and-health',
                'image_path' => 'images/thsin/access-ovc-q1-fy24/thsin-access-ovc-project-07.jpg',
                'excerpt' => 'An integrated community-to-facility continuum of care so children and caregivers affected by HIV, TB, malaria and malnutrition stay healthy.',
                'body' => "THSIN builds an integrated community-to-facility continuum of care so children and caregivers living with or affected by HIV/AIDS, tuberculosis, malaria and paediatric malnutrition stay healthy and virally suppressed, aligned with UNAIDS 95-95-95 targets.\n\nKey interventions:\n• HIV risk assessment, testing services and linkage to care through Community Case Managers and partner health facilities.\n• Adherence support, viral-load monitoring and escort services for children living with HIV, including adolescent peer clubs.\n• Early Infant Diagnosis and PMTCT continuum tracking mother–baby pairs.\n• Paediatric growth monitoring, therapeutic nutrition, deworming and Vitamin A.\n• WASH and food security: household handwashing stations, homestead gardening and community food demonstrations.",
            ],
            [
                'title' => 'Gender-Based Violence (GBV) and Post-Violence Care',
                'slug' => 'gender-based-violence-and-post-violence-care',
                'image_path' => 'images/thsin/borno-stresw2-advocacy/report-stakeholders-foru-02.jpg',
                'excerpt' => 'Community safety nets, survivor-centred post-violence care and legal advocacy for women, girls and vulnerable children.',
                'body' => "THSIN safeguards women, girls and vulnerable children through community safety nets, survivor-centred post-violence care and legal advocacy, working with state agencies and grassroots structures to prevent abuse and ensure survivors receive clinical, psychosocial and legal support.\n\nKey interventions:\n• GBV screening during household visits, with emergency clinical care, post-exposure prophylaxis, trauma-informed counselling, safe-shelter placement and legal-aid referral.\n• Community Child Protection Committees monitoring child safety and streamlining referrals.\n• Legal identity and birth registration drives with the National Population Commission — 5,856 children issued birth certificates.\n• Positive parenting, Caregivers' Forums, Adolescent Clubs and gender-norms dialogues.\n• Annual 16 Days of Activism Against Gender-Based Violence campaigns.",
            ],
            [
                'title' => 'Household Economic Strengthening (HES)',
                'slug' => 'household-economic-strengthening',
                'image_path' => 'images/thsin/startup-kits-2022/retirement-presentation--04.jpg',
                'excerpt' => 'Helping indigent caregivers move from emergency relief to self-sustaining micro-enterprises and technical trades.',
                'body' => "Economic vulnerability drives health non-adherence, poor nutrition and family separation. THSIN helps indigent caregivers move from emergency relief to self-sustaining micro-enterprises and technical trades, so households can sustain their children's health and schooling.\n\nKey interventions:\n• Cash transfers guided by Household Economic Vulnerability Assessments, with pre-disbursement counselling.\n• Income-generating activities: market-assessed micro-business assets, financial-literacy and bookkeeping training, and monthly field monitoring.\n• Adolescent vocational skills training through master-craftsperson apprenticeships.\n• Commercial-grade startup toolkits for vocational graduates and registration with the National Directorate of Employment.\n• Village Savings and Loan Associations offering weekly savings, micro-loans and emergency social funds.",
            ],
            [
                'title' => 'Schooled (Education Support)',
                'slug' => 'schooled-education-support',
                'image_path' => 'images/thsin/access-ovc-q2-fy24/thsin-access-ovc-project-01.jpg',
                'excerpt' => 'Removing financial and material barriers so vulnerable children enrol, stay in school and excel at zero cost to indigent households.',
                'body' => "THSIN's Schooled portfolio removes financial and material barriers so orphaned and vulnerable children enrol, stay in school and excel — at zero cost to indigent households — partnering with schools, parents and education authorities.\n\nKey interventions:\n• Institutional school block grants to partner schools in exchange for full tuition and fee waivers for enrolled vulnerable children.\n• School enrolment and re-enrolment of out-of-school children, with attendance and performance follow-up.\n• Scholastic materials: uniforms, school bags, textbooks and exercise books.\n• Examination and scholarship linkages, including JAMB/UTME registration support.",
            ],
            [
                'title' => 'Capacity Building, Systems Strengthening & Workforce Training',
                'slug' => 'capacity-building-systems-strengthening-workforce-training',
                'image_path' => 'images/thsin/training-18-states-2024/harmonized-report-traini-01.jpg',
                'excerpt' => 'Standardised curricula, national certification cohorts and stronger government social-welfare institutions.',
                'body' => "THSIN is an institutional anchor for social-service workforce development in Nigeria, designing standardised curricula, running national certification cohorts and strengthening government social-welfare institutions.\n\nKey interventions:\n• National Auxiliary Social Worker (ASW) certification, pioneering Nigeria's ASW curriculum since 2009.\n• Co-developing harmonised national B.Sc and postgraduate social-work curricula with the NUC, NASOW and NASWE.\n• ICT infrastructure and Learning Resource Centres for social-work training institutions.\n• Local-government systems strengthening and capacity assessments for LGA Social Welfare Departments.\n• Step-down training in vulnerability assessment, care planning, data security and case conferencing.",
            ],
        ];

        foreach ($areas as $index => $area) {
            Cause::query()->updateOrCreate(
                ['slug' => $area['slug']],
                $area + [
                    'goal_amount' => 0,
                    'raised_amount' => 0,
                    'currency' => 'NGN',
                    'status' => 'active',
                    'is_featured' => true,
                    'published_at' => now()->subDays(30 - $index),
                ]
            );
        }
    }

    private function seedProjects(): void
    {
        $projects = [
            [
                'title' => 'ACCESS OVC Project',
                'slug' => 'access-ovc-project',
                'program_area' => 'Nutrition and Health',
                'funder' => 'US CDC / CCFN',
                'partners' => 'Partner health facilities, Enugu State Government, LGA Social Welfare Departments',
                'coverage' => 'Enugu State (Enugu North & South LGAs)',
                'period_label' => '2023–Present',
                'status' => 'active',
                'sort_order' => 1,
                'start_date' => '2023-01-01',
                'image_path' => 'images/thsin/access-ovc-q1-fy24/thsin-access-ovc-project-03.jpg',
                'summary' => 'Comprehensive support for orphans and vulnerable children and their households affected by HIV/AIDS in Enugu State.',
                'description' => "ACCESS combines HIV care and viral-suppression support with nutrition, GBV response, education support and household economic strengthening. Community Case Managers provide household-level case management and linkage to partner health facilities and social services.\n\nThe project continues the community case-management foundation built under the 4GATES OVC project (2020–2023).",
                'achievements' => [
                    '8,603 beneficiaries enrolled and served.',
                    'Children retained in school through school block grants and scholastic support.',
                    'Caregivers supported with income-generating activities, cash transfers and Village Savings and Loan Associations.',
                    'Birth registration, GBV screening and post-violence care linkages for enrolled households.',
                ],
                'gallery' => [
                    ['path' => 'images/thsin/access-ovc-q1-fy24/thsin-access-ovc-project-07.jpg', 'caption' => 'ACCESS OVC household nutrition support, Enugu State'],
                    ['path' => 'images/thsin/access-ovc-q2-fy24/thsin-access-ovc-project-07.jpg', 'caption' => 'Caregiver income-generating activity supported under ACCESS OVC'],
                    ['path' => 'images/thsin/access-ovc-q1-fy24/thsin-access-ovc-project-02.jpg', 'caption' => 'Household poultry enterprise supported under ACCESS OVC'],
                    ['path' => 'images/thsin/access-ovc-q1-fy24/thsin-access-ovc-project-08.jpg', 'caption' => 'Distribution of household support items under ACCESS OVC, Enugu State'],
                ],
            ],
            [
                'title' => 'National Auxiliary Social Work & Community Surveillance Training',
                'slug' => 'national-asw-community-surveillance-training-2024',
                'program_area' => 'Capacity Building, Systems Strengthening & Workforce Training',
                'funder' => 'US CDC / CCFN',
                'partners' => 'APIN, CIHP, ECEWS, IHVN, government and implementing-partner facilitators',
                'coverage' => '18 states across Nigeria',
                'period_label' => 'July–September 2024',
                'status' => 'completed',
                'sort_order' => 2,
                'start_date' => '2024-07-01',
                'end_date' => '2024-09-30',
                'image_path' => 'images/thsin/training-18-states-2024/harmonized-report-traini-04.jpg',
                'summary' => 'National certification training for community case managers as Auxiliary Social Workers across 18 states.',
                'description' => "A national certification programme training community case managers as Auxiliary Social Workers. The curriculum covered social-work ethics, case management, HIV care, GBV/SGBV response and community-based disease surveillance.\n\nIt built on THSIN's Auxiliary Social Work curriculum work dating back to 2009.",
                'achievements' => [
                    '2,000+ community case managers trained and certified across 18 states.',
                    '26% average pre-to-post-test knowledge gain among participants.',
                    'Training delivered with government and implementing-partner facilitators.',
                ],
                'gallery' => [
                    ['path' => 'images/thsin/training-18-states-2024/harmonized-report-traini-11.jpg', 'caption' => 'Case management conference simulation, National ASW Training 2024'],
                    ['path' => 'images/thsin/training-18-states-2024/harmonized-report-traini-01.jpg', 'caption' => 'Group learning session, National ASW Training 2024'],
                    ['path' => 'images/thsin/training-18-states-2024/harmonized-report-traini-06.jpg', 'caption' => 'Training cohort group photograph, National ASW Training 2024'],
                    ['path' => 'images/thsin/training-18-states-2024/harmonized-report-traini-11.jpg', 'caption' => 'Case management session, National ASW Training 2024'],
                ],
            ],
            [
                'title' => 'STRES-W2 Project — Strengthening & Repositioning the Social Welfare Workforce',
                'slug' => 'stres-w2-project',
                'program_area' => 'Capacity Building, Systems Strengthening & Workforce Training',
                'funder' => 'UNICEF Nigeria',
                'partners' => 'Borno State Ministry of Women Affairs and Social Development, Ramat Polytechnic Maiduguri',
                'coverage' => 'Borno & Yobe States',
                'period_label' => 'October 2019–September 2020',
                'status' => 'completed',
                'sort_order' => 3,
                'start_date' => '2019-10-01',
                'end_date' => '2020-09-30',
                'image_path' => 'images/thsin/borno-stresw2-advocacy/report-stakeholders-foru-01.jpg',
                'summary' => 'Competency-based Auxiliary Social Work training for the child-protection workforce in humanitarian settings in North-East Nigeria.',
                'description' => "THSIN adapted its Auxiliary Social Work curriculum to the emergency context and trained frontline staff from government and civil-society agencies, strengthening case management for children and women affected by conflict.",
                'achievements' => [
                    '234 social welfare officers and child-protection workers trained.',
                    'Participants drawn from 19 agencies across Borno and Yobe.',
                    'Training recognised by participants as detailed, practical and immediately applicable to case management.',
                ],
                'gallery' => [
                    ['path' => 'images/thsin/borno-stresw2-advocacy/thsi-stres-w2-end-of-pro-04.jpg', 'caption' => 'STRES-W2 graduates with certificates, Borno State'],
                    ['path' => 'images/thsin/borno-stresw2-advocacy/report-advocacy-meeting--06.jpg', 'caption' => 'STRES-W2 advocacy meeting, Borno State'],
                    ['path' => 'images/thsin/borno-stresw2-advocacy/report-stakeholders-foru-06.jpg', 'caption' => 'STRES-W2 stakeholders forum, Borno State'],
                    ['path' => 'images/thsin/borno-stresw2-advocacy/thsi-stres-w2-end-of-pro-01.jpg', 'caption' => 'Certificate presentation, STRES-W2 Borno'],
                ],
            ],
            [
                'title' => '4GATES OVC Project',
                'slug' => '4gates-ovc-project',
                'program_area' => 'Nutrition and Health',
                'funder' => 'US CDC / CCFN',
                'partners' => 'Partner health facilities, Enugu State Government',
                'coverage' => 'Enugu State',
                'period_label' => '2020–2023',
                'status' => 'completed',
                'sort_order' => 4,
                'start_date' => '2020-01-01',
                'end_date' => '2023-12-31',
                'image_path' => 'images/thsin/startup-kits-2022/retirement-presentation--03.jpg',
                'summary' => 'Four-year OVC programme improving health and wellbeing for vulnerable children and families in Enugu State.',
                'description' => "4GATES focused on HIV case finding, antiretroviral therapy linkage, viral-load suppression, nutrition and GBV prevention. It laid the community case-management foundation continued under ACCESS OVC.",
                'achievements' => [
                    '9,977 beneficiaries enrolled and served.',
                    'HIV risk assessment, testing and linkage to care through community case managers.',
                    'Paediatric nutrition assessment and therapeutic support for malnourished children.',
                    'GBV screening, referral and post-violence care linkages established.',
                ],
                'gallery' => [
                    ['path' => 'images/thsin/startup-kits-2022/retirement-presentation--03.jpg', 'caption' => '4GATES startup-kit presentation to adolescent vocational graduates, Enugu North, 2022'],
                    ['path' => 'images/thsin/startup-kits-2022/retirement-presentation--04.jpg', 'caption' => 'Startup kit handover under the 4GATES OVC project, Enugu North, 2022'],
                    ['path' => 'images/thsin/startup-kits-2022/retirement-presentation--06.jpg', 'caption' => 'Vocational graduates with their startup toolkits, 4GATES OVC project, Enugu North, 2022'],
                ],
            ],
            [
                'title' => 'ASWIP — Auxiliary Social Work Institutionalization Program',
                'slug' => 'aswip-auxiliary-social-work-institutionalization-program',
                'program_area' => 'Capacity Building, Systems Strengthening & Workforce Training',
                'funder' => 'US CDC / CCCRN',
                'partners' => 'Federal Ministry of Women Affairs and Social Development, NUC, NASOW, NASWE, Benue State University, Federal School of Social Work Emene',
                'coverage' => 'Benue, Cross River, Enugu, FCT & Kaduna',
                'period_label' => '2017–2019',
                'status' => 'completed',
                'sort_order' => 5,
                'start_date' => '2017-01-01',
                'end_date' => '2019-12-31',
                'image_path' => null,
                'summary' => 'Embedding Auxiliary Social Work certification within Nigerian institutions of higher learning.',
                'description' => "ASWIP developed a standard ASW certificate curriculum, trained LGA social-welfare officers, and worked with NUC and professional associations to harmonise the national B.Sc and postgraduate social-work curricula. Partner institutions were equipped with ICT facilities to support teaching and learning.",
                'achievements' => [
                    'MoUs signed with Benue State University and Federal School of Social Work, Emene (November 2017).',
                    '110 LGA social-welfare officers trained across five focal states.',
                    'Harmonised B.Sc and postgraduate social-work curricula developed with NUC, NASOW and NASWE.',
                    'ICT equipment provided to Benue State University and FSSW Emene.',
                    'Advocacy visits to 14 universities to scale up social-work training.',
                ],
                'gallery' => [],
            ],
            [
                'title' => 'SMILE Project — Sustainable Mechanisms for Improving Livelihoods & Household Empowerment',
                'slug' => 'smile-project',
                'program_area' => 'Capacity Building, Systems Strengthening & Workforce Training',
                'funder' => 'USAID / Catholic Relief Services (CRS)',
                'partners' => 'State governments and implementing partners',
                'coverage' => 'Benue, Kogi, Edo, Nasarawa & FCT',
                'period_label' => '2015–2018',
                'status' => 'completed',
                'sort_order' => 6,
                'start_date' => '2015-01-01',
                'end_date' => '2018-12-31',
                'image_path' => null,
                'summary' => 'Scaling up care and support services for orphans and vulnerable children across five states.',
                'description' => "THSIN supported SMILE's social-welfare workforce strengthening by adapting Auxiliary Social Work curricula to each state context and rolling out ASW training, building a community-level cadre able to identify, assess and link vulnerable children to services.",
                'achievements' => [
                    'ASW curricula adapted to state contexts in Benue, Kogi, Edo, Nasarawa and FCT.',
                    'ASW workforce training rolled out to support OVC care and support at scale.',
                ],
                'gallery' => [],
            ],
            [
                'title' => 'STEER Project — Systems Transformed for Empowered Action & Enabling Responses',
                'slug' => 'steer-project',
                'program_area' => 'Capacity Building, Systems Strengthening & Workforce Training',
                'funder' => 'USAID / Save the Children & CRS',
                'partners' => 'State governments and implementing partners',
                'coverage' => 'Northern Nigeria',
                'period_label' => '2014–2017',
                'status' => 'completed',
                'sort_order' => 7,
                'start_date' => '2014-01-01',
                'end_date' => '2017-12-31',
                'image_path' => null,
                'summary' => 'Improving the wellbeing of orphans and vulnerable children in Northern Nigeria.',
                'description' => "THSIN supported STEER's social-welfare workforce strengthening through adaptation of Auxiliary Social Work curricula to the Northern context and rollout of ASW training in the region, also strengthening GBV/SGBV response capacity.",
                'achievements' => [
                    'ASW curricula adapted to the Northern Nigeria context.',
                    'ASW training deployed across the region to strengthen OVC wellbeing.',
                    'GBV/SGBV response capacity strengthened among frontline workers.',
                ],
                'gallery' => [],
            ],
        ];

        foreach ($projects as $project) {
            NgoProject::query()->updateOrCreate(
                ['slug' => $project['slug']],
                $project + ['is_published' => true, 'budget_amount' => 0]
            );
        }
    }

    private function seedNews(): void
    {
        $posts = [
            [
                'title' => 'Over 2,000 Community Case Managers Certified as Auxiliary Social Workers Across 18 States',
                'slug' => '2000-community-case-managers-certified-asw-18-states',
                'image_path' => 'images/thsin/training-18-states-2024/harmonized-report-traini-15.jpg',
                'published_at' => '2024-09-30 09:00:00',
                'excerpt' => 'THSIN, with US CDC/CCFN and partners APIN, CIHP, ECEWS and IHVN, trained and certified more than 2,000 community case managers as Auxiliary Social Workers across 18 Nigerian states.',
                'body' => "Between July and September 2024, THSIN delivered a national Auxiliary Social Work and Community Surveillance Training across 18 states, in partnership with the US CDC, CCFN, APIN, CIHP, ECEWS and IHVN. More than 2,000 community case managers were trained and certified in social-work ethics, case management, HIV care, GBV/SGBV response and community-based disease surveillance, recording a 26% average improvement between pre- and post-training assessments.\n\nThe training builds on THSIN's Auxiliary Social Work curriculum, first developed in 2009, which equips community-level workers to identify, assess and link vulnerable children and families to care and support services.",
            ],
            [
                'title' => 'ACCESS OVC: Continuing Comprehensive Support for Vulnerable Children in Enugu',
                'slug' => 'access-ovc-comprehensive-support-enugu',
                'image_path' => 'images/thsin/access-ovc-q2-fy24/thsin-access-ovc-project-01.jpg',
                'published_at' => '2023-06-01 09:00:00',
                'excerpt' => 'Building on the 4GATES programme (2020–2023), THSIN\'s ACCESS OVC project continues integrated health, education, protection and economic support in Enugu North and South.',
                'body' => "THSIN's ACCESS OVC project, supported by the US CDC through CCFN, provides comprehensive services to orphans and vulnerable children and their households in Enugu North and South LGAs. Community Case Managers support HIV care and viral suppression, nutrition, GBV response, school retention and household economic strengthening at household level.\n\nACCESS follows the 4GATES OVC project, which served 9,977 beneficiaries in Enugu State between 2020 and 2023. Together, the two programmes have enrolled and served more than 18,580 beneficiaries.",
            ],
            [
                'title' => '5,856 Children Receive Official Birth Certificates',
                'slug' => '5856-children-receive-birth-certificates',
                'image_path' => null,
                'published_at' => '2023-12-01 09:00:00',
                'excerpt' => 'Working with the National Population Commission, THSIN has secured official birth certificates for 5,856 vulnerable children — 98% of its target cohort.',
                'body' => "A birth certificate is a child's first legal identity, opening access to schooling, healthcare and social protection. Through community-wide birth-registration drives with the National Population Commission (NPoPC), THSIN has helped 5,856 vulnerable children obtain official birth certificates, reaching 98% coverage of its target cohort.\n\nBirth registration sits within THSIN's wider protection work, which includes community Child Protection Committees, positive-parenting programmes and survivor-centred post-violence care.",
            ],
            [
                'title' => 'Institutionalising Auxiliary Social Work in Nigerian Higher Education',
                'slug' => 'institutionalising-auxiliary-social-work-higher-education',
                'image_path' => null,
                'published_at' => '2017-11-30 09:00:00',
                'excerpt' => 'Under ASWIP, THSIN signed MoUs with Benue State University and the Federal School of Social Work, Emene, embedding Auxiliary Social Work certification in higher learning.',
                'body' => "In November 2017, THSIN signed memoranda of understanding with Benue State University and the Federal School of Social Work, Emene, under the Auxiliary Social Work Institutionalization Program (ASWIP), supported by the US CDC through CCCRN. The agreements embed the ASW certificate programme within institutions of higher learning, so community-level social-work training continues beyond project funding.\n\nASWIP also trained 110 local-government social-welfare officers, equipped partner institutions with ICT facilities, and worked with the National Universities Commission, NASOW and NASWE to harmonise Nigeria's social-work curricula.",
            ],
        ];

        foreach ($posts as $post) {
            BlogPost::query()->updateOrCreate(
                ['slug' => $post['slug']],
                $post + ['author' => 'THSIN Communications', 'is_published' => true]
            );
        }
    }

    private function seedEvents(): void
    {
        // Past programme highlights only — no invented future events.
        $events = [
            [
                'title' => 'National ASW & Community Surveillance Training (18 States)',
                'slug' => 'national-asw-training-2024',
                'venue' => 'Training cohorts across 18 states',
                'state' => 'Nationwide',
                'starts_at' => '2024-07-01 09:00:00',
                'ends_at' => '2024-09-30 17:00:00',
                'image_path' => 'images/thsin/training-18-states-2024/harmonized-report-traini-04.jpg',
                'description' => 'Certification training for over 2,000 community case managers as Auxiliary Social Workers, delivered with US CDC/CCFN and partners.',
            ],
            [
                'title' => 'STRES-W2 Stakeholders Forum & Advocacy Meetings, Borno',
                'slug' => 'stres-w2-stakeholders-forum-borno',
                'venue' => 'Maiduguri',
                'state' => 'Borno',
                'starts_at' => '2020-09-01 09:00:00',
                'ends_at' => '2020-09-30 17:00:00',
                'image_path' => 'images/thsin/borno-stresw2-advocacy/report-stakeholders-foru-01.jpg',
                'description' => 'Stakeholders forum and advocacy meetings with government and institutional partners under the UNICEF-funded STRES-W2 project.',
            ],
            [
                'title' => 'Adolescent Vocational Startup Kit Presentation, Enugu North',
                'slug' => 'startup-kit-presentation-enugu-north-2022',
                'venue' => 'Enugu North',
                'state' => 'Enugu',
                'starts_at' => '2022-09-01 09:00:00',
                'ends_at' => '2022-09-30 17:00:00',
                'image_path' => 'images/thsin/startup-kits-2022/retirement-presentation--03.jpg',
                'description' => 'Presentation of commercial-grade startup toolkits to adolescent vocational training graduates.',
            ],
        ];

        foreach ($events as $event) {
            Event::query()->updateOrCreate(['slug' => $event['slug']], $event + ['is_published' => true]);
        }
    }

    private function seedTeamTestimonialsPartners(): void
    {
        TeamMember::query()->updateOrCreate(
            ['name' => 'Justice Ulunta'],
            [
                'role' => 'Executive Director',
                'bio' => 'Executive Director of Twinning for Health Support Initiative Nigeria (THSIN), leading a team of 16 technical staff, 3 non-technical staff, Community Case Managers and volunteers.',
                'image_path' => 'images/thsin/training-18-states-2024/harmonized-report-traini-01.jpg',
                'email' => 'info@tfhsin.org',
                'sort_order' => 1,
                'is_active' => true,
            ]
        );

        // Safeguarding: minors are anonymised (first name only, no surname,
        // no identifiable school or photo). Adult professional testimonials
        // are published with name and role as documented.
        $testimonials = [
            [
                'name' => 'Noam Ludia',
                'role' => 'Case Management Supervisor, CHAD International (STRES-W2, Borno)',
                'quote' => 'THSIN did the largest training in North East Nigeria on Auxiliary Social Work, consisting of 19 agencies and 234 field staff. The training manual content was detailed, updated, and simple to understand. During later training, participants asked facilitators to skip the case management overview because "Twinning has trained us well."',
            ],
            [
                'name' => 'Orbunde Orngu Godwin',
                'role' => 'Life-Skill Facilitator, Goal Prime Organization, Borno (STRES-W2)',
                'quote' => 'Through THSIN\'s practical case-management curriculum, supervised mentoring and community-engagement frameworks, I transformed my field workflow. I now build collaborative trust with local volunteers and deliver structured, dignified child-protection services in Maiduguri Municipal Council.',
            ],
            [
                'name' => 'Chukwuebuka, 15',
                'role' => 'Schooled Education Support, Enugu State',
                'quote' => 'Family financial strain forced me out of junior secondary school into commercial wheelbarrow work. A THSIN case manager identified me during community mapping, arranged my rapid re-enrolment, and covered my school fees, uniforms and books. I am back in the classroom and doing well.',
            ],
            [
                'name' => 'Chibuzo, 15',
                'role' => 'Schooled Education Support, Enugu State',
                'quote' => 'Raised by my elderly grandmother, I frequently missed school because of unpaid levies. THSIN provided a school bag, textbooks and uniforms, and supported my grandmother with an income-generating activity grant. I graduated at the top of my primary school class and earned a full secondary-school scholarship.',
            ],
        ];

        foreach ($testimonials as $index => $testimonial) {
            Testimonial::query()->updateOrCreate(
                ['name' => $testimonial['name']],
                $testimonial + ['image_path' => null, 'sort_order' => $index + 1, 'is_active' => true]
            );
        }

        $partners = [
            'US CDC / PEPFAR',
            'UNICEF Nigeria',
            'USAID',
            'AIHA',
            'Caritas Nigeria / CCFN',
            'Catholic Relief Services (CRS)',
            'Save the Children',
            'CCCRN',
            'APIN Public Health Initiatives',
            'CIHP',
            'ECEWS',
            'IHVN',
            'National Universities Commission (NUC)',
            'NAPTIP',
            'National Population Commission (NPoPC)',
            'FIDA',
            'NASOW',
            'NASWE',
            'University of Nigeria, Nsukka',
            'Federal School of Social Work, Emene',
        ];

        foreach ($partners as $index => $partner) {
            Sponsor::query()->updateOrCreate(
                ['name' => $partner],
                ['logo_path' => null, 'website_url' => null, 'sort_order' => $index + 1, 'is_active' => true]
            );
        }
    }

    private function seedGallery(): void
    {
        // Every photo below was visually reviewed and matched to the project
        // it belongs to. Sensitive medical/HIV-testing and identifiable
        // vulnerable-minor close-ups were held back.
        $items = [
            ['title' => 'National ASW Training participants', 'category' => 'National ASW Training 2024', 'image_path' => 'images/thsin/training-18-states-2024/harmonized-report-traini-04.jpg', 'caption' => 'Participants at the National Auxiliary Social Work Training across 18 states, 2024.'],
            ['title' => 'National ASW Training case management simulation', 'category' => 'National ASW Training 2024', 'image_path' => 'images/thsin/training-18-states-2024/harmonized-report-traini-11.jpg', 'caption' => 'Simulation of a case management conference during the National ASW Training, 2024.'],
            ['title' => 'National ASW Training cohort', 'category' => 'National ASW Training 2024', 'image_path' => 'images/thsin/training-18-states-2024/harmonized-report-traini-06.jpg', 'caption' => 'Training cohort group photograph, National ASW Training 2024.'],
            ['title' => 'ACCESS OVC community group', 'category' => 'ACCESS OVC', 'image_path' => 'images/thsin/access-ovc-q2-fy24/thsin-access-ovc-project-01.jpg', 'caption' => 'ACCESS OVC programme participants and case managers, Enugu State.'],
            ['title' => 'ACCESS OVC nutrition support', 'category' => 'ACCESS OVC', 'image_path' => 'images/thsin/access-ovc-q1-fy24/thsin-access-ovc-project-07.jpg', 'caption' => 'Household nutrition support under the ACCESS OVC project, Enugu State.'],
            ['title' => 'ACCESS OVC caregiver enterprise', 'category' => 'ACCESS OVC', 'image_path' => 'images/thsin/access-ovc-q2-fy24/thsin-access-ovc-project-07.jpg', 'caption' => 'ACCESS OVC programme activity at a community retail shop, Enugu State.'],
            ['title' => 'ACCESS OVC poultry enterprise', 'category' => 'ACCESS OVC', 'image_path' => 'images/thsin/access-ovc-q1-fy24/thsin-access-ovc-project-02.jpg', 'caption' => 'Household poultry enterprise supported under ACCESS OVC.'],
            ['title' => '4GATES startup kits presentation', 'category' => '4GATES OVC Project', 'image_path' => 'images/thsin/startup-kits-2022/retirement-presentation--03.jpg', 'caption' => 'Vocational startup toolkits presented to adolescent graduates under the 4GATES OVC project, Enugu North, 2022.'],
            ['title' => 'Startup kit handover', 'category' => 'Household Economic Strengthening', 'image_path' => 'images/thsin/startup-kits-2022/retirement-presentation--04.jpg', 'caption' => 'Startup kit handover to a vocational training graduate, Enugu North, 2022.'],
            ['title' => 'Startup kit graduates', 'category' => 'Household Economic Strengthening', 'image_path' => 'images/thsin/startup-kits-2022/retirement-presentation--06.jpg', 'caption' => 'Adolescent vocational graduates with their startup toolkits, Enugu North, 2022.'],
            ['title' => 'STRES-W2 stakeholders forum', 'category' => 'STRES-W2 Borno', 'image_path' => 'images/thsin/borno-stresw2-advocacy/report-stakeholders-foru-01.jpg', 'caption' => 'STRES-W2 stakeholders forum group photograph, Borno State.'],
            ['title' => 'STRES-W2 graduates', 'category' => 'STRES-W2 Borno', 'image_path' => 'images/thsin/borno-stresw2-advocacy/thsi-stres-w2-end-of-pro-04.jpg', 'caption' => 'STRES-W2 Auxiliary Social Work graduates with certificates, Borno State.'],
            ['title' => 'STRES-W2 advocacy meeting', 'category' => 'STRES-W2 Borno', 'image_path' => 'images/thsin/borno-stresw2-advocacy/report-advocacy-meeting--06.jpg', 'caption' => 'Advocacy meeting with government partners under STRES-W2, Borno State.'],
            ['title' => 'School support visit', 'category' => 'Schooled (Education Support)', 'image_path' => 'images/thsin/access-ovc-q2-fy24/thsin-access-ovc-project-01.jpg', 'caption' => 'School support visit with pupils and programme staff, Enugu State.'],
        ];

        foreach ($items as $index => $item) {
            GalleryItem::query()->updateOrCreate(
                ['image_path' => $item['image_path']],
                $item + ['sort_order' => $index + 1, 'is_visible' => true]
            );
        }
    }

    private function deactivateDemoPlaceholders(): void
    {
        Cause::query()->whereIn('slug', ['back-to-school-kits', 'clean-water-health-centres', 'women-livelihood-support'])
            ->update(['status' => 'draft', 'is_featured' => false]);

        NgoProject::query()->where('slug', 'rural-education-support')
            ->update(['is_published' => false]);

        BlogPost::query()->whereIn('slug', ['local-giving-communities', 'field-notes-education-program', 'transparent-impact-reporting'])
            ->update(['is_published' => false]);

        Event::query()->whereIn('slug', ['community-health-outreach', 'volunteer-orientation', 'donor-impact-briefing'])
            ->update(['is_published' => false]);

        TeamMember::query()->whereIn('name', ['Amina Bello', 'Chinedu Okafor', 'Mariam Yusuf', 'Tomi Adeyemi'])
            ->update(['is_active' => false]);

        Testimonial::query()->whereIn('name', ['Dr. Funmi Adebayo', 'Ibrahim Musa', 'Grace Eze'])
            ->update(['is_active' => false]);

        Sponsor::query()->whereIn('name', ['Impact Africa Network', 'Demo Bank Foundation', 'Health Access Initiative', 'Education First Trust'])
            ->update(['is_active' => false]);

        GalleryItem::query()->where('image_path', 'like', 'assets/demo-images/%')
            ->update(['is_visible' => false]);
    }
}
