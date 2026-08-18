import React, { useState } from 'react';
import StaffLayout from '@/Layouts/StaffLayout';

export default function Leave() {
    const [isModalOpen, setIsModalOpen] = useState(false);
    const [filterStatus, setFilterStatus] = useState('all');

    const leaveRequests = [
        { id: 1, type: 'Casual Leave', dates: 'Oct 26 - Oct 27 (2 Days)', reason: 'Personal work at hometown', status: 'Approved', statusColor: 'emerald', dateSubmitted: 'Oct 20, 2023' },
        { id: 2, type: 'Medical Leave', dates: 'Nov 04 (1 Day)', reason: 'Routine medical health checkup', status: 'Pending', statusColor: 'amber', dateSubmitted: 'Oct 23, 2023' },
        { id: 3, type: 'Earned Leave', dates: 'Sep 12 - Sep 15 (4 Days)', reason: 'Family vacation trip', status: 'Approved', statusColor: 'emerald', dateSubmitted: 'Sep 01, 2023' },
        { id: 4, type: 'Casual Leave', dates: 'Aug 02 (1 Day)', reason: 'Urgent household errand', status: 'Rejected', statusColor: 'red', dateSubmitted: 'Jul 28, 2023' },
    ];

    const filteredRequests = filterStatus === 'all' 
        ? leaveRequests 
        : leaveRequests.filter(r => r.status.toLowerCase() === filterStatus.toLowerCase());

    return (
        <StaffLayout activePage="leave" pageTitle="Leave Management">
            <div className="max-w-7xl mx-auto space-y-6">
                {/* Header & Submit Button */}
                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h2 className="font-headline text-2xl font-bold text-white">Leave Requests & Balance</h2>
                        <p className="text-slate-400 text-sm mt-1">Track leave quota, submit applications, and check approval status</p>
                    </div>
                    <button 
                        onClick={() => setIsModalOpen(true)}
                        className="flex items-center justify-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-sm rounded-xl shadow-lg shadow-indigo-500/20 transition-all cursor-pointer"
                    >
                        <span className="material-symbols-outlined text-[18px]">add</span>
                        Apply New Leave
                    </button>
                </div>

                {/* Leave Quota Cards */}
                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div className="glass-card p-5 flex items-center justify-between">
                        <div>
                            <p className="text-xs font-bold text-slate-400 uppercase tracking-wider">Casual Leave</p>
                            <h3 className="font-headline text-2xl font-bold text-white mt-1">8 / 12</h3>
                            <p className="text-xs text-indigo-400 mt-1">Days Available</p>
                        </div>
                        <div className="w-12 h-12 rounded-xl bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center text-indigo-400">
                            <span className="material-symbols-outlined text-2xl">event_available</span>
                        </div>
                    </div>

                    <div className="glass-card p-5 flex items-center justify-between">
                        <div>
                            <p className="text-xs font-bold text-slate-400 uppercase tracking-wider">Medical Leave</p>
                            <h3 className="font-headline text-2xl font-bold text-white mt-1">4 / 10</h3>
                            <p className="text-xs text-cyan-400 mt-1">Days Available</p>
                        </div>
                        <div className="w-12 h-12 rounded-xl bg-cyan-500/10 border border-cyan-500/20 flex items-center justify-center text-cyan-400">
                            <span className="material-symbols-outlined text-2xl">medical_services</span>
                        </div>
                    </div>

                    <div className="glass-card p-5 flex items-center justify-between">
                        <div>
                            <p className="text-xs font-bold text-slate-400 uppercase tracking-wider">Earned Leave</p>
                            <h3 className="font-headline text-2xl font-bold text-white mt-1">15 / 20</h3>
                            <p className="text-xs text-emerald-400 mt-1">Days Accumulated</p>
                        </div>
                        <div className="w-12 h-12 rounded-xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-400">
                            <span className="material-symbols-outlined text-2xl">beach_access</span>
                        </div>
                    </div>

                    <div className="glass-card p-5 flex items-center justify-between">
                        <div>
                            <p className="text-xs font-bold text-slate-400 uppercase tracking-wider">Pending Approval</p>
                            <h3 className="font-headline text-2xl font-bold text-amber-400 mt-1">1 Request</h3>
                            <p className="text-xs text-slate-400 mt-1">Awaiting HOD Signoff</p>
                        </div>
                        <div className="w-12 h-12 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400">
                            <span className="material-symbols-outlined text-2xl">pending_actions</span>
                        </div>
                    </div>
                </div>

                {/* Filter & History Table */}
                <div className="glass-card rounded-xl overflow-hidden">
                    <div className="px-6 py-4 border-b border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-[#16213E]/50">
                        <h3 className="font-headline font-bold text-white text-base">Leave Request History</h3>
                        <div className="flex gap-2">
                            {['all', 'pending', 'approved', 'rejected'].map(st => (
                                <button 
                                    key={st}
                                    onClick={() => setFilterStatus(st)}
                                    className={`px-3 py-1.5 rounded-lg text-xs font-semibold capitalize transition-all ${
                                        filterStatus === st 
                                            ? 'bg-indigo-600 text-white shadow-md' 
                                            : 'bg-white/5 text-slate-400 hover:text-white hover:bg-white/10'
                                    }`}
                                >
                                    {st}
                                </button>
                            ))}
                        </div>
                    </div>
                    <div className="overflow-x-auto">
                        <table className="w-full text-left text-xs">
                            <thead>
                                <tr className="bg-white/5 border-b border-white/5 text-slate-400 uppercase tracking-wider">
                                    <th className="px-6 py-3.5 font-bold">Leave Type</th>
                                    <th className="px-6 py-3.5 font-bold">Duration & Dates</th>
                                    <th className="px-6 py-3.5 font-bold">Reason</th>
                                    <th className="px-6 py-3.5 font-bold">Submitted Date</th>
                                    <th className="px-6 py-3.5 font-bold text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-white/5">
                                {filteredRequests.map(req => (
                                    <tr key={req.id} className="hover:bg-white/[0.02] transition-colors">
                                        <td className="px-6 py-4 font-bold text-white">{req.type}</td>
                                        <td className="px-6 py-4 text-slate-300 font-mono">{req.dates}</td>
                                        <td className="px-6 py-4 text-slate-400 max-w-xs truncate">{req.reason}</td>
                                        <td className="px-6 py-4 text-slate-500">{req.dateSubmitted}</td>
                                        <td className="px-6 py-4 text-right">
                                            <span className={`inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold capitalize ${
                                                req.statusColor === 'emerald' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' :
                                                req.statusColor === 'amber' ? 'bg-amber-500/10 text-amber-400 border border-amber-500/20' :
                                                'bg-red-500/10 text-red-400 border border-red-500/20'
                                            }`}>
                                                {req.status}
                                            </span>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </div>

                {/* MODAL: Apply New Leave */}
                {isModalOpen && (
                    <div className="fixed inset-0 z-50 flex items-center justify-center p-4">
                        <div className="absolute inset-0 bg-black/70 backdrop-blur-sm" onClick={() => setIsModalOpen(false)} />
                        <div className="relative w-full max-w-md bg-[#16213E] border border-white/10 rounded-2xl shadow-2xl z-10 space-y-4 p-6">
                            <div className="flex items-center justify-between pb-3 border-b border-white/10">
                                <h3 className="font-headline font-bold text-white text-base">Submit Leave Application</h3>
                                <button onClick={() => setIsModalOpen(false)} className="text-slate-400 hover:text-white">
                                    <span className="material-symbols-outlined">close</span>
                                </button>
                            </div>
                            <div className="space-y-4 text-xs">
                                <div>
                                    <label className="block text-slate-400 font-bold uppercase tracking-wider mb-2">Leave Category</label>
                                    <select className="w-full bg-[#1A1A2E] border border-white/10 rounded-xl px-3.5 py-2.5 text-white outline-none focus:border-indigo-500">
                                        <option>Casual Leave</option>
                                        <option>Medical Leave</option>
                                        <option>Earned Leave</option>
                                        <option>Duty Leave (OD)</option>
                                    </select>
                                </div>
                                <div className="grid grid-cols-2 gap-4">
                                    <div>
                                        <label className="block text-slate-400 font-bold uppercase tracking-wider mb-2">From Date</label>
                                        <input type="date" className="w-full bg-[#1A1A2E] border border-white/10 rounded-xl px-3 py-2 text-white outline-none focus:border-indigo-500"/>
                                    </div>
                                    <div>
                                        <label className="block text-slate-400 font-bold uppercase tracking-wider mb-2">To Date</label>
                                        <input type="date" className="w-full bg-[#1A1A2E] border border-white/10 rounded-xl px-3 py-2 text-white outline-none focus:border-indigo-500"/>
                                    </div>
                                </div>
                                <div>
                                    <label className="block text-slate-400 font-bold uppercase tracking-wider mb-2">Reason for Leave</label>
                                    <textarea rows="3" className="w-full bg-[#1A1A2E] border border-white/10 rounded-xl p-3 text-white resize-none outline-none focus:border-indigo-500" placeholder="State explicit reason..."></textarea>
                                </div>
                            </div>
                            <div className="flex gap-3 pt-3 border-t border-white/10">
                                <button onClick={() => setIsModalOpen(false)} className="w-1/2 py-2.5 bg-white/5 hover:bg-white/10 text-slate-300 rounded-xl font-semibold text-xs">Cancel</button>
                                <button onClick={() => setIsModalOpen(false)} className="w-1/2 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl font-bold text-xs shadow-lg shadow-indigo-500/20">Submit Application</button>
                            </div>
                        </div>
                    </div>
                )}
            </div>
        </StaffLayout>
    );
}
