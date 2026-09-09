import React, { useState } from 'react';
import StudentLayout from '@/Layouts/StudentLayout';
import { Link } from '@inertiajs/react';

const assignmentsList = [
    {
        id: 1,
        title: 'HTML Responsive Developer Portfolio',
        subject: 'HTML5 & CSS3 Masterclass (CS-101)',
        due: '28 Aug 2026',
        isUrgent: true,
        status: 'Pending',
        maxMarks: 100,
        assignedBy: 'Dr. Priya Sharma',
        description: 'Build a fully responsive personal portfolio using semantic HTML5, CSS Grid, and Flexbox with mobile-first breakpoints.'
    },
    {
        id: 2,
        title: 'React Custom Hooks & Global State Machine',
        subject: 'React.js & State Management (CS-201)',
        due: '02 Sep 2026',
        isUrgent: false,
        status: 'Pending',
        maxMarks: 100,
        assignedBy: 'Dr. Priya Sharma',
        description: 'Create reusable useFetch, useDebounce, and useLocalStorage custom hooks and integrate with Context API.'
    },
    {
        id: 3,
        title: 'RESTful Product API with Express & Validation',
        subject: 'Node.js & Backend Architecture (CS-202)',
        due: '05 Sep 2026',
        isUrgent: false,
        status: 'Submitted',
        maxMarks: 100,
        assignedBy: 'Prof. Anil Gupta',
        submissionDate: '26 Aug 2026',
        description: 'Design CRUD routes with JWT auth middleware, Joi schema validation, and error-handling middleware.'
    },
    {
        id: 4,
        title: 'JavaScript DOM Interactive Quiz Application',
        subject: 'JavaScript ES6+ & Async JS (CS-102)',
        due: '18 Aug 2026',
        isUrgent: false,
        status: 'Graded',
        score: '92 / 100',
        grade: 'A',
        feedback: 'Outstanding DOM manipulation and timer implementation. Very clean async handling and local storage persistence!',
        assignedBy: 'Er. Sandeep Verma',
    },
    {
        id: 5,
        title: 'CSS Flexbox Pricing Table Challenge',
        subject: 'HTML5 & CSS3 Masterclass (CS-101)',
        due: '10 Aug 2026',
        isUrgent: false,
        status: 'Graded',
        score: '95 / 100',
        grade: 'A+',
        feedback: 'Pixel perfect layout and smooth hover transitions. Excellent responsive handling across small screens.',
        assignedBy: 'Dr. Priya Sharma',
    },
];

export default function AssignmentsIndex() {
    const [filter, setFilter] = useState('all');
    const [search, setSearch] = useState('');
    const [selectedFeedback, setSelectedFeedback] = useState(null);

    const filtered = assignmentsList.filter(a => {
        const matchesTab = filter === 'all' || a.status.toLowerCase() === filter.toLowerCase();
        const matchesSearch = a.title.toLowerCase().includes(search.toLowerCase()) || a.subject.toLowerCase().includes(search.toLowerCase());
        return matchesTab && matchesSearch;
    });

    return (
        <StudentLayout activePage="assignments" pageTitle="Assignments & Lab Submissions">
            <div className="space-y-8 pb-8 max-w-6xl mx-auto w-full">
                {/* Header */}
                <div className="p-6 sm:p-7 rounded-2xl bg-gradient-to-r from-[#0F172A] via-[#1E293B] to-[#0F172A] border border-slate-700/80 shadow-lg flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div>
                        <div className="flex items-center gap-2 mb-1.5">
                            <span className="text-amber-400 text-xs font-bold uppercase tracking-wider font-mono">PRACTICAL ASSESSMENTS</span>
                            <span className="text-slate-600 text-xs">•</span>
                            <span className="text-slate-300 text-xs">2 Pending Submissions</span>
                        </div>
                        <h2 className="text-2xl sm:text-3xl font-headline font-black text-white tracking-tight">Assignment Submissions</h2>
                        <p className="text-slate-300 text-xs sm:text-sm mt-1">Submit source code, view instructor feedback, and track performance scores.</p>
                    </div>

                    <Link 
                        href="/student/assignments/submit" 
                        className="flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-indigo-600 to-cyan-600 hover:from-indigo-500 hover:to-cyan-500 text-white text-xs font-bold shadow-lg shadow-indigo-600/30 transition-all shrink-0"
                    >
                        <span className="material-symbols-outlined text-[18px]">upload_file</span>
                        Submit Assignment
                    </Link>
                </div>

                {/* Filter & Search Bar */}
                <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl p-5 shadow-lg flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4">
                    <div className="relative flex-1 max-w-md">
                        <span className="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[20px]">search</span>
                        <input 
                            type="text" 
                            placeholder="Search assignments or topics..."
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                            className="w-full bg-slate-800 border border-slate-700 focus:border-indigo-500 rounded-xl pl-10 pr-4 py-2.5 text-xs sm:text-sm text-white outline-none"
                        />
                    </div>

                    <div className="flex items-center gap-2 overflow-x-auto pb-1 sm:pb-0">
                        {[
                            { id: 'all', label: 'All Tasks', count: assignmentsList.length },
                            { id: 'pending', label: 'Pending', count: assignmentsList.filter(a => a.status === 'Pending').length },
                            { id: 'submitted', label: 'Under Review', count: assignmentsList.filter(a => a.status === 'Submitted').length },
                            { id: 'graded', label: 'Graded', count: assignmentsList.filter(a => a.status === 'Graded').length },
                        ].map(t => (
                            <button
                                key={t.id}
                                onClick={() => setFilter(t.id)}
                                className={`flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold uppercase tracking-wider transition-all whitespace-nowrap ${
                                    filter === t.id
                                        ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/30'
                                        : 'bg-slate-800 text-slate-300 hover:text-white hover:bg-slate-700'
                                }`}
                            >
                                <span>{t.label}</span>
                                <span className={`px-1.5 py-0.2 rounded-full text-[10px] ${filter === t.id ? 'bg-indigo-800 text-white' : 'bg-slate-700 text-slate-300'}`}>{t.count}</span>
                            </button>
                        ))}
                    </div>
                </div>

                {/* Assignments List */}
                <div className="space-y-4">
                    {filtered.length > 0 ? (
                        filtered.map((a) => (
                            <div 
                                key={a.id} 
                                className="bg-[#0F172A] border border-slate-700/80 hover:border-slate-600 rounded-2xl p-6 shadow-lg transition-all space-y-4"
                            >
                                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-800 pb-3.5">
                                    <div>
                                        <span className="text-xs font-semibold text-indigo-400">{a.subject}</span>
                                        <h3 className="font-headline font-bold text-white text-base sm:text-lg mt-0.5">{a.title}</h3>
                                    </div>
                                    <div className="flex items-center gap-2">
                                        {a.isUrgent && a.status === 'Pending' && (
                                            <span className="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-red-500/20 text-red-300 border border-red-500/30 flex items-center gap-1 animate-pulse">
                                                <span className="material-symbols-outlined text-[13px]">warning</span>
                                                Due Soon
                                            </span>
                                        )}
                                        <span className={`px-3 py-1 rounded-full text-xs font-bold border ${
                                            a.status === 'Pending' ? 'bg-amber-500/10 text-amber-400 border-amber-500/30' :
                                            a.status === 'Submitted' ? 'bg-indigo-500/10 text-indigo-400 border-indigo-500/30' :
                                            'bg-emerald-500/10 text-emerald-400 border-emerald-500/30'
                                        }`}>
                                            {a.status}
                                        </span>
                                    </div>
                                </div>

                                <p className="text-xs sm:text-sm text-slate-300 leading-relaxed">{a.description}</p>

                                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-2 text-xs">
                                    <div className="flex flex-wrap items-center gap-4 text-slate-400">
                                        <span className="flex items-center gap-1 font-mono">
                                            <span className="material-symbols-outlined text-[16px] text-slate-500">event</span>
                                            Due: <strong className="text-slate-200">{a.due}</strong>
                                        </span>
                                        <span className="flex items-center gap-1">
                                            <span className="material-symbols-outlined text-[16px] text-slate-500">person</span>
                                            Assigned by: <strong className="text-slate-200">{a.assignedBy}</strong>
                                        </span>
                                        <span className="flex items-center gap-1">
                                            <span className="material-symbols-outlined text-[16px] text-slate-500">grade</span>
                                            Max: <strong className="text-slate-200">{a.maxMarks} Pts</strong>
                                        </span>
                                    </div>

                                    <div className="flex items-center gap-3">
                                        {a.status === 'Pending' && (
                                            <Link 
                                                href="/student/assignments/submit"
                                                className="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs shadow-md shadow-indigo-600/30 transition-all flex items-center gap-1.5"
                                            >
                                                <span className="material-symbols-outlined text-[16px]">upload</span>
                                                Submit Assignment
                                            </Link>
                                        )}

                                        {a.status === 'Submitted' && (
                                            <span className="text-slate-400 text-xs font-medium flex items-center gap-1 font-mono">
                                                <span className="material-symbols-outlined text-indigo-400 text-[16px]">hourglass_top</span>
                                                Submitted on {a.submissionDate}
                                            </span>
                                        )}

                                        {a.status === 'Graded' && (
                                            <div className="flex items-center gap-3">
                                                <div className="text-right">
                                                    <div className="font-headline font-bold text-emerald-400 text-base">{a.score}</div>
                                                    <div className="text-[10px] text-slate-400 font-bold uppercase">Grade {a.grade}</div>
                                                </div>
                                                <button 
                                                    onClick={() => setSelectedFeedback(a)}
                                                    className="px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 hover:text-white border border-slate-700 font-bold text-xs flex items-center gap-1 transition-all"
                                                >
                                                    <span className="material-symbols-outlined text-[16px] text-indigo-400">comment</span>
                                                    Feedback
                                                </button>
                                            </div>
                                        )}
                                    </div>
                                </div>
                            </div>
                        ))
                    ) : (
                        <div className="p-12 text-center text-slate-400 bg-[#0F172A] border border-slate-700/80 rounded-2xl">
                            No assignments found matching this filter.
                        </div>
                    )}
                </div>

                {/* Faculty Feedback Modal */}
                {selectedFeedback && (
                    <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-sm animate-in fade-in duration-200">
                        <div className="bg-[#0F172A] border border-slate-700 rounded-3xl max-w-md w-full p-6 sm:p-7 shadow-2xl space-y-5">
                            <div className="flex items-center justify-between pb-3 border-b border-slate-800">
                                <div>
                                    <h3 className="font-headline font-bold text-white text-base">Instructor Evaluation</h3>
                                    <p className="text-xs text-indigo-400">{selectedFeedback.title}</p>
                                </div>
                                <button onClick={() => setSelectedFeedback(null)} className="text-slate-400 hover:text-white">
                                    <span className="material-symbols-outlined">close</span>
                                </button>
                            </div>

                            <div className="p-4 rounded-xl bg-emerald-950/40 border border-emerald-500/30 flex items-center justify-between">
                                <div>
                                    <div className="text-xs text-slate-400 font-bold uppercase">Final Score</div>
                                    <div className="text-2xl font-headline font-bold text-emerald-400 mt-0.5">{selectedFeedback.score}</div>
                                </div>
                                <span className="px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 text-xs font-bold border border-emerald-500/30">
                                    Grade {selectedFeedback.grade}
                                </span>
                            </div>

                            <div className="space-y-2">
                                <span className="text-xs font-bold text-slate-400 uppercase tracking-wider block">Faculty Remarks</span>
                                <p className="text-xs sm:text-sm text-slate-200 bg-slate-800/80 p-4 rounded-xl border border-slate-700 leading-relaxed italic">
                                    "{selectedFeedback.feedback}"
                                </p>
                            </div>

                            <div className="pt-2 border-t border-slate-800 flex justify-end">
                                <button 
                                    onClick={() => setSelectedFeedback(null)} 
                                    className="px-4 py-2 rounded-xl bg-slate-800 text-slate-300 hover:text-white text-xs font-bold"
                                >
                                    Close
                                </button>
                            </div>
                        </div>
                    </div>
                )}
            </div>
        </StudentLayout>
    );
}
