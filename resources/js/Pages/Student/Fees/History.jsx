import React, { useState } from 'react';
import StudentLayout from '@/Layouts/StudentLayout';
import { Link, usePage } from '@inertiajs/react';

const receipts = [
    {
        id: 'REC-2024-042',
        txnId: 'TXN_UPI_9824109841',
        installment: 'Installment #2 of 3',
        date: '10 Apr 2024',
        time: '02:30 PM',
        amount: '₹15,000',
        mode: 'UPI (Google Pay)',
        status: 'Successful',
        bankRef: 'HDFC0000123984',
    },
    {
        id: 'REC-2023-001',
        txnId: 'TXN_CARD_7718293011',
        installment: 'Installment #1 of 3 (Admission)',
        date: '15 Nov 2023',
        time: '11:15 AM',
        amount: '₹15,000',
        mode: 'Debit Card (HDFC)',
        status: 'Successful',
        bankRef: 'HDFC0000004122',
    },
];

export default function History() {
    const { auth } = usePage().props;
    const userName = auth?.user?.name || 'Rahul Sharma';

    const [selectedReceipt, setSelectedReceipt] = useState(null);

    return (
        <StudentLayout activePage="fees.history" pageTitle="Payment History & Receipts">
            <div className="space-y-8 pb-8 max-w-6xl mx-auto w-full">
                {/* Header */}
                <div className="p-6 sm:p-7 rounded-2xl bg-gradient-to-r from-[#0F172A] via-[#1E293B] to-[#0F172A] border border-slate-700/80 shadow-lg flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div>
                        <div className="flex items-center gap-2 mb-1.5">
                            <span className="text-indigo-400 text-xs font-bold uppercase tracking-wider font-mono">FINANCIAL STATEMENTS</span>
                            <span className="text-slate-600 text-xs">•</span>
                            <span className="text-emerald-400 text-xs font-semibold">2 Completed Receipts</span>
                        </div>
                        <h2 className="text-2xl sm:text-3xl font-headline font-black text-white tracking-tight">Payment Receipts & Tax Invoices</h2>
                        <p className="text-slate-300 text-xs sm:text-sm mt-1">Download official PDF receipts and verify bank transaction references.</p>
                    </div>

                    <div className="flex items-center gap-3 shrink-0">
                        <Link 
                            href="/student/fees/pay" 
                            className="flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-indigo-600 to-cyan-600 hover:from-indigo-500 hover:to-cyan-500 text-white text-xs font-bold shadow-lg shadow-indigo-600/30 transition-all"
                        >
                            <span className="material-symbols-outlined text-[18px]">payment</span>
                            Pay Pending Dues
                        </Link>
                    </div>
                </div>

                {/* Receipts Table */}
                <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl overflow-hidden shadow-lg">
                    <div className="px-6 py-4 border-b border-slate-800 flex justify-between items-center bg-slate-900/50">
                        <div className="flex items-center gap-2">
                            <span className="material-symbols-outlined text-indigo-400">history</span>
                            <h3 className="font-headline font-bold text-white text-base">Completed Transactions Log</h3>
                        </div>
                        <span className="text-xs text-slate-400 font-mono">Total Paid: ₹30,000</span>
                    </div>

                    <div className="overflow-x-auto">
                        <table className="w-full text-left text-xs sm:text-sm border-collapse min-w-[750px]">
                            <thead>
                                <tr className="bg-slate-900/80 border-b border-slate-800 text-slate-400 font-bold uppercase tracking-wider text-[11px]">
                                    <th className="px-6 py-4">Receipt No</th>
                                    <th className="px-6 py-4">Description</th>
                                    <th className="px-6 py-4">Date & Time</th>
                                    <th className="px-6 py-4">Amount</th>
                                    <th className="px-6 py-4">Payment Method</th>
                                    <th className="px-6 py-4 text-right">Invoice Action</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-800/80">
                                {receipts.map((r, i) => (
                                    <tr key={i} className="hover:bg-slate-800/40 transition-colors">
                                        <td className="px-6 py-4">
                                            <div className="font-mono text-indigo-400 font-bold text-sm">{r.id}</div>
                                            <div className="text-[10px] text-slate-500 font-mono">{r.txnId}</div>
                                        </td>
                                        <td className="px-6 py-4 font-semibold text-white">
                                            {r.installment}
                                        </td>
                                        <td className="px-6 py-4 font-mono text-slate-300">
                                            <div>{r.date}</div>
                                            <div className="text-[11px] text-slate-500">{r.time}</div>
                                        </td>
                                        <td className="px-6 py-4 font-headline font-bold text-emerald-400 text-base">
                                            {r.amount}
                                        </td>
                                        <td className="px-6 py-4 text-slate-300">
                                            <div className="flex items-center gap-1.5">
                                                <span className="material-symbols-outlined text-[16px] text-indigo-400">check_circle</span>
                                                <span>{r.mode}</span>
                                            </div>
                                        </td>
                                        <td className="px-6 py-4 text-right">
                                            <button 
                                                onClick={() => setSelectedReceipt(r)}
                                                className="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 hover:text-white border border-slate-700 font-bold text-xs shadow-sm transition-all"
                                            >
                                                <span className="material-symbols-outlined text-[16px] text-indigo-400">receipt</span>
                                                View Receipt
                                            </button>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </div>

                {/* Printable Receipt Modal */}
                {selectedReceipt && (
                    <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-sm animate-in fade-in duration-200">
                        <div className="bg-[#0F172A] border border-slate-700 rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl space-y-6">
                            <div className="flex items-center justify-between pb-3 border-b border-slate-800">
                                <h3 className="font-headline font-bold text-white text-base">Official Payment Receipt</h3>
                                <button onClick={() => setSelectedReceipt(null)} className="text-slate-400 hover:text-white">
                                    <span className="material-symbols-outlined">close</span>
                                </button>
                            </div>

                            {/* Formatted printable receipt */}
                            <div className="p-6 rounded-2xl bg-white text-slate-900 space-y-5 shadow-xl text-xs sm:text-sm font-sans">
                                <div className="flex items-center justify-between border-b border-slate-200 pb-4">
                                    <div>
                                        <h3 className="font-headline font-black text-base sm:text-lg text-indigo-900 leading-tight">CREATIX INSTITUTE OF TECH</h3>
                                        <p className="text-[10px] text-slate-500 font-medium">Center of AI & Full Stack Excellence</p>
                                    </div>
                                    <div className="text-right">
                                        <span className="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 text-[10px] font-bold uppercase">PAID & VERIFIED</span>
                                        <div className="text-[10px] font-mono text-slate-600 mt-1 font-bold">{selectedReceipt.id}</div>
                                    </div>
                                </div>

                                <div className="grid grid-cols-2 gap-4 text-xs">
                                    <div>
                                        <span className="text-slate-500 block text-[10px] uppercase font-bold">Student Name</span>
                                        <span className="font-bold text-slate-900">{userName}</span>
                                    </div>
                                    <div>
                                        <span className="text-slate-500 block text-[10px] uppercase font-bold">Enrollment No</span>
                                        <span className="font-mono font-bold text-slate-900">EN2024001</span>
                                    </div>
                                    <div>
                                        <span className="text-slate-500 block text-[10px] uppercase font-bold">Payment Date</span>
                                        <span className="font-mono text-slate-900">{selectedReceipt.date} ({selectedReceipt.time})</span>
                                    </div>
                                    <div>
                                        <span className="text-slate-500 block text-[10px] uppercase font-bold">Payment Mode</span>
                                        <span className="text-slate-900 font-medium">{selectedReceipt.mode}</span>
                                    </div>
                                </div>

                                <div className="border-t border-b border-slate-200 py-3 space-y-2">
                                    <div className="flex justify-between font-bold text-slate-800">
                                        <span>{selectedReceipt.installment}</span>
                                        <span>{selectedReceipt.amount}</span>
                                    </div>
                                    <div className="flex justify-between text-slate-500 text-[11px]">
                                        <span>Bank Ref / Txn ID:</span>
                                        <span className="font-mono">{selectedReceipt.bankRef}</span>
                                    </div>
                                </div>

                                <div className="flex justify-between items-baseline font-headline font-black text-base text-slate-900 pt-1">
                                    <span>Total Amount Paid:</span>
                                    <span className="text-emerald-700 text-xl">{selectedReceipt.amount}</span>
                                </div>

                                <div className="pt-3 border-t border-slate-200 flex justify-between items-center text-[10px] text-slate-500">
                                    <span>System generated receipt.</span>
                                    <span className="font-serif italic font-bold text-slate-700">Accounts Officer, Creatix</span>
                                </div>
                            </div>

                            <div className="flex items-center justify-end gap-3 pt-2">
                                <button 
                                    onClick={() => window.print()}
                                    className="px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs flex items-center gap-1.5 shadow-md shadow-indigo-600/30 transition-all"
                                >
                                    <span className="material-symbols-outlined text-[16px]">print</span>
                                    Print Receipt
                                </button>
                                <button 
                                    onClick={() => setSelectedReceipt(null)}
                                    className="px-4 py-2.5 rounded-xl bg-slate-800 text-slate-300 hover:text-white font-bold text-xs"
                                >
                                    Close
                                </button>
                            </div>
                        </div>
                    </div>
                )}
            </div>
        </StudentLayout>
    );
}
