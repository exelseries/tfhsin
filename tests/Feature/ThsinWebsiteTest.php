<?php

namespace Tests\Feature;

use App\Models\NgoProject;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ThsinWebsiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Explicit seed: RefreshDatabase only honours $seed on the first
        // migration pass, so relying on it breaks when another test class
        // (AdminUsersTest) migrates first without seeding.
        $this->seed(\Database\Seeders\NgoDemoSeeder::class);
    }

    public function test_home_page_shows_thsin_identity_and_no_placeholders(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Twinning for Health Support Initiative Nigeria');
        $response->assertSee('RC 66993');
        $response->assertSee('Justice Ulunta');
        $response->assertSee('images/thsin/logo.png', false);
        $response->assertSee('Projects');
        $response->assertDontSee('X-NGO');
        $response->assertDontSee('Amina Bello');
        $response->assertDontSee('xngo.org.ng');
        $response->assertDontSee('Donate Now');
    }

    public function test_what_we_do_page_lists_five_thematic_areas(): void
    {
        $response = $this->get('/what-we-do');

        $response->assertOk();
        $response->assertSee('Nutrition and Health');
        $response->assertSee('Gender-Based Violence');
        $response->assertSee('Household Economic Strengthening');
        $response->assertSee('Schooled');
        $response->assertSee('Capacity Building');
        $response->assertDontSee('Goal:');
    }

    public function test_old_causes_url_redirects_to_what_we_do(): void
    {
        $this->get('/causes')->assertRedirect('/what-we-do');
    }

    public function test_projects_page_and_project_detail_render(): void
    {
        $response = $this->get('/projects');

        $response->assertOk();
        $response->assertSee('ACCESS OVC');
        $response->assertSee('STRES-W2');
        $response->assertSee('National Auxiliary Social Work');

        $project = NgoProject::query()->where('slug', 'access-ovc-project')->firstOrFail();

        $this->get('/projects/'.$project->slug)
            ->assertOk()
            ->assertSee('ACCESS OVC')
            ->assertSee('Enugu');
    }

    public function test_unpublished_project_is_not_public(): void
    {
        $project = NgoProject::query()->create([
            'title' => 'Internal Draft Project',
            'slug' => 'internal-draft-project',
            'status' => 'planned',
            'is_published' => false,
        ]);

        $this->get('/projects/'.$project->slug)->assertNotFound();
        $this->get('/projects')->assertDontSee('Internal Draft Project');
    }

    public function test_contact_page_shows_real_thsin_details(): void
    {
        $this->get('/contact')
            ->assertOk()
            ->assertSee('112 Ogui Road, Asata, Enugu State, Nigeria')
            ->assertSee('info@tfhsin.org')
            ->assertSee('+234 803 431 2049');
    }

    public function test_gallery_news_and_events_render_without_demo_images(): void
    {
        foreach (['/gallery', '/blog', '/events', '/about'] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertDontSee('assets/demo-images', false)
                ->assertDontSee('X-NGO')
                ->assertDontSee('Amina Bello');
        }
    }
}
