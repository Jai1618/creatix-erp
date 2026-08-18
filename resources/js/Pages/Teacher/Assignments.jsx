import React, { useState } from 'react';
import TeacherLayout from '@/Layouts/TeacherLayout';

export default function Assignments() {
    const [isCreateOpen, setIsCreateOpen] = useState(false);

    const assignments = [
        { title: 'HTML Responsive Portfolio', batch: 'FS-Nov23', due: '24 Jul 2026', submitted: 18, total: 32, status: 'active' },
        { title: 'Python Statistics Worksheet', batch: 'DS-Oct23', due: '22 Jul 2026', submitted: 26, total: 28, status: 'active' },
        { title: 'React Component Patterns', batch: 'WD-Jan24', due: '25 Jul 2026', submitted: 10, total: 24, status: 'active' },
        { title: 'SQL Query Exercises', batch: 'DS-Oct23', due: '15 Jul 2026', submitted: 28, total: 28, status: 'closed' },
    ];

    return (
        <TeacherLayout activePage="assignments" pageTitle="Assignments">
            <div className="flex items-center justify-between mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Course Assignments</h2>
                    <p className="text-slate-400 text-sm mt-1">Create and manage assignments for your batches</p>
                </div>
                <button onClick={() => setIsCreateOpen(true)} className="flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all">
                    <span className="material-symbols-outlined text-[16px]">add</span>Create Assignment
                </button>
            </div>

            <div className="glass-card rounded-xl overflow-hidden">
                <div className="px-5 py-4 border-b border-white/10 bg-[#1A1A2E]/50">
                    <h4 className="font-headline font-bold text-white text-sm">All Assignments</h4>
                </div>
                <table className="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr className="bg-[#1A1A2E]/30 border-b border-white/5">
                            {['Assignment Title', 'Batch', 'Due Date', 'Submissions', 'Status', 'Action'].map((h, i) => (
                                <th key={i} className="px-5 py-3 font-bold uppercase tracking-wider text-slate-400">{h}</th>
                            ))}
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-white/5">
                        {assignments.map((a, i) => (
                            <tr key={i} className="hover:bg-white/3">
                                <td className="px-5 py-3.5 font-bold text-white flex items-center gap-2">
                                    <span className="material-symbols-outlined text-[16px] text-slate-400">assignment</span>{a.title}
                                </td>
                                <td className="px-5 py-3.5 text-slate-400 font-mono">{a.batch}</td>
                                <td className="px-5 py-3.5 text-slate-500 font-mono">{a.due}</td>
                                <td className="px-5 py-3.5">
                                    <div className="flex items-center gap-2">
                                        <span className="text-white font-bold">{a.submitted}/{a.total}</span>
                                        <div className="flex-1 h-1.5 rounded-full bg-white/10 overflow-hidden w-16">
                                            <div className="h-full bg-indigo-500 rounded-full" style={{ width: `${(a.submitted/a.total)*100}%` }}></div>
                                        </div>
                                    </div>
                                </td>
                                <td className="px-5 py-3.5">
                                    <span className={`px-2 py-0.5 rounded-full font-bold text-[10px] capitalize ${a.status === 'active' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : 'bg-red-500/10 text-red-400 border border-red-500/20'}`}>
                                        {a.status}
                                    </span>
                                </td>
                                <td className="px-5 py-3.5">
                                    <button className="text-xs text-indigo-400 hover:underline font-bold">Grade</button>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>

            {isCreateOpen && (
                <div className="fixed inset-0 z-[60] flex items-center justify-center p-4">
                    <div className="absolute inset-0 bg-black/60" onClick={() => setIsCreateOpen(false)}></div>
                    <div className="relative w-full max-w-md bg-[#16213E] border border-white/10 rounded-2xl shadow-2xl z-10">
                        <div className="flex items-center justify-between px-6 py-4 border-b border-white/10">
                            <h3 className="font-headline font-bold text-white text-base">Create Assignment</h3>
                            <button onClick={() => setIsCreateOpen(false)} className="text-slate-400 hover:text-white p-1.5 rounded-lg"><span className="material-symbols-outlined">close</span></button>
                        </div>
                        <div className="px-6 py-5 space-y-4">
                            <div><label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Assignment Title *</label>
                                <input type="text" placeholder="e.g. JavaScript Arrays Exercise" className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white outline-none focus:border-indigo-500"/></div>
                            <div className="grid grid-cols-2 gap-4">
                                <div><label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Target Batch</label>
                                    <select className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"><option>FS-Nov23</option><option>DS-Oct23</option></select></div>
                                <div><label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Due Date</label>
                                    <input type="date" className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"/></div>
                            </div>
                            <div><label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Description</label>
                                <textarea rows="3" className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white resize-none outline-none focus:border-indigo-500" placeholder="Assignment instructions..."></textarea></div>
                        </div>
                        <div className="flex justify-between px-6 py-4 border-t border-white/10">
                            <button onClick={() => setIsCreateOpen(false)} className="px-4 py-2 text-sm text-slate-400 hover:text-white rounded-lg">Cancel</button>
                            <button onClick={() => setIsCreateOpen(false)} className="px-5 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Create</button>
                        </div>
                    </div>
                </div>
            )}
        </TeacherLayout>
    );
}
