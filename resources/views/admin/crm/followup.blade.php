@extends('admin.layout')
@section('title', 'Follow-up Management')
@php $activePage = 'followup'; $pageTitle = 'Follow-up Management'; @endphp

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
    <div>
        <h2 class="font-headline text-2xl font-bold text-white">Follow-up Management</h2>
        <p class="text-slate-400 text-sm mt-1">Track and schedule follow-ups with prospective students</p>
    </div>
    <button onclick="document.getElementById('addFollowupModal').classList.remove('hidden')"
        class="flex items-center gap-2 px-4 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all">
        <span class="material-symbols-outlined text-[16px]">add</span>Add Follow-up
    </button>
</div>

@if(session('success'))
<div class="mb-6 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-sm font-semibold flex items-center gap-2">
    <span class="material-symbols-outlined text-[18px]">check_circle</span>
    {{ session('success') }}
</div>
@endif

@if($errors->any())
<div class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/20 text-red-400 text-sm font-semibold">
    <ul class="list-disc pl-5 space-y-1">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

{{-- Pending Follow-ups Table --}}
<div class="glass-card rounded-xl overflow-hidden mb-8">
    <div class="px-5 py-4 border-b border-white/10 flex items-center justify-between bg-surface1/50">
        <h4 class="font-headline font-bold text-white">Pending &amp; Logged Follow-ups</h4>
        <span class="px-2.5 py-1 bg-amber-500/10 text-amber-400 text-xs font-bold rounded-full border border-amber-500/20">
            Due Today: {{ $stats['followup_due'] ?? 0 }}
        </span>
    </div>
    <table class="w-full text-left text-xs border-collapse">
        <thead>
            <tr class="bg-surface1/30 border-b border-white/5 text-slate-400 font-bold uppercase tracking-wider">
                <th class="px-5 py-3.5">Lead Student</th>
                <th class="px-5 py-3.5">Mode / Type</th>
                <th class="px-5 py-3.5">Outcome</th>
                <th class="px-5 py-3.5">Logged By</th>
                <th class="px-5 py-3.5">Followed Up At</th>
                <th class="px-5 py-3.5">Next Follow-up</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5 text-slate-300">
            @forelse($followups as $fu)
            @php
                $ic = match($fu->type) { 'call' => 'call', 'whatsapp' => 'chat', 'email' => 'mail', 'walk_in' => 'directions_walk', default => 'schedule' };
                $oc = match($fu->outcome) { 'converted' => 'emerald', 'interested' => 'amber', 'not_interested' => 'red', default => 'cyan' };
            @endphp
            <tr class="hover:bg-white/3 transition-colors">
                <td class="px-5 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-indigo-500/20 text-indigo-400 flex items-center justify-center font-bold">
                            {{ strtoupper(substr($fu->lead?->name ?? 'L', 0, 1)) }}
                        </div>
                        <div>
                            <p class="font-bold text-white text-xs">{{ $fu->lead?->name ?? 'Unknown Lead' }}</p>
                            <p class="text-[10px] text-slate-500">{{ $fu->lead?->phone }} • {{ $fu->lead?->course?->name ?? 'Course' }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-5 py-4">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface1 text-slate-300 border border-white/10 capitalize">
                        <span class="material-symbols-outlined text-[14px]">{{ $ic }}</span>
                        {{ $fu->type }}
                    </span>
                </td>
                <td class="px-5 py-4">
                    <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-{{ $oc }}-500/10 text-{{ $oc }}-400 border border-{{ $oc }}-500/20 capitalize">
                        {{ str_replace('_', ' ', $fu->outcome ?? 'callback') }}
                    </span>
                </td>
                <td class="px-5 py-4 text-slate-400">{{ $fu->doneBy?->name ?? 'Staff' }}</td>
                <td class="px-5 py-4 text-slate-400">{{ $fu->followed_up_at ? $fu->followed_up_at->format('d M Y, h:i A') : 'Recently' }}</td>
                <td class="px-5 py-4 text-slate-400">{{ $fu->next_followup_date ? $fu->next_followup_date->format('d M Y') : '—' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-5 py-8 text-center text-slate-500">No follow-ups recorded yet. Click "Add Follow-up" to log one.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @if($followups->hasPages())
    <div class="px-5 py-4 border-t border-white/5">
        {{ $followups->withQueryString()->links() }}
    </div>
    @endif
</div>

{{-- ADD FOLLOW-UP MODAL --}}
<div id="addFollowupModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0 bg-black/60" onclick="document.getElementById('addFollowupModal').classList.add('hidden')"></div>
    <div class="relative w-full max-w-md bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
        <form method="POST" action="{{ route('admin.crm.followup.store') }}">
            @csrf
            <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
                <h3 class="font-headline font-bold text-white text-base">Schedule / Record Follow-up</h3>
                <button type="button" onclick="document.getElementById('addFollowupModal').classList.add('hidden')" class="text-slate-400 hover:text-white p-1.5 rounded-lg"><span class="material-symbols-outlined">close</span></button>
            </div>
            <div class="px-6 py-5 space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Select Lead *</label>
                    <select name="lead_id" required class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50">
                        <option value="">Choose lead...</option>
                        @foreach($leads as $l)
                            <option value="{{ $l->id }}">{{ $l->name }} ({{ $l->phone }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Interaction Mode *</label>
                        <select name="type" required class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50">
                            <option value="call">Call</option>
                            <option value="whatsapp">WhatsApp</option>
                            <option value="email">Email</option>
                            <option value="walk_in">Walk-in</option>
                            <option value="sms">SMS</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Outcome</label>
                        <select name="outcome" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50">
                            <option value="callback">Callback Required</option>
                            <option value="interested">Interested</option>
                            <option value="converted">Converted</option>
                            <option value="not_interested">Not Interested</option>
                            <option value="no_response">No Response</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Next Follow-up Date</label>
                    <input type="date" name="next_followup_date" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Discussion Notes</label>
                    <textarea name="notes" rows="3" placeholder="Agenda or discussion summary..." class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50 resize-none"></textarea>
                </div>
            </div>
            <div class="flex justify-between px-6 py-4 border-t border-white/10">
                <button type="button" onclick="document.getElementById('addFollowupModal').classList.add('hidden')" class="px-4 py-2 text-sm font-semibold text-slate-400 hover:text-white rounded-lg">Cancel</button>
                <button type="submit" class="px-5 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Save Follow-up</button>
            </div>
        </form>
    </div>
</div>
@endsection
