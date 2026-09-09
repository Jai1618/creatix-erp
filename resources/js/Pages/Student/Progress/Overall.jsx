import React from 'react';
import StudentLayout from '@/Layouts/StudentLayout';
import { Link } from '@inertiajs/react';

const skillProficiencies = [
    { skill: 'HTML5 & CSS3 Responsive Layouts', score: 95, level: 'Expert', color: 'indigo' },
    { skill: 'Modern JavaScript (ES6+, Async/Await)', score: 90, level: 'Advanced', color: 'cyan' },
    { skill: 'React.js & State Architecture (RTK)', score: 92, level: 'Advanced', color: 'emerald' },
    { skill: 'Node.js, Express & REST APIs', score: 88, level: 'Proficient', color: 'violet' },
    { skill: 'Database Systems (MongoDB, PostgreSQL)', score: 91, level: 'Advanced', color: 'amber' },
];

const semesterGpa = [
    { sem: 'Semester 1 (Web Foundations)', gpa: '3.80 / 4.0', percentage: '91.2%', credits: 18, status: 'Passed (Distinction)' },
    { sem: 'Semester 2 (Advanced JS & Frameworks)', gpa: '3.90 / 4.0', percentage: '93.5%', credits: 20, status: 'Passed (Distinction)' },
    { sem: 'Semester 3 (Backend & Full Stack)', gpa: '3.85 / 4.0', percentage: '92.3%', credits: 22, status: 'Ongoing' },
];

export default function Overall() {
    return (
        <StudentLayout activePage="progress.overall" pageTitle="Performance & Academic Analytics">
            <div className="space-y-8 pb-8 max-w-6xl mx-auto w-full">
                {/* Header */}
                <div className="p-6 sm:p-7 rounded-2xl bg-gradient-to-r from-[#0F172A] via-[#1E293B] to-[#0F172A] border border-slate-700/80 shadow-lg flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div>
                        <div className="flex items-center gap-2 mb-1.5">
                            <span className="text-cyan-400 text-xs font-bold uppercase tracking-wider font-mono">ACADEMIC STANDING</span>
                            <span className="text-slate-600 text-xs">•</span>
                            <span className="text-emerald-400 text-xs font-semibold">Cumulative CGPA: 3.85</span>
                        </div>
                        <h2 className="text-2xl sm:text-3xl font-headline font-black text-white tracking-tight">Performance & Skill Radar</h2>
                        <p className="text-slate-300 text-xs sm:text-sm mt-1">Institutional evaluations, batch percentile ranking, and competency matrix.</p>
                    </div>

                    <div className="flex items-center gap-3 shrink-0">
                        <Link 
                            href="/student/progress" 
                            className="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-bold text-xs border border-slate-700 flex items-center gap-2 transition-all"
                        >
                            <span className="material-symbols-outlined text-[18px]">menu_book</span>
                            View Curriculum
                        </Link>
                    </div>
                </div>

                {/* 3 Metric Cards */}
                <div className="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div className="p-6 rounded-2xl bg-[#0F172A] border border-slate-700/80 shadow-lg">
                        <div className="flex justify-between items-center mb-3">
                            <span className="text-xs font-bold uppercase text-slate-400">Cumulative GPA</span>
                            <span className="material-symbols-outlined text-indigo-400 bg-indigo-500/15 border border-indigo-500/30 p-1.5 rounded-xl text-[20px]">star</span>
                        </div>
                        <div className="text-3xl sm:text-4xl font-headline font-black text-white">3.85 <span className="text-sm font-semibold text-slate-400">/ 4.0</span></div>
                        <p className="text-xs text-indigo-300 mt-2 font-medium">92.3% Aggregate Score</p>
                    </div>

                    <div className="p-6 rounded-2xl bg-[#0F172A] border border-slate-700/80 shadow-lg">
                        <div className="flex justify-between items-center mb-3">
                            <span className="text-xs font-bold uppercase text-slate-400">Batch Percentile</span>
                            <span className="material-symbols-outlined text-cyan-400 bg-cyan-500/15 border border-cyan-500/30 p-1.5 rounded-xl text-[20px]">military_tech</span>
                        </div>
                        <div className="text-3xl sm:text-4xl font-headline font-black text-cyan-400">Top 5%</div>
                        <p className="text-xs text-slate-300 mt-2 font-medium">Rank #4 out of 65 enrolled students</p>
                    </div>

                    <div className="p-6 rounded-2xl bg-[#0F172A] border border-slate-700/80 shadow-lg">
                        <div className="flex justify-between items-center mb-3">
                            <span className="text-xs font-bold uppercase text-slate-400">Completed Credits</span>
                            <span className="material-symbols-outlined text-emerald-400 bg-emerald-500/15 border border-emerald-500/30 p-1.5 rounded-xl text-[20px]">verified</span>
                        </div>
                        <div className="text-3xl sm:text-4xl font-headline font-black text-emerald-400">60 <span className="text-sm font-semibold text-slate-400">Credits</span></div>
                        <p className="text-xs text-emerald-300 mt-2 font-medium">All prerequisite units cleared</p>
                    </div>
                </div>

                {/* Technical Skill Competency Matrix */}
                <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl p-6 sm:p-7 shadow-lg space-y-6">
                    <div className="flex items-center justify-between border-b border-slate-800 pb-4">
                        <h3 className="font-headline font-bold text-white text-base flex items-center gap-2">
                            <span className="material-symbols-outlined text-indigo-400">psychology</span>
                            Technical Proficiency Matrix
                        </h3>
                        <span className="text-xs text-slate-400">Evaluated across lab tests & projects</span>
                    </div>

                    <div className="space-y-5">
                        {skillProficiencies.map((s, i) => (
                            <div key={i} className="space-y-2">
                                <div className="flex justify-between items-center text-xs sm:text-sm">
                                    <span className="font-bold text-white">{s.skill}</span>
                                    <div className="flex items-center gap-3">
                                        <span className="text-xs font-mono font-bold text-slate-300">{s.score}%</span>
                                        <span className="px-2 py-0.5 rounded bg-slate-800 text-indigo-300 text-[10px] font-bold border border-slate-700">
                                            {s.level}
                                        </span>
                                    </div>
                                </div>
                                <div className="h-2.5 w-full bg-slate-800 rounded-full overflow-hidden">
                                    <div 
                                        className="h-full bg-gradient-to-r from-indigo-500 to-cyan-400 rounded-full shadow-[0_0_8px_rgba(99,102,241,0.6)]"
                                        style={{ width: `${s.score}%` }}
                                    ></div>
                                </div>
                            </div>
                        ))}
                    </div>
                </div>

                {/* Semester Progression Table */}
                <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl overflow-hidden shadow-lg">
                    <div className="px-6 py-4 border-b border-slate-800 flex justify-between items-center bg-slate-900/50">
                        <div className="flex items-center gap-2">
                            <span className="material-symbols-outlined text-indigo-400">analytics</span>
                            <h3 className="font-headline font-bold text-white text-base">Semester-wise Grade History</h3>
                        </div>
                    </div>

                    <div className="overflow-x-auto">
                        <table className="w-full text-left text-xs sm:text-sm border-collapse min-w-[650px]">
                            <thead>
                                <tr className="bg-slate-900/80 border-b border-slate-800 text-slate-400 font-bold uppercase tracking-wider text-[11px]">
                                    <th className="px-6 py-4">Term / Semester</th>
                                    <th className="px-6 py-4">GPA Score</th>
                                    <th className="px-6 py-4">Percentage</th>
                                    <th className="px-6 py-4">Credits Earned</th>
                                    <th className="px-6 py-4 text-right">Academic Status</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-800/80">
                                {semesterGpa.map((row, i) => (
                                    <tr key={i} className="hover:bg-slate-800/40 transition-colors">
                                        <td className="px-6 py-4 font-bold text-white">{row.sem}</td>
                                        <td className="px-6 py-4 font-headline font-bold text-indigo-400 text-base">{row.gpa}</td>
                                        <td className="px-6 py-4 font-mono text-slate-300 font-semibold">{row.percentage}</td>
                                        <td className="px-6 py-4 text-slate-300">{row.credits} Credits</td>
                                        <td className="px-6 py-4 text-right">
                                            <span className="px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/30">
                                                {row.status}
                                            </span>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </StudentLayout>
    );
}
