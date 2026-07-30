@extends('admin.layout')
@section('title', 'Student Management')
@php $activePage = 'students'; $pageTitle = 'Student Management'; @endphp
@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
    <div>
        <h1 class="font-headline text-2xl lg:text-3xl font-bold text-white tracking-tight">Student Management</h1>
        <p class="text-slate-400 text-sm mt-1">Manage enrollments, track performance, and handle student records.</p>
    </div>
    <div class="flex flex-wrap items-center gap-3">
        <form method="GET" action="{{ route('admin.students') }}" class="relative">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">search</span>
            <input name="search" value="{{ request('search') }}" class="bg-[#1A1A2E] border border-white/10 rounded-lg pl-9 pr-4 py-2 text-sm text-white placeholder-slate-500 focus:ring-1 focus:ring-primary w-[250px] transition-all" placeholder="Search students..." type="text"/>
        </form>
        <button onclick="showToast('Exporting PDF...','info')" class="p-2 text-slate-400 hover:text-white hover:bg-white/10 rounded-lg transition-colors border border-white/10" title="Export PDF">
            <span class="material-symbols-outlined text-[18px]">picture_as_pdf</span>
        </button>
        <button onclick="document.getElementById('createStudentModal').classList.remove('hidden')" class="px-4 py-2 bg-primary hover:bg-indigo-500 text-white rounded-lg text-sm font-semibold transition-colors flex items-center gap-2 shadow-lg shadow-indigo-500/20">
            <span class="material-symbols-outlined text-[18px]">add</span>Create New
        </button>
    </div>
</div>

{{-- Stats Row Bento Grid --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    @php
        $totalSt = is_countable($students) ? count($students) : 0;
    @endphp
    @foreach([['Total Students',$totalSt ?: '2,847','groups','emerald','+12% vs last month'],['Active',$totalSt ?: '2,641','verified_user','emerald','+8% vs last month'],['Pending Admissions','48','pending_actions','amber','-2% vs last month'],['Inactive','158','person_off','rose','+5% vs last month']] as [$l,$v,$i,$c,$s])
    <div class="glass-card rounded-xl p-5 relative overflow-hidden group cursor-default">
        <div class="absolute top-0 right-0 w-24 h-24 bg-{{ $c === 'rose' ? 'red' : ($c === 'emerald' ? 'indigo' : 'amber') }}-500/10 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
        <div class="flex justify-between items-start mb-4 relative z-10">
            <div>
                <p class="font-label text-xs uppercase tracking-wider text-slate-400 font-medium">{{ $l }}</p>
                <h3 class="font-headline text-3xl font-bold text-white mt-1">{{ $v }}</h3>
            </div>
            <div class="w-10 h-10 rounded-lg bg-{{ $c === 'rose' ? 'red' : ($c === 'emerald' ? 'indigo' : 'amber') }}-500/20 flex items-center justify-center text-{{ $c === 'rose' ? 'red' : ($c === 'emerald' ? 'indigo' : 'amber') }}-400">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">{{ $i }}</span>
            </div>
        </div>
        <div class="flex items-center gap-2 text-xs font-medium text-{{ $c === 'rose' ? 'red' : ($c === 'emerald' ? 'emerald' : 'amber') }}-400 relative z-10">
            <span class="material-symbols-outlined text-[14px]">trending_up</span>
            <span>{{ $s }}</span>
        </div>
    </div>
    @endforeach
</div>

{{-- Data Table Section --}}
<div class="glass-card rounded-xl border border-white/5 flex flex-col overflow-hidden">
    <div class="p-4 border-b border-white/10 flex justify-between items-center bg-[#1A1A2E]/50">
        <h2 class="font-headline text-lg font-semibold text-white">Student Directory</h2>
        <span class="text-xs text-slate-500">Total: {{ is_countable($students) ? count($students) : 0 }} Records</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse whitespace-nowrap">
            <thead>
                <tr class="bg-[#1A1A2E] border-b border-white/10">
                    <th class="py-3 px-5 text-[11px] uppercase tracking-wider font-semibold text-slate-400">Student</th>
                    <th class="py-3 px-5 text-[11px] uppercase tracking-wider font-semibold text-slate-400">Roll No / Code</th>
                    <th class="py-3 px-5 text-[11px] uppercase tracking-wider font-semibold text-slate-400">Branch</th>
                    <th class="py-3 px-5 text-[11px] uppercase tracking-wider font-semibold text-slate-400">Status</th>
                    <th class="py-3 px-5 text-[11px] uppercase tracking-wider font-semibold text-slate-400 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5 font-body text-sm">
                @forelse($students as $st)
                <tr class="hover:bg-white/3 transition-colors group">
                    <td class="py-4 px-5">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-indigo-500/20 text-indigo-400 flex items-center justify-center font-bold text-xs shrink-0">
                                {{ strtoupper(substr($st->name, 0, 2)) }}
                            </div>
                            <div>
                                <a href="{{ route('admin.students.profile') }}" class="font-bold text-white hover:text-primary transition-colors">{{ $st->name }}</a>
                                <p class="text-xs text-slate-500">{{ $st->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="py-4 px-5 text-slate-300 font-mono text-xs">{{ $st->studentProfile?->student_code ?? 'CX-' . (23000 + $st->id) }}</td>
                    <td class="py-4 px-5 text-slate-400">{{ $st->branch?->name ?? 'Creatix HQ' }}</td>
                    <td class="py-4 px-5">
                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[11px] font-medium bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> {{ ucfirst($st->status ?? 'active') }}
                        </span>
                    </td>
                    <td class="py-4 px-5 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.students.profile') }}" class="p-1.5 text-slate-400 hover:text-white hover:bg-white/5 rounded transition-all"><span class="material-symbols-outlined text-[16px]">visibility</span></a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-8 text-center text-slate-500">No student records found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection