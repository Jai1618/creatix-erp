@extends('sales.layout')
@section('title', 'Sales Dashboard')
@php $activePage = 'dashboard'; $pageTitle = 'Sales Dashboard'; $adminName = 'Sales Executive'; $adminRole = 'Sales Team'; @endphp

@section('content')
{{-- Page Header --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
    <div>
        <h2 class="font-headline text-2xl lg:text-3xl font-bold text-white">Sales Dashboard</h2>
        <p class="text-slate-400 text-sm mt-1 flex items-center gap-2">
            <span class="material-symbols-outlined text-[16px]">calendar_today</span>
            <span id="currentDate">Loading...</span>
            &nbsp;·&nbsp; Real-time sales metrics
        </p>
    </div>
    <div class="flex items-center gap-3">
        <button class="flex items-center gap-2 px-4 py-2 rounded-lg bg-surface1 border border-white/10 text-sm font-semibold hover:bg-white/5 transition-all">
            <span class="material-symbols-outlined text-[16px]">calendar_today</span>Today
        </button>
        <button onclick="window.location='{{ route('sales.leads') }}#new'"
            class="flex items-center gap-2 px-4 py-2 rounded-lg bg-primary text-white text-sm font-bold shadow-lg shadow-indigo-500/20 hover:scale-[1.02] active:scale-95 transition-all">
            <span class="material-symbols-outlined text-[16px]">add</span>New Lead
        </button>
    </div>
</div>

{{-- Stat Grid (8 Cards) --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6 mb-8">
    @foreach([
        ['Today\'s Leads',       '42',    '+15% from yesterday',   'person_add',            'indigo',  'trending_up',  'success'],
        ['Follow-ups Due',       '18',    '5 high priority',       'phone_in_talk',         'amber',   'priority_high','warning'],
        ['Demo Visits',          '8',     '3 completed today',     'co_present',            'violet',  'check_circle', 'slate'],
        ['Admissions (Today)',   '5',     '₹75,000 revenue generated','verified_user',       'emerald', 'trending_up',  'success'],
        ['Monthly Target',       '65%',   'Goal: 150 Admissions',  'track_changes',         'primary', 'bar_chart',    'success'],
        ['Conversion Rate',      '12.5%', '+2.1% this week',       'percent',               'cyan',    'trending_up',  'success'],
        ['Pipeline Value',       '₹4.2L', 'Expected revenue',      'account_balance_wallet','teal',    'insights',     'slate'],
        ['Lost Leads',           '14',    'Mostly fee issues',     'person_off',            'red',     'trending_down','danger'],
    ] as [$label, $value, $sub, $icon, $color, $trendIcon, $trendColor])
    <div class="glass-card rounded-xl p-5 relative overflow-hidden group cursor-default">
        <div class="absolute -right-4 -top-4 w-20 h-20 bg-{{ $color }}-500/10 rounded-full blur-2xl group-hover:bg-{{ $color }}-500/20 transition-colors"></div>
        <div class="flex items-start justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-slate-400">{{ $label }}</p>
                <h3 class="font-headline text-3xl lg:text-4xl font-bold text-white mt-2 mb-2">{{ $value }}</h3>
                <div class="flex items-center gap-1.5 text-{{ $trendColor === 'success' ? 'emerald' : ($trendColor === 'warning' ? 'amber' : ($trendColor === 'danger' ? 'red' : 'slate')) }}-400">
                    <span class="material-symbols-outlined text-sm">{{ $trendIcon }}</span>
                    <span class="text-xs font-semibold">{{ $sub }}</span>
                </div>
            </div>
            <div class="p-2.5 bg-{{ $color === 'primary' ? 'indigo' : $color }}-500/10 rounded-xl shrink-0">
                <span class="material-symbols-outlined text-{{ $color === 'primary' ? 'indigo' : $color }}-400 text-[22px]">{{ $icon }}</span>
            </div>
        </div>
        @if($label === 'Monthly Target')
        <div class="mt-3 w-full bg-white/5 h-1.5 rounded-full">
            <div class="bg-indigo-500 h-full rounded-full transition-all" style="width:65%"></div>
        </div>
        @endif
    </div>
    @endforeach
</div>

{{-- Charts Row --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    {{-- Lead Source Chart --}}
    <div class="glass-card rounded-2xl p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h4 class="font-headline text-lg font-bold text-white">Lead Sources</h4>
                <p class="text-xs text-slate-500 mt-0.5">Where are leads coming from?</p>
            </div>
            <select class="bg-surface1 border border-white/10 text-slate-300 text-xs font-semibold rounded-lg px-3 py-1.5 focus:ring-primary/50">
                <option>This Month</option><option>Last Month</option>
            </select>
        </div>
        <div class="flex items-center gap-8">
            <div class="relative w-40 h-40 shrink-0">
                <svg class="w-full h-full -rotate-90" viewBox="0 0 36 36">
                    <circle cx="18" cy="18" r="15.9155" fill="transparent" stroke="rgba(255,255,255,0.05)" stroke-width="3.5"/>
                    <circle cx="18" cy="18" r="15.9155" fill="transparent" stroke="#6366F1" stroke-width="3.5" stroke-dasharray="45 55" stroke-dashoffset="0"/>
                    <circle cx="18" cy="18" r="15.9155" fill="transparent" stroke="#10B981" stroke-width="3.5" stroke-dasharray="25 75" stroke-dashoffset="-45"/>
                    <circle cx="18" cy="18" r="15.9155" fill="transparent" stroke="#F59E0B" stroke-width="3.5" stroke-dasharray="20 80" stroke-dashoffset="-70"/>
                    <circle cx="18" cy="18" r="15.9155" fill="transparent" stroke="#06B6D4" stroke-width="3.5" stroke-dasharray="10 90" stroke-dashoffset="-90"/>
                </svg>
                <div class="absolute inset-0 flex flex-col items-center justify-center">
                    <span class="font-headline text-3xl font-bold text-white">450</span>
                    <span class="text-[9px] font-bold text-slate-500 uppercase tracking-wider">Total</span>
                </div>
            </div>
            <div class="flex-1 space-y-3">
                @foreach([['Instagram Ads','45%','indigo'],['Walk-in','25%','emerald'],['Referral','20%','amber'],['Website','10%','cyan']] as [$label,$val,$c])
                <div>
                    <div class="flex justify-between items-center mb-1">
                        <span class="flex items-center gap-2 text-xs text-slate-400 font-medium">
                            <span class="w-2 h-2 rounded-full bg-{{ $c }}-500"></span>{{ $label }}
                        </span>
                        <span class="text-xs font-bold text-white">{{ $val }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Sales Funnel --}}
    <div class="glass-card rounded-2xl p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h4 class="font-headline text-lg font-bold text-white">Sales Funnel</h4>
                <p class="text-xs text-slate-500 mt-0.5">Conversion stages</p>
            </div>
            <select class="bg-surface1 border border-white/10 text-slate-300 text-xs font-semibold rounded-lg px-3 py-1.5 focus:ring-primary/50">
                <option>This Month</option>
            </select>
        </div>
        <div class="space-y-4">
            @foreach([
                ['New Leads', 450, 100, 'indigo'],
                ['Interested', 280, 62, 'violet'],
                ['Demo Scheduled', 150, 33, 'cyan'],
                ['Admissions', 56, 12.5, 'emerald']
            ] as [$stage, $count, $pct, $color])
            <div class="relative pt-1">
                <div class="flex mb-2 items-center justify-between">
                    <div>
                        <span class="text-xs font-semibold inline-block text-{{ $color }}-400">
                            {{ $stage }} ({{ $count }})
                        </span>
                    </div>
                    <div class="text-right">
                        <span class="text-xs font-semibold inline-block text-{{ $color }}-400">
                            {{ $pct }}%
                        </span>
                    </div>
                </div>
                <div class="overflow-hidden h-2 mb-4 text-xs flex rounded-full bg-white/5">
                    <div style="width:{{ $pct }}%" class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-{{ $color }}-500"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Activity & Follow-ups --}}
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">
    {{-- Upcoming Follow-ups --}}
    <div class="glass-card rounded-2xl p-6 xl:col-span-2">
        <div class="flex items-center justify-between mb-6">
            <h4 class="font-headline text-lg font-bold text-white">Upcoming Follow-ups</h4>
            <a href="{{ route('sales.leads') }}" class="text-xs font-bold text-primary hover:underline underline-offset-4">View All</a>
        </div>
        <div class="space-y-4">
            @foreach([
                ['phone_in_talk','Call Rohit Kumar','Interested in UI/UX Design • Last Note: Needs weekend batch','Today, 2:30 PM','amber'],
                ['co_present','Demo for Sneha','Data Science Pro Demo session','Today, 4:00 PM','indigo'],
                ['mail','Email Syllabus','Send Full Stack syllabus to Anjali','Today, 5:00 PM','cyan'],
                ['phone_in_talk','Call Vikram Singh','Follow up on discount approval','Tomorrow, 10:30 AM','slate'],
            ] as [$icon,$title,$desc,$time,$color])
            <div class="flex gap-3 items-start group">
                <div class="mt-0.5 w-9 h-9 rounded-full bg-{{ $color }}-500/15 flex items-center justify-center shrink-0 group-hover:bg-{{ $color }}-500/25 transition-colors">
                    <span class="material-symbols-outlined text-{{ $color }}-400 text-[18px]">{{ $icon }}</span>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-sm font-bold text-slate-200 truncate">{{ $title }}</p>
                        <span class="text-[10px] font-semibold {{ $color === 'amber' ? 'text-amber-400' : 'text-slate-500' }} shrink-0">{{ $time }}</span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $desc }}</p>
                </div>
                <button class="w-8 h-8 rounded-lg bg-surface2 border border-white/10 flex items-center justify-center text-slate-400 hover:text-white hover:bg-white/10 transition-colors">
                    <span class="material-symbols-outlined text-[16px]">check</span>
                </button>
            </div>
            @endforeach
        </div>
    </div>

    {{-- AI Insight & Quick Actions --}}
    <div class="glass-card rounded-2xl p-6 flex flex-col">
        <h4 class="font-headline text-lg font-bold text-white mb-5">Quick Links</h4>
        <div class="space-y-3 flex-1">
            @foreach([
                ['New Registration',  'sales.admission.register',  'person_add',  'indigo'],
                ['Pending Fees',      'sales.students.fees',        'payments',    'amber'],
                ['Lead Conversion Report','sales.reports.leads',   'menu_book',   'cyan'],
                ['Discount Policies', 'sales.admission.discount',  'local_offer', 'emerald'],
            ] as [$label,$route,$icon,$color])
            <button onclick="window.location='{{ route($route) }}'" class="w-full flex items-center justify-between p-3 rounded-xl bg-surface2 border border-white/5 hover:border-{{ $color }}-500/40 group transition-all">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-{{ $color }}-500/10 flex items-center justify-center text-{{ $color }}-400 shrink-0">
                        <span class="material-symbols-outlined text-[18px]">{{ $icon }}</span>
                    </div>
                    <p class="text-sm font-bold text-slate-200">{{ $label }}</p>
                </div>
                <span class="material-symbols-outlined text-slate-500 group-hover:text-{{ $color }}-400 transition-colors">arrow_forward</span>
            </button>
            @endforeach
        </div>

        {{-- AI Insight Card --}}
        <div class="mt-5 p-4 rounded-xl bg-gradient-to-br from-orange-500 to-red-600 relative overflow-hidden">
            <div class="absolute -right-4 -top-4 w-20 h-20 bg-white/10 rounded-full blur-2xl"></div>
            <div class="flex items-center gap-2 mb-2">
                <span class="material-symbols-outlined text-white text-[18px]" style="font-variation-settings:'FILL' 1">auto_awesome</span>
                <h5 class="text-sm font-bold text-white">Hot Leads Alert</h5>
            </div>
            <p class="text-xs text-orange-100 leading-relaxed">You have <strong>5 leads</strong> from yesterday who attended a demo but haven't been called. Follow up now to increase conversion!</p>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    document.getElementById('currentDate').textContent = new Date().toLocaleDateString('en-IN', { weekday:'long', year:'numeric', month:'long', day:'numeric' });
</script>
@endsection
