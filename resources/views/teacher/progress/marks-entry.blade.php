@php $active = 'progress.marks'; @endphp
@extends('teacher._layout')

@section('title', 'Marks Entry')
@section('breadcrumb', 'Marks Entry')

@section('header-actions')
<button onclick="saveAllMarks()" class="bg-primary text-on-primary text-xs font-semibold py-2 px-4 rounded-lg hover:bg-primary-container transition-colors flex items-center gap-1.5">
    <span class="material-symbols-outlined" style="font-size:14px;">save</span> Save All Marks
</button>
@endsection

@section('extra-style')
.marks-input { background: rgba(31,30,42,0.8); border: 1px solid rgba(49,49,69,0.8); border-radius: 8px; color: #e3e0f1; text-align: center; font-size: 14px; font-weight: 600; width: 64px; padding: 6px; transition: all .18s; }
.marks-input:focus { outline: none; border-color: #c0c1ff; box-shadow: 0 0 0 2px rgba(192,193,255,0.15); }
.marks-input.high { border-color: rgba(34,197,94,0.4); color: #22C55E; }
.marks-input.low { border-color: rgba(239,68,68,0.4); color: #EF4444; }
@endsection

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
    <div>
        <h1 class="font-headline font-bold text-2xl text-on-surface">Marks Entry</h1>
        <p class="text-on-surface-variant text-sm mt-0.5">Enter and manage student marks for assessments</p>
    </div>
</div>

<!-- Controls -->
<div class="glass-panel rounded-xl p-4 flex flex-wrap items-end gap-4">
    <div>
        <label class="text-xs font-semibold text-on-surface-variant block mb-1.5">Select Batch</label>
        <select class="bg-surface-container border border-surface-border rounded-lg py-2 px-3 text-sm text-on-surface focus:outline-none focus:border-primary appearance-none">
            <option>CS-405 (Batch A)</option><option>CS-101 (Batch A)</option><option>CS-302 (Batch B)</option>
        </select>
    </div>
    <div>
        <label class="text-xs font-semibold text-on-surface-variant block mb-1.5">Assessment Type</label>
        <select class="bg-surface-container border border-surface-border rounded-lg py-2 px-3 text-sm text-on-surface focus:outline-none focus:border-primary appearance-none">
            <option>Mid-Term Exam</option><option>Final Exam</option><option>Quiz</option><option>Assignment</option><option>Lab Work</option>
        </select>
    </div>
    <div>
        <label class="text-xs font-semibold text-on-surface-variant block mb-1.5">Max Marks</label>
        <input type="number" value="100" class="bg-surface-container border border-surface-border rounded-lg py-2 px-3 text-sm text-on-surface focus:outline-none focus:border-primary w-24"/>
    </div>
    <div>
        <label class="text-xs font-semibold text-on-surface-variant block mb-1.5">Exam Date</label>
        <input type="date" class="bg-surface-container border border-surface-border rounded-lg py-2 px-3 text-sm text-on-surface focus:outline-none focus:border-primary"/>
    </div>
    <button class="bg-primary text-on-primary text-xs font-semibold py-2 px-4 rounded-lg hover:bg-primary-container transition-colors self-end">Load Students</button>
</div>

<!-- Stats Row -->
<div class="grid grid-cols-2 md:grid-cols-5 gap-4">
    <div class="glass-panel rounded-xl p-4 text-center"><div class="text-2xl font-bold text-primary">35</div><div class="text-xs text-on-surface-variant mt-1">Total Students</div></div>
    <div class="glass-panel rounded-xl p-4 text-center"><div class="text-2xl font-bold text-success-green">28</div><div class="text-xs text-on-surface-variant mt-1">Marks Entered</div></div>
    <div class="glass-panel rounded-xl p-4 text-center"><div class="text-2xl font-bold text-warning-amber">7</div><div class="text-xs text-on-surface-variant mt-1">Pending</div></div>
    <div class="glass-panel rounded-xl p-4 text-center"><div class="text-2xl font-bold text-secondary">78.4</div><div class="text-xs text-on-surface-variant mt-1">Class Average</div></div>
    <div class="glass-panel rounded-xl p-4 text-center"><div class="text-2xl font-bold text-tertiary">95</div><div class="text-xs text-on-surface-variant mt-1">Highest Score</div></div>
</div>

<!-- Marks Entry Table -->
<div class="glass-panel rounded-xl overflow-hidden">
    <div class="flex items-center justify-between px-5 py-3.5 border-b border-surface-border bg-surface-card/60">
        <h2 class="font-headline font-semibold text-base text-on-surface">
            CS-405 (Batch A) – Mid-Term Exam &nbsp;<span class="text-on-surface-variant font-normal text-sm">/ 100</span>
        </h2>
        <div class="flex gap-2">
            <button class="text-xs py-1.5 px-3 bg-surface-container border border-surface-border rounded-lg text-on-surface-variant hover:bg-surface-container-high transition-colors flex items-center gap-1">
                <span class="material-symbols-outlined" style="font-size:13px;fill:0;">upload</span> Import CSV
            </button>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full border-collapse text-left">
            <thead>
                <tr class="bg-surface-container-low text-xs font-semibold text-on-surface-variant uppercase tracking-wider">
                    <th class="py-2.5 px-4">#</th>
                    <th class="py-2.5 px-4">Student</th>
                    <th class="py-2.5 px-4">Roll No.</th>
                    <th class="py-2.5 px-4 text-center">Theory (60)</th>
                    <th class="py-2.5 px-4 text-center">Practical (40)</th>
                    <th class="py-2.5 px-4 text-center">Total (100)</th>
                    <th class="py-2.5 px-4 text-center">Grade</th>
                    <th class="py-2.5 px-4 text-center">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-surface-border text-sm text-on-surface" id="marks-table">
                @php
                $marksData = [
                    ['Arjun Jain','2021045','CS405-001',54,38,92,'A','saved'],
                    ['Sarah Menon','2021089','CS405-002',58,37,95,'A+','saved'],
                    ['Ravi Kumar','2021034','CS405-003',48,32,80,'B+','saved'],
                    ['Priya Nair','2021078','CS405-004',null,null,null,null,'pending'],
                    ['Vikram Rao','2021012','CS405-005',42,28,70,'B','saved'],
                    ['Ananya Patel','2021056','CS405-006',null,null,null,null,'pending'],
                    ['Kiran Sharma','2021067','CS405-007',35,22,57,'C','saved'],
                    ['Deepa Reddy','2021091','CS405-008',56,38,94,'A+','saved'],
                ];
                @endphp
                @foreach($marksData as $i => $m)
                <tr class="hover:bg-surface-container-lowest/40 transition-colors">
                    <td class="py-3 px-4 text-xs text-on-surface-variant">{{ $i+1 }}</td>
                    <td class="py-3 px-4">
                        <div class="flex items-center gap-2.5">
                            <div class="w-7 h-7 rounded-full bg-surface-container-high flex items-center justify-center text-xs font-bold text-on-surface-variant">{{ substr($m[0],0,2) }}</div>
                            <div>
                                <div class="text-sm font-medium text-on-surface">{{ $m[0] }}</div>
                                <div class="text-[10px] text-on-surface-variant font-mono">{{ $m[1] }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="py-3 px-4 font-mono text-xs text-on-surface-variant">{{ $m[2] }}</td>
                    <td class="py-3 px-4 text-center">
                        <input type="number" min="0" max="60" value="{{ $m[3] }}" placeholder="—" class="marks-input {{ $m[3] && $m[3]>=48?'high':($m[3] && $m[3]<36?'low':'') }}" oninput="calcTotal(this)" data-row="{{ $i }}"/>
                    </td>
                    <td class="py-3 px-4 text-center">
                        <input type="number" min="0" max="40" value="{{ $m[4] }}" placeholder="—" class="marks-input {{ $m[4] && $m[4]>=32?'high':($m[4] && $m[4]<24?'low':'') }}" oninput="calcTotal(this)" data-row="{{ $i }}"/>
                    </td>
                    <td class="py-3 px-4 text-center">
                        <span id="total-{{ $i }}" class="font-bold text-base {{ $m[5] && $m[5]>=75?'text-success-green':($m[5] && $m[5]<50?'text-danger-red':'text-warning-amber') }}">{{ $m[5] ?? '—' }}</span>
                    </td>
                    <td class="py-3 px-4 text-center">
                        <span id="grade-{{ $i }}" class="badge {{ $m[6]?'bg-primary/10 text-primary':'bg-surface-container-high text-on-surface-variant' }}">{{ $m[6] ?? '—' }}</span>
                    </td>
                    <td class="py-3 px-4 text-center">
                        <span class="badge {{ $m[7]==='saved'?'bg-success-green/10 text-success-green':'bg-warning-amber/10 text-warning-amber' }} text-[10px]">
                            {{ ucfirst($m[7]) }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="px-5 py-3 border-t border-surface-border bg-surface-card/30 flex justify-between items-center">
        <span class="text-xs text-on-surface-variant">Auto-saved every 30 seconds</span>
        <button onclick="saveAllMarks()" class="bg-primary text-on-primary text-xs font-semibold py-2 px-5 rounded-lg hover:bg-primary-container transition-colors flex items-center gap-1.5">
            <span class="material-symbols-outlined" style="font-size:14px;">save</span> Save All
        </button>
    </div>
</div>

<!-- Save Confirmation Toast -->
<div id="save-toast" class="fixed bottom-6 right-6 z-[300] hidden">
    <div class="glass-panel rounded-xl px-4 py-3 flex items-center gap-3 shadow-xl">
        <span class="material-symbols-outlined text-success-green" style="font-size:20px;">check_circle</span>
        <span class="text-sm font-medium text-on-surface">Marks saved successfully!</span>
    </div>
</div>
@endsection

@section('extra-script')
function calcTotal(input) {
    const row = input.dataset.row;
    const inputs = document.querySelectorAll(`[data-row="${row}"]`);
    let t = 0, v = 0;
    inputs.forEach(i => { if (i.value) { t += parseInt(i.value); v++; } });
    const totalEl = document.getElementById('total-' + row);
    const gradeEl = document.getElementById('grade-' + row);
    if (v === 2) {
        totalEl.textContent = t;
        totalEl.className = 'font-bold text-base ' + (t >= 75 ? 'text-success-green' : t < 50 ? 'text-danger-red' : 'text-warning-amber');
        const g = t >= 90 ? 'A+' : t >= 80 ? 'A' : t >= 70 ? 'B+' : t >= 60 ? 'B' : t >= 50 ? 'C' : 'F';
        gradeEl.textContent = g;
        gradeEl.className = 'badge bg-primary/10 text-primary';
    }
    input.className = 'marks-input ' + (parseInt(input.value) >= parseInt(input.max) * 0.8 ? 'high' : parseInt(input.value) < parseInt(input.max) * 0.6 ? 'low' : '');
}
function saveAllMarks() {
    const t = document.getElementById('save-toast');
    t.classList.remove('hidden');
    setTimeout(() => t.classList.add('hidden'), 3000);
}
@endsection
