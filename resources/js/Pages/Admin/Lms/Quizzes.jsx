import React, { useState } from 'react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Quizzes() {
    const [isCreateOpen, setIsCreateOpen] = useState(false);

    return (
        <AdminLayout activePage="lms-quizzes" pageTitle="Tests & Quizzes">
            <div className="flex items-center justify-between mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Tests &amp; Quizzes Console</h2>
                    <p className="text-slate-400 text-sm mt-1">Configure automated quizzes and evaluate mock tests</p>
                </div>
                <button
                    onClick={() => setIsCreateOpen(true)}
                    className="flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all"
                >
                    <span className="material-symbols-outlined text-[16px]">add</span>Create Quiz
                </button>
            </div>

            <div className="glass-card rounded-xl overflow-hidden">
                <div className="px-5 py-4 border-b border-white/10 bg-[#1A1A2E]/50">
                    <h4 className="font-headline font-bold text-white text-sm">Configured Tests List</h4>
                </div>
                <table className="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr className="bg-[#1A1A2E]/30 border-b border-white/5">
                            {['Quiz Title', 'Associated Course', 'Total Questions', 'Duration', 'Pass Rate', 'Action'].map((h, i) => (
                                <th key={i} className="px-5 py-3 font-bold uppercase tracking-wider text-slate-400">{h}</th>
                            ))}
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-white/5">
                        {[
                            ['Python Functions & Dicts MCQ', 'Data Science Pro', '20 Qs', '30 Mins', '85%'],
                            ['CSS Flexbox Layout Test', 'Full Stack Dev', '15 Qs', '20 Mins', '92%'],
                            ['SQL Joins Assessment', 'Data Science Pro', '25 Qs', '45 Mins', '78%'],
                        ].map(([name, course, qs, dur, rate], idx) => (
                            <tr key={idx} className="hover:bg-white/3">
                                <td className="px-5 py-3.5 font-bold text-white flex items-center gap-2">
                                    <span className="material-symbols-outlined text-[16px] text-slate-400">quiz</span>{name}
                                </td>
                                <td className="px-5 py-3.5 text-slate-400">{course}</td>
                                <td className="px-5 py-3.5 text-slate-400 font-mono">{qs}</td>
                                <td className="px-5 py-3.5 text-slate-500 font-mono">{dur}</td>
                                <td className="px-5 py-3.5 text-emerald-400 font-bold font-mono">{rate}</td>
                                <td className="px-5 py-3.5">
                                    <button className="text-xs text-indigo-400 hover:underline font-bold">Analytics</button>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>

            {/* CREATE QUIZ MODAL */}
            {isCreateOpen && (
                <div className="fixed inset-0 z-[60] flex items-center justify-center p-4">
                    <div className="modal-backdrop absolute inset-0 bg-black/60" onClick={() => setIsCreateOpen(false)}></div>
                    <div className="relative w-full max-w-md bg-[#16213E] border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
                        <div className="flex items-center justify-between px-6 py-4 border-b border-white/10">
                            <h3 className="font-headline font-bold text-white text-base">Configure New Quiz</h3>
                            <button onClick={() => setIsCreateOpen(false)} className="text-slate-400 hover:text-white p-1.5 rounded-lg"><span className="material-symbols-outlined">close</span></button>
                        </div>
                        <div className="px-6 py-5 space-y-4">
                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Quiz Title *</label>
                                <input type="text" placeholder="e.g. JavaScript Async Quiz" className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"/>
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
