import React, { useState } from 'react';
import TeacherLayout from '@/Layouts/TeacherLayout';

export default function StudentReport({ batches = [], selectedBatch = 'FS-Nov23', summaryStats = {}, records = [] }) {
    const [batchFilter, setBatchFilter] = useState(selectedBatch);
    const [searchQuery, setSearchQuery] = useState('');
    const [statusFilter, setStatusFilter] = useState('All');

    const filteredRecords = records.filter(r => {
        const matchesBatch = batchFilter === 'All Batches' || r.batch === batchFilter;
        const matchesSearch = r.name.toLowerCase().includes(searchQuery.toLowerCase()) || 
                              r.rollNo.toLowerCase().includes(searchQuery.toLowerCase());
        const matchesStatus = statusFilter === 'All' || r.status === statusFilter;
        return matchesBatch && matchesSearch && matchesStatus;
    });

    const exportCsv = () => {
        const headers = ['Roll No', 'Student Name', 'Batch', 'Conducted', 'Present', 'Absent', 'Percentage', 'Status'];
        const rows = filteredRecords.map(r => [r.rollNo, r.name, r.batch, r.conducted, r.present, r.absent, `${r.percentage}%`, r.status]);
        const csvContent = 'data:text/csv;charset=utf-8,' + [headers.join(','), ...rows.map(e => e.join(','))].join('\n');
        const encodedUri = encodeURI(csvContent);
        const link = document.createElement('a');
        link.setAttribute('href', encodedUri);
        link.setAttribute('download', `Attendance_Report_${batchFilter}.csv`);
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    };

    return (
        <TeacherLayout activePage="attendance.student-report" pageTitle="Attendance Analytics & Reports">
            <div className="max-w-7xl mx-auto space-y-8 pb-8">
                {/* Header Banner */}
                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-6 rounded-2xl bg-gradient-to-r from-[#0F172A] via-[#1E293B] to-[#0F172A] border border-slate-700/80 shadow-lg">
                    <div>
                        <span className="text-indigo-400 text-xs font-bold uppercase tracking-wider">Attendance Insights & Thresholds</span>
                        <h2 className="text-2xl md:text-3xl font-headline font-extrabold text-white tracking-tight mt-1">
                            Student Attendance Analytics
                        </h2>
                        <p className="text-slate-300 text-sm mt-1">Comprehensive breakdown of lecture attendance percentages, absences, and 75% threshold compliance.</p>
                    </div>
                    <button
                        onClick={exportCsv}
                        className="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-200 text-xs font-bold flex items-center gap-2 transition-colors cursor-pointer shrink-0"
                    >
                        <span className="material-symbols-outlined text-[18px]">download</span>
                        Export CSV Report
                    </button>
                </div>

                {/* Summary KPI Cards */}
                <div className="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <div className="p-4 rounded-2xl bg-[#0F172A] border border-slate-700/80 shadow-md">
                        <span className="text-xs uppercase tracking-wider font-bold text-slate-400">Total Lectures Held</span>
                        <div className="text-2xl font-bold text-white mt-1">{summaryStats.totalClassesHeld || 42} Sessions</div>
                        <span className="text-xs text-indigo-400 mt-1 block">Since Semester Start</span>
                    </div>
                    <div className="p-4 rounded-2xl bg-[#0F172A] border border-slate-700/80 shadow-md">
                        <span className="text-xs uppercase tracking-wider font-bold text-slate-400">Batch Average Rate</span>
                        <div className="text-2xl font-bold text-emerald-400 mt-1">{summaryStats.avgBatchAttendance || '89.4%'}</div>
                        <span className="text-xs text-emerald-500 mt-1 block">Healthy participation</span>
                    </div>
                    <div className="p-4 rounded-2xl bg-[#0F172A] border border-slate-700/80 shadow-md">
                        <span className="text-xs uppercase tracking-wider font-bold text-slate-400">Above 75% Safe Zone</span>
                        <div className="text-2xl font-bold text-cyan-400 mt-1">{summaryStats.studentsAboveThreshold || 28} Students</div>
                        <span className="text-xs text-cyan-500 mt-1 block">Eligible for examinations</span>
                    </div>
                    <div className="p-4 rounded-2xl bg-[#0F172A] border border-slate-700/80 shadow-md">
                        <span className="text-xs uppercase tracking-wider font-bold text-slate-400">Critical Defaulters (&lt;75%)</span>
                        <div className="text-2xl font-bold text-red-400 mt-1">{summaryStats.defaultersCount || 4} Students</div>
                        <span className="text-xs text-red-400 mt-1 block">Requires counseling</span>
                    </div>
                </div>

                {/* Filters and Search Bar */}
                <div className="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-[#0F172A] p-4 rounded-2xl border border-slate-700/80">
                    <div className="flex flex-wrap items-center gap-2">
                        {batches.map((b) => (
                            <button
                                key={b}
                                onClick={() => setBatchFilter(b)}
                                className={`px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all cursor-pointer ${
                                    batchFilter === b
                                        ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/30'
                                        : 'bg-slate-800 text-slate-400 hover:text-white'
                                }`}
                            >
                                {b}
                            </button>
                        ))}
                    </div>
                    <div className="flex items-center gap-3">
                        <select
                            value={statusFilter}
                            onChange={(e) => setStatusFilter(e.target.value)}
                            className="bg-slate-800 border border-slate-700 rounded-xl px-3 py-2 text-xs text-white focus:outline-none"
                        >
                            <option value="All">All Statuses</option>
                            <option value="Excellent">Excellent (&ge;95%)</option>
                            <option value="Good">Good (80-94%)</option>
                            <option value="Warning">Warning (75-79%)</option>
                            <option value="Critical">Critical (&lt;75%)</option>
                        </select>
                        <div className="relative">
                            <span className="material-symbols-outlined absolute left-3 top-2.5 text-slate-400 text-[18px]">search</span>
                            <input
                                type="text"
                                value={searchQuery}
                                onChange={(e) => setSearchQuery(e.target.value)}
                                placeholder="Search by name or roll..."
                                className="w-full sm:w-56 bg-slate-800/80 border border-slate-700 rounded-xl pl-9 pr-3 py-2 text-xs text-white placeholder-slate-400 focus:outline-none"
                            />
                        </div>
                    </div>
                </div>

                {/* Detailed Table */}
                <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl shadow-lg overflow-hidden">
                    <div className="overflow-x-auto">
                        <table className="w-full text-left text-xs border-collapse">
                            <thead>
                                <tr className="bg-slate-800/90 text-slate-300 font-bold uppercase tracking-wider border-b border-slate-700">
                                    <th className="p-4">Roll No</th>
                                    <th className="p-4">Student Name</th>
                                    <th className="p-4">Batch</th>
                                    <th className="p-4 text-center">Conducted</th>
                                    <th className="p-4 text-center">Attended</th>
                                    <th className="p-4 text-center">Absences</th>
                                    <th className="p-4 w-44">Attendance Percentage</th>
                                    <th className="p-4 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-800">
                                {filteredRecords.map((r, i) => (
                                    <tr key={i} className="hover:bg-slate-800/40 transition-colors">
                                        <td className="p-4 font-mono font-semibold text-slate-400">{r.rollNo}</td>
                                        <td className="p-4 font-bold text-white text-sm">{r.name}</td>
                                        <td className="p-4">
                                            <span className="px-2 py-0.5 rounded-md bg-slate-800 text-indigo-300 font-mono text-[11px] border border-slate-700 font-bold">
                                                {r.batch}
                                            </span>
                                        </td>
                                        <td className="p-4 text-center font-mono text-slate-300">{r.conducted}</td>
                                        <td className="p-4 text-center font-mono font-bold text-emerald-400">{r.present}</td>
                                        <td className="p-4 text-center font-mono font-bold text-red-400">{r.absent}</td>
                                        <td className="p-4">
                                            <div className="space-y-1">
                                                <div className="flex justify-between font-mono font-bold text-xs">
                                                    <span className={r.percentage < 75 ? 'text-red-400' : 'text-white'}>{r.percentage}%</span>
                                                </div>
                                                <div className="h-1.5 w-full bg-slate-800 rounded-full overflow-hidden">
                                                    <div 
                                                        className={`h-full rounded-full ${
                                                            r.percentage >= 90 ? 'bg-emerald-400' :
                                                            r.percentage >= 75 ? 'bg-indigo-400' :
                                                            'bg-red-500'
                                                        }`}
                                                        style={{ width: `${r.percentage}%` }}
                                                    ></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td className="p-4 text-center">
                                            <span className={`px-2.5 py-1 rounded-full text-[10px] font-bold ${
                                                r.status === 'Excellent' ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-500/30' :
                                                r.status === 'Good' ? 'bg-cyan-500/15 text-cyan-300 border border-cyan-500/30' :
                                                r.status === 'Warning' ? 'bg-amber-500/15 text-amber-300 border border-amber-500/30' :
                                                'bg-red-500/15 text-red-300 border border-red-500/30 font-extrabold'
                                            }`}>
                                                {r.status}
                                            </span>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </TeacherLayout>
    );
}
