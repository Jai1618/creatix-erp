import React, { useState } from 'react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Student() {
    const [isQROpen, setIsQROpen] = useState(false);
    const [isManualOpen, setIsManualOpen] = useState(false);
    const [editName, setEditName] = useState(null);

    return (
        <AdminLayout activePage="student-att" pageTitle="Student Attendance">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Student Attendance</h2>
                    <p className="text-slate-400 text-sm mt-1">QR-based attendance tracking with 5-minute dynamic codes</p>
                </div>
                <div className="flex gap-3">
                    <button
                        onClick={() => setIsQROpen(true)}
                        className="flex items-center gap-2 px-4 py-2 bg-cyan-500 text-white text-sm font-bold rounded-lg hover:bg-cyan-600 shadow-lg shadow-cyan-500/20 transition-all"
                    >
                        <span className="material-symbols-outlined text-[16px]">qr_code_2</span>Generate QR
                    </button>
                    <button
                        onClick={() => setIsManualOpen(true)}
                        className="flex items-center gap-2 px-4 py-2 bg-[#1A1A2E] border border-white/10 text-slate-300 text-sm font-semibold rounded-lg hover:bg-white/5 transition-all"
                    >
                        <span className="material-symbols-outlined text-[16px]">edit</span>Manual Entry
                    </button>
                </div>
            </div>

            {/* Stats */}
            <div className="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                {[
                    ['Present Today', '218', 'group', 'emerald'],
                    ['Absent', '29', 'person_off', 'red'],
                    ['Late', '14', 'schedule', 'amber'],
                    ['Avg Attendance', '87%', 'bar_chart', 'indigo'],
                ].map(([l, v, i, c], idx) => (
                    <div key={idx} className="glass-card rounded-xl p-5">
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-[11px] font-bold uppercase tracking-wider text-slate-400">{l}</p>
                                <h3 className="font-headline text-3xl font-bold text-white mt-1.5">{v}</h3>
                            </div>
                            <div className={`p-2.5 bg-${c}-500/10 rounded-xl`}>
                                <span className={`material-symbols-outlined text-${c}-400 text-[22px]`}>{i}</span>
                            </div>
                        </div>
                    </div>
                ))}
            </div>

            {/* Filter + Table */}
            <div className="glass-card rounded-xl overflow-hidden">
                <div className="px-5 py-4 border-b border-white/10 bg-[#1A1A2E]/50 flex flex-wrap gap-3">
                    <select className="bg-[#1A1A2E] border border-white/10 text-sm text-slate-300 rounded-lg px-3 py-2"><option>All Batches</option><option>FS-Oct23</option><option>DS-Oct23</option></select>
                    <input type="date" className="bg-[#1A1A2E] border border-white/10 text-sm text-slate-300 rounded-lg px-3 py-2"/>
                    <input type="text" placeholder="Search student..." className="bg-[#1A1A2E] border border-white/10 text-sm text-slate-300 rounded-lg px-3 py-2 flex-1"/>
                    <button className="px-3 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500 transition-all">Apply</button>
                </div>
                <table className="w-full text-left border-collapse">
                    <thead>
                        <tr className="bg-[#1A1A2E]/30 border-b border-white/5">
                            {['Student', 'Batch', 'Check-In', 'Check-Out', 'Overall %', 'Status', 'Action'].map((h, i) => (
                                <th key={i} className="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">{h}</th>
                            ))}
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-white/5">
                        {[
                            ['Priya Mehta', 'FS-Oct23', '09:02 AM', '05:30 PM', 92, 'emerald'],
                            ['Arjun Kapoor', 'DS-Oct23', '09:25 AM', '—', 78, 'amber'],
                            ['Sneha Gupta', 'Python-Nov23', '—', '—', 0, 'red'],
                            ['Rahul Verma', 'FS-Oct23', '09:10 AM', '05:15 PM', 88, 'emerald'],
                        ].map(([name, batch, checkIn, checkOut, pct, c], idx) => (
                            <tr key={idx} className="hover:bg-white/3 transition-colors">
                                <td className="px-5 py-4">
                                    <div className="flex items-center gap-3">
                                        <div className={`w-8 h-8 rounded-full bg-${c}-500/20 flex items-center justify-center text-xs font-bold text-${c}-400`}>
                                            {name.substring(0, 1).toUpperCase()}
                                        </div>
                                        <span className="text-sm font-bold text-white">{name}</span>
                                    </div>
                                </td>
                                <td className="px-5 py-4"><span className="px-2 py-0.5 bg-[#1A1A2E] text-xs text-slate-400 rounded font-mono">{batch}</span></td>
                                <td className={`px-5 py-4 text-sm ${checkIn === '—' ? 'text-red-400' : 'text-emerald-400'} font-mono`}>{checkIn}</td>
                                <td className="px-5 py-4 text-sm text-slate-400 font-mono">{checkOut}</td>
                                <td className="px-5 py-4">
                                    <div className="flex items-center gap-2">
                                        <div className="flex-1 h-1.5 bg-white/5 rounded-full max-w-[80px]">
                                            <div className={`h-full bg-${c}-400 rounded-full`} style={{ width: `${pct}%` }}></div>
                                        </div>
                                        <span className={`text-xs font-bold text-${c}-400`}>{pct}%</span>
                                    </div>
                                </td>
                                <td className="px-5 py-4">
                                    <span className={`px-2.5 py-1 text-xs font-bold rounded-full bg-${c}-500/10 text-${c}-400 border border-${c}-500/20`}>
                                        {pct === 0 ? 'Absent' : (pct < 75 ? 'Low' : 'Present')}
                                    </span>
                                </td>
                                <td className="px-5 py-4 text-right">
                                    <button onClick={() => setEditName(name)} className="p-1.5 text-slate-400 hover:text-white hover:bg-white/5 rounded-lg transition-all">
                                        <span className="material-symbols-outlined text-[16px]">edit</span>
                                    </button>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>

            {/* QR MODAL */}
            {isQROpen && (
                <div className="fixed inset-0 z-[60] flex items-center justify-center p-4">
                    <div className="modal-backdrop absolute inset-0 bg-black/60" onClick={() => setIsQROpen(false)}></div>
                    <div className="relative w-full max-w-sm bg-[#16213E] border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
                        <div className="flex items-center justify-between px-6 py-4 border-b border-white/10">
                            <h3 className="font-headline font-bold text-white">Dynamic QR Code</h3>
                            <button onClick={() => setIsQROpen(false)} className="text-slate-400 hover:text-white p-1.5 rounded-lg"><span className="material-symbols-outlined">close</span></button>
                        </div>
                        <div className="p-6 text-center">
                            <div className="w-44 h-44 bg-[#1A1A2E] border border-white/10 rounded-2xl flex items-center justify-center mx-auto mb-4">
                                <div className="grid grid-cols-6 gap-0.5 p-3">
                                    {Array.from({ length: 36 }).map((_, i) => (
                                        <div key={i} className={`w-4 h-4 rounded-sm ${i % 2 === 0 ? 'bg-cyan-500' : 'bg-white/5'}`}></div>
                                    ))}
                                </div>
                            </div>
                            <button onClick={() => setIsQROpen(false)} className="w-full py-2.5 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500">
                                Refresh QR
                            </button>
                        </div>
                    </div>
                </div>
            )}

            {/* EDIT ATT MODAL */}
            {editName && (
                <div className="fixed inset-0 z-[60] flex items-center justify-center p-4">
                    <div className="modal-backdrop absolute inset-0 bg-black/60" onClick={() => setEditName(null)}></div>
                    <div className="relative w-full max-w-sm bg-[#16213E] border border-white/10 rounded-2xl shadow-2xl z-10">
                        <div className="flex items-center justify-between px-6 py-4 border-b border-white/10">
                            <h3 className="font-headline font-bold text-white">Edit Attendance – <span>{editName}</span></h3>
                            <button onClick={() => setEditName(null)} className="text-slate-400 hover:text-white p-1.5 rounded-lg"><span className="material-symbols-outlined">close</span></button>
                        </div>
                        <div className="px-6 py-5 space-y-4">
                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Status</label>
                                <select className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white"><option>Present</option><option>Absent</option><option>Late</option></select>
                            </div>
                        </div>
                        <div className="flex justify-between px-6 py-4 border-t border-white/10">
                            <button onClick={() => setEditName(null)} className="px-4 py-2 text-sm text-slate-400 hover:text-white rounded-lg">Cancel</button>
                            <button onClick={() => setEditName(null)} className="px-5 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Update</button>
                        </div>
                    </div>
                </div>
            )}
        </AdminLayout>
    );
}
