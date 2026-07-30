<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Attendance tables: student daily attendance + staff QR check-in/out.
 */
return new class extends Migration
{
    public function up(): void
    {
        // ─── Student Attendance ─────────────────────────────────────────────
        Schema::create('student_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->constrained('batches')->cascadeOnDelete();
            $table->foreignId('student_profile_id')->constrained('student_profiles')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('marked_by')->constrained('users')->cascadeOnDelete(); // teacher user_id
            $table->date('attendance_date')->index();
            $table->enum('status', ['present', 'absent', 'late', 'excused'])->default('absent')->index();
            $table->text('remarks')->nullable();
            $table->string('subject', 150)->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->unique(['batch_id', 'student_profile_id', 'attendance_date'], 'stu_att_batch_profile_date_uniq');
            $table->index(['user_id', 'attendance_date']);
            $table->index(['batch_id', 'attendance_date', 'status']);
        });

        // ─── Staff Attendance (QR-based) ────────────────────────────────────
        Schema::create('staff_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->date('attendance_date')->index();
            $table->dateTime('check_in_at')->nullable();
            $table->dateTime('check_out_at')->nullable();
            $table->string('check_in_qr_token', 100)->nullable();
            $table->string('check_out_qr_token', 100)->nullable();
            $table->string('check_in_ip', 45)->nullable();
            $table->string('check_out_ip', 45)->nullable();
            $table->unsignedSmallInteger('working_minutes')->nullable();
            $table->enum('status', ['present', 'absent', 'half_day', 'on_leave', 'holiday'])->default('absent')->index();
            $table->text('remarks')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'attendance_date']);
            $table->index(['branch_id', 'attendance_date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_attendances');
        Schema::dropIfExists('student_attendances');
    }
};
