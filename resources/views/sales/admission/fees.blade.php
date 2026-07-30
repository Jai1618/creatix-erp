@extends('sales.layout')
@section('title', 'Fee Entry')
@php $activePage = 'admission-fees'; $pageTitle = 'Fee Entry'; $adminName = 'Sales Executive'; $adminRole = 'Sales Team'; @endphp

@section('content')
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('sales.admission.documents') }}" class="p-2 rounded-lg bg-surface1 border border-white/10 text-slate-400 hover:text-white transition-all">
        <span class="material-symbols-outlined text-[18px]">arrow_back</span>
    </a>
    <div>
        <h2 class="font-headline text-2xl font-bold text-white">Fee Entry</h2>
        <p class="text-slate-400 text-sm mt-0.5">Step 3 of 4 – Configure fees and payment schedule</p>
    </div>
</div>

{{-- Step Indicator --}}
<div class="flex items-center gap-0 mb-8">
    @foreach(['Registration','Documents','Fee & Discount','Receipt'] as $i => $step)
    <div class="flex items-center {{ $i < 3 ? 'flex-1' : '' }}">
        <div class="flex flex-col items-center">
            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold border-2 {{ $i < 3 ? 'bg-primary border-primary text-white' : 'border-white/20 text-slate-500' }}">
                @if($i < 2)<span class="material-symbols-outlined text-[14px]">check</span>@else{{ $i + 1 }}@endif
            </div>
            <span class="text-[10px] font-semibold mt-1 {{ $i <= 2 ? 'text-primary' : 'text-slate-500' }} hidden sm:block">{{ $step }}</span>
        </div>
        @if($i < 3)
        <div class="flex-1 h-0.5 {{ $i < 2 ? 'bg-primary' : 'bg-white/5' }} mx-2"></div>
        @endif
    </div>
    @endforeach
</div>

<div x-data="{ mode: 'lump', discount: 0 }" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-5">
        {{-- Course Summary --}}
        <div class="glass-card rounded-2xl p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-slate-500 uppercase tracking-widest font-bold">Student</p>
                    <p class="text-base font-bold text-white mt-0.5">John Doe (STU-XXXX)</p>
                </div>
                <div class="text-right">
                    <p class="text-xs text-slate-500 uppercase tracking-widest font-bold">Course</p>
                    <p class="text-base font-bold text-white mt-0.5">Full Stack Development</p>
                </div>
            </div>
        </div>

        {{-- Fee Form --}}
        <div class="glass-card rounded-2xl p-6 space-y-5">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Course Fee (₹)</label>
                    <input type="number" value="45000" class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Registration Fee (₹)</label>
                    <input type="number" value="1000" class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Payment Mode</label>
                <div class="grid grid-cols-2 gap-3">
                    <button @click="mode='lump'" class="py-3 rounded-xl text-sm font-bold border transition-all"
                        :class="mode==='lump' ? 'bg-primary/10 border-primary/40 text-primary' : 'bg-surface1 border-white/10 text-slate-400 hover:text-white'">
                        Lump Sum (One-time)
                    </button>
                    <button @click="mode='emi'" class="py-3 rounded-xl text-sm font-bold border transition-all"
                        :class="mode==='emi' ? 'bg-primary/10 border-primary/40 text-primary' : 'bg-surface1 border-white/10 text-slate-400 hover:text-white'">
                        Installments (EMI)
                    </button>
                </div>
            </div>

            <div x-show="mode === 'emi'" x-transition class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">No. of Installments</label>
                        <select class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none">
                            <option>2 Months</option>
                            <option>3 Months</option>
                            <option>6 Months</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">First Payment (₹)</label>
                        <input type="number" value="15000" class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none">
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Amount Received Today (₹)</label>
                <input type="number" placeholder="Enter amount collected now" class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Payment Method</label>
                <select class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none">
                    <option>Cash</option>
                    <option>Online Transfer / UPI</option>
                    <option>Cheque</option>
                    <option>Card</option>
                </select>
            </div>
        </div>

        <div class="flex items-center justify-between">
            <a href="{{ route('sales.admission.documents') }}" class="flex items-center gap-2 text-sm text-slate-400 hover:text-white transition-all">
                <span class="material-symbols-outlined text-[18px]">arrow_back</span>Back
            </a>
            <a href="{{ route('sales.admission.receipt') }}" class="px-6 py-2.5 bg-primary text-white text-sm font-bold rounded-xl hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all flex items-center gap-2">
                Generate Receipt <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
        </div>
    </div>

    {{-- Fee Summary --}}
    <div class="glass-card rounded-2xl p-6 h-fit sticky top-24">
        <h4 class="font-bold text-white text-sm mb-4">Fee Summary</h4>
        <div class="space-y-3 text-sm">
            <div class="flex justify-between"><span class="text-slate-400">Course Fee</span><span class="text-white font-semibold">₹ 45,000</span></div>
            <div class="flex justify-between"><span class="text-slate-400">Registration Fee</span><span class="text-white font-semibold">₹ 1,000</span></div>
            <div class="flex justify-between text-amber-400"><span>Discount (0%)</span><span>– ₹ 0</span></div>
            <hr class="border-white/10">
            <div class="flex justify-between text-base font-bold"><span class="text-white">Total Payable</span><span class="text-emerald-400">₹ 46,000</span></div>
            <div class="flex justify-between text-xs"><span class="text-slate-400">Paid Today</span><span class="text-white">₹ –</span></div>
            <div class="flex justify-between text-xs"><span class="text-slate-400">Remaining</span><span class="text-red-400 font-bold">₹ –</span></div>
        </div>
        <a href="{{ route('sales.admission.discount') }}" class="mt-5 flex items-center justify-center gap-2 w-full py-2.5 rounded-xl bg-amber-500/10 border border-amber-500/20 text-amber-400 text-xs font-bold hover:bg-amber-500/20 transition-all">
            <span class="material-symbols-outlined text-[16px]">local_offer</span>Apply Discount / Scholarship
        </a>
    </div>
</div>
@endsection
