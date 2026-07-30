<?php

namespace App\Services\Admin;

use App\Contracts\AdminAuditServiceInterface;
use App\Models\AuditLog;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * AdminActivityService — Manages audit log data & recent activity formatting.
 * SOLID (SRP): Handles audit log retrieval and event recording.
 */
class AdminActivityService implements AdminAuditServiceInterface
{
    public function getPaginatedAuditLogs(int $perPage = 20): LengthAwarePaginator
    {
        return AuditLog::with('user')->latest('id')->paginate($perPage);
    }

    public function getRecentLogs(int $limit = 5): array
    {
        $logs = AuditLog::with('user')->latest('id')->take($limit)->get();

        if ($logs->isNotEmpty()) {
            return $logs->map(function ($log) {
                return [
                    'icon'       => $this->getEventIcon($log->event),
                    'title'      => ucfirst(str_replace('_', ' ', $log->event)),
                    'desc'       => $log->url ? "Action on {$log->url} by " . ($log->user?->name ?? 'System') : ($log->user?->name ?? 'System'),
                    'time'       => $log->created_at ? $log->created_at->diffForHumans() : 'Just now',
                    'color'      => $this->getEventColor($log->event),
                ];
            })->toArray();
        }

        // Default seed activities when table is freshly initialized
        return [
            ['payment', 'Payment Verified', 'for Amit Sharma • Tuition Fee Q1 • Ref #CX-88219', '2 min ago', 'emerald'],
            ['person_add', 'New Registration', 'in Cloud Computing Batch • Sneha Gupta onboarded', '15 min ago', 'indigo'],
            ['assignment', 'Exam Results Published', 'by Prof. Rajesh • Mid-term Web Dev 101 live', '1 hr ago', 'violet'],
            ['qr_code_2', 'QR Attendance Session', 'started for Python Batch Oct-23 • 28/32 scanned', '2 hr ago', 'cyan'],
            ['workspace_premium', 'Certificate Issued', 'to Ravi Kumar • Full Stack Development', '3 hr ago', 'amber'],
        ];
    }

    public function recordEvent(string $event, ?object $model = null, array $old = [], array $new = []): void
    {
        AuditLog::record($event, $model, $old, $new);
    }

    private function getEventIcon(string $event): string
    {
        return match (true) {
            str_contains($event, 'login')    => 'login',
            str_contains($event, 'create')   => 'person_add',
            str_contains($event, 'update')   => 'edit',
            str_contains($event, 'delete')   => 'delete',
            str_contains($event, 'payment')  => 'payment',
            default                          => 'info',
        };
    }

    private function getEventColor(string $event): string
    {
        return match (true) {
            str_contains($event, 'login')    => 'emerald',
            str_contains($event, 'create')   => 'indigo',
            str_contains($event, 'update')   => 'cyan',
            str_contains($event, 'delete')   => 'red',
            str_contains($event, 'payment')  => 'emerald',
            default                          => 'violet',
        };
    }
}
