@extends('admin.layout')
@section('title', 'Batch Management')
@php $activePage = 'batches'; $pageTitle = 'Batch Management'; @endphp
@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
    <div>
        <h2 class="font-headline text-2xl font-bold text-white">Batch Management</h2>
        <p class="text-slate-400 text-sm mt-1">Configure and manage class batches and schedules</p>
    </div>
    <button onclick="document.getElementById('createBatchModal').classList.remove('hidden')"
        class="flex items-center gap-2 px-4 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all">
        <span class="material-symbols-outlined text-[16px]">add</span>Create Batch
    </button>
</div>

{{-- Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    @foreach([['Active Batches','34','groups','indigo'],['Upcoming','4','schedule','cyan'],['Teachers Assigned','28','record_voice_over','emerald'],['Avg Students / Batch','25','school','amber']] as [$l,$v,$i,$c])
    <div class="glass-card rounded-xl p-5 flex items-center gap-4 cursor-default">
        <div class="p-2.5 bg-{{ $c }}-500/10 rounded-xl"><span class="material-symbols-outlined text-{{ $c }}-400 text-[22px]">{{ $i }}</span></div>
        <div><p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">{{ $l }}</p><h3 class="font-headline text-2xl font-bold text-white">{{ $v }}</h3></div>
    </div>
    @endforeach
</div>

{{-- Table --}}
<div class="glass-card rounded-xl overflow-hidden">
    <div class="px-5 py-4 border-b border-white/10 bg-surface1/50 flex items-center justify-between">
        <h4 class="font-headline font-bold text-white text-sm">Active Batches List</h4>
    </div>
    <table class="w-full text-left text-xs">
        <thead>
            <tr class="bg-surface1/30 border-b border-white/5">
                @foreach(['Batch Code','Course Name','Timings','Days','Allocated Students','Instructor','Status'] as $h)
                <th class="px-5 py-3 font-bold uppercase tracking-wider text-slate-400">{{ $h }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @foreach([
                ['DS-Oct23','Data Science Pro','09:00 AM - 11:30 AM','Mon, Wed, Fri','28 Students','Prof. Anita Sharma','active'],
                ['FS-Nov23','Full Stack Dev','02:00 PM - 04:30 PM','Tue, Thu','32 Students','Dr. Rajesh Kumar','active'],
                ['UX-Dec23','UI/UX Design','10:00 AM - 04:00 PM','Sat (Weekend)','18 Students','Ms. Priya Nair','active'],
                ['PY-Jan24','Python Programming','07:00 PM - 09:00 PM','Mon, Tue, Thu','25 Students','Mr. Vikram Singh','upcoming']
            ] as [$code,$course,$time,$days,$count,$teacher,$status])
            @php $sc = $status === 'active' ? 'emerald' : 'cyan'; @endphp
            <tr class="hover:bg-white/3">
                <td class="px-5 py-3.5 font-mono text-indigo-400 font-bold">{{ $code }}</td>
                <td class="px-5 py-3.5 font-bold text-white">{{ $course }}</td>
                <td class="px-5 py-3.5 text-slate-400 font-mono">{{ $time }}</td>
                <td class="px-5 py-3.5 text-slate-400">{{ $days }}</td>
                <td class="px-5 py-3.5 text-slate-500 font-bold">{{ $count }}</td>
                <td class="px-5 py-3.5 text-slate-400">{{ $teacher }}</td>
                <td class="px-5 py-3.5"><span class="px-2 py-0.5 rounded-full font-bold text-[10px] bg-{{ $sc }}-500/10 text-{{ $sc }}-400 border border-{{ $sc }}-500/20 capitalize">{{ $status }}</span></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- CREATE BATCH MODAL --}}
<div id="createBatchModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0" onclick="document.getElementById('createBatchModal').classList.add('hidden')"></div>
    <div class="relative w-full max-w-md bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
        <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
            <h3 class="font-headline font-bold text-white text-base">Create New Batch</h3>
            <button onclick="document.getElementById('createBatchModal').classList.add('hidden')" class="text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-white/5"><span class="material-symbols-outlined">close</span></button>
        </div>
        <div class="px-6 py-5 space-y-4">
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Batch Code *</label>
                <input type="text" placeholder="e.g. FS-Feb24" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white focus:ring-1 focus:ring-primary/50">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Select Course *</label>
                <select class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white focus:ring-1 focus:ring-primary/50"><option>Full Stack Dev</option><option>Data Science Pro</option></select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Start Time</label>
                    <input type="time" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">End Time</label>
                    <input type="time" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white">
                </div>
            </div>
        </div>
        <div class="flex justify-between px-6 py-4 border-t border-white/10">
            <button onclick="document.getElementById('createBatchModal').classList.add('hidden')" class="px-4 py-2 text-sm text-slate-400 hover:text-white rounded-lg">Cancel</button>
            <button onclick="showToast('Batch created!','success'); document.getElementById('createBatchModal').classList.add('hidden')" class="px-5 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Create</button>
        </div>
    </div>
</div>
@endsection
