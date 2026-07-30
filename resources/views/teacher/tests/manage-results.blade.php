@php $active = 'tests.results'; @endphp
@extends('teacher._layout')

@section('title', 'Manage Results')
@section('breadcrumb', 'Manage Results')

@section('extra-head')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endsection

@section('header-actions')
<div class="flex items-center gap-2">
    <button class="bg-surface-card border border-surface-border text-on-surface text-xs font-medium py-2 px-3 rounded-lg hover:bg-surface-container-high transition-colors flex items-center gap-1.5">
        <span class="material-symbols-outlined" style="font-size:14px;fill:0;">download</span> Export
    </button>
    <a href="{{ route('teacher.tests.create') }}" class="bg-primary text-on-primary text-xs font-semibold py-2 px-4 rounded-lg hover:bg-primary-container transition-colors flex items-center gap-1.5">
        <span class="material-symbols-outlined" style="font-size:14px;">add</span> New Test
    </a>
</div>
@endsection

@section('content')
<div>
    <h1 class="font-headline font-bold text-2xl text-on-surface">Manage Results</h1>
    <p class="text-on-surface-variant text-sm mt-0.5">View, analyse, and publish test results across all assessments</p>
</div>

<!-- Tests List -->
<div class="glass-panel rounded-xl overflow-hidden">
    <div class="flex items-center justify-between px-5 py-3.5 border-b border-surface-border bg-surface-card/60">
        <h2 class="font-headline font-semibold text-base text-on-surface flex items-center gap-2">
            <span class="material-symbols-outlined text-primary" style="font-size:18px;">assignment</span>
            Recent Tests
        </h2>
        <select class="bg-surface-container border border-surface-border rounded-lg py-1.5 px-3 text-xs text-on-surface focus:outline-none focus:border-primary appearance-none">
            <option>All Batches</option><option>CS-405 (A)</option><option>CS-101 (A)</option>
        </select>
    </div>
    <div class="divide-y divide-surface-border">
        @php
        $tests = [
            ['CS-405 Mid-Term Exam','CS-405 (Batch A)','Jul 18, 2025','90 min',35,35,78.4,'completed'],
            ['CS-101 Quiz 3','CS-101 (Batch A)','Jul 15, 2025','30 min',42,38,82.1,'completed'],
            ['CS-302 Lab Test 2','CS-302 (Batch B)','Jul 12, 2025','45 min',38,36,74.6,'completed'],
            ['CS-405 Unit Test 3','CS-405 (Batch A)','Jul 25, 2025','60 min',35,0,null,'upcoming'],
            ['CS-201 Quiz 4','CS-201 (Batch C)','Jul 28, 2025','30 min',40,0,null,'upcoming'],
        ];
        @endphp
        @foreach($tests as $t)
        <div class="flex items-center gap-4 px-5 py-4 hover:bg-surface-container-lowest/40 transition-colors cursor-pointer" onclick="{{ $t[7]==='completed'?'showResultModal()':'' }}">
            <div class="p-2.5 rounded-xl {{ $t[7]==='completed'?'bg-success-green/10':'bg-warning-amber/10' }} shrink-0">
                <span class="material-symbols-outlined {{ $t[7]==='completed'?'text-success-green':'text-warning-amber' }}" style="font-size:20px;">{{ $t[7]==='completed'?'assignment_turned_in':'schedule' }}</span>
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 mb-0.5">
                    <span class="font-semibold text-sm text-on-surface">{{ $t[0] }}</span>
                    <span class="badge {{ $t[7]==='completed'?'bg-success-green/10 text-success-green':'bg-warning-amber/10 text-warning-amber' }} text-[10px]">{{ ucfirst($t[7]) }}</span>
                </div>
                <div class="text-xs text-on-surface-variant">{{ $t[1] }} · {{ $t[2] }} · {{ $t[3] }}</div>
            </div>
            <div class="flex items-center gap-6 shrink-0">
                <div class="text-center hidden md:block">
                    <div class="text-sm font-bold text-on-surface">{{ $t[4] }}</div>
                    <div class="text-[10px] text-on-surface-variant">Total</div>
                </div>
                <div class="text-center hidden md:block">
                    <div class="text-sm font-bold {{ $t[7]==='completed'?'text-success-green':'text-on-surface-variant' }}">{{ $t[5] }}</div>
                    <div class="text-[10px] text-on-surface-variant">Appeared</div>
                </div>
                @if($t[8])
                <div class="text-center">
                    <div class="text-sm font-bold text-primary">{{ $t[8] }}%</div>
                    <div class="text-[10px] text-on-surface-variant">Avg Score</div>
                </div>
                @else
                <div class="text-center">
                    <span class="text-xs text-on-surface-variant">—</span>
                </div>
                @endif
                <button class="p-1.5 rounded-lg hover:bg-surface-container-high transition-colors">
                    <span class="material-symbols-outlined text-on-surface-variant" style="font-size:18px;fill:0;">chevron_right</span>
                </button>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Results Analysis -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Score Distribution -->
    <div class="glass-panel rounded-xl p-5">
        <h2 class="font-headline font-semibold text-base text-on-surface mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-primary" style="font-size:18px;">analytics</span>
            CS-405 Mid-Term – Score Distribution
        </h2>
        <div style="height:200px;"><canvas id="distChart"></canvas></div>
    </div>

    <!-- Top Performers -->
    <div class="glass-panel rounded-xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-surface-border bg-surface-card/60">
            <h2 class="font-headline font-semibold text-base text-on-surface flex items-center gap-2">
                <span class="material-symbols-outlined text-warning-amber" style="font-size:18px;">emoji_events</span>
                Top Performers
            </h2>
        </div>
        <div class="divide-y divide-surface-border">
            @php
            $top = [
                ['Deepa Reddy','2021091',95,'A+',1],
                ['Sarah Menon','2021089',92,'A+',2],
                ['Arjun Jain','2021045',88,'A',3],
                ['Ravi Kumar','2021034',80,'B+',4],
                ['Priya Nair','2021078',68,'B',5],
            ];
            @endphp
            @foreach($top as $tp)
            <div class="flex items-center gap-4 px-5 py-3">
                <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold shrink-0 {{ $tp[4]===1?'bg-warning-amber/20 text-warning-amber':($tp[4]===2?'bg-on-surface-variant/20 text-on-surface-variant':($tp[4]===3?'bg-tertiary/20 text-tertiary':'bg-surface-container-high text-on-surface-variant')) }}">
                    {{ $tp[4]===1?'🥇':($tp[4]===2?'🥈':($tp[4]===3?'🥉':$tp[4])) }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-sm font-medium text-on-surface">{{ $tp[0] }}</div>
                    <div class="text-[10px] text-on-surface-variant font-mono">{{ $tp[1] }}</div>
                </div>
                <div class="text-right shrink-0">
                    <div class="text-sm font-bold {{ $tp[2]>=80?'text-success-green':'text-warning-amber' }}">{{ $tp[2] }}/100</div>
                    <span class="badge bg-primary/10 text-primary text-[10px]">{{ $tp[3] }}</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Result Modal -->
<div id="result-modal" class="fixed inset-0 z-[200] items-center justify-center p-4 hidden">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="hideResultModal()"></div>
    <div class="glass-panel rounded-2xl w-full max-w-2xl z-10 p-6 relative max-h-[90vh] overflow-y-auto">
        <button onclick="hideResultModal()" class="absolute top-4 right-4 p-1.5 rounded-lg hover:bg-surface-container-high">
            <span class="material-symbols-outlined text-on-surface-variant" style="font-size:18px;fill:0;">close</span>
        </button>
        <h3 class="font-headline font-bold text-lg text-on-surface mb-1">CS-405 Mid-Term Exam</h3>
        <p class="text-on-surface-variant text-sm mb-5">CS-405 (Batch A) · Jul 18, 2025 · 35 students appeared</p>

        <div class="grid grid-cols-3 gap-4 mb-5">
            <div class="p-3 rounded-xl bg-surface-container text-center"><div class="text-xl font-bold text-success-green">95</div><div class="text-[10px] text-on-surface-variant">Highest</div></div>
            <div class="p-3 rounded-xl bg-surface-container text-center"><div class="text-xl font-bold text-primary">78.4</div><div class="text-[10px] text-on-surface-variant">Average</div></div>
            <div class="p-3 rounded-xl bg-surface-container text-center"><div class="text-xl font-bold text-danger-red">48</div><div class="text-[10px] text-on-surface-variant">Lowest</div></div>
        </div>

        <div class="flex gap-3">
            <button onclick="hideResultModal()" class="flex-1 bg-surface-container border border-surface-border text-on-surface text-sm font-medium py-2.5 rounded-xl hover:bg-surface-container-high transition-colors">Close</button>
            <button class="flex-1 bg-primary text-on-primary text-sm font-semibold py-2.5 rounded-xl hover:bg-primary-container transition-colors flex items-center justify-center gap-2">
                <span class="material-symbols-outlined" style="font-size:16px;fill:0;">download</span> Export Results
            </button>
        </div>
    </div>
</div>
@endsection

@section('extra-script')
new Chart(document.getElementById('distChart'), {
    type: 'bar',
    data: {
        labels: ['0-40','41-50','51-60','61-70','71-80','81-90','91-100'],
        datasets: [{
            label: 'Students',
            data: [2,3,4,6,10,7,3],
            backgroundColor: ['rgba(239,68,68,0.7)','rgba(239,68,68,0.5)','rgba(245,158,11,0.6)','rgba(245,158,11,0.5)','rgba(192,193,255,0.6)','rgba(34,197,94,0.6)','rgba(34,197,94,0.8)'],
            borderRadius: 6, borderSkipped: false
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { color: 'rgba(49,49,69,0.4)' }, ticks: { color: '#908fa0', font: { size: 10 } } },
            y: { grid: { color: 'rgba(49,49,69,0.4)' }, ticks: { color: '#908fa0', font: { size: 10 }, stepSize: 2 } }
        }
    }
});
function showResultModal() {
    document.getElementById('result-modal').classList.remove('hidden');
    document.getElementById('result-modal').classList.add('flex');
}
function hideResultModal() {
    document.getElementById('result-modal').classList.add('hidden');
    document.getElementById('result-modal').classList.remove('flex');
}
@endsection
