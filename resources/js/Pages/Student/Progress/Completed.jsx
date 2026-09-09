import React, { useState } from 'react';
import StudentLayout from '@/Layouts/StudentLayout';
import { Link } from '@inertiajs/react';

const completedModulesList = [
    { id: 1, title: 'Module 1: HTML5 Semantic Web & Modern CSS3', completedDate: '15 Dec 2023', score: '92 / 100', grade: 'A', certId: 'CRT-MOD1-8812', instructor: 'Dr. Priya Sharma' },
    { id: 2, title: 'Module 2: JavaScript ES6+ Fundamentals & Async Core', completedDate: '20 Jan 2024', score: '88 / 100', grade: 'A', certId: 'CRT-MOD2-8941', instructor: 'Er. Sandeep Verma' },
    { id: 3, title: 'Module 3: React.js Architecture & Modern Hooks', completedDate: '28 Feb 2024', score: '95 / 100', grade: 'A+', certId: 'CRT-MOD3-9120', instructor: 'Dr. Priya Sharma' },
    { id: 4, title: 'Module 4: Global State Management (Redux & Zustand)', completedDate: '15 Apr 2024', score: '90 / 100', grade: 'A', certId: 'CRT-MOD4-9304', instructor: 'Dr. Priya Sharma' },
    { id: 5, title: 'Module 5: TypeScript for Scalable Frontend Apps', completedDate: '30 May 2024', score: '94 / 100', grade: 'A', certId: 'CRT-MOD5-9451', instructor: 'Er. Sandeep Verma' },
    { id: 6, title: 'Module 6: Node.js Core & Express.js REST APIs', completedDate: '10 Jul 2024', score: '89 / 100', grade: 'A', certId: 'CRT-MOD6-9602', instructor: 'Prof. Anil Gupta' },
    { id: 7, title: 'Module 7: MongoDB, Mongoose & Document Modeling', completedDate: '05 Aug 2024', score: '91 / 100', grade: 'A', certId: 'CRT-MOD7-9755', instructor: 'Prof. Anil Gupta' },
    { id: 8, title: 'Module 8: PostgreSQL, Relational DBs & Prisma ORM', completedDate: '20 Aug 2024', score: '93 / 100', grade: 'A', certId: 'CRT-MOD8-9901', instructor: 'Prof. Anil Gupta' },
];

export default function Completed() {
    const [selectedCert, setSelectedCert] = useState(null);

    return (
        <StudentLayout activePage="progress.completed" pageTitle="Completed Course Modules">
            <div className="space-y-8 pb-8 max-w-6xl mx-auto w-full">
                {/* Header */}
                <div className="p-6 sm:p-7 rounded-2xl bg-gradient-to-r from-[#0F172A] via-[#1E293B] to-[#0F172A] border border-slate-700/80 shadow-lg flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div>
                        <div className="flex items-center gap-2 mb-1.5">
                            <span className="text-emerald-400 text-xs font-bold uppercase tracking-wider font-mono">ACCREDITED MILESTONES</span>
                            <span className="text-slate-600 text-xs">•</span>
                            <span className="text-slate-300 text-xs">8 Modules Verified</span>
                        </div>
                        <h2 className="text-2xl sm:text-3xl font-headline font-black text-white tracking-tight">Completed Academic Modules</h2>
                        <p className="text-slate-300 text-xs sm:text-sm mt-1">Verified examination scores, grades, and modular credential certificates.</p>
                    </div>

                    <Link 
                        href="/student/progress" 
                        className="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-bold text-xs border border-slate-700 flex items-center gap-2 transition-all shrink-0"
                    >
                        <span className="material-symbols-outlined text-[18px]">arrow_back</span>
                        Full Syllabus View
                    </Link>
                </div>

                {/* Modules Grid */}
                <div className="space-y-4">
                    {completedModulesList.map((m) => (
                        <div 
                            key={m.id} 
                            className="bg-[#0F172A] border border-slate-700/80 hover:border-slate-600 rounded-2xl p-6 shadow-lg transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-5"
                        >
                            <div className="flex items-start gap-4">
                                <div className="w-12 h-12 rounded-2xl bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 flex items-center justify-center shrink-0 shadow-inner">
                                    <span className="material-symbols-outlined text-2xl">verified</span>
                                </div>
                                <div>
                                    <div className="flex items-center gap-2">
                                        <h3 className="font-headline font-bold text-white text-base sm:text-lg">{m.title}</h3>
                                        <span className="px-2 py-0.5 rounded-md bg-emerald-500/10 text-emerald-400 font-bold text-[10px] border border-emerald-500/20">
                                            Passed
                                        </span>
                                    </div>
                                    <p className="text-xs text-slate-400 mt-1">
                                        Completed on <strong className="text-slate-300 font-mono">{m.completedDate}</strong> · Lead: <strong className="text-slate-300">{m.instructor}</strong>
                                    </p>
                                    <span className="text-[10px] text-slate-500 font-mono mt-0.5 block">Credential ID: {m.certId}</span>
                                </div>
                            </div>

                            <div className="flex items-center gap-4 self-end sm:self-center shrink-0">
                                <div className="text-right">
                                    <div className="font-headline font-bold text-emerald-400 text-lg">{m.score}</div>
                                    <div className="text-[10px] font-bold text-slate-400 uppercase">Grade {m.grade}</div>
                                </div>
                                <button 
                                    onClick={() => setSelectedCert(m)}
                                    className="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs shadow-md shadow-indigo-600/30 transition-all flex items-center gap-1.5"
                                >
                                    <span className="material-symbols-outlined text-[16px]">workspace_premium</span>
                                    View Badge
                                </button>
                            </div>
                        </div>
                    ))}
                </div>

                {/* Badge Preview Modal */}
                {selectedCert && (
                    <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-sm animate-in fade-in duration-200">
                        <div className="bg-[#0F172A] border border-slate-700 rounded-3xl max-w-md w-full p-6 sm:p-7 shadow-2xl space-y-5 text-center">
                            <div className="flex justify-end">
                                <button onClick={() => setSelectedCert(null)} className="text-slate-400 hover:text-white">
                                    <span className="material-symbols-outlined">close</span>
                                </button>
                            </div>

                            <div className="w-16 h-16 rounded-full bg-emerald-500/20 text-emerald-400 border border-emerald-500/40 flex items-center justify-center mx-auto shadow-lg shadow-emerald-500/20">
                                <span className="material-symbols-outlined text-3xl">workspace_premium</span>
                            </div>

                            <div className="space-y-1">
                                <span className="text-[10px] text-emerald-400 font-bold uppercase tracking-widest">VERIFIED MODULAR CERTIFICATE</span>
                                <h3 className="font-headline font-black text-white text-lg">{selectedCert.title}</h3>
                                <p className="text-xs text-slate-400">Awarded for successfully passing with Grade {selectedCert.grade} ({selectedCert.score})</p>
                            </div>

                            <div className="p-4 rounded-xl bg-slate-800 border border-slate-700 text-xs text-left space-y-1 font-mono">
                                <div className="flex justify-between text-slate-400">
                                    <span>Issued Date:</span>
                                    <span className="text-white">{selectedCert.completedDate}</span>
                                </div>
                                <div className="flex justify-between text-slate-400">
                                    <span>Cert Reference:</span>
                                    <span className="text-indigo-400 font-bold">{selectedCert.certId}</span>
                                </div>
                                <div className="flex justify-between text-slate-400">
                                    <span>Signatory:</span>
                                    <span className="text-white">{selectedCert.instructor}</span>
                                </div>
                            </div>

                            <div className="flex justify-center gap-3 pt-2">
                                <button 
                                    onClick={() => window.print()}
                                    className="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs flex items-center gap-1.5 shadow-md"
                                >
                                    <span className="material-symbols-outlined text-[16px]">print</span>
                                    Print Certificate
                                </button>
                                <button 
                                    onClick={() => setSelectedCert(null)}
                                    className="px-4 py-2.5 rounded-xl bg-slate-800 text-slate-300 hover:text-white font-bold text-xs"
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
