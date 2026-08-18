@extends('sales.layout')
@section('title', 'Lead Management')
@php $activePage = 'leads'; $pageTitle = 'Lead Management'; $adminName = 'Sales Executive'; $adminRole = 'Sales Team'; @endphp

@section('content')
{{-- Page Header --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h2 class="font-headline text-2xl lg:text-3xl font-bold text-white">Lead Management</h2>
        <p class="text-slate-400 text-sm mt-1">Manage inquiries, follow-ups, and conversions</p>
    </div>
    <div class="flex items-center gap-3">
        <button onclick="openModal('newLeadModal')"
            class="flex items-center gap-2 px-4 py-2 rounded-lg bg-primary text-white text-sm font-bold shadow-lg shadow-indigo-500/20 hover:scale-[1.02] active:scale-95 transition-all">
            <span class="material-symbols-outlined text-[16px]">add</span>New Lead
        </button>
    </div>
</div>

{{-- Filters --}}
<div class="glass-card rounded-xl p-4 mb-6 flex flex-wrap items-center gap-4">
    <div class="relative group flex-1 min-w-[200px]">
        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">search</span>
        <input type="text" placeholder="Search leads by name, email, or phone..."
            class="w-full bg-surface1 border border-white/10 rounded-lg pl-10 pr-4 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-1 focus:ring-primary/50 transition-all">
    </div>
    <select class="bg-surface1 border border-white/10 text-slate-300 text-sm rounded-lg px-4 py-2 focus:ring-primary/50">
        <option value="">All Statuses</option>
        <option>Interested</option>
        <option>Follow-up</option>
        <option>Demo</option>
        <option>Admission</option>
        <option>Lost</option>
    </select>
    <select class="bg-surface1 border border-white/10 text-slate-300 text-sm rounded-lg px-4 py-2 focus:ring-primary/50">
        <option value="">All Courses</option>
        <option>Full Stack Development</option>
        <option>Data Science Pro</option>
        <option>UI/UX Design</option>
    </select>
</div>

{{-- Leads Table --}}
<div class="glass-card rounded-2xl overflow-hidden mb-6">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-white/5 border-b border-white/10">
                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Lead Info</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Course</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Next Follow-up</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @foreach([
                    ['Rahul Sharma', 'rahul@example.com', '+91 9876543210', 'Full Stack Dev', 'Interested', 'indigo', 'Today, 2:30 PM'],
                    ['Sneha Gupta', 'sneha.g@example.com', '+91 8765432109', 'Data Science Pro', 'Demo', 'cyan', 'Tomorrow, 11:00 AM'],
                    ['Vikram Singh', 'vikram@example.com', '+91 7654321098', 'UI/UX Design', 'Follow-up', 'amber', 'Oct 25, 4:00 PM'],
                    ['Anjali Mehta', 'anjali@example.com', '+91 6543210987', 'Cloud Computing', 'Lost', 'red', '-'],
                    ['Rohan Verma', 'rohan@example.com', '+91 5432109876', 'Python Programming', 'Admission', 'emerald', 'Completed'],
                ] as [$name, $email, $phone, $course, $status, $color, $followup])
                <tr class="hover:bg-white/5 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-{{ $color }}-500/20 flex items-center justify-center text-{{ $color }}-400 font-bold">
                                {{ substr($name, 0, 1) }}
                            </div>
                            <div>
                                <p class="text-sm font-bold text-white">{{ $name }}</p>
                                <p class="text-xs text-slate-400">{{ $phone }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-sm font-semibold text-slate-300">{{ $course }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <button onclick="openStatusModal('{{ $name }}', '{{ $status }}')" class="flex items-center gap-1.5 px-3 py-1 rounded-full bg-{{ $color }}-500/10 border border-{{ $color }}-500/20 text-{{ $color }}-400 text-xs font-bold hover:bg-{{ $color }}-500/20 transition-all">
                            {{ $status }}
                            <span class="material-symbols-outlined text-[14px]">arrow_drop_down</span>
                        </button>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2 text-sm text-slate-400">
                            @if($followup !== '-' && $followup !== 'Completed')
                                <span class="material-symbols-outlined text-[16px] text-amber-400">schedule</span>
                                <span class="font-medium {{ str_contains($followup, 'Today') ? 'text-amber-400' : '' }}">{{ $followup }}</span>
                            @else
                                <span class="text-slate-600 italic">{{ $followup }}</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <button onclick="openNotesModal('{{ $name }}')" class="p-1.5 rounded-lg bg-surface1 text-slate-400 hover:text-white hover:bg-white/10 transition-all tooltip-trigger" title="Call Notes">
                                <span class="material-symbols-outlined text-[18px]">speaker_notes</span>
                            </button>
                            <button class="p-1.5 rounded-lg bg-surface1 text-slate-400 hover:text-primary hover:bg-primary/10 transition-all tooltip-trigger" title="WhatsApp">
                                <span class="material-symbols-outlined text-[18px]">chat</span>
                            </button>
                            <button class="p-1.5 rounded-lg bg-surface1 text-slate-400 hover:text-emerald-400 hover:bg-emerald-500/10 transition-all tooltip-trigger" title="Convert to Admission">
                                <span class="material-symbols-outlined text-[18px]">verified_user</span>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- ============================
     NEW LEAD MODAL
     ============================ --}}
<div id="newLeadModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0" onclick="closeModal('newLeadModal')"></div>
    <div class="relative w-full max-w-xl bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
        <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-primary/10 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-primary text-[20px]">person_add</span>
                </div>
                <div>
                    <h3 class="font-headline font-bold text-white text-base">Create New Lead</h3>
                    <p class="text-xs text-slate-500">Enter lead details manually</p>
                </div>
            </div>
            <button onclick="closeModal('newLeadModal')" class="text-slate-400 hover:text-white hover:bg-white/5 p-1.5 rounded-lg transition-all">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div class="px-6 py-5 space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">First Name *</label>
                    <input type="text" placeholder="John" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white focus:ring-1 focus:ring-primary/50 transition-all">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Last Name</label>
                    <input type="text" placeholder="Doe" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white focus:ring-1 focus:ring-primary/50 transition-all">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Email</label>
                    <input type="email" placeholder="john@example.com" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white focus:ring-1 focus:ring-primary/50 transition-all">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Phone *</label>
                    <input type="tel" placeholder="+91" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white focus:ring-1 focus:ring-primary/50 transition-all">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Course of Interest *</label>
                <select class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white focus:ring-1 focus:ring-primary/50 transition-all">
                    <option value="">Select Course</option>
                    <option>Full Stack Development</option>
                    <option>Data Science Pro</option>
                    <option>UI/UX Design</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Source</label>
                <select class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white focus:ring-1 focus:ring-primary/50 transition-all">
                    <option>Walk-in</option>
                    <option>Instagram</option>
                    <option>Facebook</option>
                    <option>Website</option>
                    <option>Referral</option>
                </select>
            </div>
        </div>
        <div class="flex items-center justify-between px-6 py-4 border-t border-white/10">
            <button onclick="closeModal('newLeadModal')" class="px-4 py-2 text-sm font-semibold text-slate-400 hover:text-white transition-all">Cancel</button>
            <button onclick="showToast('Lead created successfully!','success'); closeModal('newLeadModal')" class="px-5 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg transition-all">Save Lead</button>
        </div>
    </div>
</div>

{{-- ============================
     UPDATE STATUS MODAL
     ============================ --}}
<div id="statusModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0" onclick="closeModal('statusModal')"></div>
    <div class="relative w-full max-w-sm bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
        <div class="px-6 py-5">
            <h3 class="font-headline font-bold text-white text-lg mb-1">Update Status</h3>
            <p class="text-xs text-slate-400 mb-4">Lead: <strong id="statusLeadName" class="text-white">Rahul Sharma</strong></p>
            
            <div class="space-y-2">
                @foreach([
                    ['Interested', 'indigo', 'thumb_up'],
                    ['Follow-up', 'amber', 'phone_in_talk'],
                    ['Demo', 'cyan', 'co_present'],
                    ['Admission', 'emerald', 'verified_user'],
                    ['Lost', 'red', 'person_off']
                ] as [$status, $color, $icon])
                <button onclick="showToast('Status updated to {{ $status }}', 'success'); closeModal('statusModal')" class="w-full flex items-center gap-3 p-3 rounded-lg bg-surface1 border border-white/5 hover:border-{{ $color }}-500/40 hover:bg-white/5 transition-all group">
                    <div class="w-8 h-8 rounded-full bg-{{ $color }}-500/10 flex items-center justify-center text-{{ $color }}-400 shrink-0">
                        <span class="material-symbols-outlined text-[16px]">{{ $icon }}</span>
                    </div>
                    <span class="text-sm font-bold text-slate-200 group-hover:text-white">{{ $status }}</span>
                </button>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- ============================
     CALL NOTES / FOLLOW UP MODAL
     ============================ --}}
<div id="notesModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0" onclick="closeModal('notesModal')"></div>
    <div class="relative w-full max-w-lg bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up flex flex-col max-h-[90vh]">
        <div class="flex items-center justify-between px-6 py-4 border-b border-white/10 shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-amber-500/10 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-amber-400 text-[20px]">speaker_notes</span>
                </div>
                <div>
                    <h3 class="font-headline font-bold text-white text-base">Call Notes</h3>
                    <p class="text-xs text-slate-500" id="notesLeadName">Rahul Sharma</p>
                </div>
            </div>
            <button onclick="closeModal('notesModal')" class="text-slate-400 hover:text-white hover:bg-white/5 p-1.5 rounded-lg transition-all">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div class="px-6 py-5 overflow-y-auto flex-1 space-y-4">
            {{-- History --}}
            <div class="space-y-3">
                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Previous Notes</h4>
                <div class="p-3 bg-surface1 rounded-xl border border-white/5">
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-xs font-semibold text-slate-300">Sales Exec: Amit</span>
                        <span class="text-[10px] text-slate-500">Oct 24, 10:00 AM</span>
                    </div>
                    <p class="text-sm text-slate-400">Called regarding MERN stack. Wants weekend classes. Very interested but negotiating on fee.</p>
                </div>
            </div>
            
            <hr class="border-white/5">

            {{-- New Note --}}
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Add New Note</label>
                <textarea rows="3" placeholder="Enter conversation details..." class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white focus:ring-1 focus:ring-primary/50 transition-all"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Next Follow-up Date</label>
                    <input type="date" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white focus:ring-1 focus:ring-primary/50 transition-all" style="color-scheme: dark;">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Time</label>
                    <input type="time" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white focus:ring-1 focus:ring-primary/50 transition-all" style="color-scheme: dark;">
                </div>
            </div>
        </div>
        <div class="flex items-center justify-end px-6 py-4 border-t border-white/10 shrink-0 gap-3">
            <button onclick="closeModal('notesModal')" class="px-4 py-2 text-sm font-semibold text-slate-400 hover:text-white transition-all">Cancel</button>
            <button onclick="showToast('Notes and reminder saved!','success'); closeModal('notesModal')" class="px-5 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg transition-all">Save Notes</button>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
    }
    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
    }
    
    function openStatusModal(name, currentStatus) {
        document.getElementById('statusLeadName').textContent = name;
        openModal('statusModal');
    }

    function openNotesModal(name) {
        document.getElementById('notesLeadName').textContent = name;
        openModal('notesModal');
    }

    // Check hash on load
    window.onload = function() {
        if(window.location.hash === '#new') {
            openModal('newLeadModal');
            // remove hash without scroll
            history.replaceState(null, null, ' ');
        } else if (window.location.hash === '#leads-status') {
            openStatusModal('Sneha Gupta', 'Demo');
            history.replaceState(null, null, ' ');
        } else if (window.location.hash === '#leads-notes') {
            openNotesModal('Rahul Sharma');
            history.replaceState(null, null, ' ');
        }
    }
</script>
@endsection
