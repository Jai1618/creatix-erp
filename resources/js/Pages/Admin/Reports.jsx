import React, { useState } from 'react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Reports({ quickReports = [], overview = {} }) {
    const [reportTab, setReportTab] = useState('revenue');

    return (
        <AdminLayout activePage="reports" pageTitle="Reports & Analytics">
            <div className="flex flex-col lg:flex-row gap-6 items-start">
                {/* LEFT INNER COLUMN: Categories Navigation */}
                <div className="w-full lg:w-64 shrink-0 glass-card rounded-xl p-4 sticky top-24 z-10">
                    <h3 className="text-xs uppercase tracking-wider text-slate-500 font-bold mb-3 px-2">Report Categories</h3>
                    <nav className="space-y-1">
                        {[
                            ['revenue', 'bar_chart', 'Revenue'],
                            ['attendance', 'how_to_reg', 'Attendance'],
                            ['student', 'group', 'Student'],
                            ['teacher', 'badge', 'Teacher & Staff'],
                        ].map(([tabKey, icon, label]) => (
                            <button
                                key={tabKey}
                                onClick={() => setReportTab(tabKey)}
                                className={`w-full flex items-center gap-3 px-3 py-2 rounded-lg text-left text-sm font-semibold transition-all ${
                                    reportTab === tabKey
                                        ? 'bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 shadow-[0_0_10px_rgba(99,102,241,0.1)]'
                                        : 'text-slate-400 hover:text-white hover:bg-white/5'
                                }`}
                            >
                                <span className="material-symbols-outlined text-[18px]">{icon}</span>
                                {label}
                            </button>
                        ))}
                    </nav>
                    <div className="mt-6 pt-4 border-t border-white/10">
                        <button className="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-purple-400 hover:bg-purple-500/10 font-bold text-sm transition-colors text-left">
                            <span className="material-symbols-outlined text-[18px]" style={{ fontVariationSettings: "'FILL' 1" }}>stars</span>
                            AI Automated Insights
                        </button>
                    </div>
                </div>

                {/* RIGHT MAIN COLUMN: Report Content */}
                <div className="flex-1 w-full space-y-6">
                    {/* Header row */}
                    <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <h3 className="font-headline text-lg font-bold text-white">Platform Performance Reports</h3>
                            <p className="text-xs text-slate-400 mt-0.5">Automated analytics reports and dynamic metrics</p>
                        </div>
                        <div className="flex items-center gap-2">
                            <button className="flex items-center gap-1.5 px-3 py-1.5 bg-[#1A1A2E] border border-white/10 text-white text-xs font-semibold rounded-lg hover:bg-white/5 transition-all">
                                <span className="material-symbols-outlined text-[16px]">download</span>Export Data
                            </button>
                        </div>
                    </div>

                    {/* REVENUE VIEW */}
                    {reportTab === 'revenue' && (
                        <div className="space-y-6">
                            <div className="grid grid-cols-1 xl:grid-cols-3 gap-6">
                                <div className="glass-card rounded-xl p-5 xl:col-span-2">
                                    <div className="flex justify-between items-start mb-4">
                                        <div>
                                            <h4 className="font-headline text-base font-bold text-white">Monthly Revenue Trend</h4>
                                            <p className="text-slate-400 text-xs mt-1">Total revenue collected over time</p>
                                        </div>
                                    </div>
                                    <div className="h-48 w-full relative flex items-end">
                                        <div className="absolute inset-0 bg-gradient-to-b from-indigo-500/10 to-transparent opacity-50 rounded-b-lg"></div>
                                        <svg className="w-full h-full absolute inset-0 text-indigo-500" preserveAspectRatio="none" viewBox="0 0 100 100">
                                            <path d="M0,80 Q10,70 20,75 T40,60 T60,40 T80,30 T100,10 L100,100 L0,100 Z" fill="currentColor" fillOpacity="0.05"></path>
                                            <path d="M0,80 Q10,70 20,75 T40,60 T60,40 T80,30 T100,10" fill="none" stroke="currentColor" strokeWidth="2"></path>
                                        </svg>
                                        <div className="absolute bottom-0 w-full flex justify-between text-[10px] text-slate-500 font-bold pt-2 px-1 border-t border-white/5">
                                            <span>Jan</span><span>Feb</span><span>Mar</span><span>Apr</span><span>May</span><span>Jun</span><span>Jul</span>
                                        </div>
                                    </div>
                                </div>
                                <div className="glass-card rounded-xl p-5 relative overflow-hidden flex flex-col justify-between">
                                    <div>
                                        <div className="flex items-center gap-2 mb-4">
                                            <span className="material-symbols-outlined text-purple-400" style={{ fontVariationSettings: "'FILL' 1" }}>auto_awesome</span>
                                            <h4 className="font-headline text-base font-bold text-white">AI Performance Insights</h4>
                                        </div>
                                        <ul className="space-y-3">
                                            <li className="flex items-start gap-2.5">
                                                <div className="w-1.5 h-1.5 rounded-full bg-red-400 mt-2 shrink-0 shadow-[0_0_8px_rgba(248,113,113,0.5)]"></div>
                                                <p className="text-xs text-slate-300"><strong className="text-white">3 students</strong> at high risk of dropout based on recent attendance patterns.</p>
                                            </li>
                                            <li className="flex items-start gap-2.5">
                                                <div className="w-1.5 h-1.5 rounded-full bg-amber-400 mt-2 shrink-0 shadow-[0_0_8px_rgba(251,191,36,0.5)]"></div>
                                                <p className="text-xs text-slate-300">Batch B attendance dropped <strong className="text-amber-400">12%</strong> compared to last month.</p>
                                            </li>
                                        </ul>
                                    </div>
                                    <button className="mt-4 w-full py-1.5 bg-purple-500/15 border border-purple-500/35 text-purple-400 text-xs font-bold rounded-lg hover:bg-purple-500/25 transition-all">
                                        Generate Custom Prediction
                                    </button>
                                </div>
                            </div>
                        </div>
                    )}

                    {/* ATTENDANCE VIEW */}
                    {reportTab === 'attendance' && (
                        <div className="space-y-6">
                            <div className="glass-card rounded-xl p-5">
                                <h4 className="font-headline text-base font-bold text-white mb-2">Average Attendance Statistics</h4>
                                <p className="text-slate-400 text-xs mb-4">Monthly comparison of student vs teacher attendance rates</p>
                                <div className="space-y-3">
                                    <div>
                                        <div className="flex justify-between text-xs font-bold text-slate-300 mb-1"><span>Students Average Attendance</span><span>87%</span></div>
                                        <div className="w-full bg-white/5 h-2 rounded-full"><div className="bg-indigo-500 h-full rounded-full" style={{ width: '87%' }}></div></div>
                                    </div>
                                    <div>
                                        <div className="flex justify-between text-xs font-bold text-slate-300 mb-1"><span>Teachers Average Attendance</span><span>94%</span></div>
                                        <div className="w-full bg-white/5 h-2 rounded-full"><div className="bg-emerald-500 h-full rounded-full" style={{ width: '94%' }}></div></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    )}

                    {/* STUDENT VIEW */}
                    {reportTab === 'student' && (
                        <div className="space-y-6">
                            <div className="glass-card rounded-xl p-5">
                                <h4 className="font-headline text-base font-bold text-white mb-2">Student Demographics</h4>
                                <p className="text-slate-400 text-xs mb-4">Breakdown of student registrations per course stream</p>
                                <div className="grid grid-cols-2 gap-4 text-xs">
                                    <div className="p-3 bg-[#1A1A2E] border border-white/5 rounded-lg flex justify-between">
                                        <span className="text-slate-400 font-semibold">Web Development:</span>
                                        <span className="text-white font-bold">1,240 Students</span>
                                    </div>
                                    <div className="p-3 bg-[#1A1A2E] border border-white/5 rounded-lg flex justify-between">
                                        <span className="text-slate-400 font-semibold">UI/UX Design:</span>
                                        <span className="text-white font-bold">820 Students</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    )}

                    {/* TEACHER VIEW */}
                    {reportTab === 'teacher' && (
                        <div className="space-y-6">
                            <div className="glass-card rounded-xl p-5">
                                <h4 className="font-headline text-base font-bold text-white mb-2">Teacher &amp; Staff Ratings</h4>
                                <p className="text-slate-400 text-xs mb-4">Overview of student feedback and performance reviews</p>
                                <div className="p-3 bg-[#1A1A2E] border border-white/5 rounded-lg flex justify-between text-xs">
                                    <span className="text-slate-400 font-semibold">Average Teacher Feedback Score:</span>
                                    <span className="text-emerald-400 font-bold">4.8 / 5.0 (Excellent)</span>
                                </div>
                            </div>
                        </div>
                    )}
                </div>
            </div>
        </AdminLayout>
    );
}
