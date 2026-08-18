import React from 'react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Staff() {
    return (
        <AdminLayout activePage="staff-att" pageTitle="Staff Attendance">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Staff Attendance Log</h2>
                    <p className="text-slate-400 text-sm mt-1">Review check-in timestamps and logs for institute staff members</p>
                </div>
                <div className="flex gap-3">
                    <button className="px-4 py-2 bg-[#1A1A2E] border border-white/10 text-slate-300 text-sm font-semibold rounded-lg hover:bg-white/5 transition-all">
                        <span className="material-symbols-outlined text-[16px] inline mr-1">download</span>Export
                    </button>
                </div>
            </div>

            {/* Stats */}
            <div className="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                {[
                    ['Present Today', '22 Staff', 'check_circle', 'emerald'],
                    ['Late', '1 Staff', 'schedule', 'amber'],
                    ['Absent', '1 Staff', 'cancel', 'red'],
                    ['Avg Rate', '94%', 'bar_chart', 'indigo'],
                ].map(([l, v, i, c], idx) => (
                    <div key={idx} className="glass-card rounded-xl p-5 flex items-center gap-4 cursor-default">
                        <div className={`p-2.5 bg-${c}-500/10 rounded-xl`}>
                            <span className={`material-symbols-outlined text-${c}-400 text-[22px]`}>{i}</span>
                        </div>
                        <div>
                            <p className="text-[11px] font-bold uppercase tracking-wider text-slate-400">{l}</p>
                            <h3 className="font-headline text-2xl font-bold text-white">{v}</h3>
                        </div>
                    </div>
                ))}
            </div>

            {/* Staff Logs Table */}
            <div className="glass-card rounded-xl overflow-hidden">
                <div className="px-5 py-4 border-b border-white/10 bg-[#1A1A2E]/50">
                    <h4 className="font-headline font-bold text-white text-sm">Daily Logs</h4>
                </div>
                <table className="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr className="bg-[#1A1A2E]/30 border-b border-white/5">
                            {['Staff Member', 'Department', 'Check-In', 'Check-Out', 'Status'].map((h, i) => (
                                <th key={i} className="px-5 py-3 font-bold uppercase tracking-wider text-slate-400">{h}</th>
                            ))}
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-white/5">
                        {[
                            ['Dr. Rajesh Kumar', 'Development', '10:02 AM', '—', 'present', 'emerald'],
                            ['Prof. Anita Sharma', 'Analytics', '10:15 AM', '—', 'present', 'emerald'],
                            ['Vikram Singh', 'AI/ML', '10:30 AM', '—', 'present', 'emerald'],
                            ['Ms. Priya Nair', 'Design', '—', '—', 'absent', 'red'],
                        ].map(([name, dept, checkIn, checkOut, status, c], idx) => (
                            <tr key={idx} className="hover:bg-white/3">
                                <td className="px-5 py-3.5 font-bold text-white">{name}</td>
                                <td className="px-5 py-3.5 text-slate-400">{dept}</td>
                                <td className="px-5 py-3.5 text-slate-400 font-mono">{checkIn}</td>
                                <td className="px-5 py-3.5 text-slate-400 font-mono">{checkOut}</td>
                                <td className="px-5 py-3.5">
                                    <span className={`px-2.5 py-1 text-xs font-bold rounded-full bg-${c}-500/10 text-${c}-400 border border-${c}-500/20 capitalize`}>
                                        {status}
                                    </span>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </AdminLayout>
    );
}
