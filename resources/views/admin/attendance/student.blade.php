@extends('admin.layout')
@section('title', 'Student Attendance')
@php $activePage = 'student-att'; $pageTitle = 'Student Attendance'; @endphp
@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
    <div><h2 class="font-headline text-2xl font-bold text-white">Student Attendance</h2>
    <p class="text-slate-400 text-sm mt-1">QR-based attendance tracking with 5-minute dynamic codes</p></div>
    <div class="flex gap-3">
        <button onclick="document.getElementById('qrModal').classList.remove('hidden')"
            class="flex items-center gap-2 px-4 py-2 bg-cyan-500 text-white text-sm font-bold rounded-lg hover:bg-cyan-600 shadow-lg shadow-cyan-500/20 transition-all">
            <span class="material-symbols-outlined text-[16px]">qr_code_2</span>Generate QR
        </button>
        <button onclick="document.getElementById('manualAttModal').classList.remove('hidden')"
            class="flex items-center gap-2 px-4 py-2 bg-surface1 border border-white/10 text-slate-300 text-sm font-semibold rounded-lg hover:bg-white/5 transition-all">
            <span class="material-symbols-outlined text-[16px]">edit</span>Manual Entry
        </button>
    </div>
</div>

{{-- Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    @foreach([['Present Today','218','group','emerald'],['Absent','29','person_off','red'],['Late','14','schedule','amber'],['Avg Attendance','87%','bar_chart','indigo']] as [$l,$v,$i,$c])
    <div class="glass-card rounded-xl p-5">
        <div class="flex items-center justify-between">
            <div><p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">{{ $l }}</p><h3 class="font-headline text-3xl font-bold text-white mt-1.5">{{ $v }}</h3></div>
            <div class="p-2.5 bg-{{ $c }}-500/10 rounded-xl"><span class="material-symbols-outlined text-{{ $c }}-400 text-[22px]">{{ $i }}</span></div>
        </div>
    </div>
    @endforeach
</div>

{{-- Filter + Table --}}
<div class="glass-card rounded-xl overflow-hidden">
    <div class="px-5 py-4 border-b border-white/10 bg-surface1/50 flex flex-wrap gap-3">
        <select class="bg-surface1 border border-white/10 text-sm text-slate-300 rounded-lg px-3 py-2"><option>All Batches</option><option>FS-Oct23</option><option>DS-Oct23</option><option>Python-Nov23</option></select>
        <input type="date" class="bg-surface1 border border-white/10 text-sm text-slate-300 rounded-lg px-3 py-2">
        <input type="text" placeholder="Search student..." class="bg-surface1 border border-white/10 text-sm text-slate-300 rounded-lg px-3 py-2 placeholder-slate-600 flex-1">
        <button class="px-3 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 transition-all">Apply</button>
    </div>
    <table class="w-full text-left">
        <thead><tr class="bg-surface1/30 border-b border-white/5">
            <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">Student</th>
            <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">Batch</th>
            <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">Check-In</th>
            <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">Check-Out</th>
            <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">Overall %</th>
            <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">Status</th>
            <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider text-slate-400 text-right">Action</th>
        </tr></thead>
        <tbody class="divide-y divide-white/5">
            @foreach([
                ['Priya Mehta','FS-Oct23','09:02 AM','05:30 PM',92,'emerald'],
                ['Arjun Kapoor','DS-Oct23','09:25 AM','—',78,'amber'],
                ['Sneha Gupta','Python-Nov23','—','—',0,'red'],
                ['Rahul Verma','FS-Oct23','09:10 AM','05:15 PM',88,'emerald'],
                ['Nisha Patel','DS-Oct23','10:05 AM','05:30 PM',65,'amber'],
            ] as [$name,$batch,$in,$out,$pct,$c])
            <tr class="hover:bg-white/3 transition-colors">
                <td class="px-5 py-4"><div class="flex items-center gap-3"><div class="w-8 h-8 rounded-full bg-{{ $c }}-500/20 flex items-center justify-center text-xs font-bold text-{{ $c }}-400">{{ strtoupper(substr($name,0,1)) }}</div><span class="text-sm font-bold text-white">{{ $name }}</span></div></td>
                <td class="px-5 py-4"><span class="px-2 py-0.5 bg-surface1 text-xs text-slate-400 rounded font-mono">{{ $batch }}</span></td>
                <td class="px-5 py-4 text-sm {{ $in === '—' ? 'text-red-400' : 'text-emerald-400' }} font-mono">{{ $in }}</td>
                <td class="px-5 py-4 text-sm text-slate-400 font-mono">{{ $out }}</td>
                <td class="px-5 py-4">
                    <div class="flex items-center gap-2">
                        <div class="flex-1 h-1.5 bg-white/5 rounded-full max-w-[80px]"><div class="h-full bg-{{ $c }}-400 rounded-full" style="width:{{ $pct }}%"></div></div>
                        <span class="text-xs font-bold text-{{ $c }}-400">{{ $pct }}%</span>
                    </div>
                </td>
                <td class="px-5 py-4"><span class="px-2.5 py-1 text-xs font-bold rounded-full bg-{{ $c }}-500/10 text-{{ $c }}-400 border border-{{ $c }}-500/20">{{ $pct === 0 ? 'Absent' : ($pct < 75 ? 'Low' : 'Present') }}</span></td>
                <td class="px-5 py-4 text-right">
                    <button onclick="openEditAttModal('{{ $name }}')" class="p-1.5 text-slate-400 hover:text-white hover:bg-white/5 rounded-lg transition-all"><span class="material-symbols-outlined text-[16px]">edit</span></button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- QR MODAL --}}
<div id="qrModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0" onclick="document.getElementById('qrModal').classList.add('hidden')"></div>
    <div class="relative w-full max-w-sm bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
        <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
            <h3 class="font-headline font-bold text-white">Dynamic QR Code</h3>
            <button onclick="document.getElementById('qrModal').classList.add('hidden')" class="text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-white/5 transition-all"><span class="material-symbols-outlined">close</span></button>
        </div>
        <div class="p-6 text-center">
            <div><label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Select Batch</label>
                <select class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white mb-4 focus:ring-1 focus:ring-primary/50 transition-all"><option>FS-Oct23</option><option>DS-Oct23</option><option>Python-Nov23</option></select></div>
            <div class="w-44 h-44 bg-surface1 border border-white/10 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <div class="grid grid-cols-6 gap-0.5 p-3">
                    @for($i=0;$i<36;$i++)<div class="w-4 h-4 rounded-sm {{ rand(0,1) ? 'bg-cyan-500' : 'bg-white/5' }}"></div>@endfor
                </div>
            </div>
            <div class="flex items-center justify-center gap-2 px-3 py-1.5 bg-amber-500/10 border border-amber-500/20 rounded-full text-amber-400 text-xs font-bold mb-4 w-fit mx-auto">
                <span class="material-symbols-outlined text-sm animate-pulse">timer</span>Expires in 4:57
            </div>
            <p class="text-xs text-slate-500 mb-4">Students scan this QR to mark attendance. Auto-refreshes every 5 minutes.</p>
            <button onclick="showToast('QR refreshed!','success')" class="w-full py-2.5 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 transition-all flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-[16px]">refresh</span>Refresh QR
            </button>
        </div>
    </div>
</div>

{{-- MANUAL ATTENDANCE MODAL --}}
<div id="manualAttModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0" onclick="document.getElementById('manualAttModal').classList.add('hidden')"></div>
    <div class="relative w-full max-w-md bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
        <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
            <h3 class="font-headline font-bold text-white">Manual Attendance Entry</h3>
            <button onclick="document.getElementById('manualAttModal').classList.add('hidden')" class="text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-white/5 transition-all"><span class="material-symbols-outlined">close</span></button>
        </div>
        <div class="px-6 py-5 space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Student</label>
                    <select class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50 transition-all"><option>Select...</option><option>Priya Mehta</option><option>Arjun Kapoor</option></select></div>
                <div><label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Date</label>
                    <input type="date" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50 transition-all"></div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Check-In Time</label>
                    <input type="time" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50 transition-all"></div>
                <div><label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Status</label>
                    <select class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50 transition-all"><option>Present</option><option>Absent</option><option>Late</option></select></div>
            </div>
            <div><label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Reason (if absent)</label>
                <input type="text" placeholder="Medical / Personal..." class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50 transition-all placeholder-slate-600"></div>
        </div>
        <div class="flex justify-between px-6 py-4 border-t border-white/10">
            <button onclick="document.getElementById('manualAttModal').classList.add('hidden')" class="px-4 py-2 text-sm font-semibold text-slate-400 hover:text-white hover:bg-white/5 rounded-lg transition-all">Cancel</button>
            <button onclick="showToast('Attendance marked!','success'); document.getElementById('manualAttModal').classList.add('hidden')" class="px-5 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 transition-all">Save</button>
        </div>
    </div>
</div>

{{-- EDIT ATT MODAL --}}
<div id="editAttModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0" onclick="document.getElementById('editAttModal').classList.add('hidden')"></div>
    <div class="relative w-full max-w-sm bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
        <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
            <h3 class="font-headline font-bold text-white">Edit Attendance – <span id="editAttName"></span></h3>
            <button onclick="document.getElementById('editAttModal').classList.add('hidden')" class="text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-white/5 transition-all"><span class="material-symbols-outlined">close</span></button>
        </div>
        <div class="px-6 py-5 space-y-4">
            <div><label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Status</label>
                <select class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50 transition-all"><option>Present</option><option>Absent</option><option>Late</option></select></div>
            <div><label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Reason</label>
                <input type="text" placeholder="Reason for change..." class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50 transition-all placeholder-slate-600"></div>
        </div>
        <div class="flex justify-between px-6 py-4 border-t border-white/10">
            <button onclick="document.getElementById('editAttModal').classList.add('hidden')" class="px-4 py-2 text-sm text-slate-400 hover:text-white hover:bg-white/5 rounded-lg transition-all">Cancel</button>
            <button onclick="showToast('Attendance updated!','success'); document.getElementById('editAttModal').classList.add('hidden')" class="px-5 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 transition-all">Update</button>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
function openEditAttModal(n){document.getElementById('editAttName').textContent=n;document.getElementById('editAttModal').classList.remove('hidden');}
</script>
@endsection
