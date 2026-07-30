<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Academic core tables: courses, batches, enrollments, timetable, teacher allocations.
 */
return new class extends Migration
{
    public function up(): void
    {
        // ─── Courses ───────────────────────────────────────────────────────
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->string('name', 200);
            $table->string('code', 50)->unique();
            $table->text('description')->nullable();
            $table->string('category', 100)->nullable();            // e.g. IT, Design, Language
            $table->unsignedSmallInteger('duration_months')->default(6);
            $table->unsignedSmallInteger('total_hours')->nullable();
            $table->decimal('fee_amount', 10, 2)->default(0);
            $table->string('thumbnail_path')->nullable();
            $table->json('syllabus')->nullable();                   // JSON array of topics
            $table->enum('mode', ['offline', 'online', 'hybrid'])->default('offline');
            $table->boolean('is_active')->default(true)->index();
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['branch_id', 'is_active']);
        });

        // ─── Batches ───────────────────────────────────────────────────────
        Schema::create('batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->string('name', 150);                            // e.g. "Web Dev Batch 2024-A"
            $table->string('code', 50)->nullable()->unique();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->time('class_time_start')->nullable();
            $table->time('class_time_end')->nullable();
            $table->json('class_days')->nullable();                 // ["Mon","Wed","Fri"]
            $table->unsignedTinyInteger('max_students')->default(30);
            $table->enum('status', ['upcoming', 'active', 'completed', 'cancelled'])->default('upcoming')->index();
            $table->string('room_number', 50)->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['course_id', 'status']);
            $table->index(['branch_id', 'status']);
        });

        // ─── Batch Student Enrollments ──────────────────────────────────────
        Schema::create('batch_students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->constrained('batches')->cascadeOnDelete();
            $table->foreignId('student_profile_id')->constrained('student_profiles')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->date('enrolled_at')->nullable();
            $table->enum('status', ['active', 'completed', 'dropped', 'transferred'])->default('active')->index();
            $table->unsignedTinyInteger('completion_percentage')->default(0);
            $table->date('completion_date')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->unique(['batch_id', 'student_profile_id']);
            $table->index(['user_id', 'status']);
        });

        // ─── Teacher Batch Allocations ──────────────────────────────────────
        Schema::create('teacher_batch_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->constrained('batches')->cascadeOnDelete();
            $table->foreignId('teacher_profile_id')->constrained('teacher_profiles')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->boolean('is_primary')->default(true);           // primary vs co-teacher
            $table->date('assigned_from')->nullable();
            $table->date('assigned_to')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->index(['batch_id', 'teacher_profile_id']);
        });

        // ─── Timetable Slots ───────────────────────────────────────────────
        Schema::create('timetable_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->constrained('batches')->cascadeOnDelete();
            $table->foreignId('teacher_profile_id')->nullable()->constrained('teacher_profiles')->nullOnDelete();
            $table->enum('day_of_week', ['monday','tuesday','wednesday','thursday','friday','saturday','sunday']);
            $table->time('start_time');
            $table->time('end_time');
            $table->string('subject', 150)->nullable();
            $table->string('room', 50)->nullable();
            $table->enum('type', ['lecture', 'lab', 'tutorial', 'exam'])->default('lecture');
            $table->boolean('is_active')->default(true);
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->index(['batch_id', 'day_of_week']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('timetable_slots');
        Schema::dropIfExists('teacher_batch_allocations');
        Schema::dropIfExists('batch_students');
        Schema::dropIfExists('batches');
        Schema::dropIfExists('courses');
    }
};
