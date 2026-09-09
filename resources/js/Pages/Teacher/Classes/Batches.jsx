import React, { useState } from 'react';
import TeacherLayout from '@/Layouts/TeacherLayout';
import { Link } from '@inertiajs/react';

export default function Batches({ batches = [], stats = {} }) {
    const [selectedTab, setSelectedTab] = useState('all');
    const [searchQuery, setSearchQuery] = useState('');
    const [rosterModalBatch, setRosterModalBatch] = useState(null);

    const filteredBatches = batches.filter(b => {
        const matchesTab = selectedTab === 'all' || b.status.toLowerCase() === selectedTab.toLowerCase();
        const matchesSearch = b.name.toLowerCase().includes(searchQuery.toLowerCase()) || 
                              b.course.toLowerCase().includes(searchQuery.toLowerCase());
        return matchesTab && matchesSearch;
    });

    return (
        <TeacherLayout activePage="classes.batches" pageTitle="Batch-wise Classes">
            <div className="max-w-7xl mx-auto space-y-8 pb-8">
                {/* Header Summary */}
                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-6 rounded-2xl bg-gradient-to-r from-[#0F172A] via-[#1E293B] to-[#0F172A] border border-slate-700/80 shadow-lg">
                    <div>
                        <span className="text-indigo-400 text-xs font-bold uppercase tracking-wider">Curriculum & Cohort Management</span>
                        <h2 className="text-2xl md:text-3xl font-headline font-extrabold text-white tracking-tight mt-1">
                            Assigned Batches
                        </h2>
                        <p className="text-slate-300 text-sm mt-1">Monitor syllabus completion, student enrollment, and schedule rosters.</p>
                    </div>
                    <div className="flex items-center gap-3">
                        <Link 
                            href="/teacher/classes/schedule" 
                            className="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-200 text-xs font-bold flex items-center gap-2 transition-colors"
                        >
                            <span className="material-symbols-outlined text-[18px]">calendar_month</span>
                            View Timetable
                        </Link>
                        <Link 
                            href="/teacher/classes/start" 
                            className="px-4 py-2.5 rounded-xl bg-gradient-to-r from-indigo-600 to-cyan-600 hover:from-indigo-500 hover:to-cyan-500 text-white text-xs font-bold shadow-lg shadow-indigo-500/25 flex items-center gap-2 transition-all"
                        >
                            <span className="material-symbols-outlined text-[18px]">play_circle</span>
                            Start Class
                        </Link>
                    </div>
                </div>

                {/* Metrics Stats */}
                <div className="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <div className="p-4 rounded-2xl bg-[#0F172A] border border-slate-700/80 shadow-md">
                        <span className="text-xs uppercase tracking-wider font-bold text-slate-400">Total Active Batches</span>
                        <div className="text-2xl font-bold text-white mt-1">{stats?.totalActiveBatches || 4} Batches</div>
                        <span className="text-xs text-indigo-400 mt-1 block">Ongoing in Odd Sem</span>
                    </div>
                    <div className="p-4 rounded-2xl bg-[#0F172A] border border-slate-700/80 shadow-md">
                        <span className="text-xs uppercase tracking-wider font-bold text-slate-400">Assigned Students</span>
                        <div className="text-2xl font-bold text-white mt-1">{stats?.totalAssignedStudents || 140} Total</div>
                        <span className="text-xs text-cyan-400 mt-1 block">Across 5 cohorts</span>
                    </div>
                    <div className="p-4 rounded-2xl bg-[#0F172A] border border-slate-700/80 shadow-md">
                        <span className="text-xs uppercase tracking-wider font-bold text-slate-400">Avg. Syllabus Covered</span>
                        <div className="text-2xl font-bold text-white mt-1">{stats?.avgCurriculumProgress || '46.4%'}</div>
                        <span className="text-xs text-emerald-400 mt-1 block">On target schedule</span>
                    </div>
                    <div className="p-4 rounded-2xl bg-[#0F172A] border border-slate-700/80 shadow-md">
                        <span className="text-xs uppercase tracking-wider font-bold text-slate-400">Teaching Workload</span>
                        <div className="text-2xl font-bold text-white mt-1">{stats?.totalWeeklyHours || '19.5 Hrs'}</div>
                        <span className="text-xs text-amber-400 mt-1 block">Weekly Lab & Lectures</span>
                    </div>
                </div>

                {/* Filter and Search Bar */}
                <div className="flex flex-col sm:flex-row justify-between items-stretch sm:items-center gap-4 bg-[#0F172A] p-4 rounded-2xl border border-slate-700/80">
                    <div className="flex items-center gap-2">
                        {['all', 'ongoing', 'scheduled'].map((tab) => (
                            <button
                                key={tab}
                                onClick={() => setSelectedTab(tab)}
                                className={`px-4 py-2 rounded-xl text-xs font-bold capitalize transition-all cursor-pointer ${
                                    selectedTab === tab
                                        ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/30'
                                        : 'bg-slate-800 text-slate-400 hover:text-white hover:bg-slate-700'
                                }`}
                            >
                                {tab}
                            </button>
                        ))}
                    </div>
                    <div className="relative">
                        <span className="material-symbols-outlined absolute left-3 top-2.5 text-slate-400 text-[18px]">search</span>
                        <input
                            type="text"
                            value={searchQuery}
                            onChange={(e) => setSearchQuery(e.target.value)}
                            placeholder="Search batch or course..."
                            className="w-full sm:w-64 bg-slate-800/80 border border-slate-700 rounded-xl pl-9 pr-4 py-2 text-xs text-white placeholder-slate-400 focus:outline-none focus:border-indigo-500"
                        />
                    </div>
                </div>

                {/* Batches Grid */}
                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    {filteredBatches.map((b) => (
                        <div key={b.id} className="bg-[#0F172A] border border-slate-700/80 hover:border-indigo-500/50 rounded-2xl p-5 shadow-lg flex flex-col justify-between transition-all group">
                            <div>
                                <div className="flex items-start justify-between mb-3">
                                    <div>
                                        <div className="flex items-center gap-2">
                                            <h3 className="font-headline font-bold text-white text-lg group-hover:text-indigo-300 transition-colors">{b.name}</h3>
                                        </div>
                                        <p className="text-slate-300 text-xs font-medium mt-0.5 line-clamp-1">{b.course}</p>
                                    </div>
                                    <span className={`px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider ${
                                        b.status === 'Ongoing'
                                            ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-500/30'
                                            : 'bg-slate-800 text-slate-400 border border-slate-700'
                                    }`}>
                                        {b.status}
                                    </span>
                                </div>

                                {/* Active Module Tag */}
                                <div className="p-2.5 rounded-xl bg-slate-800/70 border border-slate-700/70 mb-4">
                                    <div className="text-[10px] uppercase tracking-wider text-slate-400 font-bold">Current Module</div>
                                    <div className="text-xs font-bold text-indigo-300 truncate mt-0.5">{b.activeModule}</div>
                                </div>

                                <div className="space-y-2 mb-4 text-xs text-slate-300">
                                    <div className="flex items-center justify-between">
                                        <span className="flex items-center gap-2 text-slate-400">
                                            <span className="material-symbols-outlined text-[16px] text-slate-400">groups</span>
                                            Enrolled Students
                                        </span>
                                        <span className="font-bold text-white">{b.students} Students</span>
                                    </div>
                                    <div className="flex items-center justify-between">
                                        <span className="flex items-center gap-2 text-slate-400">
                                            <span className="material-symbols-outlined text-[16px] text-slate-400">schedule</span>
                                            Schedule
                                        </span>
                                        <span className="font-semibold text-slate-200">{b.schedule.split('•')[0]}</span>
                                    </div>
                                    <div className="flex items-center justify-between">
                                        <span className="flex items-center gap-2 text-slate-400">
                                            <span className="material-symbols-outlined text-[16px] text-slate-400">room</span>
                                            Location
                                        </span>
                                        <span className="font-semibold text-slate-200">{b.room}</span>
                                    </div>
                                    <div className="flex items-center justify-between">
                                        <span className="flex items-center gap-2 text-slate-400">
                                            <span className="material-symbols-outlined text-[16px] text-slate-400">how_to_reg</span>
                                            Avg. Attendance
                                        </span>
                                        <span className="font-bold text-emerald-400">{b.avgAttendance}</span>
                                    </div>
                                </div>

                                {/* Progress Bar */}
                                <div className="space-y-1.5 pt-2 border-t border-slate-800">
                                    <div className="flex justify-between text-xs font-semibold">
                                        <span className="text-slate-400">Syllabus Progress</span>
                                        <span className="text-indigo-400 font-bold">{b.progress}%</span>
                                    </div>
                                    <div className="h-2 w-full bg-slate-800 rounded-full overflow-hidden">
                                        <div 
                                            className="h-full bg-gradient-to-r from-indigo-500 to-cyan-400 rounded-full transition-all duration-700 shadow-[0_0_8px_rgba(99,102,241,0.5)]" 
                                            style={{ width: `${b.progress}%` }}
                                        ></div>
                                    </div>
                                </div>
                            </div>

                            {/* Action Buttons */}
                            <div className="mt-5 pt-3 border-t border-slate-800 flex gap-2">
                                <Link 
                                    href="/teacher/attendance/student" 
                                    className="flex-1 text-center py-2 bg-indigo-500/15 hover:bg-indigo-500/25 border border-indigo-500/30 text-indigo-300 text-xs font-bold rounded-xl transition-all"
                                >
                                    Attendance
                                </Link>
                                <Link 
                                    href="/teacher/progress/marks" 
                                    className="flex-1 text-center py-2 bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-200 text-xs font-bold rounded-xl transition-all"
                                >
                                    Marks
                                </Link>
                                <button 
                                    onClick={() => setRosterModalBatch(b)}
                                    className="px-3 py-2 bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-300 hover:text-white text-xs font-bold rounded-xl transition-all cursor-pointer"
                                    title="View Batch Details"
                                >
                                    <span className="material-symbols-outlined text-[16px]">info</span>
                                </button>
                            </div>
                        </div>
                    ))}
                </div>

                {/* Batch Details Modal */}
                {rosterModalBatch && (
                    <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm animate-fade-in">
                        <div className="bg-[#0F172A] border border-slate-700 rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-4">
                            <div className="flex justify-between items-center pb-3 border-b border-slate-800">
                                <div>
                                    <h3 className="text-lg font-headline font-bold text-white">{rosterModalBatch.name} Batch Details</h3>
                                    <p className="text-xs text-slate-400">{rosterModalBatch.course}</p>
                                </div>
                                <button 
                                    onClick={() => setRosterModalBatch(null)} 
                                    className="text-slate-400 hover:text-white p-1 rounded-lg hover:bg-slate-800 cursor-pointer"
                                >
                                    <span className="material-symbols-outlined">close</span>
                                </button>
                            </div>
                            <div className="space-y-3 text-xs text-slate-300">
                                <div className="p-3 rounded-xl bg-slate-800/80 border border-slate-700 space-y-1">
                                    <span className="text-slate-400 font-semibold">Active Syllabus Module:</span>
                                    <p className="text-white font-bold text-sm">{rosterModalBatch.activeModule}</p>
                                </div>
                                <div className="grid grid-cols-2 gap-3">
                                    <div className="p-3 rounded-xl bg-slate-800/50 border border-slate-700">
                                        <span className="text-slate-400">Total Enrolled:</span>
                                        <p className="text-white font-bold text-sm mt-0.5">{rosterModalBatch.students} Students</p>
                                    </div>
                                    <div className="p-3 rounded-xl bg-slate-800/50 border border-slate-700">
                                        <span className="text-slate-400">Attendance Average:</span>
                                        <p className="text-emerald-400 font-bold text-sm mt-0.5">{rosterModalBatch.avgAttendance}</p>
                                    </div>
                                </div>
                                <div className="p-3 rounded-xl bg-slate-800/50 border border-slate-700 space-y-1">
                                    <span className="text-slate-400">Schedule & Lab Location:</span>
                                    <p className="text-white font-semibold">{rosterModalBatch.schedule} • {rosterModalBatch.room}</p>
                                </div>
                            </div>
                            <div className="pt-3 border-t border-slate-800 flex justify-end gap-3">
                                <button 
                                    onClick={() => setRosterModalBatch(null)}
                                    className="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-bold transition-all cursor-pointer"
                                >
                                    Close
                                </button>
                                <Link 
                                    href="/teacher/classes/start"
                                    className="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold transition-all flex items-center gap-1.5"
                                >
                                    <span className="material-symbols-outlined text-[16px]">play_circle</span>
                                    Launch Class
                                </Link>
                            </div>
                        </div>
                    </div>
                )}
            </div>
        </TeacherLayout>
    );
}
