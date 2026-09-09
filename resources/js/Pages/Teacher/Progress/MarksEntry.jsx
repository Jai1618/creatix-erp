import React, { useState } from 'react';
import TeacherLayout from '@/Layouts/TeacherLayout';
import { router } from '@inertiajs/react';

export default function MarksEntry({ batches = [], selectedBatch = 'FS-Nov23', assessmentTypes = [], selectedExam = 'Mid-Term Exam (100M)', maxMarks = 100, students = [] }) {
    const [currentBatch, setCurrentBatch] = useState(selectedBatch);
    const [currentExam, setCurrentExam] = useState(selectedExam);
    const [marksList, setMarksList] = useState(students);

    const handleScoreChange = (id, field, value) => {
        const valNum = Math.max(0, Math.min(50, parseInt(value) || 0));
        setMarksList(prev => prev.map(s => {
            if (s.id !== id) return s;
            const updated = { ...s, [field]: valNum };
            const total = (field === 'theory' ? valNum : s.theory) + (field === 'practical' ? valNum : s.practical);
            let grade = 'F';
            if (total >= 90) grade = 'A+';
            else if (total >= 80) grade = 'A';
            else if (total >= 70) grade = 'B+';
            else if (total >= 60) grade = 'B';
            else if (total >= 50) grade = 'C';

            return { ...updated, total, grade };
        }));
    };

    const handleRemarksChange = (id, text) => {
        setMarksList(prev => prev.map(s => s.id === id ? { ...s, remarks: text } : s));
    };

    const handleSave = () => {
        router.post('/teacher/progress/marks', {
            batch: currentBatch,
            exam: currentExam,
            marks: marksList,
        });
    };

    return (
        <TeacherLayout activePage="progress.marks" pageTitle="Marks Entry & Evaluation Sheet">
            <div className="max-w-7xl mx-auto space-y-8 pb-8">
                {/* Header Banner */}
                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-6 rounded-2xl bg-gradient-to-r from-[#0F172A] via-[#1E293B] to-[#0F172A] border border-slate-700/80 shadow-lg">
                    <div>
                        <span className="text-indigo-400 text-xs font-bold uppercase tracking-wider">Academic Assessment Ledger</span>
                        <h2 className="text-2xl md:text-3xl font-headline font-extrabold text-white tracking-tight mt-1">
                            Marks Entry Sheet
                        </h2>
                        <p className="text-slate-300 text-sm mt-1">Record theory and practical lab marks with automated GPA and letter grade computation.</p>
                    </div>
                    <button
                        onClick={handleSave}
                        className="px-6 py-2.5 rounded-xl bg-gradient-to-r from-indigo-600 to-cyan-600 hover:from-indigo-500 hover:to-cyan-500 text-white text-xs font-bold shadow-lg shadow-indigo-600/30 transition-all flex items-center gap-2 cursor-pointer shrink-0"
                    >
                        <span className="material-symbols-outlined text-[18px]">save</span>
                        Save & Publish Marksheet
                    </button>
                </div>

                {/* Batch & Exam Selectors */}
                <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-[#0F172A] p-4 rounded-2xl border border-slate-700/80">
                    <div>
                        <label className="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Select Batch / Cohort</label>
                        <select
                            value={currentBatch}
                            onChange={(e) => setCurrentBatch(e.target.value)}
                            className="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500 font-bold"
                        >
                            {batches.map((b) => (
                                <option key={b} value={b}>{b}</option>
                            ))}
                        </select>
                    </div>
                    <div>
                        <label className="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Assessment Term</label>
                        <select
                            value={currentExam}
                            onChange={(e) => setCurrentExam(e.target.value)}
                            className="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500 font-bold"
                        >
                            {assessmentTypes.map((exam) => (
                                <option key={exam} value={exam}>{exam}</option>
                            ))}
                        </select>
                    </div>
                </div>

                {/* Marksheet Spreadsheet Table */}
                <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl shadow-lg overflow-hidden">
                    <div className="p-4 bg-[#1E293B]/70 border-b border-slate-700 flex justify-between items-center">
                        <div className="flex items-center gap-2">
                            <span className="material-symbols-outlined text-indigo-400 text-[20px]">table_chart</span>
                            <h3 className="text-sm font-headline font-bold text-white uppercase tracking-wider">{currentBatch} • {currentExam}</h3>
                        </div>
                        <span className="text-xs text-slate-400">Total Max Marks: 100 (Theory 50M + Lab 50M)</span>
                    </div>

                    <div className="overflow-x-auto">
                        <table className="w-full text-left text-xs border-collapse">
                            <thead>
                                <tr className="bg-slate-800/90 text-slate-300 font-bold uppercase tracking-wider border-b border-slate-700">
                                    <th className="p-4">Roll No</th>
                                    <th className="p-4">Student Name</th>
                                    <th className="p-4 w-32 text-center">Theory (50M)</th>
                                    <th className="p-4 w-32 text-center">Lab / Practical (50M)</th>
                                    <th className="p-4 text-center">Total (100M)</th>
                                    <th className="p-4 text-center">Calculated Grade</th>
                                    <th className="p-4">Faculty Observations / Remarks</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-800">
                                {marksList.map((s) => (
                                    <tr key={s.id} className="hover:bg-slate-800/40 transition-colors">
                                        <td className="p-4 font-mono font-semibold text-slate-400">{s.roll}</td>
                                        <td className="p-4 font-bold text-white text-sm">{s.name}</td>
                                        <td className="p-4 text-center">
                                            <input
                                                type="number"
                                                min="0"
                                                max="50"
                                                value={s.theory}
                                                onChange={(e) => handleScoreChange(s.id, 'theory', e.target.value)}
                                                className="w-20 bg-slate-900 border border-slate-700 rounded-xl px-2.5 py-1.5 text-center font-mono font-bold text-white focus:outline-none focus:border-indigo-500"
                                            />
                                        </td>
                                        <td className="p-4 text-center">
                                            <input
                                                type="number"
                                                min="0"
                                                max="50"
                                                value={s.practical}
                                                onChange={(e) => handleScoreChange(s.id, 'practical', e.target.value)}
                                                className="w-20 bg-slate-900 border border-slate-700 rounded-xl px-2.5 py-1.5 text-center font-mono font-bold text-white focus:outline-none focus:border-indigo-500"
                                            />
                                        </td>
                                        <td className="p-4 text-center font-mono font-bold text-sm text-indigo-300">
                                            {s.total} / 100
                                        </td>
                                        <td className="p-4 text-center">
                                            <span className={`px-2.5 py-1 rounded-full text-[11px] font-mono font-extrabold ${
                                                s.grade === 'A+' ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-500/30' :
                                                s.grade === 'A' ? 'bg-cyan-500/15 text-cyan-300 border border-cyan-500/30' :
                                                s.grade.startsWith('B') ? 'bg-indigo-500/15 text-indigo-300 border border-indigo-500/30' :
                                                'bg-amber-500/15 text-amber-300 border border-amber-500/30'
                                            }`}>
                                                {s.grade}
                                            </span>
                                        </td>
                                        <td className="p-4">
                                            <input
                                                type="text"
                                                value={s.remarks}
                                                onChange={(e) => handleRemarksChange(s.id, e.target.value)}
                                                placeholder="Add performance note..."
                                                className="w-full bg-slate-900/80 border border-slate-700 rounded-xl px-3 py-1.5 text-slate-300 text-xs focus:outline-none focus:border-indigo-500"
                                            />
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
