@extends('admin.layout')
@section('title', 'Teacher Profiles')
@php $activePage = 'teachers'; $pageTitle = 'Teacher Profiles'; @endphp
@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
    <div>
        <h2 class="font-headline text-2xl font-bold text-white">Teacher Profiles</h2>
        <p class="text-slate-400 text-sm mt-1">Manage all teaching staff profiles and assignments</p>
    </div>
    <button onclick="document.getElementById('addTeacherModal').classList.remove('hidden')"
        class="flex items-center gap-2 px-4 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all">
        <span class="material-symbols-outlined text-[16px]">person_add</span>Add Teacher
    </button>
</div>

{{-- Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    @php
        $totalT = is_countable($teachers) ? count($teachers) : 0;
    @endphp
    @foreach([['Total Teachers', $totalT ?: 48, 'record_voice_over', 'indigo'], ['Active', $totalT ?: 46, 'check_circle', 'emerald'], ['On Leave', '2', 'beach_access', 'amber'], ['New This Month', '3', 'fiber_new', 'cyan']] as [$l, $v, $i, $c])
    <div class="glass-card rounded-xl p-5 flex items-center gap-4 cursor-default">
        <div class="p-2.5 bg-{{ $c }}-500/10 rounded-xl"><span class="material-symbols-outlined text-{{ $c }}-400 text-[22px]">{{ $i }}</span></div>
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">{{ $l }}</p>
            <h3 class="font-headline text-2xl font-bold text-white">{{ $v }}</h3>
        </div>
    </div>
    @endforeach
</div>

{{-- Filter + Search --}}
<div class="glass-card rounded-xl p-4 mb-6 flex flex-wrap gap-3">
    <form method="GET" action="{{ route('admin.teachers') }}" class="relative flex-1 min-w-[200px]">
        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[16px]">search</span>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search teacher by name or subject..." class="w-full bg-surface1 border border-white/10 rounded-lg pl-9 pr-3 py-2 text-sm text-white placeholder-slate-500 focus:ring-1 focus:ring-primary/50">
    </form>
    <select class="bg-surface1 border border-white/10 text-sm text-slate-300 rounded-lg px-3 py-2"><option>All Departments</option><option>Development</option><option>Design</option><option>Data Science</option></select>
    <select class="bg-surface1 border border-white/10 text-sm text-slate-300 rounded-lg px-3 py-2"><option>All Status</option><option>Active</option><option>On Leave</option><option>Inactive</option></select>
</div>

{{-- Teacher Table --}}
<div class="glass-card rounded-xl overflow-hidden">
    <table class="w-full text-left">
        <thead>
            <tr class="bg-surface1/50 border-b border-white/10">
                <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">Teacher</th>
                <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">Subject / Dept</th>
                <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">Branch</th>
                <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">Status</th>
                <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider text-slate-400 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @forelse($teachers as $teacher)
            <tr class="hover:bg-white/3 transition-colors group">
                <td class="px-5 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-violet-600 flex items-center justify-center text-sm font-bold text-white shrink-0">
                            {{ strtoupper(substr($teacher->name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="text-sm font-bold text-white group-hover:text-primary transition-colors">{{ $teacher->name }}</p>
                            <p class="text-xs text-slate-500">{{ $teacher->email }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-5 py-4 text-sm text-slate-300">{{ $teacher->teacherProfile?->qualification ?? 'Faculty' }}</td>
                <td class="px-5 py-4 text-sm text-slate-400">{{ $teacher->branch?->name ?? 'Main Branch' }}</td>
                <td class="px-5 py-4">
                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-400/10 text-emerald-400 border border-emerald-400/20">
                        {{ ucfirst($teacher->status ?? 'active') }}
                    </span>
                </td>
                <td class="px-5 py-4 text-right">
                    <button class="p-1.5 text-slate-400 hover:text-white hover:bg-white/10 rounded-lg transition-all"><span class="material-symbols-outlined text-[18px]">edit</span></button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-5 py-8 text-center text-slate-500">No teachers found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection