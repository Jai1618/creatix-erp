import React from 'react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Progress() {
    return (
        <AdminLayout activePage="student-progress" pageTitle="Progress Report">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Student Progress Report</h2>
                    <p className="text-slate-400 text-sm mt-1">Assess student academic and assignment scores</p>
                </div>
                <select className="bg-[#1A1A2E] border border-white/10 text-sm text-slate-300 rounded-lg px-3 py-2">
                    <option>Arjun Kapoor (CX-23001)</option>
                    <option>Priya Sharma (CX-23042)</option>
                </select>
            </div>

            {/* Overview Scorecards */}
            <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div className="glass-card rounded-xl p-5 border-l-4 border-l-indigo-500">
                    <p className="text-xs text-slate-400 font-bold uppercase tracking-wider mb-1">Cumulative GPA</p>
                    <h3 className="font-headline text-4xl font-extrabold text-white">8.6 / 10</h3>
                    <p className="text-xs text-emerald-400 font-semibold mt-2 flex items-center gap-1">
                        <span className="material-symbols-outlined text-sm">trending_up</span>Above class average (8.0)
                    </p>
                </div>
                <div className="glass-card rounded-xl p-5 border-l-4 border-l-emerald-500">
                    <p className="text-xs text-slate-400 font-bold uppercase tracking-wider mb-1">Completed Modules</p>
                    <h3 className="font-headline text-4xl font-extrabold text-white">3 / 6</h3>
                    <p className="text-xs text-slate-500 font-semibold mt-2">On schedule for graduation</p>
                </div>
                <div className="glass-card rounded-xl p-5 border-l-4 border-l-cyan-500">
                    <p className="text-xs text-slate-400 font-bold uppercase tracking-wider mb-1">Rank in Batch</p>
                    <h3 className="font-headline text-4xl font-extrabold text-white">4th / 32</h3>
                    <p className="text-xs text-cyan-400 font-semibold mt-2">Top 15% tier percentile</p>
                </div>
            </div>

            {/* Term Exams & Grades Table */}
            <div className="glass-card rounded-xl overflow-hidden mb-6">
                <div className="px-5 py-4 border-b border-white/10 bg-[#1A1A2E]/50 flex items-center justify-between">
                    <h4 className="font-headline font-bold text-white text-sm">Term Assessment Log</h4>
                    <button className="px-3 py-1.5 bg-indigo-600 text-white text-xs font-bold rounded-lg hover:bg-indigo-500 transition-all flex items-center gap-1.5">
                        <span className="material-symbols-outlined text-[14px]">send</span>Email Report
                    </button>
                </div>
                <table className="w-full text-left">
                    <thead>
                        <tr className="bg-[#1A1A2E]/30 border-b border-white/5">
                            {['Module Name', 'Mid-Term (40)', 'Final Exam (60)', 'Total (100)', 'Letter Grade', 'Result'].map((h, i) => (
                                <th key={i} className="px-5 py-3 text-[10px] font-bold uppercase tracking-wider text-slate-400">{h}</th>
                            ))}
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-white/5 text-xs">
                        {[
                            ['Python programming', '38', '52', '90', 'A+', 'Pass', 'emerald'],
                            ['Statistics & Analytics', '35', '47', '82', 'A', 'Pass', 'emerald'],
                            ['SQL & DB Systems', '36', '50', '86', 'A', 'Pass', 'emerald'],
                            ['Machine Learning', 'Pending', 'Pending', '—', '—', 'Ongoing', 'amber'],
                        ].map(([mod, mid, fn, tot, gr, res, c], idx) => (
                            <tr key={idx} className="hover:bg-white/3">
                                <td className="px-5 py-3.5 font-bold text-white">{mod}</td>
                                <td className="px-5 py-3.5 text-slate-300 font-mono">{mid}</td>
                                <td className="px-5 py-3.5 text-slate-300 font-mono">{fn}</td>
                                <td className="px-5 py-3.5 text-white font-mono font-bold">{tot}</td>
                                <td className="px-5 py-3.5 text-indigo-400 font-bold font-mono text-sm">{gr}</td>
                                <td className="px-5 py-3.5">
                                    <span className={`px-2 py-0.5 rounded-full font-bold text-[10px] bg-${c}-500/10 text-${c}-400 border border-${c}-500/20`}>
                                        {res}
                                    </span>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </AdminLayout>
    );
}
