import React from 'react';
import StudentLayout from '@/Layouts/StudentLayout';

export default function History() {
    return (
        <StudentLayout activePage="fees.history" pageTitle="Payment History">
            <div className="max-w-4xl mx-auto glass-card rounded-xl overflow-hidden">
                <div className="px-5 py-4 border-b border-white/10 bg-[#1A1A2E]/50">
                    <h4 className="font-headline font-bold text-white text-sm">Receipts & Installments Paid</h4>
                </div>
                <table className="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr className="bg-[#1A1A2E]/30 border-b border-white/5 text-slate-400 font-bold uppercase">
                            <th className="px-5 py-3.5">Receipt #</th>
                            <th className="px-5 py-3.5">Date</th>
                            <th className="px-5 py-3.5">Amount</th>
                            <th className="px-5 py-3.5">Mode</th>
                            <th className="px-5 py-3.5">Download</th>
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-white/5">
                        {[
                            { id: 'REC-2023-001', date: '15 Nov 2023', amount: '₹15,000', mode: 'UPI / Online' },
                            { id: 'REC-2024-042', date: '10 Apr 2024', amount: '₹15,000', mode: 'Credit Card' },
                        ].map((r, i) => (
                            <tr key={i} className="hover:bg-white/3">
                                <td className="px-5 py-3.5 font-mono text-indigo-400 font-bold">{r.id}</td>
                                <td className="px-5 py-3.5 text-slate-300 font-mono">{r.date}</td>
                                <td className="px-5 py-3.5 font-bold text-white">{r.amount}</td>
                                <td className="px-5 py-3.5 text-slate-400">{r.mode}</td>
                                <td className="px-5 py-3.5"><button className="text-indigo-400 font-bold hover:underline">Download PDF</button></td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </StudentLayout>
    );
}
