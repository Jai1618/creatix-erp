import React from 'react';
import StudentLayout from '@/Layouts/StudentLayout';

export default function TodayClasses() {
    return (
        <StudentLayout activePage="classes.today" pageTitle="Today's Classes">
            <div className="max-w-4xl mx-auto space-y-4">
                {[
                    { time: '09:00 AM - 11:00 AM', title: 'HTML & CSS Fundamentals', teacher: 'Dr. Priya Sharma', room: 'Lab A', status: 'Completed' },
                    { time: '02:00 PM - 04:00 PM', title: 'JavaScript ES6 & Async JS', teacher: 'Dr. Priya Sharma', room: 'Lab C', status: 'Upcoming' },
                ].map((c, i) => (
                    <div key={i} className="glass-card rounded-xl p-6 flex items-center justify-between">
                        <div>
                            <span className="text-xs font-mono text-indigo-400 font-bold">{c.time}</span>
                            <h3 className="font-headline font-bold text-white text-base mt-1">{c.title}</h3>
                            <p className="text-xs text-slate-400 mt-0.5">Faculty: {c.teacher} · Location: {c.room}</p>
                        </div>
                        <span className={`px-3 py-1 rounded-full text-xs font-bold ${c.status === 'Completed' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : 'bg-indigo-500/10 text-indigo-400 border border-indigo-500/20'}`}>{c.status}</span>
                    </div>
                ))}
            </div>
        </StudentLayout>
    );
}
