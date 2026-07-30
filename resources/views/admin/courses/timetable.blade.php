@extends('admin.layout')
@section('title', 'Timetable')
@php $activePage = 'timetable'; $pageTitle = 'Class Timetable'; @endphp
@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
    <div>
        <h2 class="font-headline text-2xl font-bold text-white">Class Timetable</h2>
        <p class="text-slate-400 text-sm mt-1">Schedule and monitor weekly class slots and room allotments</p>
    </div>
    <button onclick="document.getElementById('addSlotModal').classList.remove('hidden')"
        class="flex items-center gap-2 px-4 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all">
        <span class="material-symbols-outlined text-[16px]">add</span>Add Time Slot
    </button>
</div>

{{-- Weekly Grid --}}
<div class="glass-card rounded-2xl p-6 overflow-x-auto">
    <div class="min-w-[800px] space-y-4">
        {{-- Days columns header --}}
        <div class="grid grid-cols-6 gap-3 text-center text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">
            <div>Timings</div><div>Monday</div><div>Tuesday</div><div>Wednesday</div><div>Thursday</div><div>Friday</div>
        </div>

        {{-- Row 1: Morning Slot --}}
        <div class="grid grid-cols-6 gap-3 items-center">
            <div class="text-xs font-mono font-bold text-slate-500 py-4 text-center bg-surface1/30 rounded-xl">09:00 AM - 11:30 AM</div>
            <div class="bg-indigo-500/10 border border-indigo-500/20 rounded-xl p-3.5 text-center">
                <p class="text-xs font-bold text-white">DS-Oct23</p>
                <p class="text-[10px] text-slate-400 mt-0.5">Prof. Anita</p>
                <span class="text-[9px] text-indigo-400 font-bold block mt-1 font-mono">Room 302</span>
            </div>
            <div class="text-slate-600 text-center py-4 bg-white/[0.01] border border-dashed border-white/5 rounded-xl text-xs">— No Class —</div>
            <div class="bg-indigo-500/10 border border-indigo-500/20 rounded-xl p-3.5 text-center">
                <p class="text-xs font-bold text-white">DS-Oct23</p>
                <p class="text-[10px] text-slate-400 mt-0.5">Prof. Anita</p>
                <span class="text-[9px] text-indigo-400 font-bold block mt-1 font-mono">Room 302</span>
            </div>
            <div class="text-slate-600 text-center py-4 bg-white/[0.01] border border-dashed border-white/5 rounded-xl text-xs">— No Class —</div>
            <div class="bg-indigo-500/10 border border-indigo-500/20 rounded-xl p-3.5 text-center">
                <p class="text-xs font-bold text-white">DS-Oct23</p>
                <p class="text-[10px] text-slate-400 mt-0.5">Prof. Anita</p>
                <span class="text-[9px] text-indigo-400 font-bold block mt-1 font-mono">Room 302</span>
            </div>
        </div>

        {{-- Row 2: Afternoon Slot --}}
        <div class="grid grid-cols-6 gap-3 items-center">
            <div class="text-xs font-mono font-bold text-slate-500 py-4 text-center bg-surface1/30 rounded-xl">02:00 PM - 04:30 PM</div>
            <div class="text-slate-600 text-center py-4 bg-white/[0.01] border border-dashed border-white/5 rounded-xl text-xs">— No Class —</div>
            <div class="bg-violet-500/10 border border-violet-500/20 rounded-xl p-3.5 text-center">
                <p class="text-xs font-bold text-white">FS-Nov23</p>
                <p class="text-[10px] text-slate-400 mt-0.5">Dr. Rajesh</p>
                <span class="text-[9px] text-violet-400 font-bold block mt-1 font-mono">Room 304</span>
            </div>
            <div class="text-slate-600 text-center py-4 bg-white/[0.01] border border-dashed border-white/5 rounded-xl text-xs">— No Class —</div>
            <div class="bg-violet-500/10 border border-violet-500/20 rounded-xl p-3.5 text-center">
                <p class="text-xs font-bold text-white">FS-Nov23</p>
                <p class="text-[10px] text-slate-400 mt-0.5">Dr. Rajesh</p>
                <span class="text-[9px] text-violet-400 font-bold block mt-1 font-mono">Room 304</span>
            </div>
            <div class="text-slate-600 text-center py-4 bg-white/[0.01] border border-dashed border-white/5 rounded-xl text-xs">— No Class —</div>
        </div>
    </div>
</div>

{{-- ADD SLOT MODAL --}}
<div id="addSlotModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0" onclick="document.getElementById('addSlotModal').classList.add('hidden')"></div>
    <div class="relative w-full max-w-md bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
        <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
            <h3 class="font-headline font-bold text-white text-base">Add Class Time Slot</h3>
            <button onclick="document.getElementById('addSlotModal').classList.add('hidden')" class="text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-white/5"><span class="material-symbols-outlined">close</span></button>
        </div>
        <div class="px-6 py-5 space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Select Batch</label>
                    <select class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white"><option>DS-Oct23</option><option>FS-Nov23</option></select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Room No</label>
                    <select class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white"><option>Room 302</option><option>Room 304</option><option>Lab 1</option></select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Day</label>
                    <select class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white"><option>Monday</option><option>Tuesday</option><option>Wednesday</option></select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Timing Slot</label>
                    <select class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white"><option>09:00 AM - 11:30 AM</option><option>02:00 PM - 04:30 PM</option></select>
                </div>
            </div>
        </div>
        <div class="flex justify-between px-6 py-4 border-t border-white/10">
            <button onclick="document.getElementById('addSlotModal').classList.add('hidden')" class="px-4 py-2 text-sm text-slate-400 hover:text-white rounded-lg">Cancel</button>
            <button onclick="showToast('Timetable slot allocated successfully!','success'); document.getElementById('addSlotModal').classList.add('hidden')" class="px-5 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Add Slot</button>
        </div>
    </div>
</div>
@endsection
