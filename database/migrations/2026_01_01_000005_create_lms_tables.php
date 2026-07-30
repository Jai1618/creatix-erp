<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * LMS Tables: modules, materials, assignments, submissions, quizzes, attempts.
 */
return new class extends Migration
{
    public function up(): void
    {
        // ─── LMS Modules ───────────────────────────────────────────────────
        Schema::create('lms_modules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('order')->default(1);
            $table->unsignedSmallInteger('duration_hours')->nullable();
            $table->boolean('is_published')->default(false)->index();
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['course_id', 'order']);
        });

        // ─── LMS Materials ─────────────────────────────────────────────────
        Schema::create('lms_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained('lms_modules')->cascadeOnDelete();
            $table->foreignId('uploaded_by')->constrained('users')->cascadeOnDelete();
            $table->string('title', 200);
            $table->enum('type', ['video', 'pdf', 'link', 'image', 'audio', 'other'])->default('pdf');
            $table->string('file_path')->nullable();
            $table->string('external_url')->nullable();
            $table->unsignedInteger('file_size_kb')->nullable();
            $table->unsignedSmallInteger('order')->default(1);
            $table->boolean('is_published')->default(false);
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['module_id', 'type']);
        });

        // ─── Assignments ────────────────────────────────────────────────────
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->constrained('batches')->cascadeOnDelete();
            $table->foreignId('module_id')->nullable()->constrained('lms_modules')->nullOnDelete();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->string('title', 200);
            $table->longText('description')->nullable();
            $table->dateTime('due_date')->nullable();
            $table->unsignedTinyInteger('max_marks')->default(100);
            $table->unsignedTinyInteger('pass_marks')->default(40);
            $table->string('attachment_path')->nullable();
            $table->boolean('is_published')->default(false)->index();
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['batch_id', 'due_date']);
        });

        // ─── Assignment Submissions ─────────────────────────────────────────
        Schema::create('assignment_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assignment_id')->constrained('assignments')->cascadeOnDelete();
            $table->foreignId('student_profile_id')->constrained('student_profiles')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->longText('answer_text')->nullable();
            $table->string('file_path')->nullable();
            $table->dateTime('submitted_at')->nullable();
            $table->unsignedTinyInteger('marks_obtained')->nullable();
            $table->text('feedback')->nullable();
            $table->foreignId('graded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('graded_at')->nullable();
            $table->enum('status', ['pending', 'submitted', 'graded', 'late'])->default('pending')->index();
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->unique(['assignment_id', 'student_profile_id']);
            $table->index(['user_id', 'status']);
        });

        // ─── Quizzes ───────────────────────────────────────────────────────
        Schema::create('quizzes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained('lms_modules')->cascadeOnDelete();
            $table->foreignId('batch_id')->nullable()->constrained('batches')->nullOnDelete();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('duration_minutes')->default(30);
            $table->unsignedTinyInteger('total_marks')->default(100);
            $table->unsignedTinyInteger('pass_marks')->default(40);
            $table->unsignedTinyInteger('max_attempts')->default(1);
            $table->json('questions')->nullable();                  // [{q, options[], answer, marks}]
            $table->boolean('is_published')->default(false)->index();
            $table->dateTime('available_from')->nullable();
            $table->dateTime('available_until')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // ─── Quiz Attempts ─────────────────────────────────────────────────
        Schema::create('quiz_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_id')->constrained('quizzes')->cascadeOnDelete();
            $table->foreignId('student_profile_id')->constrained('student_profiles')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('attempt_number')->default(1);
            $table->json('answers')->nullable();                    // [{q_id, chosen_answer}]
            $table->unsignedTinyInteger('marks_obtained')->nullable();
            $table->boolean('is_passed')->nullable();
            $table->dateTime('started_at')->nullable();
            $table->dateTime('submitted_at')->nullable();
            $table->enum('status', ['in_progress', 'completed', 'abandoned'])->default('in_progress');
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->index(['quiz_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_attempts');
        Schema::dropIfExists('quizzes');
        Schema::dropIfExists('assignment_submissions');
        Schema::dropIfExists('assignments');
        Schema::dropIfExists('lms_materials');
        Schema::dropIfExists('lms_modules');
    }
};
