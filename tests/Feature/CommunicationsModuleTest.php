<?php

namespace Tests\Feature;

use App\Jobs\SendCampaignEmail;
use App\Models\ContactMessage;
use App\Models\EmailCampaign;
use App\Models\EmailCampaignRecipient;
use App\Models\EmailList;
use App\Models\EmailSubscriber;
use App\Models\User;
use App\Services\EmailCampaignService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class CommunicationsModuleTest extends TestCase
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

    public function test_communications_admin_pages_render_for_admin(): void
    {
        $admin = User::query()->where('email', 'admin@tfhsin.org')->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk();

        $this->actingAs($admin)
            ->get('/admin/email-subscribers')
            ->assertOk();

        $this->actingAs($admin)
            ->get('/admin/email-lists')
            ->assertOk();

        $this->actingAs($admin)
            ->get('/admin/email-tags')
            ->assertOk();

        $this->actingAs($admin)
            ->get('/admin/email-campaigns')
            ->assertOk();

        $this->actingAs($admin)
            ->get('/admin/email-campaign-recipients')
            ->assertOk();

        $this->actingAs($admin)
            ->get('/admin/contact-messages')
            ->assertOk();
    }

    public function test_public_newsletter_signup_creates_subscriber(): void
    {
        $this->get('/newsletter')->assertOk();

        $this->post('/newsletter', [
            'name' => 'New Supporter',
            'email' => 'new-supporter@example.com',
            'phone' => '+234 803 200 0000',
            'state' => 'Oyo',
        ])->assertRedirect();

        $this->assertDatabaseHas('email_subscribers', [
            'email' => 'new-supporter@example.com',
            'status' => 'subscribed',
            'source' => 'public_newsletter_form',
        ]);
    }

    public function test_public_contact_form_creates_admin_message(): void
    {
        $this->get('/contact')->assertOk();

        $this->post('/contact', [
            'name' => 'Partner Desk',
            'email' => 'partner@example.org',
            'phone' => '+234 803 200 1111',
            'subject' => 'Partnership enquiry',
            'message' => 'We would like to discuss a community health partnership.',
        ])->assertRedirect();

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'partner@example.org',
            'status' => 'new',
            'source' => 'website_contact_form',
        ]);

        $this->assertSame(1, ContactMessage::query()->where('email', 'partner@example.org')->count());
    }

    public function test_campaign_queue_prepares_recipients_and_jobs(): void
    {
        Queue::fake();

        $list = EmailList::query()->create([
            'name' => 'THSIN Updates',
            'slug' => 'thsin-updates',
            'is_active' => true,
        ]);

        foreach (range(1, 4) as $number) {
            $subscriber = EmailSubscriber::query()->create([
                'name' => "Supporter {$number}",
                'email' => "supporter{$number}@example.com",
                'status' => 'subscribed',
                'source' => 'test',
            ]);
            $list->subscribers()->attach($subscriber->id);
        }

        $campaign = EmailCampaign::query()->create([
            'name' => 'THSIN Programme Update',
            'subject' => 'THSIN programme update',
            'from_name' => 'THSIN',
            'from_email' => 'info@tfhsin.org',
            'status' => 'draft',
            'audience_type' => 'list',
            'email_list_id' => $list->id,
            'body' => 'Programme update from THSIN.',
            'button_label' => 'What We Do',
            'button_url' => '/what-we-do',
]);

        $count = app(EmailCampaignService::class)->queueCampaign($campaign);

        $this->assertSame(4, $count);
        $this->assertDatabaseCount('email_campaign_recipients', 4);
        Queue::assertPushed(SendCampaignEmail::class, 4);

        $recipient = EmailCampaignRecipient::query()->firstOrFail();

        $this->get("/mail/open/{$recipient->tracking_token}.png")
            ->assertOk();

        $this->assertNotNull($recipient->fresh()->opened_at);

        $this->get('/mail/click/'.$recipient->tracking_token.'?url='.base64_encode('/what-we-do'))
            ->assertRedirect(url('/what-we-do'));

        $this->assertNotNull($recipient->fresh()->clicked_at);
    }
}
