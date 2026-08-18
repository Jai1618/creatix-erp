import React, { useState } from 'react';
import TeacherLayout from '@/Layouts/TeacherLayout';

export default function Remarks() {
    return (
        <TeacherLayout activePage="progress.remarks" pageTitle="Student Remarks">
            <div className="flex items-center justify-between mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Student Remarks</h2>
                    <p className="text-slate-400 text-sm mt-1">Add performance feedback and qualitative remarks for students</p>
                </div>
            </div>

            <div className="glass-card rounded-xl p-6 max-w-2xl space-y-4">
                <div>
                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Select Student</label>
                    <select className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"><option>Aryan Sharma (EN2024001)</option><option>Priya Patel (EN2024002)</option></select>
                </div>
                <div>
                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Remark Category</label>
                    <select className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"><option>Academic Performance</option><option>Attendance & Punctuality</option><option>Class Behavior</option></select>
                </div>
                <div>
                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Teacher Notes / Remarks</label>
                    <textarea rows="4" className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white resize-none outline-none focus:border-indigo-500" placeholder="Type remarks here..."></textarea>
                </div>
                <button className="w-full py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-sm rounded-lg shadow-lg shadow-indigo-500/20 transition-all">Submit Remark</button>
            </div>
        </TeacherLayout>
    );
}
