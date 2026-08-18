import React from 'react';
import StudentLayout from '@/Layouts/StudentLayout';

export default function Completed() {
    return (
        <StudentLayout activePage="progress.completed" pageTitle="Completed Modules">
            <div className="max-w-4xl mx-auto space-y-4">
                {[
                    { title: 'Module 1: HTML5 & Semantic Web', completedDate: '15 Dec 2023', score: '92/100' },
                    { title: 'Module 2: CSS3 Styling & Flexbox', completedDate: '20 Jan 2024', score: '88/100' },
                    { title: 'Module 3: JavaScript Programming Basics', completedDate: '28 Feb 2024', score: '95/100' },
                ].map((m, i) => (
                    <div key={i} className="glass-card rounded-xl p-5 flex items-center justify-between">
                        <div className="flex items-center gap-3">
                            <div className="w-10 h-10 rounded-lg bg-emerald-500/20 text-emerald-400 flex items-center justify-center">
                                <span className="material-symbols-outlined">check_circle</span>
                            </div>
                            <div>
                                <h4 className="font-bold text-white text-sm">{m.title}</h4>
                                <p className="text-xs text-slate-500">Completed on {m.completedDate}</p>
                            </div>
                        </div>
                        <div className="text-right">
                            <div className="text-sm font-bold text-emerald-400">{m.score}</div>
                            <span className="text-[10px] text-slate-500 font-bold uppercase">Passed</span>
                        </div>
                    </div>
                ))}
            </div>
        </StudentLayout>
    );
}
