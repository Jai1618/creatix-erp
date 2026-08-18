import React from 'react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Profile({ staff = null }) {
    const staffData = staff || {
        name: 'Dr. Rajesh Kumar',
        designation: 'Senior Professor & Dept. Head',
        staff_id: 'STF-88201',
        department: 'Development Department',
        salary: '₹75,000',
        experience: '12 Years',
        joining_date: '10 Jan 2021',
        status: 'Active',
    };

    return (
        <AdminLayout activePage="staff-profile" pageTitle="Staff Profile">
            <div className="glass-card rounded-2xl p-6 mb-6 relative overflow-hidden group">
                <div className="absolute top-0 right-0 w-32 h-32 bg-emerald-500/10 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-105"></div>
                <div className="flex flex-col md:flex-row items-center gap-6 relative z-10">
                    <div className="w-24 h-24 rounded-full bg-gradient-to-tr from-emerald-500 to-cyan-400 p-[3px] shrink-0">
                        <div className="w-full h-full rounded-full bg-[#16213E] flex items-center justify-center font-headline text-3xl font-extrabold text-white">
                            {(staffData.name || 'RK').replace('Dr. ', '').split(' ').map(n => n[0]).join('')}
                        </div>
                    </div>
                    <div className="flex-1 text-center md:text-left">
                        <div className="flex flex-wrap items-center justify-center md:justify-start gap-3">
                            <h2 className="font-headline text-2xl font-bold text-white">{staffData.name}</h2>
                            <span className="px-2.5 py-0.5 text-xs font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 rounded-full">
                                {staffData.status}
                            </span>
                        </div>
                        <p className="text-slate-400 text-sm mt-1">Designation: <span className="text-emerald-400 font-semibold">{staffData.designation}</span></p>
                        <div className="flex flex-wrap justify-center md:justify-start gap-4 mt-4 text-xs text-slate-500">
                            <div className="flex items-center gap-1.5"><span className="material-symbols-outlined text-[16px]">badge</span>Staff ID: {staffData.staff_id}</div>
                            <div className="flex items-center gap-1.5"><span className="material-symbols-outlined text-[16px]">work</span>{staffData.department}</div>
                        </div>
                    </div>
                    <div className="flex gap-2">
                        <button className="px-4 py-2 border border-white/10 hover:bg-white/5 rounded-lg text-slate-300 text-xs font-bold transition-all flex items-center gap-1">
                            <span className="material-symbols-outlined text-[16px]">edit</span>Edit Profile
                        </button>
                    </div>
                </div>
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div className="glass-card rounded-xl p-5">
                    <h4 className="font-headline font-bold text-white text-sm border-b border-white/10 pb-3 mb-4">Employment Details</h4>
                    <div className="space-y-3.5 text-xs text-slate-400">
                        <div className="flex justify-between"><span className="font-medium">Monthly Salary:</span><span className="text-white font-semibold font-mono">{staffData.salary}</span></div>
                        <div className="flex justify-between"><span className="font-medium">Total Experience:</span><span className="text-white font-semibold">{staffData.experience}</span></div>
                        <div className="flex justify-between"><span className="font-medium">Joining Date:</span><span className="text-white font-semibold">{staffData.joining_date}</span></div>
                        <div className="flex justify-between"><span className="font-medium">Current Load:</span><span className="text-white font-semibold">3 Active Batches</span></div>
                    </div>
                </div>

                <div className="glass-card rounded-xl p-5 lg:col-span-2">
                    <h4 className="font-headline font-bold text-white text-sm border-b border-white/10 pb-3 mb-4">Class Schedule Load</h4>
                    <div className="space-y-3">
                        {[
                            ['FS-Oct23 (Full Stack)', 'Mon, Wed, Fri', '09:00 AM - 11:30 AM', 'Room 302'],
                            ['FS-Nov23 (Full Stack)', 'Tue, Thu', '02:00 PM - 04:30 PM', 'Room 304'],
                            ['DS-Oct23 (Data Science)', 'Sat (Weekend)', '10:00 AM - 04:00 PM', 'Lab 1'],
                        ].map(([name, days, time, room], idx) => (
                            <div key={idx} className="flex items-center justify-between p-3.5 bg-[#1A1A2E] border border-white/5 rounded-xl">
                                <div>
                                    <p className="text-xs font-bold text-white">{name}</p>
                                    <p className="text-[10px] text-slate-500 mt-0.5">{days}</p>
                                </div>
                                <div className="text-right">
                                    <p className="text-xs font-bold text-indigo-400 font-mono">{time}</p>
                                    <p className="text-[9px] text-slate-600">{room}</p>
                                </div>
                            </div>
                        ))}
                    </div>
                </div>
            </div>
        </AdminLayout>
    );
}
