import React, { useState } from 'react';
import { Link, router } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Dashboard({
    stats = [],
    attendanceChart = [],
    staffBreakdown = { total: 70, items: [] },
    recentActivities = [],
    quickReports = [],
    aiInsight = ''
}) {
    const [isModalOpen, setIsModalOpen] = useState(false);
    const currentDate = new Date().toLocaleDateString('en-IN', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });

    return (
        <AdminLayout activePage="dashboard" pageTitle="Dashboard">
            {/* Page Header */}
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                <div>
                    <h2 className="font-headline text-2xl lg:text-3xl font-bold text-white">Overview Dashboard</h2>
                    <p className="text-slate-400 text-sm mt-1 flex items-center gap-2">
                        <span className="material-symbols-outlined text-[16px]">calendar_today</span>
                        <span>{currentDate}</span>
                        &nbsp;·&nbsp; Real-time institute metrics
                    </p>
                </div>
                <div className="flex items-center gap-3">
                    <button className="flex items-center gap-2 px-4 py-2 rounded-lg bg-[#1A1A2E] border border-white/10 text-sm font-semibold hover:bg-white/5 transition-all">
                        <span className="material-symbols-outlined text-[16px]">calendar_today</span>Today
                    </button>
                    <button
                        onClick={() => setIsModalOpen(true)}
                        className="flex items-center gap-2 px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-bold shadow-lg shadow-indigo-500/20 hover:scale-[1.02] active:scale-95 transition-all"
                    >
                        <span className="material-symbols-outlined text-[16px]">add</span>New Enrollment
                    </button>
                </div>
            </div>

            {/* Stat Grid */}
            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6 mb-8">
                {stats.map((card, idx) => {
                    const color = card.color === 'primary' ? 'indigo' : card.color;
                    const trendColorClass = card.trendColor === 'success' ? 'text-emerald-400' : card.trendColor === 'warning' ? 'text-amber-400' : 'text-slate-400';
                    return (
                        <div key={idx} className="glass-card rounded-xl p-5 relative overflow-hidden group cursor-default">
                            <div className={`absolute -right-4 -top-4 w-20 h-20 bg-${color}-500/10 rounded-full blur-2xl group-hover:bg-${color}-500/20 transition-colors`}></div>
                            <div className="flex items-start justify-between">
                                <div>
                                    <p className="text-[11px] font-bold uppercase tracking-widest text-slate-400">{card.label}</p>
                                    <h3 className="font-headline text-3xl lg:text-4xl font-bold text-white mt-2 mb-2">{card.value}</h3>
                                    <div className={`flex items-center gap-1.5 ${trendColorClass}`}>
                                        <span className="material-symbols-outlined text-sm">{card.trendIcon}</span>
                                        <span className="text-xs font-semibold">{card.sub}</span>
                                    </div>
                                </div>
                                <div className={`p-2.5 bg-${color}-500/10 rounded-xl shrink-0`}>
                                    <span className={`material-symbols-outlined text-${color}-400 text-[22px]`}>{card.icon}</span>
                                </div>
                            </div>
                            {card.label === 'Student Attendance' && (
                                <div className="mt-3 w-full bg-white/5 h-1.5 rounded-full">
                                    <div className="bg-indigo-500 h-full rounded-full transition-all" style={{ width: `${card.value.replace('%', '')}%` }}></div>
                                </div>
                            )}
                        </div>
                    );
                })}
            </div>

            {/* Charts Row */}
            <div className="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                {/* Student Attendance Chart */}
                <div className="glass-card rounded-2xl p-6">
                    <div className="flex items-center justify-between mb-6">
                        <div>
                            <h4 className="font-headline text-lg font-bold text-white">Student Attendance</h4>
                            <p className="text-xs text-slate-500 mt-0.5">Weekly overview</p>
                        </div>
                        <select className="bg-[#1A1A2E] border border-white/10 text-slate-300 text-xs font-semibold rounded-lg px-3 py-1.5 focus:ring-indigo-500/50">
                            <option>Last 7 Days</option>
                            <option>Last 30 Days</option>
                            <option>This Month</option>
                        </select>
                    </div>
                    <div className="h-52 flex items-end justify-between gap-2">
                        {attendanceChart.map((bar, idx) => (
                            <div key={idx} className="flex-1 flex flex-col items-center gap-2 group">
                                <div
                                    className="w-full rounded-t-md relative transition-all duration-300 group-hover:brightness-125"
                                    style={{
                                        height: `${bar.pct}%`,
                                        background: bar.pct > 80 ? '#6366F1' : 'rgba(99,102,241,0.2)'
                                    }}
                                >
                                    {bar.pct > 0 && (
                                        <div className="absolute -top-8 left-1/2 -translate-x-1/2 opacity-0 group-hover:opacity-100 transition-opacity bg-indigo-600 text-white text-[10px] px-2 py-1 rounded font-bold whitespace-nowrap">
                                            {bar.pct}%
                                        </div>
                                    )}
                                </div>
                                <span className="text-[10px] font-semibold text-slate-500">{bar.day}</span>
                            </div>
                        ))}
                    </div>
                </div>

                {/* Staff Attendance Donut */}
                <div className="glass-card rounded-2xl p-6">
                    <div className="flex items-center justify-between mb-6">
                        <div>
                            <h4 className="font-headline text-lg font-bold text-white">Staff Breakdown</h4>
                            <p className="text-xs text-slate-500 mt-0.5">Today's status</p>
                        </div>
                        <div className="flex items-center gap-3 text-[10px] font-bold uppercase tracking-wider">
                            <span className="flex items-center gap-1 text-emerald-400"><span className="w-2 h-2 rounded-full bg-emerald-400"></span>Present</span>
                            <span className="flex items-center gap-1 text-amber-400"><span className="w-2 h-2 rounded-full bg-amber-400"></span>Late</span>
                            <span className="flex items-center gap-1 text-red-400"><span className="w-2 h-2 rounded-full bg-red-400"></span>Absent</span>
                        </div>
                    </div>
                    <div className="flex items-center gap-8">
                        <div className="relative w-40 h-40 shrink-0">
                            <svg className="w-full h-full -rotate-90" viewBox="0 0 36 36">
                                <circle cx="18" cy="18" r="15.9155" fill="transparent" stroke="rgba(255,255,255,0.05)" strokeWidth="3.5"/>
                                <circle cx="18" cy="18" r="15.9155" fill="transparent" stroke="#10B981" strokeWidth="3.5" strokeDasharray="75 25" strokeDashoffset="0"/>
                                <circle cx="18" cy="18" r="15.9155" fill="transparent" stroke="#F59E0B" strokeWidth="3.5" strokeDasharray="15 85" strokeDashoffset="-75"/>
                                <circle cx="18" cy="18" r="15.9155" fill="transparent" stroke="#EF4444" strokeWidth="3.5" strokeDasharray="10 90" strokeDashoffset="-90"/>
                            </svg>
                            <div className="absolute inset-0 flex flex-col items-center justify-center">
                                <span className="font-headline text-3xl font-bold text-white">{staffBreakdown.total || 70}</span>
                                <span className="text-[9px] font-bold text-slate-500 uppercase tracking-wider">Total</span>
                            </div>
                        </div>
                        <div className="flex-1 space-y-3">
                            {(staffBreakdown.items || []).map((item, idx) => (
                                <div key={idx}>
                                    <div className="flex justify-between items-center mb-1">
                                        <span className="text-xs text-slate-400 font-medium">{item.label}</span>
                                        <span className="text-xs font-bold text-white">{item.val}</span>
                                    </div>
                                    <div className="w-full bg-white/5 h-1.5 rounded-full">
                                        <div className={`bg-${item.color}-400 h-full rounded-full`} style={{ width: `${item.pct}%` }}></div>
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>
                </div>
            </div>

            {/* Activity & Reports */}
            <div className="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">
                {/* Recent Activities */}
                <div className="glass-card rounded-2xl p-6 xl:col-span-2">
                    <div className="flex items-center justify-between mb-6">
                        <h4 className="font-headline text-lg font-bold text-white">Recent Activities</h4>
                        <Link href="/admin/audit" className="text-xs font-bold text-indigo-400 hover:underline underline-offset-4">View All Logs</Link>
                    </div>
                    <div className="space-y-4">
                        {recentActivities.map((act, idx) => {
                            const actColor = act.color || 'indigo';
                            return (
                                <div key={idx} className="flex gap-3 items-start group">
                                    <div className={`mt-0.5 w-9 h-9 rounded-full bg-${actColor}-500/15 flex items-center justify-center shrink-0 group-hover:bg-${actColor}-500/25 transition-colors`}>
                                        <span className={`material-symbols-outlined text-${actColor}-400 text-[18px]`}>{act.icon || 'info'}</span>
                                    </div>
                                    <div className="flex-1 min-w-0">
                                        <div className="flex items-center justify-between gap-2">
                                            <p className="text-sm font-bold text-slate-200 truncate">{act.title || 'System Event'}</p>
                                            <span className="text-[10px] text-slate-600 shrink-0">{act.time || 'Just now'}</span>
                                        </div>
                                        <p className="text-xs text-slate-500 mt-0.5">{act.desc || ''}</p>
                                    </div>
                                </div>
                            );
                        })}
                    </div>
                </div>

                {/* Quick Reports + AI Insight */}
                <div className="glass-card rounded-2xl p-6 flex flex-col">
                    <h4 className="font-headline text-lg font-bold text-white mb-5">Quick Reports</h4>
                    <div className="space-y-3 flex-1">
                        {quickReports.map((rep, idx) => (
                            <button key={idx} className={`w-full flex items-center justify-between p-3 rounded-xl bg-[#16213E] border border-white/5 hover:border-${rep.color}-500/40 group transition-all`}>
                                <div className="flex items-center gap-3">
                                    <div className={`w-9 h-9 rounded-lg bg-${rep.color}-500/10 flex items-center justify-center text-${rep.color}-400 shrink-0`}>
                                        <span className="material-symbols-outlined text-[18px]">{rep.icon}</span>
                                    </div>
                                    <div className="text-left">
                                        <p className="text-sm font-bold text-slate-200">{rep.label}</p>
                                        <p className="text-[10px] text-slate-500">{rep.size}</p>
                                    </div>
                                </div>
                                <span className={`material-symbols-outlined text-slate-500 group-hover:text-${rep.color}-400 transition-colors`}>download</span>
                            </button>
                        ))}
                    </div>

                    {/* AI Insight Card */}
                    <div className="mt-5 p-4 rounded-xl bg-gradient-to-br from-indigo-600 to-violet-700 relative overflow-hidden">
                        <div className="absolute -right-4 -top-4 w-20 h-20 bg-white/10 rounded-full blur-2xl"></div>
                        <div className="flex items-center gap-2 mb-2">
                            <span className="material-symbols-outlined text-white text-[18px]" style={{ fontVariationSettings: "'FILL' 1" }}>auto_awesome</span>
                            <h5 className="text-sm font-bold text-white">AI Insight</h5>
                        </div>
                        <p className="text-xs text-indigo-100 leading-relaxed" dangerouslySetInnerHTML={{ __html: aiInsight }}></p>
                    </div>
                </div>
            </div>

            {/* Quick Actions Bar (Fixed Bottom Dock) */}
            <div className="fixed bottom-6 left-1/2 -translate-x-1/2 bg-[#16213E]/90 backdrop-blur-xl border border-white/15 px-4 py-2.5 rounded-full shadow-2xl shadow-black/60 flex items-center gap-2 z-30 transition-all">
                <button
                    onClick={() => setIsModalOpen(true)}
                    className="flex items-center gap-2 px-4 py-2 rounded-full bg-indigo-600 text-white text-xs font-bold hover:bg-indigo-500 hover:scale-105 active:scale-95 transition-all duration-200 shadow-lg shadow-indigo-500/30"
                >
                    <span className="material-symbols-outlined text-[16px]">add</span>Add Student
                </button>
                <div className="w-px h-5 bg-white/10 mx-1"></div>
                <Link
                    href="/admin/attendance/student"
                    className="flex items-center gap-2 px-3 py-2 rounded-full hover:bg-white/10 hover:text-white text-slate-300 text-xs font-semibold hover:scale-105 active:scale-95 transition-all duration-200"
                >
                    <span className="material-symbols-outlined text-[18px]">qr_code_2</span>
                    <span className="hidden sm:inline">QR Code</span>
                </Link>
                <Link
                    href="/admin/fees"
                    className="flex items-center gap-2 px-3 py-2 rounded-full hover:bg-white/10 hover:text-white text-slate-300 text-xs font-semibold hover:scale-105 active:scale-95 transition-all duration-200"
                >
                    <span className="material-symbols-outlined text-[18px]">account_balance_wallet</span>
                    <span className="hidden sm:inline">Collect Fee</span>
                </Link>
                <Link
                    href="/admin/crm/leads"
                    className="flex items-center gap-2 px-3 py-2 rounded-full hover:bg-white/10 hover:text-white text-slate-300 text-xs font-semibold hover:scale-105 active:scale-95 transition-all duration-200"
                >
                    <span className="material-symbols-outlined text-[18px]">contact_page</span>
                    <span className="hidden sm:inline">New Lead</span>
                </Link>
            </div>

            {/* CREATE ENROLLMENT MODAL */}
            {isModalOpen && (
                <div className="fixed inset-0 z-[60] flex items-center justify-center p-4">
                    <div className="modal-backdrop absolute inset-0" onClick={() => setIsModalOpen(false)}></div>
                    <div className="relative w-full max-w-xl bg-[#16213E] border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
                        <div className="flex items-center justify-between px-6 py-4 border-b border-white/10">
                            <div className="flex items-center gap-3">
                                <div className="w-9 h-9 bg-indigo-500/10 rounded-lg flex items-center justify-center">
                                    <span className="material-symbols-outlined text-indigo-400 text-[20px]">person_add</span>
                                </div>
                                <div>
                                    <h3 className="font-headline font-bold text-white text-base">New Student Enrollment</h3>
                                    <p class="text-xs text-slate-500">Fill in the details to register a new student</p>
                                </div>
                            </div>
                            <button onClick={() => setIsModalOpen(false)} className="text-slate-400 hover:text-white hover:bg-white/5 p-1.5 rounded-lg transition-all">
                                <span className="material-symbols-outlined">close</span>
                            </button>
                        </div>
                        <div className="px-6 py-5 space-y-4">
                            <div className="grid grid-cols-2 gap-4">
                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">First Name *</label>
                                    <input type="text" placeholder="Rahul" className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-indigo-500/50 focus:border-indigo-500/40 transition-all placeholder-slate-600"/>
                                </div>
                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Last Name *</label>
                                    <input type="text" placeholder="Sharma" className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-indigo-500/50 focus:border-indigo-500/40 transition-all placeholder-slate-600"/>
                                </div>
                            </div>
                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Email *</label>
                                <input type="email" placeholder="rahul@example.com" className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-indigo-500/50 focus:border-indigo-500/40 transition-all placeholder-slate-600"/>
                            </div>
                            <div className="grid grid-cols-2 gap-4">
                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Phone *</label>
                                    <input type="tel" placeholder="+91 9876543210" className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-indigo-500/50 focus:border-indigo-500/40 transition-all placeholder-slate-600"/>
                                </div>
                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Course *</label>
                                    <select className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-indigo-500/50 transition-all">
                                        <option value="">Select Course</option>
                                        <option>Full Stack Development</option>
                                        <option>Data Science Pro</option>
                                        <option>UI/UX Design</option>
                                        <option>Cloud Computing</option>
                                        <option>Python Programming</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div className="flex items-center justify-between px-6 py-4 border-t border-white/10">
                            <button onClick={() => setIsModalOpen(false)} className="px-4 py-2 text-sm font-semibold text-slate-400 hover:text-white hover:bg-white/5 rounded-lg transition-all">Cancel</button>
                            <div className="flex gap-3">
                                <button className="px-4 py-2 text-sm font-semibold border border-indigo-500/30 text-indigo-400 rounded-lg hover:bg-indigo-500/10 transition-all">Save Draft</button>
                                <button
                                    onClick={() => {
                                        setIsModalOpen(false);
                                    }}
                                    className="px-5 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all"
                                >
                                    Enroll Student
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            )}
        </AdminLayout>
    );
}
