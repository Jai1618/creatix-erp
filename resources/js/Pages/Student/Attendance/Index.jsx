import React from 'react';
import StudentLayout from '@/Layouts/StudentLayout';
import { Link } from '@inertiajs/react';

const subjects = [
    {
        name: 'HTML5 & CSS3 Masterclass',
        code: 'CS-101',
        faculty: 'Dr. Priya Sharma',
        attended: 15,
        total: 15,
        percentage: 100,
        status: 'Safe',
        statusColor: 'emerald'
    },
    {
        name: 'JavaScript ES6+ & Asynchronous Programming',
        code: 'CS-102',
        faculty: 'Er. Sandeep Verma',
        attended: 14,
        total: 16,
        percentage: 87.5,
        status: 'Safe',
        statusColor: 'emerald'
    },
    {
        name: 'React.js & State Management (Redux/Zustand)',
        code: 'CS-201',
        faculty: 'Dr. Priya Sharma',
        attended: 9,
        total: 11,
        percentage: 81.8,
        status: 'Safe',
        statusColor: 'emerald'
    },
    {
        name: 'Node.js, Express & REST API Architecture',
        code: 'CS-202',
        faculty: 'Prof. Anil Gupta',
        attended: 0,
        total: 0,
        percentage: 100,
        status: 'Upcoming',
        statusColor: 'indigo'
    },
];

export default function AttendanceIndex() {
    return (
        <StudentLayout activePage="attendance" pageTitle="Attendance Overview">
            <div className="space-y-8 pb-8 max-w-6xl mx-auto w-full">
                {/* Header Banner */}
                <div className="p-6 sm:p-7 rounded-2xl bg-gradient-to-r from-[#0F172A] via-[#1E293B] to-[#0F172A] border border-slate-700/80 shadow-lg flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div>
                        <div className="flex items-center gap-2 mb-1.5">
                            <span className="text-emerald-400 text-xs font-bold uppercase tracking-wider flex items-center gap-1">
                                <span className="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                Attendance Status: Excellent (92.4%)
                            </span>
                        </div>
                        <h2 className="text-2xl sm:text-3xl font-headline font-black text-white tracking-tight">Academic Attendance Records</h2>
                        <p className="text-slate-300 text-xs sm:text-sm mt-1">
                            Semester 3 · Minimum 75% attendance threshold strictly enforced for end-semester exams.
                        </p>
                    </div>

                    <div className="flex flex-wrap items-center gap-3 shrink-0">
                        <Link 
                            href="/student/attendance/record" 
                            className="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold shadow-lg shadow-indigo-600/30 transition-all"
                        >
                            <span className="material-symbols-outlined text-[18px]">event_note</span>
                            View Daily Log
                        </Link>
                        <Link 
                            href="/student/attendance/percentage" 
                            className="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 hover:text-white border border-slate-700 text-xs font-bold transition-all"
                        >
                            <span className="material-symbols-outlined text-[18px]">donut_large</span>
                            Safe-Zone Calculator
                        </Link>
                    </div>
                </div>

                {/* 4 Stats Cards */}
                <div className="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                    <div className="p-5 rounded-2xl bg-[#0F172A] border border-slate-700/80 shadow-lg">
                        <div className="flex items-center justify-between mb-3">
                            <span className="text-xs uppercase font-bold text-slate-400">Total Lectures</span>
                            <span className="material-symbols-outlined text-indigo-400 bg-indigo-500/15 border border-indigo-500/30 p-1.5 rounded-lg text-[18px]">calendar_today</span>
                        </div>
                        <div className="text-3xl font-headline font-bold text-white">42</div>
                        <div className="text-xs text-slate-400 mt-1 font-medium">Conducted so far</div>
                    </div>

                    <div className="p-5 rounded-2xl bg-[#0F172A] border border-slate-700/80 shadow-lg">
                        <div className="flex items-center justify-between mb-3">
                            <span className="text-xs uppercase font-bold text-slate-400">Attended</span>
                            <span className="material-symbols-outlined text-emerald-400 bg-emerald-500/15 border border-emerald-500/30 p-1.5 rounded-lg text-[18px]">check_circle</span>
                        </div>
                        <div className="text-3xl font-headline font-bold text-emerald-400">38</div>
                        <div className="text-xs text-emerald-400/80 mt-1 font-semibold">90.5% Present Rate</div>
                    </div>

                    <div className="p-5 rounded-2xl bg-[#0F172A] border border-slate-700/80 shadow-lg">
                        <div className="flex items-center justify-between mb-3">
                            <span className="text-xs uppercase font-bold text-slate-400">Missed / Absent</span>
                            <span className="material-symbols-outlined text-rose-400 bg-rose-500/15 border border-rose-500/30 p-1.5 rounded-lg text-[18px]">cancel</span>
                        </div>
                        <div className="text-3xl font-headline font-bold text-rose-400">3</div>
                        <div className="text-xs text-slate-400 mt-1 font-medium">1 excused leave</div>
                    </div>

                    <div className="p-5 rounded-2xl bg-[#0F172A] border border-slate-700/80 shadow-lg">
                        <div className="flex items-center justify-between mb-3">
                            <span className="text-xs uppercase font-bold text-slate-400">Late Punches</span>
                            <span className="material-symbols-outlined text-amber-400 bg-amber-500/15 border border-amber-500/30 p-1.5 rounded-lg text-[18px]">schedule</span>
                        </div>
                        <div className="text-3xl font-headline font-bold text-amber-400">1</div>
                        <div className="text-xs text-slate-400 mt-1 font-medium">Marked present with remark</div>
                    </div>
                </div>

                {/* Subject-Wise Attendance Breakdown */}
                <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl overflow-hidden shadow-lg">
                    <div className="px-6 py-4 border-b border-slate-800 flex justify-between items-center bg-slate-900/50">
                        <div className="flex items-center gap-2">
                            <span className="material-symbols-outlined text-indigo-400">subject</span>
                            <h3 className="font-headline font-bold text-white text-base">Course & Subject-wise Breakdown</h3>
                        </div>
                        <span className="text-xs text-slate-400 font-mono">Passing Threshold: 75%</span>
                    </div>

                    <div className="divide-y divide-slate-800">
                        {subjects.map((s, i) => (
                            <div key={i} className="p-6 space-y-3 hover:bg-slate-800/30 transition-colors">
                                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                    <div>
                                        <div className="flex items-center gap-2">
                                            <span className="text-xs font-mono font-bold text-indigo-400 bg-indigo-500/10 px-2 py-0.5 rounded border border-indigo-500/20">{s.code}</span>
                                            <h4 className="font-bold text-white text-base">{s.name}</h4>
                                        </div>
                                        <p className="text-xs text-slate-400 mt-1">Instructor: <span className="text-slate-300 font-medium">{s.faculty}</span></p>
                                    </div>
                                    <div className="flex items-center gap-4">
                                        <div className="text-right">
                                            <div className="text-lg font-headline font-bold text-emerald-400">{s.percentage}%</div>
                                            <div className="text-xs text-slate-400 font-mono">{s.attended} / {s.total} Classes</div>
                                        </div>
                                        <span className={`px-3 py-1 rounded-full text-xs font-bold border ${
                                            s.status === 'Safe' 
                                                ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/30' 
                                                : 'bg-indigo-500/10 text-indigo-400 border-indigo-500/30'
                                        }`}>
                                            {s.status}
                                        </span>
                                    </div>
                                </div>

                                <div className="h-2 w-full bg-slate-800 rounded-full overflow-hidden relative">
                                    <div 
                                        className="h-full bg-gradient-to-r from-indigo-500 to-emerald-400 rounded-full transition-all duration-500 shadow-[0_0_8px_rgba(52,211,153,0.6)]"
                                        style={{ width: `${s.percentage}%` }}
                                    ></div>
                                </div>
                            </div>
                        ))}
                    </div>
                </div>

                {/* Attendance Advice Box */}
                <div className="p-5 rounded-2xl bg-emerald-950/40 border border-emerald-500/30 text-emerald-200 text-xs sm:text-sm flex items-start gap-3.5 shadow-md">
                    <span className="material-symbols-outlined text-emerald-400 text-[22px] shrink-0 mt-0.5">verified_user</span>
                    <div>
                        <span className="font-bold text-emerald-300 block text-sm">Exam Eligibility Status: Approved</span>
                        <p className="text-slate-300 text-xs mt-0.5 leading-relaxed">
                            Your cumulative attendance is <strong className="text-white">92.4%</strong>, which exceeds the mandatory institutional requirement of 75%. You are fully eligible for practical and term-end evaluations.
                        </p>
                    </div>
                </div>
            </div>
        </StudentLayout>
    );
}
