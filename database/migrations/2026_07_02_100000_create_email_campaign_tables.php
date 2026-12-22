<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('email_lists', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('email_tags', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('color')->nullable();
            $table->timestamps();
        });

        Schema::create('email_subscribers', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('state')->nullable();
            $table->string('source')->default('manual');
            $table->string('status')->default('subscribed');
            $table->string('unsubscribe_token')->unique();
            $table->json('metadata')->nullable();
            $table->timestamp('subscribed_at')->nullable();
            $table->timestamp('unsubscribed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('email_list_subscriber', function (Blueprint $table) {
            $table->id();
            $table->foreignId('email_list_id')->constrained()->cascadeOnDelete();
            $table->foreignId('email_subscriber_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['email_list_id', 'email_subscriber_id']);
        });

        Schema::create('email_subscriber_tag', function (Blueprint $table) {
            $table->id();
            $table->foreignId('email_tag_id')->constrained()->cascadeOnDelete();
            $table->foreignId('email_subscriber_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['email_tag_id', 'email_subscriber_id']);
        });

        Schema::create('email_campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('subject');
            $table->string('preview_text')->nullable();
            $table->string('from_name')->default('X-NGO Foundation');
            $table->string('from_email')->default('info@xngo.org.ng');
            $table->string('reply_to')->nullable();
            $table->string('status')->default('draft');
            $table->string('audience_type')->default('all');
            $table->foreignId('email_list_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('email_tag_id')->nullable()->constrained()->nullOnDelete();
            $table->string('banner_image_path')->nullable();
            $table->longText('body')->nullable();
            $table->string('button_label')->nullable();
            $table->string('button_url')->nullable();
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('queued_at')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->unsignedInteger('total_recipients')->default(0);
            $table->unsignedInteger('total_sent')->default(0);
            $table->unsignedInteger('total_opened')->default(0);
            $table->unsignedInteger('total_clicked')->default(0);
            $table->timestamps();
        });

        Schema::create('email_campaign_recipients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('email_campaign_id')->constrained()->cascadeOnDelete();
            $table->foreignId('email_subscriber_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name')->nullable();
            $table->string('email');
            $table->string('status')->default('queued');
            $table->string('tracking_token')->unique();
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('opened_at')->nullable();
            $table->timestamp('clicked_at')->nullable();
            $table->text('failure_reason')->nullable();
            $table->timestamps();
            $table->unique(['email_campaign_id', 'email_subscriber_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('email_campaign_recipients');
        Schema::dropIfExists('email_campaigns');
        Schema::dropIfExists('email_subscriber_tag');
        Schema::dropIfExists('email_list_subscriber');
        Schema::dropIfExists('email_subscribers');
        Schema::dropIfExists('email_tags');
        Schema::dropIfExists('email_lists');
    }
};
