@extends('sales.layout')
@section('title', 'Discount & Scholarship')
@php $activePage = 'admission-discount'; $pageTitle = 'Discount & Scholarship'; $adminName = 'Sales Executive'; $adminRole = 'Sales Team'; @endphp

@section('content')

{{-- Breadcrumb Header --}}
<div class="flex items-center gap-3 mb-8">
    <a href="{{ route('sales.admission.fees') }}"
       class="p-2 rounded-lg bg-surface1 border border-white/10 text-slate-400 hover:text-white hover:bg-white/10 transition-all">
        <span class="material-symbols-outlined text-[18px]">arrow_back</span>
    </a>
    <div>
        <h2 class="font-headline text-2xl font-bold text-white">Discount & Scholarship</h2>
        <p class="text-slate-400 text-sm mt-0.5">Apply approved discount programs or custom scholarship to the fee</p>
    </div>
</div>

{{-- Step Indicator --}}
<div class="flex items-center gap-0 mb-8">
    @foreach(['Registration','Documents','Fee & Discount','Receipt'] as $i => $step)
    <div class="flex items-center {{ $i < 3 ? 'flex-1' : '' }}">
        <div class="flex flex-col items-center">
            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold border-2 {{ $i < 3 ? 'bg-primary border-primary text-white' : 'border-white/20 text-slate-500' }}">
                @if($i < 2)
                    <span class="material-symbols-outlined text-[14px]">check</span>
                @else
                    {{ $i + 1 }}
                @endif
            </div>
            <span class="text-[10px] font-semibold mt-1 {{ $i <= 2 ? 'text-primary' : 'text-slate-500' }} hidden sm:block">{{ $step }}</span>
        </div>
        @if($i < 3)
        <div class="flex-1 h-0.5 {{ $i < 2 ? 'bg-primary' : 'bg-white/5' }} mx-2"></div>
        @endif
    </div>
    @endforeach
</div>

{{-- === MAIN ALPINE CONTAINER === --}}
<div x-data="{
    selected: null,
    baseFee: 46000,
    customType: 'percent',
    customValue: 0,
    customApplied: false,
    reason: '',
    programs: [
        { id: 0, title: 'Early Bird Offer',    icon: 'timer',           pct: 10, flat: null, badge: 'Limited Time', badgeColor: 'amber',  color: 'amber',  desc: 'Valid till end of month – save up to ₹ 4,600 on the total fee.' },
        { id: 1, title: 'Merit Scholarship',   icon: 'emoji_events',    pct: 15, flat: null, badge: 'Academic',     badgeColor: 'violet', color: 'violet', desc: 'For students with strong academic qualifications or entrance scores.' },
        { id: 2, title: 'Sibling Referral',    icon: 'group',           pct: 8,  flat: null, badge: 'Referral',     badgeColor: 'cyan',   color: 'cyan',   desc: 'Applicable when a sibling is already enrolled in any course.' },
        { id: 3, title: 'Alumni Benefit',      icon: 'workspace_premium',pct:12, flat: null, badge: 'Alumni',       badgeColor: 'emerald',color: 'emerald',desc: 'Exclusive benefit for previous Creatix graduates.' }
    ],
    get activeProgram() {
        return this.selected !== null ? this.programs.find(p => p.id === this.selected) : null;
    },
    get programDiscount() {
        if (!this.activeProgram) return 0;
        return Math.round(this.baseFee * (this.activeProgram.pct / 100));
    },
    get customDiscount() {
        if (!this.customApplied) return 0;
        if (this.customType === 'percent') return Math.round(this.baseFee * (this.customValue / 100));
        return parseInt(this.customValue) || 0;
    },
    get totalDiscount() {
        return this.programDiscount + this.customDiscount;
    },
    get finalFee() {
        return Math.max(0, this.baseFee - this.totalDiscount);
    },
    get customValueLabel() {
        if (!this.customValue || this.customValue <= 0) return '';
        const amount = this.customType === 'percent'
            ? Math.round(this.baseFee * (this.customValue / 100))
            : parseInt(this.customValue) || 0;
        return '= \u20b9 ' + amount.toLocaleString('en-IN') + ' off';
    },
    applyCustom() {
        if (!this.customValue || this.customValue <= 0) return;
        if (!this.reason.trim()) return;
        this.customApplied = true;
    }
}" class="grid grid-cols-1 xl:grid-cols-3 gap-6">

    {{-- LEFT + CENTER: Discount Programs & Custom Form --}}
    <div class="xl:col-span-2 space-y-6">

        {{-- === DISCOUNT PROGRAM CARDS === --}}
        <div class="glass-card rounded-2xl p-6">
            <div class="flex items-center justify-between mb-5">
                <h3 class="font-headline text-base font-bold text-white flex items-center gap-2">
                    <span class="material-symbols-outlined text-amber-400 text-[20px]">local_offer</span>
                    Available Discount Programs
                </h3>
                <button x-show="selected !== null" @click="selected = null"
                    class="text-xs font-bold text-red-400 hover:text-red-300 transition-all flex items-center gap-1">
                    <span class="material-symbols-outlined text-[14px]">close</span>Clear Selection
                </button>
            </div>

            {{-- 2x2 Grid for 4 programs --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <template x-for="p in programs" :key="p.id">
                    <div @click="selected = selected === p.id ? null : p.id"
                         class="relative p-4 rounded-xl border cursor-pointer transition-all duration-200 group"
                         :class="selected === p.id
                            ? 'border-primary/60 bg-primary/10 shadow-lg shadow-primary/10'
                            : 'border-white/8 bg-surface1 hover:border-white/20 hover:bg-white/5'">

                        {{-- Selection indicator --}}
                        <div class="absolute top-3 right-3 w-5 h-5 rounded-full border-2 flex items-center justify-center transition-all"
                             :class="selected === p.id ? 'bg-primary border-primary' : 'border-white/20'">
                            <span x-show="selected === p.id" class="material-symbols-outlined text-white text-[12px]" style="font-variation-settings:'FILL' 1">check</span>
                        </div>

                        <div class="flex items-start gap-3 pr-6">
                            {{-- Icon --}}
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 transition-colors"
                                 :class="selected === p.id ? 'bg-primary/20 text-primary' : 'bg-white/5 text-slate-400 group-hover:text-white group-hover:bg-white/10'">
                                <span class="material-symbols-outlined text-[20px]" x-text="p.icon"></span>
                            </div>
                            <div class="flex-1 min-w-0">
                                {{-- Badge + Title --}}
                                <div class="flex items-center gap-2 mb-1 flex-wrap">
                                    <p class="text-sm font-bold text-white" x-text="p.title"></p>
                                </div>
                                {{-- Discount % --}}
                                <p class="text-xl font-headline font-bold mb-1.5 transition-colors"
                                   :class="selected === p.id ? 'text-primary' : 'text-slate-300'"
                                   x-text="p.pct + '% off'"></p>
                                {{-- Description --}}
                                <p class="text-xs text-slate-500 leading-relaxed" x-text="p.desc"></p>
                            </div>
                        </div>

                        {{-- Savings Preview on hover/select --}}
                        <div x-show="selected === p.id" x-transition.opacity
                             class="mt-3 pt-3 border-t border-primary/20 flex items-center justify-between">
                            <span class="text-xs text-slate-400">You save</span>
                            <span class="text-sm font-bold text-emerald-400" x-text="'₹ ' + Math.round(baseFee * (p.pct / 100)).toLocaleString('en-IN')"></span>
                        </div>
                    </div>
                </template>
            </div>

            {{-- Selected program highlight banner --}}
            <div x-show="selected !== null" x-transition.opacity.duration.300ms
                 class="mt-4 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 flex items-center gap-3">
                <span class="material-symbols-outlined text-emerald-400 text-[22px]" style="font-variation-settings:'FILL' 1">verified</span>
                <div>
                    <p class="text-sm font-bold text-white">
                        <span x-text="activeProgram?.title"></span> Applied
                    </p>
                    <p class="text-xs text-emerald-300">
                        Saving <span class="font-bold" x-text="'₹ ' + programDiscount.toLocaleString('en-IN')"></span>
                        (<span x-text="activeProgram?.pct"></span>% off the total fee)
                    </p>
                </div>
            </div>
        </div>

        {{-- === CUSTOM / MANUAL DISCOUNT === --}}
        <div class="glass-card rounded-2xl p-6">
            <h3 class="font-headline text-base font-bold text-white mb-1 flex items-center gap-2">
                <span class="material-symbols-outlined text-cyan-400 text-[20px]">tune</span>
                Custom / Manual Discount
            </h3>
            <p class="text-xs text-slate-500 mb-5">Enter a specific discount amount approved by the branch manager. This will stack on top of any selected program.</p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                {{-- Discount Type --}}
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Discount Type</label>
                    <div class="grid grid-cols-2 gap-2">
                        <button @click="customType = 'percent'; customApplied = false"
                            class="py-2.5 rounded-xl text-xs font-bold border transition-all"
                            :class="customType === 'percent' ? 'bg-primary/10 border-primary/40 text-primary' : 'bg-surface1 border-white/10 text-slate-400 hover:text-white'">
                            Percentage (%)
                        </button>
                        <button @click="customType = 'flat'; customApplied = false"
                            class="py-2.5 rounded-xl text-xs font-bold border transition-all"
                            :class="customType === 'flat' ? 'bg-primary/10 border-primary/40 text-primary' : 'bg-surface1 border-white/10 text-slate-400 hover:text-white'">
                            Fixed Amount (₹)
                        </button>
                    </div>
                </div>

                {{-- Discount Value --}}
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">
                        Discount Value <span x-text="customType === 'percent' ? '(%)' : '(₹)'"></span>
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-500 text-sm font-bold"
                              x-text="customType === 'percent' ? '%' : '₹'"></span>
                        <input type="number" x-model="customValue" @input="customApplied = false"
                               placeholder="e.g. 5000"
                               class="w-full bg-surface1 border border-white/10 rounded-xl pl-8 pr-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none transition-all">
                    </div>
                    <p x-show="customValue > 0" x-transition.opacity
                       class="text-xs text-emerald-400 mt-1.5 font-semibold"
                       x-text="customValueLabel">
                    </p>
                </div>
            </div>

            {{-- Reason --}}
            <div class="mb-5">
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Reason / Manager Approval Note *</label>
                <textarea x-model="reason" rows="2"
                          placeholder="Provide reason and manager approval reference (e.g. 'Approved by Rahul Sir – Oct 24, Ref: MG-2024-042')..."
                          class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none transition-all resize-none"></textarea>
            </div>

            {{-- Warning if > 10% --}}
            <div x-show="customType === 'percent' && customValue > 10" x-transition
                 class="mb-4 p-3 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center gap-2.5">
                <span class="material-symbols-outlined text-amber-400 text-[18px]" style="font-variation-settings:'FILL' 1">warning</span>
                <p class="text-xs text-amber-200">Discounts above 10% require manager approval. Ensure reference is added in the reason box.</p>
            </div>

            {{-- Apply Button --}}
            <div class="flex items-center gap-4">
                <button @click="applyCustom()"
                        :disabled="!customValue || customValue <= 0 || !reason.trim()"
                        class="px-6 py-2.5 text-sm font-bold rounded-xl transition-all flex items-center gap-2"
                        :class="(!customValue || customValue <= 0 || !reason.trim())
                            ? 'bg-white/5 text-slate-500 cursor-not-allowed border border-white/5'
                            : 'bg-amber-500 hover:bg-amber-400 text-white shadow-lg shadow-amber-500/20'">
                    <span class="material-symbols-outlined text-[18px]">done</span>
                    Apply Discount
                </button>
                <button x-show="customApplied" @click="customApplied = false; customValue = 0; reason = ''"
                        class="text-xs font-bold text-red-400 hover:text-red-300 transition-all flex items-center gap-1">
                    <span class="material-symbols-outlined text-[14px]">close</span> Remove Custom
                </button>
            </div>

            {{-- Applied indicator --}}
            <div x-show="customApplied" x-transition class="mt-4 p-3 rounded-xl bg-emerald-500/10 border border-emerald-500/20 flex items-center gap-2.5">
                <span class="material-symbols-outlined text-emerald-400 text-[18px]" style="font-variation-settings:'FILL' 1">check_circle</span>
                <p class="text-xs text-emerald-300 font-semibold">
                    Custom discount of
                    <span x-text="'₹ ' + customDiscount.toLocaleString('en-IN')"></span>
                    applied successfully.
                </p>
            </div>
        </div>

        {{-- Navigation Footer --}}
        <div class="flex items-center justify-between">
            <a href="{{ route('sales.admission.fees') }}"
               class="flex items-center gap-2 text-sm font-semibold text-slate-400 hover:text-white transition-all">
                <span class="material-symbols-outlined text-[18px]">arrow_back</span>Back to Fee Entry
            </a>
            <a href="{{ route('sales.admission.receipt') }}"
               class="px-6 py-2.5 bg-primary text-white text-sm font-bold rounded-xl hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all flex items-center gap-2">
                Proceed to Receipt <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
        </div>
    </div>

    {{-- RIGHT: Live Fee Summary --}}
    <div class="space-y-4 xl:sticky xl:top-24 xl:self-start">

        {{-- Fee Summary Card --}}
        <div class="glass-card rounded-2xl p-6">
            <h4 class="font-headline text-base font-bold text-white mb-5 flex items-center gap-2">
                <span class="material-symbols-outlined text-emerald-400 text-[20px]">receipt_long</span>
                Live Fee Summary
            </h4>

            <div class="space-y-3">
                {{-- Base Fee --}}
                <div class="flex justify-between items-center py-2.5 border-b border-white/5">
                    <span class="text-sm text-slate-400">Course Fee</span>
                    <span class="text-sm font-bold text-white">₹ 46,000</span>
                </div>

                {{-- Program Discount --}}
                <div class="flex justify-between items-center py-2.5 border-b border-white/5">
                    <span class="text-xs text-slate-500 flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[13px]">local_offer</span>
                        <span x-text="activeProgram ? activeProgram.title : 'Program Discount'"></span>
                    </span>
                    <span class="text-sm font-bold transition-colors"
                          :class="programDiscount > 0 ? 'text-amber-400' : 'text-slate-600'"
                          x-text="programDiscount > 0 ? '– ₹ ' + programDiscount.toLocaleString('en-IN') : '—'">
                    </span>
                </div>

                {{-- Custom Discount --}}
                <div class="flex justify-between items-center py-2.5 border-b border-white/5">
                    <span class="text-xs text-slate-500 flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[13px]">tune</span>Custom Discount
                    </span>
                    <span class="text-sm font-bold transition-colors"
                          :class="customDiscount > 0 ? 'text-amber-400' : 'text-slate-600'"
                          x-text="customDiscount > 0 ? '– ₹ ' + customDiscount.toLocaleString('en-IN') : '—'">
                    </span>
                </div>

                {{-- Total Discount --}}
                <div x-show="totalDiscount > 0" x-transition
                     class="flex justify-between items-center py-2 px-3 rounded-lg bg-amber-500/10 border border-amber-500/15">
                    <span class="text-xs font-bold text-amber-300">Total Savings</span>
                    <span class="text-sm font-bold text-amber-300" x-text="'– ₹ ' + totalDiscount.toLocaleString('en-IN')"></span>
                </div>

                {{-- Final --}}
                <div class="flex justify-between items-center pt-3 mt-1">
                    <span class="text-base font-bold text-white">Final Payable</span>
                    <span class="text-xl font-headline font-bold text-emerald-400"
                          x-text="'₹ ' + finalFee.toLocaleString('en-IN')"></span>
                </div>
            </div>

            {{-- Savings badge --}}
            <div x-show="totalDiscount > 0" x-transition
                 class="mt-4 p-3 rounded-xl bg-gradient-to-r from-emerald-600/20 to-cyan-600/20 border border-emerald-500/20 text-center">
                <p class="text-xs text-slate-400">You are saving</p>
                <p class="text-lg font-headline font-bold text-emerald-400"
                   x-text="'₹ ' + totalDiscount.toLocaleString('en-IN')"></p>
                <p class="text-[11px] text-emerald-300/70"
                   x-text="'(' + Math.round((totalDiscount / baseFee) * 100) + '% of total fee)'"></p>
            </div>
        </div>

        {{-- Note Card --}}
        <div class="rounded-xl p-4 bg-amber-500/8 border border-amber-500/20">
            <div class="flex gap-2.5">
                <span class="material-symbols-outlined text-amber-400 text-[18px] shrink-0 mt-0.5" style="font-variation-settings:'FILL' 1">info</span>
                <div>
                    <p class="text-xs font-bold text-amber-300 mb-1">Discount Policy</p>
                    <p class="text-xs text-amber-200/70 leading-relaxed">Discounts above 10% require prior approval from the branch manager. Misuse may be flagged during audit.</p>
                </div>
            </div>
        </div>

        {{-- Approval History --}}
        <div class="glass-card rounded-2xl p-5">
            <h5 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-4">Recent Discounts</h5>
            <div class="space-y-3">
                @foreach([
                    ['Rahul Sharma','Early Bird','10%','Oct 22'],
                    ['Sneha Gupta','Merit Schol.','15%','Oct 20'],
                    ['Vikram Singh','Custom','₹ 3,000','Oct 18'],
                ] as [$student,$type,$amount,$date])
                <div class="flex items-center justify-between text-xs">
                    <div>
                        <p class="font-semibold text-slate-300">{{ $student }}</p>
                        <p class="text-slate-500">{{ $type }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-amber-400">{{ $amount }}</p>
                        <p class="text-slate-600">{{ $date }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

</div>{{-- end x-data --}}

@endsection
