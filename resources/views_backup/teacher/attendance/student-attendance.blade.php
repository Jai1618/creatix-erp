@php $active = 'attendance.student'; @endphp
@extends('teacher._layout')

@section('title', 'Student Attendance – Generate QR')
@section('breadcrumb', 'Student Attendance')

@section('extra-style')
.qr-svg rect, .qr-svg path { transition: fill .3s; }
.countdown-ring { transform: rotate(-90deg); transform-origin: 50% 50%; }
@endsection

@section('header-actions')
<a href="{{ route('teacher.attendance.student-report') }}" class="bg-surface-card border border-surface-border text-on-surface text-xs font-medium py-1.5 px-3 rounded-lg hover:bg-surface-container-high transition-colors flex items-center gap-1.5">
    <span class="material-symbols-outlined" style="font-size:14px;fill:0;">bar_chart</span> View Report
</a>
@endsection

@section('content')
<div>
    <h1 class="font-headline font-bold text-2xl text-on-surface">Student Attendance</h1>
    <p class="text-on-surface-variant text-sm mt-0.5">Generate a dynamic QR code for students to scan and mark attendance</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

    <!-- QR Panel (3/5) -->
    <div class="lg:col-span-3 space-y-5">
        <!-- Batch Selector -->
        <div class="glass-panel rounded-xl p-5 space-y-4">
            <h2 class="font-headline font-semibold text-base text-on-surface flex items-center gap-2">
                <span class="material-symbols-outlined text-primary" style="font-size:18px;">qr_code_2</span>
                Generate QR Code
                <span class="badge bg-warning-amber/15 text-warning-amber text-[10px] ml-auto">Valid 5 min</span>
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="text-xs font-semibold text-on-surface-variant block mb-1.5">Select Batch</label>
                    <select id="qr-batch" class="w-full bg-surface-container border border-surface-border rounded-xl py-2.5 px-4 text-sm text-on-surface focus:outline-none focus:border-primary transition-colors appearance-none">
                        <option>CS-101 (Batch A)</option>
                        <option>CS-302 (Batch B)</option>
                        <option>CS-405 (Batch A)</option>
                        <option>CS-201 (Batch C)</option>
                    </select>
                </div>
                <div>
                    <label class="text-xs font-semibold text-on-surface-variant block mb-1.5">Class Session</label>
                    <select class="w-full bg-surface-container border border-surface-border rounded-xl py-2.5 px-4 text-sm text-on-surface focus:outline-none focus:border-primary transition-colors appearance-none">
                        <option>Today – 14:00 Session</option>
                        <option>Today – 09:00 Session</option>
                        <option>Today – 16:00 Session</option>
                    </select>
                </div>
            </div>

            <!-- QR Display -->
            <div class="flex flex-col items-center gap-5 pt-2">
                <div class="relative">
                    <!-- QR Code -->
                    <div class="w-52 h-52 rounded-2xl bg-white flex items-center justify-center shadow-xl shadow-black/30 relative overflow-hidden" id="qr-container">
                        <svg class="qr-svg" viewBox="0 0 100 100" width="180" height="180">
                            <rect x="8" y="8" width="28" height="28" fill="none" stroke="#12121d" stroke-width="3" rx="2"/>
                            <rect x="13" y="13" width="18" height="18" fill="#12121d" rx="1"/>
                            <rect x="64" y="8" width="28" height="28" fill="none" stroke="#12121d" stroke-width="3" rx="2"/>
                            <rect x="69" y="13" width="18" height="18" fill="#12121d" rx="1"/>
                            <rect x="8" y="64" width="28" height="28" fill="none" stroke="#12121d" stroke-width="3" rx="2"/>
                            <rect x="13" y="69" width="18" height="18" fill="#12121d" rx="1"/>
                            <rect x="44" y="8" width="5" height="5" fill="#12121d"/>
                            <rect x="50" y="8" width="5" height="5" fill="#12121d"/>
                            <rect x="56" y="8" width="5" height="5" fill="#12121d"/>
                            <rect x="44" y="14" width="5" height="5" fill="#12121d"/>
                            <rect x="56" y="14" width="5" height="5" fill="#12121d"/>
                            <rect x="44" y="20" width="5" height="5" fill="#12121d"/>
                            <rect x="50" y="20" width="5" height="5" fill="#12121d"/>
                            <rect x="44" y="44" width="5" height="5" fill="#12121d"/>
                            <rect x="56" y="44" width="5" height="5" fill="#12121d"/>
                            <rect x="62" y="44" width="5" height="5" fill="#12121d"/>
                            <rect x="68" y="44" width="5" height="5" fill="#12121d"/>
                            <rect x="74" y="44" width="5" height="5" fill="#12121d"/>
                            <rect x="80" y="44" width="5" height="5" fill="#12121d"/>
                            <rect x="44" y="50" width="5" height="5" fill="#12121d"/>
                            <rect x="56" y="50" width="5" height="5" fill="#12121d"/>
                            <rect x="68" y="50" width="5" height="5" fill="#12121d"/>
                            <rect x="80" y="50" width="5" height="5" fill="#12121d"/>
                            <rect x="44" y="56" width="5" height="5" fill="#12121d"/>
                            <rect x="50" y="56" width="5" height="5" fill="#12121d"/>
                            <rect x="56" y="56" width="5" height="5" fill="#12121d"/>
                            <rect x="62" y="56" width="5" height="5" fill="#12121d"/>
                            <rect x="74" y="56" width="5" height="5" fill="#12121d"/>
                            <rect x="44" y="62" width="5" height="5" fill="#12121d"/>
                            <rect x="56" y="62" width="5" height="5" fill="#12121d"/>
                            <rect x="68" y="62" width="5" height="5" fill="#12121d"/>
                            <rect x="80" y="62" width="5" height="5" fill="#12121d"/>
                            <rect x="44" y="68" width="5" height="5" fill="#12121d"/>
                            <rect x="50" y="68" width="5" height="5" fill="#12121d"/>
                            <rect x="62" y="68" width="5" height="5" fill="#12121d"/>
                            <rect x="74" y="68" width="5" height="5" fill="#12121d"/>
                            <rect x="80" y="68" width="5" height="5" fill="#12121d"/>
                        </svg>
                        <!-- Expired Overlay -->
                        <div id="qr-expired-overlay" class="absolute inset-0 bg-white/90 flex flex-col items-center justify-center hidden">
                            <span class="material-symbols-outlined text-danger-red" style="font-size:32px;">timer_off</span>
                            <span class="text-danger-red font-bold text-sm mt-1">QR Expired</span>
                        </div>
                    </div>
                    <!-- Timer Ring -->
                    <div class="absolute -top-3 -right-3 w-12 h-12">
                        <svg viewBox="0 0 36 36" width="48" height="48">
                            <path d="M18 2 a 16 16 0 0 1 0 32 a 16 16 0 0 1 0 -32" fill="none" stroke="rgba(49,49,69,0.8)" stroke-width="4"/>
                            <path id="timer-ring" class="countdown-ring" d="M18 2 a 16 16 0 0 1 0 32 a 16 16 0 0 1 0 -32" fill="none" stroke="#F59E0B" stroke-width="4" stroke-dasharray="100 100" stroke-linecap="round"/>
                        </svg>
                    </div>
                </div>

                <!-- Timer Display -->
                <div class="text-center">
                    <div class="flex items-center justify-center gap-2 mb-1">
                        <span class="material-symbols-outlined text-warning-amber" style="font-size:18px;">timer</span>
                        <span class="font-mono text-2xl font-bold text-on-surface" id="qr-timer">05:00</span>
                    </div>
                    <p class="text-xs text-on-surface-variant">QR refreshes automatically. Share your screen or project it.</p>
                </div>

                <div class="flex gap-3 w-full max-w-xs">
                    <button onclick="resetQRTimer()" class="flex-1 bg-primary text-on-primary text-sm font-semibold py-2.5 rounded-xl hover:bg-primary-container transition-colors flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined" style="font-size:16px;">refresh</span> Regenerate
                    </button>
                    <button class="flex-1 bg-surface-container border border-surface-border text-on-surface text-sm font-medium py-2.5 rounded-xl hover:bg-surface-container-high transition-colors flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined" style="font-size:16px;fill:0;">download</span> Download
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- RIGHT: Live Attendance Feed (2/5) -->
    <div class="lg:col-span-2 space-y-5">

        <!-- Live Counter -->
        <div class="glass-panel rounded-xl p-5">
            <h3 class="font-headline font-semibold text-sm text-on-surface mb-4 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-success-green animate-pulse"></span>
                Live Attendance – Today
            </h3>
            <div class="grid grid-cols-3 gap-3 mb-4">
                <div class="p-3 rounded-xl bg-success-green/10 border border-success-green/20 text-center">
                    <div class="text-2xl font-headline font-bold text-success-green" id="present-count">24</div>
                    <div class="text-[10px] text-success-green mt-0.5">Present</div>
                </div>
                <div class="p-3 rounded-xl bg-danger-red/10 border border-danger-red/20 text-center">
                    <div class="text-2xl font-headline font-bold text-danger-red">8</div>
                    <div class="text-[10px] text-danger-red mt-0.5">Absent</div>
                </div>
                <div class="p-3 rounded-xl bg-warning-amber/10 border border-warning-amber/20 text-center">
                    <div class="text-2xl font-headline font-bold text-warning-amber">3</div>
                    <div class="text-[10px] text-warning-amber mt-0.5">Late</div>
                </div>
            </div>
            <div class="progress-bar mb-1">
                <div class="progress-fill bg-success-green" style="width:68%;"></div>
            </div>
            <div class="text-xs text-on-surface-variant text-center">68% marked – 35 total students</div>
        </div>

        <!-- Recent Scan Feed -->
        <div class="glass-panel rounded-xl overflow-hidden">
            <div class="px-4 py-3.5 border-b border-surface-border bg-surface-card/60">
                <h3 class="font-headline font-semibold text-sm text-on-surface flex items-center gap-2">
                    <span class="material-symbols-outlined text-success-green" style="font-size:16px;">rss_feed</span>
                    Recent Scans
                </h3>
            </div>
            <div id="scan-feed" class="divide-y divide-surface-border max-h-64 overflow-y-auto">
                @php
                $scans = [
                    ['Arjun Jain','2021045','14:05','present'],
                    ['Sarah Menon','2021089','14:06','present'],
                    ['Ravi Kumar','2021034','14:07','late'],
                    ['Priya Nair','2021078','14:08','present'],
                    ['Vikram Rao','2021012','14:09','present'],
                    ['Ananya Patel','2021056','14:10','present'],
                ];
                @endphp
                @foreach($scans as $s)
                <div class="flex items-center gap-3 px-4 py-2.5 hover:bg-surface-container-lowest/40">
                    <div class="w-7 h-7 rounded-full bg-surface-container-high flex items-center justify-center text-xs font-bold text-on-surface-variant shrink-0">{{ substr($s[0],0,2) }}</div>
                    <div class="flex-1 min-w-0">
                        <div class="text-xs font-semibold text-on-surface truncate">{{ $s[0] }}</div>
                        <div class="text-[10px] text-on-surface-variant">{{ $s[1] }}</div>
                    </div>
                    <div class="text-right shrink-0">
                        <div class="text-[10px] font-mono text-on-surface-variant">{{ $s[2] }}</div>
                        <span class="badge {{ $s[3]==='present'?'bg-success-green/10 text-success-green':'bg-warning-amber/10 text-warning-amber' }} text-[9px]">{{ ucfirst($s[3]) }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Manual Mark -->
        <div class="glass-panel rounded-xl p-4">
            <h3 class="font-headline font-semibold text-sm text-on-surface mb-3">Manual Mark Attendance</h3>
            <div class="relative mb-2">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant" style="font-size:16px;">search</span>
                <input type="text" placeholder="Search student name or ID..." class="w-full bg-surface-container border border-surface-border rounded-lg py-2 pl-9 pr-3 text-sm text-on-surface placeholder:text-on-surface-variant focus:outline-none focus:border-primary transition-colors"/>
            </div>
            <a href="{{ route('teacher.attendance.student-report') }}" class="block text-center text-xs text-secondary font-medium hover:underline mt-2">View Full Attendance Report →</a>
        </div>
    </div>
</div>
@endsection

@section('extra-script')
let qrSeconds = 300;
let qrInterval = null;
function resetQRTimer() {
    qrSeconds = 300;
    document.getElementById('qr-expired-overlay').classList.add('hidden');
    if (qrInterval) clearInterval(qrInterval);
    qrInterval = setInterval(() => {
        qrSeconds--;
        const m = Math.floor(qrSeconds/60).toString().padStart(2,'0');
        const s = (qrSeconds%60).toString().padStart(2,'0');
        document.getElementById('qr-timer').textContent = m+':'+s;
        const pct = (qrSeconds/300)*100;
        document.getElementById('timer-ring').setAttribute('stroke-dasharray', pct+' 100');
        document.getElementById('timer-ring').setAttribute('stroke', pct > 50 ? '#22C55E' : pct > 20 ? '#F59E0B' : '#EF4444');
        if (qrSeconds <= 0) {
            clearInterval(qrInterval);
            document.getElementById('qr-expired-overlay').classList.remove('hidden');
        }
    }, 1000);
}
resetQRTimer();
// Simulate scan ticks
let pCount = 24;
setInterval(() => {
    if (pCount < 33) { pCount++; document.getElementById('present-count').textContent = pCount; }
}, 8000);
@endsection
