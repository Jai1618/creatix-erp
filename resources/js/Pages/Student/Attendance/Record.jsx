import React from 'react';
import StudentLayout from '@/Layouts/StudentLayout';

const records = [
    { date: '24 Jul 2026', subject: 'HTML & CSS', status: 'Present', time: '09:00 AM' },
    { date: '22 Jul 2026', subject: 'JavaScript ES6', status: 'Present', time: '09:00 AM' },
    { date: '20 Jul 2026', subject: 'JavaScript Async', status: 'Absent', time: '09:00 AM' },
    { date: '18 Jul 2026', subject: 'CSS Flexbox & Grid', status: 'Present', time: '09:00 AM' },
];

export default function Record() {
    return (
        <StudentLayout activePage="attendance.record" pageTitle="Attendance Record">
            <div className="max-w-4xl mx-auto glass-card rounded-xl overflow-hidden">
                <div className="px-5 py-4 border-b border-white/10 bg-[#1A1A2E]/50">
                    <h4 className="font-headline font-bold text-white text-sm">Detailed Daily Attendance Log</h4>
                </div>
                <table className="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr className="bg-[#1A1A2E]/30 border-b border-white/5 text-slate-400 font-bold uppercase">
                            <th className="px-5 py-3.5">Date</th>
                            <th className="px-5 py-3.5">Subject</th>
                            <th className="px-5 py-3.5">Time</th>
                            <th className="px-5 py-3.5">Status</th>
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-white/5">
                        {records.map((r, i) => (
                            <tr key={i} className="hover:bg-white/3">
                                <td className="px-5 py-3.5 text-slate-300 font-mono">{r.date}</td>
                                <td className="px-5 py-3.5 text-white font-bold">{r.subject}</td>
                                <td className="px-5 py-3.5 text-slate-400 font-mono">{r.time}</td>
                                <td className="px-5 py-3.5">
                                    <span className={`px-2 py-0.5 rounded-full text-[10px] font-bold ${r.status === 'Present' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : 'bg-red-500/10 text-red-400 border border-red-500/20'}`}>{r.status}</span>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </StudentLayout>
    );
}
