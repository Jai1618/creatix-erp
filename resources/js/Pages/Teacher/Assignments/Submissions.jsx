import React from 'react';
import TeacherLayout from '@/Layouts/TeacherLayout';

const submissions = [
    { student: 'Aryan Sharma', assignment: 'HTML Responsive Portfolio', batch: 'FS-Nov23', date: '21 Jul 2026', status: 'Graded', score: '90/100' },
    { student: 'Priya Patel', assignment: 'HTML Responsive Portfolio', batch: 'FS-Nov23', date: '22 Jul 2026', status: 'Pending Review', score: '-' },
    { student: 'Rahul Singh', assignment: 'Python Statistics Worksheet', batch: 'DS-Oct23', date: '20 Jul 2026', status: 'Graded', score: '95/100' },
    { student: 'Neha Gupta', assignment: 'Python Statistics Worksheet', batch: 'DS-Oct23', date: '21 Jul 2026', status: 'Pending Review', score: '-' },
];

export default function Submissions() {
    return (
        <TeacherLayout activePage="assignments.submissions" pageTitle="Assignment Submissions">
            <div className="flex items-center justify-between mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Student Submissions</h2>
                    <p className="text-slate-400 text-sm mt-1">Review, grade, and provide feedback on student work</p>
                </div>
            </div>

            <div className="glass-card rounded-xl overflow-hidden">
                <table className="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr className="bg-[#1A1A2E]/50 border-b border-white/5 text-slate-400 font-bold uppercase">
                            <th className="px-5 py-3.5">Student</th>
                            <th className="px-5 py-3.5">Assignment</th>
                            <th className="px-5 py-3.5">Batch</th>
                            <th className="px-5 py-3.5">Submitted On</th>
                            <th className="px-5 py-3.5">Status</th>
                            <th className="px-5 py-3.5">Score</th>
                            <th className="px-5 py-3.5">Action</th>
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-white/5">
                        {submissions.map((s, i) => (
                            <tr key={i} className="hover:bg-white/3">
                                <td className="px-5 py-3.5 font-bold text-white">{s.student}</td>
                                <td className="px-5 py-3.5 text-slate-300">{s.assignment}</td>
                                <td className="px-5 py-3.5 text-slate-400 font-mono">{s.batch}</td>
                                <td className="px-5 py-3.5 text-slate-500 font-mono">{s.date}</td>
                                <td className="px-5 py-3.5">
                                    <span className={`px-2 py-0.5 rounded-full font-bold text-[10px] ${s.status === 'Graded' ? 'bg-emerald-500/10 text-emerald-400' : 'bg-amber-500/10 text-amber-400'}`}>{s.status}</span>
                                </td>
                                <td className="px-5 py-3.5 font-bold text-white">{s.score}</td>
                                <td className="px-5 py-3.5">
                                    <button className="text-indigo-400 font-bold hover:underline">Grade / Review</button>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </TeacherLayout>
    );
}
