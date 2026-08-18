<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Website Content Tables:
 * hero_slides, testimonials, faqs, gallery_images, site_settings
 *
 * SOLID Notes:
 * - Each table maps 1:1 to a Model and Service — SRP guaranteed.
 * - sort_order on every table → future drag-drop reordering without schema change (OCP).
 * - deleted_at (SoftDeletes) on content tables → data recovery without new migration.
 * - site_settings is a key-value store → infinitely extensible without new columns (OCP).
 */
return new class extends Migration
{
    public function up(): void
    {
        // ─── Hero Slides ──────────────────────────────────────────────────────
        Schema::create('hero_slides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->nullable()->constrained('courses')->nullOnDelete();
            $table->string('title', 200);
            $table->string('headline', 300);
            $table->string('highlight_text', 200)->nullable();
            $table->text('subtitle')->nullable();
            $table->string('tag_text', 200)->nullable();       // e.g. "🚀 Flagship Tech Bootcamp 2026"
            $table->string('badge_text', 200)->nullable();     // e.g. "98.4% Placement Track Record"
            $table->string('bg_image_url')->nullable();
            $table->string('accent_color', 20)->default('#00A3FF');
            $table->json('tech_badges')->nullable();           // ["React", "Node.js", "Docker"]
            $table->json('stats')->nullable();                 // [{"label":"Highest Package","value":"32 LPA"}]
            $table->string('rating_text', 100)->nullable();   // "4.95/5 (420+ Reviews)"
            $table->string('next_batch_date', 100)->nullable(); // "Sep 1, 2026"
            $table->unsignedSmallInteger('sort_order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['is_active', 'sort_order']);
        });

        // ─── Testimonials ─────────────────────────────────────────────────────
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->nullable()->constrained('courses')->nullOnDelete();
            $table->string('name', 150);
            $table->string('role', 150)->nullable();           // e.g. "Senior SDE at Google"
            $table->string('company', 150)->nullable();
            $table->string('avatar_url')->nullable();
            $table->text('content');
            $table->decimal('rating', 3, 1)->default(5.0);    // 1.0 – 5.0
            $table->year('batch_year')->nullable();
            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedSmallInteger('sort_order')->default(0)->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['is_active', 'is_featured', 'sort_order']);
        });

        // ─── FAQs ─────────────────────────────────────────────────────────────
        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('question', 500);
            $table->text('answer');
            $table->enum('category', ['general', 'admission', 'fee', 'course', 'placement'])
                  ->default('general')
                  ->index();
            $table->unsignedSmallInteger('sort_order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();

            $table->index(['category', 'is_active', 'sort_order']);
        });

        // ─── Gallery Images ───────────────────────────────────────────────────
        Schema::create('gallery_images', function (Blueprint $table) {
            $table->id();
            $table->string('image_url');
            $table->string('caption', 300)->nullable();
            $table->enum('category', ['campus', 'events', 'labs', 'placement', 'graduation'])
                  ->default('campus')
                  ->index();
            $table->unsignedSmallInteger('sort_order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();

            $table->index(['category', 'is_active', 'sort_order']);
        });

        // ─── Site Settings (Key-Value Store) ──────────────────────────────────
        // OCP: Add new settings without schema changes — just insert new rows.
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 100)->unique();              // e.g. 'total_students'
            $table->text('value')->nullable();
            $table->enum('type', ['text', 'number', 'boolean', 'json'])->default('text');
            $table->string('group', 50)->default('general')->index(); // stats|contact|social|seo
            $table->string('label', 200);                      // Human-readable label for admin UI
            $table->string('description', 500)->nullable();    // Help text in admin UI
            $table->timestamps();

            $table->index(['group', 'key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
        Schema::dropIfExists('gallery_images');
        Schema::dropIfExists('faqs');
        Schema::dropIfExists('testimonials');
        Schema::dropIfExists('hero_slides');
    }
};
