import React, { useState } from 'react';
import StudentLayout from '@/Layouts/StudentLayout';
import { Link, usePage } from '@inertiajs/react';

export default function Dashboard() {
    const { auth } = usePage().props;
    const user = auth?.user;
    const userName = user?.name || 'Rahul Sharma';

    const todayDateStr = new Date().toLocaleDateString('en-US', {
        weekday: 'long', year: 'numeric', month: 'long', day: 'numeric'
    });

    const [selectedNotice, setSelectedNotice] = useState(null);

    return (
        <StudentLayout activePage="dashboard" pageTitle="Student Dashboard">
            <div className="space-y-8 pb-8 w-full min-w-0">
                {/* Hero Greeting Card */}
                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-6 sm:p-7 rounded-2xl bg-gradient-to-r from-[#0F172A] via-[#1E293B] to-[#0F172A] border border-slate-700/80 shadow-lg relative overflow-hidden">
                    <div className="relative z-10">
                        <div className="flex items-center gap-2 mb-1.5">
                            <span className="text-indigo-400 text-xs font-bold uppercase tracking-wider">{todayDateStr}</span>
                            <span className="text-slate-600 text-xs">•</span>
                            <span className="text-emerald-400 text-xs font-semibold flex items-center gap-1">
                                <span className="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                Active Enrollment
                            </span>
                        </div>
                        <h2 className="text-2xl sm:text-3xl font-headline font-extrabold text-white tracking-tight">
                            Welcome Back, {userName.split(' ')[0]}! 🚀
                        </h2>
                        <p className="text-slate-300 text-sm mt-1">
                            Full Stack Web Development & AI Apps · Batch <span className="text-indigo-300 font-semibold">FS-Nov23</span> · Roll: <span className="font-mono text-slate-200 font-semibold">EN2024001</span>
                        </p>
                    </div>

                    <div className="flex flex-wrap items-center gap-3 shrink-0 relative z-10">
                        <Link 
                            href="/student/classes/today"
                            className="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-indigo-600 to-cyan-600 hover:from-indigo-500 hover:to-cyan-500 text-white text-xs font-bold shadow-lg shadow-indigo-500/25 transition-all"
                        >
                            <span className="material-symbols-outlined text-[18px]">play_circle</span>
                            Join Today's Class
                        </Link>
                        <Link 
                            href="/student/assignments"
                            className="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 hover:text-white border border-slate-700 text-xs font-bold transition-all"
                        >
                            <span className="material-symbols-outlined text-[18px]">upload_file</span>
                            Submit Task
                        </Link>
                    </div>

                    {/* Decorative glow */}
                    <div className="absolute -right-10 -bottom-10 w-48 h-48 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none"></div>
                </div>

                {/* 4 Metric Stats Cards */}
                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    {/* Attendance */}
                    <Link href="/student/attendance" className="bg-[#0F172A] border border-slate-700/80 hover:border-emerald-500/50 rounded-2xl p-5 shadow-lg relative overflow-hidden group transition-all">
                        <div className="flex justify-between items-start mb-3">
                            <p className="text-xs uppercase tracking-wider font-bold text-slate-400">Attendance Rate</p>
                            <span className="material-symbols-outlined text-emerald-400 bg-emerald-500/15 border border-emerald-500/30 p-2 rounded-xl text-[20px]">how_to_reg</span>
                        </div>
                        <div className="flex items-baseline space-x-2">
                            <h3 className="text-3xl font-headline font-bold text-white">92.4%</h3>
                            <span className="text-xs text-emerald-400 font-bold bg-emerald-500/10 px-2 py-0.5 rounded-full border border-emerald-500/20">Safe Zone</span>
                        </div>
                        <div className="mt-3 h-1.5 w-full bg-slate-800 rounded-full overflow-hidden">
                            <div className="h-full bg-emerald-400 w-[92%] rounded-full shadow-[0_0_8px_rgba(52,211,153,0.8)]"></div>
                        </div>
                        <p className="text-xs text-slate-400 font-medium mt-2.5">38 attended of 42 total sessions</p>
                    </Link>

                    {/* Course Progress */}
                    <Link href="/student/progress" className="bg-[#0F172A] border border-slate-700/80 hover:border-indigo-500/50 rounded-2xl p-5 shadow-lg relative overflow-hidden group transition-all">
                        <div className="flex justify-between items-start mb-3">
                            <p className="text-xs uppercase tracking-wider font-bold text-slate-400">Course Progress</p>
                            <span className="material-symbols-outlined text-indigo-400 bg-indigo-500/15 border border-indigo-500/30 p-2 rounded-xl text-[20px]">trending_up</span>
                        </div>
                        <div className="flex items-baseline space-x-2">
                            <h3 className="text-3xl font-headline font-bold text-white">75%</h3>
                            <span className="text-xs text-indigo-300 font-semibold">9/12 Modules</span>
                        </div>
                        <div className="mt-3 h-1.5 w-full bg-slate-800 rounded-full overflow-hidden">
                            <div className="h-full bg-indigo-500 w-[75%] rounded-full shadow-[0_0_8px_rgba(99,102,241,0.8)]"></div>
                        </div>
                        <p className="text-xs text-indigo-300 font-medium mt-2.5">Current: React & Redux Toolkit</p>
                    </Link>

                    {/* Assignments */}
                    <Link href="/student/assignments" className="bg-[#0F172A] border border-slate-700/80 hover:border-amber-500/50 rounded-2xl p-5 shadow-lg relative overflow-hidden group transition-all">
                        <div className="flex justify-between items-start mb-3">
                            <p className="text-xs uppercase tracking-wider font-bold text-slate-400">Assignments</p>
                            <span className="material-symbols-outlined text-amber-400 bg-amber-500/15 border border-amber-500/30 p-2 rounded-xl text-[20px]">assignment</span>
                        </div>
                        <div className="flex items-baseline space-x-2">
                            <h3 className="text-3xl font-headline font-bold text-white">2 Pending</h3>
                            <span className="text-xs text-amber-300 font-semibold">7 Submitted</span>
                        </div>
                        <div className="mt-3 h-1.5 w-full bg-slate-800 rounded-full overflow-hidden">
                            <div className="h-full bg-amber-400 w-[78%] rounded-full shadow-[0_0_8px_rgba(251,191,36,0.8)]"></div>
                        </div>
                        <p className="text-xs text-amber-300 font-semibold mt-2.5 flex items-center gap-1">
                            <span className="material-symbols-outlined text-[15px]">schedule</span>
                            1 Due in 24 hours
                        </p>
                    </Link>

                    {/* Fee Status */}
                    <Link href="/student/fees" className="bg-[#0F172A] border border-slate-700/80 hover:border-cyan-500/50 rounded-2xl p-5 shadow-lg relative overflow-hidden group transition-all">
                        <div className="flex justify-between items-start mb-3">
                            <p className="text-xs uppercase tracking-wider font-bold text-slate-400">Fee Status</p>
                            <span className="material-symbols-outlined text-cyan-400 bg-cyan-500/15 border border-cyan-500/30 p-2 rounded-xl text-[20px]">account_balance_wallet</span>
                        </div>
                        <div className="flex items-baseline space-x-2">
                            <h3 className="text-3xl font-headline font-bold text-white">₹15,000</h3>
                            <span className="text-xs text-cyan-400 font-bold bg-cyan-500/10 px-2 py-0.5 rounded-full border border-cyan-500/20">Inst. 3 Due</span>
                        </div>
                        <div className="mt-3 h-1.5 w-full bg-slate-800 rounded-full overflow-hidden">
                            <div className="h-full bg-cyan-400 w-[67%] rounded-full shadow-[0_0_8px_rgba(6,182,212,0.8)]"></div>
                        </div>
                        <p className="text-xs text-slate-300 font-medium mt-2.5">₹30,000 Paid of ₹45,000 Total</p>
                    </Link>
                </div>

                {/* Quick Actions Bar */}
                <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl p-5 shadow-lg">
                    <div className="flex items-center justify-between mb-4">
                        <h3 className="text-sm font-headline font-bold text-white uppercase tracking-wider flex items-center gap-2">
                            <span className="material-symbols-outlined text-indigo-400 text-[20px]">bolt</span>
                            Quick Shortcuts
                        </h3>
                        <span className="text-xs text-slate-400">Quick student tools & records</span>
                    </div>
                    <div className="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
                        <Link href="/student/classes/today" className="p-3.5 rounded-xl bg-slate-800/80 hover:bg-slate-800 border border-slate-700/80 hover:border-indigo-500/50 flex flex-col items-center text-center gap-2 group transition-all">
                            <div className="w-10 h-10 rounded-xl bg-indigo-500/15 border border-indigo-500/30 flex items-center justify-center text-indigo-400 group-hover:scale-110 transition-transform">
                                <span className="material-symbols-outlined text-[20px]">schedule</span>
                            </div>
                            <span className="text-xs font-bold text-slate-200">Class Routine</span>
                        </Link>

                        <Link href="/student/assignments/submit" className="p-3.5 rounded-xl bg-slate-800/80 hover:bg-slate-800 border border-slate-700/80 hover:border-cyan-500/50 flex flex-col items-center text-center gap-2 group transition-all">
                            <div className="w-10 h-10 rounded-xl bg-cyan-500/15 border border-cyan-500/30 flex items-center justify-center text-cyan-400 group-hover:scale-110 transition-transform">
                                <span className="material-symbols-outlined text-[20px]">upload_file</span>
                            </div>
                            <span className="text-xs font-bold text-slate-200">Submit Project</span>
                        </Link>

                        <Link href="/student/attendance/record" className="p-3.5 rounded-xl bg-slate-800/80 hover:bg-slate-800 border border-slate-700/80 hover:border-emerald-500/50 flex flex-col items-center text-center gap-2 group transition-all">
                            <div className="w-10 h-10 rounded-xl bg-emerald-500/15 border border-emerald-500/30 flex items-center justify-center text-emerald-400 group-hover:scale-110 transition-transform">
                                <span className="material-symbols-outlined text-[20px]">fact_check</span>
                            </div>
                            <span className="text-xs font-bold text-slate-200">Attendance Log</span>
                        </Link>

                        <Link href="/student/fees/pay" className="p-3.5 rounded-xl bg-slate-800/80 hover:bg-slate-800 border border-slate-700/80 hover:border-violet-500/50 flex flex-col items-center text-center gap-2 group transition-all">
                            <div className="w-10 h-10 rounded-xl bg-violet-500/15 border border-violet-500/30 flex items-center justify-center text-violet-400 group-hover:scale-110 transition-transform">
                                <span className="material-symbols-outlined text-[20px]">credit_card</span>
                            </div>
                            <span className="text-xs font-bold text-slate-200">Pay Online</span>
                        </Link>

                        <Link href="/student/certificates" className="p-3.5 rounded-xl bg-slate-800/80 hover:bg-slate-800 border border-slate-700/80 hover:border-amber-500/50 flex flex-col items-center text-center gap-2 group transition-all">
                            <div className="w-10 h-10 rounded-xl bg-amber-500/15 border border-amber-500/30 flex items-center justify-center text-amber-400 group-hover:scale-110 transition-transform">
                                <span className="material-symbols-outlined text-[20px]">workspace_premium</span>
                            </div>
                            <span className="text-xs font-bold text-slate-200">Certificates</span>
                        </Link>

                        <Link href="/student/profile" className="p-3.5 rounded-xl bg-slate-800/80 hover:bg-slate-800 border border-slate-700/80 hover:border-rose-500/50 flex flex-col items-center text-center gap-2 group transition-all">
                            <div className="w-10 h-10 rounded-xl bg-rose-500/15 border border-rose-500/30 flex items-center justify-center text-rose-400 group-hover:scale-110 transition-transform">
                                <span className="material-symbols-outlined text-[20px]">badge</span>
                            </div>
                            <span className="text-xs font-bold text-slate-200">Student ID Card</span>
                        </Link>
                    </div>
                </div>

                {/* Main Content Grid: Schedule & Assignments */}
                <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    {/* Left 2 Cols: Schedule & Curriculum Status */}
                    <div className="lg:col-span-2 space-y-6">
                        {/* Today's Schedule Card */}
                        <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl overflow-hidden shadow-lg">
                            <div className="px-6 py-4 border-b border-slate-800 flex justify-between items-center bg-slate-900/50">
                                <div className="flex items-center gap-2.5">
                                    <span className="material-symbols-outlined text-indigo-400">event_available</span>
                                    <h3 className="font-headline font-bold text-white text-base">Today's Class Schedule</h3>
                                </div>
                                <Link href="/student/classes/today" className="text-xs text-indigo-400 font-bold hover:text-indigo-300 flex items-center gap-1">
                                    View Full Routine
                                    <span className="material-symbols-outlined text-[16px]">chevron_right</span>
                                </Link>
                            </div>
                            <div className="p-6 space-y-4">
                                {[
                                    {
                                        time: '09:00 AM - 11:00 AM',
                                        title: 'HTML5 & CSS3 Masterclass (Flexbox & Grid)',
                                        teacher: 'Dr. Priya Sharma',
                                        room: 'Lab Alpha (Room 204)',
                                        status: 'Completed',
                                        statusColor: 'emerald',
                                        isLive: false,
                                    },
                                    {
                                        time: '02:00 PM - 04:00 PM',
                                        title: 'Advanced JavaScript & Async Programming (Promises, Fetch)',
                                        teacher: 'Er. Sandeep Verma',
                                        room: 'AI & Full Stack Lab C',
                                        status: 'Upcoming / Today',
                                        statusColor: 'indigo',
                                        isLive: true,
                                    },
                                ].map((c, i) => (
                                    <div key={i} className="p-4 rounded-xl bg-[#1E293B]/60 border border-slate-700 hover:border-slate-600 transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                        <div className="flex items-start gap-3.5">
                                            <div className={`w-10 h-10 rounded-xl flex items-center justify-center shrink-0 ${c.isLive ? 'bg-indigo-500/20 text-indigo-400 border border-indigo-500/30' : 'bg-slate-800 text-slate-400 border border-slate-700'}`}>
                                                <span className="material-symbols-outlined text-[20px]">{c.isLive ? 'play_arrow' : 'done_all'}</span>
                                            </div>
                                            <div>
                                                <div className="flex items-center gap-2">
                                                    <span className="text-xs font-mono text-indigo-400 font-bold">{c.time}</span>
                                                    {c.isLive && (
                                                        <span className="px-2 py-0.5 rounded-full text-[10px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 animate-pulse">
                                                            Next Session
                                                        </span>
                                                    )}
                                                </div>
                                                <h4 className="font-bold text-white text-sm mt-0.5">{c.title}</h4>
                                                <p className="text-xs text-slate-400 mt-0.5">Faculty: <span className="text-slate-300 font-semibold">{c.teacher}</span> · {c.room}</p>
                                            </div>
                                        </div>
                                        <div className="flex items-center gap-2 shrink-0">
                                            {c.isLive ? (
                                                <Link href="/student/classes/today" className="px-3.5 py-1.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold shadow-md shadow-indigo-600/30 transition-all flex items-center gap-1.5">
                                                    <span className="material-symbols-outlined text-[16px]">sensors</span>
                                                    Class Details
                                                </Link>
                                            ) : (
                                                <span className="px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 flex items-center gap-1">
                                                    <span className="material-symbols-outlined text-[14px]">check</span>
                                                    Attended
                                                </span>
                                            )}
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>

                        {/* Recent Assignments Widget */}
                        <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl overflow-hidden shadow-lg">
                            <div className="px-6 py-4 border-b border-slate-800 flex justify-between items-center bg-slate-900/50">
                                <div className="flex items-center gap-2.5">
                                    <span className="material-symbols-outlined text-amber-400">task</span>
                                    <h3 className="font-headline font-bold text-white text-base">Assignments & Practical Submissions</h3>
                                </div>
                                <Link href="/student/assignments" className="text-xs text-indigo-400 font-bold hover:text-indigo-300">View All (9)</Link>
                            </div>
                            <div className="divide-y divide-slate-800/80">
                                {[
                                    {
                                        title: 'HTML Responsive Developer Portfolio',
                                        module: 'Module 1: Web Fundamentals',
                                        due: '28 Aug 2026',
                                        status: 'Pending',
                                        badgeColor: 'amber',
                                        score: null,
                                    },
                                    {
                                        title: 'JavaScript DOM Interactive Quiz App',
                                        module: 'Module 2: JavaScript ES6+',
                                        due: '20 Aug 2026',
                                        status: 'Graded',
                                        badgeColor: 'emerald',
                                        score: '92 / 100',
                                    },
                                    {
                                        title: 'React Custom Hooks & State Machine',
                                        module: 'Module 3: React & Redux Toolkit',
                                        due: '02 Sep 2026',
                                        status: 'Pending',
                                        badgeColor: 'indigo',
                                        score: null,
                                    },
                                ].map((a, i) => (
                                    <div key={i} className="p-5 flex items-center justify-between gap-4 hover:bg-slate-800/30 transition-colors">
                                        <div>
                                            <div className="text-xs font-semibold text-indigo-400">{a.module}</div>
                                            <h4 className="font-bold text-white text-sm mt-0.5">{a.title}</h4>
                                            <p className="text-xs text-slate-400 mt-0.5 font-mono">Due: {a.due}</p>
                                        </div>
                                        <div className="flex items-center gap-3">
                                            {a.score && (
                                                <div className="text-right hidden sm:block">
                                                    <div className="text-sm font-bold text-emerald-400">{a.score}</div>
                                                    <div className="text-[10px] text-slate-400 uppercase font-semibold">Grade A</div>
                                                </div>
                                            )}
                                            {a.status === 'Pending' ? (
                                                <Link 
                                                    href="/student/assignments/submit"
                                                    className="px-3.5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold transition-all shadow-md shadow-indigo-600/20 flex items-center gap-1"
                                                >
                                                    <span className="material-symbols-outlined text-[16px]">upload</span>
                                                    Submit
                                                </Link>
                                            ) : (
                                                <span className="px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                                    Evaluated
                                                </span>
                                            )}
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </div>

                    {/* Right 1 Col: Notices & Academic Info */}
                    <div className="space-y-6">
                        {/* Notice Board */}
                        <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl p-6 shadow-lg space-y-4">
                            <div className="flex items-center justify-between border-b border-slate-800 pb-3">
                                <h3 className="font-headline font-bold text-white text-sm uppercase tracking-wider flex items-center gap-2">
                                    <span className="material-symbols-outlined text-indigo-400 text-[19px]">campaign</span>
                                    Campus Notice Board
                                </h3>
                                <Link href="/student/notifications" className="text-xs text-indigo-400 hover:underline">View All</Link>
                            </div>
                            <div className="space-y-3">
                                {[
                                    {
                                        title: 'Mid-Term Assessment Schedule Released',
                                        body: 'Assessment starts from Aug 05, 2026. Review syllabus in Progress tab.',
                                        time: '2 hours ago',
                                        type: 'exam',
                                        color: 'indigo'
                                    },
                                    {
                                        title: 'Assignment #2 Graded: 92/100',
                                        body: 'DOM Interactive Quiz graded by Dr. Priya Sharma. Excellent remarks!',
                                        time: 'Yesterday',
                                        type: 'grade',
                                        color: 'emerald'
                                    },
                                    {
                                        title: 'Fee Installment #3 Due Reminder',
                                        body: 'Please pay installment ₹15,000 by Aug 15 to avoid late examination charges.',
                                        time: '3 days ago',
                                        type: 'fee',
                                        color: 'cyan'
                                    },
                                ].map((n, i) => (
                                    <div 
                                        key={i} 
                                        onClick={() => setSelectedNotice(n)}
                                        className={`p-3.5 rounded-xl border transition-all cursor-pointer ${
                                            n.color === 'indigo' ? 'bg-indigo-500/10 border-indigo-500/20 hover:border-indigo-500/40' :
                                            n.color === 'emerald' ? 'bg-emerald-500/10 border-emerald-500/20 hover:border-emerald-500/40' :
                                            'bg-cyan-500/10 border-cyan-500/20 hover:border-cyan-500/40'
                                        }`}
                                    >
                                        <div className="flex items-center justify-between">
                                            <span className={`text-xs font-bold ${
                                                n.color === 'indigo' ? 'text-indigo-300' :
                                                n.color === 'emerald' ? 'text-emerald-300' : 'text-cyan-300'
                                            }`}>
                                                {n.title}
                                            </span>
                                        </div>
                                        <p className="text-xs text-slate-300 mt-1 leading-relaxed">{n.body}</p>
                                        <span className="text-[10px] text-slate-400 mt-1.5 block font-mono">{n.time}</span>
                                    </div>
                                ))}
                            </div>
                        </div>

                        {/* Faculty Mentor Card */}
                        <div className="bg-gradient-to-br from-[#1E293B] to-[#0F172A] border border-slate-700/80 rounded-2xl p-6 shadow-lg space-y-4">
                            <h3 className="font-headline font-bold text-white text-sm uppercase tracking-wider">Assigned Faculty Mentor</h3>
                            <div className="flex items-center gap-3.5">
                                <div className="w-12 h-12 rounded-xl bg-indigo-500/20 border border-indigo-500/30 flex items-center justify-center text-indigo-400 font-bold text-base">
                                    PS
                                </div>
                                <div>
                                    <h4 className="font-bold text-white text-sm">Dr. Priya Sharma</h4>
                                    <p className="text-xs text-slate-400">Head of Tech & Web Systems</p>
                                    <p className="text-[11px] text-indigo-400 font-medium">priya.sharma@creatix.edu</p>
                                </div>
                            </div>
                            <div className="p-3 rounded-xl bg-slate-900/60 border border-slate-800 text-xs text-slate-300 space-y-1.5">
                                <div className="flex justify-between">
                                    <span className="text-slate-400">Office Hours:</span>
                                    <span className="font-semibold text-white">Mon–Fri, 04:00 PM – 05:30 PM</span>
                                </div>
                                <div className="flex justify-between">
                                    <span className="text-slate-400">Cabin:</span>
                                    <span className="font-semibold text-white">Academic Block A, Room 108</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {/* Notice Modal */}
                {selectedNotice && (
                    <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm animate-in fade-in duration-150">
                        <div className="bg-[#0F172A] border border-slate-700 rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-4">
                            <div className="flex items-center justify-between pb-3 border-b border-slate-800">
                                <h3 className="font-headline font-bold text-white text-base">{selectedNotice.title}</h3>
                                <button onClick={() => setSelectedNotice(null)} className="text-slate-400 hover:text-white">
                                    <span className="material-symbols-outlined">close</span>
                                </button>
                            </div>
                            <p className="text-sm text-slate-300 leading-relaxed">{selectedNotice.body}</p>
                            <div className="text-xs text-slate-500 font-mono">Posted: {selectedNotice.time}</div>
                            <div className="pt-3 border-t border-slate-800 flex justify-end">
                                <button onClick={() => setSelectedNotice(null)} className="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs rounded-xl">
                                    Close Notice
                                </button>
                            </div>
                        </div>
                    </div>
                )}
            </div>
        </StudentLayout>
    );
}
