@extends('admin.layout')
@section('title', 'Teacher Allocation')
@php $activePage = 'teacher-allocation'; $pageTitle = 'Teacher Allocation'; @endphp
@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
    <div>
        <h2 class="font-headline text-2xl font-bold text-white">Teacher Subject Allocation</h2>
        <p class="text-slate-400 text-sm mt-1">Assign qualified instructors to courses, modules, and class batches</p>
    </div>
    <button onclick="document.getElementById('allocTeacherModal').classList.remove('hidden')"
        class="flex items-center gap-2 px-4 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all">
        <span class="material-symbols-outlined text-[16px]">add</span>Assign Instructor
    </button>
</div>

{{-- Allocation List --}}
<div class="glass-card rounded-xl overflow-hidden">
    <div class="px-5 py-4 border-b border-white/10 bg-surface1/50 flex items-center justify-between">
        <h4 class="font-headline font-bold text-white text-sm">Instructor Assignments Table</h4>
    </div>
    <table class="w-full text-left text-xs">
        <thead>
            <tr class="bg-surface1/30 border-b border-white/5">
                @foreach(['Instructor Name','Assigned Course','Active Batch','Schedule Day / Load','Assigned On','Action'] as $h)
                <th class="px-5 py-3 font-bold uppercase tracking-wider text-slate-400">{{ $h }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @foreach([
                ['Dr. Rajesh Kumar','Full Stack Dev','FS-Nov23','Tue, Thu (02:00 PM)','10 Nov 2023'],
                ['Prof. Anita Sharma','Data Science Pro','DS-Oct23','Mon, Wed, Fri (09:00 AM)','15 Oct 2023'],
                ['Mr. Vikram Singh','Python Programming','PY-Jan24','Mon, Tue, Thu (07:00 PM)','05 Jan 2024'],
                ['Ms. Priya Nair','UI/UX Design','UX-Dec23','Sat (Weekend)','01 Dec 2023']
            ] as [$name,$course,$batch,$load,$date])
            <tr class="hover:bg-white/3">
                <td class="px-5 py-3.5 font-bold text-white flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-emerald-400"></span>{{ $name }}</td>
                <td class="px-5 py-3.5 text-slate-300 font-semibold">{{ $course }}</td>
                <td class="px-5 py-3.5"><span class="px-2 py-0.5 bg-primary/10 text-primary text-[10px] rounded font-mono font-bold">{{ $batch }}</span></td>
                <td class="px-5 py-3.5 text-slate-400 font-mono">{{ $load }}</td>
                <td class="px-5 py-3.5 text-slate-500">{{ $date }}</td>
                <td class="px-5 py-3.5">
                    <button onclick="showToast('Reallocation request sent','info')" class="text-xs text-primary hover:underline font-bold">Reassign</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- ALLOCATE TEACHER MODAL --}}
<div id="allocTeacherModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0" onclick="document.getElementById('allocTeacherModal').classList.add('hidden')"></div>
    <div class="relative w-full max-w-md bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
        <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
            <h3 class="font-headline font-bold text-white text-base">Assign Instructor to Batch</h3>
            <button onclick="document.getElementById('allocTeacherModal').classList.add('hidden')" class="text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-white/5"><span class="material-symbols-outlined">close</span></button>
        </div>
        <div class="px-6 py-5 space-y-4">
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Select Instructor *</label>
                <select class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50"><option>Dr. Rajesh Kumar</option><option>Prof. Anita Sharma</option></select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Select Course *</label>
                <select class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50"><option>Full Stack Dev</option><option>Data Science Pro</option></select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Select Batch *</label>
                <select class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50"><option>FS-Nov23</option><option>DS-Oct23</option></select>
            </div>
        </div>
        <div class="flex justify-between px-6 py-4 border-t border-white/10">
            <button onclick="document.getElementById('allocTeacherModal').classList.add('hidden')" class="px-4 py-2 text-sm text-slate-400 hover:text-white rounded-lg">Cancel</button>
            <button onclick="showToast('Instructor allocated successfully!','success'); document.getElementById('allocTeacherModal').classList.add('hidden')" class="px-5 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Allocate</button>
        </div>
    </div>
</div>
@endsection
