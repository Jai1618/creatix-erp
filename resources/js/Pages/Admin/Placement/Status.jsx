import React from 'react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Status() {
    return (
        <AdminLayout activePage="placement-status" pageTitle="Placement Status">
            <div className="flex items-center justify-between mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Placement Outcomes Status</h2>
                    <p className="text-slate-400 text-sm mt-1">Track final corporate placement results and student selections</p>
                </div>
            </div>

            {/* Stats */}
            <div className="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                {[
                    ['Placed Students', '42 Students', 'check_circle', 'emerald'],
                    ['Pending Offers', '12 Cases', 'schedule', 'amber'],
                    ['Average Package', '₹6.2 LPA', 'monetization_on', 'cyan'],
                    ['Highest Offer', '₹12.0 LPA', 'workspace_premium', 'indigo'],
                ].map(([l, v, i, c], idx) => (
                    <div key={idx} className="glass-card rounded-xl p-5 flex items-center gap-4 cursor-default">
                        <div className={`p-2.5 bg-${c}-500/10 rounded-xl`}>
                            <span className={`material-symbols-outlined text-${c}-400 text-[22px]`}>{i}</span>
                        </div>
                        <div>
                            <p className="text-[11px] font-bold uppercase tracking-wider text-slate-400">{l}</p>
                            <h3 className="font-headline text-2xl font-bold text-white">{v}</h3>
                        </div>
                    </div>
                ))}
            </div>

            {/* Placements Table */}
            <div className="glass-card rounded-xl overflow-hidden">
                <div className="px-5 py-4 border-b border-white/10 bg-[#1A1A2E]/50">
                    <h4 className="font-headline font-bold text-white text-sm">Corporate Selections</h4>
                </div>
                <table className="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr className="bg-[#1A1A2E]/30 border-b border-white/5">
                            {['Student Name', 'Placed Company', 'Salary Package (LPA)', 'Designation', 'Status'].map((h, i) => (
                                <th key={i} className="px-5 py-3 font-bold uppercase tracking-wider text-slate-400">{h}</th>
                            ))}
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-white/5">
                        {[
                            ['Ravi Kumar', 'TCS Mumbai', '₹5.4 LPA', 'Associate Developer', 'placed', 'emerald'],
                            ['Sneha Sen', 'Wipro', '₹6.2 LPA', 'Software Engineer', 'placed', 'emerald'],
                            ['Arjun Kapoor', 'Infosys', '₹6.0 LPA', 'System Engineer', 'offered', 'cyan'],
                            ['Rahul Verma', 'Cognizant', '—', 'Pending Technical Round', 'in progress', 'amber'],
                        ].map(([name, comp, lpa, role, status, c], idx) => (
                            <tr key={idx} className="hover:bg-white/3">
                                <td className="px-5 py-3.5 font-bold text-white">{name}</td>
                                <td className="px-5 py-3.5 text-slate-300 font-semibold">{comp}</td>
                                <td className="px-5 py-3.5 text-white font-mono font-bold">{lpa}</td>
                                <td className="px-5 py-3.5 text-slate-400">{role}</td>
                                <td className="px-5 py-3.5">
                                    <span className={`px-2.5 py-1 text-xs font-bold rounded-full bg-${c}-500/10 text-${c}-400 border border-${c}-500/20 capitalize`}>
                                        {status}
                                    </span>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </AdminLayout>
    );
}
