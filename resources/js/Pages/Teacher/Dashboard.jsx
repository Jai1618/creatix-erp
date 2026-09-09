import React, { useState } from 'react';
import { Link, usePage } from '@inertiajs/react';
import TeacherLayout from '@/Layouts/TeacherLayout';

export default function Dashboard({ stats = {}, todayClasses = [], pendingAssignments = [], recentActivity = [], notices = [] }) {
    const { auth } = usePage().props;
    const user = auth?.user;
    const userName = user?.name || 'Dr. Priya Sharma';

    const todayDateStr = new Date().toLocaleDateString('en-US', {
        weekday: 'long', year: 'numeric', month: 'long', day: 'numeric'
    });

    const isCheckedIn = stats?.isCheckedIn ?? true;
    const todayClassesCount = stats?.todayClasses ?? 4;
    const assignedBatchesCount = stats?.assignedBatches ?? 5;
    const pendingSubmissionsCount = stats?.pendingSubmissions ?? 18;
    const attendanceRateStr = stats?.attendanceRate ?? '89.4%';

    const [selectedAssignment, setSelectedAssignment] = useState(null);

    return (
        <TeacherLayout activePage="dashboard" pageTitle="Teacher Dashboard">
            <div className="max-w-7xl mx-auto space-y-8 pb-8 w-full min-w-0">
                {/* Hero Greeting Card */}
                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-6 rounded-2xl bg-gradient-to-r from-[#0F172A] via-[#1E293B] to-[#0F172A] border border-slate-700/80 shadow-lg">
                    <div>
                        <div className="flex items-center gap-2 mb-1">
                            <span className="text-indigo-400 text-xs font-bold uppercase tracking-wider">{todayDateStr}</span>
                            <span className="text-slate-600 text-xs">•</span>
                            <span className="text-slate-400 text-xs font-medium">{stats?.activeAcademicYear || 'AY 2025–26 (Odd Sem)'}</span>
                        </div>
                        <h2 className="text-3xl font-headline font-extrabold text-white tracking-tight">
                            Welcome Back, {userName.split(' ')[0]}! 🎓
                        </h2>
                        <p className="text-slate-300 text-sm mt-1">Here is your daily academic schedule, assigned batches, and student evaluations.</p>
                    </div>
                    <div className="flex flex-wrap items-center gap-2.5 shrink-0">
                        <Link 
                            href="/teacher/classes/start"
                            className="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-indigo-600 to-cyan-600 hover:from-indigo-500 hover:to-cyan-500 text-white text-xs font-bold shadow-lg shadow-indigo-500/25 transition-all"
                        >
                            <span className="material-symbols-outlined text-[18px]">play_circle</span>
                            Start Live Class
                        </Link>
                        <span className={`flex items-center px-3.5 py-2 rounded-xl text-xs font-bold border ${isCheckedIn ? 'text-emerald-300 bg-emerald-950/80 border-emerald-500/50 shadow-md shadow-emerald-950/30' : 'text-slate-300 bg-slate-800 border-slate-700'}`}>
                            <span className={`w-2 h-2 rounded-full mr-2 ${isCheckedIn ? 'bg-emerald-400 animate-pulse' : 'bg-slate-500'}`}></span>
                            {isCheckedIn ? `Punched In (${stats?.checkinTime || '08:45 AM'})` : 'Shift Inactive'}
                        </span>
                    </div>
                </div>

                {/* 4 Metric Stats Cards */}
                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    {/* Stat 1: Today's Classes */}
                    <div className="bg-[#0F172A] border border-slate-700/80 hover:border-indigo-500/50 rounded-2xl p-5 shadow-lg relative overflow-hidden group transition-all">
                        <div className="flex justify-between items-start mb-4">
                            <p className="text-xs uppercase tracking-wider font-bold text-slate-300">Today's Lectures</p>
                            <span className="material-symbols-outlined text-indigo-400 bg-indigo-500/15 border border-indigo-500/30 p-2 rounded-xl text-[20px]">calendar_today</span>
                        </div>
                        <div className="flex items-baseline space-x-2">
                            <h3 className="text-4xl font-headline font-bold text-white">{todayClassesCount}</h3>
                            <span className="text-xs text-slate-300 font-semibold">Sessions</span>
                        </div>
                        <div className="mt-3 h-1.5 w-full bg-slate-800 rounded-full overflow-hidden">
                            <div className="h-full bg-indigo-400 w-1/2 rounded-full shadow-[0_0_8px_rgba(99,102,241,0.8)]"></div>
                        </div>
                        <p className="text-xs text-slate-300 font-medium mt-2.5">
                            {todayClasses.filter(c => c.status === 'completed').length} completed, {todayClasses.filter(c => c.status !== 'completed').length} remaining
                        </p>
                    </div>

                    {/* Stat 2: Active Batches */}
                    <div className="bg-[#0F172A] border border-slate-700/80 hover:border-cyan-500/50 rounded-2xl p-5 shadow-lg relative overflow-hidden group transition-all">
                        <div className="flex justify-between items-start mb-4">
                            <p className="text-xs uppercase tracking-wider font-bold text-slate-300">Assigned Batches</p>
                            <span className="material-symbols-outlined text-cyan-400 bg-cyan-500/15 border border-cyan-500/30 p-2 rounded-xl text-[20px]">groups</span>
                        </div>
                        <div className="flex items-baseline space-x-2">
                            <h3 className="text-4xl font-headline font-bold text-white">{assignedBatchesCount}</h3>
                            <span className="text-xs text-slate-300 font-semibold">{stats?.totalStudents || 140} Students</span>
                        </div>
                        <div className="mt-3 h-1.5 w-full bg-slate-800 rounded-full overflow-hidden">
                            <div className="h-full bg-cyan-400 w-[78%] rounded-full shadow-[0_0_8px_rgba(6,182,212,0.8)]"></div>
                        </div>
                        <p className="text-xs text-cyan-300 font-semibold mt-2.5">All Batches Active & On-track</p>
                    </div>

                    {/* Stat 3: Pending Submissions */}
                    <div className="bg-[#0F172A] border border-slate-700/80 hover:border-amber-500/50 rounded-2xl p-5 shadow-lg relative overflow-hidden group transition-all">
                        <div className="flex justify-between items-start mb-4">
                            <p className="text-xs uppercase tracking-wider font-bold text-slate-300">Submissions to Grade</p>
                            <span className="material-symbols-outlined text-amber-400 bg-amber-500/15 border border-amber-500/30 p-2 rounded-xl text-[20px]">pending_actions</span>
                        </div>
                        <div className="flex items-baseline space-x-2">
                            <h3 className="text-4xl font-headline font-bold text-white">{pendingSubmissionsCount}</h3>
                            <span className="text-xs text-slate-300 font-semibold">Unreviewed</span>
                        </div>
                        <div className="mt-3 flex space-x-1.5">
                            <span className="w-1/3 h-1.5 bg-red-500 rounded-full"></span>
                            <span className="w-1/3 h-1.5 bg-amber-400 rounded-full"></span>
                            <span className="w-1/3 h-1.5 bg-slate-700 rounded-full"></span>
                        </div>
                        <p className="text-xs text-amber-300 mt-2.5 font-semibold flex items-center">
                            <span className="material-symbols-outlined text-[15px] mr-1">warning</span>
                            {stats?.urgentSubmissions || 7} due within 48 hours
                        </p>
                    </div>

                    {/* Stat 4: Student Attendance */}
                    <div className="bg-[#0F172A] border border-slate-700/80 hover:border-emerald-500/50 rounded-2xl p-5 shadow-lg relative overflow-hidden group transition-all">
                        <div className="flex justify-between items-start mb-4">
                            <p className="text-xs uppercase tracking-wider font-bold text-slate-300">Avg. Attendance</p>
                            <span className="material-symbols-outlined text-emerald-400 bg-emerald-500/15 border border-emerald-500/30 p-2 rounded-xl text-[20px]">how_to_reg</span>
                        </div>
                        <div className="flex items-baseline space-x-2">
                            <h3 className="text-4xl font-headline font-bold text-white">{attendanceRateStr}</h3>
                            <span className="text-xs text-emerald-400 font-bold bg-emerald-500/10 px-2 py-0.5 rounded-full border border-emerald-500/30">
                                {stats?.attendanceTrend || '+2.3%'}
                            </span>
                        </div>
                        <div className="mt-3 h-1.5 w-full bg-slate-800 rounded-full overflow-hidden">
                            <div className="h-full bg-emerald-400 w-[89%] rounded-full shadow-[0_0_8px_rgba(52,211,153,0.8)]"></div>
                        </div>
                        <p className="text-xs text-slate-300 font-medium mt-2.5">Calculated across 5 active batches</p>
                    </div>
                </div>

                {/* Quick Actions Bar */}
                <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl p-5 shadow-lg">
                    <div className="flex items-center justify-between mb-4">
                        <h3 className="text-sm font-headline font-bold text-white uppercase tracking-wider">Quick Actions</h3>
                        <span className="text-xs text-slate-400">Frequently used teaching workflows</span>
                    </div>
                    <div className="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
                        <Link href="/teacher/attendance/student" className="p-3.5 rounded-xl bg-slate-800/80 hover:bg-slate-800 border border-slate-700/80 hover:border-indigo-500/50 flex flex-col items-center text-center gap-2 group transition-all">
                            <div className="w-10 h-10 rounded-xl bg-indigo-500/15 border border-indigo-500/30 flex items-center justify-center text-indigo-400 group-hover:scale-110 transition-transform">
                                <span className="material-symbols-outlined text-[20px]">qr_code_2</span>
                            </div>
                            <span className="text-xs font-bold text-slate-200">Take Attendance</span>
                        </Link>

                        <Link href="/teacher/assignments" className="p-3.5 rounded-xl bg-slate-800/80 hover:bg-slate-800 border border-slate-700/80 hover:border-cyan-500/50 flex flex-col items-center text-center gap-2 group transition-all">
                            <div className="w-10 h-10 rounded-xl bg-cyan-500/15 border border-cyan-500/30 flex items-center justify-center text-cyan-400 group-hover:scale-110 transition-transform">
                                <span className="material-symbols-outlined text-[20px]">upload_file</span>
                            </div>
                            <span className="text-xs font-bold text-slate-200">New Assignment</span>
                        </Link>

                        <Link href="/teacher/tests/create" className="p-3.5 rounded-xl bg-slate-800/80 hover:bg-slate-800 border border-slate-700/80 hover:border-violet-500/50 flex flex-col items-center text-center gap-2 group transition-all">
                            <div className="w-10 h-10 rounded-xl bg-violet-500/15 border border-violet-500/30 flex items-center justify-center text-violet-400 group-hover:scale-110 transition-transform">
                                <span className="material-symbols-outlined text-[20px]">quiz</span>
                            </div>
                            <span className="text-xs font-bold text-slate-200">Create Quiz</span>
                        </Link>

                        <Link href="/teacher/progress/marks" className="p-3.5 rounded-xl bg-slate-800/80 hover:bg-slate-800 border border-slate-700/80 hover:border-emerald-500/50 flex flex-col items-center text-center gap-2 group transition-all">
                            <div className="w-10 h-10 rounded-xl bg-emerald-500/15 border border-emerald-500/30 flex items-center justify-center text-emerald-400 group-hover:scale-110 transition-transform">
                                <span className="material-symbols-outlined text-[20px]">edit_note</span>
                            </div>
                            <span className="text-xs font-bold text-slate-200">Enter Marks</span>
                        </Link>

                        <Link href="/teacher/progress/remarks" className="p-3.5 rounded-xl bg-slate-800/80 hover:bg-slate-800 border border-slate-700/80 hover:border-amber-500/50 flex flex-col items-center text-center gap-2 group transition-all">
                            <div className="w-10 h-10 rounded-xl bg-amber-500/15 border border-amber-500/30 flex items-center justify-center text-amber-400 group-hover:scale-110 transition-transform">
                                <span className="material-symbols-outlined text-[20px]">rate_review</span>
                            </div>
                            <span className="text-xs font-bold text-slate-200">Add Remarks</span>
                        </Link>

                        <Link href="/teacher/grading" className="p-3.5 rounded-xl bg-slate-800/80 hover:bg-slate-800 border border-slate-700/80 hover:border-rose-500/50 flex flex-col items-center text-center gap-2 group transition-all">
                            <div className="w-10 h-10 rounded-xl bg-rose-500/15 border border-rose-500/30 flex items-center justify-center text-rose-400 group-hover:scale-110 transition-transform">
                                <span className="material-symbols-outlined text-[20px]">grade</span>
                            </div>
                            <span className="text-xs font-bold text-slate-200">Grade Book</span>
                        </Link>
                    </div>
                </div>

                {/* Main Content Grid: Today's Classes + Right Sidebar */}
                <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    {/* Left 2 Cols: Today's Schedule */}
                    <div className="lg:col-span-2 space-y-6">
                        <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl shadow-lg overflow-hidden">
                            <div className="p-5 bg-[#1E293B]/70 border-b border-slate-700 flex justify-between items-center">
                                <div>
                                    <h3 className="text-lg font-headline font-bold text-white">Today's Class Schedule</h3>
                                    <p className="text-xs text-slate-300 mt-0.5">Assigned lecture rooms, batches & syllabus progress</p>
                                </div>
                                <Link href="/teacher/classes/schedule" className="px-3 py-1.5 rounded-xl bg-indigo-500/15 hover:bg-indigo-500/25 border border-indigo-500/30 text-xs text-indigo-300 font-bold flex items-center transition-colors">
                                    Full Timetable
                                    <span className="material-symbols-outlined text-[16px] ml-1">arrow_forward</span>
                                </Link>
                            </div>
                            <div className="p-0 overflow-x-auto">
                                <table className="w-full text-left border-collapse">
                                    <thead>
                                        <tr className="bg-slate-800/90 text-xs uppercase tracking-wider text-slate-200 font-bold border-b border-slate-700">
                                            <th className="p-4 w-36">Time</th>
                                            <th className="p-4">Batch & Subject</th>
                                            <th className="p-4">Room</th>
                                            <th className="p-4 text-center">Status</th>
                                            <th className="p-4 text-right">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody className="divide-y divide-slate-800 text-sm">
                                        {todayClasses.map((c) => (
                                            <tr key={c.id} className="hover:bg-slate-800/40 transition-colors">
                                                <td className="p-4 font-mono text-xs font-bold text-indigo-300">
                                                    {c.time}
                                                </td>
                                                <td className="p-4">
                                                    <div className="flex items-center gap-2">
                                                        <span className="font-bold text-white">{c.subject}</span>
                                                    </div>
                                                    <div className="flex items-center gap-2 mt-1">
                                                        <span className="px-2 py-0.5 rounded-md bg-indigo-500/15 text-indigo-300 font-mono text-[11px] font-bold border border-indigo-500/25">
                                                            {c.batch}
                                                        </span>
                                                        <span className="text-slate-400 text-xs">{c.studentsCount} Students</span>
                                                    </div>
                                                </td>
                                                <td className="p-4 text-xs text-slate-300 flex items-center gap-1.5 mt-2">
                                                    <span className="material-symbols-outlined text-[16px] text-slate-400">room</span>
                                                    {c.room}
                                                </td>
                                                <td className="p-4 text-center">
                                                    <span className={`px-2.5 py-1 rounded-full text-[11px] font-bold capitalize inline-flex items-center gap-1 ${
                                                        c.status === 'completed' ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-500/30' :
                                                        c.status === 'ongoing' ? 'bg-cyan-500/15 text-cyan-300 border border-cyan-500/30 animate-pulse' :
                                                        'bg-slate-800 text-slate-400 border border-slate-700'
                                                    }`}>
                                                        <span className={`w-1.5 h-1.5 rounded-full ${
                                                            c.status === 'completed' ? 'bg-emerald-400' :
                                                            c.status === 'ongoing' ? 'bg-cyan-400' : 'bg-slate-500'
                                                        }`}></span>
                                                        {c.status}
                                                    </span>
                                                </td>
                                                <td className="p-4 text-right">
                                                    {c.status === 'ongoing' ? (
                                                        <Link href="/teacher/classes/start" className="px-3 py-1.5 rounded-xl bg-cyan-500 text-slate-950 font-bold text-xs hover:bg-cyan-400 transition-colors shadow-md shadow-cyan-500/20">
                                                            Resume Class
                                                        </Link>
                                                    ) : c.status === 'completed' ? (
                                                        <Link href="/teacher/attendance/student" className="text-xs text-slate-400 hover:text-indigo-300 font-semibold flex items-center justify-end gap-1">
                                                            View Roster
                                                            <span className="material-symbols-outlined text-[14px]">chevron_right</span>
                                                        </Link>
                                                    ) : (
                                                        <Link href="/teacher/classes/start" className="px-3 py-1.5 rounded-xl bg-indigo-600/80 hover:bg-indigo-600 text-white font-bold text-xs transition-colors">
                                                            Start Session
                                                        </Link>
                                                    )}
                                                </td>
                                            </tr>
                                        ))}
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {/* Pending Assignments Table */}
                        <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl shadow-lg p-5">
                            <div className="flex justify-between items-center mb-4">
                                <div>
                                    <h3 className="text-lg font-headline font-bold text-white">Course Assignments Overview</h3>
                                    <p className="text-xs text-slate-300 mt-0.5">Submissions awaiting your evaluation and grading</p>
                                </div>
                                <Link href="/teacher/assignments" className="text-xs text-indigo-400 hover:underline font-bold">
                                    View All
                                </Link>
                            </div>
                            <div className="space-y-3">
                                {pendingAssignments.map((a) => (
                                    <div key={a.id} className="p-4 rounded-xl bg-slate-800/60 border border-slate-700/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:border-slate-600 transition-all">
                                        <div className="space-y-1">
                                            <div className="flex items-center gap-2">
                                                <h4 className="text-sm font-bold text-white">{a.title}</h4>
                                                {a.urgent && (
                                                    <span className="px-2 py-0.5 rounded-md bg-red-500/20 text-red-300 text-[10px] font-bold border border-red-500/30">
                                                        Urgent
                                                    </span>
                                                )}
                                            </div>
                                            <div className="flex items-center gap-3 text-xs text-slate-400 font-medium">
                                                <span className="font-mono text-indigo-300">{a.batch}</span>
                                                <span>•</span>
                                                <span>Due: {a.due}</span>
                                                <span>•</span>
                                                <span className="text-slate-300">{a.submitted}/{a.total} Submitted</span>
                                            </div>
                                        </div>
                                        <div className="flex items-center gap-3 shrink-0">
                                            <div className="w-24 bg-slate-900 rounded-full h-2 overflow-hidden">
                                                <div className="bg-indigo-500 h-full rounded-full" style={{ width: `${a.gradeProgress}%` }}></div>
                                            </div>
                                            <Link 
                                                href={`/teacher/assignments/submissions?id=${a.id}`} 
                                                className="px-3 py-1.5 rounded-xl bg-indigo-500/15 hover:bg-indigo-500/25 border border-indigo-500/30 text-indigo-300 text-xs font-bold transition-all"
                                            >
                                                Grade ({a.submitted})
                                            </Link>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </div>

                    {/* Right 1 Col: Recent Activities + Notices */}
                    <div className="space-y-6">
                        {/* Notice Board */}
                        <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl shadow-lg p-5">
                            <div className="flex items-center justify-between mb-4">
                                <h3 className="text-sm font-headline font-bold text-white uppercase tracking-wider flex items-center gap-2">
                                    <span className="material-symbols-outlined text-amber-400 text-[18px]">campaign</span>
                                    Department Notices
                                </h3>
                                <span className="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                            </div>
                            <div className="space-y-3">
                                {notices.map((n) => (
                                    <div key={n.id} className="p-3 rounded-xl bg-slate-800/60 border border-slate-700/80 space-y-1">
                                        <div className="flex items-center justify-between">
                                            <span className={`text-[10px] font-bold uppercase px-2 py-0.5 rounded-md ${
                                                n.color === 'red' ? 'bg-red-500/15 text-red-300 border border-red-500/25' :
                                                n.color === 'amber' ? 'bg-amber-500/15 text-amber-300 border border-amber-500/25' :
                                                'bg-indigo-500/15 text-indigo-300 border border-indigo-500/25'
                                            }`}>
                                                {n.priority}
                                            </span>
                                            <span className="text-[11px] text-slate-400 font-mono">{n.date}</span>
                                        </div>
                                        <p className="text-xs font-semibold text-slate-200">{n.title}</p>
                                    </div>
                                ))}
                            </div>
                        </div>

                        {/* Recent Academic Activity Log */}
                        <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl shadow-lg p-5">
                            <h3 className="text-sm font-headline font-bold text-white uppercase tracking-wider mb-4 flex items-center gap-2">
                                <span className="material-symbols-outlined text-indigo-400 text-[18px]">history</span>
                                Recent Activity
                            </h3>
                            <div className="space-y-3.5">
                                {recentActivity.map((act, i) => (
                                    <div key={i} className="flex items-start gap-3">
                                        <div className={`p-2 rounded-xl shrink-0 mt-0.5 ${
                                            act.color === 'emerald' ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/25' :
                                            act.color === 'cyan' ? 'bg-cyan-500/15 text-cyan-400 border border-cyan-500/25' :
                                            act.color === 'indigo' ? 'bg-indigo-500/15 text-indigo-400 border border-indigo-500/25' :
                                            act.color === 'amber' ? 'bg-amber-500/15 text-amber-400 border border-amber-500/25' :
                                            'bg-violet-500/15 text-violet-400 border border-violet-500/25'
                                        }`}>
                                            <span className="material-symbols-outlined text-[16px]">{act.icon}</span>
                                        </div>
                                        <div className="min-w-0 flex-1">
                                            <p className="text-xs font-medium text-slate-200 leading-snug">{act.text}</p>
                                            <span className="text-[11px] text-slate-400 font-mono mt-0.5 block">{act.time}</span>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </TeacherLayout>
    );
}
