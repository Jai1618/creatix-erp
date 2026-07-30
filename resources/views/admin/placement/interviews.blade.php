@extends('admin.layout')
@section('title', 'Interview Tracking')
@php $activePage = 'interviews'; $pageTitle = 'Interview Tracking'; @endphp
@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h2 class="font-headline text-2xl font-bold text-white">Interview Schedule & Tracking</h2>
        <p class="text-slate-400 text-sm mt-1">Schedule and track mock and corporate placement interviews</p>
    </div>
    <button onclick="document.getElementById('scheduleModal').classList.remove('hidden')" class="flex items-center gap-2 px-4 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all">
        <span class="material-symbols-outlined text-[16px]">calendar_month</span>Schedule Interview
    </button>
</div>

<div class="glass-card rounded-xl overflow-hidden">
    <div class="px-5 py-4 border-b border-white/10 bg-surface1/50">
        <h4 class="font-headline font-bold text-white text-sm">Scheduled Interviews</h4>
    </div>
    <table class="w-full text-left text-xs">
        <thead>
            <tr class="bg-surface1/30 border-b border-white/5">
                @foreach(['Student','Company','Interview Date','Type','Status'] as $h)
                <th class="px-5 py-3 font-bold uppercase tracking-wider text-slate-400">{{ $h }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @foreach([
                ['Arjun Kapoor','TCS Mumbai','22 Jul 2026','Technical Round','scheduled','indigo'],
                ['Priya Sharma','Infosys','25 Jul 2026','HR Round','scheduled','indigo'],
                ['Sneha Gupta','Wipro','18 Jul 2026','Coding Assessment','completed','emerald']
            ] as [$name,$comp,$date,$type,$status,$c])
            <tr class="hover:bg-white/3">
                <td class="px-5 py-3.5 font-bold text-white">{{ $name }}</td>
                <td class="px-5 py-3.5 text-slate-300 font-semibold">{{ $comp }}</td>
                <td class="px-5 py-3.5 text-slate-500 font-mono">{{ $date }}</td>
                <td class="px-5 py-3.5 text-slate-400">{{ $type }}</td>
                <td class="px-5 py-3.5"><span class="px-2.5 py-1 text-xs font-bold rounded-full bg-{{ $c }}-500/10 text-{{ $c }}-400 border border-{{ $c }}-500/20 capitalize">{{ $status }}</span></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- SCHEDULE MODAL --}}
<div id="scheduleModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0" onclick="document.getElementById('scheduleModal').classList.add('hidden')"></div>
    <div class="relative w-full max-w-md bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
        <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
            <h3 class="font-headline font-bold text-white text-base">Schedule Placement Interview</h3>
            <button onclick="document.getElementById('scheduleModal').classList.add('hidden')" class="text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-white/5"><span class="material-symbols-outlined">close</span></button>
        </div>
        <div class="px-6 py-5 space-y-4">
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Select Student</label>
                <select class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white"><option>Arjun Kapoor</option><option>Priya Sharma</option></select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Company Name</label>
                <input type="text" placeholder="e.g. TCS" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Date</label>
                    <input type="date" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Round Type</label>
                    <input type="text" placeholder="e.g. Technical Round" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white">
                </div>
            </div>
        </div>
        <div class="flex justify-between px-6 py-4 border-t border-white/10">
            <button onclick="document.getElementById('scheduleModal').classList.add('hidden')" class="px-4 py-2 text-sm text-slate-400 hover:text-white rounded-lg">Cancel</button>
            <button onclick="showToast('Interview scheduled successfully!','success'); document.getElementById('scheduleModal').classList.add('hidden')" class="px-5 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Schedule</button>
        </div>
    </div>
</div>
@endsection

