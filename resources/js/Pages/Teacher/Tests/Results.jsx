import React from 'react';
import TeacherLayout from '@/Layouts/TeacherLayout';

const tests = [
    { title: 'HTML & CSS Basics Quiz', batch: 'FS-Nov23', date: '10 Jul 2026', totalStudents: 32, evaluated: 32, avgScore: '42/50' },
    { title: 'Python Fundamentals Test', batch: 'DS-Oct23', date: '15 Jul 2026', totalStudents: 28, evaluated: 26, avgScore: '38/50' },
    { title: 'JavaScript ES6 Assessment', batch: 'FS-Nov23', date: '20 Jul 2026', totalStudents: 32, evaluated: 18, avgScore: '40/50' },
];

export default function Results() {
    return (
        <TeacherLayout activePage="tests.results" pageTitle="Manage Results">
            <div className="flex items-center justify-between mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Manage Test Results</h2>
                    <p className="text-slate-400 text-sm mt-1">View and edit published assessment scores and statistics</p>
                </div>
            </div>

            <div className="glass-card rounded-xl overflow-hidden">
                <table className="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr className="bg-[#1A1A2E]/50 border-b border-white/5 text-slate-400 font-bold uppercase">
                            <th className="px-5 py-3.5">Test Title</th>
                            <th className="px-5 py-3.5">Batch</th>
                            <th className="px-5 py-3.5">Date</th>
                            <th className="px-5 py-3.5">Evaluated</th>
                            <th className="px-5 py-3.5">Avg Score</th>
                            <th className="px-5 py-3.5">Action</th>
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-white/5">
                        {tests.map((t, i) => (
                            <tr key={i} className="hover:bg-white/3">
                                <td className="px-5 py-3.5 font-bold text-white">{t.title}</td>
                                <td className="px-5 py-3.5 text-slate-400 font-mono">{t.batch}</td>
                                <td className="px-5 py-3.5 text-slate-500 font-mono">{t.date}</td>
                                <td className="px-5 py-3.5 text-slate-300">{t.evaluated}/{t.totalStudents}</td>
                                <td className="px-5 py-3.5 font-bold text-emerald-400">{t.avgScore}</td>
                                <td className="px-5 py-3.5">
                                    <button className="text-indigo-400 font-bold hover:underline">View Sheet</button>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </TeacherLayout>
    );
}
