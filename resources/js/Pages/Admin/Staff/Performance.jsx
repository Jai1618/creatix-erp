import React from 'react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Performance() {
    return (
        <AdminLayout activePage="performance" pageTitle="Performance Overview">
            <div className="flex items-center justify-between mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Performance Overview</h2>
                    <p className="text-slate-400 text-sm mt-1">Review feedback, ratings, and course completion indexes for all teachers</p>
                </div>
            </div>

            {/* Performance List */}
            <div className="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                {[
                    ['Dr. Rajesh Kumar', 'Development', '96%', '4.9/5', '4 active batches', 'indigo'],
                    ['Prof. Anita Sharma', 'Analytics', '91%', '4.7/5', '3 active batches', 'cyan'],
                    ['Mr. Vikram Singh', 'AI/ML', '89%', '4.5/5', '2 active batches', 'violet'],
                    ['Ms. Priya Nair', 'Design', '94%', '4.8/5', '1 active batch', 'emerald'],
                ].map(([name, dept, complete, rating, batches, color], idx) => (
                    <div key={idx} className="glass-card rounded-xl p-5 group hover:border-indigo-500/30 transition-all">
                        <div className="flex justify-between items-start mb-4">
                            <div className="flex items-center gap-3">
                                <div className="w-10 h-10 rounded-xl bg-[#16213E] flex items-center justify-center font-headline text-base font-bold text-white">
                                    {name.substring(4, 6).toUpperCase()}
                                </div>
                                <div>
                                    <h4 className="font-headline font-bold text-white text-sm">{name}</h4>
                                    <p className="text-[10px] text-slate-500">{dept} Department</p>
                                </div>
                            </div>
                            <span className={`px-2 py-0.5 bg-${color}-500/10 text-${color}-400 text-[10px] font-bold rounded-full`}>{batches}</span>
                        </div>
                        <div className="space-y-3.5 mb-4 text-xs">
                            <div className="flex justify-between"><span className="text-slate-400">Student Feedback Score:</span><span className="text-white font-bold">{rating}</span></div>
                            <div className="flex justify-between"><span className="text-slate-400">Course Syllabus Completed:</span><span className="text-emerald-400 font-bold font-mono">{complete}</span></div>
                        </div>
                        <div className="w-full bg-white/5 h-1.5 rounded-full mb-4">
                            <div className="bg-indigo-600 h-full rounded-full" style={{ width: complete }}></div>
                        </div>
                        <button className="w-full py-2 bg-[#1A1A2E] hover:bg-[#16213E] text-slate-300 text-xs font-semibold rounded-lg transition-all flex items-center justify-center gap-1.5">
                            <span className="material-symbols-outlined text-[14px]">insights</span>Detailed Insights
                        </button>
                    </div>
                ))}
            </div>
        </AdminLayout>
    );
}
