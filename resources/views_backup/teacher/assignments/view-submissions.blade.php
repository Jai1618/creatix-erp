@php $active = 'assignments.submissions'; @endphp
@extends('teacher._layout')

@section('title', 'View Student Submissions')
@section('breadcrumb', 'View Submissions')

@section('header-actions')
<button onclick="showBulkModal()" class="bg-primary text-on-primary text-xs font-semibold py-2 px-4 rounded-lg hover:bg-primary-container transition-colors flex items-center gap-1.5">
    <span class="material-symbols-outlined" style="font-size:14px;">done_all</span> Bulk Grade
</button>
@endsection

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
    <div>
        <h1 class="font-headline font-bold text-2xl text-on-surface">View Student Submissions</h1>
        <p class="text-on-surface-variant text-sm mt-0.5">Review and grade student assignment submissions</p>
    </div>
</div>

<!-- Filters -->
<div class="glass-panel rounded-xl p-4 flex flex-wrap items-center gap-3">
    <select class="bg-surface-container border border-surface-border rounded-lg py-2 px-3 text-sm text-on-surface focus:outline-none focus:border-primary appearance-none">
        <option>All Assignments</option><option>CS-405 Mid-Term</option><option>CS-101 Quiz 3</option><option>CS-302 Lab Report</option>
    </select>
    <select class="bg-surface-container border border-surface-border rounded-lg py-2 px-3 text-sm text-on-surface focus:outline-none focus:border-primary appearance-none">
        <option>All Batches</option><option>CS-101 (A)</option><option>CS-302 (B)</option><option>CS-405 (A)</option>
    </select>
    <div class="flex gap-1.5">
        <button class="text-xs py-1.5 px-3 rounded-lg bg-primary/15 text-primary font-medium border border-primary/20">All</button>
        <button class="text-xs py-1.5 px-3 rounded-lg bg-surface-container text-on-surface-variant hover:bg-surface-container-high border border-surface-border transition-colors">Pending</button>
        <button class="text-xs py-1.5 px-3 rounded-lg bg-surface-container text-on-surface-variant hover:bg-surface-container-high border border-surface-border transition-colors">Graded</button>
    </div>
    <div class="relative ml-auto">
        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant" style="font-size:16px;">search</span>
        <input type="text" placeholder="Search student..." class="bg-surface-container border border-surface-border rounded-lg py-2 pl-9 pr-3 text-sm text-on-surface placeholder:text-on-surface-variant focus:outline-none focus:border-primary w-48"/>
    </div>
</div>

<!-- Summary -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    <div class="glass-panel rounded-xl p-4 text-center"><div class="text-2xl font-bold text-primary">155</div><div class="text-xs text-on-surface-variant mt-1">Total Submissions</div></div>
    <div class="glass-panel rounded-xl p-4 text-center"><div class="text-2xl font-bold text-warning-amber">62</div><div class="text-xs text-on-surface-variant mt-1">Pending Review</div></div>
    <div class="glass-panel rounded-xl p-4 text-center"><div class="text-2xl font-bold text-success-green">93</div><div class="text-xs text-on-surface-variant mt-1">Graded</div></div>
    <div class="glass-panel rounded-xl p-4 text-center"><div class="text-2xl font-bold text-secondary">74.5</div><div class="text-xs text-on-surface-variant mt-1">Avg Score</div></div>
</div>

<!-- Submissions Table -->
<div class="glass-panel rounded-xl overflow-hidden">
    <div class="px-5 py-3.5 border-b border-surface-border bg-surface-card/60 flex items-center justify-between">
        <h2 class="font-headline font-semibold text-base text-on-surface">CS-405 Mid-Term Project Submissions</h2>
        <span class="badge bg-warning-amber/10 text-warning-amber text-xs">23 Pending</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full border-collapse text-left" style="min-width:750px;">
            <thead>
                <tr class="bg-surface-container-low text-xs font-semibold text-on-surface-variant uppercase tracking-wider">
                    <th class="py-2.5 px-4"><input type="checkbox" class="accent-primary"/></th>
                    <th class="py-2.5 px-4">Student</th>
                    <th class="py-2.5 px-4">Assignment</th>
                    <th class="py-2.5 px-4">Submitted</th>
                    <th class="py-2.5 px-4">File</th>
                    <th class="py-2.5 px-4">Score</th>
                    <th class="py-2.5 px-4">Status</th>
                    <th class="py-2.5 px-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-surface-border text-sm text-on-surface">
                @php
                $subs = [
                    ['Arjun Jain','2021045','CS-405 Mid-Term','Jul 20, 09:30','report_final.pdf',88,'graded'],
                    ['Sarah Menon','2021089','CS-405 Mid-Term','Jul 20, 11:00','algo_project.pdf',92,'graded'],
                    ['Ravi Kumar','2021034','CS-405 Mid-Term','Jul 20, 14:20','submission.pdf',null,'pending'],
                    ['Priya Nair','2021078','CS-405 Mid-Term','Jul 21, 08:45','mid_term_priya.pdf',null,'pending'],
                    ['Vikram Rao','2021012','CS-405 Mid-Term','Jul 19, 23:55','final_rao.pdf',75,'graded'],
                    ['Ananya Patel','2021056','CS-405 Mid-Term','Jul 20, 17:30','ananya_proj.pdf',null,'pending'],
                    ['Kiran Sharma','2021067','CS-405 Mid-Term','Jul 21, 07:00','kiran_algo.pdf',null,'pending'],
                    ['Deepa Reddy','2021091','CS-405 Mid-Term','Jul 20, 12:15','deepa_final.pdf',95,'graded'],
                ];
                @endphp
                @foreach($subs as $s)
                <tr class="hover:bg-surface-container-lowest/40 transition-colors">
                    <td class="py-3 px-4"><input type="checkbox" class="accent-primary"/></td>
                    <td class="py-3 px-4">
                        <div class="flex items-center gap-2.5">
                            <div class="w-7 h-7 rounded-full bg-surface-container-high flex items-center justify-center text-xs font-bold text-on-surface-variant">{{ substr($s[0],0,2) }}</div>
                            <div>
                                <div class="font-medium text-on-surface text-sm">{{ $s[0] }}</div>
                                <div class="text-[10px] text-on-surface-variant font-mono">{{ $s[1] }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="py-3 px-4 text-xs text-on-surface-variant">{{ $s[2] }}</td>
                    <td class="py-3 px-4 text-xs text-on-surface-variant font-mono">{{ $s[3] }}</td>
                    <td class="py-3 px-4">
                        <button class="flex items-center gap-1 text-xs text-primary hover:underline">
                            <span class="material-symbols-outlined" style="font-size:14px;fill:0;">description</span> {{ $s[4] }}
                        </button>
                    </td>
                    <td class="py-3 px-4">
                        @if($s[5])
                            <span class="font-bold {{ $s[5]>=80?'text-success-green':'text-warning-amber' }}">{{ $s[5] }}/100</span>
                        @else
                            <button onclick="showGradeModal('{{ $s[0] }}')" class="text-xs bg-primary/15 text-primary px-2 py-1 rounded-lg hover:bg-primary/25 transition-colors border border-primary/20">Enter Grade</button>
                        @endif
                    </td>
                    <td class="py-3 px-4">
                        <span class="badge {{ $s[6]==='graded'?'bg-success-green/10 text-success-green':'bg-warning-amber/10 text-warning-amber' }} text-[10px]">
                            {{ ucfirst($s[6]) }}
                        </span>
                    </td>
                    <td class="py-3 px-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <button onclick="showGradeModal('{{ $s[0] }}')" class="p-1.5 rounded-lg hover:bg-surface-container-high transition-colors" title="Grade">
                                <span class="material-symbols-outlined text-primary" style="font-size:16px;fill:0;">grade</span>
                            </button>
                            <button class="p-1.5 rounded-lg hover:bg-surface-container-high transition-colors" title="Download">
                                <span class="material-symbols-outlined text-on-surface-variant" style="font-size:16px;fill:0;">download</span>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Grade Modal -->
<div id="grade-modal" class="fixed inset-0 z-[200] items-center justify-center p-4 hidden">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="hideGradeModal()"></div>
    <div class="glass-panel rounded-2xl w-full max-w-md z-10 p-6 relative">
        <button onclick="hideGradeModal()" class="absolute top-4 right-4 p-1.5 rounded-lg hover:bg-surface-container-high">
            <span class="material-symbols-outlined text-on-surface-variant" style="font-size:18px;fill:0;">close</span>
        </button>
        <h3 class="font-headline font-bold text-lg text-on-surface mb-1">Grade Submission</h3>
        <p id="grade-student-name" class="text-on-surface-variant text-sm mb-5">Student Name</p>
        <div class="space-y-4">
            <div>
                <label class="text-xs font-semibold text-on-surface-variant block mb-1.5">Score (out of 100)</label>
                <input type="number" min="0" max="100" placeholder="e.g. 85" class="w-full bg-surface-container border border-surface-border rounded-xl py-2.5 px-4 text-sm text-on-surface focus:outline-none focus:border-primary transition-colors text-2xl font-bold"/>
            </div>
            <div>
                <label class="text-xs font-semibold text-on-surface-variant block mb-1.5">Feedback / Remarks</label>
                <textarea rows="3" placeholder="Add feedback for the student..." class="w-full bg-surface-container border border-surface-border rounded-xl py-2.5 px-4 text-sm text-on-surface placeholder:text-on-surface-variant focus:outline-none focus:border-primary transition-colors resize-none"></textarea>
            </div>
            <div class="flex gap-3">
                <button onclick="hideGradeModal()" class="flex-1 bg-surface-container border border-surface-border text-on-surface text-sm font-medium py-2.5 rounded-xl hover:bg-surface-container-high transition-colors">Cancel</button>
                <button onclick="hideGradeModal()" class="flex-1 bg-primary text-on-primary text-sm font-semibold py-2.5 rounded-xl hover:bg-primary-container transition-colors flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined" style="font-size:16px;">save</span> Save Grade
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('extra-script')
function showGradeModal(name) {
    document.getElementById('grade-student-name').textContent = name;
    document.getElementById('grade-modal').classList.remove('hidden');
    document.getElementById('grade-modal').classList.add('flex');
}
function hideGradeModal() {
    document.getElementById('grade-modal').classList.add('hidden');
    document.getElementById('grade-modal').classList.remove('flex');
}
function showBulkModal() { alert('Bulk grading feature'); }
@endsection
