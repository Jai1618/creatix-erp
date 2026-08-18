@extends('sales.layout')
@section('title', 'Next Follow-up Reminders')
@php $activePage = 'leads-followup'; $pageTitle = 'Follow-up Reminders'; $adminName = 'Sales Executive'; $adminRole = 'Sales Team'; @endphp

@section('content')
<div class="flex items-center justify-between gap-3 mb-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('sales.leads') }}" class="p-2 rounded-lg bg-surface1 border border-white/10 text-slate-400 hover:text-white transition-all">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
        </a>
        <div>
            <h2 class="font-headline text-2xl font-bold text-white">Follow-up Reminders</h2>
            <p class="text-slate-400 text-sm mt-0.5">Never miss a follow-up – your scheduled reminders at a glance</p>
        </div>
    </div>
    <button onclick="document.getElementById('setReminderModal').classList.remove('hidden')" class="flex items-center gap-2 px-4 py-2 rounded-lg bg-primary text-white text-sm font-bold shadow-lg shadow-indigo-500/20 hover:bg-indigo-500 transition-all">
        <span class="material-symbols-outlined text-[16px]">add_alarm</span>Set Reminder
    </button>
</div>

{{-- Today Highlights --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    @foreach([['Due Today','5','red'],['Due Tomorrow','8','amber'],['This Week','18','cyan'],['Completed','32','emerald']] as [$label,$count,$color])
    <div class="glass-card rounded-xl p-4 flex items-center gap-4">
        <div class="w-12 h-12 rounded-full bg-{{ $color }}-500/10 text-{{ $color }}-400 flex items-center justify-center shrink-0">
            <p class="text-xl font-headline font-bold">{{ $count }}</p>
        </div>
        <p class="text-sm font-bold text-slate-300">{{ $label }}</p>
    </div>
    @endforeach
</div>

{{-- Timeline of Follow-ups --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="glass-card rounded-2xl p-6">
        <h4 class="font-headline text-base font-bold text-white mb-5 flex items-center gap-2">
            <span class="material-symbols-outlined text-red-400 text-[20px]">today</span>
            Today's Follow-ups
        </h4>
        <div class="space-y-4">
            @foreach([
                ['Rahul Sharma', 'Full Stack Dev', '2:30 PM', 'phone_in_talk', 'amber', 'Call to discuss EMI options'],
                ['Sneha Gupta', 'Data Science', '4:00 PM', 'co_present', 'cyan', 'Demo follow-up – share placement data'],
                ['Anjali Mehta', 'Python', '6:00 PM', 'mail', 'violet', 'Send brochure & fee structure'],
            ] as [$name, $course, $time, $icon, $color, $note])
            <div class="flex items-start gap-4 p-4 rounded-xl bg-surface1 border border-white/5 hover:border-{{ $color }}-500/20 transition-all">
                <div class="w-10 h-10 rounded-full bg-{{ $color }}-500/15 text-{{ $color }}-400 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]">{{ $icon }}</span>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex justify-between items-center mb-1">
                        <p class="text-sm font-bold text-white">{{ $name }}</p>
                        <span class="text-xs text-amber-400 font-bold">{{ $time }}</span>
                    </div>
                    <p class="text-xs text-slate-500 mb-2">{{ $course }} • {{ $note }}</p>
                    <div class="flex gap-2">
                        <button onclick="showToast('Marked as Done','success')" class="text-[10px] font-bold px-2 py-1 rounded-lg bg-emerald-500/10 text-emerald-400">✓ Done</button>
                        <button onclick="showToast('Rescheduled','info')" class="text-[10px] font-bold px-2 py-1 rounded-lg bg-white/5 text-slate-400">Reschedule</button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="glass-card rounded-2xl p-6">
        <h4 class="font-headline text-base font-bold text-white mb-5 flex items-center gap-2">
            <span class="material-symbols-outlined text-amber-400 text-[20px]">calendar_month</span>
            Upcoming Follow-ups
        </h4>
        <div class="space-y-3">
            @foreach([
                ['Tomorrow', 'Vikram Singh', 'Full Stack', '10:30 AM', 'amber'],
                ['Tomorrow', 'Rohan Verma', 'Python', '3:00 PM', 'indigo'],
                ['Wed Oct 23', 'Kavya Nair', 'Data Science', '11:00 AM', 'cyan'],
                ['Thu Oct 24', 'Arjun Khanna', 'AWS Cloud', '2:00 PM', 'violet'],
                ['Fri Oct 25', 'Deepak Raj', 'UI/UX', '5:30 PM', 'emerald'],
            ] as [$day,$name,$course,$time,$color])
            <div class="flex items-center gap-3 py-3 border-b border-white/5 last:border-0">
                <div class="w-14 text-center shrink-0">
                    <p class="text-[9px] font-bold uppercase text-slate-500">{{ $day }}</p>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-bold text-white">{{ $name }}</p>
                    <p class="text-[11px] text-slate-500">{{ $course }}</p>
                </div>
                <span class="text-xs font-semibold text-{{ $color }}-400">{{ $time }}</span>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Set Reminder Modal --}}
<div id="setReminderModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0" onclick="document.getElementById('setReminderModal').classList.add('hidden')"></div>
    <div class="relative w-full max-w-md bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
        <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
            <h3 class="font-headline font-bold text-white">Set Follow-up Reminder</h3>
            <button onclick="document.getElementById('setReminderModal').classList.add('hidden')" class="text-slate-400 hover:text-white p-1.5 rounded-lg transition-all">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div class="px-6 py-5 space-y-4">
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Lead Name *</label>
                <input type="text" placeholder="Search lead..." class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Date *</label>
                    <input type="date" class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none" style="color-scheme: dark;">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Time *</label>
                    <input type="time" class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none" style="color-scheme: dark;">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Reminder Type</label>
                <select class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none">
                    <option>Phone Call</option>
                    <option>WhatsApp Message</option>
                    <option>Email</option>
                    <option>Demo Visit</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Notes</label>
                <textarea rows="2" placeholder="What to discuss..." class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none"></textarea>
            </div>
        </div>
        <div class="flex justify-end px-6 py-4 border-t border-white/10 gap-3">
            <button onclick="document.getElementById('setReminderModal').classList.add('hidden')" class="px-4 py-2 text-sm text-slate-400 hover:text-white">Cancel</button>
            <button onclick="showToast('Reminder set successfully!','success'); document.getElementById('setReminderModal').classList.add('hidden')" class="px-5 py-2 bg-primary text-white text-sm font-bold rounded-xl hover:bg-indigo-500 shadow-lg transition-all">Set Reminder</button>
        </div>
    </div>
</div>
@endsection
