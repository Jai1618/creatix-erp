import React, { useState } from 'react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Interviews() {
    const [isScheduleOpen, setIsScheduleOpen] = useState(false);

    return (
        <AdminLayout activePage="interviews" pageTitle="Interview Tracking">
            <div className="flex items-center justify-between mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Interview Schedule &amp; Tracking</h2>
                    <p className="text-slate-400 text-sm mt-1">Schedule and track mock and corporate placement interviews</p>
                </div>
                <button
                    onClick={() => setIsScheduleOpen(true)}
                    className="flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all"
                >
                    <span className="material-symbols-outlined text-[16px]">calendar_month</span>Schedule Interview
                </button>
            </div>

            <div className="glass-card rounded-xl overflow-hidden">
                <div className="px-5 py-4 border-b border-white/10 bg-[#1A1A2E]/50">
                    <h4 className="font-headline font-bold text-white text-sm">Scheduled Interviews</h4>
                </div>
                <table className="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr className="bg-[#1A1A2E]/30 border-b border-white/5">
                            {['Student', 'Company', 'Interview Date', 'Type', 'Status'].map((h, i) => (
                                <th key={i} className="px-5 py-3 font-bold uppercase tracking-wider text-slate-400">{h}</th>
                            ))}
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-white/5">
                        {[
                            ['Arjun Kapoor', 'TCS Mumbai', '22 Jul 2026', 'Technical Round', 'scheduled', 'indigo'],
                            ['Priya Sharma', 'Infosys', '25 Jul 2026', 'HR Round', 'scheduled', 'indigo'],
                            ['Sneha Gupta', 'Wipro', '18 Jul 2026', 'Coding Assessment', 'completed', 'emerald'],
                        ].map(([name, comp, date, type, status, c], idx) => (
                            <tr key={idx} className="hover:bg-white/3">
                                <td className="px-5 py-3.5 font-bold text-white">{name}</td>
                                <td className="px-5 py-3.5 text-slate-300 font-semibold">{comp}</td>
                                <td className="px-5 py-3.5 text-slate-500 font-mono">{date}</td>
                                <td className="px-5 py-3.5 text-slate-400">{type}</td>
                                <td className="px-5 py-3.5">
                                    <span className={`px-2.5 py-1 text-xs font-bold rounded-full bg-${c}-500/10 text-${c}-400 border border-${c}-500/20 capitalize`}>
                                        {status}
                                    </span>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>

            {/* SCHEDULE MODAL */}
            {isScheduleOpen && (
                <div className="fixed inset-0 z-[60] flex items-center justify-center p-4">
                    <div className="modal-backdrop absolute inset-0 bg-black/60" onClick={() => setIsScheduleOpen(false)}></div>
                    <div className="relative w-full max-w-md bg-[#16213E] border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
                        <div className="flex items-center justify-between px-6 py-4 border-b border-white/10">
                            <h3 className="font-headline font-bold text-white text-base">Schedule Placement Interview</h3>
                            <button onClick={() => setIsScheduleOpen(false)} className="text-slate-400 hover:text-white p-1.5 rounded-lg"><span className="material-symbols-outlined">close</span></button>
                        </div>
                        <div className="px-6 py-5 space-y-4">
                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Select Student</label>
                                <select className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white"><option>Arjun Kapoor</option><option>Priya Sharma</option></select>
                            </div>
                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Company Name</label>
                                <input type="text" placeholder="e.g. TCS" className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white"/>
                            </div>
                        </div>
                        <div className="flex justify-between px-6 py-4 border-t border-white/10">
                            <button onClick={() => setIsScheduleOpen(false)} className="px-4 py-2 text-sm text-slate-400 hover:text-white rounded-lg">Cancel</button>
                            <button onClick={() => setIsScheduleOpen(false)} className="px-5 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Schedule</button>
                        </div>
                    </div>
                </div>
            )}
        </AdminLayout>
    );
}
