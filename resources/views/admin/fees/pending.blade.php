@extends('admin.layout')
@section('title', 'Pending Dues')
@php $activePage = 'pending-fees'; $pageTitle = 'Pending Dues'; @endphp
@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h2 class="font-headline text-2xl font-bold text-white">Pending Fee Collection</h2>
        <p class="text-slate-400 text-sm mt-1">Track outstanding course dues and send notifications</p>
    </div>
    <button onclick="showToast('Reminders sent to all overdue students!','success')" class="flex items-center gap-2 px-4 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all">
        <span class="material-symbols-outlined text-[16px]">notifications_active</span>Notify All Overdue
    </button>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    {{-- Left Stats --}}
    <div class="glass-card rounded-xl p-5 h-fit">
        <h4 class="font-headline font-bold text-white text-sm border-b border-white/10 pb-3 mb-4">Dues Summary</h4>
        <div class="space-y-4 text-xs">
            <div class="flex justify-between"><span class="text-slate-400">Total Outstanding Dues:</span><span class="text-white font-bold font-mono">₹1,23,500</span></div>
            <div class="flex justify-between"><span class="text-slate-400">Overdue Installments:</span><span class="text-red-400 font-bold">24 Cases</span></div>
            <div class="flex justify-between"><span class="text-slate-400">Grace Period Active:</span><span class="text-amber-400 font-bold">8 Cases</span></div>
        </div>
    </div>

    {{-- Right Dues List Table --}}
    <div class="glass-card rounded-xl overflow-hidden lg:col-span-2">
        <div class="px-5 py-4 border-b border-white/10 bg-surface1/50 flex items-center justify-between">
            <h4 class="font-headline font-bold text-white text-sm">Outstanding Invoices Queue</h4>
        </div>
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="bg-surface1/30 border-b border-white/5">
                    @foreach(['Student','Course','Pending Amount','Due Date','Status','Action'] as $h)
                    <th class="px-5 py-3 font-bold uppercase tracking-wider text-slate-400">{{ $h }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @foreach([
                    ['Rahul Verma','Full Stack Dev','₹15,000','20 Jul 2026','overdue','red'],
                    ['Sneha Gupta','UI/UX Design','₹6,500','25 Jul 2026','grace period','amber'],
                    ['Amit Sharma','Python Dev','₹8,000','01 Aug 2026','pending','cyan']
                ] as [$name,$course,$amount,$date,$status,$c])
                <tr class="hover:bg-white/3">
                    <td class="px-5 py-3.5 font-bold text-white flex items-center gap-2"><div class="w-6 h-6 rounded-full bg-indigo-500/20 text-indigo-400 flex items-center justify-center font-bold text-[10px]">{{ strtoupper(substr($name,0,1)) }}</div>{{ $name }}</td>
                    <td class="px-5 py-3.5 text-slate-400">{{ $course }}</td>
                    <td class="px-5 py-3.5 text-white font-mono font-bold">{{ $amount }}</td>
                    <td class="px-5 py-3.5 text-slate-500 font-mono">{{ $date }}</td>
                    <td class="px-5 py-3.5"><span class="px-2 py-0.5 rounded-full font-bold text-[10px] bg-{{ $c }}-500/10 text-{{ $c }}-400 border border-{{ $c }}-500/20 capitalize">{{ $status }}</span></td>
                    <td class="px-5 py-3.5">
                        <button onclick="showToast('Reminder sent to {{ $name }}!','success')" class="text-xs text-primary hover:underline font-bold">Send SMS/Email</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
