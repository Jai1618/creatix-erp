@extends('admin.layout')
@section('title', 'Staff Attendance')
@php $activePage = 'staff-att'; $pageTitle = 'Staff Attendance'; @endphp
@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
    <div>
        <h2 class="font-headline text-2xl font-bold text-white">Staff Attendance Log</h2>
        <p class="text-slate-400 text-sm mt-1">Review check-in timestamps and logs for institute staff members</p>
    </div>
    <div class="flex gap-3">
        <button onclick="showToast('Attendance report exported!','success')" class="px-4 py-2 bg-surface1 border border-white/10 text-slate-300 text-sm font-semibold rounded-lg hover:bg-white/5 transition-all">
            <span class="material-symbols-outlined text-[16px] inline mr-1">download</span>Export
        </button>
    </div>
</div>

{{-- Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    @foreach([['Present Today','22 Staff','check_circle','emerald'],['Late','1 Staff','schedule','amber'],['Absent','1 Staff','cancel','red'],['Avg Rate','94%','bar_chart','indigo']] as [$l,$v,$i,$c])
    <div class="glass-card rounded-xl p-5 flex items-center gap-4 cursor-default">
        <div class="p-2.5 bg-{{ $c }}-500/10 rounded-xl"><span class="material-symbols-outlined text-{{ $c }}-400 text-[22px]">{{ $i }}</span></div>
        <div><p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">{{ $l }}</p><h3 class="font-headline text-2xl font-bold text-white">{{ $v }}</h3></div>
    </div>
    @endforeach
</div>

{{-- Staff Logs Table --}}
<div class="glass-card rounded-xl overflow-hidden">
    <div class="px-5 py-4 border-b border-white/10 bg-surface1/50">
        <h4 class="font-headline font-bold text-white text-sm">Daily Logs</h4>
    </div>
    <table class="w-full text-left text-xs">
        <thead>
            <tr class="bg-surface1/30 border-b border-white/5">
                @foreach(['Staff Member','Department','Check-In','Check-Out','Status'] as $h)
                <th class="px-5 py-3 font-bold uppercase tracking-wider text-slate-400">{{ $h }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @foreach([
                ['Dr. Rajesh Kumar','Development','10:02 AM','—','present','emerald'],
                ['Prof. Anita Sharma','Analytics','10:15 AM','—','present','emerald'],
                ['Vikram Singh','AI/ML','10:30 AM','—','present','emerald'],
                ['Ms. Priya Nair','Design','—','—','absent','red']
            ] as [$name,$dept,$in,$out,$status,$c])
            <tr class="hover:bg-white/3">
                <td class="px-5 py-3.5 font-bold text-white">{{ $name }}</td>
                <td class="px-5 py-3.5 text-slate-400">{{ $dept }}</td>
                <td class="px-5 py-3.5 text-slate-400 font-mono">{{ $in }}</td>
                <td class="px-5 py-3.5 text-slate-400 font-mono">{{ $out }}</td>
                <td class="px-5 py-3.5"><span class="px-2.5 py-1 text-xs font-bold rounded-full bg-{{ $c }}-500/10 text-{{ $c }}-400 border border-{{ $c }}-500/20 capitalize">{{ $status }}</span></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

