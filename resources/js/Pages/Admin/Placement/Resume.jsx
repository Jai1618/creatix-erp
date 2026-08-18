import React from 'react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Resume() {
    return (
        <AdminLayout activePage="placement-resume" pageTitle="Student Resumes">
            <div className="flex items-center justify-between mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Student Resume Repository</h2>
                    <p className="text-slate-400 text-sm mt-1">Review and approve student resumes for placement drives</p>
                </div>
            </div>

            <div className="glass-card rounded-xl overflow-hidden">
                <div className="px-5 py-4 border-b border-white/10 bg-[#1A1A2E]/50">
                    <h4 className="font-headline font-bold text-white text-sm">Resumes Queue</h4>
                </div>
                <table className="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr className="bg-[#1A1A2E]/30 border-b border-white/5">
                            {['Student', 'Course', 'Resume File', 'Status', 'Actions'].map((h, i) => (
                                <th key={i} className="px-5 py-3 font-bold uppercase tracking-wider text-slate-400">{h}</th>
                            ))}
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-white/5">
                        {[
                            ['Arjun Kapoor', 'Data Science Pro', 'Arjun_Resume_v2.pdf', 'approved', 'emerald'],
                            ['Priya Sharma', 'Full Stack Dev', 'Priya_Dev_Resume.pdf', 'pending', 'amber'],
                            ['Rahul Menon', 'Data Science Pro', 'Rahul_Menon.pdf', 'rejected', 'red'],
                        ].map(([name, course, file, status, c], idx) => (
                            <tr key={idx} className="hover:bg-white/3">
                                <td className="px-5 py-3.5 font-bold text-white">{name}</td>
                                <td className="px-5 py-3.5 text-slate-400">{course}</td>
                                <td className="px-5 py-3.5 text-slate-300 font-mono flex items-center gap-1.5">
                                    <span className="material-symbols-outlined text-[16px] text-slate-400">description</span>{file}
                                </td>
                                <td className="px-5 py-3.5">
                                    <span className={`px-2 py-0.5 rounded-full font-bold text-[10px] bg-${c}-500/10 text-${c}-400 border border-${c}-500/20 capitalize`}>
                                        {status}
                                    </span>
                                </td>
                                <td className="px-5 py-3.5">
                                    <div className="flex gap-2">
                                        <button className="text-xs text-emerald-400 hover:underline">Approve</button>
                                        <button className="text-xs text-red-400 hover:underline">Reject</button>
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
