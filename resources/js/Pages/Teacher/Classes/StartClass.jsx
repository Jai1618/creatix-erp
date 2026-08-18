import React, { useState } from 'react';
import TeacherLayout from '@/Layouts/TeacherLayout';

export default function StartClass() {
    const [selected, setSelected] = useState(null);
    const classes = [
        { time: '11:00 AM', batch: 'DS-Oct23', subject: 'Intro to Python', room: 'Lab B', students: 28, started: false },
        { time: '02:00 PM', batch: 'WD-Jan24', subject: 'React Fundamentals', room: 'Lab A', students: 24, started: false },
        { time: '04:00 PM', batch: 'FS-Nov23', subject: 'JavaScript ES6+', room: 'Lab C', students: 32, started: false },
    ];
    return (
        <TeacherLayout activePage="classes.start" pageTitle="Start Class">
            <div className="mb-8">
                <h2 className="font-headline text-2xl font-bold text-white">Start Class</h2>
                <p className="text-slate-400 text-sm mt-1">Select and start your upcoming class sessions</p>
            </div>
            <div className="grid grid-cols-1 md:grid-cols-2 gap-5">
                {classes.map((c, i) => (
                    <div key={i} className={`glass-card rounded-xl p-6 transition-all cursor-pointer ${selected === i ? 'border-indigo-500/50 bg-indigo-500/5' : 'hover:border-white/20'}`} onClick={() => setSelected(i)}>
                        <div className="flex items-center justify-between mb-4">
                            <div className="flex items-center gap-3">
                                <div className="w-10 h-10 rounded-lg bg-indigo-500/20 text-indigo-400 flex items-center justify-center">
                                    <span className="material-symbols-outlined">class</span>
                                </div>
                                <div>
                                    <div className="font-headline font-bold text-white text-sm">{c.batch}</div>
                                    <div className="text-slate-400 text-xs">{c.subject}</div>
                                </div>
                            </div>
                            <span className="text-xs font-mono text-slate-400">{c.time}</span>
                        </div>
                        <div className="flex items-center gap-4 text-xs text-slate-400 mb-5">
                            <span className="flex items-center gap-1"><span className="material-symbols-outlined text-[14px]">room</span>{c.room}</span>
                            <span className="flex items-center gap-1"><span className="material-symbols-outlined text-[14px]">group</span>{c.students} students</span>
                        </div>
                        <button className={`w-full py-2.5 rounded-lg text-sm font-bold flex items-center justify-center gap-2 transition-all ${selected === i ? 'bg-indigo-600 text-white hover:bg-indigo-500 shadow-lg shadow-indigo-500/30' : 'bg-white/5 text-slate-300 hover:bg-white/10'}`}>
                            <span className="material-symbols-outlined text-[16px]">play_circle</span>
                            {selected === i ? 'Start Now →' : 'Select to Start'}
                        </button>
                    </div>
                ))}
            </div>
        </TeacherLayout>
    );
}
