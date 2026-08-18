import React from 'react';
import TeacherLayout from '@/Layouts/TeacherLayout';

const reportData = [
    { name: 'FS-Nov23', totalClasses: 42, avgAttendance: '89%', topAttender: 'Aryan Sharma (98%)', lowAttender: 'Priya Patel (74%)' },
    { name: 'DS-Oct23', totalClasses: 38, avgAttendance: '92%', topAttender: 'Rahul Singh (100%)', lowAttender: 'Neha Gupta (81%)' },
    { name: 'WD-Jan24', totalClasses: 24, avgAttendance: '84%', topAttender: 'Vikram Kumar (95%)', lowAttender: 'Suresh Kumar (70%)' },
];

export default function StudentReport() {
    return (
        <TeacherLayout activePage="attendance.student-report" pageTitle="Attendance Report">
            <div className="flex items-center justify-between mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Student Attendance Report</h2>
                    <p className="text-slate-400 text-sm mt-1">Batch-wise summary and analytics of student attendance</p>
                </div>
                <button className="flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500 transition-all">
                    <span className="material-symbols-outlined text-[16px]">download</span> Export PDF
                </button>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">
                {reportData.map((r, i) => (
                    <div key={i} className="glass-card rounded-xl p-5">
                        <div className="flex items-center justify-between mb-4">
                            <h3 className="font-headline font-bold text-white text-base">{r.name}</h3>
                            <span className="px-2.5 py-1 rounded-full bg-emerald-500/10 text-emerald-400 text-xs font-bold">{r.avgAttendance} Avg</span>
                        </div>
                        <div className="space-y-2 text-xs">
                            <div className="flex justify-between text-slate-400"><span>Total Classes Held:</span><span className="text-white font-bold">{r.totalClasses}</span></div>
                            <div className="flex justify-between text-slate-400"><span>Top Student:</span><span className="text-emerald-400 font-bold">{r.topAttender}</span></div>
                            <div className="flex justify-between text-slate-400"><span>Needs Attention:</span><span className="text-amber-400 font-bold">{r.lowAttender}</span></div>
                        </div>
                    </div>
                ))}
            </div>
        </TeacherLayout>
    );
}
