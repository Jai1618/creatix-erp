import React, { useState } from 'react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Assignments() {
    const [isCreateOpen, setIsCreateOpen] = useState(false);

    return (
        <AdminLayout activePage="lms-assignments" pageTitle="Assignments">
            <div className="flex items-center justify-between mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Course Assignments Workspace</h2>
                    <p className="text-slate-400 text-sm mt-1">Issue and review assignments for enrolled batches</p>
                </div>
                <button
                    onClick={() => setIsCreateOpen(true)}
                    className="flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all"
                >
                    <span className="material-symbols-outlined text-[16px]">add</span>Create Assignment
                </button>
            </div>

            <div className="glass-card rounded-xl overflow-hidden">
                <div className="px-5 py-4 border-b border-white/10 bg-[#1A1A2E]/50">
                    <h4 className="font-headline font-bold text-white text-sm">Active Assignments Queue</h4>
                </div>
                <table className="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr className="bg-[#1A1A2E]/30 border-b border-white/5">
                            {['Assignment Title', 'Batch', 'Submitted Count', 'Due Date', 'Status', 'Action'].map((h, i) => (
                                <th key={i} className="px-5 py-3 font-bold uppercase tracking-wider text-slate-400">{h}</th>
                            ))}
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-white/5">
                        {[
                            ['HTML Responsive Portfolio', 'FS-Nov23', '18 / 32', '24 Jul 2026', 'active', 'emerald'],
                            ['Python Statistics Worksheet', 'DS-Oct23', '26 / 28', '22 Jul 2026', 'active', 'emerald'],
                            ['SQL Query Exercises', 'DS-Oct23', '28 / 28', '15 Jul 2026', 'closed', 'red'],
                        ].map(([name, batch, sub, date, status, c], idx) => (
                            <tr key={idx} className="hover:bg-white/3">
                                <td className="px-5 py-3.5 font-bold text-white flex items-center gap-2">
                                    <span className="material-symbols-outlined text-[16px] text-slate-400">assignment</span>{name}
                                </td>
                                <td className="px-5 py-3.5 text-slate-400 font-mono">{batch}</td>
                                <td className="px-5 py-3.5 text-slate-400 font-mono">{sub}</td>
                                <td className="px-5 py-3.5 text-slate-500 font-mono">{date}</td>
                                <td className="px-5 py-3.5">
                                    <span className={`px-2 py-0.5 rounded-full font-bold text-[10px] bg-${c}-500/10 text-${c}-400 border border-${c}-500/20 capitalize`}>
                                        {status}
                                    </span>
                                </td>
                                <td className="px-5 py-3.5">
                                    <button className="text-xs text-indigo-400 hover:underline font-bold">Grade Submissions</button>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>

            {/* CREATE ASSIGNMENT MODAL */}
            {isCreateOpen && (
                <div className="fixed inset-0 z-[60] flex items-center justify-center p-4">
                    <div className="modal-backdrop absolute inset-0 bg-black/60" onClick={() => setIsCreateOpen(false)}></div>
                    <div className="relative w-full max-w-md bg-[#16213E] border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
                        <div className="flex items-center justify-between px-6 py-4 border-b border-white/10">
                            <h3 className="font-headline font-bold text-white text-base">Create Assignment</h3>
                            <button onClick={() => setIsCreateOpen(false)} className="text-slate-400 hover:text-white p-1.5 rounded-lg"><span className="material-symbols-outlined">close</span></button>
                        </div>
                        <div className="px-6 py-5 space-y-4">
                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Assignment Title *</label>
                                <input type="text" placeholder="e.g. JavaScript Arrays Exercise" className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"/>
                            </div>
                            <div className="grid grid-cols-2 gap-4">
                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Target Batch</label>
                                    <select className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"><option>FS-Nov23</option><option>DS-Oct23</option></select>
                                </div>
                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Due Date</label>
                                    <input type="date" className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"/>
                                </div>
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
