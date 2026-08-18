import React from 'react';
import StudentLayout from '@/Layouts/StudentLayout';

export default function Certificates() {
    return (
        <StudentLayout activePage="certificates" pageTitle="Certificates & Credentials">
            <div className="max-w-4xl mx-auto space-y-4">
                {[
                    { title: 'HTML5 & CSS3 Specialist Certification', date: 'Feb 2024', status: 'Issued', credentialId: 'CRT-2024-8891' },
                    { title: 'Full Stack Web Development Diploma', date: 'Expected Nov 2026', status: 'In Progress', credentialId: '-' },
                ].map((c, i) => (
                    <div key={i} className="glass-card rounded-xl p-5 flex items-center justify-between">
                        <div className="flex items-center gap-4">
                            <div className="w-12 h-12 rounded-xl bg-amber-500/20 text-amber-400 flex items-center justify-center">
                                <span className="material-symbols-outlined text-2xl">workspace_premium</span>
                            </div>
                            <div>
                                <h4 className="font-bold text-white text-sm">{c.title}</h4>
                                <p className="text-xs text-slate-500 font-mono mt-0.5">Issue Date: {c.date} · ID: {c.credentialId}</p>
                            </div>
                        </div>
                        {c.status === 'Issued' ? (
                            <button className="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold rounded-lg transition-all flex items-center gap-1.5">
                                <span className="material-symbols-outlined text-[16px]">download</span> Download PDF
                            </button>
                        ) : (
                            <span className="px-3 py-1 rounded-full text-xs font-bold bg-slate-500/10 text-slate-400">{c.status}</span>
                        )}
                    </div>
                ))}
            </div>
        </StudentLayout>
    );
}
