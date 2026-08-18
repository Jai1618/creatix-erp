import React from 'react';
import StudentLayout from '@/Layouts/StudentLayout';

export default function Profile() {
    return (
        <StudentLayout activePage="profile" pageTitle="My Profile">
            <div className="max-w-4xl mx-auto glass-card rounded-xl p-8 space-y-6">
                <div className="flex items-center gap-6 pb-6 border-b border-white/10">
                    <div className="w-20 h-20 rounded-full bg-indigo-500/20 text-indigo-400 border-2 border-indigo-500/30 flex items-center justify-center font-bold text-2xl">
                        AS
                    </div>
                    <div>
                        <h2 className="font-headline font-bold text-2xl text-white">Aryan Sharma</h2>
                        <p className="text-slate-400 text-sm">Enrollment ID: EN2024001</p>
                        <span className="inline-block mt-2 px-3 py-0.5 rounded-full bg-emerald-500/10 text-emerald-400 text-xs font-bold border border-emerald-500/20">Active Student</span>
                    </div>
                </div>

                <div className="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                    <div><span className="text-slate-500 block text-xs font-bold uppercase mb-1">Email</span><span className="text-white font-medium">aryan@creatix.edu</span></div>
                    <div><span className="text-slate-500 block text-xs font-bold uppercase mb-1">Phone</span><span className="text-white font-medium">+91 98765 43210</span></div>
                    <div><span className="text-slate-500 block text-xs font-bold uppercase mb-1">Course</span><span className="text-white font-medium">Full Stack Web Development</span></div>
                    <div><span className="text-slate-500 block text-xs font-bold uppercase mb-1">Batch</span><span className="text-white font-medium">FS-Nov23</span></div>
                    <div><span className="text-slate-500 block text-xs font-bold uppercase mb-1">Joined Date</span><span className="text-white font-medium">15 Nov 2023</span></div>
                    <div><span className="text-slate-500 block text-xs font-bold uppercase mb-1">Emergency Contact</span><span className="text-white font-medium">+91 98765 00000</span></div>
                </div>
            </div>
        </StudentLayout>
    );
}
