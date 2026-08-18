import React from 'react';
import StudentLayout from '@/Layouts/StudentLayout';

export default function Overall() {
    return (
        <StudentLayout activePage="progress.overall" pageTitle="Overall Progress Analytics">
            <div className="max-w-4xl mx-auto glass-card rounded-xl p-8 text-center space-y-6">
                <h3 className="font-headline font-bold text-white text-xl">Overall Academic Summary</h3>
                <div className="grid grid-cols-3 gap-4">
                    <div className="p-4 rounded-xl bg-indigo-500/10 border border-indigo-500/20">
                        <div className="text-2xl font-bold text-indigo-400">3.8 / 4.0</div>
                        <div className="text-xs text-slate-400 mt-1">Cumulative GPA</div>
                    </div>
                    <div className="p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20">
                        <div className="text-2xl font-bold text-emerald-400">91%</div>
                        <div className="text-xs text-slate-400 mt-1">Average Test Score</div>
                    </div>
                    <div className="p-4 rounded-xl bg-cyan-500/10 border border-cyan-500/20">
                        <div className="text-2xl font-bold text-cyan-400">Top 5%</div>
                        <div className="text-xs text-slate-400 mt-1">Batch Rank</div>
                    </div>
                </div>
            </div>
        </StudentLayout>
    );
}
