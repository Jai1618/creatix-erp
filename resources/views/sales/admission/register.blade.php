@extends('sales.layout')
@section('title', 'Student Registration')
@php $activePage = 'admission-reg'; $pageTitle = 'Student Registration'; $adminName = 'Sales Executive'; $adminRole = 'Sales Team'; @endphp

@section('content')
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('sales.admission') }}" class="p-2 rounded-lg bg-surface1 border border-white/10 text-slate-400 hover:text-white transition-all">
        <span class="material-symbols-outlined text-[18px]">arrow_back</span>
    </a>
    <div>
        <h2 class="font-headline text-2xl font-bold text-white">Student Registration</h2>
        <p class="text-slate-400 text-sm mt-0.5">Step 1 of 4 – Enter student personal details</p>
    </div>
</div>

{{-- Step Indicator --}}
<div class="flex items-center gap-0 mb-8">
    @foreach(['Registration','Documents','Fee & Discount','Receipt'] as $i => $step)
    <div class="flex items-center {{ $i < 3 ? 'flex-1' : '' }}">
        <div class="flex flex-col items-center">
            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold border-2 {{ $i === 0 ? 'bg-primary border-primary text-white' : 'border-white/20 text-slate-500' }}">
                {{ $i + 1 }}
            </div>
            <span class="text-[10px] font-semibold mt-1 {{ $i === 0 ? 'text-primary' : 'text-slate-500' }} hidden sm:block">{{ $step }}</span>
        </div>
        @if($i < 3)
        <div class="flex-1 h-0.5 {{ $i === 0 ? 'bg-primary/30' : 'bg-white/5' }} mx-2"></div>
        @endif
    </div>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 glass-card rounded-2xl p-6">
        <h3 class="text-base font-bold text-white mb-5 flex items-center gap-2">
            <span class="material-symbols-outlined text-primary text-[20px]">person</span>Personal Information
        </h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">First Name *</label>
                <input type="text" placeholder="John" class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Last Name</label>
                <input type="text" placeholder="Doe" class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Date of Birth</label>
                <input type="date" class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none" style="color-scheme: dark;">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Gender</label>
                <select class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none">
                    <option>Male</option><option>Female</option><option>Other</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Email Address *</label>
                <input type="email" placeholder="john@example.com" class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Phone Number *</label>
                <input type="tel" placeholder="+91 98765 43210" class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Parent / Guardian Name</label>
                <input type="text" placeholder="Parent Name" class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Parent's Contact</label>
                <input type="tel" placeholder="+91" class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Select Course *</label>
                <select class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none">
                    <option value="">— Choose a course —</option>
                    <option>Full Stack Development</option>
                    <option>Data Science Pro</option>
                    <option>UI/UX Design Masterclass</option>
                    <option>Python Programming</option>
                    <option>Cloud Computing (AWS)</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Preferred Batch</label>
                <select class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none">
                    <option>Morning (9am–12pm)</option>
                    <option>Evening (5pm–8pm)</option>
                    <option>Weekend Batch</option>
                </select>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Address</label>
                <textarea rows="2" placeholder="Full residential address..." class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none"></textarea>
            </div>
        </div>
        <div class="flex justify-end pt-5 border-t border-white/5 mt-5">
            <a href="{{ route('sales.admission.documents') }}" class="px-6 py-2.5 bg-primary text-white text-sm font-bold rounded-xl hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all flex items-center gap-2">
                Save & Next: Documents <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
        </div>
    </div>
    <div>
        <div class="glass-card rounded-2xl p-5">
            <h4 class="font-bold text-white text-sm mb-3">Registration Checklist</h4>
            <ul class="space-y-2.5 text-xs text-slate-400">
                @foreach(['Valid contact number','Correct email address','Parent contact (for minors)','Course selection done','Batch preference noted'] as $item)
                <li class="flex items-center gap-2"><span class="material-symbols-outlined text-emerald-400 text-[16px]">check_circle</span>{{ $item }}</li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection
