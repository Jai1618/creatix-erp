import React, { useState } from 'react';
import TeacherLayout from '@/Layouts/TeacherLayout';

export default function Grading({ batches = [], selectedBatch = 'FS-Nov23', gradingScale = [], gradeBook = [], summaryStats = {} }) {
    const [currentBatch, setCurrentBatch] = useState(selectedBatch);
    const [searchQuery, setSearchQuery] = useState('');
    const [selectedStudentCard, setSelectedStudentCard] = useState(null);

    const filteredGradeBook = gradeBook.filter(s => 
        s.name.toLowerCase().includes(searchQuery.toLowerCase()) || 
        s.rollNo.toLowerCase().includes(searchQuery.toLowerCase())
    );

    const exportGradebookCsv = () => {
        const headers = ['Roll No', 'Name', 'Assignments (20%)', 'Quizzes (20%)', 'Mid-Term (30%)', 'Practical (30%)', 'Weighted Score', 'Final Grade', 'GPA', 'Attendance'];
        const rows = filteredGradeBook.map(s => [s.rollNo, s.name, `${s.assignments}%`, `${s.quizzes}%`, `${s.midTerm}%`, `${s.practical}%`, `${s.finalWeighted}%`, s.finalGrade, s.gpa, s.attendance]);
        const csvContent = 'data:text/csv;charset=utf-8,' + [headers.join(','), ...rows.map(e => e.join(','))].join('\n');
        const encodedUri = encodeURI(csvContent);
        const link = document.createElement('a');
        link.setAttribute('href', encodedUri);
        link.setAttribute('download', `GradeBook_${currentBatch}.csv`);
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    };

    return (
        <TeacherLayout activePage="grading" pageTitle="Grade Book & GPA Calculations">
            <div className="max-w-7xl mx-auto space-y-8 pb-8">
                {/* Header Banner */}
                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-6 rounded-2xl bg-gradient-to-r from-[#0F172A] via-[#1E293B] to-[#0F172A] border border-slate-700/80 shadow-lg">
                    <div>
                        <span className="text-indigo-400 text-xs font-bold uppercase tracking-wider">Cumulative GPA & Transcripts</span>
                        <h2 className="text-2xl md:text-3xl font-headline font-extrabold text-white tracking-tight mt-1">
                            Cohort Grade Book
                        </h2>
                        <p className="text-slate-300 text-sm mt-1">Weighted score computation (Assignments 20%, Quizzes 20%, Mid-Term 30%, Practical 30%).</p>
                    </div>
                    <button
                        onClick={exportGradebookCsv}
                        className="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-200 text-xs font-bold flex items-center gap-2 transition-colors cursor-pointer shrink-0"
                    >
                        <span className="material-symbols-outlined text-[18px]">file_download</span>
                        Export Grade Book
                    </button>
                </div>

                {/* KPI Metrics */}
                <div className="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <div className="p-4 rounded-2xl bg-[#0F172A] border border-slate-700/80 shadow-md">
                        <span className="text-xs uppercase tracking-wider font-bold text-slate-400">Batch Average GPA</span>
                        <div className="text-2xl font-bold text-emerald-400 mt-1">{summaryStats.batchGpaAverage || '8.8 / 10'}</div>
                        <span className="text-xs text-emerald-500 mt-1 block">Distinction Tier</span>
                    </div>
                    <div className="p-4 rounded-2xl bg-[#0F172A] border border-slate-700/80 shadow-md">
                        <span className="text-xs uppercase tracking-wider font-bold text-slate-400">A+ Honours Count</span>
                        <div className="text-2xl font-bold text-cyan-400 mt-1">{summaryStats.topGradeCount || 3} Students</div>
                        <span className="text-xs text-cyan-500 mt-1 block">Score &ge; 90%</span>
                    </div>
                    <div className="p-4 rounded-2xl bg-[#0F172A] border border-slate-700/80 shadow-md">
                        <span className="text-xs uppercase tracking-wider font-bold text-slate-400">Cohort Pass Rate</span>
                        <div className="text-2xl font-bold text-indigo-400 mt-1">{summaryStats.passPercentage || '100%'}</div>
                        <span className="text-xs text-indigo-500 mt-1 block">Zero failing candidates</span>
                    </div>
                    <div className="p-4 rounded-2xl bg-[#0F172A] border border-slate-700/80 shadow-md">
                        <span className="text-xs uppercase tracking-wider font-bold text-slate-400">Grading Scheme</span>
                        <div className="text-2xl font-bold text-amber-400 mt-1">10.0 Scale</div>
                        <span className="text-xs text-amber-500 mt-1 block">UGC & AICTE Standard</span>
                    </div>
                </div>

                {/* Grading Scale Reference Bar */}
                <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl p-4 flex flex-wrap items-center justify-between gap-3">
                    <span className="text-xs font-bold text-slate-400 uppercase tracking-wider">Grading Scale:</span>
                    <div className="flex flex-wrap items-center gap-2">
                        {gradingScale.map((g, i) => (
                            <div key={i} className="px-3 py-1 rounded-xl bg-slate-800/80 border border-slate-700 text-xs flex items-center gap-2">
                                <span className="font-bold font-mono text-indigo-300">{g.grade}</span>
                                <span className="text-slate-400 font-mono text-[11px]">{g.range}</span>
                                <span className="text-slate-500 font-mono text-[10px]">({g.gpa} GPA)</span>
                            </div>
                        ))}
                    </div>
                </div>

                {/* Filters & Search */}
                <div className="flex flex-col sm:flex-row justify-between items-stretch sm:items-center gap-4 bg-[#0F172A] p-4 rounded-2xl border border-slate-700/80">
                    <div className="flex items-center gap-2 overflow-x-auto">
                        {batches.map((b) => (
                            <button
                                key={b}
                                onClick={() => setCurrentBatch(b)}
                                className={`px-4 py-2 rounded-xl text-xs font-bold transition-all cursor-pointer ${
                                    currentBatch === b
                                        ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/30'
                                        : 'bg-slate-800 text-slate-400 hover:text-white'
                                }`}
                            >
                                {b}
                            </button>
                        ))}
                    </div>
                    <div className="relative">
                        <span className="material-symbols-outlined absolute left-3 top-2.5 text-slate-400 text-[18px]">search</span>
                        <input
                            type="text"
                            value={searchQuery}
                            onChange={(e) => setSearchQuery(e.target.value)}
                            placeholder="Search student or roll number..."
                            className="w-full sm:w-64 bg-slate-800/80 border border-slate-700 rounded-xl pl-9 pr-4 py-2 text-xs text-white placeholder-slate-400 focus:outline-none"
                        />
                    </div>
                </div>

                {/* Grade Book Table */}
                <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl shadow-lg overflow-hidden">
                    <div className="overflow-x-auto">
                        <table className="w-full text-left text-xs border-collapse">
                            <thead>
                                <tr className="bg-slate-800/90 text-slate-300 font-bold uppercase tracking-wider border-b border-slate-700">
                                    <th className="p-4">Roll No</th>
                                    <th className="p-4">Student Name</th>
                                    <th className="p-4 text-center">Assignments (20%)</th>
                                    <th className="p-4 text-center">Quizzes (20%)</th>
                                    <th className="p-4 text-center">Mid-Term (30%)</th>
                                    <th className="p-4 text-center">Practical (30%)</th>
                                    <th className="p-4 text-center">Weighted Score</th>
                                    <th className="p-4 text-center">Final Grade</th>
                                    <th className="p-4 text-center">GPA</th>
                                    <th className="p-4 text-right">Report Card</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-800">
                                {filteredGradeBook.map((s) => (
                                    <tr key={s.id} className="hover:bg-slate-800/40 transition-colors">
                                        <td className="p-4 font-mono font-semibold text-slate-400">{s.rollNo}</td>
                                        <td className="p-4 font-bold text-white text-sm">{s.name}</td>
                                        <td className="p-4 text-center font-mono text-slate-300">{s.assignments}%</td>
                                        <td className="p-4 text-center font-mono text-slate-300">{s.quizzes}%</td>
                                        <td className="p-4 text-center font-mono text-slate-300">{s.midTerm}%</td>
                                        <td className="p-4 text-center font-mono text-slate-300">{s.practical}%</td>
                                        <td className="p-4 text-center font-mono font-bold text-sm text-indigo-300">
                                            {s.finalWeighted}%
                                        </td>
                                        <td className="p-4 text-center">
                                            <span className={`px-2.5 py-0.5 rounded-full font-mono text-xs font-bold ${
                                                s.finalGrade === 'A+' ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-500/30' :
                                                s.finalGrade === 'A' ? 'bg-cyan-500/15 text-cyan-300 border border-cyan-500/30' :
                                                s.finalGrade.startsWith('B') ? 'bg-indigo-500/15 text-indigo-300 border border-indigo-500/30' :
                                                'bg-amber-500/15 text-amber-300 border border-amber-500/30'
                                            }`}>
                                                {s.finalGrade}
                                            </span>
                                        </td>
                                        <td className="p-4 text-center font-mono font-bold text-emerald-400">
                                            {s.gpa}
                                        </td>
                                        <td className="p-4 text-right">
                                            <button
                                                onClick={() => setSelectedStudentCard(s)}
                                                className="px-3 py-1 rounded-xl bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-200 text-xs font-bold transition-all cursor-pointer"
                                            >
                                                View Card
                                            </button>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </div>

                {/* Student Report Card Preview Modal */}
                {selectedStudentCard && (
                    <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm animate-fade-in">
                        <div className="bg-[#0F172A] border border-slate-700 rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-4">
                            <div className="flex justify-between items-center pb-3 border-b border-slate-800">
                                <div>
                                    <h3 className="text-lg font-headline font-bold text-white">{selectedStudentCard.name}</h3>
                                    <p className="text-xs text-slate-400 font-mono">{selectedStudentCard.rollNo} • {currentBatch}</p>
                                </div>
                                <button onClick={() => setSelectedStudentCard(null)} className="text-slate-400 hover:text-white p-1 rounded-lg hover:bg-slate-800 cursor-pointer">
                                    <span className="material-symbols-outlined">close</span>
                                </button>
                            </div>

                            <div className="space-y-3 text-xs text-slate-300">
                                <div className="p-3 rounded-xl bg-slate-800/80 border border-slate-700 flex justify-between items-center">
                                    <span className="text-slate-400 font-semibold">Cumulative GPA</span>
                                    <span className="text-xl font-bold font-mono text-emerald-400">{selectedStudentCard.gpa} / 10.0</span>
                                </div>

                                <div className="grid grid-cols-2 gap-3">
                                    <div className="p-3 rounded-xl bg-slate-800/50 border border-slate-700">
                                        <span className="text-slate-400">Assignments (20%):</span>
                                        <p className="text-white font-bold text-sm mt-0.5">{selectedStudentCard.assignments}%</p>
                                    </div>
                                    <div className="p-3 rounded-xl bg-slate-800/50 border border-slate-700">
                                        <span className="text-slate-400">Quizzes (20%):</span>
                                        <p className="text-white font-bold text-sm mt-0.5">{selectedStudentCard.quizzes}%</p>
                                    </div>
                                    <div className="p-3 rounded-xl bg-slate-800/50 border border-slate-700">
                                        <span className="text-slate-400">Mid-Term (30%):</span>
                                        <p className="text-white font-bold text-sm mt-0.5">{selectedStudentCard.midTerm}%</p>
                                    </div>
                                    <div className="p-3 rounded-xl bg-slate-800/50 border border-slate-700">
                                        <span className="text-slate-400">Practical Lab (30%):</span>
                                        <p className="text-white font-bold text-sm mt-0.5">{selectedStudentCard.practical}%</p>
                                    </div>
                                </div>

                                <div className="p-3 rounded-xl bg-slate-800/50 border border-slate-700 flex justify-between items-center">
                                    <span className="text-slate-400">Attendance Ratio:</span>
                                    <span className="text-white font-bold font-mono">{selectedStudentCard.attendance}</span>
                                </div>
                            </div>

                            <div className="pt-3 border-t border-slate-800 flex justify-end">
                                <button
                                    onClick={() => setSelectedStudentCard(null)}
                                    className="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold transition-all cursor-pointer shadow-md shadow-indigo-600/30"
                                >
                                    Done
                                </button>
                            </div>
                        </div>
                    </div>
                )}
            </div>
        </TeacherLayout>
    );
}
