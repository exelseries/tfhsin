<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ngo_projects', function (Blueprint $table) {
            $table->string('funder')->nullable()->after('program_area');
            $table->text('partners')->nullable()->after('funder');
            $table->string('coverage')->nullable()->after('partners');
            $table->string('period_label')->nullable()->after('coverage');
            $table->json('achievements')->nullable()->after('description');
            $table->json('gallery')->nullable()->after('achievements');
            $table->boolean('is_published')->default(false)->after('status');
            $table->unsignedInteger('sort_order')->default(0)->after('is_published');
        });

        // Public, external-facing downloadable documents only (e.g. approved
        // public reports/profiles). Internal compliance documents stay in
        // compliance_documents and are never listed publicly.
        Schema::create('public_documents', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category')->nullable();
            $table->text('description')->nullable();
            $table->string('file_path')->nullable();
            $table->boolean('is_published')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('public_documents');

        Schema::table('ngo_projects', function (Blueprint $table) {
            $table->dropColumn([
                'funder',
                'partners',
                'coverage',
                'period_label',
                'achievements',
                'gallery',
                'is_published',
                'sort_order',
            ]);
        });
    }
};
