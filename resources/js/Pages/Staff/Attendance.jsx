import React, { useState } from 'react';
import { router } from '@inertiajs/react';
import StaffLayout from '@/Layouts/StaffLayout';

export default function Attendance({
    clockedIn = false,
    clockTime = '08:54 AM',
    monthlyRate = '94%',
    workingHours = '164 hrs',
    lateCount = 1,
    logs = [],
    shift = 'Morning (09:00 AM - 05:00 PM)'
}) {
    const [isSubmitting, setIsSubmitting] = useState(false);

    const handleClockToggle = () => {
        setIsSubmitting(true);
        router.post('/staff/attendance/clock', {}, {
            preserveScroll: true,
            onFinish: () => setIsSubmitting(false),
        });
    };

    const attendanceLogs = logs.length > 0 ? logs : [
        { date: 'Today (Oct 24)', in: '08:54 AM', out: '—', hours: '6h 15m', status: 'Present', color: 'emerald' },
        { date: 'Yesterday (Oct 23)', in: '08:58 AM', out: '05:02 PM', hours: '8h 04m', status: 'Present', color: 'emerald' },
        { date: 'Fri (Oct 20)', in: '09:12 AM', out: '05:10 PM', hours: '7h 58m', status: 'Late Check-in', color: 'amber' },
        { date: 'Thu (Oct 19)', in: '08:50 AM', out: '05:00 PM', hours: '8h 10m', status: 'Present', color: 'emerald' },
        { date: 'Wed (Oct 18)', in: '—', out: '—', hours: '0h 00m', status: 'Casual Leave', color: 'indigo' },
    ];

    return (
        <StaffLayout activePage="attendance" pageTitle="Attendance & Punch Logs">
            <div className="max-w-7xl mx-auto space-y-6">
                {/* Clock In / Out Banner Card */}
                <div className="bg-[#0F172A] border-2 border-slate-700/80 rounded-2xl p-6 flex flex-col md:flex-row items-center justify-between gap-6 shadow-xl relative overflow-hidden">
                    <div className="space-y-1.5 text-center md:text-left z-10">
                        <div className="flex items-center justify-center md:justify-start gap-2.5">
                            <span className="text-xs font-bold uppercase tracking-wider text-slate-300">Current Shift Status</span>
                            <span className={`px-3 py-0.5 rounded-full text-xs font-bold uppercase ${clockedIn ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 shadow-sm' : 'bg-red-500/20 text-red-300 border border-red-500/40'}`}>
                                {clockedIn ? 'Clocked In' : 'Clocked Out'}
                            </span>
                        </div>
                        <h2 className="text-2xl font-headline font-bold text-white tracking-tight">Assigned Shift: {shift}</h2>
                        <p className="text-slate-300 text-xs font-medium">
                            {clockedIn ? `Checked in today at ${clockTime}` : 'You have not checked in for today yet.'}
                        </p>
                    </div>

                    <div className="flex items-center gap-4 z-10">
                        <button 
                            onClick={handleClockToggle}
                            disabled={isSubmitting}
                            className={`flex items-center gap-2.5 px-7 py-3.5 rounded-xl font-bold text-sm shadow-xl transition-all cursor-pointer ${
                                isSubmitting ? 'opacity-50 cursor-not-allowed' : ''
                            } ${
                                clockedIn 
                                    ? 'bg-red-600 hover:bg-red-500 text-white shadow-red-950/40 border border-red-400/40' 
                                    : 'bg-emerald-600 hover:bg-emerald-500 text-white shadow-emerald-950/40 border border-emerald-400/40'
                            }`}
                        >
                            <span className="material-symbols-outlined text-[20px]">{clockedIn ? 'logout' : 'fingerprint'}</span>
                            {isSubmitting ? 'Recording...' : (clockedIn ? 'Clock Out Now' : 'Clock In Now')}
                        </button>
                    </div>
                </div>

                {/* 3 Metric Cards */}
                <div className="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl p-5 shadow-lg">
                        <p className="text-xs font-bold text-slate-300 uppercase tracking-wider">Monthly Attendance Rate</p>
                        <div className="flex items-baseline gap-2.5 mt-2">
                            <h3 className="text-3xl font-headline font-bold text-white">{monthlyRate}</h3>
                            <span className="text-xs text-emerald-400 font-bold bg-emerald-500/10 px-2 py-0.5 rounded-full border border-emerald-500/30">+2% vs last month</span>
                        </div>
                        <div className="w-full h-2 bg-slate-800 rounded-full mt-3.5 overflow-hidden">
                            <div className="h-full bg-emerald-400 rounded-full shadow-[0_0_8px_rgba(52,211,153,0.8)]" style={{ width: monthlyRate }}></div>
                        </div>
                    </div>

                    <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl p-5 shadow-lg">
                        <p className="text-xs font-bold text-slate-300 uppercase tracking-wider">Working Hours Completed</p>
                        <div className="flex items-baseline gap-2.5 mt-2">
                            <h3 className="text-3xl font-headline font-bold text-white">{workingHours}</h3>
                            <span className="text-xs text-slate-300 font-semibold">Goal: 176 hrs</span>
                        </div>
                        <div className="w-full h-2 bg-slate-800 rounded-full mt-3.5 overflow-hidden">
                            <div className="h-full bg-cyan-400 rounded-full shadow-[0_0_8px_rgba(0,163,255,0.8)] w-[88%]"></div>
                        </div>
                    </div>

                    <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl p-5 shadow-lg">
                        <p className="text-xs font-bold text-slate-300 uppercase tracking-wider">Late Check-ins This Month</p>
                        <div className="flex items-baseline gap-2.5 mt-2">
                            <h3 className="text-3xl font-headline font-bold text-amber-400">{lateCount} Time</h3>
                            <span className="text-xs text-slate-300 font-semibold">Grace: 15 mins</span>
                        </div>
                        <div className="w-full h-2 bg-slate-800 rounded-full mt-3.5 overflow-hidden">
                            <div className="h-full bg-amber-400 rounded-full w-[10%] shadow-[0_0_8px_rgba(251,191,36,0.8)]"></div>
                        </div>
                    </div>
                </div>

                {/* Attendance Logs Table */}
                <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl overflow-hidden shadow-xl">
                    <div className="px-6 py-4 border-b border-slate-700 flex justify-between items-center bg-[#1E293B]">
                        <div>
                            <h3 className="font-headline font-bold text-white text-base">Recent Attendance & Punch History</h3>
                            <p className="text-xs text-slate-300 mt-0.5">Chronological biometric and manual records</p>
                        </div>
                        <span className="text-xs text-cyan-300 font-bold bg-cyan-500/10 px-3 py-1 rounded-xl border border-cyan-500/30">Last {attendanceLogs.length} Days</span>
                    </div>
                    <div className="overflow-x-auto">
                        <table className="w-full text-left text-xs">
                            <thead>
                                <tr className="bg-slate-800 text-slate-200 border-b border-slate-700 uppercase tracking-wider font-bold">
                                    <th className="px-6 py-4">Date</th>
                                    <th className="px-6 py-4">Punch In</th>
                                    <th className="px-6 py-4">Punch Out</th>
                                    <th className="px-6 py-4">Total Hours</th>
                                    <th className="px-6 py-4 text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-800 text-sm">
                                {attendanceLogs.map((log, idx) => (
                                    <tr key={idx} className="hover:bg-slate-800/40 transition-colors">
                                        <td className="px-6 py-4 font-bold text-white">{log.date}</td>
                                        <td className="px-6 py-4 text-emerald-400 font-mono font-bold">{log.in}</td>
                                        <td className="px-6 py-4 text-slate-300 font-mono font-semibold">{log.out}</td>
                                        <td className="px-6 py-4 text-slate-200 font-mono">{log.hours}</td>
                                        <td className="px-6 py-4 text-right">
                                            <span className={`inline-flex items-center px-3 py-1 rounded-full text-xs font-bold ${
                                                log.color === 'emerald' ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-500/30' :
                                                log.color === 'amber' ? 'bg-amber-500/15 text-amber-300 border border-amber-500/30' :
                                                log.color === 'indigo' ? 'bg-indigo-500/15 text-indigo-300 border border-indigo-500/30' :
                                                'bg-red-500/15 text-red-300 border border-red-500/30'
                                            }`}>
                                                {log.status}
                                            </span>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </StaffLayout>
    );
}
