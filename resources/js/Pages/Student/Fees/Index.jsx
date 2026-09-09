import React from 'react';
import StudentLayout from '@/Layouts/StudentLayout';
import { Link } from '@inertiajs/react';

const installments = [
    { number: 'Installment #1', amount: '₹15,000', dueDate: '15 Nov 2023', paidDate: '15 Nov 2023', status: 'Paid', receiptId: 'REC-2023-001', mode: 'UPI / Online' },
    { number: 'Installment #2', amount: '₹15,000', dueDate: '10 Apr 2024', paidDate: '10 Apr 2024', status: 'Paid', receiptId: 'REC-2024-042', mode: 'Credit Card' },
    { number: 'Installment #3', amount: '₹15,000', dueDate: '15 Aug 2026', paidDate: '-', status: 'Due Now', receiptId: '-', mode: '-' },
];

export default function FeesIndex() {
    return (
        <StudentLayout activePage="fees" pageTitle="Fee Management & Installments">
            <div className="space-y-8 pb-8 max-w-6xl mx-auto w-full">
                {/* Header */}
                <div className="p-6 sm:p-7 rounded-2xl bg-gradient-to-r from-[#0F172A] via-[#1E293B] to-[#0F172A] border border-slate-700/80 shadow-lg flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div>
                        <div className="flex items-center gap-2 mb-1.5">
                            <span className="text-cyan-400 text-xs font-bold uppercase tracking-wider font-mono">ACCOUNTS & DUES</span>
                            <span className="text-slate-600 text-xs">•</span>
                            <span className="text-amber-400 text-xs font-semibold">Installment #3 Pending</span>
                        </div>
                        <h2 className="text-2xl sm:text-3xl font-headline font-black text-white tracking-tight">Tuition & Fee Portal</h2>
                        <p className="text-slate-300 text-xs sm:text-sm mt-1">Full Stack Web Development & AI · 3 Installment Academic Plan.</p>
                    </div>

                    <div className="flex flex-wrap items-center gap-3 shrink-0">
                        <Link 
                            href="/student/fees/pay" 
                            className="flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white text-xs font-bold shadow-lg shadow-emerald-600/30 transition-all"
                        >
                            <span className="material-symbols-outlined text-[18px]">credit_card</span>
                            Pay ₹15,000 Online
                        </Link>
                        <Link 
                            href="/student/fees/history" 
                            className="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 hover:text-white border border-slate-700 text-xs font-bold transition-all"
                        >
                            <span className="material-symbols-outlined text-[18px]">history</span>
                            Receipts History
                        </Link>
                    </div>
                </div>

                {/* 3 Fee Summary Cards */}
                <div className="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div className="p-6 rounded-2xl bg-[#0F172A] border border-slate-700/80 shadow-lg">
                        <div className="flex justify-between items-center mb-3">
                            <span className="text-xs font-bold uppercase text-slate-400">Total Program Fee</span>
                            <span className="material-symbols-outlined text-indigo-400 bg-indigo-500/15 border border-indigo-500/30 p-1.5 rounded-xl text-[20px]">account_balance</span>
                        </div>
                        <div className="text-3xl font-headline font-bold text-white">₹45,000</div>
                        <p className="text-xs text-slate-400 mt-2">Comprehensive 3-term tuition</p>
                    </div>

                    <div className="p-6 rounded-2xl bg-[#0F172A] border border-slate-700/80 shadow-lg">
                        <div className="flex justify-between items-center mb-3">
                            <span className="text-xs font-bold uppercase text-slate-400">Total Paid Amount</span>
                            <span className="material-symbols-outlined text-emerald-400 bg-emerald-500/15 border border-emerald-500/30 p-1.5 rounded-xl text-[20px]">check_circle</span>
                        </div>
                        <div className="text-3xl font-headline font-bold text-emerald-400">₹30,000</div>
                        <p className="text-xs text-emerald-400/80 mt-2 font-semibold">2 of 3 Installments Cleared (67%)</p>
                    </div>

                    <div className="p-6 rounded-2xl bg-[#0F172A] border border-slate-700/80 shadow-lg">
                        <div className="flex justify-between items-center mb-3">
                            <span className="text-xs font-bold uppercase text-slate-400">Outstanding Balance</span>
                            <span className="material-symbols-outlined text-amber-400 bg-amber-500/15 border border-amber-500/30 p-1.5 rounded-xl text-[20px]">pending</span>
                        </div>
                        <div className="text-3xl font-headline font-bold text-amber-400">₹15,000</div>
                        <p className="text-xs text-amber-300 mt-2 font-semibold">Final Term Dues</p>
                    </div>
                </div>

                {/* Installment Plan Breakdown Table */}
                <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl overflow-hidden shadow-lg">
                    <div className="px-6 py-4 border-b border-slate-800 flex justify-between items-center bg-slate-900/50">
                        <div className="flex items-center gap-2">
                            <span className="material-symbols-outlined text-indigo-400">receipt_long</span>
                            <h3 className="font-headline font-bold text-white text-base">Installment Schedule & Status</h3>
                        </div>
                        <span className="text-xs text-slate-400 font-mono">3-Stage Milestone</span>
                    </div>

                    <div className="overflow-x-auto">
                        <table className="w-full text-left text-xs sm:text-sm border-collapse min-w-[650px]">
                            <thead>
                                <tr className="bg-slate-900/80 border-b border-slate-800 text-slate-400 font-bold uppercase tracking-wider text-[11px]">
                                    <th className="px-6 py-4">Installment</th>
                                    <th className="px-6 py-4">Amount</th>
                                    <th className="px-6 py-4">Due Date</th>
                                    <th className="px-6 py-4">Payment Date</th>
                                    <th className="px-6 py-4">Receipt Ref</th>
                                    <th className="px-6 py-4 text-right">Status / Action</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-800/80">
                                {installments.map((inst, i) => (
                                    <tr key={i} className="hover:bg-slate-800/40 transition-colors">
                                        <td className="px-6 py-4 font-bold text-white">
                                            {inst.number}
                                        </td>
                                        <td className="px-6 py-4 font-headline font-bold text-white text-base">
                                            {inst.amount}
                                        </td>
                                        <td className="px-6 py-4 font-mono text-slate-300">
                                            {inst.dueDate}
                                        </td>
                                        <td className="px-6 py-4 font-mono text-slate-300">
                                            {inst.paidDate}
                                        </td>
                                        <td className="px-6 py-4 font-mono text-indigo-400 font-bold">
                                            {inst.receiptId}
                                        </td>
                                        <td className="px-6 py-4 text-right">
                                            {inst.status === 'Paid' ? (
                                                <span className="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/30">
                                                    <span className="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                                    Cleared
                                                </span>
                                            ) : (
                                                <Link 
                                                    href="/student/fees/pay"
                                                    className="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs shadow-md shadow-emerald-600/30 transition-all"
                                                >
                                                    <span className="material-symbols-outlined text-[15px]">payment</span>
                                                    Pay Now
                                                </Link>
                                            )}
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </div>

                {/* Important Bank & Policy Notice */}
                <div className="p-5 rounded-2xl bg-cyan-950/30 border border-cyan-500/30 text-cyan-200 text-xs sm:text-sm flex items-start gap-3.5 shadow-md">
                    <span className="material-symbols-outlined text-cyan-400 text-[22px] shrink-0 mt-0.5">shield</span>
                    <div>
                        <span className="font-bold text-white block text-sm">Official Billing & GST Invoices</span>
                        <p className="text-slate-300 text-xs mt-0.5 leading-relaxed">
                            All online payments are 100% secure with instant automated GST invoice generation. For company sponsorships or scholarship discounts, please contact the Accounts Department at accounts@creatix.edu.
                        </p>
                    </div>
                </div>
            </div>
        </StudentLayout>
    );
}
