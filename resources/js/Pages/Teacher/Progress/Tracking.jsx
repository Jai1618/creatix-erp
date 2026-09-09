import React, { useState } from 'react';
import TeacherLayout from '@/Layouts/TeacherLayout';

export default function Tracking({ batches = [], selectedBatch = 'FS-Nov23', courseTitle = 'Full Stack Web Development (MERN/Laravel)', overallProgress = 74, modules = [], performanceMetrics = {} }) {
    const [currentBatch, setCurrentBatch] = useState(selectedBatch);

    return (
        <TeacherLayout activePage="progress.tracking" pageTitle="Syllabus & Curriculum Tracking">
            <div className="max-w-7xl mx-auto space-y-8 pb-8">
                {/* Header Banner */}
                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-6 rounded-2xl bg-gradient-to-r from-[#0F172A] via-[#1E293B] to-[#0F172A] border border-slate-700/80 shadow-lg">
                    <div>
                        <span className="text-indigo-400 text-xs font-bold uppercase tracking-wider">Curriculum Roadmap & Milestone Delivery</span>
                        <h2 className="text-2xl md:text-3xl font-headline font-extrabold text-white tracking-tight mt-1">
                            Syllabus Progress Tracking
                        </h2>
                        <p className="text-slate-300 text-sm mt-1">{courseTitle} • Overall {overallProgress}% Completed</p>
                    </div>
                    {/* Batch Filter Buttons */}
                    <div className="flex items-center gap-2 overflow-x-auto">
                        {batches.map((b) => (
                            <button
                                key={b}
                                onClick={() => setCurrentBatch(b)}
                                className={`px-3.5 py-2 rounded-xl text-xs font-bold transition-all cursor-pointer ${
                                    currentBatch === b
                                        ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/30'
                                        : 'bg-slate-800 text-slate-400 hover:text-white'
                                }`}
                            >
                                {b}
                            </button>
                        ))}
                    </div>
                </div>

                {/* KPI Metrics */}
                <div className="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <div className="p-4 rounded-2xl bg-[#0F172A] border border-slate-700/80 shadow-md">
                        <span className="text-xs uppercase tracking-wider font-bold text-slate-400">Batch Avg GPA</span>
                        <div className="text-2xl font-bold text-emerald-400 mt-1">{performanceMetrics.batchAvgGpa || '8.6 / 10'}</div>
                        <span className="text-xs text-emerald-500 mt-1 block">Excellent Performance</span>
                    </div>
                    <div className="p-4 rounded-2xl bg-[#0F172A] border border-slate-700/80 shadow-md">
                        <span className="text-xs uppercase tracking-wider font-bold text-slate-400">Assignment Turnout</span>
                        <div className="text-2xl font-bold text-cyan-400 mt-1">{performanceMetrics.assignmentSubmissionRate || '92.4%'}</div>
                        <span className="text-xs text-cyan-500 mt-1 block">On-time Submissions</span>
                    </div>
                    <div className="p-4 rounded-2xl bg-[#0F172A] border border-slate-700/80 shadow-md">
                        <span className="text-xs uppercase tracking-wider font-bold text-slate-400">Quiz Pass Rate</span>
                        <div className="text-2xl font-bold text-indigo-400 mt-1">{performanceMetrics.quizPassRate || '89.0%'}</div>
                        <span className="text-xs text-indigo-400 mt-1 block">Assessment clearance</span>
                    </div>
                    <div className="p-4 rounded-2xl bg-[#0F172A] border border-slate-700/80 shadow-md">
                        <span className="text-xs uppercase tracking-wider font-bold text-slate-400">Top Tier Students</span>
                        <div className="text-2xl font-bold text-amber-400 mt-1">{performanceMetrics.topPerformingStudents || 12} Students</div>
                        <span className="text-xs text-amber-500 mt-1 block">GPA &ge; 9.0 (Distinction)</span>
                    </div>
                </div>

                {/* Modules Progress List */}
                <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl shadow-lg p-6 space-y-6">
                    <div className="flex justify-between items-center pb-4 border-b border-slate-800">
                        <div>
                            <h3 className="text-base font-headline font-bold text-white">Module Delivery Timeline</h3>
                            <p className="text-xs text-slate-400">Track classroom contact hours and unit completion</p>
                        </div>
                        <span className="text-xs font-mono font-bold text-indigo-300">
                            {modules.filter(m => m.status === 'Completed').length} / {modules.length} Modules Finished
                        </span>
                    </div>

                    <div className="space-y-4">
                        {modules.map((mod) => (
                            <div key={mod.id} className="p-4 rounded-xl bg-slate-800/60 border border-slate-700/60 space-y-2.5">
                                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                    <div className="flex items-center gap-3">
                                        <div className={`w-8 h-8 rounded-xl flex items-center justify-center font-bold text-xs ${
                                            mod.status === 'Completed' ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' :
                                            mod.status === 'In Progress' ? 'bg-cyan-500/20 text-cyan-300 border border-cyan-500/30' :
                                            'bg-slate-700 text-slate-400'
                                        }`}>
                                            {mod.id}
                                        </div>
                                        <div>
                                            <h4 className="text-sm font-bold text-white">{mod.name}</h4>
                                            <span className="text-[11px] text-slate-400 font-mono">{mod.hours} Allocated</span>
                                        </div>
                                    </div>
                                    <div className="flex items-center gap-3">
                                        <span className={`px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider ${
                                            mod.status === 'Completed' ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-500/30' :
                                            mod.status === 'In Progress' ? 'bg-cyan-500/15 text-cyan-300 border border-cyan-500/30 animate-pulse' :
                                            'bg-slate-800 text-slate-400 border border-slate-700'
                                        }`}>
                                            {mod.status}
                                        </span>
                                        <span className="font-mono text-xs font-bold text-white w-12 text-right">{mod.progress}%</span>
                                    </div>
                                </div>

                                <div className="h-2 w-full bg-slate-900 rounded-full overflow-hidden">
                                    <div
                                        className={`h-full rounded-full transition-all duration-700 ${
                                            mod.status === 'Completed' ? 'bg-emerald-400 shadow-[0_0_8px_rgba(52,211,153,0.8)]' :
                                            mod.status === 'In Progress' ? 'bg-cyan-400 shadow-[0_0_8px_rgba(6,182,212,0.8)]' :
                                            'bg-slate-700'
                                        }`}
                                        style={{ width: `${mod.progress}%` }}
                                    ></div>
                                </div>
                            </div>
                        ))}
                    </div>
                </div>
            </div>
        </TeacherLayout>
    );
}
