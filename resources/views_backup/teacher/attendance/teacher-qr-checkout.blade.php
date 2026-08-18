@php $active = 'attendance.teacher-checkout'; @endphp
@extends('teacher._layout')

@section('title', 'Teacher QR Check-Out')
@section('breadcrumb', 'Teacher Check-Out')

@section('extra-style')
.scanner-frame { border: 2px solid #4cd7f6; border-radius: 12px; position: relative; overflow: hidden; }
.scanner-line { position: absolute; left: 0; right: 0; height: 2px; background: linear-gradient(90deg, transparent, #4cd7f6, transparent); animation: scan 2.5s ease-in-out infinite; }
@keyframes scan { 0% { top: 5%; } 50% { top: 90%; } 100% { top: 5%; } }
.corner { position: absolute; width: 20px; height: 20px; border-color: #4cd7f6; border-style: solid; }
.corner-tl { top: 8px; left: 8px; border-width: 3px 0 0 3px; border-radius: 4px 0 0 0; }
.corner-tr { top: 8px; right: 8px; border-width: 3px 3px 0 0; border-radius: 0 4px 0 0; }
.corner-bl { bottom: 8px; left: 8px; border-width: 0 0 3px 3px; border-radius: 0 0 0 4px; }
.corner-br { bottom: 8px; right: 8px; border-width: 0 3px 3px 0; border-radius: 0 0 4px 0; }
@endsection

@section('content')
<div>
    <h1 class="font-headline font-bold text-2xl text-on-surface">Teacher QR Check-Out</h1>
    <p class="text-on-surface-variant text-sm mt-0.5">Scan the institute's QR code to mark your attendance check-out</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    <!-- QR Scanner -->
    <div class="glass-panel rounded-xl p-6 flex flex-col items-center gap-6">
        <div class="text-center">
            <span class="badge bg-secondary/15 text-secondary border border-secondary/20 text-xs mb-3 inline-flex">
                <span class="w-2 h-2 rounded-full bg-secondary animate-pulse mr-2"></span> Scanner Ready
            </span>
            <h2 class="font-headline font-semibold text-lg text-on-surface">Scan QR to Check-Out</h2>
            <p class="text-xs text-on-surface-variant mt-1">Point your camera at the institute's QR code</p>
        </div>

        <div class="scanner-frame w-64 h-64 bg-black/40">
            <div class="corner corner-tl"></div>
            <div class="corner corner-tr"></div>
            <div class="corner corner-bl"></div>
            <div class="corner corner-br"></div>
            <div class="scanner-line"></div>
            <div class="flex items-center justify-center h-full">
                <div class="text-center">
                    <span class="material-symbols-outlined text-on-surface-variant/40" style="font-size:56px;fill:0;">qr_code_scanner</span>
                    <p class="text-xs text-on-surface-variant/60 mt-2">Camera preview</p>
                </div>
            </div>
        </div>

        <!-- Today's Session Summary -->
        <div class="w-full bg-surface-container rounded-xl p-4 grid grid-cols-3 gap-3 text-center">
            <div>
                <div class="text-base font-bold text-success-green font-mono">09:02</div>
                <div class="text-[10px] text-on-surface-variant">Check-In</div>
            </div>
            <div>
                <div class="text-base font-bold text-warning-amber font-mono">—:—</div>
                <div class="text-[10px] text-on-surface-variant">Check-Out</div>
            </div>
            <div>
                <div class="text-base font-bold text-primary font-mono" id="session-time">7h 28m</div>
                <div class="text-[10px] text-on-surface-variant">Session</div>
            </div>
        </div>

        <button onclick="simulateCheckout()" class="bg-secondary text-on-secondary text-sm font-semibold py-2.5 px-8 rounded-xl hover:bg-secondary-container transition-colors flex items-center gap-2">
            <span class="material-symbols-outlined" style="font-size:18px;">logout</span> Simulate Check-Out
        </button>
    </div>

    <!-- Right: Summary + Manual -->
    <div class="space-y-5">
        <div class="glass-panel rounded-xl p-5">
            <h3 class="font-headline font-semibold text-base text-on-surface mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-secondary" style="font-size:18px;">summarize</span>
                Today's Work Summary
            </h3>
            <div class="space-y-3">
                <div class="flex justify-between items-center py-2 border-b border-surface-border">
                    <span class="text-xs text-on-surface-variant">Classes Conducted</span>
                    <span class="text-sm font-bold text-on-surface">3 / 4</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-surface-border">
                    <span class="text-xs text-on-surface-variant">Attendance Marked</span>
                    <span class="text-sm font-bold text-success-green">104 students</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-surface-border">
                    <span class="text-xs text-on-surface-variant">Assignments Reviewed</span>
                    <span class="text-sm font-bold text-primary">12</span>
                </div>
                <div class="flex justify-between items-center py-2">
                    <span class="text-xs text-on-surface-variant">Working Hours (so far)</span>
                    <span class="text-sm font-bold text-secondary">7h 28m</span>
                </div>
            </div>
        </div>

        <div class="glass-panel rounded-xl p-5 space-y-4">
            <h3 class="font-headline font-semibold text-base text-on-surface">Manual Check-Out</h3>
            <div class="space-y-3">
                <div>
                    <label class="text-xs font-semibold text-on-surface-variant block mb-1.5">Check-Out Time</label>
                    <input type="time" class="w-full bg-surface-container border border-surface-border rounded-xl py-2.5 px-4 text-sm text-on-surface focus:outline-none focus:border-secondary transition-colors"/>
                </div>
                <div>
                    <label class="text-xs font-semibold text-on-surface-variant block mb-1.5">Notes (Optional)</label>
                    <input type="text" placeholder="e.g. Left early for meeting" class="w-full bg-surface-container border border-surface-border rounded-xl py-2.5 px-4 text-sm text-on-surface placeholder:text-on-surface-variant focus:outline-none focus:border-secondary transition-colors"/>
                </div>
                <button onclick="simulateCheckout()" class="w-full bg-secondary text-on-secondary text-sm font-semibold py-2.5 rounded-xl hover:bg-secondary-container transition-colors flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined" style="font-size:18px;">logout</span> Confirm Check-Out
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Check-Out Modal -->
<div id="checkout-modal" class="fixed inset-0 z-[200] items-center justify-center p-4 hidden">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="hideCheckoutModal()"></div>
    <div class="glass-panel rounded-2xl w-full max-w-sm z-10 p-8 text-center relative">
        <div class="w-20 h-20 rounded-full bg-secondary/15 flex items-center justify-center mx-auto mb-4 border-2 border-secondary/30">
            <span class="material-symbols-outlined text-secondary" style="font-size:44px;">logout</span>
        </div>
        <h3 class="font-headline font-bold text-xl text-on-surface mb-1">Checked Out!</h3>
        <p class="text-on-surface-variant text-sm mb-2">Dr. Priya Sharma</p>
        <div class="bg-surface-container rounded-xl p-3 mb-5 grid grid-cols-2 gap-3">
            <div><div class="text-sm font-mono font-bold text-success-green">09:02</div><div class="text-[10px] text-on-surface-variant">Check-In</div></div>
            <div><div class="text-sm font-mono font-bold text-secondary" id="checkout-time-display">—</div><div class="text-[10px] text-on-surface-variant">Check-Out</div></div>
        </div>
        <button onclick="hideCheckoutModal()" class="w-full bg-secondary text-on-secondary text-sm font-semibold py-2.5 rounded-xl transition-colors">Done</button>
    </div>
</div>
@endsection

@section('extra-script')
function simulateCheckout() {
    const now = new Date();
    document.getElementById('checkout-time-display').textContent = now.toLocaleTimeString('en-IN',{hour:'2-digit',minute:'2-digit'});
    document.getElementById('checkout-modal').classList.remove('hidden');
    document.getElementById('checkout-modal').classList.add('flex');
}
function hideCheckoutModal() {
    document.getElementById('checkout-modal').classList.add('hidden');
    document.getElementById('checkout-modal').classList.remove('flex');
}
@endsection
