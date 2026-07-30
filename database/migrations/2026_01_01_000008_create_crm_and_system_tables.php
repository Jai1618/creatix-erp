<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * CRM tables: leads and follow-ups.
 * Other system tables: certificates, placement, notifications, leaves, onboarding, audit.
 */
return new class extends Migration
{
    public function up(): void
    {
        // ─── Leads (CRM) ───────────────────────────────────────────────────
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete(); // sales/receptionist
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->string('name', 150);
            $table->string('email', 150)->nullable()->index();
            $table->string('phone', 20)->index();
            $table->string('city', 100)->nullable();
            $table->string('source', 100)->nullable();              // walk-in, social, referral, website
            $table->foreignId('course_id')->nullable()->constrained('courses')->nullOnDelete();
            $table->enum('status', ['new', 'contacted', 'interested', 'not_interested', 'converted', 'lost'])->default('new')->index();
            $table->date('next_followup_date')->nullable()->index();
            $table->text('notes')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['branch_id', 'status']);
            $table->index(['assigned_to', 'status']);
        });

        // ─── Lead Follow-ups ────────────────────────────────────────────────
        Schema::create('lead_followups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained('leads')->cascadeOnDelete();
            $table->foreignId('done_by')->constrained('users')->cascadeOnDelete();
            $table->enum('type', ['call', 'email', 'sms', 'walk_in', 'whatsapp', 'other'])->default('call');
            $table->text('notes')->nullable();
            $table->enum('outcome', ['interested', 'not_interested', 'callback', 'converted', 'no_response'])->nullable();
            $table->date('next_followup_date')->nullable();
            $table->dateTime('followed_up_at');
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->index(['lead_id', 'followed_up_at']);
        });

        // ─── Certificates ───────────────────────────────────────────────────
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_profile_id')->constrained('student_profiles')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->foreignId('batch_id')->nullable()->constrained('batches')->nullOnDelete();
            $table->string('certificate_number', 100)->unique();
            $table->string('type', 100)->default('completion');     // completion, excellence, etc.
            $table->date('issued_date');
            $table->string('file_path')->nullable();
            $table->boolean('is_revoked')->default(false);
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->index(['student_profile_id', 'type']);
        });

        // ─── Placement Records ──────────────────────────────────────────────
        Schema::create('placement_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_profile_id')->constrained('student_profiles')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('course_id')->nullable()->constrained('courses')->nullOnDelete();
            $table->string('company_name', 200)->nullable();
            $table->string('job_role', 150)->nullable();
            $table->string('job_location', 150)->nullable();
            $table->decimal('package_lpa', 6, 2)->nullable();      // salary in LPA
            $table->date('joining_date')->nullable();
            $table->enum('status', ['resume_prepared', 'applied', 'interview', 'offered', 'placed', 'not_placed'])->default('resume_prepared')->index();
            $table->string('resume_path')->nullable();
            $table->text('remarks')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
        });

        // ─── Notifications (in-app) ─────────────────────────────────────────
        Schema::create('user_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('type', 100);                           // 'fee_reminder', 'attendance_alert'
            $table->string('title', 200);
            $table->text('body')->nullable();
            $table->json('data')->nullable();
            $table->boolean('is_read')->default(false)->index();
            $table->timestamp('read_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'is_read']);
            $table->index(['user_id', 'type']);
        });

        // ─── Leave Requests ─────────────────────────────────────────────────
        Schema::create('leave_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('type', 100)->default('casual');        // casual, medical, earned
            $table->date('from_date');
            $table->date('to_date');
            $table->unsignedTinyInteger('total_days')->default(1);
            $table->text('reason')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected', 'cancelled'])->default('pending')->index();
            $table->text('admin_remarks')->nullable();
            $table->dateTime('actioned_at')->nullable();
            $table->string('document_path')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['branch_id', 'status']);
        });

        // ─── Onboarding Steps ───────────────────────────────────────────────
        Schema::create('onboarding_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('role', 30);
            $table->json('completed_steps')->nullable();            // [1, 2, 3]
            $table->unsignedTinyInteger('current_step')->default(1);
            $table->unsignedTinyInteger('total_steps')->default(3);
            $table->boolean('is_complete')->default(false)->index();
            $table->timestamp('completed_at')->nullable();
            $table->json('form_data')->nullable();                  // cached intermediate form data
            $table->timestamps();
        });

        // ─── Audit Logs ─────────────────────────────────────────────────────
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('user_role', 30)->nullable();
            $table->string('event', 100)->index();                  // 'user.created', 'fee.updated'
            $table->string('model_type', 100)->nullable();
            $table->unsignedBigInteger('model_id')->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->string('url')->nullable();
            $table->string('method', 10)->nullable();
            $table->json('meta')->nullable();
            $table->timestamp('created_at')->nullable()->index();

            $table->index(['model_type', 'model_id']);
            $table->index(['user_id', 'event']);
        });

        // ─── Login Attempts (Brute-force protection) ────────────────────────
        Schema::create('login_attempts', function (Blueprint $table) {
            $table->id();
            $table->string('email', 150)->index();
            $table->string('ip_address', 45)->index();
            $table->string('role', 30)->nullable();
            $table->boolean('was_successful')->default(false);
            $table->string('user_agent')->nullable();
            $table->timestamp('attempted_at')->index();

            $table->index(['email', 'ip_address']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('login_attempts');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('onboarding_steps');
        Schema::dropIfExists('leave_requests');
        Schema::dropIfExists('user_notifications');
        Schema::dropIfExists('placement_records');
        Schema::dropIfExists('certificates');
        Schema::dropIfExists('lead_followups');
        Schema::dropIfExists('leads');
    }
};
