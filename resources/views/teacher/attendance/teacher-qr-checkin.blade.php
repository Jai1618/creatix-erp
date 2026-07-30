@php $active = 'attendance.teacher-checkin'; @endphp
@extends('teacher._layout')

@section('title', 'Teacher QR Check-In')
@section('breadcrumb', 'Teacher Check-In')

@section('extra-style')
.scanner-frame { border: 2px solid #c0c1ff; border-radius: 12px; position: relative; overflow: hidden; }
.scanner-line { position: absolute; left: 0; right: 0; height: 2px; background: linear-gradient(90deg, transparent, #c0c1ff, transparent); animation: scan 2.5s ease-in-out infinite; }
@keyframes scan { 0% { top: 5%; } 50% { top: 90%; } 100% { top: 5%; } }
.corner { position: absolute; width: 20px; height: 20px; border-color: #c0c1ff; border-style: solid; }
.corner-tl { top: 8px; left: 8px; border-width: 3px 0 0 3px; border-radius: 4px 0 0 0; }
.corner-tr { top: 8px; right: 8px; border-width: 3px 3px 0 0; border-radius: 0 4px 0 0; }
.corner-bl { bottom: 8px; left: 8px; border-width: 0 0 3px 3px; border-radius: 0 0 0 4px; }
.corner-br { bottom: 8px; right: 8px; border-width: 0 3px 3px 0; border-radius: 0 0 4px 0; }
@endsection

@section('content')
<div>
    <h1 class="font-headline font-bold text-2xl text-on-surface">Teacher QR Check-In</h1>
    <p class="text-on-surface-variant text-sm mt-0.5">Scan the institute's QR code to mark your attendance check-in</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    <!-- QR Scanner Panel -->
    <div class="glass-panel rounded-xl p-6 flex flex-col items-center gap-6">
        <div class="text-center">
            <span class="badge bg-success-green/15 text-success-green border border-success-green/20 text-xs mb-3 inline-flex">
                <span class="w-2 h-2 rounded-full bg-success-green animate-pulse mr-2"></span> Scanner Active
            </span>
            <h2 class="font-headline font-semibold text-lg text-on-surface">Scan QR to Check-In</h2>
            <p class="text-xs text-on-surface-variant mt-1">Point your camera at the institute's attendance QR</p>
        </div>

        <!-- Scanner Frame Simulation -->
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

        <div class="text-center space-y-2">
            <p class="text-xs text-on-surface-variant">Or use the manual form if scanner isn't available</p>
            <button onclick="simulateCheckin()" class="bg-primary text-on-primary text-sm font-semibold py-2.5 px-8 rounded-xl hover:bg-primary-container transition-colors flex items-center gap-2 mx-auto">
                <span class="material-symbols-outlined" style="font-size:18px;">login</span> Simulate Check-In
            </button>
        </div>
    </div>

    <!-- Right Panel: Status + Manual -->
    <div class="space-y-5">

        <!-- Today's Status -->
        <div class="glass-panel rounded-xl p-5">
            <h3 class="font-headline font-semibold text-base text-on-surface mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-secondary" style="font-size:18px;">today</span>
                Today's Attendance Status
            </h3>
            <div id="checkin-status" class="flex flex-col items-center gap-3 py-4">
                <div class="w-16 h-16 rounded-full bg-surface-container flex items-center justify-center">
                    <span class="material-symbols-outlined text-on-surface-variant" style="font-size:36px;fill:0;">schedule</span>
                </div>
                <div class="text-center">
                    <div class="text-sm font-semibold text-on-surface">Not Checked In Yet</div>
                    <div class="text-xs text-on-surface-variant mt-0.5">Scan QR or use manual entry</div>
                </div>
            </div>
        </div>

        <!-- Manual Entry Form -->
        <div class="glass-panel rounded-xl p-5 space-y-4">
            <h3 class="font-headline font-semibold text-base text-on-surface">Manual Check-In</h3>
            <div class="space-y-3">
                <div>
                    <label class="text-xs font-semibold text-on-surface-variant block mb-1.5">Employee ID</label>
                    <input type="text" value="TCH-2024-001" class="w-full bg-surface-container border border-surface-border rounded-xl py-2.5 px-4 text-sm text-on-surface focus:outline-none focus:border-primary transition-colors"/>
                </div>
                <div>
                    <label class="text-xs font-semibold text-on-surface-variant block mb-1.5">Location / Branch</label>
                    <select class="w-full bg-surface-container border border-surface-border rounded-xl py-2.5 px-4 text-sm text-on-surface focus:outline-none focus:border-primary transition-colors appearance-none">
                        <option>Main Campus – Block A</option>
                        <option>Main Campus – Block B</option>
                        <option>Branch – Andheri</option>
                    </select>
                </div>
                <div>
                    <label class="text-xs font-semibold text-on-surface-variant block mb-1.5">Check-In Time</label>
                    <input type="time" value="09:00" class="w-full bg-surface-container border border-surface-border rounded-xl py-2.5 px-4 text-sm text-on-surface focus:outline-none focus:border-primary transition-colors"/>
                </div>
                <button onclick="simulateCheckin()" class="w-full bg-success-green text-white text-sm font-semibold py-2.5 rounded-xl hover:bg-success-green/90 transition-colors flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined" style="font-size:18px;">check_circle</span> Confirm Check-In
                </button>
            </div>
        </div>

        <!-- Recent History -->
        <div class="glass-panel rounded-xl overflow-hidden">
            <div class="px-5 py-3 border-b border-surface-border bg-surface-card/60">
                <h3 class="font-headline font-semibold text-sm text-on-surface">Recent Attendance</h3>
            </div>
            <div class="divide-y divide-surface-border">
                @php
                $history = [
                    ['Mon, Jul 21','09:02','17:30','8h 28m','present'],
                    ['Fri, Jul 18','08:55','17:15','8h 20m','present'],
                    ['Thu, Jul 17','09:10','17:45','8h 35m','late'],
                    ['Wed, Jul 16','—','—','Absent','absent'],
                    ['Tue, Jul 15','08:58','17:20','8h 22m','present'],
                ];
                @endphp
                @foreach($history as $h)
                <div class="flex items-center gap-3 px-5 py-2.5">
                    <div class="w-2 h-2 rounded-full {{ $h[4]==='present'?'bg-success-green':($h[4]==='late'?'bg-warning-amber':'bg-danger-red') }} shrink-0"></div>
                    <div class="flex-1 min-w-0">
                        <div class="text-xs font-medium text-on-surface">{{ $h[0] }}</div>
                        <div class="text-[10px] text-on-surface-variant">In: {{ $h[1] }} · Out: {{ $h[2] }}</div>
                    </div>
                    <span class="badge {{ $h[4]==='present'?'bg-success-green/10 text-success-green':($h[4]==='late'?'bg-warning-amber/10 text-warning-amber':'bg-danger-red/10 text-danger-red') }} text-[10px]">{{ $h[3] }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- Check-In Success Modal -->
<div id="checkin-modal" class="fixed inset-0 z-[200] items-center justify-center p-4 hidden">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="hideCheckinModal()"></div>
    <div class="glass-panel rounded-2xl w-full max-w-sm z-10 p-8 text-center relative">
        <div class="w-20 h-20 rounded-full bg-success-green/15 flex items-center justify-center mx-auto mb-4 border-2 border-success-green/30">
            <span class="material-symbols-outlined text-success-green" style="font-size:44px;">check_circle</span>
        </div>
        <h3 class="font-headline font-bold text-xl text-on-surface mb-1">Checked In!</h3>
        <p class="text-on-surface-variant text-sm mb-2">Dr. Priya Sharma</p>
        <div class="bg-surface-container rounded-xl p-3 mb-5">
            <div class="text-2xl font-mono font-bold text-success-green" id="checkin-time"></div>
            <div class="text-xs text-on-surface-variant mt-0.5">Check-in time recorded</div>
        </div>
        <button onclick="hideCheckinModal()" class="w-full bg-primary text-on-primary text-sm font-semibold py-2.5 rounded-xl hover:bg-primary-container transition-colors">Done</button>
    </div>
</div>
@endsection

@section('extra-script')
function simulateCheckin() {
    const now = new Date();
    document.getElementById('checkin-time').textContent = now.toLocaleTimeString('en-IN', {hour:'2-digit',minute:'2-digit',second:'2-digit'});
    document.getElementById('checkin-modal').classList.remove('hidden');
    document.getElementById('checkin-modal').classList.add('flex');
    document.getElementById('checkin-status').innerHTML = `
        <div class="w-16 h-16 rounded-full bg-success-green/15 flex items-center justify-center border-2 border-success-green/30">
            <span class="material-symbols-outlined text-success-green" style="font-size:36px;">check_circle</span>
        </div>
        <div class="text-center">
            <div class="text-sm font-semibold text-success-green">Checked In</div>
            <div class="text-xs text-on-surface-variant mt-0.5">Today at ${new Date().toLocaleTimeString('en-IN',{hour:'2-digit',minute:'2-digit'})}</div>
        </div>`;
}
function hideCheckinModal() {
    document.getElementById('checkin-modal').classList.add('hidden');
    document.getElementById('checkin-modal').classList.remove('flex');
}
@endsection
