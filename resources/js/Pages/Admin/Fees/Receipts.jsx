import React from 'react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Receipts() {
    return (
        <AdminLayout activePage="receipts" pageTitle="Receipts & Invoices">
            <div className="flex items-center justify-between mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Receipts &amp; Invoices History</h2>
                    <p className="text-slate-400 text-sm mt-1">Access, download, and email billing receipts for students</p>
                </div>
            </div>

            <div className="glass-card rounded-xl overflow-hidden">
                <div className="px-5 py-4 border-b border-white/10 bg-[#1A1A2E]/50 flex items-center justify-between">
                    <h4 className="font-headline font-bold text-white text-sm">Issued Invoices &amp; Payments Log</h4>
                </div>
                <table className="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr className="bg-[#1A1A2E]/30 border-b border-white/5">
                            {['Receipt #', 'Student Name', 'Course', 'Paid Amount', 'Mode', 'Issued On', 'Action'].map((h, i) => (
                                <th key={i} className="px-5 py-3 font-bold uppercase tracking-wider text-slate-400">{h}</th>
                            ))}
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-white/5">
                        {[
                            ['CX-88219', 'Amit Sharma', 'Full Stack Dev', '₹15,000', 'Cash', 'Today'],
                            ['CX-88218', 'Priya Mehta', 'Python Programming', '₹8,500', 'UPI', 'Today'],
                            ['CX-88217', 'Arjun Kapoor', 'Data Science Pro', '₹12,000', 'Online Transfer', 'Yesterday'],
                            ['CX-88216', 'Sneha Gupta', 'UI/UX Design', '₹6,500', 'Cash', 'Yesterday'],
                        ].map(([ref, name, course, amount, method, date], idx) => (
                            <tr key={idx} className="hover:bg-white/3">
                                <td className="px-5 py-3.5 font-mono text-indigo-400 font-bold">{ref}</td>
                                <td className="px-5 py-3.5 font-bold text-white">{name}</td>
                                <td className="px-5 py-3.5 text-slate-400">{course}</td>
                                <td className="px-5 py-3.5 text-white font-mono font-bold">{amount}</td>
                                <td className="px-5 py-3.5 text-slate-400 font-mono">{method}</td>
                                <td className="px-5 py-3.5 text-slate-500 font-mono">{date}</td>
                                <td className="px-5 py-3.5">
                                    <div className="flex gap-2">
                                        <button className="text-xs text-indigo-400 hover:underline font-bold">Download</button>
                                        <button className="text-xs text-slate-400 hover:text-white font-semibold">Email PDF</button>
                                    </div>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </AdminLayout>
    );
}
