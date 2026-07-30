<?php

namespace App\Contracts;

/**
 * AdminFeeServiceInterface — Contract for fee management and receipts summaries.
 */
interface AdminFeeServiceInterface
{
    public function getFeeInvoices(?string $status = null): object;
    public function getFeeStats(): array;
    public function getRecentPayments(int $limit = 10): object;
}
