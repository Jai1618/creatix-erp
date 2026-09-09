import React from 'react';
import StaffLayout from '@/Layouts/StaffLayout';

export default function Performance({
    overallScore = '4.8',
    grade = 'Grade A+ (Outstanding Performance)',
    gradeDesc = 'Evaluated across lecture delivery, student ratings, curriculum completion, and academic compliance.',
    kpis: initialKpis = [],
    appraisals: initialAppraisals = []
}) {
    const defaultKpis = [
        { title: 'Lecture Delivery & Punctuality', score: '98%', status: 'Excellent', color: 'emerald' },
        { title: 'Student Feedback Rating', score: '4.8 / 5.0', status: 'Top Tier', color: 'indigo' },
        { title: 'Assignment Grading SLA', score: '95%', status: 'On Track', color: 'emerald' },
        { title: 'Research & Curriculum Contributions', score: '88%', status: 'Good', color: 'cyan' },
    ];

    const defaultAppraisals = [
        { period: 'Q3 2026 Review', reviewer: 'HOD - Dr. S. Raman', score: '94 / 100', remark: 'Exceptional dedication to course delivery, student mentoring, and research.' },
        { period: 'Q2 2026 Review', reviewer: 'HOD - Dr. S. Raman', score: '91 / 100', remark: 'Strong academic performance, prompt grading, and punctual submission of records.' },
        { period: 'Q1 2026 Review', reviewer: 'HOD - Dr. S. Raman', score: '89 / 100', remark: 'Consistent instructional quality and active faculty committee participation.' },
    ];

    const kpis = initialKpis.length > 0 ? initialKpis : defaultKpis;
    const appraisals = initialAppraisals.length > 0 ? initialAppraisals : defaultAppraisals;

    return (
        <StaffLayout activePage="performance" pageTitle="Performance & Appraisals">
            <div className="max-w-7xl mx-auto space-y-6">
                {/* Header */}
                <div className="p-6 rounded-2xl bg-[#0F172A] border border-slate-700/80 shadow-lg">
                    <h2 className="font-headline text-2xl font-bold text-white tracking-tight">Performance Scorecard & Evaluation KPIs</h2>
                    <p className="text-slate-300 text-sm mt-1">Review your teaching evaluation ratings, key performance metrics, and appraisal records</p>
                </div>

                {/* Overall Score Banner */}
                <div className="bg-[#0F172A] border-2 border-slate-700/80 rounded-3xl p-7 flex flex-col md:flex-row items-center justify-between gap-6 shadow-xl relative overflow-hidden">
                    <div className="space-y-1.5 text-center md:text-left z-10">
                        <span className="text-xs font-extrabold uppercase tracking-wider text-cyan-400">Current Academic Year Cumulative Rating</span>
                        <h3 className="text-3xl font-headline font-extrabold text-white tracking-tight">{grade}</h3>
                        <p className="text-slate-300 text-xs max-w-2xl font-medium">{gradeDesc}</p>
                    </div>
                    <div className="w-26 h-26 rounded-2xl bg-[#1E293B] border-2 border-cyan-500/40 flex flex-col items-center justify-center text-center shrink-0 shadow-lg shadow-cyan-950/40 z-10 p-3">
                        <span className="text-3xl font-extrabold text-cyan-400 font-headline leading-tight">{overallScore}</span>
                        <span className="text-[10px] text-slate-300 font-extrabold uppercase tracking-wider mt-0.5">Out of 5.0</span>
                    </div>
                </div>

                {/* KPI Breakdown Grid */}
                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    {kpis.map((kpi, idx) => (
                        <div key={idx} className="bg-[#0F172A] border border-slate-700/80 rounded-2xl p-5 space-y-3.5 shadow-lg">
                            <p className="text-xs font-bold text-slate-300 uppercase tracking-wider line-clamp-1">{kpi.title}</p>
                            <div className="flex justify-between items-baseline">
                                <h4 className="text-2xl font-bold text-white font-headline">{kpi.score}</h4>
                                <span className={`text-[11px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider ${
                                    kpi.color === 'emerald' ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-500/30' :
                                    kpi.color === 'indigo' ? 'bg-indigo-500/15 text-indigo-300 border border-indigo-500/30' :
                                    'bg-cyan-500/15 text-cyan-300 border border-cyan-500/30'
                                }`}>
                                    {kpi.status}
                                </span>
                            </div>
                        </div>
                    ))}
                </div>

                {/* Appraisal History Table */}
                <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl overflow-hidden shadow-xl">
                    <div className="px-6 py-4 border-b border-slate-700 bg-[#1E293B]">
                        <h3 className="font-headline font-bold text-white text-base">HOD Appraisal Reviews & Feedback</h3>
                        <p className="text-xs text-slate-300 mt-0.5">Official quarterly faculty evaluation history</p>
                    </div>
                    <div className="divide-y divide-slate-800">
                        {appraisals.map((app, idx) => (
                            <div key={idx} className="p-6 flex flex-col md:flex-row md:items-center justify-between gap-4 hover:bg-slate-800/30 transition-colors">
                                <div className="space-y-1.5">
                                    <div className="flex items-center gap-3">
                                        <h4 className="font-bold text-white text-base">{app.period}</h4>
                                        <span className="text-xs text-cyan-400 font-bold bg-cyan-500/10 px-2.5 py-0.5 rounded-lg border border-cyan-500/20">Reviewer: {app.reviewer}</span>
                                    </div>
                                    <p className="text-xs text-slate-300 font-medium">{app.remark}</p>
                                </div>
                                <div className="px-5 py-2.5 rounded-xl bg-[#1E293B] border border-slate-700 text-center shrink-0 shadow-sm">
                                    <span className="text-[10px] text-slate-400 font-bold uppercase tracking-wider block">Score</span>
                                    <span className="text-sm font-extrabold text-emerald-400 font-mono">{app.score}</span>
                                </div>
                            </div>
                        ))}
                    </div>
                </div>
            </div>
        </StaffLayout>
    );
}
