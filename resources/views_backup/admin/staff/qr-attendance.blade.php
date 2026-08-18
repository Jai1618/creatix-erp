@extends('admin.layout')
@section('title', 'QR Check-In Attendance')
@php $activePage = 'qr-attendance'; $pageTitle = 'QR Check-In Attendance'; @endphp
@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h2 class="font-headline text-2xl font-bold text-white">QR Check-In / Check-Out</h2>
        <p class="text-slate-400 text-sm mt-1">Staff attendance via dynamic QR codes (5-minute validity)</p>
    </div>
    <button onclick="document.getElementById('genQRModal').classList.remove('hidden')" class="flex items-center gap-2 px-4 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all">
        <span class="material-symbols-outlined text-[16px]">qr_code_2</span>Generate QR
    </button>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    {{-- QR Panel --}}
    <div class="glass-card rounded-2xl p-6 flex flex-col items-center justify-center text-center">
        <h4 class="font-headline font-bold text-white mb-2">Today's Live QR Code</h4>
        <p class="text-xs text-slate-500 mb-5">Refreshes every 5 minutes · Valid for staff only</p>
        <div class="w-48 h-48 bg-surface1 border border-white/10 rounded-2xl flex items-center justify-center mb-4">
            <div class="grid grid-cols-7 gap-0.5 p-3">
                @for($i=0; $i<49; $i++)
                <div class="w-4 h-4 rounded-sm {{ rand(0,1) ? 'bg-primary' : 'bg-white/5' }}"></div>
                @endfor
            </div>
        </div>
        <div class="flex items-center gap-2 px-3 py-1.5 bg-amber-500/10 border border-amber-500/20 rounded-full text-amber-400 text-xs font-bold mb-4">
            <span class="material-symbols-outlined text-sm animate-pulse">timer</span>Expires in: <span id="qrTimer">04:32</span>
        </div>
        <button onclick="showToast('New QR generated!','success')" class="flex items-center gap-2 px-4 py-2 bg-surface1 border border-white/10 text-slate-300 text-sm font-semibold rounded-lg hover:bg-white/5 transition-all">
            <span class="material-symbols-outlined text-[16px]">refresh</span>Refresh QR
        </button>
    </div>

    {{-- Scan Log --}}
    <div class="glass-card rounded-2xl p-6">
        <h4 class="font-headline font-bold text-white mb-4">Today's Staff Scan Log</h4>
        <div class="space-y-3 max-h-72 overflow-y-auto">
            @foreach([['Dr. Rajesh Kumar','10:02 AM','Check-In','emerald'],['Prof. Anita Sharma','10:15 AM','Check-In','emerald'],['Vikram Singh','10:30 AM','Check-In','emerald'],['Ms. Priya Nair','Not Scanned','—','red'],['Rajan Mehta','11:00 AM','Check-In','emerald']] as [$name,$time,$type,$c])
            <div class="flex items-center justify-between py-2.5 border-b border-white/5">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-{{ $c }}-500/15 flex items-center justify-center text-xs font-bold text-{{ $c }}-400">{{ strtoupper(substr($name,0,1)) }}</div>
                    <div><p class="text-sm font-bold text-white">{{ $name }}</p><p class="text-xs text-slate-500">{{ $time }}</p></div>
                </div>
                <span class="px-2 py-0.5 text-xs font-bold rounded-full bg-{{ $c }}-500/10 text-{{ $c }}-400">{{ $type }}</span>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- MODAL --}}
<div id="genQRModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0" onclick="document.getElementById('genQRModal').classList.add('hidden')"></div>
    <div class="relative w-full max-w-sm bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up text-center p-6">
        <div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-4"><span class="material-symbols-outlined text-primary text-2xl">qr_code_2</span></div>
        <h3 class="font-headline font-bold text-white text-lg mb-2">Generate New QR</h3>
        <p class="text-slate-400 text-sm mb-5">This will invalidate the current QR code and generate a new one valid for 5 minutes.</p>
        <div class="flex gap-3">
            <button onclick="document.getElementById('genQRModal').classList.add('hidden')" class="flex-1 py-2.5 text-sm font-semibold text-slate-400 hover:text-white border border-white/10 rounded-lg transition-all">Cancel</button>
            <button onclick="showToast('New QR generated!','success'); document.getElementById('genQRModal').classList.add('hidden')" class="flex-1 py-2.5 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 transition-all">Generate</button>
        </div>
    </div>
</div>
@endsection
