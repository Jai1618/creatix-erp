@php $active = 'progress.remarks'; @endphp
@extends('teacher._layout')

@section('title', 'Remarks')
@section('breadcrumb', 'Remarks')

@section('header-actions')
<button onclick="showAddRemarkModal()" class="bg-primary text-on-primary text-xs font-semibold py-2 px-4 rounded-lg hover:bg-primary-container transition-colors flex items-center gap-1.5">
    <span class="material-symbols-outlined" style="font-size:14px;">add</span> Add Remark
</button>
@endsection

@section('content')
<div>
    <h1 class="font-headline font-bold text-2xl text-on-surface">Student Remarks</h1>
    <p class="text-on-surface-variant text-sm mt-0.5">Record behavioural, academic, and overall remarks for students</p>
</div>

<!-- Filters -->
<div class="glass-panel rounded-xl p-4 flex flex-wrap items-center gap-3">
    <select class="bg-surface-container border border-surface-border rounded-lg py-2 px-3 text-sm text-on-surface focus:outline-none focus:border-primary appearance-none">
        <option>All Batches</option><option>CS-101 (A)</option><option>CS-302 (B)</option><option>CS-405 (A)</option>
    </select>
    <div class="flex gap-1.5">
        <button class="text-xs py-1.5 px-3 rounded-lg bg-primary/15 text-primary font-medium border border-primary/20">All</button>
        <button class="text-xs py-1.5 px-3 rounded-lg bg-surface-container text-on-surface-variant hover:bg-surface-container-high border border-surface-border transition-colors">Academic</button>
        <button class="text-xs py-1.5 px-3 rounded-lg bg-surface-container text-on-surface-variant hover:bg-surface-container-high border border-surface-border transition-colors">Behavioural</button>
        <button class="text-xs py-1.5 px-3 rounded-lg bg-surface-container text-on-surface-variant hover:bg-surface-container-high border border-surface-border transition-colors">Positive</button>
        <button class="text-xs py-1.5 px-3 rounded-lg bg-surface-container text-on-surface-variant hover:bg-surface-container-high border border-surface-border transition-colors">Concern</button>
    </div>
    <div class="relative ml-auto">
        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant" style="font-size:16px;">search</span>
        <input type="text" placeholder="Search student..." class="bg-surface-container border border-surface-border rounded-lg py-2 pl-9 pr-3 text-sm text-on-surface placeholder:text-on-surface-variant focus:outline-none focus:border-primary w-48"/>
    </div>
</div>

<!-- Remarks Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
    @php
    $remarks = [
        ['Arjun Jain','2021045','CS-405 (A)','Excellent understanding of graph algorithms. Consistently submits assignments on time. Recommend for advanced elective.','academic','positive','Jul 20, 2025'],
        ['Sarah Menon','2021089','CS-302 (B)','Shows strong problem-solving skills. Participates actively in class discussions. Top performer in the batch.','academic','positive','Jul 19, 2025'],
        ['Ravi Kumar','2021034','CS-101 (A)','Attendance has dropped below 75% this month. Needs to improve regularity. One-on-one counselling recommended.','behavioural','concern','Jul 18, 2025'],
        ['Vikram Rao','2021012','CS-405 (A)','Struggles with recursive algorithms. Suggested extra practice sessions. Showing gradual improvement.','academic','concern','Jul 17, 2025'],
        ['Ananya Patel','2021056','CS-101 (A)','Very enthusiastic learner. Helps peers in lab sessions. Great attitude towards coding challenges.','behavioural','positive','Jul 16, 2025'],
        ['Kiran Sharma','2021067','CS-201 (C)','Submitted incomplete lab reports twice. Must maintain quality of work. Counselled regarding deadlines.','academic','concern','Jul 15, 2025'],
        ['Deepa Reddy','2021091','CS-302 (B)','Outstanding performance in data structures quiz. Should be considered for competitive coding team.','academic','positive','Jul 14, 2025'],
        ['Mohit Singh','2021023','CS-405 (A)','Disruptive behaviour noted in last two sessions. Warned and advised to maintain decorum in class.','behavioural','concern','Jul 13, 2025'],
        ['Kavya Iyer','2021088','CS-201 (C)','Showed remarkable improvement this month. Moved from C grade to B+ in the internal assessment.','academic','positive','Jul 12, 2025'],
    ];
    @endphp
    @foreach($remarks as $r)
    <div class="glass-panel rounded-xl p-5 hover:border-{{ $r[4]==='positive'?'success-green':'warning-amber' }}/30 transition-all flex flex-col gap-3">
        <div class="flex items-start justify-between gap-2">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-surface-container-high flex items-center justify-center text-sm font-bold text-on-surface-variant shrink-0">{{ substr($r[0],0,2) }}</div>
                <div>
                    <div class="text-sm font-semibold text-on-surface">{{ $r[0] }}</div>
                    <div class="text-xs text-on-surface-variant">{{ $r[1] }} · {{ $r[2] }}</div>
                </div>
            </div>
            <div class="flex flex-col items-end gap-1 shrink-0">
                <span class="badge {{ $r[4]==='positive'?'bg-success-green/10 text-success-green':'bg-warning-amber/10 text-warning-amber' }} text-[10px]">
                    {{ $r[4]==='positive'?'Positive':'Concern' }}
                </span>
                <span class="badge bg-primary/10 text-primary text-[10px]">{{ ucfirst($r[3]) }}</span>
            </div>
        </div>
        <div class="flex-1">
            <p class="text-sm text-on-surface-variant leading-relaxed">{{ $r[0] }}</p>
            <p class="text-sm text-on-surface leading-relaxed mt-1">{{ $r[1] }}</p>
        </div>
        <div class="pt-3 border-t border-surface-border flex items-center justify-between">
            <span class="text-[10px] text-on-surface-variant flex items-center gap-1">
                <span class="material-symbols-outlined" style="font-size:12px;fill:0;">calendar_today</span> {{ $r[6] }}
            </span>
            <div class="flex gap-1.5">
                <button onclick="showEditRemarkModal()" class="p-1.5 rounded-lg hover:bg-surface-container-high transition-colors">
                    <span class="material-symbols-outlined text-primary" style="font-size:15px;fill:0;">edit</span>
                </button>
                <button class="p-1.5 rounded-lg hover:bg-surface-container-high transition-colors">
                    <span class="material-symbols-outlined text-danger-red" style="font-size:15px;fill:0;">delete</span>
                </button>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Add/Edit Remark Modal -->
<div id="remark-modal" class="fixed inset-0 z-[200] items-center justify-center p-4 hidden">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="hideRemarkModal()"></div>
    <div class="glass-panel rounded-2xl w-full max-w-lg z-10 p-6 relative">
        <button onclick="hideRemarkModal()" class="absolute top-4 right-4 p-1.5 rounded-lg hover:bg-surface-container-high">
            <span class="material-symbols-outlined text-on-surface-variant" style="font-size:18px;fill:0;">close</span>
        </button>
        <h3 class="font-headline font-bold text-lg text-on-surface mb-5">Add Student Remark</h3>
        <div class="space-y-4">
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="text-xs font-semibold text-on-surface-variant block mb-1.5">Select Student</label>
                    <select class="w-full bg-surface-container border border-surface-border rounded-xl py-2.5 px-4 text-sm text-on-surface focus:outline-none focus:border-primary appearance-none">
                        <option>Arjun Jain</option><option>Sarah Menon</option><option>Ravi Kumar</option><option>Priya Nair</option>
                    </select>
                </div>
                <div>
                    <label class="text-xs font-semibold text-on-surface-variant block mb-1.5">Batch</label>
                    <select class="w-full bg-surface-container border border-surface-border rounded-xl py-2.5 px-4 text-sm text-on-surface focus:outline-none focus:border-primary appearance-none">
                        <option>CS-405 (A)</option><option>CS-101 (A)</option><option>CS-302 (B)</option>
                    </select>
                </div>
                <div>
                    <label class="text-xs font-semibold text-on-surface-variant block mb-1.5">Category</label>
                    <select class="w-full bg-surface-container border border-surface-border rounded-xl py-2.5 px-4 text-sm text-on-surface focus:outline-none focus:border-primary appearance-none">
                        <option>Academic</option><option>Behavioural</option><option>Overall</option>
                    </select>
                </div>
                <div>
                    <label class="text-xs font-semibold text-on-surface-variant block mb-1.5">Type</label>
                    <select class="w-full bg-surface-container border border-surface-border rounded-xl py-2.5 px-4 text-sm text-on-surface focus:outline-none focus:border-primary appearance-none">
                        <option>Positive</option><option>Concern</option><option>Neutral</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="text-xs font-semibold text-on-surface-variant block mb-1.5">Remark</label>
                <textarea rows="4" placeholder="Write your remark here..." class="w-full bg-surface-container border border-surface-border rounded-xl py-2.5 px-4 text-sm text-on-surface placeholder:text-on-surface-variant focus:outline-none focus:border-primary transition-colors resize-none"></textarea>
            </div>
            <div class="flex gap-3">
                <button onclick="hideRemarkModal()" class="flex-1 bg-surface-container border border-surface-border text-on-surface text-sm font-medium py-2.5 rounded-xl hover:bg-surface-container-high transition-colors">Cancel</button>
                <button onclick="hideRemarkModal()" class="flex-1 bg-primary text-on-primary text-sm font-semibold py-2.5 rounded-xl hover:bg-primary-container transition-colors flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined" style="font-size:16px;">save</span> Save Remark
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('extra-script')
function showAddRemarkModal() { document.getElementById('remark-modal').classList.remove('hidden'); document.getElementById('remark-modal').classList.add('flex'); }
function showEditRemarkModal() { document.getElementById('remark-modal').classList.remove('hidden'); document.getElementById('remark-modal').classList.add('flex'); }
function hideRemarkModal() { document.getElementById('remark-modal').classList.add('hidden'); document.getElementById('remark-modal').classList.remove('flex'); }
@endsection
