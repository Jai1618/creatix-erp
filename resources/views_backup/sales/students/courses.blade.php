@extends('sales.layout')
@section('title', 'Course Allocation')
@php $activePage = 'students-courses'; $pageTitle = 'Course Allocation'; $adminName = 'Sales Executive'; $adminRole = 'Sales Team'; @endphp

@section('content')
<div class="flex items-center justify-between gap-3 mb-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('sales.students') }}" class="p-2 rounded-lg bg-surface1 border border-white/10 text-slate-400 hover:text-white transition-all">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
        </a>
        <div>
            <h2 class="font-headline text-2xl font-bold text-white">Course Allocation</h2>
            <p class="text-slate-400 text-sm mt-0.5">Manage student-to-course-and-batch assignments</p>
        </div>
    </div>
</div>

{{-- Course Allocation Table --}}
<div class="glass-card rounded-2xl overflow-hidden mb-6">
    <div class="px-6 py-4 border-b border-white/10 flex items-center justify-between">
        <h3 class="font-bold text-white text-sm">All Student Course Assignments</h3>
        <select class="bg-surface1 border border-white/10 text-slate-300 text-xs font-semibold rounded-lg px-3 py-1.5 focus:ring-primary/50">
            <option>All Courses</option>
            <option>Full Stack Development</option>
            <option>Data Science Pro</option>
            <option>UI/UX Design</option>
        </select>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-white/5 border-b border-white/10">
                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Student</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Course Assigned</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Batch / Timing</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Start Date</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Enrollment</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @foreach([
                    ['John Doe', 'STU-1001', 'Full Stack Development', 'Nov-24 Morning (9am)', 'Nov 1, 2024', 'active'],
                    ['Sarah Smith', 'STU-1002', 'Data Science Pro', 'Oct-24 Evening (5pm)', 'Oct 15, 2024', 'active'],
                    ['Mike Johnson', 'STU-1003', 'UI/UX Design', 'Nov-24 Weekend', 'Nov 3, 2024', 'pending'],
                    ['Emma Davis', 'STU-1004', 'Python Programming', 'Dec-24 Morning (9am)', 'Dec 2, 2024', 'upcoming'],
                    ['Raj Patel', 'STU-1005', 'Cloud Computing AWS', 'Nov-24 Evening (5pm)', 'Nov 5, 2024', 'inactive'],
                ] as [$name, $id, $course, $batch, $start, $enrollment])
                <tr class="hover:bg-white/5 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-primary/15 text-primary font-bold flex items-center justify-center text-xs">{{ substr($name, 0, 1) }}</div>
                            <div>
                                <p class="text-sm font-bold text-white">{{ $name }}</p>
                                <p class="text-[11px] text-slate-500">{{ $id }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4"><p class="text-sm font-semibold text-slate-300">{{ $course }}</p></td>
                    <td class="px-6 py-4"><p class="text-sm text-slate-400">{{ $batch }}</p></td>
                    <td class="px-6 py-4"><p class="text-sm text-slate-400">{{ $start }}</p></td>
                    <td class="px-6 py-4">
                        @php $ec = ['active'=>'emerald','pending'=>'amber','upcoming'=>'cyan','inactive'=>'slate'][$enrollment] ?? 'slate'; @endphp
                        <span class="px-2 py-1 rounded-full text-[10px] font-bold bg-{{ $ec }}-500/10 text-{{ $ec }}-400 border border-{{ $ec }}-500/20 uppercase">{{ $enrollment }}</span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <button onclick="showToast('Course reassigned!','success')" class="text-xs font-bold text-primary hover:underline">Change Batch</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Batch Availability Overview --}}
<div class="glass-card rounded-2xl p-6">
    <h3 class="font-headline text-base font-bold text-white mb-5">Batch Seat Availability</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
        @foreach([
            ['Full Stack Dev', 'Nov-24 Morning', 22, 30, 'indigo'],
            ['Data Science Pro', 'Oct-24 Evening', 18, 25, 'cyan'],
            ['UI/UX Design', 'Nov-24 Weekend', 15, 20, 'violet'],
            ['Python Programming', 'Dec-24 Morning', 5, 25, 'amber'],
            ['Cloud AWS', 'Nov-24 Evening', 12, 20, 'emerald'],
        ] as [$course,$batch,$enrolled,$total,$color])
        <div class="p-4 rounded-xl bg-surface1 border border-white/5">
            <div class="flex justify-between mb-2">
                <div>
                    <p class="text-sm font-bold text-white">{{ $course }}</p>
                    <p class="text-[11px] text-slate-500">{{ $batch }}</p>
                </div>
                <div class="text-right">
                    <p class="text-sm font-bold text-{{ $color }}-400">{{ $enrolled }}/{{ $total }}</p>
                    <p class="text-[10px] text-slate-500">{{ $total - $enrolled }} seats left</p>
                </div>
            </div>
            <div class="w-full bg-white/5 h-1.5 rounded-full overflow-hidden">
                <div class="bg-{{ $color }}-500 h-full rounded-full" style="width: {{ round(($enrolled/$total)*100) }}%"></div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
