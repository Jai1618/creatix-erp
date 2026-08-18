import React from 'react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function AttendanceReport() {
    return (
        <AdminLayout activePage="student-attendance" pageTitle="Student Attendance Report">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Student Attendance Report</h2>
                    <p className="text-slate-400 text-sm mt-1">Daily attendance overview and percentage breakdown</p>
                </div>
                <div className="flex gap-3">
                    <select className="bg-[#1A1A2E] border border-white/10 text-sm text-slate-300 rounded-lg px-3 py-2">
                        <option>Arjun Kapoor (CX-23001)</option>
                        <option>Priya Sharma (CX-23042)</option>
                    </select>
                    <select className="bg-[#1A1A2E] border border-white/10 text-sm text-slate-300 rounded-lg px-3 py-2">
                        <option>July 2026</option>
                        <option>June 2026</option>
                    </select>
                </div>
            </div>

            {/* Attendance Stats */}
            <div className="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                {[
                    ['Present Days', '22 Days', 'check_circle', 'emerald'],
                    ['Absent Days', '2 Days', 'cancel', 'red'],
                    ['Late Marks', '1 Day', 'schedule', 'amber'],
                    ['Percentage', '92%', 'bar_chart', 'indigo'],
                ].map(([l, v, i, c], idx) => (
                    <div key={idx} className="glass-card rounded-xl p-5">
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-[11px] font-bold uppercase tracking-wider text-slate-400">{l}</p>
                                <h3 className="font-headline text-2xl font-bold text-white mt-1.5">{v}</h3>
                            </div>
                            <div className={`p-2.5 bg-${c}-500/10 rounded-xl`}>
                                <span className={`material-symbols-outlined text-${c}-400 text-[22px]`}>{i}</span>
                            </div>
                        </div>
                    </div>
                ))}
            </div>

            {/* Calendar Attendance Log */}
            <div className="glass-card rounded-xl p-6">
                <h3 className="font-headline font-bold text-white mb-6">July 2026 Attendance Calendar</h3>
                <div className="grid grid-cols-7 gap-2 text-center text-xs font-bold text-slate-400 uppercase mb-4">
                    <div>Mon</div><div>Tue</div><div>Wed</div><div>Thu</div><div>Fri</div><div>Sat</div><div>Sun</div>
                </div>
                <div className="grid grid-cols-7 gap-2">
                    {Array.from({ length: 31 }, (_, i) => i + 1).map((day) => {
                        let status = 'present';
                        if ([5, 12, 19, 26].includes(day)) status = 'sunday';
                        else if ([7, 18].includes(day)) status = 'absent';
                        else if (day === 14) status = 'late';
                        else if (day > 19) status = 'future';

                        const color = status === 'present'
                            ? 'bg-emerald-500/15 border-emerald-500/30 text-emerald-400'
                            : status === 'absent'
                            ? 'bg-red-500/15 border-red-500/30 text-red-400'
                            : status === 'late'
                            ? 'bg-amber-500/15 border-amber-500/30 text-amber-400'
                            : status === 'sunday'
                            ? 'bg-white/5 border-white/10 text-slate-500'
                            : 'bg-transparent border-white/5 text-slate-700';

                        return (
                            <div key={day} className={`border rounded-xl p-3 h-20 flex flex-col justify-between ${color}`}>
                                <span className="text-xs font-bold">{day}</span>
                                <span className="text-[9px] uppercase font-extrabold tracking-wider">
                                    {status === 'present' ? 'Present' : status === 'absent' ? 'Absent' : status === 'late' ? 'Late' : status === 'sunday' ? 'Sun' : '—'}
                                </span>
                            </div>
                        );
                    })}
                </div>
            </div>
        </AdminLayout>
    );
}
