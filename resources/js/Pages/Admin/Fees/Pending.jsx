import React from 'react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Pending() {
    return (
        <AdminLayout activePage="pending-fees" pageTitle="Pending Dues">
            <div className="flex items-center justify-between mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Pending Fee Collection</h2>
                    <p className="text-slate-400 text-sm mt-1">Track outstanding course dues and send notifications</p>
                </div>
                <button className="flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all">
                    <span className="material-symbols-outlined text-[16px]">notifications_active</span>Notify All Overdue
                </button>
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                {/* Dues Summary */}
                <div className="glass-card rounded-xl p-5 h-fit">
                    <h4 className="font-headline font-bold text-white text-sm border-b border-white/10 pb-3 mb-4">Dues Summary</h4>
                    <div className="space-y-4 text-xs">
                        <div className="flex justify-between"><span className="text-slate-400">Total Outstanding Dues:</span><span className="text-white font-bold font-mono">₹1,23,500</span></div>
                        <div className="flex justify-between"><span className="text-slate-400">Overdue Installments:</span><span className="text-red-400 font-bold">24 Cases</span></div>
                        <div className="flex justify-between"><span className="text-slate-400">Grace Period Active:</span><span className="text-amber-400 font-bold">8 Cases</span></div>
                    </div>
                </div>

                {/* Dues List Table */}
                <div className="glass-card rounded-xl overflow-hidden lg:col-span-2">
                    <div className="px-5 py-4 border-b border-white/10 bg-[#1A1A2E]/50 flex items-center justify-between">
                        <h4 className="font-headline font-bold text-white text-sm">Outstanding Invoices Queue</h4>
                    </div>
                    <table className="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr className="bg-[#1A1A2E]/30 border-b border-white/5">
                                {['Student', 'Course', 'Pending Amount', 'Due Date', 'Status', 'Action'].map((h, i) => (
                                    <th key={i} className="px-5 py-3 font-bold uppercase tracking-wider text-slate-400">{h}</th>
                                ))}
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-white/5">
                            {[
                                ['Rahul Verma', 'Full Stack Dev', '₹15,000', '20 Jul 2026', 'overdue', 'red'],
                                ['Sneha Gupta', 'UI/UX Design', '₹6,500', '25 Jul 2026', 'grace period', 'amber'],
                                ['Amit Sharma', 'Python Dev', '₹8,000', '01 Aug 2026', 'pending', 'cyan'],
                            ].map(([name, course, amount, date, status, c], idx) => (
                                <tr key={idx} className="hover:bg-white/3">
                                    <td className="px-5 py-3.5 font-bold text-white flex items-center gap-2">
                                        <div className="w-6 h-6 rounded-full bg-indigo-500/20 text-indigo-400 flex items-center justify-center font-bold text-[10px]">
                                            {name.substring(0, 1).toUpperCase()}
                                        </div>
                                        {name}
                                    </td>
                                    <td className="px-5 py-3.5 text-slate-400">{course}</td>
                                    <td className="px-5 py-3.5 text-white font-mono font-bold">{amount}</td>
                                    <td className="px-5 py-3.5 text-slate-500 font-mono">{date}</td>
                                    <td className="px-5 py-3.5">
                                        <span className={`px-2 py-0.5 rounded-full font-bold text-[10px] bg-${c}-500/10 text-${c}-400 border border-${c}-500/20 capitalize`}>
                                            {status}
                                        </span>
                                    </td>
                                    <td className="px-5 py-3.5">
                                        <button className="text-xs text-indigo-400 hover:underline font-bold">Send SMS/Email</button>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            </div>
        </AdminLayout>
    );
}
