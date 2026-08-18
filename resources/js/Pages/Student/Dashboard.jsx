import React from 'react';
import StudentLayout from '@/Layouts/StudentLayout';
import { Link } from '@inertiajs/react';

export default function Dashboard() {
    return (
        <StudentLayout activePage="dashboard" pageTitle="Student Dashboard">
            <div className="max-w-7xl mx-auto space-y-6">
                {/* Hero */}
                <div className="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                    <div>
                        <h1 className="font-headline font-bold text-2xl md:text-3xl text-white">Welcome back, Aryan! 👋</h1>
                        <p className="text-slate-400 text-sm mt-0.5">Enrollment: EN2024001 · Full Stack Web Development</p>
                    </div>
                    <div className="flex items-center gap-2">
                        <span className="px-3 py-1 rounded-full text-xs font-bold bg-indigo-500/10 text-indigo-400 border border-indigo-500/20">Sem 3 · Active</span>
                    </div>
                </div>

                {/* KPI Cards */}
                <div className="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    {[
                        { label: 'Attendance', val: '92%', icon: 'how_to_reg', color: 'emerald', sub: '38 of 42 classes' },
                        { label: 'Course Progress', val: '72%', icon: 'trending_up', color: 'indigo', sub: '8 of 12 modules' },
                        { label: 'Pending Assignments', val: '2', icon: 'assignment', color: 'amber', sub: 'Due in 2 days' },
                        { label: 'Fee Status', val: 'Paid', icon: 'payments', color: 'cyan', sub: 'Next due: Aug 15' },
                    ].map((s, i) => (
                        <div key={i} className="glass-card rounded-xl p-4">
                            <div className="flex items-center justify-between mb-2">
                                <span className="material-symbols-outlined text-xl" style={{ color: `var(--tw-text-opacity)` }}>{s.icon}</span>
                                <span className="text-[10px] text-slate-500 font-bold">{s.sub}</span>
                            </div>
                            <div className="text-3xl font-headline font-bold text-white">{s.val}</div>
                            <div className="text-xs text-slate-400 mt-1 font-medium">{s.label}</div>
                        </div>
                    ))}
                </div>

                {/* Today's Schedule + Announcements */}
                <div className="grid grid-cols-1 xl:grid-cols-5 gap-6">
                    <div className="xl:col-span-3 glass-card rounded-xl overflow-hidden">
                        <div className="px-5 py-4 border-b border-white/10 bg-[#1A1A2E]/50 flex justify-between items-center">
                            <h3 className="font-headline font-bold text-white text-sm">Today's Schedule</h3>
                            <Link href="/student/classes/today" className="text-xs text-indigo-400 font-bold hover:underline">View All</Link>
                        </div>
                        <div className="divide-y divide-white/5">
                            {[
                                { time: '09:00 AM', title: 'HTML & CSS Fundamentals', teacher: 'Dr. Priya Sharma', room: 'Lab A', status: 'Completed' },
                                { time: '02:00 PM', title: 'JavaScript ES6 & Async JS', teacher: 'Dr. Priya Sharma', room: 'Lab C', status: 'Upcoming' },
                            ].map((c, i) => (
                                <div key={i} className="px-5 py-3.5 flex items-center justify-between">
                                    <div>
                                        <div className="text-sm font-bold text-white">{c.title}</div>
                                        <div className="text-xs text-slate-400">{c.teacher} · {c.room}</div>
                                    </div>
                                    <div className="text-right">
                                        <div className="text-xs font-mono text-slate-300 font-bold">{c.time}</div>
                                        <span className={`text-[10px] font-bold ${c.status === 'Completed' ? 'text-emerald-400' : 'text-indigo-400'}`}>{c.status}</span>
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>

                    <div className="xl:col-span-2 glass-card rounded-xl p-5">
                        <h3 className="font-headline font-bold text-white text-sm mb-4">Latest Notifications</h3>
                        <div className="space-y-3">
                            <div className="p-3 rounded-lg bg-indigo-500/10 border border-indigo-500/20">
                                <div className="text-xs font-bold text-indigo-400">Mid-Term Assessment Announced</div>
                                <p className="text-[11px] text-slate-400 mt-1">Mid-term exam will commence on Aug 5, 2026. Please check syllabus.</p>
                            </div>
                            <div className="p-3 rounded-lg bg-emerald-500/10 border border-emerald-500/20">
                                <div className="text-xs font-bold text-emerald-400">Assignment #3 Graded</div>
                                <p className="text-[11px] text-slate-400 mt-1">Score: 90/100 for HTML Portfolio submission.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </StudentLayout>
    );
}
