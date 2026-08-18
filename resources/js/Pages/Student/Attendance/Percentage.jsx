import React from 'react';
import StudentLayout from '@/Layouts/StudentLayout';

export default function Percentage() {
    return (
        <StudentLayout activePage="attendance.percentage" pageTitle="Attendance Percentage">
            <div className="max-w-xl mx-auto glass-card rounded-xl p-8 text-center space-y-6">
                <h3 className="font-headline font-bold text-white text-xl">Minimum Attendance Requirement</h3>
                <p className="text-slate-400 text-sm">You are required to maintain a minimum of 75% attendance to sit for final examinations.</p>

                <div className="w-40 h-40 rounded-full border-8 border-emerald-500/30 border-t-emerald-500 flex flex-col items-center justify-center mx-auto">
                    <span className="text-3xl font-headline font-bold text-emerald-400">92%</span>
                    <span className="text-[10px] text-slate-400 uppercase tracking-widest font-bold">Safe Zone</span>
                </div>

                <div className="p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs font-bold">
                    ✓ Your attendance is well above the required threshold of 75%. Keep it up!
                </div>
            </div>
        </StudentLayout>
    );
}
