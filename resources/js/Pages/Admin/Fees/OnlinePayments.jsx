import React from 'react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function OnlinePayments() {
    return (
        <AdminLayout activePage="online-payments" pageTitle="Online Payment Tracking">
            <div className="flex items-center justify-between mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Online Payment Gateway Logs</h2>
                    <p className="text-slate-400 text-sm mt-1">Track and reconcile automated Razorpay / Stripe transactions</p>
                </div>
                <button className="flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all">
                    <span className="material-symbols-outlined text-[16px]">sync</span>Sync Transactions
                </button>
            </div>

            <div className="glass-card rounded-xl overflow-hidden">
                <div className="px-5 py-4 border-b border-white/10 bg-[#1A1A2E]/50 flex items-center justify-between">
                    <h4 className="font-headline font-bold text-white text-sm">Automated Gateway Receipts</h4>
                </div>
                <table className="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr className="bg-[#1A1A2E]/30 border-b border-white/5">
                            {['Transaction ID', 'Student', 'Amount', 'Gateway', 'Response Status', 'Completed At'].map((h, i) => (
                                <th key={i} className="px-5 py-3 font-bold uppercase tracking-wider text-slate-400">{h}</th>
                            ))}
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-white/5">
                        {[
                            ['tx_992100812', 'Amit Sharma', '₹15,000', 'Razorpay UPI', 'success', 'emerald'],
                            ['tx_992100811', 'Priya Mehta', '₹8,500', 'Razorpay NetBanking', 'success', 'emerald'],
                            ['tx_992100810', 'Arjun Kapoor', '₹12,000', 'Razorpay Cards', 'success', 'emerald'],
                            ['tx_992100809', 'Sneha Gupta', '₹6,500', 'Stripe Credit', 'failed', 'red'],
                        ].map(([tx, name, amount, gateway, status, c], idx) => (
                            <tr key={idx} className="hover:bg-white/3">
                                <td className="px-5 py-3.5 font-mono text-indigo-400 font-bold">{tx}</td>
                                <td className="px-5 py-3.5 font-bold text-white">{name}</td>
                                <td className="px-5 py-3.5 text-white font-mono font-bold">{amount}</td>
                                <td className="px-5 py-3.5 text-slate-400 font-mono">{gateway}</td>
                                <td className="px-5 py-3.5">
                                    <span className={`px-2 py-0.5 rounded-full font-bold text-[10px] bg-${c}-500/10 text-${c}-400 border border-${c}-500/20 capitalize`}>
                                        {status}
                                    </span>
                                </td>
                                <td className="px-5 py-3.5 text-slate-500 font-mono">Today, 09:15 AM</td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </AdminLayout>
    );
}
