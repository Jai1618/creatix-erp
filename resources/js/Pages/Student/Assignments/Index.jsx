import React from 'react';
import StudentLayout from '@/Layouts/StudentLayout';
import { Link } from '@inertiajs/react';

export default function AssignmentsIndex() {
    return (
        <StudentLayout activePage="assignments" pageTitle="My Assignments">
            <div className="max-w-4xl mx-auto space-y-4">
                {[
                    { title: 'HTML Responsive Portfolio', due: '24 Jul 2026', status: 'Pending', score: '-' },
                    { title: 'JavaScript DOM Manipulation', due: '18 Jul 2026', status: 'Submitted', score: '90/100' },
                    { title: 'CSS Flexbox Layout Challenge', due: '10 Jul 2026', status: 'Graded', score: '95/100' },
                ].map((a, i) => (
                    <div key={i} className="glass-card rounded-xl p-5 flex items-center justify-between">
                        <div>
                            <h4 className="font-bold text-white text-sm">{a.title}</h4>
                            <p className="text-xs text-slate-500 font-mono mt-0.5">Due Date: {a.due}</p>
                        </div>
                        <div className="flex items-center gap-4">
                            <div className="text-right">
                                <span className={`px-2.5 py-0.5 rounded-full text-[10px] font-bold ${a.status === 'Pending' ? 'bg-amber-500/10 text-amber-400' : 'bg-emerald-500/10 text-emerald-400'}`}>{a.status}</span>
                                {a.score !== '-' && <div className="text-xs font-bold text-white mt-1">Score: {a.score}</div>}
                            </div>
                            {a.status === 'Pending' && (
                                <Link href="/student/assignments/submit" className="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold rounded-lg transition-all">Submit</Link>
                            )}
                        </div>
                    </div>
                ))}
            </div>
        </StudentLayout>
    );
}
