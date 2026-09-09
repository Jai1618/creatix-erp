import React, { useState } from 'react';
import TeacherLayout from '@/Layouts/TeacherLayout';
import { router } from '@inertiajs/react';

export default function Results({ tests = [], selectedTest = {}, studentResults = [] }) {
    const [currentTestId, setCurrentTestId] = useState(selectedTest.id || 1);
    const [isPublished, setIsPublished] = useState(selectedTest.isPublished ?? true);

    const handleTogglePublish = () => {
        router.post(`/teacher/tests/results/${currentTestId}/publish`, {}, {
            onSuccess: () => setIsPublished(!isPublished)
        });
    };

    return (
        <TeacherLayout activePage="tests.results" pageTitle="Test & Assessment Results">
            <div className="max-w-7xl mx-auto space-y-8 pb-8">
                {/* Header Banner */}
                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-6 rounded-2xl bg-gradient-to-r from-[#0F172A] via-[#1E293B] to-[#0F172A] border border-slate-700/80 shadow-lg">
                    <div>
                        <span className="text-indigo-400 text-xs font-bold uppercase tracking-wider">Evaluation & Score Distribution</span>
                        <h2 className="text-2xl md:text-3xl font-headline font-extrabold text-white tracking-tight mt-1">
                            Assessment Results Ledger
                        </h2>
                        <p className="text-slate-300 text-sm mt-1">{selectedTest.title || 'JavaScript Async & Promises Quiz'} • Batch {selectedTest.batch || 'FS-Nov23'}</p>
                    </div>

                    <div className="flex items-center gap-3 shrink-0">
                        <button
                            onClick={handleTogglePublish}
                            className={`px-5 py-2.5 rounded-xl text-xs font-bold transition-all cursor-pointer flex items-center gap-2 ${
                                isPublished
                                    ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-500/30'
                                    : 'bg-amber-500/15 text-amber-300 border border-amber-500/30'
                            }`}
                        >
                            <span className="material-symbols-outlined text-[18px]">{isPublished ? 'visibility' : 'visibility_off'}</span>
                            {isPublished ? 'Results Published (Visible to Students)' : 'Draft (Hidden from Students)'}
                        </button>
                    </div>
                </div>

                {/* Score Analytics Cards */}
                <div className="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <div className="p-4 rounded-2xl bg-[#0F172A] border border-slate-700/80 shadow-md">
                        <span className="text-xs uppercase tracking-wider font-bold text-slate-400">Total Appeared</span>
                        <div className="text-2xl font-bold text-white mt-1">
                            {selectedTest.totalAppeared || 31} / {selectedTest.totalEnrolled || 32}
                        </div>
                        <span className="text-xs text-indigo-400 mt-1 block">96.8% Turnout</span>
                    </div>
                    <div className="p-4 rounded-2xl bg-[#0F172A] border border-slate-700/80 shadow-md">
                        <span className="text-xs uppercase tracking-wider font-bold text-slate-400">Average Score</span>
                        <div className="text-2xl font-bold text-cyan-400 mt-1">{selectedTest.avgScore || '24.8 / 30'}</div>
                        <span className="text-xs text-cyan-500 mt-1 block">82.6% Cohort Mean</span>
                    </div>
                    <div className="p-4 rounded-2xl bg-[#0F172A] border border-slate-700/80 shadow-md">
                        <span className="text-xs uppercase tracking-wider font-bold text-slate-400">Highest Score</span>
                        <div className="text-2xl font-bold text-emerald-400 mt-1">{selectedTest.highestScore || '30 / 30'}</div>
                        <span className="text-xs text-emerald-500 mt-1 block">Top Scorer (100%)</span>
                    </div>
                    <div className="p-4 rounded-2xl bg-[#0F172A] border border-slate-700/80 shadow-md">
                        <span className="text-xs uppercase tracking-wider font-bold text-slate-400">Pass Percentage</span>
                        <div className="text-2xl font-bold text-amber-400 mt-1">{selectedTest.passPercentage || '93.5%'}</div>
                        <span className="text-xs text-amber-500 mt-1 block">Clearance rate</span>
                    </div>
                </div>

                {/* Detailed Results Table */}
                <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl shadow-lg overflow-hidden">
                    <div className="p-4 bg-[#1E293B]/70 border-b border-slate-700 flex justify-between items-center">
                        <h3 className="text-sm font-headline font-bold text-white uppercase tracking-wider">Candidate Scorecard</h3>
                        <span className="text-xs text-slate-400">Max Score: {selectedTest.maxMarks || 30} Marks</span>
                    </div>

                    <div className="overflow-x-auto">
                        <table className="w-full text-left text-xs border-collapse">
                            <thead>
                                <tr className="bg-slate-800/90 text-slate-300 font-bold uppercase tracking-wider border-b border-slate-700">
                                    <th className="p-4">Roll No</th>
                                    <th className="p-4">Student Name</th>
                                    <th className="p-4 text-center">Score Obtained</th>
                                    <th className="p-4 text-center">Percentage</th>
                                    <th className="p-4 text-center">Letter Grade</th>
                                    <th className="p-4 text-right">Result Status</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-800">
                                {studentResults.map((res, i) => (
                                    <tr key={i} className="hover:bg-slate-800/40 transition-colors">
                                        <td className="p-4 font-mono font-semibold text-slate-400">{res.rollNo}</td>
                                        <td className="p-4 font-bold text-white text-sm">{res.name}</td>
                                        <td className="p-4 text-center font-mono font-bold text-sm text-indigo-300">
                                            {res.score} / {selectedTest.maxMarks || 30}
                                        </td>
                                        <td className="p-4 text-center font-mono font-bold text-slate-200">
                                            {res.percentage}%
                                        </td>
                                        <td className="p-4 text-center">
                                            <span className={`px-2.5 py-0.5 rounded-full font-mono text-xs font-bold ${
                                                res.grade === 'A+' ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-500/30' :
                                                res.grade === 'A' ? 'bg-cyan-500/15 text-cyan-300 border border-cyan-500/30' :
                                                res.grade === 'B' ? 'bg-indigo-500/15 text-indigo-300 border border-indigo-500/30' :
                                                'bg-amber-500/15 text-amber-300 border border-amber-500/30'
                                            }`}>
                                                {res.grade}
                                            </span>
                                        </td>
                                        <td className="p-4 text-right">
                                            <span className={`px-2.5 py-1 rounded-full text-[10px] font-bold ${
                                                res.status.includes('Pass')
                                                    ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-500/30'
                                                    : 'bg-red-500/15 text-red-300 border border-red-500/30'
                                            }`}>
                                                {res.status}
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
