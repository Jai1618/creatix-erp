import React, { useState } from 'react';
import TeacherLayout from '@/Layouts/TeacherLayout';
import { Link, router } from '@inertiajs/react';

export default function Submissions({ assignment = {}, submissions = [] }) {
    const [submissionList, setSubmissionList] = useState(submissions);
    const [gradingModalItem, setGradingModalItem] = useState(null);
    const [scoreInput, setScoreInput] = useState('');
    const [feedbackInput, setFeedbackInput] = useState('');

    const openGradeModal = (sub) => {
        setGradingModalItem(sub);
        setScoreInput(sub.score !== null ? sub.score.toString() : '');
        setFeedbackInput(sub.feedback || '');
    };

    const handleSaveGrade = (e) => {
        e.preventDefault();
        if (!gradingModalItem) return;

        const scoreNum = parseInt(scoreInput);
        router.post(`/teacher/assignments/submissions/${gradingModalItem.id}/grade`, {
            score: scoreNum,
            feedback: feedbackInput,
        }, {
            onSuccess: () => {
                setSubmissionList(prev => prev.map(s => 
                    s.id === gradingModalItem.id 
                        ? { ...s, score: scoreNum, feedback: feedbackInput, status: 'Graded' }
                        : s
                ));
                setGradingModalItem(null);
            }
        });
    };

    const gradedCount = submissionList.filter(s => s.status === 'Graded').length;
    const pendingCount = submissionList.filter(s => s.status !== 'Graded').length;

    return (
        <TeacherLayout activePage="assignments.submissions" pageTitle="Review Submissions & Grading">
            <div className="max-w-7xl mx-auto space-y-8 pb-8">
                {/* Header Banner */}
                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-6 rounded-2xl bg-gradient-to-r from-[#0F172A] via-[#1E293B] to-[#0F172A] border border-slate-700/80 shadow-lg">
                    <div>
                        <div className="flex items-center gap-2 mb-1">
                            <Link href="/teacher/assignments" className="text-indigo-400 hover:underline text-xs font-bold flex items-center gap-1">
                                <span className="material-symbols-outlined text-[16px]">arrow_back</span>
                                Assignments List
                            </Link>
                            <span className="text-slate-500 text-xs">•</span>
                            <span className="text-slate-400 text-xs font-mono">{assignment.batch || 'FS-Nov23'}</span>
                        </div>
                        <h2 className="text-2xl md:text-3xl font-headline font-extrabold text-white tracking-tight">
                            {assignment.title || 'HTML & CSS Responsive Portfolio with CSS Grid'}
                        </h2>
                        <p className="text-slate-300 text-xs mt-1">
                            Max Score: {assignment.maxMarks || 50} Marks • Due Date: {assignment.dueDate || 'Oct 28, 2026'}
                        </p>
                    </div>

                    {/* Progress Counters */}
                    <div className="flex items-center gap-3 shrink-0">
                        <div className="px-4 py-2 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-center">
                            <span className="text-[10px] font-bold uppercase text-emerald-400 block">Graded</span>
                            <span className="text-lg font-bold text-white">{gradedCount}</span>
                        </div>
                        <div className="px-4 py-2 rounded-xl bg-amber-500/15 border border-amber-500/30 text-center">
                            <span className="text-[10px] font-bold uppercase text-amber-400 block">Pending Review</span>
                            <span className="text-lg font-bold text-white">{pendingCount}</span>
                        </div>
                    </div>
                </div>

                {/* Submissions Table */}
                <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl shadow-lg overflow-hidden">
                    <div className="p-5 bg-[#1E293B]/70 border-b border-slate-700 flex justify-between items-center">
                        <h3 className="text-base font-headline font-bold text-white">Student Uploads</h3>
                        <span className="text-xs text-slate-400">{submissionList.length} Total Submissions</span>
                    </div>

                    <div className="overflow-x-auto">
                        <table className="w-full text-left text-xs border-collapse">
                            <thead>
                                <tr className="bg-slate-800/80 text-slate-300 font-bold uppercase tracking-wider border-b border-slate-700">
                                    <th className="p-4">Roll No</th>
                                    <th className="p-4">Student Name</th>
                                    <th className="p-4">Submitted At</th>
                                    <th className="p-4">Attached Project</th>
                                    <th className="p-4 text-center">Score ({assignment.maxMarks || 50}M)</th>
                                    <th className="p-4 text-center">Status</th>
                                    <th className="p-4 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-800">
                                {submissionList.map((sub) => (
                                    <tr key={sub.id} className="hover:bg-slate-800/40 transition-colors">
                                        <td className="p-4 font-mono font-semibold text-slate-400">{sub.rollNo}</td>
                                        <td className="p-4 font-bold text-white text-sm">{sub.studentName}</td>
                                        <td className="p-4 font-mono text-slate-400">{sub.submittedAt}</td>
                                        <td className="p-4">
                                            <div className="flex items-center gap-2 text-indigo-300 hover:text-indigo-200 cursor-pointer">
                                                <span className="material-symbols-outlined text-[16px]">folder_zip</span>
                                                <span className="font-mono text-xs underline">{sub.fileUrl}</span>
                                            </div>
                                        </td>
                                        <td className="p-4 text-center font-mono font-bold text-sm">
                                            {sub.score !== null ? (
                                                <span className="text-emerald-400">{sub.score} / {assignment.maxMarks || 50}</span>
                                            ) : (
                                                <span className="text-slate-500">--</span>
                                            )}
                                        </td>
                                        <td className="p-4 text-center">
                                            <span className={`px-2.5 py-1 rounded-full text-[10px] font-bold ${
                                                sub.status === 'Graded'
                                                    ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-500/30'
                                                    : 'bg-amber-500/15 text-amber-300 border border-amber-500/30'
                                            }`}>
                                                {sub.status}
                                            </span>
                                        </td>
                                        <td className="p-4 text-right">
                                            <button
                                                onClick={() => openGradeModal(sub)}
                                                className={`px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all cursor-pointer ${
                                                    sub.status === 'Graded'
                                                        ? 'bg-slate-800 hover:bg-slate-700 text-slate-300 border border-slate-700'
                                                        : 'bg-indigo-600 hover:bg-indigo-500 text-white shadow-md shadow-indigo-600/30'
                                                }`}
                                            >
                                                {sub.status === 'Graded' ? 'Edit Grade' : 'Evaluate'}
                                            </button>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </div>

                {/* Grading Modal */}
                {gradingModalItem && (
                    <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm animate-fade-in">
                        <div className="bg-[#0F172A] border border-slate-700 rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-4">
                            <div className="flex justify-between items-center pb-3 border-b border-slate-800">
                                <div>
                                    <h3 className="text-lg font-headline font-bold text-white">
                                        Grade Submission: {gradingModalItem.studentName}
                                    </h3>
                                    <p className="text-xs text-slate-400 font-mono">{gradingModalItem.rollNo} • {gradingModalItem.fileUrl}</p>
                                </div>
                                <button onClick={() => setGradingModalItem(null)} className="text-slate-400 hover:text-white p-1 rounded-lg hover:bg-slate-800 cursor-pointer">
                                    <span className="material-symbols-outlined">close</span>
                                </button>
                            </div>

                            <form onSubmit={handleSaveGrade} className="space-y-4 text-xs">
                                <div>
                                    <label className="block text-slate-300 font-bold uppercase tracking-wider mb-1">
                                        Score (Out of {assignment.maxMarks || 50}) *
                                    </label>
                                    <input
                                        type="number"
                                        required
                                        min="0"
                                        max={assignment.maxMarks || 50}
                                        value={scoreInput}
                                        onChange={(e) => setScoreInput(e.target.value)}
                                        placeholder="e.g. 48"
                                        className="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-white font-mono text-base font-bold focus:outline-none focus:border-indigo-500"
                                    />
                                </div>

                                <div>
                                    <label className="block text-slate-300 font-bold uppercase tracking-wider mb-1">
                                        Faculty Feedback / Rubric Remarks
                                    </label>
                                    <textarea
                                        rows={3}
                                        value={feedbackInput}
                                        onChange={(e) => setFeedbackInput(e.target.value)}
                                        placeholder="Add praise, performance observations, or improvement pointers..."
                                        className="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 resize-none"
                                    />
                                </div>

                                <div className="pt-3 border-t border-slate-800 flex justify-end gap-3">
                                    <button
                                        type="button"
                                        onClick={() => setGradingModalItem(null)}
                                        className="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-bold transition-all cursor-pointer"
                                    >
                                        Cancel
                                    </button>
                                    <button
                                        type="submit"
                                        className="px-6 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold transition-all cursor-pointer shadow-md shadow-indigo-600/30"
                                    >
                                        Save & Publish Grade
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                )}
            </div>
        </TeacherLayout>
    );
}
