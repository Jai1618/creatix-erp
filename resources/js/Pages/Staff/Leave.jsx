import React, { useState } from 'react';
import { router, usePage } from '@inertiajs/react';
import StaffLayout from '@/Layouts/StaffLayout';

export default function Leave({ leaveRequests: initialRequests = [], quota = {} }) {
    const { errors } = usePage().props;
    const [isModalOpen, setIsModalOpen] = useState(false);
    const [filterStatus, setFilterStatus] = useState('all');
    const [isSubmitting, setIsSubmitting] = useState(false);

    const [form, setForm] = useState({
        type: 'Casual Leave',
        from_date: '',
        to_date: '',
        reason: '',
    });

    const leaveRequests = initialRequests.length > 0 ? initialRequests : [
        { id: 1, type: 'Casual Leave', dates: 'Oct 26 - Oct 27 (2 Days)', reason: 'Personal work at hometown', status: 'Approved', statusColor: 'emerald', dateSubmitted: 'Oct 20, 2026' },
        { id: 2, type: 'Medical Leave', dates: 'Nov 04 (1 Day)', reason: 'Routine medical health checkup', status: 'Pending', statusColor: 'amber', dateSubmitted: 'Oct 23, 2026' },
        { id: 3, type: 'Earned Leave', dates: 'Sep 12 - Sep 15 (4 Days)', reason: 'Family vacation trip', status: 'Approved', statusColor: 'emerald', dateSubmitted: 'Sep 01, 2026' },
        { id: 4, type: 'Casual Leave', dates: 'Aug 02 (1 Day)', reason: 'Urgent household errand', status: 'Rejected', statusColor: 'red', dateSubmitted: 'Jul 28, 2026' },
    ];

    const casualQuota = quota?.casual || { available: 8, total: 12 };
    const medicalQuota = quota?.medical || { available: 4, total: 10 };
    const earnedQuota = quota?.earned || { available: 15, total: 20 };
    const pendingCount = quota?.pending ?? 1;

    const filteredRequests = filterStatus === 'all' 
        ? leaveRequests 
        : leaveRequests.filter(r => r.status.toLowerCase() === filterStatus.toLowerCase());

    const handleSubmit = (e) => {
        e.preventDefault();
        setIsSubmitting(true);
        router.post('/staff/leave', form, {
            preserveScroll: true,
            onSuccess: () => {
                setIsModalOpen(false);
                setIsSubmitting(false);
                setForm({
                    type: 'Casual Leave',
                    from_date: '',
                    to_date: '',
                    reason: '',
                });
            },
            onError: () => setIsSubmitting(false),
        });
    };

    return (
        <StaffLayout activePage="leave" pageTitle="Leave Management">
            <div className="max-w-7xl mx-auto space-y-6">
                {/* Header & Submit Button */}
                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-6 rounded-2xl bg-[#0F172A] border border-slate-700/80 shadow-lg">
                    <div>
                        <h2 className="font-headline text-2xl font-bold text-white tracking-tight">Leave Quotas & Balance Overview</h2>
                        <p className="text-slate-300 text-sm mt-1">Track statutory leave allocations, apply for time off, and view HOD approvals</p>
                    </div>
                    <button 
                        onClick={() => setIsModalOpen(true)}
                        className="flex items-center justify-center gap-2 px-5 py-3 bg-cyan-600 hover:bg-cyan-500 text-white font-extrabold text-xs rounded-xl shadow-lg shadow-cyan-950/50 transition-all cursor-pointer shrink-0"
                    >
                        <span className="material-symbols-outlined text-[18px]">add</span>
                        Apply New Leave
                    </button>
                </div>

                {/* Leave Quota Cards */}
                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl p-5 shadow-lg flex items-center justify-between">
                        <div>
                            <p className="text-xs font-bold text-slate-300 uppercase tracking-wider">Casual Leave</p>
                            <h3 className="font-headline text-2xl font-bold text-white mt-1.5">{casualQuota.available} / {casualQuota.total}</h3>
                            <p className="text-xs text-cyan-400 font-bold mt-1">Days Available</p>
                        </div>
                        <div className="w-13 h-13 rounded-2xl bg-cyan-500/15 border border-cyan-500/30 flex items-center justify-center text-cyan-300">
                            <span className="material-symbols-outlined text-2xl">event_available</span>
                        </div>
                    </div>

                    <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl p-5 shadow-lg flex items-center justify-between">
                        <div>
                            <p className="text-xs font-bold text-slate-300 uppercase tracking-wider">Medical Leave</p>
                            <h3 className="font-headline text-2xl font-bold text-white mt-1.5">{medicalQuota.available} / {medicalQuota.total}</h3>
                            <p className="text-xs text-emerald-400 font-bold mt-1">Days Available</p>
                        </div>
                        <div className="w-13 h-13 rounded-2xl bg-emerald-500/15 border border-emerald-500/30 flex items-center justify-center text-emerald-300">
                            <span className="material-symbols-outlined text-2xl">medical_services</span>
                        </div>
                    </div>

                    <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl p-5 shadow-lg flex items-center justify-between">
                        <div>
                            <p className="text-xs font-bold text-slate-300 uppercase tracking-wider">Earned Leave</p>
                            <h3 className="font-headline text-2xl font-bold text-white mt-1.5">{earnedQuota.available} / {earnedQuota.total}</h3>
                            <p className="text-xs text-indigo-400 font-bold mt-1">Accumulated</p>
                        </div>
                        <div className="w-13 h-13 rounded-2xl bg-indigo-500/15 border border-indigo-500/30 flex items-center justify-center text-indigo-300">
                            <span className="material-symbols-outlined text-2xl">beach_access</span>
                        </div>
                    </div>

                    <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl p-5 shadow-lg flex items-center justify-between">
                        <div>
                            <p className="text-xs font-bold text-slate-300 uppercase tracking-wider">Pending Approval</p>
                            <h3 className="font-headline text-2xl font-bold text-amber-400 mt-1.5">{pendingCount} {pendingCount === 1 ? 'Request' : 'Requests'}</h3>
                            <p className="text-xs text-amber-300/80 font-semibold mt-1">Awaiting HOD</p>
                        </div>
                        <div className="w-13 h-13 rounded-2xl bg-amber-500/15 border border-amber-500/30 flex items-center justify-center text-amber-300">
                            <span className="material-symbols-outlined text-2xl">pending_actions</span>
                        </div>
                    </div>
                </div>

                {/* Filter & History Table */}
                <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl overflow-hidden shadow-xl">
                    <div className="px-6 py-4 border-b border-slate-700 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-[#1E293B]">
                        <div>
                            <h3 className="font-headline font-bold text-white text-base">Leave Request History</h3>
                            <p className="text-xs text-slate-300 mt-0.5">Track your submitted applications and approval statuses</p>
                        </div>
                        <div className="flex gap-2">
                            {['all', 'pending', 'approved', 'rejected'].map(st => (
                                <button 
                                    key={st}
                                    onClick={() => setFilterStatus(st)}
                                    className={`px-3.5 py-1.5 rounded-xl text-xs font-bold capitalize transition-all cursor-pointer ${
                                        filterStatus === st 
                                            ? 'bg-cyan-500 text-slate-950 shadow-md shadow-cyan-500/30' 
                                            : 'bg-slate-800 text-slate-300 hover:text-white hover:bg-slate-700 border border-slate-700'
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
                                <tr className="bg-slate-800 text-slate-200 border-b border-slate-700 uppercase tracking-wider font-bold">
                                    <th className="px-6 py-4">Leave Type</th>
                                    <th className="px-6 py-4">Duration & Dates</th>
                                    <th className="px-6 py-4">Reason</th>
                                    <th className="px-6 py-4">Submitted Date</th>
                                    <th className="px-6 py-4 text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-800 text-sm">
                                {filteredRequests.map(req => (
                                    <tr key={req.id} className="hover:bg-slate-800/40 transition-colors">
                                        <td className="px-6 py-4 font-bold text-white">{req.type}</td>
                                        <td className="px-6 py-4 text-cyan-300 font-mono font-bold text-xs">{req.dates}</td>
                                        <td className="px-6 py-4 text-slate-300 max-w-xs truncate font-medium">{req.reason}</td>
                                        <td className="px-6 py-4 text-slate-400 font-medium">{req.dateSubmitted}</td>
                                        <td className="px-6 py-4 text-right">
                                            <span className={`inline-flex items-center px-3 py-1 rounded-full text-xs font-bold capitalize ${
                                                req.statusColor === 'emerald' ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-500/30' :
                                                req.statusColor === 'amber' ? 'bg-amber-500/15 text-amber-300 border border-amber-500/30' :
                                                'bg-red-500/15 text-red-300 border border-red-500/30'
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
                        <div className="absolute inset-0 bg-black/80 backdrop-blur-md" onClick={() => !isSubmitting && setIsModalOpen(false)} />
                        <form onSubmit={handleSubmit} className="relative w-full max-w-md bg-[#0F172A] border-2 border-slate-700 rounded-3xl shadow-2xl z-10 space-y-4 p-6">
                            <div className="flex items-center justify-between pb-3 border-b border-slate-700">
                                <div>
                                    <h3 className="font-headline font-bold text-white text-base">Submit Leave Application</h3>
                                    <p className="text-xs text-slate-400">Request time off for approval</p>
                                </div>
                                <button type="button" onClick={() => setIsModalOpen(false)} className="text-slate-400 hover:text-white p-1 rounded-lg hover:bg-slate-800 cursor-pointer">
                                    <span className="material-symbols-outlined">close</span>
                                </button>
                            </div>

                            {errors && Object.keys(errors).length > 0 && (
                                <div className="p-3 bg-red-950/80 border border-red-500/40 rounded-xl text-red-200 text-xs font-semibold">
                                    {Object.values(errors)[0]}
                                </div>
                            )}

                            <div className="space-y-4 text-xs">
                                <div>
                                    <label className="block text-slate-300 font-bold uppercase tracking-wider mb-2">Leave Category</label>
                                    <select 
                                        value={form.type}
                                        onChange={e => setForm({ ...form, type: e.target.value })}
                                        className="w-full bg-[#1E293B] border border-slate-700 rounded-xl px-3.5 py-2.5 text-white font-medium outline-none focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400"
                                    >
                                        <option value="Casual Leave">Casual Leave</option>
                                        <option value="Medical Leave">Medical Leave</option>
                                        <option value="Earned Leave">Earned Leave</option>
                                        <option value="Duty Leave (OD)">Duty Leave (OD)</option>
                                    </select>
                                </div>
                                <div className="grid grid-cols-2 gap-4">
                                    <div>
                                        <label className="block text-slate-300 font-bold uppercase tracking-wider mb-2">From Date</label>
                                        <input 
                                            type="date" 
                                            required
                                            value={form.from_date}
                                            onChange={e => setForm({ ...form, from_date: e.target.value })}
                                            className="w-full bg-[#1E293B] border border-slate-700 rounded-xl px-3 py-2.5 text-white font-medium outline-none focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400"
                                        />
                                    </div>
                                    <div>
                                        <label className="block text-slate-300 font-bold uppercase tracking-wider mb-2">To Date</label>
                                        <input 
                                            type="date" 
                                            required
                                            value={form.to_date}
                                            onChange={e => setForm({ ...form, to_date: e.target.value })}
                                            className="w-full bg-[#1E293B] border border-slate-700 rounded-xl px-3 py-2.5 text-white font-medium outline-none focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400"
                                        />
                                    </div>
                                </div>
                                <div>
                                    <label className="block text-slate-300 font-bold uppercase tracking-wider mb-2">Reason for Leave</label>
                                    <textarea 
                                        rows="3" 
                                        required
                                        value={form.reason}
                                        onChange={e => setForm({ ...form, reason: e.target.value })}
                                        className="w-full bg-[#1E293B] border border-slate-700 rounded-xl p-3 text-white font-medium resize-none outline-none focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400" 
                                        placeholder="State specific reason for absence..."
                                    ></textarea>
                                </div>
                            </div>
                            <div className="flex gap-3 pt-3 border-t border-slate-700">
                                <button 
                                    type="button" 
                                    onClick={() => setIsModalOpen(false)} 
                                    className="w-1/2 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-xl font-bold text-xs border border-slate-700 cursor-pointer"
                                >
                                    Cancel
                                </button>
                                <button 
                                    type="submit" 
                                    disabled={isSubmitting}
                                    className="w-1/2 py-2.5 bg-cyan-600 hover:bg-cyan-500 text-white rounded-xl font-extrabold text-xs shadow-lg shadow-cyan-950/50 cursor-pointer disabled:opacity-50"
                                >
                                    {isSubmitting ? 'Submitting...' : 'Submit Application'}
                                </button>
                            </div>
                        </form>
                    </div>
                )}
            </div>
        </StaffLayout>
    );
}
