@extends('admin.layout')
@section('title', 'Lead Management')
@php $activePage = 'leads'; $pageTitle = 'Lead Management'; @endphp

@section('content')
{{-- Header --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
    <div>
        <h2 class="font-headline text-2xl font-bold text-white">Lead Management</h2>
        <p class="text-slate-400 text-sm mt-1">Track & convert prospective student inquiries</p>
    </div>
    <button onclick="document.getElementById('createLeadModal').classList.remove('hidden')"
        class="flex items-center gap-2 px-4 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all">
        <span class="material-symbols-outlined text-[16px]">add</span>Add New Lead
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

{{-- Stats Row --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="glass-card rounded-xl p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Leads</p>
                <h3 class="font-headline text-3xl font-bold text-white mt-1">{{ $stats['total'] ?? 0 }}</h3>
            </div>
            <div class="p-2.5 bg-indigo-500/10 rounded-xl"><span class="material-symbols-outlined text-indigo-400 text-[20px]">hub</span></div>
        </div>
    </div>
    <div class="glass-card rounded-xl p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">New Today</p>
                <h3 class="font-headline text-3xl font-bold text-white mt-1">{{ $stats['new_today'] ?? 0 }}</h3>
            </div>
            <div class="p-2.5 bg-cyan-500/10 rounded-xl"><span class="material-symbols-outlined text-cyan-400 text-[20px]">fiber_new</span></div>
        </div>
    </div>
    <div class="glass-card rounded-xl p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Follow-Up Due</p>
                <h3 class="font-headline text-3xl font-bold text-white mt-1">{{ $stats['followup_due'] ?? 0 }}</h3>
            </div>
            <div class="p-2.5 bg-amber-500/10 rounded-xl"><span class="material-symbols-outlined text-amber-400 text-[20px]">schedule</span></div>
        </div>
    </div>
    <div class="glass-card rounded-xl p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Converted</p>
                <h3 class="font-headline text-3xl font-bold text-white mt-1">{{ $stats['converted'] ?? 0 }}</h3>
            </div>
            <div class="p-2.5 bg-emerald-500/10 rounded-xl"><span class="material-symbols-outlined text-emerald-400 text-[20px]">check_circle</span></div>
        </div>
    </div>
</div>

{{-- Filter Bar --}}
<form method="GET" action="{{ route('admin.crm.leads') }}" class="glass-card rounded-xl p-4 mb-6 flex flex-wrap gap-3 items-center">
    <div class="relative flex-1 min-w-[200px]">
        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[16px]">search</span>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search leads by name, email, phone..." class="w-full bg-surface1 border border-white/10 rounded-lg pl-9 pr-3 py-2 text-sm text-white placeholder-slate-500 focus:ring-1 focus:ring-primary/50">
    </div>
    <select name="status" class="bg-surface1 border border-white/10 text-slate-300 text-sm rounded-lg px-3 py-2">
        <option value="all">All Status</option>
        @foreach(['new', 'contacted', 'interested', 'not_interested', 'converted', 'lost'] as $st)
            <option value="{{ $st }}" {{ request('status') == $st ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $st)) }}</option>
        @endforeach
    </select>
    <select name="course_id" class="bg-surface1 border border-white/10 text-slate-300 text-sm rounded-lg px-3 py-2">
        <option value="">All Courses</option>
        @foreach($courses as $c)
            <option value="{{ $c->id }}" {{ request('course_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
        @endforeach
    </select>
    <button type="submit" class="flex items-center gap-2 px-4 py-2 bg-surface1 border border-white/10 text-slate-300 text-sm font-semibold rounded-lg hover:bg-white/5 transition-all">
        <span class="material-symbols-outlined text-[16px]">filter_list</span>Filter
    </button>
</form>

{{-- Leads Table --}}
<div class="glass-card rounded-xl overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-surface1/80 border-b border-white/5">
                <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">Lead</th>
                <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">Course</th>
                <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">Branch</th>
                <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">Source</th>
                <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">Status</th>
                <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">Follow-up</th>
                <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider text-slate-400 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @forelse($leads as $lead)
            @php
                $sc = match($lead->status) {
                    'new' => 'indigo',
                    'contacted' => 'cyan',
                    'interested' => 'amber',
                    'converted' => 'emerald',
                    'lost', 'not_interested' => 'red',
                    default => 'slate'
                };
            @endphp
            <tr class="hover:bg-white/3 transition-colors group">
                <td class="px-5 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-indigo-500/20 flex items-center justify-center text-sm font-bold text-indigo-400 shrink-0">
                            {{ strtoupper(substr($lead->name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="text-sm font-bold text-white group-hover:text-primary transition-colors">{{ $lead->name }}</p>
                            <p class="text-xs text-slate-500">{{ $lead->phone }} {{ $lead->email ? '• '.$lead->email : '' }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-5 py-4 text-sm text-slate-300">{{ $lead->course?->name ?? '—' }}</td>
                <td class="px-5 py-4 text-sm text-slate-400">{{ $lead->branch?->name ?? '—' }}</td>
                <td class="px-5 py-4"><span class="px-2 py-1 bg-surface1 text-xs text-slate-400 rounded-full font-medium">{{ $lead->source ?? 'Walk-in' }}</span></td>
                <td class="px-5 py-4"><span class="px-2.5 py-1 text-xs font-bold rounded-full bg-{{ $sc }}-500/10 text-{{ $sc }}-400 border border-{{ $sc }}-500/20 capitalize">{{ str_replace('_', ' ', $lead->status) }}</span></td>
                <td class="px-5 py-4 text-sm text-slate-400">{{ $lead->next_followup_date ? $lead->next_followup_date->format('d M Y') : '—' }}</td>
                <td class="px-5 py-4 text-right">
                    <div class="flex items-center justify-end gap-1">
                        <button onclick="openEditLeadModal({{ json_encode($lead) }})" class="p-1.5 text-slate-400 hover:text-white hover:bg-white/5 rounded-lg transition-all" title="Edit">
                            <span class="material-symbols-outlined text-[16px]">edit</span>
                        </button>
                        <button onclick="openFollowupModal({{ $lead->id }}, '{{ addslashes($lead->name) }}')" class="p-1.5 text-slate-400 hover:text-cyan-400 hover:bg-cyan-500/10 rounded-lg transition-all" title="Add Follow-up">
                            <span class="material-symbols-outlined text-[16px]">call</span>
                        </button>
                        @if($lead->status !== 'converted')
                        <button onclick="openConvertModal({{ $lead->id }}, '{{ addslashes($lead->name) }}', {{ $lead->branch_id ?? 'null' }}, {{ $lead->course_id ?? 'null' }})" class="p-1.5 text-slate-400 hover:text-emerald-400 hover:bg-emerald-500/10 rounded-lg transition-all" title="Convert to Student">
                            <span class="material-symbols-outlined text-[16px]">how_to_reg</span>
                        </button>
                        @endif
                        <button onclick="confirmDelete({{ $lead->id }}, '{{ addslashes($lead->name) }}')" class="p-1.5 text-slate-400 hover:text-red-400 hover:bg-red-500/10 rounded-lg transition-all" title="Delete">
                            <span class="material-symbols-outlined text-[16px]">delete</span>
                        </button>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-5 py-8 text-center text-slate-500 text-sm">No leads found matching criteria.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    {{-- Pagination --}}
    @if($leads->hasPages())
    <div class="px-5 py-4 border-t border-white/5">
        {{ $leads->withQueryString()->links() }}
    </div>
    @endif
</div>

{{-- CREATE LEAD MODAL --}}
<div id="createLeadModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0 bg-black/60" onclick="document.getElementById('createLeadModal').classList.add('hidden')"></div>
    <div class="relative w-full max-w-lg bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
        <form method="POST" action="{{ route('admin.crm.leads.store') }}">
            @csrf
            <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-violet-500/10 rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined text-violet-400 text-[20px]">hub</span>
                    </div>
                    <div>
                        <h3 class="font-headline font-bold text-white text-base">Add New Lead</h3>
                        <p class="text-xs text-slate-500">Register a new prospective student</p>
                    </div>
                </div>
                <button type="button" onclick="document.getElementById('createLeadModal').classList.add('hidden')" class="text-slate-400 hover:text-white p-1.5 rounded-lg">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <div class="px-6 py-5 space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Name *</label>
                        <input type="text" name="name" required placeholder="Full Name" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Phone *</label>
                        <input type="tel" name="phone" required placeholder="+91 9876543210" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Email</label>
                        <input type="email" name="email" placeholder="email@example.com" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">City</label>
                        <input type="text" name="city" placeholder="City name" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Branch *</label>
                        <select name="branch_id" required class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50">
                            @foreach($branches as $b)
                                <option value="{{ $b->id }}">{{ $b->name }} ({{ $b->city }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Course Interest</label>
                        <select name="course_id" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50">
                            <option value="">Select Course</option>
                            @foreach($courses as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Lead Source</label>
                        <select name="source" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50">
                            <option value="Walk-in">Walk-in</option>
                            <option value="Website">Website</option>
                            <option value="Social Media">Social Media</option>
                            <option value="Referral">Referral</option>
                            <option value="Advertisement">Advertisement</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Follow-up Date</label>
                        <input type="date" name="next_followup_date" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Notes</label>
                    <textarea name="notes" rows="2" placeholder="Add any initial remarks..." class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50 resize-none"></textarea>
                </div>
            </div>
            <div class="flex justify-between px-6 py-4 border-t border-white/10">
                <button type="button" onclick="document.getElementById('createLeadModal').classList.add('hidden')" class="px-4 py-2 text-sm font-semibold text-slate-400 hover:text-white rounded-lg">Cancel</button>
                <button type="submit" class="px-5 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20">Save Lead</button>
            </div>
        </form>
    </div>
</div>

{{-- EDIT LEAD MODAL --}}
<div id="editLeadModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0 bg-black/60" onclick="document.getElementById('editLeadModal').classList.add('hidden')"></div>
    <div class="relative w-full max-w-lg bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
        <form id="editLeadForm" method="POST">
            @csrf
            @method('PUT')
            <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
                <h3 class="font-headline font-bold text-white text-base">Edit Lead</h3>
                <button type="button" onclick="document.getElementById('editLeadModal').classList.add('hidden')" class="text-slate-400 hover:text-white p-1.5 rounded-lg">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <div class="px-6 py-5 space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Name *</label>
                        <input type="text" id="edit_name" name="name" required class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Phone *</label>
                        <input type="text" id="edit_phone" name="phone" required class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Status</label>
                        <select id="edit_status" name="status" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white">
                            @foreach(['new', 'contacted', 'interested', 'not_interested', 'converted', 'lost'] as $st)
                                <option value="{{ $st }}">{{ ucfirst(str_replace('_', ' ', $st)) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Next Follow-up Date</label>
                        <input type="date" id="edit_next_followup_date" name="next_followup_date" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Notes</label>
                    <textarea id="edit_notes" name="notes" rows="3" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white resize-none"></textarea>
                </div>
            </div>
            <div class="flex justify-between px-6 py-4 border-t border-white/10">
                <button type="button" onclick="document.getElementById('editLeadModal').classList.add('hidden')" class="px-4 py-2 text-sm font-semibold text-slate-400 hover:text-white rounded-lg">Cancel</button>
                <button type="submit" class="px-5 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Update Lead</button>
            </div>
        </form>
    </div>
</div>

{{-- ADD FOLLOWUP MODAL --}}
<div id="followupModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0 bg-black/60" onclick="document.getElementById('followupModal').classList.add('hidden')"></div>
    <div class="relative w-full max-w-md bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10">
        <form method="POST" action="{{ route('admin.crm.followup.store') }}">
            @csrf
            <input type="hidden" id="followup_lead_id" name="lead_id">
            <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
                <h3 class="font-headline font-bold text-white text-base">Record Follow-up – <span id="followup_lead_name"></span></h3>
                <button type="button" onclick="document.getElementById('followupModal').classList.add('hidden')" class="text-slate-400 hover:text-white p-1.5 rounded-lg">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <div class="px-6 py-5 space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Interaction Type</label>
                        <select name="type" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white">
                            <option value="call">Call</option>
                            <option value="whatsapp">WhatsApp</option>
                            <option value="email">Email</option>
                            <option value="walk_in">Walk-in</option>
                            <option value="sms">SMS</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Outcome</label>
                        <select name="outcome" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white">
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
                    <input type="date" name="next_followup_date" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Notes / Conversation Details</label>
                    <textarea name="notes" rows="3" placeholder="Log discussion details..." class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white resize-none"></textarea>
                </div>
            </div>
            <div class="flex justify-between px-6 py-4 border-t border-white/10">
                <button type="button" onclick="document.getElementById('followupModal').classList.add('hidden')" class="px-4 py-2 text-sm font-semibold text-slate-400 hover:text-white rounded-lg">Cancel</button>
                <button type="submit" class="px-5 py-2 bg-cyan-600 text-white text-sm font-bold rounded-lg hover:bg-cyan-500">Save Follow-up</button>
            </div>
        </form>
    </div>
</div>

{{-- CONVERT TO STUDENT MODAL --}}
<div id="convertModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0 bg-black/60" onclick="document.getElementById('convertModal').classList.add('hidden')"></div>
    <div class="relative w-full max-w-md bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10">
        <form id="convertForm" method="POST">
            @csrf
            <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
                <h3 class="font-headline font-bold text-white text-base">Convert Lead to Student</h3>
                <button type="button" onclick="document.getElementById('convertModal').classList.add('hidden')" class="text-slate-400 hover:text-white p-1.5 rounded-lg">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <div class="px-6 py-5 space-y-4">
                <p class="text-xs text-slate-300">Converting <strong id="convertLeadName" class="text-white"></strong> will create a new Student User account and linked Student Profile.</p>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Branch</label>
                    <select id="convert_branch_id" name="branch_id" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white">
                        @foreach($branches as $b)
                            <option value="{{ $b->id }}">{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Course Enrolled</label>
                    <select id="convert_course_id" name="course_id" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white">
                        <option value="">Select Course</option>
                        @foreach($courses as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Initial Password (Default: Student@123)</label>
                    <input type="password" name="password" placeholder="Student@123" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white">
                </div>
            </div>
            <div class="flex justify-between px-6 py-4 border-t border-white/10">
                <button type="button" onclick="document.getElementById('convertModal').classList.add('hidden')" class="px-4 py-2 text-sm font-semibold text-slate-400 hover:text-white rounded-lg">Cancel</button>
                <button type="submit" class="px-5 py-2 bg-emerald-600 text-white text-sm font-bold rounded-lg hover:bg-emerald-500">Confirm Conversion</button>
            </div>
        </form>
    </div>
</div>

{{-- DELETE CONFIRM MODAL --}}
<div id="deleteModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0 bg-black/60" onclick="document.getElementById('deleteModal').classList.add('hidden')"></div>
    <div class="relative w-full max-w-sm bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10 text-center p-6">
        <form id="deleteForm" method="POST">
            @csrf
            @method('DELETE')
            <div class="w-14 h-14 bg-red-500/10 rounded-full flex items-center justify-center mx-auto mb-4">
                <span class="material-symbols-outlined text-red-400 text-3xl">delete_forever</span>
            </div>
            <h3 class="font-headline font-bold text-white text-lg mb-2">Delete Lead?</h3>
            <p class="text-slate-400 text-sm mb-6">This will remove <strong id="deleteLeadName" class="text-white"></strong>'s lead record.</p>
            <div class="flex gap-3">
                <button type="button" onclick="document.getElementById('deleteModal').classList.add('hidden')" class="flex-1 py-2.5 text-sm font-semibold text-slate-400 hover:text-white rounded-lg border border-white/10">Cancel</button>
                <button type="submit" class="flex-1 py-2.5 bg-red-500 text-white text-sm font-bold rounded-lg hover:bg-red-600">Yes, Delete</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openEditLeadModal(lead) {
        document.getElementById('editLeadForm').action = '/admin/crm/leads/' + lead.id;
        document.getElementById('edit_name').value = lead.name;
        document.getElementById('edit_phone').value = lead.phone;
        document.getElementById('edit_status').value = lead.status;
        document.getElementById('edit_next_followup_date').value = lead.next_followup_date ? lead.next_followup_date.substring(0, 10) : '';
        document.getElementById('edit_notes').value = lead.notes || '';
        document.getElementById('editLeadModal').classList.remove('hidden');
    }

    function openFollowupModal(leadId, leadName) {
        document.getElementById('followup_lead_id').value = leadId;
        document.getElementById('followup_lead_name').textContent = leadName;
        document.getElementById('followupModal').classList.remove('hidden');
    }

    function openConvertModal(leadId, leadName, branchId, courseId) {
        document.getElementById('convertForm').action = '/admin/crm/leads/' + leadId + '/convert';
        document.getElementById('convertLeadName').textContent = leadName;
        if (branchId) document.getElementById('convert_branch_id').value = branchId;
        if (courseId) document.getElementById('convert_course_id').value = courseId;
        document.getElementById('convertModal').classList.remove('hidden');
    }

    function confirmDelete(id, name) {
        document.getElementById('deleteForm').action = '/admin/crm/leads/' + id;
        document.getElementById('deleteLeadName').textContent = name;
        document.getElementById('deleteModal').classList.remove('hidden');
    }
</script>
@endsection
