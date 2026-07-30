@extends('sales.layout')
@section('title', 'Receipt Generation')
@php $activePage = 'admission-receipt'; $pageTitle = 'Receipt Generation'; $adminName = 'Sales Executive'; $adminRole = 'Sales Team'; @endphp

@section('content')
<div class="flex items-center justify-between gap-3 mb-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('sales.admission.fees') }}" class="p-2 rounded-lg bg-surface1 border border-white/10 text-slate-400 hover:text-white transition-all">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
        </a>
        <div>
            <h2 class="font-headline text-2xl font-bold text-white">Receipt Generation</h2>
            <p class="text-slate-400 text-sm mt-0.5">Step 4 of 4 – Generate & print the fee receipt</p>
        </div>
    </div>
    <div class="flex gap-3">
        <button onclick="showToast('Printing receipt...','info')" class="flex items-center gap-2 px-4 py-2 rounded-lg bg-surface1 border border-white/10 text-sm font-semibold text-slate-300 hover:text-white hover:bg-white/5 transition-all">
            <span class="material-symbols-outlined text-[18px]">print</span>Print
        </button>
        <button onclick="showToast('Receipt downloaded!','success')" class="flex items-center gap-2 px-4 py-2 rounded-lg bg-primary text-white text-sm font-bold shadow-lg shadow-indigo-500/20 hover:bg-indigo-500 transition-all">
            <span class="material-symbols-outlined text-[18px]">download</span>Download PDF
        </button>
    </div>
</div>

{{-- Step Indicator --}}
<div class="flex items-center gap-0 mb-8">
    @foreach(['Registration','Documents','Fee & Discount','Receipt'] as $i => $step)
    <div class="flex items-center {{ $i < 3 ? 'flex-1' : '' }}">
        <div class="flex flex-col items-center">
            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold border-2 bg-primary border-primary text-white">
                <span class="material-symbols-outlined text-[14px]">check</span>
            </div>
            <span class="text-[10px] font-semibold mt-1 text-primary hidden sm:block">{{ $step }}</span>
        </div>
        @if($i < 3)
        <div class="flex-1 h-0.5 bg-primary mx-2"></div>
        @endif
    </div>
    @endforeach
</div>

{{-- Receipt Preview --}}
<div class="max-w-2xl mx-auto">
    <div class="glass-card rounded-2xl overflow-hidden">
        {{-- Receipt Header --}}
        <div class="bg-gradient-to-r from-indigo-600 to-violet-600 p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-headline text-xl font-bold">Creatix ERP Institute</h3>
                    <p class="text-indigo-200 text-sm">Fee Payment Receipt</p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-indigo-200">Receipt No.</p>
                    <p class="text-lg font-bold">#REC-2024-1045</p>
                </div>
            </div>
        </div>
        
        {{-- Receipt Body --}}
        <div class="p-6 space-y-5">
            {{-- Success Badge --}}
            <div class="flex items-center gap-3 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20">
                <span class="material-symbols-outlined text-emerald-400 text-[28px]" style="font-variation-settings:'FILL' 1">check_circle</span>
                <div>
                    <p class="text-sm font-bold text-white">Payment Received Successfully</p>
                    <p class="text-xs text-emerald-400">Transaction completed on {{ now()->format('d M Y, h:i A') }}</p>
                </div>
            </div>

            {{-- Student Info --}}
            <div class="grid grid-cols-2 gap-y-3 text-sm">
                <div>
                    <p class="text-[11px] text-slate-500 uppercase tracking-wider font-bold">Student Name</p>
                    <p class="text-white font-bold mt-0.5">John Doe</p>
                </div>
                <div>
                    <p class="text-[11px] text-slate-500 uppercase tracking-wider font-bold">Student ID</p>
                    <p class="text-white font-bold mt-0.5">STU-1045</p>
                </div>
                <div>
                    <p class="text-[11px] text-slate-500 uppercase tracking-wider font-bold">Course Enrolled</p>
                    <p class="text-white font-bold mt-0.5">Full Stack Development</p>
                </div>
                <div>
                    <p class="text-[11px] text-slate-500 uppercase tracking-wider font-bold">Batch</p>
                    <p class="text-white font-bold mt-0.5">Nov-24 Morning</p>
                </div>
            </div>

            <hr class="border-white/10">

            {{-- Fee Breakdown --}}
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Fee Breakdown</p>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between"><span class="text-slate-400">Course Fee</span><span class="text-white font-semibold">₹ 45,000</span></div>
                    <div class="flex justify-between"><span class="text-slate-400">Registration Fee</span><span class="text-white font-semibold">₹ 1,000</span></div>
                    <div class="flex justify-between text-amber-400"><span>Early Bird Discount (10%)</span><span>– ₹ 4,600</span></div>
                    <hr class="border-white/10">
                    <div class="flex justify-between font-bold text-base"><span class="text-white">Total Payable</span><span class="text-emerald-400">₹ 41,400</span></div>
                    <div class="flex justify-between text-sm font-bold"><span class="text-slate-400">Paid Today (Cash)</span><span class="text-white">₹ 15,000</span></div>
                    <div class="flex justify-between text-sm font-bold"><span class="text-slate-400">Balance Due</span><span class="text-red-400">₹ 26,400</span></div>
                </div>
            </div>

            <hr class="border-white/10">

            {{-- Collected By --}}
            <div class="flex items-center justify-between text-xs text-slate-500">
                <span>Collected by: <span class="text-slate-300 font-semibold">Amit Sharma (Sales)</span></span>
                <span>{{ now()->format('d-m-Y') }}</span>
            </div>
        </div>
    </div>

    <div class="flex items-center justify-center gap-4 mt-6">
        <a href="{{ route('sales.admission.register') }}" class="px-5 py-2.5 bg-surface1 border border-white/10 text-slate-300 text-sm font-bold rounded-xl hover:bg-white/5 transition-all flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]">person_add</span>Enroll Another Student
        </a>
        <a href="{{ route('sales.students') }}" class="px-5 py-2.5 bg-primary text-white text-sm font-bold rounded-xl hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]">group</span>View All Students
        </a>
    </div>
</div>
@endsection
