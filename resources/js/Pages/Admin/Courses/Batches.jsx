import React, { useState } from 'react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Batches() {
    const [isCreateOpen, setIsCreateOpen] = useState(false);

    return (
        <AdminLayout activePage="batches" pageTitle="Batch Management">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Batch Management</h2>
                    <p className="text-slate-400 text-sm mt-1">Configure and manage class batches and schedules</p>
                </div>
                <button
                    onClick={() => setIsCreateOpen(true)}
                    className="flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all"
                >
                    <span className="material-symbols-outlined text-[16px]">add</span>Create Batch
                </button>
            </div>

            {/* Stats */}
            <div className="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                {[
                    ['Active Batches', '34', 'groups', 'indigo'],
                    ['Upcoming', '4', 'schedule', 'cyan'],
                    ['Teachers Assigned', '28', 'record_voice_over', 'emerald'],
                    ['Avg Students / Batch', '25', 'school', 'amber'],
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

            {/* Table */}
            <div className="glass-card rounded-xl overflow-hidden">
                <div className="px-5 py-4 border-b border-white/10 bg-[#1A1A2E]/50 flex items-center justify-between">
                    <h4 className="font-headline font-bold text-white text-sm">Active Batches List</h4>
                </div>
                <table className="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr className="bg-[#1A1A2E]/30 border-b border-white/5">
                            {['Batch Code', 'Course Name', 'Timings', 'Days', 'Allocated Students', 'Instructor', 'Status'].map((h, i) => (
                                <th key={i} className="px-5 py-3 font-bold uppercase tracking-wider text-slate-400">{h}</th>
                            ))}
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-white/5">
                        {[
                            ['DS-Oct23', 'Data Science Pro', '09:00 AM - 11:30 AM', 'Mon, Wed, Fri', '28 Students', 'Prof. Anita Sharma', 'active'],
                            ['FS-Nov23', 'Full Stack Dev', '02:00 PM - 04:30 PM', 'Tue, Thu', '32 Students', 'Dr. Rajesh Kumar', 'active'],
                            ['UX-Dec23', 'UI/UX Design', '10:00 AM - 04:00 PM', 'Sat (Weekend)', '18 Students', 'Ms. Priya Nair', 'active'],
                            ['PY-Jan24', 'Python Programming', '07:00 PM - 09:00 PM', 'Mon, Tue, Thu', '25 Students', 'Mr. Vikram Singh', 'upcoming'],
                        ].map(([code, course, time, days, count, teacher, status], idx) => {
                            const sc = status === 'active' ? 'emerald' : 'cyan';
                            return (
                                <tr key={idx} className="hover:bg-white/3">
                                    <td className="px-5 py-3.5 font-mono text-indigo-400 font-bold">{code}</td>
                                    <td className="px-5 py-3.5 font-bold text-white">{course}</td>
                                    <td className="px-5 py-3.5 text-slate-400 font-mono">{time}</td>
                                    <td className="px-5 py-3.5 text-slate-400">{days}</td>
                                    <td className="px-5 py-3.5 text-slate-500 font-bold">{count}</td>
                                    <td className="px-5 py-3.5 text-slate-400">{teacher}</td>
                                    <td className="px-5 py-3.5">
                                        <span className={`px-2 py-0.5 rounded-full font-bold text-[10px] bg-${sc}-500/10 text-${sc}-400 border border-${sc}-500/20 capitalize`}>
                                            {status}
                                        </span>
                                    </td>
                                </tr>
                            );
                        })}
                    </tbody>
                </table>
            </div>

            {/* CREATE BATCH MODAL */}
            {isCreateOpen && (
                <div className="fixed inset-0 z-[60] flex items-center justify-center p-4">
                    <div className="modal-backdrop absolute inset-0 bg-black/60" onClick={() => setIsCreateOpen(false)}></div>
                    <div className="relative w-full max-w-md bg-[#16213E] border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
                        <div className="flex items-center justify-between px-6 py-4 border-b border-white/10">
                            <h3 className="font-headline font-bold text-white text-base">Create New Batch</h3>
                            <button onClick={() => setIsCreateOpen(false)} className="text-slate-400 hover:text-white p-1.5 rounded-lg"><span className="material-symbols-outlined">close</span></button>
                        </div>
                        <div className="px-6 py-5 space-y-4">
                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Batch Code *</label>
                                <input type="text" placeholder="e.g. FS-Feb24" className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"/>
                            </div>
                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Select Course *</label>
                                <select className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"><option>Full Stack Dev</option><option>Data Science Pro</option></select>
                            </div>
                        </div>
                        <div className="flex justify-between px-6 py-4 border-t border-white/10">
                            <button onClick={() => setIsCreateOpen(false)} className="px-4 py-2 text-sm text-slate-400 hover:text-white rounded-lg">Cancel</button>
                            <button onClick={() => setIsCreateOpen(false)} className="px-5 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Create</button>
                        </div>
                    </div>
                </div>
            )}
        </AdminLayout>
    );
}
