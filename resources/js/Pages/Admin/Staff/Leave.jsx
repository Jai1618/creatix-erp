import React, { useState } from 'react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Leave() {
    const [isRequestOpen, setIsRequestOpen] = useState(false);

    return (
        <AdminLayout activePage="staff-leave" pageTitle="Leave Management">
            <div className="flex items-center justify-between mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Leave Management</h2>
                    <p className="text-slate-400 text-sm mt-1">Review and approve leave requests from staff and teachers</p>
                </div>
                <button
                    onClick={() => setIsRequestOpen(true)}
                    className="flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all"
                >
                    <span className="material-symbols-outlined text-[16px]">add</span>Submit Request
                </button>
            </div>

            {/* Leave Stats */}
            <div className="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                {[
                    ['Pending Requests', '3', 'pending_actions', 'amber'],
                    ['Approved This Month', '14', 'check_circle', 'emerald'],
                    ['Rejected', '1', 'cancel', 'red'],
                    ['Total Staff on Leave', '2', 'groups', 'indigo'],
                ].map(([l, v, i, c], idx) => (
                    <div key={idx} className="glass-card rounded-xl p-5 flex items-center gap-4 cursor-default">
                        <div className={`w-12 h-12 bg-${c}-500/10 rounded-xl flex items-center justify-center`}>
                            <span className={`material-symbols-outlined text-${c}-400 text-2xl`}>{i}</span>
                        </div>
                        <div>
                            <p className="text-xs font-bold uppercase tracking-wider text-slate-400">{l}</p>
                            <p className="font-headline text-2xl font-bold text-white">{v}</p>
                        </div>
                    </div>
                ))}
            </div>

            {/* Table */}
            <div className="glass-card rounded-xl overflow-hidden">
                <div className="px-5 py-4 border-b border-white/10 bg-[#1A1A2E]/50 flex items-center justify-between">
                    <h4 className="font-headline font-bold text-white text-sm">Leave Requests Queue</h4>
                </div>
                <table className="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr className="bg-[#1A1A2E]/30 border-b border-white/5">
                            {['Staff Member', 'Department', 'Leave Type', 'Duration', 'Status', 'Actions'].map((h, i) => (
                                <th key={i} className="px-5 py-3 font-bold uppercase tracking-wider text-slate-400">{h}</th>
                            ))}
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-white/5">
                        {[
                            ['Ms. Priya Nair', 'Design', 'Casual Leave', '2 Days (24 - 25 Jul)', 'pending', 'amber'],
                            ['Rajan Mehta', 'Infrastructure', 'Sick Leave', '1 Day (Today)', 'approved', 'emerald'],
                            ['Dr. Rajesh Kumar', 'Development', 'Privilege Leave', '5 Days (01 - 05 Aug)', 'pending', 'amber'],
                        ].map(([name, dept, type, dur, status, c], idx) => (
                            <tr key={idx} className="hover:bg-white/3">
                                <td className="px-5 py-3.5 font-bold text-white">{name}</td>
                                <td className="px-5 py-3.5 text-slate-400">{dept}</td>
                                <td className="px-5 py-3.5 text-slate-400">{type}</td>
                                <td className="px-5 py-3.5 text-slate-500 font-mono">{dur}</td>
                                <td className="px-5 py-3.5">
                                    <span className={`px-2.5 py-1 text-xs font-bold rounded-full bg-${c}-500/10 text-${c}-400 border border-${c}-500/20 capitalize`}>
                                        {status}
                                    </span>
                                </td>
                                <td className="px-5 py-3.5">
                                    {status === 'pending' ? (
                                        <div className="flex gap-2">
                                            <button className="px-2.5 py-1 bg-emerald-500/10 hover:bg-emerald-500/20 text-emerald-400 rounded font-bold transition-all">Approve</button>
                                            <button className="px-2.5 py-1 bg-red-500/10 hover:bg-red-500/20 text-red-400 rounded font-bold transition-all">Reject</button>
                                        </div>
                                    ) : (
                                        <span className="text-slate-600">—</span>
                                    )}
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>

            {/* REQUEST LEAVE MODAL */}
            {isRequestOpen && (
                <div className="fixed inset-0 z-[60] flex items-center justify-center p-4">
                    <div className="modal-backdrop absolute inset-0 bg-black/60" onClick={() => setIsRequestOpen(false)}></div>
                    <div className="relative w-full max-w-md bg-[#16213E] border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
                        <div className="flex items-center justify-between px-6 py-4 border-b border-white/10">
                            <h3 className="font-headline font-bold text-white text-base">Submit Leave Request</h3>
                            <button onClick={() => setIsRequestOpen(false)} className="text-slate-400 hover:text-white p-1.5 rounded-lg"><span className="material-symbols-outlined">close</span></button>
                        </div>
                        <div className="px-6 py-5 space-y-4">
                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Staff Member</label>
                                <select className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white"><option>Dr. Rajesh Kumar</option><option>Ms. Priya Nair</option></select>
                            </div>
                        </div>
                        <div className="flex justify-between px-6 py-4 border-t border-white/10">
                            <button onClick={() => setIsRequestOpen(false)} className="px-4 py-2 text-sm text-slate-400 hover:text-white rounded-lg">Cancel</button>
                            <button onClick={() => setIsRequestOpen(false)} className="px-5 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Submit</button>
                        </div>
                    </div>
                </div>
            )}
        </AdminLayout>
    );
}
