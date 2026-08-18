import React, { useState } from 'react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function TeacherAllocation() {
    const [isAllocOpen, setIsAllocOpen] = useState(false);

    return (
        <AdminLayout activePage="teacher-allocation" pageTitle="Teacher Allocation">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Teacher Subject Allocation</h2>
                    <p className="text-slate-400 text-sm mt-1">Assign qualified instructors to courses, modules, and class batches</p>
                </div>
                <button
                    onClick={() => setIsAllocOpen(true)}
                    className="flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all"
                >
                    <span className="material-symbols-outlined text-[16px]">add</span>Assign Instructor
                </button>
            </div>

            {/* Allocation List */}
            <div className="glass-card rounded-xl overflow-hidden">
                <div className="px-5 py-4 border-b border-white/10 bg-[#1A1A2E]/50 flex items-center justify-between">
                    <h4 className="font-headline font-bold text-white text-sm">Instructor Assignments Table</h4>
                </div>
                <table className="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr className="bg-[#1A1A2E]/30 border-b border-white/5">
                            {['Instructor Name', 'Assigned Course', 'Active Batch', 'Schedule Day / Load', 'Assigned On', 'Action'].map((h, i) => (
                                <th key={i} className="px-5 py-3 font-bold uppercase tracking-wider text-slate-400">{h}</th>
                            ))}
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-white/5">
                        {[
                            ['Dr. Rajesh Kumar', 'Full Stack Dev', 'FS-Nov23', 'Tue, Thu (02:00 PM)', '10 Nov 2023'],
                            ['Prof. Anita Sharma', 'Data Science Pro', 'DS-Oct23', 'Mon, Wed, Fri (09:00 AM)', '15 Oct 2023'],
                            ['Mr. Vikram Singh', 'Python Programming', 'PY-Jan24', 'Mon, Tue, Thu (07:00 PM)', '05 Jan 2024'],
                            ['Ms. Priya Nair', 'UI/UX Design', 'UX-Dec23', 'Sat (Weekend)', '01 Dec 2023'],
                        ].map(([name, course, batch, load, date], idx) => (
                            <tr key={idx} className="hover:bg-white/3">
                                <td className="px-5 py-3.5 font-bold text-white flex items-center gap-2">
                                    <span className="w-2 h-2 rounded-full bg-emerald-400"></span>{name}
                                </td>
                                <td className="px-5 py-3.5 text-slate-300 font-semibold">{course}</td>
                                <td className="px-5 py-3.5"><span className="px-2 py-0.5 bg-indigo-500/10 text-indigo-400 text-[10px] rounded font-mono font-bold">{batch}</span></td>
                                <td className="px-5 py-3.5 text-slate-400 font-mono">{load}</td>
                                <td className="px-5 py-3.5 text-slate-500">{date}</td>
                                <td className="px-5 py-3.5">
                                    <button className="text-xs text-indigo-400 hover:underline font-bold">Reassign</button>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>

            {/* ALLOCATE TEACHER MODAL */}
            {isAllocOpen && (
                <div className="fixed inset-0 z-[60] flex items-center justify-center p-4">
                    <div className="modal-backdrop absolute inset-0 bg-black/60" onClick={() => setIsAllocOpen(false)}></div>
                    <div className="relative w-full max-w-md bg-[#16213E] border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
                        <div className="flex items-center justify-between px-6 py-4 border-b border-white/10">
                            <h3 className="font-headline font-bold text-white text-base">Assign Instructor to Batch</h3>
                            <button onClick={() => setIsAllocOpen(false)} className="text-slate-400 hover:text-white p-1.5 rounded-lg"><span className="material-symbols-outlined">close</span></button>
                        </div>
                        <div className="px-6 py-5 space-y-4">
                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Select Instructor *</label>
                                <select className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white"><option>Dr. Rajesh Kumar</option><option>Prof. Anita Sharma</option></select>
                            </div>
                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Select Course *</label>
                                <select className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white"><option>Full Stack Dev</option><option>Data Science Pro</option></select>
                            </div>
                        </div>
                        <div className="flex justify-between px-6 py-4 border-t border-white/10">
                            <button onClick={() => setIsAllocOpen(false)} className="px-4 py-2 text-sm text-slate-400 hover:text-white rounded-lg">Cancel</button>
                            <button onClick={() => setIsAllocOpen(false)} className="px-5 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Allocate</button>
                        </div>
                    </div>
                </div>
            )}
        </AdminLayout>
    );
}
