<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * All 6 role-specific profile tables in one migration file.
 * Each profile: 1-to-1 with users table.
 * SOLID: separate profile data from auth identity (SRP).
 */
return new class extends Migration
{
    public function up(): void
    {
        // ─── Admin Profile ─────────────────────────────────────────────────
        Schema::create('admin_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('designation', 100)->nullable()->default('Administrator');
            $table->string('employee_id', 50)->nullable()->unique();
            $table->date('joining_date')->nullable();
            $table->json('permissions_override')->nullable(); // extra perms beyond role
            $table->boolean('is_super_admin')->default(false);
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // ─── Teacher Profile ────────────────────────────────────────────────
        Schema::create('teacher_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->string('employee_id', 50)->nullable()->unique();
            $table->string('qualification', 200)->nullable();       // e.g. M.Tech, B.Ed
            $table->string('specialization', 200)->nullable();
            $table->unsignedTinyInteger('experience_years')->default(0);
            $table->date('dob')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->string('phone_alt', 20)->nullable();
            $table->text('address')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('state', 100)->nullable();
            $table->string('pincode', 10)->nullable();
            $table->string('id_proof_type', 50)->nullable();        // aadhaar, pan, etc.
            $table->string('id_proof_path')->nullable();
            $table->string('resume_path')->nullable();
            $table->string('photo_path')->nullable();
            $table->string('bank_account', 30)->nullable();
            $table->string('bank_ifsc', 20)->nullable();
            $table->string('bank_name', 100)->nullable();
            $table->decimal('salary', 10, 2)->nullable();
            $table->date('joining_date')->nullable();
            $table->date('leaving_date')->nullable();
            $table->json('subjects')->nullable();                   // ["Math","Physics"]
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // ─── Student Profile ────────────────────────────────────────────────
        Schema::create('student_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('student_id', 50)->nullable()->unique()->index(); // e.g. STU-2024-001
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->date('dob')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->string('phone', 20)->nullable();
            $table->text('address')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('state', 100)->nullable();
            $table->string('pincode', 10)->nullable();
            // Guardian
            $table->string('guardian_name', 150)->nullable();
            $table->string('guardian_relation', 50)->nullable();    // father, mother, etc.
            $table->string('guardian_phone', 20)->nullable();
            $table->string('guardian_email', 150)->nullable();
            $table->string('guardian_occupation', 100)->nullable();
            // Academics
            $table->string('last_qualification', 200)->nullable();
            $table->string('last_institute', 200)->nullable();
            $table->string('last_percentage', 10)->nullable();
            // Documents
            $table->string('photo_path')->nullable();
            $table->string('id_proof_type', 50)->nullable();
            $table->string('id_proof_path')->nullable();
            $table->string('address_proof_path')->nullable();
            $table->string('qualification_doc_path')->nullable();
            // Status
            $table->enum('admission_status', ['registered', 'enrolled', 'completed', 'dropped'])->default('registered')->index();
            $table->date('admission_date')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['branch_id', 'admission_status']);
        });

        // ─── Staff Profile ──────────────────────────────────────────────────
        Schema::create('staff_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->string('employee_id', 50)->nullable()->unique();
            $table->string('designation', 100)->nullable();
            $table->date('dob')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->string('phone_alt', 20)->nullable();
            $table->text('address')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('state', 100)->nullable();
            $table->string('pincode', 10)->nullable();
            $table->string('id_proof_type', 50)->nullable();
            $table->string('id_proof_path')->nullable();
            $table->string('photo_path')->nullable();
            $table->string('bank_account', 30)->nullable();
            $table->string('bank_ifsc', 20)->nullable();
            $table->string('bank_name', 100)->nullable();
            $table->decimal('salary', 10, 2)->nullable();
            $table->date('joining_date')->nullable();
            $table->date('leaving_date')->nullable();
            // Emergency contact
            $table->string('emergency_contact_name', 150)->nullable();
            $table->string('emergency_contact_phone', 20)->nullable();
            $table->string('emergency_contact_relation', 50)->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // ─── Sales Profile ──────────────────────────────────────────────────
        Schema::create('sales_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('employee_id', 50)->nullable()->unique();
            $table->string('designation', 100)->nullable()->default('Sales Executive');
            $table->date('dob')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->string('phone_alt', 20)->nullable();
            $table->string('territory', 150)->nullable();           // assigned area
            $table->string('team_name', 100)->nullable();
            $table->decimal('monthly_target', 12, 2)->nullable();
            $table->decimal('salary', 10, 2)->nullable();
            $table->date('joining_date')->nullable();
            $table->string('id_proof_type', 50)->nullable();
            $table->string('id_proof_path')->nullable();
            $table->string('photo_path')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // ─── Receptionist / HR Profile ──────────────────────────────────────
        Schema::create('receptionist_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->string('employee_id', 50)->nullable()->unique();
            $table->string('designation', 100)->nullable()->default('Receptionist');
            $table->date('dob')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->string('phone_alt', 20)->nullable();
            $table->enum('shift', ['morning', 'afternoon', 'evening', 'night'])->nullable();
            $table->date('joining_date')->nullable();
            $table->string('id_proof_type', 50)->nullable();
            $table->string('id_proof_path')->nullable();
            $table->string('photo_path')->nullable();
            $table->decimal('salary', 10, 2)->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('receptionist_profiles');
        Schema::dropIfExists('sales_profiles');
        Schema::dropIfExists('staff_profiles');
        Schema::dropIfExists('student_profiles');
        Schema::dropIfExists('teacher_profiles');
        Schema::dropIfExists('admin_profiles');
    }
};
