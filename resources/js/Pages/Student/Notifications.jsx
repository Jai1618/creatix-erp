import React from 'react';
import StudentLayout from '@/Layouts/StudentLayout';

export default function Notifications() {
    return (
        <StudentLayout activePage="notifications" pageTitle="Notifications">
            <div className="max-w-3xl mx-auto space-y-3">
                {[
                    { title: 'Mid-Term Exam Schedule Released', body: 'The mid-term exams start from 05 Aug 2026. Please view class schedule.', time: '2 hours ago', read: false },
                    { title: 'Assignment #3 Graded', body: 'Your HTML Portfolio assignment has been evaluated. Score: 90/100.', time: 'Yesterday', read: true },
                    { title: 'Fee Payment Received', body: 'Receipt #REC-2024-042 generated for ₹15,000.', time: '3 days ago', read: true },
                ].map((n, i) => (
                    <div key={i} className={`glass-card rounded-xl p-4 flex items-start gap-3 ${!n.read ? 'border-l-4 border-l-indigo-500 bg-indigo-500/5' : ''}`}>
                        <span className="material-symbols-outlined text-indigo-400 mt-0.5">notifications</span>
                        <div className="flex-1">
                            <div className="text-sm font-bold text-white">{n.title}</div>
                            <p className="text-xs text-slate-400 mt-0.5">{n.body}</p>
                            <span className="text-[10px] text-slate-600 mt-1 block">{n.time}</span>
                        </div>
                    </div>
                ))}
            </div>
        </StudentLayout>
    );
}
