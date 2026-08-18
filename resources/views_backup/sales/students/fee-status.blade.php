@extends('sales.layout')
@section('title', 'Student Fee Status')
@php $activePage = 'students-fees'; $pageTitle = 'Fee Status'; $adminName = 'Sales Executive'; $adminRole = 'Sales Team'; @endphp

@section('content')
<div class="flex items-center justify-between gap-3 mb-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('sales.students') }}" class="p-2 rounded-lg bg-surface1 border border-white/10 text-slate-400 hover:text-white transition-all">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
        </a>
        <div>
            <h2 class="font-headline text-2xl font-bold text-white">Fee Status Dashboard</h2>
            <p class="text-slate-400 text-sm mt-0.5">Track outstanding, paid, and overdue fees across all students</p>
        </div>
    </div>
</div>

{{-- Fee Summary Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    @foreach([
        ['Total Collected','₹ 8.4L','emerald','payments'],
        ['Pending Amount','₹ 2.1L','amber','schedule'],
        ['Overdue (>30 days)','₹ 45,000','red','warning'],
        ['Students Fully Paid','42','indigo','verified_user'],
    ] as [$label,$val,$color,$icon])
    <div class="glass-card rounded-xl p-5">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-slate-400">{{ $label }}</p>
                <p class="text-2xl font-headline font-bold text-{{ $color }}-400 mt-1.5">{{ $val }}</p>
            </div>
            <div class="p-2 bg-{{ $color }}-500/10 rounded-xl">
                <span class="material-symbols-outlined text-{{ $color }}-400 text-[20px]">{{ $icon }}</span>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Fee Status Table --}}
<div class="glass-card rounded-2xl overflow-hidden">
    <div class="px-6 py-4 border-b border-white/10 flex flex-wrap items-center justify-between gap-3">
        <h3 class="font-bold text-white text-sm">All Students – Fee Status</h3>
        <div class="flex gap-3">
            <select class="bg-surface1 border border-white/10 text-slate-300 text-xs font-semibold rounded-lg px-3 py-1.5 focus:ring-primary/50">
                <option>All Statuses</option>
                <option>Fully Paid</option>
                <option>Pending</option>
                <option>Overdue</option>
            </select>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-white/5 border-b border-white/10">
                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Student</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Course</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Total Fee</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Paid</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Balance</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Due Date</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @foreach([
                    ['John Doe', 'Full Stack Dev', '₹ 45,000', '₹ 45,000', '₹ 0', 'Fully Paid', 'emerald', '—'],
                    ['Sarah Smith', 'Data Science Pro', '₹ 50,000', '₹ 25,000', '₹ 25,000', 'Pending', 'amber', 'Nov 15, 2024'],
                    ['Mike Johnson', 'UI/UX Design', '₹ 30,000', '₹ 10,000', '₹ 20,000', 'Overdue', 'red', 'Oct 10, 2024'],
                    ['Emma Davis', 'Python Pro', '₹ 20,000', '₹ 20,000', '₹ 0', 'Fully Paid', 'emerald', '—'],
                    ['Raj Patel', 'Cloud AWS', '₹ 40,000', '₹ 20,000', '₹ 20,000', 'Pending', 'amber', 'Nov 30, 2024'],
                ] as [$name, $course, $total, $paid, $balance, $status, $color, $due])
                <tr class="hover:bg-white/5 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-{{ $color }}-500/10 text-{{ $color }}-400 font-bold flex items-center justify-center text-xs">{{ substr($name, 0, 1) }}</div>
                            <p class="text-sm font-bold text-white">{{ $name }}</p>
                        </div>
                    </td>
                    <td class="px-6 py-4"><p class="text-sm text-slate-300">{{ $course }}</p></td>
                    <td class="px-6 py-4"><p class="text-sm text-slate-300">{{ $total }}</p></td>
                    <td class="px-6 py-4"><p class="text-sm text-emerald-400 font-semibold">{{ $paid }}</p></td>
                    <td class="px-6 py-4"><p class="text-sm {{ $balance !== '₹ 0' ? 'text-red-400' : 'text-slate-500' }} font-semibold">{{ $balance }}</p></td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded-full text-[10px] font-bold bg-{{ $color }}-500/10 text-{{ $color }}-400 border border-{{ $color }}-500/20 uppercase">{{ $status }}</span>
                    </td>
                    <td class="px-6 py-4"><p class="text-sm text-slate-400">{{ $due }}</p></td>
                    <td class="px-6 py-4 text-right">
                        @if($status !== 'Fully Paid')
                        <button onclick="showToast('Payment reminder sent!','success')" class="text-xs font-bold text-amber-400 hover:underline">Send Reminder</button>
                        @else
                        <span class="text-xs text-slate-600">—</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
