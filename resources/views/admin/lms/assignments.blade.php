@extends('admin.layout')
@section('title', 'Assignments')
@php $activePage = 'lms-assignments'; $pageTitle = 'Assignments'; @endphp
@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h2 class="font-headline text-2xl font-bold text-white">Course Assignments Workspace</h2>
        <p class="text-slate-400 text-sm mt-1">Issue and review assignments for enrolled batches</p>
    </div>
    <button onclick="document.getElementById('createAssignModal').classList.remove('hidden')" class="flex items-center gap-2 px-4 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all">
        <span class="material-symbols-outlined text-[16px]">add</span>Create Assignment
    </button>
</div>

<div class="glass-card rounded-xl overflow-hidden">
    <div class="px-5 py-4 border-b border-white/10 bg-surface1/50">
        <h4 class="font-headline font-bold text-white text-sm">Active Assignments Queue</h4>
    </div>
    <table class="w-full text-left text-xs">
        <thead>
            <tr class="bg-surface1/30 border-b border-white/5">
                @foreach(['Assignment Title','Batch','Submitted Count','Due Date','Status','Action'] as $h)
                <th class="px-5 py-3 font-bold uppercase tracking-wider text-slate-400">{{ $h }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @foreach([
                ['HTML Responsive Portfolio','FS-Nov23','18 / 32','24 Jul 2026','active','emerald'],
                ['Python Statistics Worksheet','DS-Oct23','26 / 28','22 Jul 2026','active','emerald'],
                ['SQL Query Exercises','DS-Oct23','28 / 28','15 Jul 2026','closed','red']
            ] as [$name,$batch,$sub,$date,$status,$c])
            <tr class="hover:bg-white/3">
                <td class="px-5 py-3.5 font-bold text-white flex items-center gap-2"><span class="material-symbols-outlined text-[16px] text-slate-400">assignment</span>{{ $name }}</td>
                <td class="px-5 py-3.5 text-slate-400 font-mono">{{ $batch }}</td>
                <td class="px-5 py-3.5 text-slate-400 font-mono">{{ $sub }}</td>
                <td class="px-5 py-3.5 text-slate-500 font-mono">{{ $date }}</td>
                <td class="px-5 py-3.5"><span class="px-2 py-0.5 rounded-full font-bold text-[10px] bg-{{ $c }}-500/10 text-{{ $c }}-400 border border-{{ $c }}-500/20 capitalize">{{ $status }}</span></td>
                <td class="px-5 py-3.5">
                    <button onclick="showToast('Loading grading submissions...','info')" class="text-xs text-primary hover:underline font-bold">Grade Submissions</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- CREATE ASSIGNMENT MODAL --}}
<div id="createAssignModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0" onclick="document.getElementById('createAssignModal').classList.add('hidden')"></div>
    <div class="relative w-full max-w-md bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
        <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
            <h3 class="font-headline font-bold text-white text-base">Create Assignment</h3>
            <button onclick="document.getElementById('createAssignModal').classList.add('hidden')" class="text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-white/5"><span class="material-symbols-outlined">close</span></button>
        </div>
        <div class="px-6 py-5 space-y-4">
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Assignment Title *</label>
                <input type="text" placeholder="e.g. JavaScript Arrays Exercise" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Target Batch</label>
                    <select class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white"><option>FS-Nov23</option><option>DS-Oct23</option></select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Due Date</label>
                    <input type="date" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white">
                </div>
            </div>
        </div>
        <div class="flex justify-between px-6 py-4 border-t border-white/10">
            <button onclick="document.getElementById('createAssignModal').classList.add('hidden')" class="px-4 py-2 text-sm text-slate-400 hover:text-white rounded-lg">Cancel</button>
            <button onclick="showToast('Assignment created!','success'); document.getElementById('createAssignModal').classList.add('hidden')" class="px-5 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Create</button>
        </div>
    </div>
</div>
@endsection

