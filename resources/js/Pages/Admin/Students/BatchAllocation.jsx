import React, { useState } from 'react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function BatchAllocation({ students = [], courses = [], batches = [] }) {
    const [isAllocateOpen, setIsAllocateOpen] = useState(false);

    return (
        <AdminLayout activePage="batch-allocation" pageTitle="Batch Allocation">
            <div className="flex items-center justify-between mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Course &amp; Batch Allocation</h2>
                    <p className="text-slate-400 text-sm mt-1">Assign and transfer students between batches</p>
                </div>
                <button
                    onClick={() => setIsAllocateOpen(true)}
                    className="flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all"
                >
                    <span className="material-symbols-outlined text-[16px]">add</span>Allocate Student
                </button>
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                {/* Quick Batch Allocator */}
                <div className="glass-card rounded-xl p-5 h-fit">
                    <h4 className="font-headline font-bold text-white text-sm border-b border-white/10 pb-3 mb-4">Quick Batch Allocator</h4>
                    <div className="space-y-4">
                        <div>
                            <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Select Student *</label>
                            <select className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white">
                                <option value="">Choose student...</option>
                                <option>Arjun Kapoor (CX-23001)</option>
                                <option>Priya Sharma (CX-23042)</option>
                            </select>
                        </div>
                        <div>
                            <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Selected Course *</label>
                            <select className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white">
                                <option value="">Choose course...</option>
                                <option>Data Science Pro</option>
                                <option>Full Stack Dev</option>
                            </select>
                        </div>
                        <div>
                            <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Allocate Target Batch *</label>
                            <select className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white">
                                <option value="">Choose batch...</option>
                                <option>DS-Oct23 (Morning)</option>
                                <option>FS-Nov23 (Evening)</option>
                            </select>
                        </div>
                        <button className="w-full py-2.5 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all flex items-center justify-center gap-2">
                            <span className="material-symbols-outlined text-[18px]">group_add</span>Confirm Allocation
                        </button>
                    </div>
                </div>

                {/* Allocation List */}
                <div className="glass-card rounded-xl overflow-hidden lg:col-span-2">
                    <div className="px-5 py-4 border-b border-white/10 bg-[#1A1A2E]/50 flex items-center justify-between">
                        <h4 className="font-headline font-bold text-white text-sm">Recent Allocations</h4>
                    </div>
                    <table className="w-full text-left border-collapse">
                        <thead>
                            <tr className="bg-[#1A1A2E]/30 border-b border-white/5">
                                {['Student', 'Course', 'Allocated Batch', 'Allocated On', 'Action'].map((h, i) => (
                                    <th key={i} className="px-5 py-3 text-[10px] font-bold uppercase tracking-wider text-slate-400">{h}</th>
                                ))}
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-white/5 text-xs">
                            {[
                                ['Arjun Kapoor', 'Data Science Pro', 'DS-Oct23 (Morning)', '15 Oct 2023'],
                                ['Priya Sharma', 'Full Stack Dev', 'FS-Nov23 (Evening)', '10 Nov 2023'],
                                ['Rahul Menon', 'Data Science Pro', 'DS-Oct23 (Morning)', '15 Oct 2023'],
                            ].map(([st, cr, bt, dt], idx) => (
                                <tr key={idx} className="hover:bg-white/3">
                                    <td className="px-5 py-3 font-bold text-white">{st}</td>
                                    <td className="px-5 py-3 text-slate-400">{cr}</td>
                                    <td className="px-5 py-3"><span className="px-2 py-0.5 bg-indigo-500/10 text-indigo-400 text-[10px] rounded font-mono font-bold">{bt}</span></td>
                                    <td className="px-5 py-3 text-slate-500">{dt}</td>
                                    <td className="px-5 py-3">
                                        <button className="text-xs text-indigo-400 hover:underline font-semibold">Change Batch</button>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            </div>

            {/* ALLOCATE MODAL */}
            {isAllocateOpen && (
                <div className="fixed inset-0 z-[60] flex items-center justify-center p-4">
                    <div className="modal-backdrop absolute inset-0 bg-black/60" onClick={() => setIsAllocateOpen(false)}></div>
                    <div className="relative w-full max-w-md bg-[#16213E] border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
                        <div className="flex items-center justify-between px-6 py-4 border-b border-white/10">
                            <h3 className="font-headline font-bold text-white text-base">Allocate Course &amp; Batch</h3>
                            <button onClick={() => setIsAllocateOpen(false)} className="text-slate-400 hover:text-white p-1.5 rounded-lg"><span className="material-symbols-outlined">close</span></button>
                        </div>
                        <div className="px-6 py-5 space-y-4">
                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Student</label>
                                <select className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white"><option>Arjun Kapoor</option><option>Priya Sharma</option></select>
                            </div>
                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Course</label>
                                <select className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white"><option>Data Science Pro</option><option>Full Stack Dev</option></select>
                            </div>
                        </div>
                        <div className="flex justify-between px-6 py-4 border-t border-white/10">
                            <button onClick={() => setIsAllocateOpen(false)} className="px-4 py-2 text-sm text-slate-400 hover:text-white rounded-lg">Cancel</button>
                            <button onClick={() => setIsAllocateOpen(false)} className="px-5 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Allocate</button>
                        </div>
                    </div>
                </div>
            )}
        </AdminLayout>
    );
}
