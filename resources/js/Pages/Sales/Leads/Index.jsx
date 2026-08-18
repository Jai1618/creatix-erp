import React from 'react';
import SalesLayout from '@/Layouts/SalesLayout';
import { Link } from '@inertiajs/react';

const leads = [
    { id: 'LD-1001', name: 'Amit Verma', phone: '+91 98111 22334', course: 'Full Stack Web Dev', source: 'Website', status: 'Hot Lead', assigned: 'Sales Exec A' },
    { id: 'LD-1002', name: 'Sonal Kapoor', phone: '+91 98222 33445', course: 'Data Science Pro', source: 'Instagram Ad', status: 'Follow-up', assigned: 'Sales Exec B' },
    { id: 'LD-1003', name: 'Rohan Mehta', phone: '+91 98333 44556', course: 'Web Development', source: 'Walk-in', status: 'Contacted', assigned: 'Sales Exec A' },
    { id: 'LD-1004', name: 'Kavita Roy', phone: '+91 98444 55667', course: 'Full Stack Web Dev', source: 'Google Search', status: 'Converted', assigned: 'Sales Exec C' },
];

export default function LeadsIndex() {
    return (
        <SalesLayout activePage="leads" pageTitle="Lead Management">
            <div className="flex items-center justify-between mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">All Leads</h2>
                    <p className="text-slate-400 text-sm mt-1">Manage and track student inquiries</p>
                </div>
                <Link href="/sales/leads/new" className="flex items-center gap-2 px-4 py-2 bg-violet-600 hover:bg-violet-500 text-white text-sm font-bold rounded-lg shadow-lg shadow-violet-500/20 transition-all">
                    <span className="material-symbols-outlined text-[16px]">add</span> New Lead
                </Link>
            </div>

            <div className="glass-card rounded-xl overflow-hidden">
                <table className="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr className="bg-[#1A1A2E]/50 border-b border-white/5 text-slate-400 font-bold uppercase">
                            <th className="px-5 py-3.5">Lead ID</th>
                            <th className="px-5 py-3.5">Name</th>
                            <th className="px-5 py-3.5">Phone</th>
                            <th className="px-5 py-3.5">Interested Course</th>
                            <th className="px-5 py-3.5">Source</th>
                            <th className="px-5 py-3.5">Status</th>
                            <th className="px-5 py-3.5">Action</th>
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-white/5">
                        {leads.map((l, i) => (
                            <tr key={i} className="hover:bg-white/3">
                                <td className="px-5 py-3.5 font-mono text-violet-400 font-bold">{l.id}</td>
                                <td className="px-5 py-3.5 font-bold text-white">{l.name}</td>
                                <td className="px-5 py-3.5 text-slate-400 font-mono">{l.phone}</td>
                                <td className="px-5 py-3.5 text-slate-300">{l.course}</td>
                                <td className="px-5 py-3.5 text-slate-500">{l.source}</td>
                                <td className="px-5 py-3.5">
                                    <span className={`px-2 py-0.5 rounded-full text-[10px] font-bold ${l.status === 'Converted' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : 'bg-violet-500/10 text-violet-400 border border-violet-500/20'}`}>{l.status}</span>
                                </td>
                                <td className="px-5 py-3.5">
                                    <Link href="/sales/leads/notes" className="text-violet-400 font-bold hover:underline">Notes</Link>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </SalesLayout>
    );
}
