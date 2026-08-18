import React, { useState, useEffect } from 'react';
import TeacherLayout from '@/Layouts/TeacherLayout';
import { Link } from '@inertiajs/react';

const StatCard = ({ icon, iconColor, value, label, progress, sub, gradient, badge, badgeColor }) => (
    <div className={`glass-card rounded-xl p-4 hover:border-white/20 transition-all group cursor-pointer ${gradient}`}>
        <div className="flex justify-between items-start mb-3">
            <div className={`p-2 rounded-lg ${iconColor}/15 group-hover:${iconColor}/25 transition-colors`}>
                <span className="material-symbols-outlined" style={{ fontSize: '20px', color: `var(--${iconColor})` }}>{icon}</span>
            </div>
            <span className={`px-2 py-0.5 rounded-full font-bold text-[10px] ${badgeColor}`}>{badge}</span>
        </div>
        <div className="text-3xl font-headline font-bold text-white">{value}</div>
        <div className="text-slate-400 text-xs mt-1 font-medium">{label}</div>
        <div className="h-1.5 rounded-full bg-white/10 mt-3 overflow-hidden">
            <div className="h-full rounded-full transition-all duration-700" style={{ width: `${progress}%`, background: 'currentColor' }}></div>
        </div>
        <div className="text-[10px] text-slate-500 mt-1">{sub}</div>
    </div>
);

export default function Dashboard() {
    const [today, setToday] = useState('');

    useEffect(() => {
        const d = new Date();
        setToday(d.toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }));
    }, []);

    const todayClasses = [
        { time: '09:00 AM', batch: 'FS-Nov23', subject: 'HTML & CSS Fundamentals', room: 'Lab A', status: 'completed', statusColor: 'bg-emerald-500/10 text-emerald-400' },
        { time: '11:00 AM', batch: 'DS-Oct23', subject: 'Intro to Python', room: 'Lab B', status: 'in progress', statusColor: 'bg-indigo-500/10 text-indigo-400' },
        { time: '02:00 PM', batch: 'WD-Jan24', subject: 'React Fundamentals', room: 'Lab A', status: 'upcoming', statusColor: 'bg-slate-500/10 text-slate-400' },
        { time: '04:00 PM', batch: 'FS-Nov23', subject: 'JavaScript ES6+', room: 'Lab C', status: 'upcoming', statusColor: 'bg-slate-500/10 text-slate-400' },
    ];

    const batches = [
        { name: 'FS-Nov23', course: 'Full Stack Dev', students: 32, progress: 72, color: 'indigo' },
        { name: 'DS-Oct23', course: 'Data Science Pro', students: 28, progress: 58, color: 'cyan' },
        { name: 'WD-Jan24', course: 'Web Development', students: 24, progress: 35, color: 'violet' },
        { name: 'ML-Mar24', course: 'ML & AI Basics', students: 30, progress: 20, color: 'amber' },
        { name: 'BE-Feb24', course: 'Backend Engineering', students: 26, progress: 45, color: 'emerald' },
    ];

    const pendingAssignments = [
        { title: 'HTML Responsive Portfolio', batch: 'FS-Nov23', submitted: 18, total: 32, due: '24 Jul 2026', urgent: true },
        { title: 'Python Statistics Worksheet', batch: 'DS-Oct23', submitted: 26, total: 28, due: '22 Jul 2026', urgent: false },
        { title: 'React Component Patterns', batch: 'WD-Jan24', submitted: 10, total: 24, due: '25 Jul 2026', urgent: true },
    ];

    const recentActivity = [
        { icon: 'check_circle', color: 'text-emerald-400', text: 'Graded 28/32 submissions for HTML Portfolio', time: '2h ago' },
        { icon: 'qr_code_2', color: 'text-indigo-400', text: 'Marked attendance for DS-Oct23 batch', time: '4h ago' },
        { icon: 'add_circle', color: 'text-cyan-400', text: 'Created new test: Python Fundamentals Quiz', time: '1d ago' },
        { icon: 'rate_review', color: 'text-amber-400', text: 'Added remarks for 15 students in WD-Jan24', time: '1d ago' },
        { icon: 'upload_file', color: 'text-violet-400', text: 'Uploaded React Assignment #3 for FS-Nov23', time: '2d ago' },
    ];

    return (
        <TeacherLayout activePage="dashboard" pageTitle="Teacher Dashboard">
            <div className="max-w-7xl mx-auto space-y-6">
                {/* Hero */}
                <div className="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                    <div>
                        <h1 className="font-headline font-bold text-2xl md:text-3xl text-white leading-tight">Welcome back, Dr. Sharma! 👋</h1>
                        <p className="text-slate-400 text-sm mt-0.5">{today}</p>
                    </div>
                    <div className="flex items-center gap-2">
                        <span className="flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                            <span className="material-symbols-outlined text-[12px]">circle</span> Active Session
                        </span>
                        <span className="px-3 py-1 rounded-full text-xs font-bold bg-indigo-500/10 text-indigo-400 border border-indigo-500/20">AY 2025–26</span>
                    </div>
                </div>

                {/* KPI Stats */}
                <div className="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    {[
                        { icon: 'today', iconColor: '#6366f1', value: '4', label: "Today's Classes", progress: 75, sub: '3 of 4 completed', badge: '+1 vs yest.', gradBg: 'bg-indigo-500/5' },
                        { icon: 'groups', iconColor: '#06b6d4', value: '5', label: 'Assigned Batches', progress: 60, sub: '120 total students', badge: '3 Active', gradBg: 'bg-cyan-500/5' },
                        { icon: 'pending_actions', iconColor: '#f59e0b', value: '18', label: 'Pending Assignments', progress: 45, sub: '8 due today', badge: 'Urgent', gradBg: 'bg-amber-500/5' },
                        { icon: 'how_to_reg', iconColor: '#22c55e', value: '87%', label: 'Student Attendance', progress: 87, sub: 'Avg. across all batches', badge: 'Good', gradBg: 'bg-emerald-500/5' },
                    ].map((s, i) => (
                        <div key={i} className={`glass-card rounded-xl p-4 hover:border-white/20 transition-all group cursor-pointer ${s.gradBg}`}>
                            <div className="flex justify-between items-start mb-3">
                                <div className="p-2 rounded-lg bg-white/5 group-hover:bg-white/10 transition-colors">
                                    <span className="material-symbols-outlined" style={{ fontSize: '20px', color: s.iconColor }}>{s.icon}</span>
                                </div>
                                <span className="px-2 py-0.5 rounded-full font-bold text-[10px] bg-white/5 text-slate-400">{s.badge}</span>
                            </div>
                            <div className="text-3xl font-headline font-bold text-white">{s.value}</div>
                            <div className="text-slate-400 text-xs mt-1 font-medium">{s.label}</div>
                            <div className="h-1.5 rounded-full bg-white/10 mt-3 overflow-hidden">
                                <div className="h-full rounded-full bg-indigo-500 transition-all duration-700" style={{ width: `${s.progress}%`, backgroundColor: s.iconColor }}></div>
                            </div>
                            <div className="text-[10px] text-slate-500 mt-1">{s.sub}</div>
                        </div>
                    ))}
                </div>

                {/* Grid: Today's Classes + Assigned Batches */}
                <div className="grid grid-cols-1 xl:grid-cols-5 gap-6">
                    {/* Today's Classes */}
                    <div className="xl:col-span-3 glass-card rounded-xl overflow-hidden">
                        <div className="flex items-center justify-between px-5 py-3.5 border-b border-white/10 bg-[#1A1A2E]/50">
                            <h2 className="font-headline font-semibold text-base text-white flex items-center gap-2">
                                <span className="material-symbols-outlined text-indigo-400" style={{ fontSize: '18px' }}>schedule</span>
                                Today's Classes
                            </h2>
                            <Link href="/teacher/classes/schedule" className="text-cyan-400 text-xs font-medium hover:underline flex items-center gap-1">
                                Full Timetable <span className="material-symbols-outlined" style={{ fontSize: '14px' }}>arrow_forward</span>
                            </Link>
                        </div>
                        <div className="overflow-x-auto">
                            <table className="w-full text-left border-collapse">
                                <thead>
                                    <tr className="bg-[#1A1A2E]/30 text-slate-500 text-xs font-semibold uppercase tracking-wider">
                                        <th className="py-2.5 px-4">Time</th>
                                        <th className="py-2.5 px-4">Batch</th>
                                        <th className="py-2.5 px-4 hidden sm:table-cell">Subject</th>
                                        <th className="py-2.5 px-4 hidden md:table-cell">Room</th>
                                        <th className="py-2.5 px-4">Status</th>
                                        <th className="py-2.5 px-4">Action</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-white/5">
                                    {todayClasses.map((c, i) => (
                                        <tr key={i} className="hover:bg-white/3 transition-colors">
                                            <td className="py-3 px-4 text-xs font-mono text-slate-300">{c.time}</td>
                                            <td className="py-3 px-4 text-xs font-bold text-white">{c.batch}</td>
                                            <td className="py-3 px-4 text-xs text-slate-400 hidden sm:table-cell">{c.subject}</td>
                                            <td className="py-3 px-4 text-xs text-slate-500 hidden md:table-cell">{c.room}</td>
                                            <td className="py-3 px-4">
                                                <span className={`px-2 py-0.5 rounded-full text-[10px] font-bold capitalize ${c.statusColor}`}>{c.status}</span>
                                            </td>
                                            <td className="py-3 px-4">
                                                <Link href="/teacher/classes/start" className="text-xs text-indigo-400 hover:underline font-bold">Start</Link>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {/* Assigned Batches */}
                    <div className="xl:col-span-2 glass-card rounded-xl overflow-hidden">
                        <div className="flex items-center justify-between px-5 py-3.5 border-b border-white/10 bg-[#1A1A2E]/50">
                            <h2 className="font-headline font-semibold text-base text-white flex items-center gap-2">
                                <span className="material-symbols-outlined text-cyan-400" style={{ fontSize: '18px' }}>groups</span>
                                Assigned Batches
                            </h2>
                            <Link href="/teacher/classes/batches" className="text-cyan-400 text-xs font-medium hover:underline">View All</Link>
                        </div>
                        <div className="p-4 space-y-3">
                            {batches.map((b, i) => (
                                <div key={i} className="flex items-center gap-3">
                                    <div className={`w-8 h-8 rounded-lg bg-${b.color}-500/20 text-${b.color}-400 flex items-center justify-center text-xs font-bold shrink-0`}>
                                        {b.name.slice(0,2)}
                                    </div>
                                    <div className="flex-1 min-w-0">
                                        <div className="flex justify-between items-center">
                                            <span className="text-xs font-bold text-white">{b.name}</span>
                                            <span className="text-[10px] text-slate-500">{b.students} students</span>
                                        </div>
                                        <div className="text-[10px] text-slate-500 mb-1.5">{b.course}</div>
                                        <div className="h-1.5 rounded-full bg-white/10 overflow-hidden">
                                            <div className="h-full rounded-full bg-indigo-500 transition-all" style={{ width: `${b.progress}%` }}></div>
                                        </div>
                                    </div>
                                    <span className="text-[10px] font-bold text-slate-400 shrink-0">{b.progress}%</span>
                                </div>
                            ))}
                        </div>
                    </div>
                </div>

                {/* Pending Assignments + Recent Activity */}
                <div className="grid grid-cols-1 xl:grid-cols-5 gap-6">
                    {/* Pending Assignments */}
                    <div className="xl:col-span-3 glass-card rounded-xl overflow-hidden">
                        <div className="flex items-center justify-between px-5 py-3.5 border-b border-white/10 bg-[#1A1A2E]/50">
                            <h2 className="font-headline font-semibold text-base text-white flex items-center gap-2">
                                <span className="material-symbols-outlined text-amber-400" style={{ fontSize: '18px' }}>pending_actions</span>
                                Pending Assignments
                            </h2>
                            <Link href="/teacher/assignments/submissions" className="text-cyan-400 text-xs font-medium hover:underline flex items-center gap-1">
                                View All <span className="material-symbols-outlined" style={{ fontSize: '14px' }}>arrow_forward</span>
                            </Link>
                        </div>
                        <div className="divide-y divide-white/5">
                            {pendingAssignments.map((a, i) => (
                                <div key={i} className="flex items-center justify-between px-5 py-3.5 hover:bg-white/3 transition-colors">
                                    <div className="flex items-center gap-3 min-w-0">
                                        <div className={`p-1.5 rounded-lg shrink-0 ${a.urgent ? 'bg-red-500/10 text-red-400' : 'bg-indigo-500/10 text-indigo-400'}`}>
                                            <span className="material-symbols-outlined text-[16px]">assignment</span>
                                        </div>
                                        <div className="min-w-0">
                                            <div className="text-sm font-bold text-white truncate">{a.title}</div>
                                            <div className="text-[10px] text-slate-500">{a.batch} · Due: {a.due}</div>
                                        </div>
                                    </div>
                                    <div className="text-right shrink-0 ml-4">
                                        <div className="text-xs font-bold text-white">{a.submitted}/{a.total}</div>
                                        <div className="text-[10px] text-slate-500">submitted</div>
                                        {a.urgent && <span className="text-[9px] text-red-400 font-bold">URGENT</span>}
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>

                    {/* Recent Activity */}
                    <div className="xl:col-span-2 glass-card rounded-xl overflow-hidden">
                        <div className="px-5 py-3.5 border-b border-white/10 bg-[#1A1A2E]/50">
                            <h2 className="font-headline font-semibold text-base text-white flex items-center gap-2">
                                <span className="material-symbols-outlined text-violet-400" style={{ fontSize: '18px' }}>history</span>
                                Recent Activity
                            </h2>
                        </div>
                        <div className="p-4 space-y-3">
                            {recentActivity.map((a, i) => (
                                <div key={i} className="flex items-start gap-3">
                                    <span className={`material-symbols-outlined text-[18px] shrink-0 mt-0.5 ${a.color}`}>{a.icon}</span>
                                    <div className="min-w-0">
                                        <p className="text-xs text-slate-300 leading-relaxed">{a.text}</p>
                                        <span className="text-[10px] text-slate-600">{a.time}</span>
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>
                </div>
            </div>
        </TeacherLayout>
    );
}
