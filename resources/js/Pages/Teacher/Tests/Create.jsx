import React, { useState } from 'react';
import TeacherLayout from '@/Layouts/TeacherLayout';
import { router } from '@inertiajs/react';

export default function Create({ batches = [], testTemplates = [], recentTests = [] }) {
    const [testTitle, setTestTitle] = useState('');
    const [targetBatch, setTargetBatch] = useState(batches[0] || 'FS-Nov23');
    const [durationMins, setDurationMins] = useState(45);
    const [totalMarks, setTotalMarks] = useState(30);
    const [testDate, setTestDate] = useState('');
    const [questions, setQuestions] = useState([
        {
            id: 1,
            questionText: 'Which React 19 hook is used to handle asynchronous transitions without blocking the main thread?',
            type: 'mcq',
            marks: 5,
            options: ['useActionState', 'useTransition', 'useOptimistic', 'useLayoutEffect'],
            correctOption: 1,
        },
        {
            id: 2,
            questionText: 'What is the primary benefit of Redux Toolkit slices over traditional Redux reducers?',
            type: 'mcq',
            marks: 5,
            options: ['Built-in Immer immutability & action creator generation', 'Removes need for store', 'Compiles React to WebAssembly', 'Replaces Node.js server'],
            correctOption: 0,
        }
    ]);

    const addMcqQuestion = () => {
        const newId = questions.length + 1;
        setQuestions([
            ...questions,
            {
                id: newId,
                questionText: '',
                type: 'mcq',
                marks: 5,
                options: ['', '', '', ''],
                correctOption: 0,
            }
        ]);
        setTotalMarks(prev => prev + 5);
    };

    const updateQuestionText = (id, text) => {
        setQuestions(prev => prev.map(q => q.id === id ? { ...q, questionText: text } : q));
    };

    const updateOptionText = (qId, optIdx, text) => {
        setQuestions(prev => prev.map(q => {
            if (q.id !== qId) return q;
            const updatedOpts = [...q.options];
            updatedOpts[optIdx] = text;
            return { ...q, options: updatedOpts };
        }));
    };

    const setCorrectOption = (qId, optIdx) => {
        setQuestions(prev => prev.map(q => q.id === qId ? { ...q, correctOption: optIdx } : q));
    };

    const removeQuestion = (id, marks) => {
        setQuestions(prev => prev.filter(q => q.id !== id));
        setTotalMarks(prev => Math.max(0, prev - marks));
    };

    const handleCreateTest = (e) => {
        e.preventDefault();
        router.post('/teacher/tests/create', {
            title: testTitle,
            batch: targetBatch,
            durationMins,
            totalMarks,
            testDate,
            questions,
        });
    };

    return (
        <TeacherLayout activePage="tests.create" pageTitle="Create Test & Assessment Builder">
            <div className="max-w-7xl mx-auto space-y-8 pb-8">
                {/* Header Banner */}
                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-6 rounded-2xl bg-gradient-to-r from-[#0F172A] via-[#1E293B] to-[#0F172A] border border-slate-700/80 shadow-lg">
                    <div>
                        <span className="text-indigo-400 text-xs font-bold uppercase tracking-wider">Assessment Construction Studio</span>
                        <h2 className="text-2xl md:text-3xl font-headline font-extrabold text-white tracking-tight mt-1">
                            Create Online Test & Quiz
                        </h2>
                        <p className="text-slate-300 text-sm mt-1">Author MCQ and practical coding questions with automatic evaluation rules.</p>
                    </div>
                </div>

                <form onSubmit={handleCreateTest} className="space-y-6">
                    {/* Test Configuration Box */}
                    <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl p-6 shadow-xl space-y-4">
                        <h3 className="text-sm font-headline font-bold text-white uppercase tracking-wider pb-3 border-b border-slate-800">
                            Assessment Settings
                        </h3>

                        <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label className="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Test / Assessment Title *</label>
                                <input
                                    type="text"
                                    required
                                    value={testTitle}
                                    onChange={(e) => setTestTitle(e.target.value)}
                                    placeholder="e.g. Mid-Term Python & Machine Learning Sprint Quiz"
                                    className="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500"
                                />
                            </div>

                            <div>
                                <label className="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Target Cohort / Batch *</label>
                                <select
                                    value={targetBatch}
                                    onChange={(e) => setTargetBatch(e.target.value)}
                                    className="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500"
                                >
                                    {batches.map(b => <option key={b} value={b}>{b}</option>)}
                                </select>
                            </div>
                        </div>

                        <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label className="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Duration (Minutes) *</label>
                                <input
                                    type="number"
                                    required
                                    value={durationMins}
                                    onChange={(e) => setDurationMins(parseInt(e.target.value) || 30)}
                                    className="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500 font-mono"
                                />
                            </div>
                            <div>
                                <label className="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Total Computed Marks</label>
                                <input
                                    type="number"
                                    readOnly
                                    value={totalMarks}
                                    className="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-xs text-indigo-300 font-bold font-mono focus:outline-none"
                                />
                            </div>
                            <div>
                                <label className="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">Scheduled Test Date *</label>
                                <input
                                    type="date"
                                    required
                                    value={testDate}
                                    onChange={(e) => setTestDate(e.target.value)}
                                    className="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-indigo-500"
                                />
                            </div>
                        </div>
                    </div>

                    {/* Question Builder */}
                    <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl p-6 shadow-xl space-y-6">
                        <div className="flex justify-between items-center pb-3 border-b border-slate-800">
                            <div>
                                <h3 className="text-base font-headline font-bold text-white">Questions Repository ({questions.length} Items)</h3>
                                <p className="text-xs text-slate-400">Specify question prompts, 4 options, and mark the correct answer radio</p>
                            </div>
                            <button
                                type="button"
                                onClick={addMcqQuestion}
                                className="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold transition-all shadow-md shadow-indigo-600/30 flex items-center gap-1.5 cursor-pointer"
                            >
                                <span className="material-symbols-outlined text-[16px]">add_circle</span>
                                Add Question (+5M)
                            </button>
                        </div>

                        <div className="space-y-6">
                            {questions.map((q, idx) => (
                                <div key={q.id} className="p-5 rounded-2xl bg-slate-900/80 border border-slate-700/80 space-y-4 relative">
                                    <div className="flex justify-between items-start">
                                        <div className="flex items-center gap-2">
                                            <span className="w-7 h-7 rounded-lg bg-indigo-500/20 text-indigo-300 font-bold flex items-center justify-center text-xs">
                                                Q{idx + 1}
                                            </span>
                                            <span className="text-xs uppercase font-bold text-slate-400">Multiple Choice • {q.marks} Marks</span>
                                        </div>
                                        {questions.length > 1 && (
                                            <button
                                                type="button"
                                                onClick={() => removeQuestion(q.id, q.marks)}
                                                className="text-slate-500 hover:text-red-400 p-1 cursor-pointer"
                                                title="Delete Question"
                                            >
                                                <span className="material-symbols-outlined text-[18px]">delete</span>
                                            </button>
                                        )}
                                    </div>

                                    <div>
                                        <label className="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Question Prompt *</label>
                                        <input
                                            type="text"
                                            required
                                            value={q.questionText}
                                            onChange={(e) => updateQuestionText(q.id, e.target.value)}
                                            placeholder="Type question statement..."
                                            className="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 font-medium"
                                        />
                                    </div>

                                    {/* 4 Options Grid */}
                                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                                        {q.options.map((opt, optIdx) => (
                                            <div 
                                                key={optIdx} 
                                                className={`p-3 rounded-xl border flex items-center gap-3 transition-all ${
                                                    q.correctOption === optIdx 
                                                        ? 'bg-emerald-950/30 border-emerald-500/50' 
                                                        : 'bg-slate-950 border-slate-800'
                                                }`}
                                            >
                                                <input
                                                    type="radio"
                                                    name={`correct_opt_${q.id}`}
                                                    checked={q.correctOption === optIdx}
                                                    onChange={() => setCorrectOption(q.id, optIdx)}
                                                    className="text-emerald-500 focus:ring-0 cursor-pointer"
                                                />
                                                <input
                                                    type="text"
                                                    required
                                                    value={opt}
                                                    onChange={(e) => updateOptionText(q.id, optIdx, e.target.value)}
                                                    placeholder={`Option ${String.fromCharCode(65 + optIdx)}`}
                                                    className="flex-1 bg-transparent text-xs text-white focus:outline-none"
                                                />
                                                {q.correctOption === optIdx && (
                                                    <span className="text-[10px] uppercase font-bold text-emerald-400 bg-emerald-500/10 px-2 py-0.5 rounded-full border border-emerald-500/30">
                                                        Correct
                                                    </span>
                                                )}
                                            </div>
                                        ))}
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>

                    {/* Submit Bar */}
                    <div className="flex justify-end gap-3 pt-2">
                        <button
                            type="submit"
                            className="px-8 py-3 rounded-xl bg-gradient-to-r from-indigo-600 via-indigo-500 to-cyan-500 hover:from-indigo-500 hover:to-cyan-400 text-white text-xs font-bold shadow-xl shadow-indigo-600/30 transition-all cursor-pointer flex items-center gap-2"
                        >
                            <span className="material-symbols-outlined text-[18px]">publish</span>
                            Schedule & Publish Test
                        </button>
                    </div>
                </form>
            </div>
        </TeacherLayout>
    );
}
