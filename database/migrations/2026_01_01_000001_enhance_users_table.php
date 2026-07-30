<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Enhanced users table.
 * DB-agnostic: uses only Blueprint types supported by SQLite, MySQL, PostgreSQL.
 * SOLID: Single responsibility — user identity only (profiles in separate tables).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 20)->nullable()->after('email');
            $table->string('role', 30)->default('student')->after('phone')->index();
            $table->enum('status', ['active', 'inactive', 'suspended', 'pending'])->default('pending')->after('role');
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete()->after('status');
            $table->string('avatar')->nullable()->after('branch_id');
            $table->boolean('onboarding_completed')->default(false)->after('avatar');
            $table->timestamp('last_login_at')->nullable()->after('onboarding_completed');
            $table->string('last_login_ip', 45)->nullable()->after('last_login_at');
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone', 'role', 'status', 'branch_id', 'avatar',
                'onboarding_completed', 'last_login_at', 'last_login_ip', 'deleted_at',
            ]);
        });
    }
};
