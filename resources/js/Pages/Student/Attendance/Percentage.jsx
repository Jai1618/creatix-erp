import React from 'react';
import StudentLayout from '@/Layouts/StudentLayout';
import { Link } from '@inertiajs/react';

export default function Percentage() {
    const overallPercentage = 92.4;
    const minimumRequired = 75.0;
    const allowedLeavesRemaining = 6;

    const subjects = [
        { code: 'CS-101', name: 'HTML5 & CSS3 Masterclass', percentage: 100, safe: true },
        { code: 'CS-102', name: 'JavaScript ES6 & Async Programming', percentage: 87.5, safe: true },
        { code: 'CS-201', name: 'React.js & State Management', percentage: 81.8, safe: true },
    ];

    return (
        <StudentLayout activePage="attendance.percentage" pageTitle="Attendance Percentage & Eligibility">
            <div className="space-y-8 pb-8 max-w-5xl mx-auto w-full">
                {/* Header */}
                <div className="p-6 sm:p-7 rounded-2xl bg-gradient-to-r from-[#0F172A] via-[#1E293B] to-[#0F172A] border border-slate-700/80 shadow-lg flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <div className="flex items-center gap-2 mb-1">
                            <span className="text-xs font-bold font-mono text-emerald-400">ELIGIBILITY CRITERIA</span>
                            <span className="text-slate-600 text-xs">•</span>
                            <span className="text-slate-300 text-xs">University Guidelines</span>
                        </div>
                        <h2 className="text-2xl sm:text-3xl font-headline font-black text-white tracking-tight">Eligibility & Safe-Zone Radar</h2>
                        <p className="text-slate-300 text-xs sm:text-sm mt-1">Calculations based on 42 total academic lectures held till date.</p>
                    </div>

                    <Link 
                        href="/student/attendance/record" 
                        className="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-bold text-xs border border-slate-700 flex items-center gap-2 transition-all shrink-0"
                    >
                        <span className="material-symbols-outlined text-[18px]">event_note</span>
                        View Detailed Records
                    </Link>
                </div>

                {/* Main Gauge & Calculator Grid */}
                <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    {/* Radial Meter Card */}
                    <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl p-8 shadow-lg text-center flex flex-col items-center justify-center space-y-5">
                        <h3 className="font-headline font-bold text-white text-base">Cumulative Attendance Score</h3>
                        
                        <div className="relative w-48 h-48 flex items-center justify-center">
                            {/* Radial Progress Meter */}
                            <svg className="w-full h-full transform -rotate-90" viewBox="0 0 100 100">
                                <circle
                                    cx="50"
                                    cy="50"
                                    r="40"
                                    stroke="currentColor"
                                    strokeWidth="8"
                                    className="text-slate-800"
                                    fill="transparent"
                                />
                                <circle
                                    cx="50"
                                    cy="50"
                                    r="40"
                                    stroke="currentColor"
                                    strokeWidth="8"
                                    strokeDasharray="251.2"
                                    strokeDashoffset={251.2 - (251.2 * overallPercentage) / 100}
                                    strokeLinecap="round"
                                    className="text-emerald-400 transition-all duration-1000 shadow-lg"
                                    fill="transparent"
                                />
                            </svg>
                            <div className="absolute inset-0 flex flex-col items-center justify-center">
                                <span className="text-4xl font-headline font-black text-white">{overallPercentage}%</span>
                                <span className="text-[10px] text-emerald-400 font-bold uppercase tracking-widest mt-0.5 bg-emerald-500/10 px-2 py-0.5 rounded-full border border-emerald-500/20">Safe Zone</span>
                            </div>
                        </div>

                        <div className="text-xs text-slate-400 leading-relaxed max-w-xs">
                            Required threshold: <strong className="text-slate-200">75.0%</strong>. Your score is currently <strong className="text-emerald-300">+17.4% above</strong> the institutional minimum.
                        </div>
                    </div>

                    {/* Safe-Zone Margin Calculator */}
                    <div className="lg:col-span-2 space-y-6">
                        <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl p-6 sm:p-7 shadow-lg space-y-5">
                            <h3 className="font-headline font-bold text-white text-base flex items-center gap-2">
                                <span className="material-symbols-outlined text-indigo-400">calculate</span>
                                Leave Margin & Safe Limit Analytics
                            </h3>

                            <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div className="p-4 rounded-xl bg-[#1E293B] border border-slate-700">
                                    <div className="text-xs text-slate-400 font-medium uppercase tracking-wider">Permissible Missed Classes</div>
                                    <div className="text-2xl font-headline font-bold text-emerald-400 mt-1">{allowedLeavesRemaining} Sessions</div>
                                    <p className="text-[11px] text-slate-400 mt-1">You can miss up to 6 more classes and still remain above 75%.</p>
                                </div>

                                <div className="p-4 rounded-xl bg-[#1E293B] border border-slate-700">
                                    <div className="text-xs text-slate-400 font-medium uppercase tracking-wider">Exam Hall Ticket Status</div>
                                    <div className="text-2xl font-headline font-bold text-indigo-400 mt-1">Eligible ✓</div>
                                    <p className="text-[11px] text-slate-400 mt-1">No attendance debarment flag registered.</p>
                                </div>
                            </div>

                            {/* Subject Bars */}
                            <div className="space-y-4 pt-2">
                                <div className="text-xs font-bold text-slate-400 uppercase tracking-wider">Subject-Wise Percentage</div>
                                {subjects.map((s, i) => (
                                    <div key={i} className="space-y-1.5">
                                        <div className="flex justify-between text-xs font-medium">
                                            <span className="text-white font-semibold">{s.name} ({s.code})</span>
                                            <span className="text-emerald-400 font-bold">{s.percentage}%</span>
                                        </div>
                                        <div className="h-2 w-full bg-slate-800 rounded-full overflow-hidden">
                                            <div 
                                                className="h-full bg-emerald-400 rounded-full"
                                                style={{ width: `${s.percentage}%` }}
                                            ></div>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>

                        {/* Institutional Rule Alert */}
                        <div className="p-5 rounded-2xl bg-indigo-950/40 border border-indigo-500/30 text-indigo-200 text-xs sm:text-sm flex items-start gap-3.5 shadow-md">
                            <span className="material-symbols-outlined text-indigo-400 text-[22px] shrink-0 mt-0.5">info</span>
                            <div>
                                <span className="font-bold text-white block text-sm">Attendance Policy Note</span>
                                <p className="text-slate-300 text-xs mt-0.5 leading-relaxed">
                                    Students with below 75% attendance are subject to review by the Academic Dean. Medical certificates must be submitted to the Student Affairs desk within 3 days of absence.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </StudentLayout>
    );
}
