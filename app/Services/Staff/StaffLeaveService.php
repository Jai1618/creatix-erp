<?php

namespace App\Services\Staff;

use App\Contracts\Staff\StaffLeaveServiceInterface;
use App\Models\User;
use App\Models\LeaveRequest;
use Carbon\Carbon;

class StaffLeaveService implements StaffLeaveServiceInterface
{
    public function getLeaveData(User $user): array
    {
        $currentYear = Carbon::now()->year;

        // Fetch leave history
        $requests = LeaveRequest::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        // Calculate balances
        $approvedCasual = LeaveRequest::where('user_id', $user->id)
            ->where('type', 'like', '%casual%')
            ->where('status', 'approved')
            ->whereYear('from_date', $currentYear)
            ->sum('total_days');

        $approvedMedical = LeaveRequest::where('user_id', $user->id)
            ->where('type', 'like', '%medical%')
            ->where('status', 'approved')
            ->whereYear('from_date', $currentYear)
            ->sum('total_days');

        $approvedEarned = LeaveRequest::where('user_id', $user->id)
            ->where('type', 'like', '%earned%')
            ->where('status', 'approved')
            ->whereYear('from_date', $currentYear)
            ->sum('total_days');

        $pendingCount = LeaveRequest::where('user_id', $user->id)
            ->where('status', 'pending')
            ->count();

        $casualAvailable = max(0, 12 - (int)$approvedCasual);
        $medicalAvailable = max(0, 10 - (int)$approvedMedical);
        $earnedAvailable = max(0, 20 - (int)$approvedEarned);

        $leaveRequests = $requests->map(function ($req) {
            $statusColor = match ($req->status) {
                'approved' => 'emerald',
                'pending'  => 'amber',
                'rejected' => 'red',
                default    => 'slate',
            };

            $from = Carbon::parse($req->from_date);
            $to = Carbon::parse($req->to_date);
            $datesStr = $from->format('M d') . ($from->ne($to) ? ' - ' . $to->format('M d') : '') . " ({$req->total_days} " . ($req->total_days > 1 ? 'Days' : 'Day') . ")";

            return [
                'id'            => $req->id,
                'type'          => ucfirst($req->type),
                'dates'         => $datesStr,
                'from_date'     => $from->format('Y-m-d'),
                'to_date'       => $to->format('Y-m-d'),
                'reason'        => $req->reason,
                'status'        => ucfirst($req->status),
                'statusColor'   => $statusColor,
                'dateSubmitted' => $req->created_at ? $req->created_at->format('M d, Y') : Carbon::now()->format('M d, Y'),
            ];
        })->toArray();

        return [
            'leaveRequests' => $leaveRequests,
            'quota'         => [
                'casual'   => ['available' => $casualAvailable, 'total' => 12],
                'medical'  => ['available' => $medicalAvailable, 'total' => 10],
                'earned'   => ['available' => $earnedAvailable, 'total' => 20],
                'pending'  => $pendingCount,
            ],
        ];
    }

    public function applyLeave(User $user, array $data): LeaveRequest
    {
        $fromDate = Carbon::parse($data['from_date']);
        $toDate = Carbon::parse($data['to_date']);
        $days = max(1, $fromDate->diffInDays($toDate) + 1);

        $branchId = $user->branch_id ?? 1;

        return LeaveRequest::create([
            'user_id'    => $user->id,
            'branch_id'  => $branchId,
            'type'       => strtolower($data['type']),
            'from_date'  => $fromDate,
            'to_date'    => $toDate,
            'total_days' => $days,
            'reason'     => $data['reason'],
            'status'     => 'pending',
        ]);
    }
}
