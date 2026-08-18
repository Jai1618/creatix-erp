import React from 'react';
import SalesLayout from '@/Layouts/SalesLayout';

export default function SalesStudentsIndex() {
    return (
        <SalesLayout activePage="students" pageTitle="Enrolled Students">
            <div className="glass-card rounded-xl overflow-hidden">
                <table className="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr className="bg-[#1A1A2E]/50 border-b border-white/5 text-slate-400 font-bold uppercase">
                            <th className="px-5 py-3.5">Student ID</th>
                            <th className="px-5 py-3.5">Name</th>
                            <th className="px-5 py-3.5">Course</th>
                            <th className="px-5 py-3.5">Batch</th>
                            <th className="px-5 py-3.5">Total Fee</th>
                            <th className="px-5 py-3.5">Status</th>
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-white/5">
                        {[
                            { id: 'EN2024001', name: 'Aryan Sharma', course: 'Full Stack Dev', batch: 'FS-Nov23', fee: '₹45,000', status: 'Active' },
                            { id: 'EN2024002', name: 'Priya Patel', course: 'Full Stack Dev', batch: 'FS-Nov23', fee: '₹45,000', status: 'Active' },
                        ].map((s, i) => (
                            <tr key={i} className="hover:bg-white/3">
                                <td className="px-5 py-3.5 font-mono text-emerald-400 font-bold">{s.id}</td>
                                <td className="px-5 py-3.5 font-bold text-white">{s.name}</td>
                                <td className="px-5 py-3.5 text-slate-300">{s.course}</td>
                                <td className="px-5 py-3.5 text-slate-400">{s.batch}</td>
                                <td className="px-5 py-3.5 font-bold text-white">{s.fee}</td>
                                <td className="px-5 py-3.5"><span className="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/10 text-emerald-400">{s.status}</span></td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </SalesLayout>
    );
}
