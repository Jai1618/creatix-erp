import React from 'react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Profile({ student = null }) {
    const studentData = student || {
        name: 'Arjun Kapoor',
        roll_no: 'CX-23001',
        course: 'Data Science Pro',
        email: 'arjun.k@example.com',
        phone: '+91 9123456789',
        branch: 'Mumbai Main Branch',
        status: 'Active',
    };

    return (
        <AdminLayout activePage="student-profile" pageTitle="Student Profile">
            {/* Profile Header Card */}
            <div className="glass-card rounded-2xl p-6 mb-6 relative overflow-hidden group">
                <div className="absolute top-0 right-0 w-32 h-32 bg-indigo-500/10 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-105"></div>
                <div className="flex flex-col md:flex-row items-center gap-6 relative z-10">
                    <div className="w-24 h-24 rounded-full bg-gradient-to-tr from-indigo-500 to-cyan-400 p-[3px] shrink-0">
                        <div className="w-full h-full rounded-full bg-[#16213E] flex items-center justify-center font-headline text-3xl font-extrabold text-white">
                            {(studentData.name || 'AK').split(' ').map(n => n[0]).join('')}
                        </div>
                    </div>
                    <div className="flex-1 text-center md:text-left">
                        <div className="flex flex-wrap items-center justify-center md:justify-start gap-3">
                            <h2 className="font-headline text-2xl font-bold text-white">{studentData.name}</h2>
                            <span className="px-2.5 py-0.5 text-xs font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 rounded-full">
                                {studentData.status}
                            </span>
                        </div>
                        <p className="text-slate-400 text-sm mt-1">Roll No: <span className="font-mono text-indigo-400">{studentData.roll_no}</span> &nbsp;·&nbsp; {studentData.course}</p>
                        <div className="flex flex-wrap justify-center md:justify-start gap-4 mt-4 text-xs text-slate-500">
                            <div className="flex items-center gap-1.5"><span className="material-symbols-outlined text-[16px]">mail</span>{studentData.email}</div>
                            <div className="flex items-center gap-1.5"><span className="material-symbols-outlined text-[16px]">call</span>{studentData.phone}</div>
                            <div className="flex items-center gap-1.5"><span className="material-symbols-outlined text-[16px]">location_on</span>{studentData.branch}</div>
                        </div>
                    </div>
                    <div className="flex gap-2">
                        <button className="px-4 py-2 border border-white/10 hover:bg-white/5 rounded-lg text-slate-300 text-xs font-bold transition-all flex items-center gap-1.5">
                            <span className="material-symbols-outlined text-[16px]">edit</span>Edit Profile
                        </button>
                        <button className="px-4 py-2 bg-indigo-600 text-white text-xs font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all flex items-center gap-1.5">
                            <span className="material-symbols-outlined text-[16px]">badge</span>Generate ID Card
                        </button>
                    </div>
                </div>
            </div>

            {/* Profile Bento Details */}
            <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div className="space-y-6">
                    <div className="glass-card rounded-xl p-5">
                        <h4 className="font-headline font-bold text-white text-sm border-b border-white/10 pb-3 mb-4">Academic Details</h4>
                        <div className="space-y-3.5 text-xs text-slate-400">
                            <div className="flex justify-between"><span className="font-medium">Current Batch:</span><span class="text-white font-semibold">DS-Oct23 (Morning)</span></div>
                            <div className="flex justify-between"><span className="font-medium">Course Duration:</span><span class="text-white font-semibold">6 Months</span></div>
                            <div className="flex justify-between"><span className="font-medium">Enrollment Date:</span><span class="text-white font-semibold">15 Oct 2023</span></div>
                            <div className="flex justify-between"><span className="font-medium">Admission Counselor:</span><span class="text-white font-semibold">Ms. Ruchi Verma</span></div>
                        </div>
                    </div>
                </div>

                <div className="glass-card rounded-xl p-5 lg:col-span-2">
                    <h4 className="font-headline font-bold text-white text-sm border-b border-white/10 pb-3 mb-5">Performance &amp; Attendance</h4>
                    <div className="grid grid-cols-2 gap-4 mb-6">
                        <div className="bg-[#1A1A2E] rounded-xl p-4 border border-white/5">
                            <p className="text-xs text-slate-500 uppercase font-bold tracking-wider mb-2">Overall Attendance</p>
                            <div className="flex items-center justify-between">
                                <h3 className="font-headline text-3xl font-extrabold text-white">92%</h3>
                                <div className="w-10 h-10 bg-indigo-500/10 rounded-lg flex items-center justify-center text-indigo-400"><span className="material-symbols-outlined">event_available</span></div>
                            </div>
                        </div>
                        <div className="bg-[#1A1A2E] rounded-xl p-4 border border-white/5">
                            <p className="text-xs text-slate-500 uppercase font-bold tracking-wider mb-2">Assignment Score</p>
                            <div className="flex items-center justify-between">
                                <h3 className="font-headline text-3xl font-extrabold text-white">8.7<span className="text-xs text-slate-500">/10</span></h3>
                                <div className="w-10 h-10 bg-emerald-500/10 rounded-lg flex items-center justify-center text-emerald-400"><span className="material-symbols-outlined">analytics</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </AdminLayout>
    );
}
