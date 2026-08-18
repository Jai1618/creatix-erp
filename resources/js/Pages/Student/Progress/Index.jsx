import React from 'react';
import StudentLayout from '@/Layouts/StudentLayout';

const modules = [
    { title: 'Module 1: HTML5 & CSS3', status: 'Completed', pct: 100, score: '90/100' },
    { title: 'Module 2: JavaScript ES6+', status: 'Completed', pct: 100, score: '88/100' },
    { title: 'Module 3: React & Redux Toolkit', status: 'In Progress', pct: 60, score: 'In progress' },
    { title: 'Module 4: Node.js & Express APIs', status: 'Upcoming', pct: 0, score: 'Pending' },
    { title: 'Module 5: MongoDB & Database Design', status: 'Upcoming', pct: 0, score: 'Pending' },
];

export default function ProgressIndex() {
    return (
        <StudentLayout activePage="progress" pageTitle="Course Progress Overview">
            <div className="max-w-4xl mx-auto space-y-6">
                <div className="glass-card rounded-xl p-6 flex items-center justify-between">
                    <div>
                        <h3 className="font-headline font-bold text-white text-lg">Full Stack Web Development</h3>
                        <p className="text-slate-400 text-xs mt-1">Batch FS-Nov23 · 8 of 12 modules completed</p>
                    </div>
                    <div className="text-right">
                        <div className="text-3xl font-headline font-bold text-indigo-400">72%</div>
                        <div className="text-[10px] text-slate-500 font-bold uppercase">Overall Completion</div>
                    </div>
                </div>

                <div className="glass-card rounded-xl overflow-hidden">
                    <div className="px-5 py-4 border-b border-white/10 bg-[#1A1A2E]/50">
                        <h4 className="font-headline font-bold text-white text-sm">Course Syllabus & Modules</h4>
                    </div>
                    <div className="divide-y divide-white/5">
                        {modules.map((m, i) => (
                            <div key={i} className="px-5 py-4 space-y-2">
                                <div className="flex items-center justify-between">
                                    <span className="font-bold text-white text-sm">{m.title}</span>
                                    <span className={`px-2.5 py-0.5 rounded-full text-[10px] font-bold ${m.status === 'Completed' ? 'bg-emerald-500/10 text-emerald-400' : m.status === 'In Progress' ? 'bg-indigo-500/10 text-indigo-400' : 'bg-slate-500/10 text-slate-500'}`}>{m.status}</span>
                                </div>
                                <div className="h-1.5 rounded-full bg-white/10 overflow-hidden">
                                    <div className="h-full bg-indigo-500 rounded-full" style={{ width: `${m.pct}%` }}></div>
                                </div>
                                <div className="flex justify-between text-[11px] text-slate-500">
                                    <span>Progress: {m.pct}%</span>
                                    <span>Score: {m.score}</span>
                                </div>
                            </div>
                        ))}
                    </div>
                </div>
            </div>
        </StudentLayout>
    );
}
