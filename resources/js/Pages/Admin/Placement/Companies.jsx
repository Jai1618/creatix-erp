import React, { useState } from 'react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Companies() {
    const [isAddOpen, setIsAddOpen] = useState(false);

    return (
        <AdminLayout activePage="companies" pageTitle="Company Records">
            <div className="flex items-center justify-between mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Partner Companies</h2>
                    <p className="text-slate-400 text-sm mt-1">Manage corporate relations and recruitment partners</p>
                </div>
                <button
                    onClick={() => setIsAddOpen(true)}
                    className="flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all"
                >
                    <span className="material-symbols-outlined text-[16px]">business</span>Add Company
                </button>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 mb-8">
                {[
                    ['Tata Consultancy Services (TCS)', 'Mumbai Branch · Tier 1 Recruitment Partner', '12 Students', 'Active'],
                    ['Wipro Technologies', 'Bangalore Corporate · Tier 1 Partner', '8 Students', 'Active'],
                    ['Infosys Limited', 'Pune Development Hub · Tier 2 Partner', '6 Students', 'Active'],
                ].map(([name, desc, placed, status], idx) => (
                    <div key={idx} className="glass-card rounded-xl p-5 hover:border-indigo-500/30 transition-all group flex flex-col justify-between">
                        <div>
                            <div className="flex justify-between items-start mb-3">
                                <h4 className="font-headline font-bold text-white text-sm group-hover:text-indigo-400 transition-colors">{name}</h4>
                                <span className="px-2 py-0.5 bg-emerald-500/10 text-emerald-400 text-[10px] font-bold rounded-full border border-emerald-500/20 capitalize">{status}</span>
                            </div>
                            <p className="text-xs text-slate-500 mb-4 leading-relaxed">{desc}</p>
                        </div>
                        <div className="flex items-center justify-between border-t border-white/5 pt-3 text-xs text-slate-400">
                            <span>Total Recruited:</span>
                            <span className="font-bold text-white">{placed}</span>
                        </div>
                    </div>
                ))}
            </div>

            {/* ADD COMPANY MODAL */}
            {isAddOpen && (
                <div className="fixed inset-0 z-[60] flex items-center justify-center p-4">
                    <div className="modal-backdrop absolute inset-0 bg-black/60" onClick={() => setIsAddOpen(false)}></div>
                    <div className="relative w-full max-w-md bg-[#16213E] border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
                        <div className="flex items-center justify-between px-6 py-4 border-b border-white/10">
                            <h3 className="font-headline font-bold text-white text-base">Add Partner Company</h3>
                            <button onClick={() => setIsAddOpen(false)} className="text-slate-400 hover:text-white p-1.5 rounded-lg"><span className="material-symbols-outlined">close</span></button>
                        </div>
                        <div className="px-6 py-5 space-y-4">
                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Company Name *</label>
                                <input type="text" placeholder="e.g. TCS" className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"/>
                            </div>
                        </div>
                        <div className="flex justify-between px-6 py-4 border-t border-white/10">
                            <button onClick={() => setIsAddOpen(false)} className="px-4 py-2 text-sm text-slate-400 hover:text-white rounded-lg">Cancel</button>
                            <button onClick={() => setIsAddOpen(false)} className="px-5 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Add Partner</button>
                        </div>
                    </div>
                </div>
            )}
        </AdminLayout>
    );
}
