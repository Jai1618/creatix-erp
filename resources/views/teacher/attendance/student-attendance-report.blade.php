@php $active = 'attendance.student-report'; @endphp
@extends('teacher._layout')

@section('title', 'Student Attendance Report')
@section('breadcrumb', 'Attendance Report')

@section('header-actions')
<button class="bg-primary text-on-primary text-xs font-semibold py-2 px-4 rounded-lg hover:bg-primary-container transition-colors flex items-center gap-1.5">
    <span class="material-symbols-outlined" style="font-size:14px;fill:0;">download</span> Export Report
</button>
@endsection

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
    <div>
        <h1 class="font-headline font-bold text-2xl text-on-surface">Student Attendance Report</h1>
        <p class="text-on-surface-variant text-sm mt-0.5">Detailed attendance analysis across batches and sessions</p>
    </div>
</div>

<!-- Filters -->
<div class="glass-panel rounded-xl p-4">
    <div class="flex flex-wrap items-center gap-3">
        <select class="bg-surface-container border border-surface-border rounded-lg py-2 px-3 text-sm text-on-surface focus:outline-none focus:border-primary appearance-none">
            <option>All Batches</option><option>CS-101 (A)</option><option>CS-302 (B)</option><option>CS-405 (A)</option><option>CS-201 (C)</option>
        </select>
        <select class="bg-surface-container border border-surface-border rounded-lg py-2 px-3 text-sm text-on-surface focus:outline-none focus:border-primary appearance-none">
            <option>This Month</option><option>Last Month</option><option>This Week</option><option>Custom Range</option>
        </select>
        <input type="date" class="bg-surface-container border border-surface-border rounded-lg py-2 px-3 text-sm text-on-surface focus:outline-none focus:border-primary"/>
        <input type="date" class="bg-surface-container border border-surface-border rounded-lg py-2 px-3 text-sm text-on-surface focus:outline-none focus:border-primary"/>
        <button class="bg-primary text-on-primary text-xs font-semibold py-2 px-4 rounded-lg hover:bg-primary-container transition-colors">Apply Filter</button>
        <div class="relative ml-auto">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant" style="font-size:16px;">search</span>
            <input type="text" placeholder="Search student..." class="bg-surface-container border border-surface-border rounded-lg py-2 pl-9 pr-3 text-sm text-on-surface placeholder:text-on-surface-variant focus:outline-none focus:border-primary w-48"/>
        </div>
    </div>
</div>

<!-- Summary Stats -->
<div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
    <div class="glass-panel rounded-xl p-4 text-center">
        <div class="text-3xl font-headline font-bold text-success-green">87%</div>
        <div class="text-xs text-on-surface-variant mt-1">Overall Attendance</div>
    </div>
    <div class="glass-panel rounded-xl p-4 text-center">
        <div class="text-3xl font-headline font-bold text-primary">120</div>
        <div class="text-xs text-on-surface-variant mt-1">Total Students</div>
    </div>
    <div class="glass-panel rounded-xl p-4 text-center">
        <div class="text-3xl font-headline font-bold text-danger-red">7</div>
        <div class="text-xs text-on-surface-variant mt-1">Below 75% Attendance</div>
    </div>
    <div class="glass-panel rounded-xl p-4 text-center">
        <div class="text-3xl font-headline font-bold text-secondary">48</div>
        <div class="text-xs text-on-surface-variant mt-1">Classes This Month</div>
    </div>
</div>

<!-- Attendance Table -->
<div class="glass-panel rounded-xl overflow-hidden">
    <div class="flex items-center justify-between px-5 py-3.5 border-b border-surface-border bg-surface-card/60">
        <h2 class="font-headline font-semibold text-base text-on-surface flex items-center gap-2">
            <span class="material-symbols-outlined text-primary" style="font-size:18px;">table_chart</span>
            Student-wise Report
        </h2>
        <div class="flex gap-1.5">
            <button class="text-xs py-1 px-2.5 rounded-lg bg-primary/15 text-primary font-medium">All</button>
            <button class="text-xs py-1 px-2.5 rounded-lg bg-surface-container text-on-surface-variant hover:bg-surface-container-high transition-colors">Below 75%</button>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full border-collapse text-left" style="min-width:700px;">
            <thead>
                <tr class="bg-surface-container-low text-xs font-semibold text-on-surface-variant uppercase tracking-wider">
                    <th class="py-2.5 px-4">Student</th>
                    <th class="py-2.5 px-4">ID</th>
                    <th class="py-2.5 px-4">Batch</th>
                    <th class="py-2.5 px-4">Present</th>
                    <th class="py-2.5 px-4">Absent</th>
                    <th class="py-2.5 px-4">Late</th>
                    <th class="py-2.5 px-4">Attendance %</th>
                    <th class="py-2.5 px-4 text-right">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-surface-border text-sm text-on-surface">
                @php
                $students = [
                    ['Arjun Jain','2021045','CS-101 (A)',44,3,1,94,'good'],
                    ['Sarah Menon','2021089','CS-302 (B)',42,4,2,91,'good'],
                    ['Ravi Kumar','2021034','CS-405 (A)',40,6,2,85,'good'],
                    ['Priya Nair','2021078','CS-201 (C)',38,8,2,82,'good'],
                    ['Vikram Rao','2021012','CS-101 (A)',35,10,3,77,'warning'],
                    ['Ananya Patel','2021056','CS-302 (B)',34,12,2,74,'danger'],
                    ['Kiran Sharma','2021067','CS-405 (A)',33,13,2,71,'danger'],
                    ['Deepa Reddy','2021091','CS-201 (C)',44,3,1,94,'good'],
                    ['Mohit Singh','2021023','CS-101 (A)',40,7,1,84,'good'],
                    ['Kavya Iyer','2021088','CS-302 (B)',37,9,2,79,'warning'],
                ];
                @endphp
                @foreach($students as $s)
                <tr class="hover:bg-surface-container-lowest/40 transition-colors">
                    <td class="py-3 px-4">
                        <div class="flex items-center gap-2.5">
                            <div class="w-7 h-7 rounded-full bg-surface-container-high flex items-center justify-center text-xs font-bold text-on-surface-variant shrink-0">{{ substr($s[0],0,2) }}</div>
                            <span class="font-medium text-on-surface text-sm">{{ $s[0] }}</span>
                        </div>
                    </td>
                    <td class="py-3 px-4 font-mono text-xs text-on-surface-variant">{{ $s[1] }}</td>
                    <td class="py-3 px-4 text-xs">{{ $s[2] }}</td>
                    <td class="py-3 px-4 text-success-green font-semibold">{{ $s[3] }}</td>
                    <td class="py-3 px-4 text-danger-red font-semibold">{{ $s[4] }}</td>
                    <td class="py-3 px-4 text-warning-amber font-semibold">{{ $s[5] }}</td>
                    <td class="py-3 px-4">
                        <div class="flex items-center gap-2">
                            <div class="h-1.5 w-20 rounded-full bg-surface-container-high overflow-hidden">
                                <div class="h-full rounded-full {{ $s[7]==='good'?'bg-success-green':($s[7]==='warning'?'bg-warning-amber':'bg-danger-red') }}" style="width:{{ $s[6] }}%;"></div>
                            </div>
                            <span class="text-xs font-bold {{ $s[7]==='good'?'text-success-green':($s[7]==='warning'?'text-warning-amber':'text-danger-red') }}">{{ $s[6] }}%</span>
                        </div>
                    </td>
                    <td class="py-3 px-4 text-right">
                        <span class="badge {{ $s[7]==='good'?'bg-success-green/10 text-success-green':($s[7]==='warning'?'bg-warning-amber/10 text-warning-amber':'bg-danger-red/10 text-danger-red') }} text-[10px]">
                            {{ $s[7]==='good'?'Regular':($s[7]==='warning'?'At Risk':'Critical') }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="px-5 py-3 border-t border-surface-border bg-surface-card/30 flex items-center justify-between">
        <span class="text-xs text-on-surface-variant">Showing 10 of 120 students</span>
        <div class="flex gap-1">
            <button class="px-3 py-1 text-xs bg-surface-container rounded hover:bg-surface-container-high border border-surface-border">←</button>
            <button class="px-3 py-1 text-xs bg-primary text-on-primary rounded">1</button>
            <button class="px-3 py-1 text-xs bg-surface-container rounded hover:bg-surface-container-high border border-surface-border">2</button>
            <button class="px-3 py-1 text-xs bg-surface-container rounded hover:bg-surface-container-high border border-surface-border">→</button>
        </div>
    </div>
</div>
@endsection
