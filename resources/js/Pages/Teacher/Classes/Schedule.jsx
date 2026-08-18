import React from 'react';
import TeacherLayout from '@/Layouts/TeacherLayout';

const days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri'];
const schedule = {
    'Mon': [
        { time: '09:00', batch: 'FS-Nov23', subject: 'HTML & CSS', room: 'Lab A', color: 'indigo' },
        { time: '14:00', batch: 'WD-Jan24', subject: 'React Basics', room: 'Lab A', color: 'violet' },
    ],
    'Tue': [
        { time: '11:00', batch: 'DS-Oct23', subject: 'Python Intro', room: 'Lab B', color: 'cyan' },
        { time: '10:00', batch: 'BE-Feb24', subject: 'Node.js APIs', room: 'Lab B', color: 'emerald' },
    ],
    'Wed': [
        { time: '09:00', batch: 'FS-Nov23', subject: 'JavaScript ES6', room: 'Lab C', color: 'indigo' },
        { time: '14:00', batch: 'WD-Jan24', subject: 'CSS Grid', room: 'Lab A', color: 'violet' },
    ],
    'Thu': [
        { time: '11:00', batch: 'DS-Oct23', subject: 'NumPy & Pandas', room: 'Lab B', color: 'cyan' },
    ],
    'Fri': [
        { time: '09:00', batch: 'FS-Nov23', subject: 'React Advanced', room: 'Lab A', color: 'indigo' },
        { time: '16:00', batch: 'ML-Mar24', subject: 'ML Intro', room: 'Lab C', color: 'amber' },
    ],
};

export default function Schedule() {
    return (
        <TeacherLayout activePage="classes.schedule" pageTitle="Class Schedule">
            <div className="mb-8">
                <h2 className="font-headline text-2xl font-bold text-white">Class Schedule</h2>
                <p className="text-slate-400 text-sm mt-1">Weekly class timetable across all your assigned batches</p>
            </div>
            <div className="glass-card rounded-xl overflow-hidden">
                <div className="px-5 py-4 border-b border-white/10 bg-[#1A1A2E]/50">
                    <h4 className="font-headline font-bold text-white text-sm">Weekly Timetable – July 2026</h4>
                </div>
                <div className="grid grid-cols-5 divide-x divide-white/5">
                    {days.map(day => (
                        <div key={day} className="min-h-64">
                            <div className="px-3 py-2.5 border-b border-white/10 bg-[#1A1A2E]/30 text-center">
                                <div className="text-xs font-bold text-slate-300">{day}</div>
                            </div>
                            <div className="p-2 space-y-2">
                                {(schedule[day] || []).map((cls, i) => (
                                    <div key={i} className={`p-2 rounded-lg bg-${cls.color}-500/10 border border-${cls.color}-500/20`}>
                                        <div className="text-[10px] font-mono text-slate-400">{cls.time}</div>
                                        <div className={`text-xs font-bold text-${cls.color}-400`}>{cls.batch}</div>
                                        <div className="text-[10px] text-slate-400 mt-0.5 leading-tight">{cls.subject}</div>
                                        <div className="text-[9px] text-slate-600 mt-0.5">{cls.room}</div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    ))}
                </div>
            </div>
        </TeacherLayout>
    );
}
