@extends('admin.layout')
@section('title', 'Reports & Analytics')
@php $activePage = 'reports'; $pageTitle = 'Reports & Analytics'; @endphp
@section('content')
<div x-data="{ reportTab: 'revenue' }" class="flex flex-col lg:flex-row gap-6 items-start">
    <!-- LEFT INNER COLUMN: Categories Navigation -->
    <div class="w-full lg:w-64 shrink-0 glass-card rounded-xl p-4 sticky top-24 z-10">
        <h3 class="text-xs uppercase tracking-wider text-slate-500 font-bold mb-3 px-2">Report Categories</h3>
        <nav class="space-y-1">
            <button @click="reportTab = 'revenue'" :class="reportTab === 'revenue' ? 'bg-primary/10 text-primary border border-primary/20 shadow-[0_0_10px_rgba(99,102,241,0.1)]' : 'text-slate-400 hover:text-white hover:bg-white/5'" class="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-left text-sm font-semibold transition-all">
                <span class="material-symbols-outlined text-[18px]">bar_chart</span>Revenue
            </button>
            <button @click="reportTab = 'attendance'" :class="reportTab === 'attendance' ? 'bg-primary/10 text-primary border border-primary/20 shadow-[0_0_10px_rgba(99,102,241,0.1)]' : 'text-slate-400 hover:text-white hover:bg-white/5'" class="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-left text-sm font-semibold transition-all">
                <span class="material-symbols-outlined text-[18px]">how_to_reg</span>Attendance
            </button>
            <button @click="reportTab = 'student'" :class="reportTab === 'student' ? 'bg-primary/10 text-primary border border-primary/20 shadow-[0_0_10px_rgba(99,102,241,0.1)]' : 'text-slate-400 hover:text-white hover:bg-white/5'" class="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-left text-sm font-semibold transition-all">
                <span class="material-symbols-outlined text-[18px]">group</span>Student
            </button>
            <button @click="reportTab = 'teacher'" :class="reportTab === 'teacher' ? 'bg-primary/10 text-primary border border-primary/20 shadow-[0_0_10px_rgba(99,102,241,0.1)]' : 'text-slate-400 hover:text-white hover:bg-white/5'" class="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-left text-sm font-semibold transition-all">
                <span class="material-symbols-outlined text-[18px]">badge</span>Teacher &amp; Staff
            </button>
        </nav>
        <div class="mt-6 pt-4 border-t border-white/10">
            <button @click="showToast('Loading AI Automated Report Insights...','info')" class="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-secondary hover:bg-secondary/10 font-bold text-sm transition-colors text-left">
                <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">stars</span>AI Automated Insights
            </button>
        </div>
    </div>

    <!-- RIGHT MAIN COLUMN: Report Content -->
    <div class="flex-1 w-full space-y-6">
        <!-- Header row -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h3 class="font-headline text-lg font-bold text-white">Platform Performance Reports</h3>
                <p class="text-xs text-slate-400 mt-0.5">Automated analytics reports and dynamic metrics</p>
            </div>
            <div class="flex items-center gap-2">
                <button onclick="showToast('Exporting reports to excel...','info')" class="flex items-center gap-1.5 px-3 py-1.5 bg-surface1 border border-white/10 text-white text-xs font-semibold rounded-lg hover:bg-white/5 transition-all">
                    <span class="material-symbols-outlined text-[16px]">download</span>Export Data
                </button>
            </div>
        </div>

        <!-- REVENUE VIEW -->
        <div x-show="reportTab === 'revenue'" class="space-y-6">
            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                <div class="glass-card rounded-xl p-5 xl:col-span-2">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h4 class="font-headline text-base font-bold text-white">Monthly Revenue Trend</h4>
                            <p class="text-slate-400 text-xs mt-1">Total revenue collected over time</p>
                        </div>
                    </div>
                    <div class="h-48 w-full relative flex items-end">
                        <div class="absolute inset-0 bg-gradient-to-b from-primary/10 to-transparent opacity-50 rounded-b-lg"></div>
                        <svg class="w-full h-full absolute inset-0 text-primary" preserveAspectRatio="none" viewBox="0 0 100 100">
                            <path d="M0,80 Q10,70 20,75 T40,60 T60,40 T80,30 T100,10 L100,100 L0,100 Z" fill="currentColor" fill-opacity="0.05"></path>
                            <path d="M0,80 Q10,70 20,75 T40,60 T60,40 T80,30 T100,10" fill="none" stroke="currentColor" stroke-width="2"></path>
                        </svg>
                        <div class="absolute bottom-0 w-full flex justify-between text-[10px] text-slate-500 font-bold pt-2 px-1 border-t border-white/5">
                            <span>Jan</span><span>Feb</span><span>Mar</span><span>Apr</span><span>May</span><span>Jun</span><span>Jul</span>
                        </div>
                    </div>
                </div>
                <div class="glass-card rounded-xl p-5 relative overflow-hidden flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-2 mb-4">
                            <span class="material-symbols-outlined text-secondary" style="font-variation-settings: 'FILL' 1;">auto_awesome</span>
                            <h4 class="font-headline text-base font-bold text-white">AI Performance Insights</h4>
                        </div>
                        <ul class="space-y-3">
                            <li class="flex items-start gap-2.5">
                                <div class="w-1.5 h-1.5 rounded-full bg-red-400 mt-2 shrink-0 shadow-[0_0_8px_rgba(248,113,113,0.5)]"></div>
                                <p class="text-xs text-slate-300"><strong class="text-white">3 students</strong> at high risk of dropout based on recent attendance patterns.</p>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <div class="w-1.5 h-1.5 rounded-full bg-amber-400 mt-2 shrink-0 shadow-[0_0_8px_rgba(251,191,36,0.5)]"></div>
                                <p class="text-xs text-slate-300">Batch B attendance dropped <strong class="text-amber-400">12%</strong> compared to last month.</p>
                            </li>
                        </ul>
                    </div>
                    <button onclick="showToast('Generating new custom AI predictions...','info')" class="mt-4 w-full py-1.5 bg-secondary/15 border border-secondary/35 text-secondary text-xs font-bold rounded-lg hover:bg-secondary/25 transition-all">Generate Custom Prediction</button>
                </div>
            </div>
        </div>

        <!-- ATTENDANCE VIEW -->
        <div x-show="reportTab === 'attendance'" class="space-y-6" x-cloak>
            <div class="glass-card rounded-xl p-5">
                <h4 class="font-headline text-base font-bold text-white mb-2">Average Attendance Statistics</h4>
                <p class="text-slate-400 text-xs mb-4">Monthly comparison of student vs teacher attendance rates</p>
                <div class="space-y-3">
                    <div>
                        <div class="flex justify-between text-xs font-bold text-slate-300 mb-1"><span>Students Average Attendance</span><span>87%</span></div>
                        <div class="w-full bg-white/5 h-2 rounded-full"><div class="bg-indigo-500 h-full rounded-full" style="width:87%"></div></div>
                    </div>
                    <div>
                        <div class="flex justify-between text-xs font-bold text-slate-300 mb-1"><span>Teachers Average Attendance</span><span>94%</span></div>
                        <div class="w-full bg-white/5 h-2 rounded-full"><div class="bg-emerald-500 h-full rounded-full" style="width:94%"></div></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- STUDENT VIEW -->
        <div x-show="reportTab === 'student'" class="space-y-6" x-cloak>
            <div class="glass-card rounded-xl p-5">
                <h4 class="font-headline text-base font-bold text-white mb-2">Student Demographics</h4>
                <p class="text-slate-400 text-xs mb-4">Breakdown of student registrations per course stream</p>
                <div class="grid grid-cols-2 gap-4 text-xs">
                    <div class="p-3 bg-surface1 border border-white/5 rounded-lg flex justify-between">
                        <span class="text-slate-400 font-semibold">Web Development:</span>
                        <span class="text-white font-bold">1,240 Students</span>
                    </div>
                    <div class="p-3 bg-surface1 border border-white/5 rounded-lg flex justify-between">
                        <span class="text-slate-400 font-semibold">UI/UX Design:</span>
                        <span class="text-white font-bold">820 Students</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- TEACHER VIEW -->
        <div x-show="reportTab === 'teacher'" class="space-y-6" x-cloak>
            <div class="glass-card rounded-xl p-5">
                <h4 class="font-headline text-base font-bold text-white mb-2">Teacher &amp; Staff Ratings</h4>
                <p class="text-slate-400 text-xs mb-4">Overview of student feedback and performance reviews</p>
                <div class="p-3 bg-surface1 border border-white/5 rounded-lg flex justify-between text-xs">
                    <span class="text-slate-400 font-semibold">Average Teacher Feedback Score:</span>
                    <span class="text-emerald-400 font-bold">4.8 / 5.0 (Excellent)</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
