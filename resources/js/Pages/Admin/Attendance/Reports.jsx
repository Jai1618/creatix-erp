import React from 'react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Reports() {
    return (
        <AdminLayout activePage="att-reports" pageTitle="Attendance Reports">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Attendance Analytics &amp; Reports</h2>
                    <p className="text-slate-400 text-sm mt-1">Review average class attendance records and identify low percentages</p>
                </div>
            </div>

            <div className="glass-card rounded-xl overflow-hidden">
                <div className="px-5 py-4 border-b border-white/10 bg-[#1A1A2E]/50">
                    <h4 className="font-headline font-bold text-white text-sm">Batch Attendance Averages</h4>
                </div>
                <table className="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr className="bg-[#1A1A2E]/30 border-b border-white/5">
                            {['Batch Code', 'Course Title', 'Total Class Days', 'Average Attendance', 'Warning Cases'].map((h, i) => (
                                <th key={i} className="px-5 py-3 font-bold uppercase tracking-wider text-slate-400">{h}</th>
                            ))}
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-white/5">
                        {[
                            ['DS-Oct23', 'Data Science Pro', '48 Days', '92%', '2 Students', 'emerald'],
                            ['FS-Nov23', 'Full Stack Dev', '32 Days', '86%', '4 Students', 'emerald'],
                            ['UX-Dec23', 'UI/UX Design', '18 Days', '72%', '6 Students', 'amber'],
                        ].map(([code, course, days, rate, warn, c], idx) => (
                            <tr key={idx} className="hover:bg-white/3">
                                <td className="px-5 py-3.5 font-mono text-indigo-400 font-bold">{code}</td>
                                <td className="px-5 py-3.5 font-bold text-white">{course}</td>
                                <td className="px-5 py-3.5 text-slate-400 font-mono">{days}</td>
                                <td className={`px-5 py-3.5 text-${c}-400 font-bold font-mono text-sm`}>{rate}</td>
                                <td className="px-5 py-3.5 text-red-400 font-semibold">{warn}</td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </AdminLayout>
    );
}
