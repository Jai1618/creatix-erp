@extends('sales.layout')
@section('title', 'New Lead')
@php $activePage = 'leads-new'; $pageTitle = 'New Lead'; $adminName = 'Sales Executive'; $adminRole = 'Sales Team'; @endphp

@section('content')
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('sales.leads') }}" class="p-2 rounded-lg bg-surface1 border border-white/10 text-slate-400 hover:text-white transition-all">
        <span class="material-symbols-outlined text-[18px]">arrow_back</span>
    </a>
    <div>
        <h2 class="font-headline text-2xl font-bold text-white">Create New Lead</h2>
        <p class="text-slate-400 text-sm mt-0.5">Add a new inquiry to the system</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Main Form --}}
    <div class="lg:col-span-2 glass-card rounded-2xl p-6 space-y-6">
        <div>
            <h3 class="text-base font-bold text-white mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-[20px]">person</span>
                Contact Information
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">First Name *</label>
                    <input type="text" placeholder="e.g. Rahul" class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Last Name</label>
                    <input type="text" placeholder="e.g. Sharma" class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Mobile Number *</label>
                    <input type="tel" placeholder="+91 98765 43210" class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Email Address</label>
                    <input type="email" placeholder="rahul@example.com" class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Address / City</label>
                    <input type="text" placeholder="City, State" class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none">
                </div>
            </div>
        </div>

        <hr class="border-white/5">

        <div>
            <h3 class="text-base font-bold text-white mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-cyan-400 text-[20px]">school</span>
                Course & Interest Details
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Course of Interest *</label>
                    <select class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none">
                        <option value="">— Select Course —</option>
                        <option>Full Stack Development</option>
                        <option>Data Science Pro</option>
                        <option>UI/UX Design Masterclass</option>
                        <option>Python Programming</option>
                        <option>Cloud Computing (AWS)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Lead Source *</label>
                    <select class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none">
                        <option>Walk-in</option>
                        <option>Instagram Ad</option>
                        <option>Facebook Ad</option>
                        <option>Website Form</option>
                        <option>Referral</option>
                        <option>Cold Call</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Preferred Timing</label>
                    <select class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none">
                        <option>Morning (9am–12pm)</option>
                        <option>Afternoon (12pm–4pm)</option>
                        <option>Evening (5pm–8pm)</option>
                        <option>Weekend Only</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Initial Status</label>
                    <select class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none">
                        <option>Interested</option>
                        <option>Follow-up Required</option>
                        <option>Demo Scheduled</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Initial Remarks / Notes</label>
                    <textarea rows="3" placeholder="E.g. 'Very interested in Full Stack. Asked about EMI options. Wants weekend batch...'" class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none"></textarea>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-white/5">
            <a href="{{ route('sales.leads') }}" class="px-5 py-2.5 text-sm font-semibold text-slate-400 hover:text-white transition-all">Cancel</a>
            <button onclick="showToast('Lead created successfully!', 'success')" class="px-6 py-2.5 bg-primary text-white text-sm font-bold rounded-xl hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">save</span>Save Lead
            </button>
        </div>
    </div>

    {{-- Quick Tips --}}
    <div class="space-y-4">
        <div class="glass-card rounded-2xl p-5">
            <h4 class="font-bold text-white text-sm mb-3 flex items-center gap-2"><span class="material-symbols-outlined text-amber-400 text-[18px]" style="font-variation-settings:'FILL' 1">tips_and_updates</span>Lead Tips</h4>
            <ul class="space-y-2 text-xs text-slate-400 leading-relaxed">
                <li class="flex gap-2"><span class="text-primary">•</span>Always verify the phone number before saving.</li>
                <li class="flex gap-2"><span class="text-primary">•</span>Selecting the right lead source helps in campaign tracking.</li>
                <li class="flex gap-2"><span class="text-primary">•</span>Add initial notes so follow-up calls have context.</li>
                <li class="flex gap-2"><span class="text-primary">•</span>Set a follow-up reminder immediately after creating the lead.</li>
            </ul>
        </div>
        <div class="glass-card rounded-2xl p-5">
            <h4 class="font-bold text-white text-sm mb-3">Recent Leads Added</h4>
            <div class="space-y-3">
                @foreach(['Rohan Verma – Python', 'Ananya Mishra – UI/UX', 'Kabir Rao – AWS'] as $l)
                <div class="flex items-center gap-3 text-xs text-slate-400">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 shrink-0"></span>{{ $l }}
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
