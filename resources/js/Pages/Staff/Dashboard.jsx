import React from 'react';
import { Link, usePage } from '@inertiajs/react';
import StaffLayout from '@/Layouts/StaffLayout';

export default function Dashboard({ stats = {}, scheduleRows = [], notifications = [], deadlines = [] }) {
    const { auth } = usePage().props;
    const user = auth?.user;
    const userName = user?.name || 'Staff Member';

    const todayDateStr = new Date().toLocaleDateString('en-US', {
        weekday: 'long', year: 'numeric', month: 'long', day: 'numeric'
    });

    const sessionsCount = stats?.sessionsToday ?? (scheduleRows?.length || 4);
    const pendingTasks = stats?.pendingTasks ?? 3;
    const highPriorityTasks = stats?.highPriorityTasks ?? 1;
    const leaveBal = stats?.leaveBalance ?? 8;
    const attRate = stats?.attendanceRate ?? '94%';
    const isClockedIn = stats?.clockedIn ?? true;

    const notifsList = notifications.length > 0 ? notifications : [
        { id: 1, title: 'Faculty Meeting Rescheduled', text: "Tomorrow's sync moved to 3:00 PM in Main Hall.", time: '10 mins ago', icon: 'campaign', color: 'blue' },
        { id: 2, title: 'Leave Application Approved', text: 'Your casual leave request has been approved.', time: '2 hours ago', icon: 'fact_check', color: 'emerald' },
        { id: 3, title: 'New Assignments Submitted', text: "Students submitted course assignments.", time: 'Yesterday', icon: 'assignment_add', color: 'indigo' },
    ];

    const deadlinesList = deadlines.length > 0 ? deadlines : [
        { title: 'Mid-Term Grades Submission', status: 'Due Soon', statusColor: 'red', date: 'Oct 26, 2026', desc: 'Finalize and upload all mid-term grades.' },
        { title: 'Research Proposal Draft', status: 'Pending', statusColor: 'amber', date: 'Oct 30, 2026', desc: 'Submit draft for review.' },
        { title: 'Department Review Meeting', status: 'Scheduled', statusColor: 'slate', date: 'Nov 02, 2026', desc: 'Monthly curriculum review.' },
    ];

    const schedulesList = scheduleRows.length > 0 ? scheduleRows : [
        { time: '09:00 - 10:30', subject: 'Data Structures & Algorithms', code: 'CS-301 • Section A', location: 'Block B, Room 204', status: 'Done', color: 'emerald' },
        { time: '11:00 - 12:30', subject: 'Database Management Systems', code: 'CS-304 • Section B', location: 'Main Lab, Floor 1', status: 'Ongoing', color: 'cyan', animate: true },
        { time: '14:00 - 15:00', subject: 'Department Sync & Curriculum Meeting', code: 'Weekly Sync', location: 'Conference Room C', status: 'Upcoming', color: 'indigo' },
        { time: '15:30 - 17:00', subject: 'Student Mentoring Session', code: 'Final Year Projects', location: 'Staff Cabin 12', status: 'Upcoming', color: 'indigo' },
    ];

    return (
        <StaffLayout activePage="dashboard" pageTitle="Staff Dashboard">
            <div className="max-w-7xl mx-auto space-y-8 pb-8">
                {/* Hero Greeting */}
                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-6 rounded-2xl bg-gradient-to-r from-[#0F172A] via-[#1E293B] to-[#0F172A] border border-slate-700/80 shadow-lg">
                    <div>
                        <p className="text-cyan-400 text-xs font-bold uppercase tracking-wider mb-1">{todayDateStr}</p>
                        <h2 className="text-3xl font-headline font-extrabold text-white tracking-tight">
                            Welcome Back, {userName.split(' ')[0]}! 👋
                        </h2>
                        <p className="text-slate-300 text-sm mt-1">Here is your daily academic activity overview and schedule.</p>
                    </div>
                    <div className="flex items-center space-x-2 text-sm shrink-0">
                        <span className={`flex items-center px-4 py-2 rounded-xl font-bold border ${isClockedIn ? 'text-emerald-300 bg-emerald-950/80 border-emerald-500/50 shadow-md shadow-emerald-950/30' : 'text-slate-300 bg-slate-800 border-slate-700'}`}>
                            <span className={`w-2.5 h-2.5 rounded-full mr-2.5 ${isClockedIn ? 'bg-emerald-400 animate-pulse' : 'bg-slate-500'}`}></span>
                            {isClockedIn ? 'Checked In (Active Duty)' : 'Shift Not Started'}
                        </span>
                    </div>
                </div>

                {/* 4 Stats Cards */}
                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    {/* Stat 1 */}
                    <div className="bg-[#0F172A] border border-slate-700/80 hover:border-cyan-500/50 rounded-2xl p-5 shadow-lg relative overflow-hidden group transition-all">
                        <div className="flex justify-between items-start mb-4">
                            <p className="text-xs uppercase tracking-wider font-bold text-slate-300">Today's Sessions</p>
                            <span className="material-symbols-outlined text-cyan-400 bg-cyan-500/15 border border-cyan-500/30 p-2 rounded-xl text-[20px]">school</span>
                        </div>
                        <div className="flex items-baseline space-x-2">
                            <h3 className="text-4xl font-headline font-bold text-white">{sessionsCount}</h3>
                            <span className="text-xs text-slate-300 font-semibold">Classes / Labs</span>
                        </div>
                        <div className="mt-3 h-1.5 w-full bg-slate-800 rounded-full overflow-hidden">
                            <div className="h-full bg-cyan-400 w-1/2 rounded-full shadow-[0_0_8px_rgba(0,163,255,0.8)]"></div>
                        </div>
                        <p className="text-xs text-slate-300 font-medium mt-2.5">{schedulesList.filter(s => s.status === 'Done').length} completed, {schedulesList.filter(s => s.status !== 'Done').length} upcoming</p>
                    </div>

                    {/* Stat 2 */}
                    <div className="bg-[#0F172A] border border-slate-700/80 hover:border-amber-500/50 rounded-2xl p-5 shadow-lg relative overflow-hidden group transition-all">
                        <div className="flex justify-between items-start mb-4">
                            <p className="text-xs uppercase tracking-wider font-bold text-slate-300">Pending Tasks</p>
                            <span className="material-symbols-outlined text-amber-400 bg-amber-500/15 border border-amber-500/30 p-2 rounded-xl text-[20px]">assignment_late</span>
                        </div>
                        <div className="flex items-baseline space-x-2">
                            <h3 className="text-4xl font-headline font-bold text-white">{pendingTasks}</h3>
                            <span className="text-xs text-slate-300 font-semibold">To Complete</span>
                        </div>
                        <div className="mt-3 flex space-x-1.5">
                            <span className="w-1/3 h-1.5 bg-red-500 rounded-full"></span>
                            <span className="w-1/3 h-1.5 bg-amber-400 rounded-full"></span>
                            <span className="w-1/3 h-1.5 bg-slate-700 rounded-full"></span>
                        </div>
                        <p className="text-xs text-red-300 mt-2.5 font-semibold flex items-center">
                            <span className="material-symbols-outlined text-[15px] mr-1">priority_high</span>
                            {highPriorityTasks} high priority task
                        </p>
                    </div>

                    {/* Stat 3 */}
                    <div className="bg-[#0F172A] border border-slate-700/80 hover:border-emerald-500/50 rounded-2xl p-5 shadow-lg relative overflow-hidden group transition-all">
                        <div className="flex justify-between items-start mb-4">
                            <p className="text-xs uppercase tracking-wider font-bold text-slate-300">Leave Balance</p>
                            <span className="material-symbols-outlined text-emerald-400 bg-emerald-500/15 border border-emerald-500/30 p-2 rounded-xl text-[20px]">beach_access</span>
                        </div>
                        <div className="flex items-baseline space-x-2">
                            <h3 className="text-4xl font-headline font-bold text-white">{leaveBal}</h3>
                            <span className="text-xs text-slate-300 font-semibold">Days Available</span>
                        </div>
                        <div className="mt-3 h-1.5 w-full bg-slate-800 rounded-full overflow-hidden">
                            <div className="h-full bg-emerald-400 w-[67%] rounded-full shadow-[0_0_8px_rgba(52,211,153,0.8)]"></div>
                        </div>
                        <p className="text-xs text-emerald-300 font-semibold mt-2.5">Casual & Medical Leave</p>
                    </div>

                    {/* Stat 4 */}
                    <div className="bg-[#0F172A] border border-slate-700/80 hover:border-indigo-500/50 rounded-2xl p-5 shadow-lg relative overflow-hidden group transition-all">
                        <div className="flex justify-between items-start mb-4">
                            <p className="text-xs uppercase tracking-wider font-bold text-slate-300">Attendance Rate</p>
                            <span className="material-symbols-outlined text-indigo-400 bg-indigo-500/15 border border-indigo-500/30 p-2 rounded-xl text-[20px]">check_circle</span>
                        </div>
                        <div className="flex items-baseline space-x-2">
                            <h3 className="text-4xl font-headline font-bold text-white">{attRate}</h3>
                            <span className="text-xs text-emerald-400 font-bold bg-emerald-500/10 px-2 py-0.5 rounded-full border border-emerald-500/30">+2%</span>
                        </div>
                        <div className="mt-3 h-1.5 w-full bg-slate-800 rounded-full overflow-hidden">
                            <div className="h-full bg-indigo-500 w-[94%] rounded-full shadow-[0_0_8px_rgba(99,102,241,0.8)]"></div>
                        </div>
                        <p className="text-xs text-slate-300 font-medium mt-2.5">Current Month Average</p>
                    </div>
                </div>

                {/* Main Content Grid: Schedule (Left 2 cols) + Quick Actions/Widgets (Right 1 col) */}
                <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    {/* Schedule Table */}
                    <div className="lg:col-span-2 bg-[#0F172A] border border-slate-700/80 rounded-2xl shadow-lg flex flex-col h-full min-h-[400px] overflow-hidden">
                        <div className="p-5 bg-[#1E293B]/70 border-b border-slate-700 flex justify-between items-center">
                            <div>
                                <h3 className="text-lg font-headline font-bold text-white">Today's Class Schedule</h3>
                                <p className="text-xs text-slate-300 mt-0.5">Assigned lecture rooms and sections</p>
                            </div>
                            <Link href="/staff/schedule" className="px-3 py-1.5 rounded-xl bg-cyan-500/15 hover:bg-cyan-500/25 border border-cyan-500/30 text-xs text-cyan-300 font-bold flex items-center transition-colors">
                                Full Week
                                <span className="material-symbols-outlined text-[16px] ml-1">arrow_forward</span>
                            </Link>
                        </div>
                        <div className="p-0 flex-1 overflow-x-auto">
                            <table className="w-full text-left border-collapse">
                                <thead>
                                    <tr className="bg-slate-800/90 text-xs uppercase tracking-wider text-slate-200 font-bold border-b border-slate-700">
                                        <th className="p-4 w-36">Time</th>
                                        <th className="p-4">Subject / Course</th>
                                        <th className="p-4">Room / Location</th>
                                        <th className="p-4 text-right pr-6">Status</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-slate-800 text-sm">
                                    {schedulesList.map((row, idx) => (
                                        <tr key={idx} className="hover:bg-slate-800/50 transition-colors">
                                            <td className="p-4 font-mono font-bold text-cyan-300 text-xs">{row.time}</td>
                                            <td className="p-4">
                                                <p className="font-bold text-white">{row.subject}</p>
                                                <p className="text-xs text-slate-400 font-medium mt-0.5">{row.code}</p>
                                            </td>
                                            <td className="p-4 font-medium text-slate-200">
                                                <span className="flex items-center gap-1">
                                                    <span className="material-symbols-outlined text-[16px] text-slate-400">location_on</span>
                                                    {row.location}
                                                </span>
                                            </td>
                                            <td className="p-4 text-right pr-6">
                                                <span className={`inline-flex items-center px-3 py-1 rounded-full text-xs font-bold ${
                                                    row.status === 'Done' ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-500/30' :
                                                    row.status === 'Ongoing' ? 'bg-cyan-500/15 text-cyan-300 border border-cyan-500/40 shadow-[0_0_10px_rgba(0,163,255,0.2)]' :
                                                    'bg-indigo-500/15 text-indigo-300 border border-indigo-500/30'
                                                }`}>
                                                    {row.animate && <span className="w-2 h-2 rounded-full bg-cyan-400 animate-pulse mr-1.5"></span>}
                                                    {row.status}
                                                </span>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {/* Right Column: Quick Actions & Notifications */}
                    <div className="flex flex-col space-y-6">
                        {/* Quick Actions Grid */}
                        <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl p-5 shadow-lg">
                            <h3 className="text-xs font-headline font-bold text-slate-300 mb-4 uppercase tracking-wider">Quick Actions</h3>
                            <div className="grid grid-cols-2 gap-3.5">
                                <Link href="/staff/attendance" className="flex flex-col items-center justify-center p-4 rounded-xl bg-[#1E293B] border border-slate-700 hover:border-cyan-500/50 hover:bg-[#1E293B]/80 transition-all group text-center shadow-sm">
                                    <div className="w-11 h-11 rounded-xl bg-cyan-500/15 border border-cyan-500/30 flex items-center justify-center mb-2.5 text-cyan-300 group-hover:scale-105 transition-transform">
                                        <span className="material-symbols-outlined text-2xl">how_to_reg</span>
                                    </div>
                                    <span className="text-xs font-bold text-white group-hover:text-cyan-300 transition-colors">Mark Attendance</span>
                                </Link>

                                <Link href="/staff/leave" className="flex flex-col items-center justify-center p-4 rounded-xl bg-[#1E293B] border border-slate-700 hover:border-amber-500/50 hover:bg-[#1E293B]/80 transition-all group text-center shadow-sm">
                                    <div className="w-11 h-11 rounded-xl bg-amber-500/15 border border-amber-500/30 flex items-center justify-center mb-2.5 text-amber-300 group-hover:scale-105 transition-transform">
                                        <span className="material-symbols-outlined text-2xl">event_busy</span>
                                    </div>
                                    <span className="text-xs font-bold text-white group-hover:text-amber-300 transition-colors">Apply Leave</span>
                                </Link>

                                <Link href="/staff/schedule" className="flex flex-col items-center justify-center p-4 rounded-xl bg-[#1E293B] border border-slate-700 hover:border-indigo-500/50 hover:bg-[#1E293B]/80 transition-all group text-center shadow-sm">
                                    <div className="w-11 h-11 rounded-xl bg-indigo-500/15 border border-indigo-500/30 flex items-center justify-center mb-2.5 text-indigo-300 group-hover:scale-105 transition-transform">
                                        <span className="material-symbols-outlined text-2xl">calendar_month</span>
                                    </div>
                                    <span className="text-xs font-bold text-white group-hover:text-indigo-300 transition-colors">View Timetable</span>
                                </Link>

                                <Link href="/staff/materials" className="flex flex-col items-center justify-center p-4 rounded-xl bg-[#1E293B] border border-slate-700 hover:border-purple-500/50 hover:bg-[#1E293B]/80 transition-all group text-center shadow-sm">
                                    <div className="w-11 h-11 rounded-xl bg-purple-500/15 border border-purple-500/30 flex items-center justify-center mb-2.5 text-purple-300 group-hover:scale-105 transition-transform">
                                        <span className="material-symbols-outlined text-2xl">cloud_upload</span>
                                    </div>
                                    <span className="text-xs font-bold text-white group-hover:text-purple-300 transition-colors">Upload Material</span>
                                </Link>
                            </div>
                        </div>

                        {/* Recent Notifications */}
                        <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl p-5 shadow-lg flex-1">
                            <div className="flex justify-between items-center mb-4 pb-2 border-b border-slate-800">
                                <h3 className="text-xs font-headline font-bold text-slate-300 uppercase tracking-wider">Recent Announcements</h3>
                                <Link href="/staff/notifications" className="text-cyan-400 hover:text-cyan-300 text-xs font-semibold">View All</Link>
                            </div>
                            <div className="space-y-3.5">
                                {notifsList.map(n => (
                                    <div key={n.id} className="flex items-start space-x-3 p-2.5 rounded-xl bg-[#1E293B]/60 border border-slate-800 hover:border-slate-700 transition-colors">
                                        <div className="w-8 h-8 rounded-lg bg-cyan-500/15 border border-cyan-500/30 flex items-center justify-center text-cyan-300 shrink-0 mt-0.5">
                                            <span className="material-symbols-outlined text-[17px]">{n.icon}</span>
                                        </div>
                                        <div className="min-w-0 flex-1">
                                            <p className="text-xs font-bold text-white truncate">{n.title}</p>
                                            <p className="text-[11px] text-slate-300 mt-0.5 line-clamp-2">{n.text}</p>
                                            <p className="text-[10px] text-slate-400 mt-1 font-mono">{n.time}</p>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </div>
                </div>

                {/* Deadlines Section */}
                <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl p-6 shadow-lg">
                    <div className="flex justify-between items-center mb-5 pb-3 border-b border-slate-800">
                        <div>
                            <h3 className="text-lg font-headline font-bold text-white">Upcoming Academic Deadlines & Milestones</h3>
                            <p className="text-xs text-slate-300 mt-0.5">Key dates for grade submissions, reports, and evaluations</p>
                        </div>
                    </div>
                    <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                        {deadlinesList.map((item, idx) => (
                            <div key={idx} className="bg-[#1E293B] border border-slate-700 hover:border-cyan-500/40 p-5 rounded-2xl transition-all group shadow-sm">
                                <div className="flex justify-between items-start mb-2.5">
                                    <h4 className="text-sm font-bold text-white group-hover:text-cyan-300 transition-colors">{item.title}</h4>
                                    <span className={`text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider ${
                                        item.statusColor === 'red' ? 'bg-red-500/15 text-red-300 border border-red-500/30' :
                                        item.statusColor === 'amber' ? 'bg-amber-500/15 text-amber-300 border border-amber-500/30' :
                                        'bg-slate-700 text-slate-200 border border-slate-600'
                                    }`}>
                                        {item.status}
                                    </span>
                                </div>
                                <p className="text-xs text-slate-300 mb-4 line-clamp-2">{item.desc}</p>
                                <div className="flex items-center text-xs text-cyan-300 font-bold bg-[#0F172A] px-3 py-1.5 rounded-xl border border-slate-800 w-fit">
                                    <span className="material-symbols-outlined text-[15px] mr-1.5 text-cyan-400">event</span>
                                    {item.date}
                                </div>
                            </div>
                        ))}
                    </div>
                </div>
            </div>
        </StaffLayout>
    );
}
