import React, { useState } from 'react';
import TeacherLayout from '@/Layouts/TeacherLayout';
import { Link } from '@inertiajs/react';

const grades = [
    { student: 'Aryan Sharma', id: 'EN2024001', batch: 'FS-Nov23', marks: 88, total: 100, grade: 'A', status: 'pass' },
    { student: 'Priya Patel', id: 'EN2024002', batch: 'FS-Nov23', marks: 74, total: 100, grade: 'B', status: 'pass' },
    { student: 'Rahul Singh', id: 'EN2024003', batch: 'DS-Oct23', marks: 92, total: 100, grade: 'A+', status: 'pass' },
    { student: 'Neha Gupta', id: 'EN2024004', batch: 'DS-Oct23', marks: 45, total: 100, grade: 'D', status: 'fail' },
    { student: 'Vikram Kumar', id: 'EN2024005', batch: 'WD-Jan24', marks: 81, total: 100, grade: 'A', status: 'pass' },
];

export default function Grading() {
    const [filterBatch, setFilterBatch] = useState('All');

    const filtered = filterBatch === 'All' ? grades : grades.filter(g => g.batch === filterBatch);
    const batches = ['All', ...new Set(grades.map(g => g.batch))];

    return (
        <TeacherLayout activePage="grading" pageTitle="Grade Book">
            <div className="flex items-center justify-between mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Grade Book</h2>
                    <p className="text-slate-400 text-sm mt-1">Review and manage student grades across all batches</p>
                </div>
                <div className="flex items-center gap-2">
                    {batches.map(b => (
                        <button key={b} onClick={() => setFilterBatch(b)} className={`px-3 py-1.5 rounded-lg text-xs font-bold transition-all ${filterBatch === b ? 'bg-indigo-600 text-white' : 'bg-white/5 text-slate-400 hover:bg-white/10'}`}>{b}</button>
                    ))}
                </div>
            </div>

            {/* Stats */}
            <div className="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                {[
                    { label: 'Total Students', value: grades.length, icon: 'group', color: 'indigo' },
                    { label: 'Pass Rate', value: `${Math.round((grades.filter(g => g.status === 'pass').length / grades.length) * 100)}%`, icon: 'check_circle', color: 'emerald' },
                    { label: 'Avg. Score', value: `${Math.round(grades.reduce((s, g) => s + g.marks, 0) / grades.length)}`, icon: 'analytics', color: 'cyan' },
                    { label: 'A Grade', value: grades.filter(g => g.grade.startsWith('A')).length, icon: 'star', color: 'amber' },
                ].map((s, i) => (
                    <div key={i} className="glass-card rounded-xl p-4">
                        <div className={`text-${s.color}-400 mb-2`}><span className="material-symbols-outlined">{s.icon}</span></div>
                        <div className="text-2xl font-headline font-bold text-white">{s.value}</div>
                        <div className="text-slate-400 text-xs mt-1">{s.label}</div>
                    </div>
                ))}
            </div>

            <div className="glass-card rounded-xl overflow-hidden">
                <div className="px-5 py-4 border-b border-white/10 bg-[#1A1A2E]/50">
                    <h4 className="font-headline font-bold text-white text-sm">Student Grades</h4>
                </div>
                <table className="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr className="bg-[#1A1A2E]/30 border-b border-white/5">
                            {['Student', 'ID', 'Batch', 'Marks', 'Grade', 'Status'].map((h, i) => (
                                <th key={i} className="px-5 py-3 font-bold uppercase tracking-wider text-slate-400">{h}</th>
                            ))}
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-white/5">
                        {filtered.map((g, i) => (
                            <tr key={i} className="hover:bg-white/3">
                                <td className="px-5 py-3.5 font-bold text-white">{g.student}</td>
                                <td className="px-5 py-3.5 text-slate-400 font-mono">{g.id}</td>
                                <td className="px-5 py-3.5 text-slate-400">{g.batch}</td>
                                <td className="px-5 py-3.5">
                                    <div className="flex items-center gap-2">
                                        <span className="font-bold text-white">{g.marks}/{g.total}</span>
                                        <div className="w-16 h-1.5 rounded-full bg-white/10 overflow-hidden">
                                            <div className="h-full bg-indigo-500 rounded-full" style={{ width: `${g.marks}%` }}></div>
                                        </div>
                                    </div>
                                </td>
                                <td className="px-5 py-3.5 font-bold text-indigo-400">{g.grade}</td>
                                <td className="px-5 py-3.5">
                                    <span className={`px-2 py-0.5 rounded-full font-bold text-[10px] capitalize ${g.status === 'pass' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : 'bg-red-500/10 text-red-400 border border-red-500/20'}`}>{g.status}</span>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </TeacherLayout>
    );
}
