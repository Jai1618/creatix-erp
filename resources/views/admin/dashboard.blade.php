@extends('admin.layout')
@section('title', 'Dashboard')
@php 
    $activePage = 'dashboard'; 
    $pageTitle  = 'Dashboard'; 
    $adminName  = auth()->user()?->name ?? 'Administrator'; 
    $adminRole  = auth()->user()?->role === 'admin' ? 'Super Admin' : ucfirst(auth()->user()?->role ?? 'Admin'); 
@endphp

@section('content')
{{-- Page Header --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
    <div>
        <h2 class="font-headline text-2xl lg:text-3xl font-bold text-white">Overview Dashboard</h2>
        <p class="text-slate-400 text-sm mt-1 flex items-center gap-2">
            <span class="material-symbols-outlined text-[16px]">calendar_today</span>
            <span id="currentDate">Loading...</span>
            &nbsp;·&nbsp; Real-time institute metrics
        </p>
    </div>
    <div class="flex items-center gap-3">
        <button class="flex items-center gap-2 px-4 py-2 rounded-lg bg-surface1 border border-white/10 text-sm font-semibold hover:bg-white/5 transition-all">
            <span class="material-symbols-outlined text-[16px]">calendar_today</span>Today
        </button>
        <button onclick="document.getElementById('createModal').classList.remove('hidden')"
            class="flex items-center gap-2 px-4 py-2 rounded-lg bg-primary text-white text-sm font-bold shadow-lg shadow-indigo-500/20 hover:scale-[1.02] active:scale-95 transition-all">
            <span class="material-symbols-outlined text-[16px]">add</span>New Enrollment
        </button>
    </div>
</div>

{{-- Stat Grid (Dynamic 8 Cards via SOLID Service) --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6 mb-8">
    @foreach($stats as $card)
    <div class="glass-card rounded-xl p-5 relative overflow-hidden group cursor-default">
        <div class="absolute -right-4 -top-4 w-20 h-20 bg-{{ $card['color'] }}-500/10 rounded-full blur-2xl group-hover:bg-{{ $card['color'] }}-500/20 transition-colors"></div>
        <div class="flex items-start justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-slate-400">{{ $card['label'] }}</p>
                <h3 class="font-headline text-3xl lg:text-4xl font-bold text-white mt-2 mb-2">{{ $card['value'] }}</h3>
                <div class="flex items-center gap-1.5 text-{{ $card['trendColor'] === 'success' ? 'emerald' : ($card['trendColor'] === 'warning' ? 'amber' : 'slate') }}-400">
                    <span class="material-symbols-outlined text-sm">{{ $card['trendIcon'] }}</span>
                    <span class="text-xs font-semibold">{{ $card['sub'] }}</span>
                </div>
            </div>
            <div class="p-2.5 bg-{{ $card['color'] === 'primary' ? 'indigo' : $card['color'] }}-500/10 rounded-xl shrink-0">
                <span class="material-symbols-outlined text-{{ $card['color'] === 'primary' ? 'indigo' : $card['color'] }}-400 text-[22px]">{{ $card['icon'] }}</span>
            </div>
        </div>
        @if($card['label'] === 'Student Attendance')
        <div class="mt-3 w-full bg-white/5 h-1.5 rounded-full">
            <div class="bg-indigo-500 h-full rounded-full transition-all" style="width:{{ str_replace('%', '', $card['value']) }}%"></div>
        </div>
        @endif
    </div>
    @endforeach
</div>

{{-- Charts Row --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    {{-- Student Attendance Chart --}}
    <div class="glass-card rounded-2xl p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h4 class="font-headline text-lg font-bold text-white">Student Attendance</h4>
                <p class="text-xs text-slate-500 mt-0.5">Weekly overview</p>
            </div>
            <select class="bg-surface1 border border-white/10 text-slate-300 text-xs font-semibold rounded-lg px-3 py-1.5 focus:ring-primary/50">
                <option>Last 7 Days</option><option>Last 30 Days</option><option>This Month</option>
            </select>
        </div>
        <div class="h-52 flex items-end justify-between gap-2">
            @foreach($attendanceChart as $bar)
            <div class="flex-1 flex flex-col items-center gap-2 group">
                <div class="w-full rounded-t-md relative transition-all duration-300"
                    style="height:{{ $bar['pct'] }}%; background:{{ $bar['pct'] > 80 ? '#6366F1' : 'rgba(99,102,241,0.2)' }}"
                    @if($bar['pct'] > 0) onmouseenter="this.style.filter='brightness(1.2)'" onmouseleave="this.style.filter=''"@endif>
                    @if($bar['pct'] > 0)
                    <div class="absolute -top-8 left-1/2 -translate-x-1/2 opacity-0 group-hover:opacity-100 transition-opacity bg-primary text-white text-[10px] px-2 py-1 rounded font-bold whitespace-nowrap">{{ $bar['pct'] }}%</div>
                    @endif
                </div>
                <span class="text-[10px] font-semibold text-slate-500">{{ $bar['day'] }}</span>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Staff Attendance Donut --}}
    <div class="glass-card rounded-2xl p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h4 class="font-headline text-lg font-bold text-white">Staff Breakdown</h4>
                <p class="text-xs text-slate-500 mt-0.5">Today's status</p>
            </div>
            <div class="flex items-center gap-3 text-[10px] font-bold uppercase tracking-wider">
                <span class="flex items-center gap-1 text-emerald-400"><span class="w-2 h-2 rounded-full bg-emerald-400"></span>Present</span>
                <span class="flex items-center gap-1 text-amber-400"><span class="w-2 h-2 rounded-full bg-amber-400"></span>Late</span>
                <span class="flex items-center gap-1 text-red-400"><span class="w-2 h-2 rounded-full bg-red-400"></span>Absent</span>
            </div>
        </div>
        <div class="flex items-center gap-8">
            <div class="relative w-40 h-40 shrink-0">
                <svg class="w-full h-full -rotate-90" viewBox="0 0 36 36">
                    <circle cx="18" cy="18" r="15.9155" fill="transparent" stroke="rgba(255,255,255,0.05)" stroke-width="3.5"/>
                    <circle cx="18" cy="18" r="15.9155" fill="transparent" stroke="#10B981" stroke-width="3.5" stroke-dasharray="75 25" stroke-dashoffset="0"/>
                    <circle cx="18" cy="18" r="15.9155" fill="transparent" stroke="#F59E0B" stroke-width="3.5" stroke-dasharray="15 85" stroke-dashoffset="-75"/>
                    <circle cx="18" cy="18" r="15.9155" fill="transparent" stroke="#EF4444" stroke-width="3.5" stroke-dasharray="10 90" stroke-dashoffset="-90"/>
                </svg>
                <div class="absolute inset-0 flex flex-col items-center justify-center">
                    <span class="font-headline text-3xl font-bold text-white">{{ $staffBreakdown['total'] ?? 70 }}</span>
                    <span class="text-[9px] font-bold text-slate-500 uppercase tracking-wider">Total</span>
                </div>
            </div>
            <div class="flex-1 space-y-3">
                @foreach($staffBreakdown['items'] as $item)
                <div>
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-xs text-slate-400 font-medium">{{ $item['label'] }}</span>
                        <span class="text-xs font-bold text-white">{{ $item['val'] }}</span>
                    </div>
                    <div class="w-full bg-white/5 h-1.5 rounded-full">
                        <div class="bg-{{ $item['color'] }}-400 h-full rounded-full" style="width:{{ $item['pct'] }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- Activity & Reports --}}
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">
    {{-- Recent Activities --}}
    <div class="glass-card rounded-2xl p-6 xl:col-span-2">
        <div class="flex items-center justify-between mb-6">
            <h4 class="font-headline text-lg font-bold text-white">Recent Activities</h4>
            <a href="{{ route('admin.audit') }}" class="text-xs font-bold text-primary hover:underline underline-offset-4">View All Logs</a>
        </div>
        <div class="space-y-4">
            @foreach($recentActivities as $act)
            <div class="flex gap-3 items-start group">
                <div class="mt-0.5 w-9 h-9 rounded-full bg-{{ $act['color'] ?? 'indigo' }}-500/15 flex items-center justify-center shrink-0 group-hover:bg-{{ $act['color'] ?? 'indigo' }}-500/25 transition-colors">
                    <span class="material-symbols-outlined text-{{ $act['color'] ?? 'indigo' }}-400 text-[18px]">{{ $act['icon'] ?? 'info' }}</span>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-sm font-bold text-slate-200 truncate">{{ $act['title'] ?? 'System Event' }}</p>
                        <span class="text-[10px] text-slate-600 shrink-0">{{ $act['time'] ?? 'Just now' }}</span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $act['desc'] ?? '' }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Quick Reports + AI Insight --}}
    <div class="glass-card rounded-2xl p-6 flex flex-col">
        <h4 class="font-headline text-lg font-bold text-white mb-5">Quick Reports</h4>
        <div class="space-y-3 flex-1">
            @foreach($quickReports as $rep)
            <button class="w-full flex items-center justify-between p-3 rounded-xl bg-surface2 border border-white/5 hover:border-{{ $rep['color'] }}-500/40 group transition-all">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-{{ $rep['color'] }}-500/10 flex items-center justify-center text-{{ $rep['color'] }}-400 shrink-0">
                        <span class="material-symbols-outlined text-[18px]">{{ $rep['icon'] }}</span>
                    </div>
                    <div class="text-left">
                        <p class="text-sm font-bold text-slate-200">{{ $rep['label'] }}</p>
                        <p class="text-[10px] text-slate-500">{{ $rep['size'] }}</p>
                    </div>
                </div>
                <span class="material-symbols-outlined text-slate-500 group-hover:text-{{ $rep['color'] }}-400 transition-colors">download</span>
            </button>
            @endforeach
        </div>

        {{-- AI Insight Card --}}
        <div class="mt-5 p-4 rounded-xl bg-gradient-to-br from-indigo-600 to-violet-700 relative overflow-hidden">
            <div class="absolute -right-4 -top-4 w-20 h-20 bg-white/10 rounded-full blur-2xl"></div>
            <div class="flex items-center gap-2 mb-2">
                <span class="material-symbols-outlined text-white text-[18px]" style="font-variation-settings:'FILL' 1">auto_awesome</span>
                <h5 class="text-sm font-bold text-white">AI Insight</h5>
            </div>
            <p class="text-xs text-indigo-100 leading-relaxed">{!! $aiInsight !!}</p>
        </div>
    </div>
</div>

{{-- Quick Actions Bar (Fixed Bottom Dock) --}}
<div class="fixed bottom-6 left-1/2 -translate-x-1/2 bg-[#16213E]/90 backdrop-blur-xl border border-white/15 px-4 py-2.5 rounded-full shadow-2xl shadow-black/60 flex items-center gap-2 z-30 transition-all">
    <button onclick="document.getElementById('createModal').classList.remove('hidden')"
        class="flex items-center gap-2 px-4 py-2 rounded-full bg-primary text-white text-xs font-bold hover:bg-indigo-500 hover:scale-105 active:scale-95 transition-all duration-200 shadow-lg shadow-indigo-500/30">
        <span class="material-symbols-outlined text-[16px]">add</span>Add Student
    </button>
    <div class="w-px h-5 bg-white/10 mx-1"></div>
    <button onclick="window.location='{{ route('admin.attendance.student') }}'"
        class="flex items-center gap-2 px-3 py-2 rounded-full hover:bg-white/10 hover:text-white text-slate-300 text-xs font-semibold hover:scale-105 active:scale-95 transition-all duration-200">
        <span class="material-symbols-outlined text-[18px]">qr_code_2</span>
        <span class="hidden sm:inline">QR Code</span>
    </button>
    <button onclick="window.location='{{ route('admin.fees') }}'"
        class="flex items-center gap-2 px-3 py-2 rounded-full hover:bg-white/10 hover:text-white text-slate-300 text-xs font-semibold hover:scale-105 active:scale-95 transition-all duration-200">
        <span class="material-symbols-outlined text-[18px]">account_balance_wallet</span>
        <span class="hidden sm:inline">Collect Fee</span>
    </button>
    <button onclick="window.location='{{ route('admin.crm.leads') }}'"
        class="flex items-center gap-2 px-3 py-2 rounded-full hover:bg-white/10 hover:text-white text-slate-300 text-xs font-semibold hover:scale-105 active:scale-95 transition-all duration-200">
        <span class="material-symbols-outlined text-[18px]">contact_page</span>
        <span class="hidden sm:inline">New Lead</span>
    </button>
</div>

{{-- CREATE ENROLLMENT MODAL --}}
<div id="createModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0" onclick="document.getElementById('createModal').classList.add('hidden')"></div>
    <div class="relative w-full max-w-xl bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
        <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-primary/10 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-primary text-[20px]">person_add</span>
                </div>
                <div>
                    <h3 class="font-headline font-bold text-white text-base">New Student Enrollment</h3>
                    <p class="text-xs text-slate-500">Fill in the details to register a new student</p>
                </div>
            </div>
            <button onclick="document.getElementById('createModal').classList.add('hidden')" class="text-slate-400 hover:text-white hover:bg-white/5 p-1.5 rounded-lg transition-all">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div class="px-6 py-5 space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">First Name *</label>
                    <input type="text" placeholder="Rahul" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50 focus:border-primary/40 transition-all placeholder-slate-600">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Last Name *</label>
                    <input type="text" placeholder="Sharma" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50 focus:border-primary/40 transition-all placeholder-slate-600">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Email *</label>
                <input type="email" placeholder="rahul@example.com" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50 focus:border-primary/40 transition-all placeholder-slate-600">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Phone *</label>
                    <input type="tel" placeholder="+91 9876543210" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50 focus:border-primary/40 transition-all placeholder-slate-600">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Course *</label>
                    <select class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50 transition-all">
                        <option value="">Select Course</option>
                        <option>Full Stack Development</option>
                        <option>Data Science Pro</option>
                        <option>UI/UX Design</option>
                        <option>Cloud Computing</option>
                        <option>Python Programming</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="flex items-center justify-between px-6 py-4 border-t border-white/10">
            <button onclick="document.getElementById('createModal').classList.add('hidden')" class="px-4 py-2 text-sm font-semibold text-slate-400 hover:text-white hover:bg-white/5 rounded-lg transition-all">Cancel</button>
            <div class="flex gap-3">
                <button class="px-4 py-2 text-sm font-semibold border border-primary/30 text-primary rounded-lg hover:bg-primary/10 transition-all">Save Draft</button>
                <button onclick="showToast('Student enrolled successfully!','success'); document.getElementById('createModal').classList.add('hidden')"
                    class="px-5 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all">
                    Enroll Student
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('currentDate').textContent = new Date().toLocaleDateString('en-IN', { weekday:'long', year:'numeric', month:'long', day:'numeric' });
</script>
@endsection