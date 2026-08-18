@extends('admin.layout')
@section('title', 'Leave Management')
@php $activePage = 'staff-leave'; $pageTitle = 'Leave Management'; @endphp
@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h2 class="font-headline text-2xl font-bold text-white">Leave Management</h2>
        <p class="text-slate-400 text-sm mt-1">Review and approve leave requests from staff and teachers</p>
    </div>
    <button onclick="document.getElementById('requestLeaveModal').classList.remove('hidden')" class="flex items-center gap-2 px-4 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all">
        <span class="material-symbols-outlined text-[16px]">add</span>Submit Request
    </button>
</div>

{{-- Leave Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    @foreach([['Pending Requests','3','pending_actions','amber'],['Approved This Month','14','check_circle','emerald'],['Rejected','1','cancel','red'],['Total Staff on Leave','2','groups','indigo']] as [$l,$v,$i,$c])
    <div class="glass-card rounded-xl p-5 flex items-center gap-4 cursor-default">
        <div class="w-12 h-12 bg-{{ $c }}-500/10 rounded-xl flex items-center justify-center"><span class="material-symbols-outlined text-{{ $c }}-400 text-2xl">{{ $i }}</span></div>
        <div><p class="text-xs font-bold uppercase tracking-wider text-slate-400">{{ $l }}</p><p class="font-headline text-2xl font-bold text-white">{{ $v }}</p></div>
    </div>
    @endforeach
</div>

{{-- Table --}}
<div class="glass-card rounded-xl overflow-hidden">
    <div class="px-5 py-4 border-b border-white/10 bg-surface1/50 flex items-center justify-between">
        <h4 class="font-headline font-bold text-white text-sm">Leave Requests Queue</h4>
    </div>
    <table class="w-full text-left text-xs">
        <thead>
            <tr class="bg-surface1/30 border-b border-white/5">
                @foreach(['Staff Member','Department','Leave Type','Duration','Status','Actions'] as $h)
                <th class="px-5 py-3 font-bold uppercase tracking-wider text-slate-400">{{ $h }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @foreach([
                ['Ms. Priya Nair','Design','Casual Leave','2 Days (24 - 25 Jul)','pending','amber'],
                ['Rajan Mehta','Infrastructure','Sick Leave','1 Day (Today)','approved','emerald'],
                ['Dr. Rajesh Kumar','Development','Privilege Leave','5 Days (01 - 05 Aug)','pending','amber'],
            ] as [$name,$dept,$type,$dur,$status,$c])
            <tr class="hover:bg-white/3">
                <td class="px-5 py-3.5 font-bold text-white">{{ $name }}</td>
                <td class="px-5 py-3.5 text-slate-400">{{ $dept }}</td>
                <td class="px-5 py-3.5 text-slate-400">{{ $type }}</td>
                <td class="px-5 py-3.5 text-slate-500 font-mono">{{ $dur }}</td>
                <td class="px-5 py-3.5"><span class="px-2.5 py-1 text-xs font-bold rounded-full bg-{{ $c }}-500/10 text-{{ $c }}-400 border border-{{ $c }}-500/20 capitalize">{{ $status }}</span></td>
                <td class="px-5 py-3.5">
                    @if($status === 'pending')
                    <div class="flex gap-2">
                        <button onclick="showToast('Leave Approved!','success')" class="px-2.5 py-1 bg-emerald-500/10 hover:bg-emerald-500/20 text-emerald-400 rounded font-bold transition-all">Approve</button>
                        <button onclick="showToast('Leave Rejected','error')" class="px-2.5 py-1 bg-red-500/10 hover:bg-red-500/20 text-red-400 rounded font-bold transition-all">Reject</button>
                    </div>
                    @else
                    <span class="text-slate-600">—</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- REQUEST LEAVE MODAL --}}
<div id="requestLeaveModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0" onclick="document.getElementById('requestLeaveModal').classList.add('hidden')"></div>
    <div class="relative w-full max-w-md bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
        <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
            <h3 class="font-headline font-bold text-white text-base">Submit Leave Request</h3>
            <button onclick="document.getElementById('requestLeaveModal').classList.add('hidden')" class="text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-white/5"><span class="material-symbols-outlined">close</span></button>
        </div>
        <div class="px-6 py-5 space-y-4">
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Staff Member</label>
                <select class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50"><option>Dr. Rajesh Kumar</option><option>Ms. Priya Nair</option></select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Start Date</label>
                    <input type="date" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">End Date</label>
                    <input type="date" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Reason</label>
                <textarea rows="2" placeholder="Brief reason for leave..." class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white placeholder-slate-600 resize-none"></textarea>
            </div>
        </div>
        <div class="flex justify-between px-6 py-4 border-t border-white/10">
            <button onclick="document.getElementById('requestLeaveModal').classList.add('hidden')" class="px-4 py-2 text-sm text-slate-400 hover:text-white rounded-lg">Cancel</button>
            <button onclick="showToast('Leave request submitted!','success'); document.getElementById('requestLeaveModal').classList.add('hidden')" class="px-5 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Submit</button>
        </div>
    </div>
</div>
@endsection
