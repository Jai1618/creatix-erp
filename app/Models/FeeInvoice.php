<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FeeInvoice extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'invoice_number',
        'student_profile_id',
        'user_id',
        'course_id',
        'batch_id',
        'fee_plan_id',
        'fee_discount_id',
        'base_amount',
        'discount_amount',
        'tax_amount',
        'net_amount',
        'paid_amount',
        'balance_amount',
        'status',
        'due_date',
        'issued_date',
        'notes',
        'meta',
    ];

    protected function casts(): array
    {
        return [
            'base_amount'     => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'tax_amount'      => 'decimal:2',
            'net_amount'      => 'decimal:2',
            'paid_amount'     => 'decimal:2',
            'balance_amount'  => 'decimal:2',
            'due_date'        => 'date',
            'issued_date'     => 'date',
            'meta'            => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function studentProfile(): BelongsTo
    {
        return $this->belongsTo(StudentProfile::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    public function feePlan(): BelongsTo
    {
        return $this->belongsTo(FeePlan::class);
    }

    public function feeDiscount(): BelongsTo
    {
        return $this->belongsTo(FeeDiscount::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(FeePayment::class, 'invoice_id');
    }
}
