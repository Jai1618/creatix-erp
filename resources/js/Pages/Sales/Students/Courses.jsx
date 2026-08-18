import React from 'react';
import SalesLayout from '@/Layouts/SalesLayout';

export default function Courses() {
    return (
        <SalesLayout activePage="students-courses" pageTitle="Course Allocation">
            <div className="max-w-2xl mx-auto glass-card rounded-xl p-6 space-y-4">
                <h3 className="font-headline font-bold text-white text-base">Course Allocation Management</h3>
                <div>
                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Student</label>
                    <select className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"><option>Aryan Sharma (EN2024001)</option></select>
                </div>
                <div>
                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Assign Additional Course</label>
                    <select className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"><option>UI/UX Design Masterclass</option><option>DevOps & Cloud Fundamentals</option></select>
                </div>
                <button className="w-full py-2.5 bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-sm rounded-lg shadow-lg shadow-emerald-500/20 transition-all">Allocate Course</button>
            </div>
        </SalesLayout>
    );
}
