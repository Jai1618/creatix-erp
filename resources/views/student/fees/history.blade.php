@extends('student._layout')

@section('title', 'Payment History')
@section('breadcrumb', 'Payment History')

@section('content')

{{-- Summary --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    @foreach([
        ['label'=>'Total Paid','val'=>'₹45,000','icon'=>'payments','col'=>'success-green'],
        ['label'=>'Transactions','val'=>'3','icon'=>'receipt_long','col'=>'primary'],
        ['label'=>'This Month','val'=>'₹15,000','icon'=>'calendar_month','col'=>'secondary'],
        ['label'=>'Pending','val'=>'₹5,000','icon'=>'pending_actions','col'=>'danger-red'],
    ] as $s)
    <div class="stat-card flex flex-col gap-2">
        <div class="flex justify-between items-start">
            <span class="text-[10px] text-on-surface-variant uppercase tracking-wider font-semibold">{{ $s['label'] }}</span>
            <span class="material-symbols-outlined text-{{ $s['col'] }}" style="font-size:18px;">{{ $s['icon'] }}</span>
        </div>
        <div class="text-xl font-headline font-bold text-on-surface">{{ $s['val'] }}</div>
    </div>
    @endforeach
</div>

{{-- Transaction History --}}
<div class="glass-panel rounded-2xl p-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
        <h2 class="text-base font-headline font-semibold text-on-surface">Transaction History</h2>
        <div class="flex gap-2">
            <select class="bg-surface-container border border-surface-border text-on-surface text-xs rounded-lg px-3 py-1.5 focus:outline-none focus:border-primary/50">
                <option>All Years</option>
                <option>2024–25</option>
                <option>2023–24</option>
            </select>
            <button class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-primary/10 border border-primary/20 text-primary text-xs font-semibold hover:bg-primary/20 transition-colors">
                <span class="material-symbols-outlined" style="font-size:14px;">download</span> Export
            </button>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-xs">
            <thead>
                <tr class="border-b border-surface-border">
                    <th class="text-left py-3 text-[10px] font-semibold text-on-surface-variant uppercase tracking-wider pb-3">Receipt No.</th>
                    <th class="text-left py-3 text-[10px] font-semibold text-on-surface-variant uppercase tracking-wider pb-3">Description</th>
                    <th class="text-left py-3 text-[10px] font-semibold text-on-surface-variant uppercase tracking-wider pb-3">Date</th>
                    <th class="text-left py-3 text-[10px] font-semibold text-on-surface-variant uppercase tracking-wider pb-3">Mode</th>
                    <th class="text-right py-3 text-[10px] font-semibold text-on-surface-variant uppercase tracking-wider pb-3">Amount</th>
                    <th class="text-center py-3 text-[10px] font-semibold text-on-surface-variant uppercase tracking-wider pb-3">Status</th>
                    <th class="text-center py-3 text-[10px] font-semibold text-on-surface-variant uppercase tracking-wider pb-3">Receipt</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-surface-border">
                @php
                $transactions = [
                    ['receipt'=>'RCP-2024-0089','desc'=>'Hostel / Activity Fee – Sem 3','date'=>'1 Aug 2024','mode'=>'Online (UPI)','amount'=>'₹15,000','status'=>'success'],
                    ['receipt'=>'RCP-2024-0054','desc'=>'Lab & Library Fee – Sem 3','date'=>'14 Jul 2024','mode'=>'Online (Card)','amount'=>'₹10,000','status'=>'success'],
                    ['receipt'=>'RCP-2024-0031','desc'=>'Tuition Fee – First Half Sem 3','date'=>'30 Jun 2024','mode'=>'Bank Transfer','amount'=>'₹20,000','status'=>'success'],
                    ['receipt'=>'RCP-2024-0012','desc'=>'Tuition Fee – Sem 2','date'=>'10 Jan 2024','mode'=>'Online (UPI)','amount'=>'₹45,000','status'=>'success'],
                    ['receipt'=>'RCP-2023-0088','desc'=>'Tuition Fee – Sem 1','date'=>'5 Aug 2023','mode'=>'Demand Draft','amount'=>'₹45,000','status'=>'success'],
                ];
                @endphp
                @foreach($transactions as $t)
                <tr class="hover:bg-surface-container transition-colors">
                    <td class="py-3 font-mono text-xs text-primary font-semibold">{{ $t['receipt'] }}</td>
                    <td class="py-3 font-medium text-on-surface">{{ $t['desc'] }}</td>
                    <td class="py-3 text-on-surface-variant">{{ $t['date'] }}</td>
                    <td class="py-3">
                        <div class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-on-surface-variant" style="font-size:13px;">
                                {{ str_contains($t['mode'], 'UPI') ? 'smartphone' : (str_contains($t['mode'], 'Card') ? 'credit_card' : 'account_balance') }}
                            </span>
                            <span class="text-on-surface-variant">{{ $t['mode'] }}</span>
                        </div>
                    </td>
                    <td class="py-3 text-right font-bold text-success-green text-sm">{{ $t['amount'] }}</td>
                    <td class="py-3 text-center">
                        <span class="badge bg-success-green/10 text-success-green border border-success-green/20 text-[9px]">
                            <span class="material-symbols-outlined mr-0.5" style="font-size:10px;">check</span> Success
                        </span>
                    </td>
                    <td class="py-3 text-center">
                        <button class="p-1.5 rounded-lg hover:bg-surface-container-high transition-colors" title="Download Receipt">
                            <span class="material-symbols-outlined text-primary hover:text-primary/80 transition-colors" style="font-size:16px;font-variation-settings:'FILL' 0;">download</span>
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="border-t-2 border-surface-border">
                    <td colspan="4" class="py-3 font-semibold text-on-surface text-xs">Total Paid</td>
                    <td class="py-3 text-right font-headline font-bold text-success-green text-base">₹1,35,000</td>
                    <td colspan="2"></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
