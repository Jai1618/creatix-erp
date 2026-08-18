import React from 'react';
import { Link, usePage } from '@inertiajs/react';
import StaffLayout from '@/Layouts/StaffLayout';

export default function Dashboard() {
    const { auth } = usePage().props;
    const user = auth?.user;
    const userName = user?.name || 'Rahul Verma';

    const todayDateStr = new Date().toLocaleDateString('en-US', {
        weekday: 'long', year: 'numeric', month: 'long', day: 'numeric'
    });

    const scheduleRows = [
        { time: '09:00 - 10:30', subject: 'Data Structures & Algorithms', code: 'CS-301 • Section A', location: 'Block B, Room 204', status: 'Done', color: 'emerald' },
        { time: '11:00 - 12:30', subject: 'Database Management Systems', code: 'CS-304 • Section B', location: 'Main Lab, Floor 1', status: 'Ongoing', color: 'accent', animate: true },
        { time: '14:00 - 15:00', subject: 'Department Sync & Curriculum Meeting', code: 'Weekly Sync', location: 'Conference Room C', status: 'Upcoming', color: 'primary' },
        { time: '15:30 - 17:00', subject: 'Student Mentoring Session', code: 'Final Year Projects', location: 'Staff Cabin 12', status: 'Upcoming', color: 'primary' },
    ];

    const notifications = [
        { id: 1, title: 'Faculty Meeting Rescheduled', text: "Tomorrow's sync moved to 3:00 PM in Main Hall.", time: '10 mins ago', icon: 'campaign', color: 'blue' },
        { id: 2, title: 'Leave Application Approved', text: 'Your casual leave request for Oct 26 has been approved.', time: '2 hours ago', icon: 'fact_check', color: 'emerald' },
        { id: 3, title: 'New Assignments Submitted', text: "15 students submitted 'DSA Assignment 2'.", time: 'Yesterday', icon: 'assignment_add', color: 'indigo' },
    ];

    const deadlines = [
        { title: 'Mid-Term Grades Submission', status: 'Due Soon', statusColor: 'red', date: 'Oct 26, 2023', desc: 'Finalize and upload all mid-term grades for CS-301 and CS-304 to central portal.' },
        { title: 'Research Proposal Draft', status: 'Pending', statusColor: 'amber', date: 'Oct 30, 2023', desc: 'Submit draft for the upcoming AI in Education conference paper.' },
        { title: 'Department Review Meeting', status: 'Scheduled', statusColor: 'slate', date: 'Nov 02, 2023', desc: 'Monthly curriculum review and planning for next semester.' },
    ];

    return (
        <StaffLayout activePage="dashboard" pageTitle="Staff Dashboard">
            <div className="max-w-7xl mx-auto space-y-8 pb-8">
                {/* Hero Greeting */}
                <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div>
                        <p className="text-slate-400 text-sm font-medium mb-1">{todayDateStr}</p>
                        <h2 className="text-3xl font-headline font-bold text-white tracking-tight">
                            Good Morning, {userName.split(' ')[0]}! 👋
                        </h2>
                    </div>
                    <div className="flex items-center space-x-2 text-sm">
                        <span className="flex items-center text-cyan-400 bg-cyan-400/10 px-3 py-1.5 rounded-full border border-cyan-400/20">
                            <span className="w-2 h-2 rounded-full bg-cyan-400 animate-pulse mr-2"></span>
                            Online & Ready
                        </span>
                    </div>
                </div>

                {/* 4 Stats Cards (Bento style) */}
                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                    {/* Stat 1 */}
                    <div className="glass-card p-5 relative overflow-hidden group">
                        <div className="absolute top-0 right-0 -mr-4 -mt-4 w-24 h-24 bg-indigo-500/10 rounded-full blur-xl group-hover:bg-indigo-500/20 transition-all"></div>
                        <div className="flex justify-between items-start mb-4 relative z-10">
                            <p className="text-xs uppercase tracking-wider font-semibold text-slate-400">Today's Sessions</p>
                            <span className="material-symbols-outlined text-indigo-400 bg-indigo-500/10 p-1.5 rounded text-[20px]">school</span>
                        </div>
                        <div className="flex items-baseline space-x-2 relative z-10">
                            <h3 className="text-4xl font-headline font-bold text-white">4</h3>
                            <span className="text-xs text-slate-400 font-medium">Sessions</span>
                        </div>
                        <div className="mt-3 relative z-10 h-1 w-full bg-white/5 rounded-full overflow-hidden">
                            <div className="h-full bg-indigo-500 w-1/2 rounded-full"></div>
                        </div>
                        <p className="text-xs text-slate-400 mt-2 relative z-10">1 completed, 3 remaining</p>
                    </div>

                    {/* Stat 2 */}
                    <div className="glass-card p-5 relative overflow-hidden group">
                        <div className="absolute top-0 right-0 -mr-4 -mt-4 w-24 h-24 bg-amber-500/10 rounded-full blur-xl group-hover:bg-amber-500/20 transition-all"></div>
                        <div className="flex justify-between items-start mb-4 relative z-10">
                            <p className="text-xs uppercase tracking-wider font-semibold text-slate-400">Pending Tasks</p>
                            <span className="material-symbols-outlined text-amber-500 bg-amber-500/10 p-1.5 rounded text-[20px]">assignment_late</span>
                        </div>
                        <div className="flex items-baseline space-x-2 relative z-10">
                            <h3 className="text-4xl font-headline font-bold text-white">3</h3>
                            <span className="text-xs text-slate-400 font-medium">To Review</span>
                        </div>
                        <div className="mt-4 flex space-x-1 relative z-10">
                            <span className="w-1/3 h-1 bg-red-500/80 rounded-full"></span>
                            <span className="w-1/3 h-1 bg-amber-500/80 rounded-full"></span>
                            <span className="w-1/3 h-1 bg-white/10 rounded-full"></span>
                        </div>
                        <p className="text-xs text-red-400 mt-2 relative z-10 font-medium flex items-center">
                            <span className="material-symbols-outlined text-[14px] mr-1">priority_high</span>
                            1 high priority
                        </p>
                    </div>

                    {/* Stat 3 */}
                    <div className="glass-card p-5 relative overflow-hidden group">
                        <div className="absolute top-0 right-0 -mr-4 -mt-4 w-24 h-24 bg-emerald-500/10 rounded-full blur-xl group-hover:bg-emerald-500/20 transition-all"></div>
                        <div className="flex justify-between items-start mb-4 relative z-10">
                            <p className="text-xs uppercase tracking-wider font-semibold text-slate-400">Leave Balance</p>
                            <span className="material-symbols-outlined text-emerald-500 bg-emerald-500/10 p-1.5 rounded text-[20px]">beach_access</span>
                        </div>
                        <div className="flex items-baseline space-x-2 relative z-10">
                            <h3 className="text-4xl font-headline font-bold text-white">12</h3>
                            <span className="text-xs text-slate-400 font-medium">Days</span>
                        </div>
                        <div className="mt-4 flex space-x-2 relative z-10">
                            <span className="px-2 py-0.5 rounded text-[10px] font-semibold bg-white/5 text-slate-300">8 Casual</span>
                            <span className="px-2 py-0.5 rounded text-[10px] font-semibold bg-white/5 text-slate-300">4 Medical</span>
                        </div>
                    </div>

                    {/* Stat 4 */}
                    <div className="glass-card p-5 relative overflow-hidden group">
                        <div className="absolute top-0 right-0 -mr-4 -mt-4 w-24 h-24 bg-cyan-500/10 rounded-full blur-xl group-hover:bg-cyan-500/20 transition-all"></div>
                        <div className="flex justify-between items-start mb-4 relative z-10">
                            <p className="text-xs uppercase tracking-wider font-semibold text-slate-400">Attendance</p>
                            <span className="material-symbols-outlined text-cyan-400 bg-cyan-400/10 p-1.5 rounded text-[20px]">how_to_reg</span>
                        </div>
                        <div className="flex items-baseline space-x-2 relative z-10">
                            <h3 className="text-4xl font-headline font-bold text-white">94<span className="text-2xl text-slate-300">%</span></h3>
                        </div>
                        <div className="mt-2 relative z-10">
                            <p className="text-xs text-emerald-400 font-medium flex items-center">
                                <span className="material-symbols-outlined text-[14px] mr-1">trending_up</span>
                                +2% from last month
                            </p>
                        </div>
                        <div className="mt-3 h-6 flex items-end space-x-1 opacity-70">
                            <div className="w-full bg-cyan-400/40 h-[60%] rounded-t-sm"></div>
                            <div className="w-full bg-cyan-400/60 h-[75%] rounded-t-sm"></div>
                            <div className="w-full bg-cyan-400/50 h-[70%] rounded-t-sm"></div>
                            <div className="w-full bg-cyan-400/80 h-[90%] rounded-t-sm"></div>
                            <div className="w-full bg-cyan-400 h-[94%] rounded-t-sm shadow-[0_0_8px_rgba(6,182,212,0.5)]"></div>
                        </div>
                    </div>
                </div>

                {/* Main Content Grid: Schedule (Left 2 cols) + Quick Actions/Widgets (Right 1 col) */}
                <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    {/* Schedule Table */}
                    <div className="lg:col-span-2 glass-card flex flex-col h-full min-h-[400px]">
                        <div className="p-5 border-b border-white/5 flex justify-between items-center">
                            <h3 className="text-lg font-headline font-semibold text-white">My Today's Schedule</h3>
                            <Link href="/staff/schedule" className="text-xs text-indigo-400 hover:text-indigo-300 font-medium flex items-center transition-colors">
                                View Full Week
                                <span className="material-symbols-outlined text-[16px] ml-1">arrow_forward</span>
                            </Link>
                        </div>
                        <div className="p-0 flex-1 overflow-x-auto">
                            <table className="w-full text-left border-collapse">
                                <thead>
                                    <tr className="bg-white/5 text-xs uppercase tracking-wider text-slate-400 font-semibold">
                                        <th className="p-4 font-medium w-32">Time</th>
                                        <th className="p-4 font-medium">Subject / Task</th>
                                        <th className="p-4 font-medium">Room / Location</th>
                                        <th className="p-4 font-medium text-right pr-6">Status</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-white/5 text-sm">
                                    {scheduleRows.map((row, idx) => (
                                        <tr key={idx} className="hover:bg-white/[0.02] transition-colors">
                                            <td className="p-4 font-mono text-slate-300">{row.time}</td>
                                            <td className="p-4">
                                                <p className="font-semibold text-slate-200">{row.subject}</p>
                                                <p className="text-xs text-slate-400 mt-0.5">{row.code}</p>
                                            </td>
                                            <td className="p-4 text-slate-300">{row.location}</td>
                                            <td className="p-4 text-right pr-6">
                                                <span className={`inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium ${
                                                    row.status === 'Done' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' :
                                                    row.status === 'Ongoing' ? 'bg-cyan-500/10 text-cyan-400 border border-cyan-500/20' :
                                                    'bg-indigo-500/10 text-indigo-400 border border-indigo-500/20'
                                                }`}>
                                                    {row.animate && <span className="w-1.5 h-1.5 rounded-full bg-cyan-400 animate-pulse mr-1.5"></span>}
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
                        <div className="glass-card p-5">
                            <h3 className="text-sm font-headline font-semibold text-white mb-4 uppercase tracking-wider">Quick Actions</h3>
                            <div className="grid grid-cols-2 gap-3">
                                <Link href="/staff/attendance" className="flex flex-col items-center justify-center p-4 rounded-xl bg-[#1A1A2E]/50 border border-white/5 hover:bg-indigo-500/10 hover:border-indigo-500/30 transition-all group text-center">
                                    <div className="w-10 h-10 rounded-full bg-[#16213E] flex items-center justify-center mb-2 group-hover:bg-indigo-600 group-hover:text-white text-slate-300 transition-colors">
                                        <span className="material-symbols-outlined">how_to_reg</span>
                                    </div>
                                    <span className="text-xs font-medium text-slate-300 group-hover:text-white">Mark Attendance</span>
                                </Link>

                                <Link href="/staff/leave" className="flex flex-col items-center justify-center p-4 rounded-xl bg-[#1A1A2E]/50 border border-white/5 hover:bg-indigo-500/10 hover:border-indigo-500/30 transition-all group text-center">
                                    <div className="w-10 h-10 rounded-full bg-[#16213E] flex items-center justify-center mb-2 group-hover:bg-indigo-600 group-hover:text-white text-slate-300 transition-colors">
                                        <span className="material-symbols-outlined">event_busy</span>
                                    </div>
                                    <span className="text-xs font-medium text-slate-300 group-hover:text-white">Apply Leave</span>
                                </Link>

                                <Link href="/staff/schedule" className="flex flex-col items-center justify-center p-4 rounded-xl bg-[#1A1A2E]/50 border border-white/5 hover:bg-indigo-500/10 hover:border-indigo-500/30 transition-all group text-center">
                                    <div className="w-10 h-10 rounded-full bg-[#16213E] flex items-center justify-center mb-2 group-hover:bg-indigo-600 group-hover:text-white text-slate-300 transition-colors">
                                        <span className="material-symbols-outlined">calendar_month</span>
                                    </div>
                                    <span className="text-xs font-medium text-slate-300 group-hover:text-white">View Timetable</span>
                                </Link>

                                <Link href="/staff/materials" className="flex flex-col items-center justify-center p-4 rounded-xl bg-[#1A1A2E]/50 border border-white/5 hover:bg-purple-500/10 hover:border-purple-500/30 transition-all group text-center">
                                    <div className="w-10 h-10 rounded-full bg-[#16213E] flex items-center justify-center mb-2 group-hover:bg-purple-600 group-hover:text-white text-slate-300 transition-colors">
                                        <span className="material-symbols-outlined">cloud_upload</span>
                                    </div>
                                    <span className="text-xs font-medium text-slate-300 group-hover:text-white">Upload Material</span>
                                </Link>
                            </div>
                        </div>

                        {/* Recent Notifications */}
                        <div className="glass-card p-5 flex-1">
                            <div className="flex justify-between items-center mb-4">
                                <h3 className="text-sm font-headline font-semibold text-white uppercase tracking-wider">Recent Updates</h3>
                                <Link href="/staff/notifications" className="text-slate-400 hover:text-white text-xs">View All</Link>
                            </div>
                            <div className="space-y-4">
                                {notifications.map(n => (
                                    <div key={n.id} className="flex items-start space-x-3 group cursor-pointer">
                                        <div className="w-8 h-8 rounded-full bg-indigo-500/10 flex items-center justify-center text-indigo-400 shrink-0 mt-0.5">
                                            <span className="material-symbols-outlined text-[16px]">{n.icon}</span>
                                        </div>
                                        <div>
                                            <p className="text-sm font-medium text-slate-200 group-hover:text-white transition-colors">{n.title}</p>
                                            <p className="text-xs text-slate-400 mt-0.5 line-clamp-1">{n.text}</p>
                                            <p className="text-[10px] text-slate-500 mt-1 font-medium">{n.time}</p>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </div>
                </div>

                {/* Deadlines Section */}
                <div className="glass-card p-5">
                    <h3 className="text-lg font-headline font-semibold text-white mb-4">Upcoming Deadlines & Milestones</h3>
                    <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                        {deadlines.map((item, idx) => (
                            <div key={idx} className="bg-[#1A1A2E]/50 border border-white/5 p-4 rounded-xl hover:border-indigo-500/30 transition-colors group">
                                <div className="flex justify-between items-start mb-2">
                                    <h4 className="text-sm font-semibold text-slate-200">{item.title}</h4>
                                    <span className={`text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider ${
                                        item.statusColor === 'red' ? 'bg-red-500/10 text-red-400 border border-red-500/20' :
                                        item.statusColor === 'amber' ? 'bg-amber-500/10 text-amber-400 border border-amber-500/20' :
                                        'bg-slate-500/10 text-slate-300 border border-slate-500/20'
                                    }`}>
                                        {item.status}
                                    </span>
                                </div>
                                <p className="text-xs text-slate-400 mb-4 line-clamp-2">{item.desc}</p>
                                <div className="flex items-center text-xs text-slate-300 font-medium">
                                    <span className="material-symbols-outlined text-[14px] mr-1 text-slate-400">event</span>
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
