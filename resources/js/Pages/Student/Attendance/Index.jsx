import React from 'react';
import StudentLayout from '@/Layouts/StudentLayout';

export default function AttendanceIndex() {
    return (
        <StudentLayout activePage="attendance" pageTitle="Attendance Overview">
            <div className="max-w-4xl mx-auto space-y-6">
                <div className="glass-card rounded-xl p-6 flex items-center justify-between">
                    <div>
                        <h3 className="font-headline font-bold text-white text-lg">Overall Attendance Score</h3>
                        <p className="text-slate-400 text-xs mt-1">38 classes attended out of 42 total sessions held</p>
                    </div>
                    <div className="text-4xl font-headline font-bold text-emerald-400">92%</div>
                </div>

                <div className="glass-card rounded-xl overflow-hidden">
                    <div className="px-5 py-4 border-b border-white/10 bg-[#1A1A2E]/50">
                        <h4 className="font-headline font-bold text-white text-sm">Subject-wise Attendance</h4>
                    </div>
                    <div className="divide-y divide-white/5 text-xs">
                        {[
                            { subject: 'HTML & CSS Fundamentals', attended: 15, total: 15, pct: '100%' },
                            { subject: 'JavaScript ES6+', attended: 14, total: 16, pct: '88%' },
                            { subject: 'React Basics & State', attended: 9, total: 11, pct: '82%' },
                        ].map((s, i) => (
                            <div key={i} className="px-5 py-3.5 flex items-center justify-between">
                                <div>
                                    <div className="font-bold text-white text-sm">{s.subject}</div>
                                    <div className="text-slate-500 mt-0.5">{s.attended}/{s.total} attended</div>
                                </div>
                                <span className="font-bold text-emerald-400 text-base">{s.pct}</span>
                            </div>
                        ))}
                    </div>
                </div>
            </div>
        </StudentLayout>
    );
}
