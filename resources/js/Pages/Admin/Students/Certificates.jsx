import React, { useState } from 'react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Certificates() {
    const [isIssueOpen, setIsIssueOpen] = useState(false);

    return (
        <AdminLayout activePage="certificates" pageTitle="Certificates">
            <div className="flex items-center justify-between mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Student Certificates</h2>
                    <p className="text-slate-400 text-sm mt-1">Issue and verify course completion certificates</p>
                </div>
                <button
                    onClick={() => setIsIssueOpen(true)}
                    className="flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all"
                >
                    <span className="material-symbols-outlined text-[16px]">workspace_premium</span>Issue Certificate
                </button>
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {/* Verify Certificate */}
                <div className="glass-card rounded-xl p-5 h-fit">
                    <h4 className="font-headline font-bold text-white text-sm border-b border-white/10 pb-3 mb-4">Verify Certificate</h4>
                    <div className="space-y-4">
                        <div>
                            <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Certificate ID *</label>
                            <input
                                type="text"
                                placeholder="e.g. CRT-998812"
                                className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-indigo-500/50 placeholder-slate-600"
                            />
                        </div>
                        <button className="w-full py-2.5 bg-indigo-500/10 border border-indigo-500/30 text-indigo-400 text-sm font-bold rounded-lg hover:bg-indigo-500/20 transition-all flex items-center justify-center gap-2">
                            <span className="material-symbols-outlined text-[18px]">verified</span>Verify Details
                        </button>
                    </div>
                </div>

                {/* Issued Certificates Table */}
                <div className="glass-card rounded-xl overflow-hidden lg:col-span-2">
                    <div className="px-5 py-4 border-b border-white/10 bg-[#1A1A2E]/50 flex items-center justify-between">
                        <h4 className="font-headline font-bold text-white text-sm">Issued Certificates</h4>
                    </div>
                    <table className="w-full text-left text-xs">
                        <thead>
                            <tr className="bg-[#1A1A2E]/30 border-b border-white/5">
                                {['Cert ID', 'Student', 'Course', 'Issued On', 'Verification Link', 'Actions'].map((h, i) => (
                                    <th key={i} className="px-5 py-3 font-bold uppercase tracking-wider text-slate-400">{h}</th>
                                ))}
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-white/5">
                            {[
                                ['CRT-998812', 'Ravi Kumar', 'Full Stack Dev', '12 May 2026', 'verify/998812'],
                                ['CRT-998811', 'Sneha Sen', 'Data Science Pro', '10 May 2026', 'verify/998811'],
                            ].map(([id, name, course, date, link], idx) => (
                                <tr key={idx} className="hover:bg-white/3">
                                    <td className="px-5 py-3.5 font-mono text-indigo-400 font-bold">{id}</td>
                                    <td className="px-5 py-3.5 font-bold text-white">{name}</td>
                                    <td className="px-5 py-3.5 text-slate-400">{course}</td>
                                    <td className="px-5 py-3.5 text-slate-500">{date}</td>
                                    <td className="px-5 py-3.5 text-slate-500 font-mono">{link}</td>
                                    <td className="px-5 py-3.5">
                                        <button className="text-xs text-indigo-400 hover:underline font-bold">Download PDF</button>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            </div>

            {/* ISSUE CERTIFICATE MODAL */}
            {isIssueOpen && (
                <div className="fixed inset-0 z-[60] flex items-center justify-center p-4">
                    <div className="modal-backdrop absolute inset-0 bg-black/60" onClick={() => setIsIssueOpen(false)}></div>
                    <div className="relative w-full max-w-md bg-[#16213E] border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
                        <div className="flex items-center justify-between px-6 py-4 border-b border-white/10">
                            <h3 className="font-headline font-bold text-white text-base">Issue Completion Certificate</h3>
                            <button onClick={() => setIsIssueOpen(false)} className="text-slate-400 hover:text-white p-1.5 rounded-lg"><span className="material-symbols-outlined">close</span></button>
                        </div>
                        <div className="px-6 py-5 space-y-4">
                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Select Graduating Student</label>
                                <select className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white"><option>Arjun Kapoor (CX-23001)</option><option>Priya Sharma (CX-23042)</option></select>
                            </div>
                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Course Completion Title</label>
                                <select className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white"><option>Advanced Data Science Professional</option><option>Certified Full Stack Developer</option></select>
                            </div>
                        </div>
                        <div className="flex justify-between px-6 py-4 border-t border-white/10">
                            <button onClick={() => setIsIssueOpen(false)} className="px-4 py-2 text-sm text-slate-400 hover:text-white rounded-lg">Cancel</button>
                            <button onClick={() => setIsIssueOpen(false)} className="px-5 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Issue</button>
                        </div>
                    </div>
                </div>
            )}
        </AdminLayout>
    );
}
