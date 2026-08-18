import React, { useState } from 'react';
import StaffLayout from '@/Layouts/StaffLayout';

export default function Attendance() {
    const [clockedIn, setClockedIn] = useState(true);
    const [clockTime, setClockTime] = useState('08:54 AM');

    const logs = [
        { date: 'Today (Oct 24)', in: '08:54 AM', out: '—', hours: '6h 15m', status: 'Present', color: 'emerald' },
        { date: 'Yesterday (Oct 23)', in: '08:58 AM', out: '05:02 PM', hours: '8h 04m', status: 'Present', color: 'emerald' },
        { date: 'Fri (Oct 20)', in: '09:12 AM', out: '05:10 PM', hours: '7h 58m', status: 'Late Check-in', color: 'amber' },
        { date: 'Thu (Oct 19)', in: '08:50 AM', out: '05:00 PM', hours: '8h 10m', status: 'Present', color: 'emerald' },
        { date: 'Wed (Oct 18)', in: '—', out: '—', hours: '0h 00m', status: 'Casual Leave', color: 'indigo' },
    ];

    const toggleClock = () => {
        if (!clockedIn) {
            setClockedIn(true);
            setClockTime(new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }));
        } else {
            setClockedIn(false);
        }
    };

    return (
        <StaffLayout activePage="attendance" pageTitle="Attendance & Punch Logs">
            <div className="max-w-7xl mx-auto space-y-6">
                {/* Clock In / Out Banner Card */}
                <div className="glass-card p-6 flex flex-col md:flex-row items-center justify-between gap-6 border-l-4 border-l-indigo-500">
                    <div className="space-y-1 text-center md:text-left">
                        <div className="flex items-center justify-center md:justify-start gap-2">
                            <span className="text-xs font-bold uppercase tracking-wider text-slate-400">Current Shift Status</span>
                            <span className={`px-2 py-0.5 rounded-full text-[10px] font-bold uppercase ${clockedIn ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : 'bg-red-500/10 text-red-400 border border-red-500/20'}`}>
                                {clockedIn ? 'Clocked In' : 'Clocked Out'}
                            </span>
                        </div>
                        <h2 className="text-2xl font-headline font-bold text-white">Shift: Morning (09:00 AM - 05:00 PM)</h2>
                        <p className="text-slate-400 text-xs">
                            {clockedIn ? `Checked in today at ${clockTime}` : 'You have not checked in for today yet.'}
                        </p>
                    </div>

                    <div className="flex items-center gap-4">
                        <button 
                            onClick={toggleClock}
                            className={`flex items-center gap-2 px-6 py-3 rounded-xl font-bold text-sm shadow-xl transition-all ${
                                clockedIn 
                                    ? 'bg-red-500/20 text-red-300 border border-red-500/30 hover:bg-red-500/30' 
                                    : 'bg-emerald-600 text-white hover:bg-emerald-500 shadow-emerald-500/20'
                            }`}
                        >
                            <span className="material-symbols-outlined">{clockedIn ? 'logout' : 'fingerprint'}</span>
                            {clockedIn ? 'Clock Out' : 'Clock In Now'}
                        </button>
                    </div>
                </div>

                {/* 3 Metric Cards */}
                <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div className="glass-card p-5">
                        <p className="text-xs font-bold text-slate-400 uppercase tracking-wider">Monthly Attendance Rate</p>
                        <div className="flex items-baseline gap-2 mt-2">
                            <h3 className="text-3xl font-headline font-bold text-white">94%</h3>
                            <span className="text-xs text-emerald-400 font-medium">+2% vs last month</span>
                        </div>
                        <div className="w-full h-1.5 bg-white/5 rounded-full mt-3 overflow-hidden">
                            <div className="h-full bg-emerald-400 w-[94%]"></div>
                        </div>
                    </div>

                    <div className="glass-card p-5">
                        <p className="text-xs font-bold text-slate-400 uppercase tracking-wider">Working Hours Completed</p>
                        <div className="flex items-baseline gap-2 mt-2">
                            <h3 className="text-3xl font-headline font-bold text-white">164 hrs</h3>
                            <span className="text-xs text-slate-400 font-medium">Goal: 176 hrs</span>
                        </div>
                        <div className="w-full h-1.5 bg-white/5 rounded-full mt-3 overflow-hidden">
                            <div className="h-full bg-indigo-500 w-[88%]"></div>
                        </div>
                    </div>

                    <div className="glass-card p-5">
                        <p className="text-xs font-bold text-slate-400 uppercase tracking-wider">Late Check-ins This Month</p>
                        <div className="flex items-baseline gap-2 mt-2">
                            <h3 className="text-3xl font-headline font-bold text-amber-400">1 Time</h3>
                            <span className="text-xs text-slate-400 font-medium">Oct 20 (9:12 AM)</span>
                        </div>
                        <div className="w-full h-1.5 bg-white/5 rounded-full mt-3 overflow-hidden">
                            <div className="h-full bg-amber-400 w-[10%]"></div>
                        </div>
                    </div>
                </div>

                {/* Attendance Logs Table */}
                <div className="glass-card rounded-xl overflow-hidden">
                    <div className="px-6 py-4 border-b border-white/10 flex justify-between items-center bg-[#16213E]/50">
                        <h3 className="font-headline font-bold text-white text-base">Recent Attendance Logs</h3>
                        <span className="text-xs text-slate-400">Showing last 5 working days</span>
                    </div>
                    <div className="overflow-x-auto">
                        <table className="w-full text-left text-xs">
                            <thead>
                                <tr className="bg-white/5 border-b border-white/5 text-slate-400 uppercase tracking-wider">
                                    <th className="px-6 py-3.5 font-bold">Date</th>
                                    <th className="px-6 py-3.5 font-bold">Clock In</th>
                                    <th className="px-6 py-3.5 font-bold">Clock Out</th>
                                    <th className="px-6 py-3.5 font-bold">Duration</th>
                                    <th className="px-6 py-3.5 font-bold text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-white/5">
                                {logs.map((log, idx) => (
                                    <tr key={idx} className="hover:bg-white/[0.02] transition-colors">
                                        <td className="px-6 py-4 font-bold text-white">{log.date}</td>
                                        <td className="px-6 py-4 text-slate-300 font-mono">{log.in}</td>
                                        <td className="px-6 py-4 text-slate-300 font-mono">{log.out}</td>
                                        <td className="px-6 py-4 text-slate-400">{log.hours}</td>
                                        <td className="px-6 py-4 text-right">
                                            <span className={`inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold ${
                                                log.color === 'emerald' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' :
                                                log.color === 'amber' ? 'bg-amber-500/10 text-amber-400 border border-amber-500/20' :
                                                'bg-indigo-500/10 text-indigo-400 border border-indigo-500/20'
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
