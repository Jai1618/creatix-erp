@php $active = 'classes.start'; @endphp
@extends('teacher._layout')

@section('title', 'Start Class')
@section('breadcrumb', 'Start Class')

@section('content')
<div>
    <h1 class="font-headline font-bold text-2xl text-on-surface">Start Class</h1>
    <p class="text-on-surface-variant text-sm mt-0.5">Select a batch and launch your session</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- LEFT: Class Launcher Form -->
    <div class="lg:col-span-2 space-y-5">
        <div class="glass-panel rounded-xl p-6 space-y-5">
            <h2 class="font-headline font-semibold text-base text-on-surface flex items-center gap-2">
                <span class="material-symbols-outlined text-primary" style="font-size:20px;">play_circle</span>
                Configure & Launch Class
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider">Select Batch</label>
                    <select id="sel-batch" class="w-full bg-surface-container border border-surface-border rounded-xl py-2.5 px-4 text-sm text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors appearance-none" onchange="updateBatchInfo()">
                        <option value="">-- Choose Batch --</option>
                        <option value="cs101a">CS-101 (Batch A) – Intro to Programming</option>
                        <option value="cs302b">CS-302 (Batch B) – Data Structures</option>
                        <option value="cs405a">CS-405 (Batch A) – Advanced Algorithms</option>
                        <option value="cs201c">CS-201 (Batch C) – OOP Concepts</option>
                        <option value="cs110d">CS-110 (Batch D) – Discrete Mathematics</option>
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider">Room / Mode</label>
                    <select class="w-full bg-surface-container border border-surface-border rounded-xl py-2.5 px-4 text-sm text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors appearance-none">
                        <option>Lab 3 (Physical)</option>
                        <option>Room 402 (Physical)</option>
                        <option>Room 405 (Physical)</option>
                        <option>Online (Virtual)</option>
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider">Topic / Chapter</label>
                    <input type="text" placeholder="e.g. Chapter 5: Binary Trees" class="w-full bg-surface-container border border-surface-border rounded-xl py-2.5 px-4 text-sm text-on-surface placeholder:text-on-surface-variant focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors"/>
                </div>
                <div class="space-y-1.5">
                    <label class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider">Duration</label>
                    <select class="w-full bg-surface-container border border-surface-border rounded-xl py-2.5 px-4 text-sm text-on-surface focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors appearance-none">
                        <option>60 minutes</option>
                        <option selected>90 minutes</option>
                        <option>120 minutes</option>
                    </select>
                </div>
            </div>

            <div class="space-y-1.5">
                <label class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider">Class Notes / Agenda</label>
                <textarea rows="3" placeholder="Optional: Add today's class agenda or notes..." class="w-full bg-surface-container border border-surface-border rounded-xl py-2.5 px-4 text-sm text-on-surface placeholder:text-on-surface-variant focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors resize-none"></textarea>
            </div>

            <!-- Options -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <label class="flex items-center gap-3 p-3 rounded-xl bg-surface-container border border-surface-border cursor-pointer hover:border-primary/40 transition-colors has-[:checked]:border-primary/60 has-[:checked]:bg-primary/5">
                    <input type="checkbox" checked class="accent-primary"/>
                    <div>
                        <div class="text-xs font-semibold text-on-surface">Auto QR Attendance</div>
                        <div class="text-[10px] text-on-surface-variant">Generate QR on start</div>
                    </div>
                </label>
                <label class="flex items-center gap-3 p-3 rounded-xl bg-surface-container border border-surface-border cursor-pointer hover:border-primary/40 transition-colors has-[:checked]:border-primary/60 has-[:checked]:bg-primary/5">
                    <input type="checkbox" class="accent-primary"/>
                    <div>
                        <div class="text-xs font-semibold text-on-surface">Record Session</div>
                        <div class="text-[10px] text-on-surface-variant">Save class recording</div>
                    </div>
                </label>
                <label class="flex items-center gap-3 p-3 rounded-xl bg-surface-container border border-surface-border cursor-pointer hover:border-primary/40 transition-colors has-[:checked]:border-primary/60 has-[:checked]:bg-primary/5">
                    <input type="checkbox" checked class="accent-primary"/>
                    <div>
                        <div class="text-xs font-semibold text-on-surface">Notify Students</div>
                        <div class="text-[10px] text-on-surface-variant">Send push notification</div>
                    </div>
                </label>
            </div>

            <button onclick="startClassAction()" class="w-full bg-primary text-on-primary font-headline font-bold text-base py-3.5 rounded-xl hover:bg-primary-container transition-all hover:scale-[0.99] active:scale-[0.97] flex items-center justify-center gap-2.5 shadow-lg shadow-primary/20">
                <span class="material-symbols-outlined" style="font-size:22px;">play_circle</span>
                Start Class Now
            </button>
        </div>
    </div>

    <!-- RIGHT: Batch Preview + Today's Schedule -->
    <div class="space-y-5">
        <!-- Batch Info Card -->
        <div id="batch-info" class="glass-panel rounded-xl p-5 space-y-3 border-primary/30">
            <h3 class="font-headline font-semibold text-sm text-on-surface">Batch Details</h3>
            <div class="flex items-center gap-3 p-3 rounded-xl bg-surface-container">
                <div class="p-2.5 rounded-xl bg-primary/15">
                    <span class="material-symbols-outlined text-primary" style="font-size:24px;">groups</span>
                </div>
                <div>
                    <div class="text-sm font-semibold text-on-surface" id="batch-title">Select a batch</div>
                    <div class="text-xs text-on-surface-variant" id="batch-sub">to see details</div>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-2" id="batch-stats">
                <div class="p-2.5 rounded-xl bg-surface-container text-center"><div class="text-lg font-bold text-secondary">—</div><div class="text-[10px] text-on-surface-variant">Students</div></div>
                <div class="p-2.5 rounded-xl bg-surface-container text-center"><div class="text-lg font-bold text-success-green">—%</div><div class="text-[10px] text-on-surface-variant">Attendance</div></div>
            </div>
        </div>

        <!-- Today's Schedule Summary -->
        <div class="glass-panel rounded-xl p-5">
            <h3 class="font-headline font-semibold text-sm text-on-surface mb-3 flex items-center gap-2">
                <span class="material-symbols-outlined text-secondary" style="font-size:16px;">today</span> Today's Remaining
            </h3>
            <div class="space-y-2">
                <div class="flex items-center gap-3 p-2.5 rounded-lg bg-surface-container border border-warning-amber/20">
                    <div class="w-2 h-2 rounded-full bg-warning-amber shrink-0"></div>
                    <div class="flex-1 min-w-0">
                        <div class="text-xs font-semibold text-on-surface">CS-405 (Batch A)</div>
                        <div class="text-[10px] text-on-surface-variant">14:00–15:30 · Room 405</div>
                    </div>
                    <span class="badge bg-warning-amber/10 text-warning-amber text-[10px]">Next</span>
                </div>
                <div class="flex items-center gap-3 p-2.5 rounded-lg bg-surface-container">
                    <div class="w-2 h-2 rounded-full bg-surface-bright shrink-0"></div>
                    <div class="flex-1 min-w-0">
                        <div class="text-xs font-semibold text-on-surface">CS-201 (Batch C)</div>
                        <div class="text-[10px] text-on-surface-variant">16:00–17:00 · Lab 1</div>
                    </div>
                    <span class="badge bg-surface-container-high text-on-surface-variant text-[10px]">Sched.</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Start Class Success Modal -->
<div id="start-modal" class="fixed inset-0 z-[200] items-center justify-center p-4 hidden">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="hideStartModal()"></div>
    <div class="glass-panel rounded-2xl w-full max-w-md z-10 p-8 text-center relative">
        <div class="w-16 h-16 rounded-full bg-success-green/15 flex items-center justify-center mx-auto mb-4">
            <span class="material-symbols-outlined text-success-green" style="font-size:36px;">check_circle</span>
        </div>
        <h3 class="font-headline font-bold text-xl text-on-surface mb-2">Class Started!</h3>
        <p class="text-on-surface-variant text-sm mb-6">Your class session has been launched. QR attendance is now active and students have been notified.</p>
        <div class="flex gap-3">
            <a href="{{ route('teacher.attendance.student') }}" class="flex-1 bg-primary text-on-primary text-sm font-semibold py-2.5 rounded-xl hover:bg-primary-container transition-colors flex items-center justify-center gap-2">
                <span class="material-symbols-outlined" style="font-size:16px;">qr_code_2</span> View QR
            </a>
            <button onclick="hideStartModal()" class="flex-1 bg-surface-container border border-surface-border text-on-surface text-sm font-medium py-2.5 rounded-xl hover:bg-surface-container-high transition-colors">Close</button>
        </div>
    </div>
</div>
@endsection

@section('extra-script')
const batchData = {
    'cs101a': { title: 'CS-101 (Batch A)', sub: 'Intro to Programming', students: 42, att: 89 },
    'cs302b': { title: 'CS-302 (Batch B)', sub: 'Data Structures', students: 38, att: 82 },
    'cs405a': { title: 'CS-405 (Batch A)', sub: 'Advanced Algorithms', students: 35, att: 91 },
    'cs201c': { title: 'CS-201 (Batch C)', sub: 'OOP Concepts', students: 40, att: 85 },
    'cs110d': { title: 'CS-110 (Batch D)', sub: 'Discrete Mathematics', students: 45, att: 78 },
};
function updateBatchInfo() {
    const val = document.getElementById('sel-batch').value;
    if (!val || !batchData[val]) return;
    const d = batchData[val];
    document.getElementById('batch-title').textContent = d.title;
    document.getElementById('batch-sub').textContent = d.sub;
    document.getElementById('batch-stats').innerHTML = `<div class="p-2.5 rounded-xl bg-surface-container text-center"><div class="text-lg font-bold text-secondary">${d.students}</div><div class="text-[10px] text-on-surface-variant">Students</div></div><div class="p-2.5 rounded-xl bg-surface-container text-center"><div class="text-lg font-bold text-success-green">${d.att}%</div><div class="text-[10px] text-on-surface-variant">Attendance</div></div>`;
}
function startClassAction() {
    document.getElementById('start-modal').classList.remove('hidden');
    document.getElementById('start-modal').classList.add('flex');
}
function hideStartModal() {
    document.getElementById('start-modal').classList.add('hidden');
    document.getElementById('start-modal').classList.remove('flex');
}
@endsection
