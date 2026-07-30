<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fee Management tables: plans, invoices, payments, discounts.
 */
return new class extends Migration
{
    public function up(): void
    {
        // ─── Fee Plans ─────────────────────────────────────────────────────
        Schema::create('fee_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->string('name', 150);                            // "Full Payment", "EMI 3", etc.
            $table->enum('type', ['full', 'installment', 'custom'])->default('full');
            $table->decimal('total_amount', 10, 2);
            $table->unsignedTinyInteger('installments')->default(1);
            $table->json('installment_schedule')->nullable();       // [{due_date, amount}]
            $table->boolean('is_active')->default(true)->index();
            $table->json('meta')->nullable();
            $table->timestamps();
        });

        // ─── Fee Discounts ─────────────────────────────────────────────────
        Schema::create('fee_discounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->string('name', 150);
            $table->string('code', 50)->unique()->nullable();
            $table->enum('type', ['percentage', 'fixed'])->default('percentage');
            $table->decimal('value', 8, 2);                        // percent or flat amount
            $table->decimal('max_amount', 10, 2)->nullable();
            $table->date('valid_from')->nullable();
            $table->date('valid_until')->nullable();
            $table->unsignedSmallInteger('max_uses')->nullable();
            $table->unsignedSmallInteger('used_count')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->json('meta')->nullable();
            $table->timestamps();
        });

        // ─── Fee Invoices ──────────────────────────────────────────────────
        Schema::create('fee_invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number', 50)->unique();
            $table->foreignId('student_profile_id')->constrained('student_profiles')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->foreignId('batch_id')->nullable()->constrained('batches')->nullOnDelete();
            $table->foreignId('fee_plan_id')->nullable()->constrained('fee_plans')->nullOnDelete();
            $table->foreignId('fee_discount_id')->nullable()->constrained('fee_discounts')->nullOnDelete();
            $table->decimal('base_amount', 10, 2);
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->decimal('tax_amount', 10, 2)->default(0);
            $table->decimal('net_amount', 10, 2);
            $table->decimal('paid_amount', 10, 2)->default(0);
            $table->decimal('balance_amount', 10, 2)->default(0);
            $table->enum('status', ['pending', 'partial', 'paid', 'overdue', 'cancelled'])->default('pending')->index();
            $table->date('due_date')->nullable();
            $table->date('issued_date')->nullable();
            $table->text('notes')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['student_profile_id', 'status']);
            $table->index(['user_id', 'status']);
        });

        // ─── Fee Payments (Receipts) ────────────────────────────────────────
        Schema::create('fee_payments', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_number', 50)->unique();
            $table->foreignId('invoice_id')->constrained('fee_invoices')->cascadeOnDelete();
            $table->foreignId('student_profile_id')->constrained('student_profiles')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('collected_by')->constrained('users')->cascadeOnDelete();
            $table->decimal('amount', 10, 2);
            $table->enum('mode', ['cash', 'upi', 'card', 'bank_transfer', 'cheque', 'online'])->default('cash');
            $table->string('transaction_id', 100)->nullable();
            $table->string('bank_reference', 100)->nullable();
            $table->dateTime('paid_at');
            $table->enum('status', ['success', 'pending', 'failed', 'refunded'])->default('success')->index();
            $table->text('remarks')->nullable();
            $table->string('receipt_path')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->index(['invoice_id', 'status']);
            $table->index(['user_id', 'paid_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fee_payments');
        Schema::dropIfExists('fee_invoices');
        Schema::dropIfExists('fee_discounts');
        Schema::dropIfExists('fee_plans');
    }
};
