@extends('student._layout')

@section('title', 'Fee Status')
@section('breadcrumb', 'Fee Status')

@section('content')

{{-- Hero Fee Status --}}
<div class="glass-panel rounded-2xl p-6 relative overflow-hidden">
    <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-danger-red/5 rounded-full blur-[60px]"></div>
    <div class="relative z-10 flex flex-col md:flex-row gap-6 items-start md:items-center justify-between">
        <div>
            <p class="text-xs font-semibold text-on-surface-variant uppercase tracking-widest mb-1">Academic Year 2024–25</p>
            <h2 class="text-xl font-headline font-bold text-on-surface mb-3">Fee Summary – Semester 3</h2>
            <div class="flex flex-wrap gap-6">
                <div>
                    <div class="text-[10px] text-on-surface-variant uppercase tracking-wider mb-0.5">Total Fees</div>
                    <div class="text-2xl font-headline font-bold text-on-surface">₹50,000</div>
                </div>
                <div>
                    <div class="text-[10px] text-on-surface-variant uppercase tracking-wider mb-0.5">Amount Paid</div>
                    <div class="text-2xl font-headline font-bold text-success-green">₹45,000</div>
                </div>
                <div>
                    <div class="text-[10px] text-on-surface-variant uppercase tracking-wider mb-0.5">Balance Due</div>
                    <div class="text-2xl font-headline font-bold text-danger-red">₹5,000</div>
                </div>
            </div>
        </div>
        <a href="{{ route('student.fees.pay') }}" class="flex items-center gap-2 px-6 py-3 rounded-xl bg-gradient-to-r from-primary to-primary/80 text-white text-sm font-bold hover:opacity-90 transition-opacity shadow-lg shadow-primary/20 shrink-0">
            <span class="material-symbols-outlined" style="font-size:18px;">credit_card</span>
            Pay Now ₹5,000
        </a>
    </div>
    <div class="mt-5">
        <div class="flex justify-between text-xs text-on-surface-variant mb-1.5">
            <span>Payment Progress</span>
            <span class="font-semibold text-on-surface">₹45,000 / ₹50,000 (90%)</span>
        </div>
        <div class="progress-bar h-3">
            <div class="progress-fill bg-gradient-to-r from-success-green to-secondary h-full" style="width:90%"></div>
        </div>
    </div>
</div>

{{-- Fee Installments --}}
<div class="glass-panel rounded-2xl p-5">
    <h2 class="text-base font-headline font-semibold text-on-surface mb-4">Installment Schedule</h2>
    <div class="space-y-3">
        @php
        $installments = [
            ['no'=>1,'desc'=>'Tuition Fee – First Half','amount'=>'₹20,000','due'=>'1 Jul 2024','paid'=>'30 Jun 2024','status'=>'paid'],
            ['no'=>2,'desc'=>'Lab & Library Fee','amount'=>'₹10,000','due'=>'15 Jul 2024','paid'=>'14 Jul 2024','status'=>'paid'],
            ['no'=>3,'desc'=>'Hostel / Activity Fee','amount'=>'₹15,000','due'=>'1 Aug 2024','paid'=>'1 Aug 2024','status'=>'paid'],
            ['no'=>4,'desc'=>'Tuition Fee – Second Half','amount'=>'₹5,000','due'=>'15 Aug 2024','paid'=>'—','status'=>'due'],
        ];
        @endphp
        @foreach($installments as $inst)
        <div class="flex flex-col sm:flex-row sm:items-center gap-4 p-4 rounded-xl bg-surface-container border border-surface-border">
            <div class="w-10 h-10 rounded-xl {{ $inst['status'] === 'paid' ? 'bg-success-green/10 border-success-green/20' : 'bg-danger-red/10 border-danger-red/20' }} border flex items-center justify-center shrink-0 font-headline font-bold text-sm {{ $inst['status'] === 'paid' ? 'text-success-green' : 'text-danger-red' }}">
                {{ $inst['no'] }}
            </div>
            <div class="flex-1">
                <div class="text-sm font-medium text-on-surface">{{ $inst['desc'] }}</div>
                <div class="flex flex-wrap gap-3 mt-1 text-[10px] text-on-surface-variant">
                    <span>Due: {{ $inst['due'] }}</span>
                    @if($inst['paid'] !== '—')
                        <span class="text-success-green">Paid: {{ $inst['paid'] }}</span>
                    @endif
                </div>
            </div>
            <div class="flex items-center gap-3 shrink-0">
                <span class="text-base font-headline font-bold text-on-surface">{{ $inst['amount'] }}</span>
                @if($inst['status'] === 'paid')
                    <span class="badge bg-success-green/10 text-success-green border border-success-green/20 text-[10px]">
                        <span class="material-symbols-outlined mr-0.5" style="font-size:11px;">check_circle</span> Paid
                    </span>
                @else
                    <a href="{{ route('student.fees.pay') }}" class="badge bg-danger-red/10 text-danger-red border border-danger-red/20 text-[10px] hover:bg-danger-red/20 transition-colors cursor-pointer">
                        Pay Now
                    </a>
                @endif
            </div>
        </div>
        @endforeach
    </div>
</div>

{{-- Fee Breakup + Quick Links --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    {{-- Fee Breakup --}}
    <div class="glass-panel rounded-2xl p-5">
        <h3 class="text-sm font-headline font-semibold text-on-surface mb-4">Annual Fee Breakup</h3>
        <div class="space-y-2">
            @foreach([
                ['label'=>'Tuition Fee','amount'=>'₹35,000','pct'=>70,'col'=>'primary'],
                ['label'=>'Lab & Library','amount'=>'₹10,000','pct'=>20,'col'=>'secondary'],
                ['label'=>'Hostel / Activities','amount'=>'₹5,000','pct'=>10,'col'=>'tertiary'],
            ] as $b)
            <div class="p-3 rounded-lg bg-surface-container border border-surface-border">
                <div class="flex justify-between text-xs mb-1.5">
                    <span class="text-on-surface font-medium">{{ $b['label'] }}</span>
                    <span class="font-bold text-on-surface">{{ $b['amount'] }}</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill bg-{{ $b['col'] }}" style="width:{{ $b['pct'] }}%"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="glass-panel rounded-2xl p-5">
        <h3 class="text-sm font-headline font-semibold text-on-surface mb-4">Quick Actions</h3>
        <div class="grid grid-cols-2 gap-3">
            @foreach([
                ['icon'=>'credit_card','label'=>'Pay Online','href'=>'student.fees.pay','col'=>'primary'],
                ['icon'=>'history','label'=>'Payment History','href'=>'student.fees.history','col'=>'secondary'],
                ['icon'=>'receipt_long','label'=>'Download Receipt','href'=>'#','col'=>'tertiary'],
                ['icon'=>'help','label'=>'Fee Enquiry','href'=>'#','col'=>'on-surface-variant'],
            ] as $act)
            <a href="{{ route($act['href'] === '#' ? 'student.fees' : $act['href']) }}" class="flex flex-col items-center gap-2 p-4 rounded-xl bg-surface-container border border-surface-border hover:border-{{ $act['col'] }}/30 transition-all group">
                <span class="material-symbols-outlined text-{{ $act['col'] }} group-hover:scale-110 transition-transform" style="font-size:24px;">{{ $act['icon'] }}</span>
                <span class="text-[10px] font-semibold text-on-surface text-center">{{ $act['label'] }}</span>
            </a>
            @endforeach
        </div>
    </div>
</div>
@endsection
