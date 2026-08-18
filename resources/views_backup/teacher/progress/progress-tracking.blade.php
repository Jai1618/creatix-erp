@php $active = 'progress.tracking'; @endphp
@extends('teacher._layout')

@section('title', 'Progress Tracking')
@section('breadcrumb', 'Progress Tracking')

@section('extra-head')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endsection

@section('header-actions')
<select class="bg-surface-card border border-surface-border rounded-lg py-1.5 px-3 text-sm text-on-surface focus:outline-none focus:border-primary appearance-none">
    <option>CS-405 (Batch A)</option><option>CS-101 (Batch A)</option><option>CS-302 (Batch B)</option>
</select>
@endsection

@section('content')
<div>
    <h1 class="font-headline font-bold text-2xl text-on-surface">Progress Tracking</h1>
    <p class="text-on-surface-variant text-sm mt-0.5">Monitor individual and batch-level student academic progress</p>
</div>

<!-- Top Overview Cards -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    <div class="glass-panel rounded-xl p-4 text-center"><div class="text-2xl font-bold text-primary">78.4%</div><div class="text-xs text-on-surface-variant mt-1">Batch Average</div></div>
    <div class="glass-panel rounded-xl p-4 text-center"><div class="text-2xl font-bold text-success-green">18</div><div class="text-xs text-on-surface-variant mt-1">Performing Well</div></div>
    <div class="glass-panel rounded-xl p-4 text-center"><div class="text-2xl font-bold text-warning-amber">12</div><div class="text-xs text-on-surface-variant mt-1">Need Attention</div></div>
    <div class="glass-panel rounded-xl p-4 text-center"><div class="text-2xl font-bold text-danger-red">5</div><div class="text-xs text-on-surface-variant mt-1">At Risk</div></div>
</div>

<!-- Charts Row -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Bar Chart -->
    <div class="glass-panel rounded-xl p-5">
        <h2 class="font-headline font-semibold text-base text-on-surface mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-primary" style="font-size:18px;">bar_chart</span>
            Assessment-wise Performance
        </h2>
        <div style="height:220px;"><canvas id="barChart"></canvas></div>
    </div>
    <!-- Line Chart -->
    <div class="glass-panel rounded-xl p-5">
        <h2 class="font-headline font-semibold text-base text-on-surface mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-secondary" style="font-size:18px;">show_chart</span>
            Monthly Progress Trend
        </h2>
        <div style="height:220px;"><canvas id="lineChart"></canvas></div>
    </div>
</div>

<!-- Student Progress Table -->
<div class="glass-panel rounded-xl overflow-hidden">
    <div class="flex items-center justify-between px-5 py-3.5 border-b border-surface-border bg-surface-card/60">
        <h2 class="font-headline font-semibold text-base text-on-surface flex items-center gap-2">
            <span class="material-symbols-outlined text-primary" style="font-size:18px;">format_list_bulleted</span>
            Student-wise Progress
        </h2>
        <div class="flex gap-1.5">
            <button class="text-xs py-1 px-2.5 rounded-lg bg-primary/15 text-primary">All</button>
            <button class="text-xs py-1 px-2.5 rounded-lg bg-surface-container text-on-surface-variant hover:bg-surface-container-high border border-surface-border">At Risk</button>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full border-collapse text-left" style="min-width:800px;">
            <thead>
                <tr class="bg-surface-container-low text-xs font-semibold text-on-surface-variant uppercase tracking-wider">
                    <th class="py-2.5 px-4">Student</th>
                    <th class="py-2.5 px-4 text-center">Quiz 1</th>
                    <th class="py-2.5 px-4 text-center">Quiz 2</th>
                    <th class="py-2.5 px-4 text-center">Mid-Term</th>
                    <th class="py-2.5 px-4 text-center">Assignment</th>
                    <th class="py-2.5 px-4 text-center">Attendance</th>
                    <th class="py-2.5 px-4">Overall Progress</th>
                    <th class="py-2.5 px-4 text-center">Trend</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-surface-border text-sm text-on-surface">
                @php
                $progress = [
                    ['Arjun Jain','2021045',18,20,92,88,94,'excellent','↑'],
                    ['Sarah Menon','2021089',20,19,95,92,91,'excellent','↑'],
                    ['Ravi Kumar','2021034',15,16,80,75,85,'good','→'],
                    ['Priya Nair','2021078',12,14,68,70,82,'average','↑'],
                    ['Vikram Rao','2021012',10,11,70,65,77,'average','→'],
                    ['Ananya Patel','2021056',8,9,57,55,74,'at-risk','↓'],
                    ['Kiran Sharma','2021067',7,8,52,48,71,'at-risk','↓'],
                    ['Deepa Reddy','2021091',19,20,94,95,94,'excellent','↑'],
                ];
                @endphp
                @foreach($progress as $p)
                <tr class="hover:bg-surface-container-lowest/40 transition-colors">
                    <td class="py-3 px-4">
                        <div class="flex items-center gap-2.5">
                            <div class="w-7 h-7 rounded-full bg-surface-container-high flex items-center justify-center text-xs font-bold text-on-surface-variant">{{ substr($p[0],0,2) }}</div>
                            <div>
                                <div class="font-medium text-sm">{{ $p[0] }}</div>
                                <div class="text-[10px] text-on-surface-variant font-mono">{{ $p[1] }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="py-3 px-4 text-center"><span class="{{ $p[2]>=16?'text-success-green':'text-warning-amber' }} font-semibold">{{ $p[2] }}/20</span></td>
                    <td class="py-3 px-4 text-center"><span class="{{ $p[3]>=16?'text-success-green':'text-warning-amber' }} font-semibold">{{ $p[3] }}/20</span></td>
                    <td class="py-3 px-4 text-center"><span class="{{ $p[4]>=75?'text-success-green':($p[4]>=50?'text-warning-amber':'text-danger-red') }} font-semibold">{{ $p[4] }}%</span></td>
                    <td class="py-3 px-4 text-center"><span class="{{ $p[5]>=75?'text-success-green':($p[5]>=50?'text-warning-amber':'text-danger-red') }} font-semibold">{{ $p[5] }}%</span></td>
                    <td class="py-3 px-4 text-center"><span class="{{ $p[6]>=85?'text-success-green':'text-warning-amber' }} font-semibold">{{ $p[6] }}%</span></td>
                    <td class="py-3 px-4">
                        @php $avg = round(($p[2]/20*100 + $p[3]/20*100 + $p[4] + $p[5]) / 4); @endphp
                        <div class="flex items-center gap-2">
                            <div class="h-1.5 w-24 rounded-full bg-surface-container-high overflow-hidden">
                                <div class="h-full rounded-full {{ $p[7]==='excellent'?'bg-success-green':($p[7]==='good'?'bg-primary':($p[7]==='average'?'bg-warning-amber':'bg-danger-red')) }}" style="width:{{ $avg }}%;"></div>
                            </div>
                            <span class="text-xs font-bold {{ $p[7]==='excellent'?'text-success-green':($p[7]==='good'?'text-primary':($p[7]==='average'?'text-warning-amber':'text-danger-red')) }}">{{ $avg }}%</span>
                        </div>
                    </td>
                    <td class="py-3 px-4 text-center">
                        <span class="text-base font-bold {{ $p[8]==='↑'?'text-success-green':($p[8]==='→'?'text-warning-amber':'text-danger-red') }}">{{ $p[8] }}</span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('extra-script')
const chartDefaults = {
    plugins: { legend: { labels: { color: '#c7c4d7', font: { family: 'Inter', size: 11 }, boxWidth: 10 } } },
    scales: {
        x: { grid: { color: 'rgba(49,49,69,0.5)' }, ticks: { color: '#908fa0', font: { size: 10 } } },
        y: { grid: { color: 'rgba(49,49,69,0.5)' }, ticks: { color: '#908fa0', font: { size: 10 } } }
    }
};
new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
        labels: ['Quiz 1','Quiz 2','Mid-Term','Assignment','Lab'],
        datasets: [{
            label: 'Batch Average',
            data: [72, 76, 78, 74, 80],
            backgroundColor: ['rgba(192,193,255,0.6)','rgba(76,215,246,0.6)','rgba(192,193,255,0.6)','rgba(255,183,131,0.6)','rgba(34,197,94,0.6)'],
            borderRadius: 6, borderSkipped: false
        }]
    },
    options: { ...chartDefaults, responsive: true, maintainAspectRatio: false }
});
new Chart(document.getElementById('lineChart'), {
    type: 'line',
    data: {
        labels: ['Mar','Apr','May','Jun','Jul'],
        datasets: [
            { label: 'Batch Avg', data: [68,72,74,76,78], borderColor: '#c0c1ff', backgroundColor: 'rgba(192,193,255,0.1)', tension: 0.4, fill: true, pointRadius: 4, pointBackgroundColor: '#c0c1ff' },
            { label: 'Top Performer', data: [82,88,90,93,95], borderColor: '#22C55E', backgroundColor: 'rgba(34,197,94,0.1)', tension: 0.4, fill: true, pointRadius: 4, pointBackgroundColor: '#22C55E' },
            { label: 'At Risk', data: [52,48,55,50,57], borderColor: '#EF4444', backgroundColor: 'rgba(239,68,68,0.1)', tension: 0.4, fill: true, pointRadius: 4, pointBackgroundColor: '#EF4444' }
        ]
    },
    options: { ...chartDefaults, responsive: true, maintainAspectRatio: false }
});
@endsection
