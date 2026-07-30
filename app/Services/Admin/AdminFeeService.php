<?php

namespace App\Services\Admin;

use App\Contracts\AdminFeeServiceInterface;
use App\Models\FeeInvoice;
use App\Models\FeePayment;

/**
 * AdminFeeService — Manages fee summaries, invoice collections, and payment history.
 */
class AdminFeeService implements AdminFeeServiceInterface
{
    public function getFeeInvoices(?string $status = null): object
    {
        $query = FeeInvoice::with('user')->latest('id');
        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }
        return $query->get();
    }

    public function getFeeStats(): array
    {
        return [
            'total_invoiced' => (float) FeeInvoice::sum('amount'),
            'total_paid'     => (float) FeeInvoice::sum('paid_amount'),
            'total_pending'  => (float) FeeInvoice::whereIn('status', ['pending', 'overdue'])->sum('balance_amount'),
            'overdue_count'  => FeeInvoice::where('status', 'overdue')->count(),
        ];
    }

    public function getRecentPayments(int $limit = 10): object
    {
        return FeePayment::with('user')->latest('id')->take($limit)->get();
    }
}
