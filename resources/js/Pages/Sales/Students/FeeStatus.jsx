import React from 'react';
import SalesLayout from '@/Layouts/SalesLayout';

export default function SalesFeeStatus() {
    return (
        <SalesLayout activePage="students-fees" pageTitle="Student Fee Status">
            <div className="glass-card rounded-xl overflow-hidden">
                <table className="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr className="bg-[#1A1A2E]/50 border-b border-white/5 text-slate-400 font-bold uppercase">
                            <th className="px-5 py-3.5">Student</th>
                            <th className="px-5 py-3.5">Total Fee</th>
                            <th className="px-5 py-3.5">Paid</th>
                            <th className="px-5 py-3.5">Balance</th>
                            <th className="px-5 py-3.5">Due Date</th>
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-white/5">
                        {[
                            { name: 'Aryan Sharma', total: '₹45,000', paid: '₹30,000', balance: '₹15,000', due: '15 Aug 2026' },
                            { name: 'Priya Patel', total: '₹45,000', paid: '₹45,000', balance: '₹0', due: 'Paid' },
                        ].map((f, i) => (
                            <tr key={i} className="hover:bg-white/3">
                                <td className="px-5 py-3.5 font-bold text-white">{f.name}</td>
                                <td className="px-5 py-3.5 text-slate-300">{f.total}</td>
                                <td className="px-5 py-3.5 font-bold text-emerald-400">{f.paid}</td>
                                <td className="px-5 py-3.5 font-bold text-amber-400">{f.balance}</td>
                                <td className="px-5 py-3.5 text-slate-500 font-mono">{f.due}</td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </SalesLayout>
    );
}
