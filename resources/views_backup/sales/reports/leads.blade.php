@extends('sales.layout')
@section('title', 'Lead Conversion Report')
@php $activePage = 'reports-leads'; $pageTitle = 'Lead Conversion Report'; $adminName = 'Sales Executive'; $adminRole = 'Sales Team'; @endphp

@section('content')
<div class="flex items-center justify-between gap-3 mb-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('sales.reports') }}" class="p-2 rounded-lg bg-surface1 border border-white/10 text-slate-400 hover:text-white transition-all">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
        </a>
        <div>
            <h2 class="font-headline text-2xl font-bold text-white">Lead Conversion Report</h2>
            <p class="text-slate-400 text-sm mt-0.5">Detailed breakdown of how leads move through the sales funnel</p>
        </div>
    </div>
    <button onclick="showToast('Exporting...','info')" class="flex items-center gap-2 px-4 py-2 rounded-lg bg-surface1 border border-white/10 text-sm font-semibold hover:bg-white/5 transition-all">
        <span class="material-symbols-outlined text-[18px]">download</span>Export CSV
    </button>
</div>

{{-- Key Metrics --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    @foreach([
        ['Total Leads','450','indigo','people'],
        ['Converted','84','emerald','how_to_reg'],
        ['Lost Leads','48','red','person_off'],
        ['Conversion Rate','18.7%','cyan','percent'],
    ] as [$label,$val,$color,$icon])
    <div class="glass-card rounded-xl p-5">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-slate-400">{{ $label }}</p>
                <p class="text-2xl lg:text-3xl font-headline font-bold text-{{ $color }}-400 mt-1.5">{{ $val }}</p>
            </div>
            <div class="p-2 bg-{{ $color }}-500/10 rounded-xl">
                <span class="material-symbols-outlined text-{{ $color }}-400 text-[20px]">{{ $icon }}</span>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Funnel --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <div class="glass-card rounded-2xl p-6">
        <h4 class="font-headline text-base font-bold text-white mb-5">Conversion Funnel</h4>
        <div class="space-y-4">
            @foreach([
                ['New Leads Received','450','100','indigo'],
                ['Interested / Responded','280','62','violet'],
                ['Demo Attended','120','27','cyan'],
                ['Admission Done','84','19','emerald'],
                ['Lost / Dropped','48','11','red'],
            ] as [$stage,$count,$pct,$color])
            <div>
                <div class="flex justify-between mb-1.5 text-xs">
                    <span class="font-semibold text-slate-300">{{ $stage }}</span>
                    <span class="font-bold text-{{ $color }}-400">{{ $count }} ({{ $pct }}%)</span>
                </div>
                <div class="w-full bg-white/5 h-2.5 rounded-full overflow-hidden">
                    <div class="bg-{{ $color }}-500 h-full rounded-full transition-all" style="width: {{ $pct }}%"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Source-wise Conversion --}}
    <div class="glass-card rounded-2xl p-6">
        <h4 class="font-headline text-base font-bold text-white mb-5">Conversion by Source</h4>
        <div class="overflow-x-auto">
            <table class="w-full text-sm border-collapse">
                <thead>
                    <tr class="border-b border-white/10">
                        <th class="text-left py-2 text-xs text-slate-400 font-bold uppercase">Source</th>
                        <th class="text-right py-2 text-xs text-slate-400 font-bold uppercase">Leads</th>
                        <th class="text-right py-2 text-xs text-slate-400 font-bold uppercase">Converted</th>
                        <th class="text-right py-2 text-xs text-slate-400 font-bold uppercase">Rate</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @foreach([
                        ['Walk-in','120','56','47%','emerald'],
                        ['Referral','80','32','40%','violet'],
                        ['Instagram','150','24','16%','indigo'],
                        ['Facebook','60','8','13%','cyan'],
                        ['Website','40','6','15%','amber'],
                    ] as [$src,$leads,$conv,$rate,$color])
                    <tr>
                        <td class="py-3 text-slate-300 font-medium">{{ $src }}</td>
                        <td class="py-3 text-right text-slate-400">{{ $leads }}</td>
                        <td class="py-3 text-right font-bold text-{{ $color }}-400">{{ $conv }}</td>
                        <td class="py-3 text-right font-bold text-white">{{ $rate }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
