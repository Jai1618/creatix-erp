import React, { useState } from 'react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Discounts() {
    const [isCreateOpen, setIsCreateOpen] = useState(false);

    return (
        <AdminLayout activePage="discounts" pageTitle="Discount & Scholarships">
            <div className="flex items-center justify-between mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Discount &amp; Scholarship Schemes</h2>
                    <p className="text-slate-400 text-sm mt-1">Configure merit-based scholarships and operational fee waivers</p>
                </div>
                <button
                    onClick={() => setIsCreateOpen(true)}
                    className="flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all"
                >
                    <span className="material-symbols-outlined text-[16px]">add</span>Create Discount
                </button>
            </div>

            {/* Discount Schemes List */}
            <div className="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 mb-8">
                {[
                    ['Merit-Based Scholarship', 'Waiver for top-tier academic student profiles', '15% off', 'Active', 'emerald'],
                    ['Early Bird Waiver', 'Offered for registrations received 30 days prior', '10% off', 'Active', 'emerald'],
                    ['Special COVID/Welfare Support', 'Waiver for students from under-served groups', '20% off', 'Active', 'emerald'],
                    ['Staff Dependent Waiver', 'Available to children of institute staff members', '25% off', 'Active', 'emerald'],
                ].map(([title, desc, value, status, c], idx) => (
                    <div key={idx} className="glass-card rounded-xl p-5 hover:border-indigo-500/30 transition-all group flex flex-col justify-between">
                        <div>
                            <div className="flex justify-between items-start mb-3">
                                <h4 className="font-headline font-bold text-white text-sm group-hover:text-indigo-400 transition-colors">{title}</h4>
                                <span className={`px-2 py-0.5 bg-${c}-500/10 text-${c}-400 text-[10px] font-bold rounded-full border border-${c}-500/20 capitalize`}>{status}</span>
                            </div>
                            <p className="text-xs text-slate-500 mb-4 leading-relaxed">{desc}</p>
                        </div>
                        <div className="flex items-center justify-between border-t border-white/5 pt-3">
                            <span className="text-xs text-slate-400">Discount Value:</span>
                            <span className="text-sm font-mono font-bold text-emerald-400">{value}</span>
                        </div>
                    </div>
                ))}
            </div>

            {/* CREATE DISCOUNT MODAL */}
            {isCreateOpen && (
                <div className="fixed inset-0 z-[60] flex items-center justify-center p-4">
                    <div className="modal-backdrop absolute inset-0 bg-black/60" onClick={() => setIsCreateOpen(false)}></div>
                    <div className="relative w-full max-w-md bg-[#16213E] border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
                        <div className="flex items-center justify-between px-6 py-4 border-b border-white/10">
                            <h3 className="font-headline font-bold text-white text-base">Create Discount Scheme</h3>
                            <button onClick={() => setIsCreateOpen(false)} className="text-slate-400 hover:text-white p-1.5 rounded-lg"><span className="material-symbols-outlined">close</span></button>
                        </div>
                        <div className="px-6 py-5 space-y-4">
                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Scheme Name *</label>
                                <input type="text" placeholder="e.g. Merit Scholarship" className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"/>
                            </div>
                            <div className="grid grid-cols-2 gap-4">
                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Discount Value (%) *</label>
                                    <input type="text" placeholder="e.g. 15%" className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"/>
                                </div>
                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Status</label>
                                    <select className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"><option>Active</option><option>Inactive</option></select>
                                </div>
                            </div>
                        </div>
                        <div className="flex justify-between px-6 py-4 border-t border-white/10">
                            <button onClick={() => setIsCreateOpen(false)} className="px-4 py-2 text-sm text-slate-400 hover:text-white rounded-lg">Cancel</button>
                            <button onClick={() => setIsCreateOpen(false)} className="px-5 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Create</button>
                        </div>
                    </div>
                </div>
            )}
        </AdminLayout>
    );
}
