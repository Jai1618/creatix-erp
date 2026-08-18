import React, { useState } from 'react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Fees({ invoices = [], stats = {}, payments = [] }) {
    const [isCollectOpen, setIsCollectOpen] = useState(false);
    const [receiptRef, setReceiptRef] = useState(null);

    const recentTx = [
        ['CX-88219', 'Amit Sharma', 'Full Stack Dev', '₹15,000', 'Cash', 'Today, 10:30', 'paid'],
        ['CX-88218', 'Priya Mehta', 'Python', '₹8,500', 'UPI', 'Today, 09:15', 'paid'],
        ['CX-88217', 'Arjun Kapoor', 'Data Science', '₹12,000', 'Online', 'Yesterday', 'paid'],
        ['CX-88216', 'Sneha Gupta', 'UI/UX', '₹6,500', 'Cash', 'Yesterday', 'partial'],
        ['CX-88215', 'Rahul Verma', 'Full Stack Dev', '₹15,000', 'UPI', '22 Jul', 'pending'],
    ];

    return (
        <AdminLayout activePage="fees" pageTitle="Fee Collection">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Fee Collection</h2>
                    <p className="text-slate-400 text-sm mt-1">Collect fees and manage payment records</p>
                </div>
                <div className="flex gap-3">
                    <button
                        onClick={() => setIsCollectOpen(true)}
                        className="flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all"
                    >
                        <span className="material-symbols-outlined text-[16px]">payments</span>Collect Fee
                    </button>
                    <button className="flex items-center gap-2 px-4 py-2 bg-[#1A1A2E] border border-white/10 text-slate-300 text-sm font-semibold rounded-lg hover:bg-white/5 transition-all">
                        <span className="material-symbols-outlined text-[16px]">download</span>Export
                    </button>
                </div>
            </div>

            {/* Stats */}
            <div className="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                {[
                    ['Today Collected', '₹48,500', 'today', 'emerald'],
                    ['Monthly Revenue', '₹4.82L', 'account_balance', 'indigo'],
                    ['Pending Dues', '₹1.23L', 'pending_actions', 'amber'],
                    ['Overdue', '24', 'warning', 'red']
                ].map(([l, v, i, c], idx) => (
                    <div key={idx} className="glass-card rounded-xl p-5">
                        <div className="flex items-center justify-between">
                            <div>
                                <p className="text-[11px] font-bold uppercase tracking-wider text-slate-400">{l}</p>
                                <h3 className="font-headline text-2xl font-bold text-white mt-1.5">{v}</h3>
                            </div>
                            <div className={`p-2.5 bg-${c}-500/10 rounded-xl`}>
                                <span className={`material-symbols-outlined text-${c}-400 text-[22px]`}>{i}</span>
                            </div>
                        </div>
                    </div>
                ))}
            </div>

            {/* Recent Payments Table */}
            <div className="glass-card rounded-xl overflow-hidden">
                <div className="px-5 py-4 border-b border-white/10 bg-[#1A1A2E]/50 flex flex-wrap gap-3">
                    <h4 className="font-headline font-bold text-white flex-1">Recent Transactions</h4>
                    <div className="relative">
                        <span className="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[16px]">search</span>
                        <input type="text" placeholder="Search..." className="bg-[#1A1A2E] border border-white/10 rounded-lg pl-9 pr-3 py-2 text-sm text-white placeholder-slate-600 focus:ring-1 focus:ring-indigo-500/50" />
                    </div>
                    <select className="bg-[#1A1A2E] border border-white/10 text-sm text-slate-300 rounded-lg px-3 py-2">
                        <option>All Methods</option>
                        <option>Cash</option>
                        <option>Online</option>
                        <option>UPI</option>
                    </select>
                    <input type="date" className="bg-[#1A1A2E] border border-white/10 text-sm text-slate-300 rounded-lg px-3 py-2" />
                </div>
                <table className="w-full text-left">
                    <thead>
                        <tr className="bg-[#1A1A2E]/30 border-b border-white/5">
                            {['Receipt #', 'Student', 'Course', 'Amount', 'Method', 'Date', 'Status', 'Actions'].map((h, idx) => (
                                <th key={idx} className={`px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider text-slate-400 ${h === 'Actions' ? 'text-right' : ''}`}>
                                    {h}
                                </th>
                            ))}
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-white/5">
                        {recentTx.map(([ref, name, course, amount, method, date, status], idx) => {
                            const sc = status === 'paid' ? 'emerald' : status === 'partial' ? 'amber' : 'red';
                            return (
                                <tr key={idx} className="hover:bg-white/3 transition-colors">
                                    <td className="px-5 py-4 font-mono text-xs text-indigo-400">{ref}</td>
                                    <td className="px-5 py-4">
                                        <div className="flex items-center gap-2">
                                            <div className="w-7 h-7 rounded-full bg-indigo-500/20 flex items-center justify-center text-xs font-bold text-indigo-400">
                                                {name.charAt(0).toUpperCase()}
                                            </div>
                                            <span className="text-sm font-bold text-white">{name}</span>
                                        </div>
                                    </td>
                                    <td className="px-5 py-4 text-sm text-slate-400">{course}</td>
                                    <td className="px-5 py-4 text-sm font-bold text-white">{amount}</td>
                                    <td className="px-5 py-4">
                                        <span className="px-2 py-0.5 bg-[#1A1A2E] text-xs text-slate-400 rounded font-medium">{method}</span>
                                    </td>
                                    <td className="px-5 py-4 text-xs text-slate-500">{date}</td>
                                    <td className="px-5 py-4">
                                        <span className={`px-2.5 py-1 text-xs font-bold rounded-full bg-${sc}-500/10 text-${sc}-400 border border-${sc}-500/20 capitalize`}>
                                            {status}
                                        </span>
                                    </td>
                                    <td className="px-5 py-4 text-right">
                                        <div className="flex items-center justify-end gap-1">
                                            <button onClick={() => setReceiptRef(ref)} className="p-1.5 text-slate-400 hover:text-white hover:bg-white/5 rounded-lg transition-all" title="View Receipt">
                                                <span className="material-symbols-outlined text-[16px]">receipt_long</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            );
                        })}
                    </tbody>
                </table>
            </div>

            {/* COLLECT FEE MODAL */}
            {isCollectOpen && (
                <div className="fixed inset-0 z-[60] flex items-center justify-center p-4">
                    <div className="modal-backdrop absolute inset-0" onClick={() => setIsCollectOpen(false)}></div>
                    <div className="relative w-full max-w-lg bg-[#16213E] border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
                        <div className="flex items-center justify-between px-6 py-4 border-b border-white/10">
                            <div className="flex items-center gap-3">
                                <div className="w-9 h-9 bg-emerald-500/10 rounded-lg flex items-center justify-center">
                                    <span className="material-symbols-outlined text-emerald-400 text-[20px]">payments</span>
                                </div>
                                <div>
                                    <h3 className="font-headline font-bold text-white text-base">Collect Fee Payment</h3>
                                    <p className="text-xs text-slate-500">Record a new fee payment</p>
                                </div>
                            </div>
                            <button onClick={() => setIsCollectOpen(false)} className="text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-white/5 transition-all">
                                <span className="material-symbols-outlined">close</span>
                            </button>
                        </div>
                        <div className="px-6 py-5 space-y-4">
                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Student *</label>
                                <div className="relative">
                                    <span className="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[16px]">search</span>
                                    <input type="text" placeholder="Search student by name or ID..." className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg pl-9 pr-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-indigo-500/50 transition-all placeholder-slate-600"/>
                                </div>
                            </div>
                            <div className="grid grid-cols-2 gap-4">
                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Fee Type *</label>
                                    <select className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-indigo-500/50 transition-all">
                                        <option>Tuition Fee</option>
                                        <option>Exam Fee</option>
                                        <option>Lab Fee</option>
                                        <option>Certificate Fee</option>
                                    </select>
                                </div>
                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Amount (₹) *</label>
                                    <input type="number" placeholder="15000" className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-indigo-500/50 transition-all placeholder-slate-600"/>
                                </div>
                            </div>
                            <div className="grid grid-cols-2 gap-4">
                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Payment Method *</label>
                                    <select className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-indigo-500/50 transition-all">
                                        <option>Cash</option>
                                        <option>UPI</option>
                                        <option>Online Transfer</option>
                                        <option>Cheque</option>
                                        <option>Card</option>
                                    </select>
                                </div>
                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Payment Date</label>
                                    <input type="date" className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-indigo-500/50 transition-all"/>
                                </div>
                            </div>
                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Transaction / Reference #</label>
                                <input type="text" placeholder="UTR / transaction ID" className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-indigo-500/50 transition-all placeholder-slate-600"/>
                            </div>
                            <div className="p-3 bg-emerald-500/5 border border-emerald-500/20 rounded-xl">
                                <div className="flex justify-between text-sm"><span className="text-slate-400">Total Due:</span><span className="font-bold text-white">₹15,000</span></div>
                                <div className="flex justify-between text-sm mt-1"><span className="text-slate-400">Paying Now:</span><span className="font-bold text-emerald-400">₹15,000</span></div>
                                <div className="flex justify-between text-sm mt-1"><span className="text-slate-400">Balance:</span><span className="font-bold text-emerald-400">₹0</span></div>
                            </div>
                        </div>
                        <div className="flex justify-between px-6 py-4 border-t border-white/10">
                            <button onClick={() => setIsCollectOpen(false)} className="px-4 py-2 text-sm font-semibold text-slate-400 hover:text-white hover:bg-white/5 rounded-lg transition-all">Cancel</button>
                            <button onClick={() => setIsCollectOpen(false)} className="px-5 py-2 bg-emerald-500 text-white text-sm font-bold rounded-lg hover:bg-emerald-600 shadow-lg shadow-emerald-500/20 transition-all flex items-center gap-2">
                                <span className="material-symbols-outlined text-[16px]">check_circle</span>Collect &amp; Receipt
                            </button>
                        </div>
                    </div>
                </div>
            )}

            {/* VIEW RECEIPT MODAL */}
            {receiptRef && (
                <div className="fixed inset-0 z-[60] flex items-center justify-center p-4">
                    <div className="modal-backdrop absolute inset-0" onClick={() => setReceiptRef(null)}></div>
                    <div className="relative w-full max-w-md bg-[#16213E] border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
                        <div className="flex items-center justify-between px-6 py-4 border-b border-white/10">
                            <h3 className="font-headline font-bold text-white">Receipt – <span>{receiptRef}</span></h3>
                            <button onClick={() => setReceiptRef(null)} className="text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-white/5 transition-all">
                                <span className="material-symbols-outlined">close</span>
                            </button>
                        </div>
                        <div className="p-6">
                            <div className="text-center mb-5">
                                <div className="w-14 h-14 bg-indigo-500/10 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <span className="material-symbols-outlined text-indigo-400 text-3xl">receipt_long</span>
                                </div>
                                <h4 className="font-headline font-bold text-white text-lg">Creatix Institute ERP</h4>
                                <p className="text-xs text-slate-500">Official Fee Receipt</p>
                            </div>
                            <div className="space-y-2 bg-[#1A1A2E] rounded-xl p-4 border border-white/5">
                                {[
                                    ['Receipt #', receiptRef],
                                    ['Student', 'Amit Sharma'],
                                    ['Course', 'Full Stack Dev'],
                                    ['Amount', '₹15,000'],
                                    ['Method', 'Cash'],
                                    ['Date', '19 Jul 2024'],
                                    ['Status', 'PAID']
                                ].map(([l, v], idx) => (
                                    <div key={idx} className="flex justify-between py-1.5 border-b border-white/5 last:border-0 last:pb-0">
                                        <span className="text-xs text-slate-400">{l}</span>
                                        <span className="text-xs font-bold text-white">{v}</span>
                                    </div>
                                ))}
                            </div>
                            <div className="flex gap-3 mt-4">
                                <button className="flex-1 py-2.5 bg-[#1A1A2E] border border-white/10 text-slate-300 text-sm font-semibold rounded-lg hover:bg-white/5 transition-all flex items-center justify-center gap-2">
                                    <span className="material-symbols-outlined text-[16px]">print</span>Print
                                </button>
                                <button className="flex-1 py-2.5 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500 transition-all flex items-center justify-center gap-2">
                                    <span className="material-symbols-outlined text-[16px]">download</span>Download PDF
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            )}
        </AdminLayout>
    );
}
