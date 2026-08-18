import React from 'react';
import TeacherLayout from '@/Layouts/TeacherLayout';
import { Link } from '@inertiajs/react';

const batches = [
    { name: 'FS-Nov23', course: 'Full Stack Development', students: 32, ongoing: true, schedule: 'Mon-Wed-Fri 9AM', room: 'Lab A', progress: 72 },
    { name: 'DS-Oct23', course: 'Data Science Pro', students: 28, ongoing: true, schedule: 'Tue-Thu 11AM', room: 'Lab B', progress: 58 },
    { name: 'WD-Jan24', course: 'Web Development', students: 24, ongoing: false, schedule: 'Mon-Wed 2PM', room: 'Lab A', progress: 35 },
    { name: 'ML-Mar24', course: 'ML & AI Basics', students: 30, ongoing: true, schedule: 'Fri 4PM', room: 'Lab C', progress: 20 },
    { name: 'BE-Feb24', course: 'Backend Engineering', students: 26, ongoing: false, schedule: 'Tue 10AM', room: 'Lab B', progress: 45 },
];

export default function Batches() {
    return (
        <TeacherLayout activePage="classes.batches" pageTitle="Batch-wise Classes">
            <div className="flex items-center justify-between mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Batch-wise Classes</h2>
                    <p className="text-slate-400 text-sm mt-1">Overview of all assigned batches and their progress</p>
                </div>
            </div>
            <div className="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                {batches.map((b, i) => (
                    <div key={i} className="glass-card rounded-xl p-5 hover:border-white/20 transition-all">
                        <div className="flex items-start justify-between mb-4">
                            <div>
                                <div className="font-headline font-bold text-white text-base">{b.name}</div>
                                <div className="text-slate-400 text-xs mt-0.5">{b.course}</div>
                            </div>
                            <span className={`px-2 py-0.5 rounded-full text-[10px] font-bold ${b.ongoing ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : 'bg-slate-500/10 text-slate-400 border border-slate-500/20'}`}>
                                {b.ongoing ? 'Ongoing' : 'Scheduled'}
                            </span>
                        </div>
                        <div className="space-y-2 mb-4">
                            <div className="flex items-center gap-2 text-xs text-slate-400">
                                <span className="material-symbols-outlined text-[14px]">group</span>
                                {b.students} Students
                            </div>
                            <div className="flex items-center gap-2 text-xs text-slate-400">
                                <span className="material-symbols-outlined text-[14px]">schedule</span>
                                {b.schedule}
                            </div>
                            <div className="flex items-center gap-2 text-xs text-slate-400">
                                <span className="material-symbols-outlined text-[14px]">room</span>
                                {b.room}
                            </div>
                        </div>
                        <div className="mb-1 flex justify-between text-xs">
                            <span className="text-slate-400">Course Progress</span>
                            <span className="font-bold text-white">{b.progress}%</span>
                        </div>
                        <div className="h-1.5 rounded-full bg-white/10 overflow-hidden">
                            <div className="h-full bg-indigo-500 rounded-full" style={{ width: `${b.progress}%` }}></div>
                        </div>
                        <div className="mt-4 flex gap-2">
                            <Link href="/teacher/attendance/student" className="flex-1 text-center py-1.5 bg-indigo-500/10 text-indigo-400 text-xs font-bold rounded-lg hover:bg-indigo-500/20 transition-all">Attendance</Link>
                            <Link href="/teacher/progress/marks" className="flex-1 text-center py-1.5 bg-white/5 text-slate-300 text-xs font-bold rounded-lg hover:bg-white/10 transition-all">Marks</Link>
                        </div>
                    </div>
                ))}
            </div>
        </TeacherLayout>
    );
}
