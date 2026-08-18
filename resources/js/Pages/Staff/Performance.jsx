import React from 'react';
import StaffLayout from '@/Layouts/StaffLayout';

export default function Performance() {
    const kpis = [
        { title: 'Lecture Delivery & Punctuality', score: '98%', status: 'Excellent', color: 'emerald' },
        { title: 'Student Feedback Rating', score: '4.8 / 5.0', status: 'Top Tier', color: 'indigo' },
        { title: 'Assignment Grading SLA', score: '95%', status: 'On Track', color: 'emerald' },
        { title: 'Research & Curriculum Contributions', score: '88%', status: 'Good', color: 'cyan' },
    ];

    const appraisals = [
        { period: 'Q3 2023 Review', reviewer: 'HOD - Dr. S. Raman', score: '94 / 100', remark: 'Exceptional dedication to course delivery and student mentoring.' },
        { period: 'Q2 2023 Review', reviewer: 'HOD - Dr. S. Raman', score: '91 / 100', remark: 'Strong academic performance and punctual submission of records.' },
    ];

    return (
        <StaffLayout activePage="performance" pageTitle="Performance & Appraisals">
            <div className="max-w-7xl mx-auto space-y-6">
                {/* Header */}
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Performance Scorecard & KPIs</h2>
                    <p className="text-slate-400 text-sm mt-1">Review your teaching evaluation ratings, key performance metrics, and appraisal records</p>
                </div>

                {/* Overall Score Banner */}
                <div className="glass-card p-6 flex flex-col md:flex-row items-center justify-between gap-6 bg-gradient-to-r from-indigo-900/40 via-surface1 to-surface2 border border-indigo-500/30">
                    <div className="space-y-1 text-center md:text-left">
                        <span className="text-xs font-bold uppercase tracking-wider text-indigo-400">Overall Rating (Current Academic Year)</span>
                        <h3 className="text-3xl font-headline font-bold text-white">Grade A+ (Outstanding Performance)</h3>
                        <p className="text-slate-400 text-xs">Evaluated across punctuality, student ratings, curriculum completion, and administrative compliance.</p>
                    </div>
                    <div className="w-24 h-24 rounded-2xl bg-indigo-500/20 border border-indigo-500/40 flex flex-col items-center justify-center text-center shrink-0">
                        <span className="text-3xl font-bold text-indigo-400 font-headline">4.8</span>
                        <span className="text-[10px] text-slate-300 font-semibold uppercase">Out of 5.0</span>
                    </div>
                </div>

                {/* KPI Breakdown Grid */}
                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    {kpis.map((kpi, idx) => (
                        <div key={idx} className="glass-card p-5 space-y-3">
                            <p className="text-xs font-bold text-slate-400 uppercase tracking-wider line-clamp-1">{kpi.title}</p>
                            <div className="flex justify-between items-baseline">
                                <h4 className="text-2xl font-bold text-white font-headline">{kpi.score}</h4>
                                <span className={`text-[10px] font-bold px-2 py-0.5 rounded-full uppercase ${
                                    kpi.color === 'emerald' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' :
                                    kpi.color === 'indigo' ? 'bg-indigo-500/10 text-indigo-400 border border-indigo-500/20' :
                                    'bg-cyan-500/10 text-cyan-400 border border-cyan-500/20'
                                }`}>
                                    {kpi.status}
                                </span>
                            </div>
                        </div>
                    ))}
                </div>

                {/* Appraisal History Table */}
                <div className="glass-card rounded-xl overflow-hidden">
                    <div className="px-6 py-4 border-b border-white/10 bg-[#16213E]/50">
                        <h3 className="font-headline font-bold text-white text-base">Appraisal History & Reviews</h3>
                    </div>
                    <div className="divide-y divide-white/5">
                        {appraisals.map((app, idx) => (
                            <div key={idx} className="p-6 flex flex-col md:flex-row md:items-center justify-between gap-4 hover:bg-white/[0.01] transition-colors">
                                <div className="space-y-1">
                                    <div className="flex items-center gap-3">
                                        <h4 className="font-bold text-white text-base">{app.period}</h4>
                                        <span className="text-xs text-indigo-400 font-medium">Evaluated by: {app.reviewer}</span>
                                    </div>
                                    <p className="text-xs text-slate-400">{app.remark}</p>
                                </div>
                                <div className="px-4 py-2 rounded-xl bg-white/5 border border-white/10 text-center shrink-0">
                                    <span className="text-xs text-slate-400 block">Score</span>
                                    <span className="text-sm font-bold text-emerald-400 font-mono">{app.score}</span>
                                </div>
                            </div>
                        ))}
                    </div>
                </div>
            </div>
        </StaffLayout>
    );
}
