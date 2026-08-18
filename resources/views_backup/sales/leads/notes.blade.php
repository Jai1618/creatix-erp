@extends('sales.layout')
@section('title', 'Call Notes')
@php $activePage = 'leads-notes'; $pageTitle = 'Call Notes'; $adminName = 'Sales Executive'; $adminRole = 'Sales Team'; @endphp

@section('content')
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('sales.leads') }}" class="p-2 rounded-lg bg-surface1 border border-white/10 text-slate-400 hover:text-white transition-all">
        <span class="material-symbols-outlined text-[18px]">arrow_back</span>
    </a>
    <div>
        <h2 class="font-headline text-2xl font-bold text-white">Call Notes Log</h2>
        <p class="text-slate-400 text-sm mt-0.5">Track all call conversations and interaction history</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Call Log List --}}
    <div class="lg:col-span-2 space-y-4">
        @foreach([
            ['Rahul Sharma', '+91 98765 43210', 'Full Stack Dev', 'Interested', 'indigo', 'Today, 10:00 AM',
             'Called regarding Full Stack course. Very interested in MERN stack. Wants weekend batch. Needs EMI option. Will call back on Monday to confirm.',
             'Amit S.'],
            ['Sneha Gupta', '+91 87654 32109', 'Data Science Pro', 'Demo', 'cyan', 'Yesterday, 3:00 PM',
             'Demo session was great. She liked the curriculum. Concerned about placement. Will send placement statistics on email.',
             'Priya M.'],
            ['Vikram Singh', '+91 76543 21098', 'UI/UX Design', 'Follow-up', 'amber', 'Oct 23, 11:30 AM',
             'Second call done. Waiting for approval from parents. Will decide this weekend. Reminded about early bird discount ending.',
             'Rahul V.'],
            ['Anjali Mehta', '+91 65432 10987', 'Cloud Computing', 'Lost', 'red', 'Oct 20, 2:00 PM',
             'She opted for a competitor. Fee was the main concern. Offered scholarship but she already paid elsewhere.',
             'Priya M.'],
        ] as [$name, $phone, $course, $status, $color, $time, $notes, $by])
        <div class="glass-card rounded-2xl p-5">
            <div class="flex items-start justify-between gap-4 mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-{{ $color }}-500/15 text-{{ $color }}-400 font-bold flex items-center justify-center">{{ substr($name, 0, 1) }}</div>
                    <div>
                        <p class="text-sm font-bold text-white">{{ $name }}</p>
                        <p class="text-xs text-slate-500">{{ $phone }} • {{ $course }}</p>
                    </div>
                </div>
                <div class="text-right shrink-0">
                    <span class="text-[10px] px-2 py-1 rounded-full bg-{{ $color }}-500/10 text-{{ $color }}-400 font-bold border border-{{ $color }}-500/20">{{ $status }}</span>
                    <p class="text-[10px] text-slate-500 mt-1.5">{{ $time }}</p>
                </div>
            </div>
            <div class="bg-surface1 rounded-xl p-4 mb-4">
                <p class="text-sm text-slate-300 leading-relaxed">{{ $notes }}</p>
            </div>
            <div class="flex items-center justify-between">
                <p class="text-xs text-slate-500">By: <span class="text-slate-300 font-semibold">{{ $by }}</span></p>
                <div class="flex gap-2">
                    <button onclick="showToast('Reply added','success')" class="text-xs font-bold text-primary hover:underline">Add Reply</button>
                    <span class="text-slate-700">|</span>
                    <a href="{{ route('sales.leads.followup') }}" class="text-xs font-bold text-amber-400 hover:underline">Set Follow-up</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Add New Note --}}
    <div>
        <div class="glass-card rounded-2xl p-6 sticky top-24">
            <h4 class="font-headline text-base font-bold text-white mb-5 flex items-center gap-2">
                <span class="material-symbols-outlined text-amber-400 text-[20px]">speaker_notes</span>
                Log New Call Note
            </h4>
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Lead Name *</label>
                    <input type="text" placeholder="Select or type lead name..." class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Call Notes *</label>
                    <textarea rows="4" placeholder="What was discussed? Key concerns, interests, next steps..." class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Update Status To</label>
                    <select class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none">
                        <option value="">No Change</option>
                        <option>Interested</option>
                        <option>Follow-up</option>
                        <option>Demo</option>
                        <option>Admission</option>
                        <option>Lost</option>
                    </select>
                </div>
                <button onclick="showToast('Call note saved!','success')" class="w-full py-2.5 bg-primary text-white text-sm font-bold rounded-xl hover:bg-indigo-500 transition-all shadow-lg shadow-indigo-500/20">
                    Save Note
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
