import React, { useState } from 'react';
import StudentLayout from '@/Layouts/StudentLayout';
import { Link } from '@inertiajs/react';

const initialRecords = [
    { id: 1, date: '26 Aug 2026', day: 'Wednesday', subject: 'Advanced JavaScript & Async JS', code: 'CS-102', time: '09:02 AM', status: 'Present', method: 'QR Scan', faculty: 'Er. Sandeep Verma' },
    { id: 2, date: '25 Aug 2026', day: 'Tuesday', subject: 'HTML5 & CSS3 Masterclass', code: 'CS-101', time: '09:00 AM', status: 'Present', method: 'QR Scan', faculty: 'Dr. Priya Sharma' },
    { id: 3, date: '24 Aug 2026', day: 'Monday', subject: 'React.js & State Management', code: 'CS-201', time: '02:05 PM', status: 'Present', method: 'Biometric', faculty: 'Dr. Priya Sharma' },
    { id: 4, date: '22 Aug 2026', day: 'Saturday', subject: 'HTML5 & CSS3 Lab Practice', code: 'CS-101', time: '09:14 AM', status: 'Late', method: 'Faculty Punch', faculty: 'Dr. Priya Sharma' },
    { id: 5, date: '21 Aug 2026', day: 'Friday', subject: 'JavaScript DOM Manipulation', code: 'CS-102', time: '-', status: 'Absent', method: 'Medical Leave', faculty: 'Er. Sandeep Verma' },
    { id: 6, date: '20 Aug 2026', day: 'Thursday', subject: 'React Component Architecture', code: 'CS-201', time: '02:00 PM', status: 'Present', method: 'QR Scan', faculty: 'Dr. Priya Sharma' },
    { id: 7, date: '19 Aug 2026', day: 'Wednesday', subject: 'CSS Grid & Responsive Design', code: 'CS-101', time: '09:01 AM', status: 'Present', method: 'QR Scan', faculty: 'Dr. Priya Sharma' },
];

export default function Record() {
    const [search, setSearch] = useState('');
    const [statusFilter, setStatusFilter] = useState('all');
    const [exportToast, setExportToast] = useState(false);

    const filteredRecords = initialRecords.filter(r => {
        const matchesSearch = r.subject.toLowerCase().includes(search.toLowerCase()) || r.code.toLowerCase().includes(search.toLowerCase());
        const matchesStatus = statusFilter === 'all' || r.status.toLowerCase() === statusFilter.toLowerCase();
        return matchesSearch && matchesStatus;
    });

    const handleExport = () => {
        setExportToast(true);
        setTimeout(() => setExportToast(false), 3000);
    };

    return (
        <StudentLayout activePage="attendance.record" pageTitle="Daily Attendance Log">
            <div className="space-y-6 pb-8 max-w-6xl mx-auto w-full">
                {/* Header */}
                <div className="p-6 sm:p-7 rounded-2xl bg-gradient-to-r from-[#0F172A] via-[#1E293B] to-[#0F172A] border border-slate-700/80 shadow-lg flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <div className="flex items-center gap-2 mb-1">
                            <span className="text-xs font-bold font-mono text-indigo-400">STUDENT LOGS</span>
                            <span className="text-slate-600 text-xs">•</span>
                            <span className="text-slate-300 text-xs">August 2026 Session</span>
                        </div>
                        <h2 className="text-2xl sm:text-3xl font-headline font-black text-white tracking-tight">Daily Attendance Sheet</h2>
                        <p className="text-slate-300 text-xs sm:text-sm mt-1">Detailed timestamps, punch methods, and faculty verification logs.</p>
                    </div>

                    <div className="flex items-center gap-3">
                        <button 
                            onClick={handleExport}
                            className="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold shadow-lg shadow-indigo-600/30 transition-all"
                        >
                            <span className="material-symbols-outlined text-[18px]">download</span>
                            Export Log (CSV/PDF)
                        </button>
                    </div>
                </div>

                {exportToast && (
                    <div className="p-4 rounded-xl bg-emerald-950/90 border border-emerald-500/50 text-emerald-200 text-sm font-semibold flex items-center gap-2 shadow-lg animate-in fade-in duration-200">
                        <span className="material-symbols-outlined text-emerald-400">check_circle</span>
                        Attendance report exported successfully!
                    </div>
                )}

                {/* Filters & Search Bar */}
                <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl p-5 shadow-lg flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4">
                    <div className="relative flex-1 max-w-md">
                        <span className="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[20px]">search</span>
                        <input 
                            type="text" 
                            placeholder="Search by subject or course code..."
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                            className="w-full bg-slate-800 border border-slate-700 focus:border-indigo-500 rounded-xl pl-10 pr-4 py-2.5 text-xs sm:text-sm text-white outline-none"
                        />
                    </div>

                    <div className="flex items-center gap-2 overflow-x-auto pb-1 sm:pb-0">
                        {['all', 'present', 'late', 'absent'].map(filter => (
                            <button
                                key={filter}
                                onClick={() => setStatusFilter(filter)}
                                className={`px-3.5 py-2 rounded-xl text-xs font-bold uppercase tracking-wider transition-all whitespace-nowrap ${
                                    statusFilter === filter
                                        ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/30'
                                        : 'bg-slate-800 text-slate-300 hover:text-white hover:bg-slate-700'
                                }`}
                            >
                                {filter}
                            </button>
                        ))}
                    </div>
                </div>

                {/* Table Container */}
                <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl overflow-hidden shadow-lg">
                    <div className="overflow-x-auto">
                        <table className="w-full text-left text-xs sm:text-sm border-collapse min-w-[700px]">
                            <thead>
                                <tr className="bg-slate-900/80 border-b border-slate-800 text-slate-400 font-bold uppercase tracking-wider text-[11px]">
                                    <th className="px-6 py-4">Date & Day</th>
                                    <th className="px-6 py-4">Course Subject</th>
                                    <th className="px-6 py-4">Punch Time</th>
                                    <th className="px-6 py-4">Verification</th>
                                    <th className="px-6 py-4">Instructor</th>
                                    <th className="px-6 py-4 text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-800/80">
                                {filteredRecords.length > 0 ? (
                                    filteredRecords.map((r) => (
                                        <tr key={r.id} className="hover:bg-slate-800/40 transition-colors">
                                            <td className="px-6 py-4">
                                                <div className="font-bold text-white text-xs sm:text-sm font-mono">{r.date}</div>
                                                <div className="text-[11px] text-slate-400 font-medium">{r.day}</div>
                                            </td>
                                            <td className="px-6 py-4">
                                                <div className="font-bold text-white text-xs sm:text-sm">{r.subject}</div>
                                                <div className="text-[11px] text-indigo-400 font-mono font-semibold">{r.code}</div>
                                            </td>
                                            <td className="px-6 py-4 font-mono text-slate-300 font-semibold">
                                                {r.time}
                                            </td>
                                            <td className="px-6 py-4">
                                                <span className="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-800 text-slate-300 text-xs font-medium border border-slate-700">
                                                    <span className="material-symbols-outlined text-[14px] text-indigo-400">qr_code_2</span>
                                                    {r.method}
                                                </span>
                                            </td>
                                            <td className="px-6 py-4 text-slate-300 font-medium">
                                                {r.faculty}
                                            </td>
                                            <td className="px-6 py-4 text-right">
                                                <span className={`inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold border ${
                                                    r.status === 'Present' ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/30' :
                                                    r.status === 'Late' ? 'bg-amber-500/10 text-amber-400 border-amber-500/30' :
                                                    'bg-rose-500/10 text-rose-400 border-rose-500/30'
                                                }`}>
                                                    <span className={`w-1.5 h-1.5 rounded-full ${
                                                        r.status === 'Present' ? 'bg-emerald-400' :
                                                        r.status === 'Late' ? 'bg-amber-400' : 'bg-rose-400'
                                                    }`}></span>
                                                    {r.status}
                                                </span>
                                            </td>
                                        </tr>
                                    ))
                                ) : (
                                    <tr>
                                        <td colSpan="6" className="px-6 py-12 text-center text-slate-400">
                                            No attendance records found matching your search criteria.
                                        </td>
                                    </tr>
                                )}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </StudentLayout>
    );
}
