import React from 'react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Revenue() {
    return (
        <AdminLayout activePage="branches" pageTitle="Branch Revenue Analytics">
            <div className="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6">
                <div>
                    <div className="flex items-center gap-2 text-slate-400 text-sm mb-1">
                        <span>Branch Management</span>
                        <span className="material-symbols-outlined text-[14px]">chevron_right</span>
                        <span className="text-indigo-400 font-medium">Main Campus</span>
                    </div>
                    <h1 className="font-headline text-2xl lg:text-3xl font-bold text-white flex items-center gap-3">
                        Revenue Analytics
                        <span className="bg-emerald-500/10 text-emerald-400 text-xs font-label uppercase tracking-wider px-2.5 py-1 rounded-full border border-emerald-500/20 flex items-center gap-1">
                            <span className="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Live
                        </span>
                    </h1>
                </div>
                <div className="flex items-center gap-3">
                    <div className="bg-[#1A1A2E] border border-white/5 rounded-lg p-1 flex">
                        <button className="px-4 py-1.5 text-sm font-medium rounded-md bg-white/5 text-white shadow-sm">Monthly</button>
                        <button className="px-4 py-1.5 text-sm font-medium rounded-md text-slate-400 hover:text-white hover:bg-white/5 transition-colors">Quarterly</button>
                        <button className="px-4 py-1.5 text-sm font-medium rounded-md text-slate-400 hover:text-white hover:bg-white/5 transition-colors">YTD</button>
                    </div>
                    <button className="p-2 border border-white/10 bg-[#1A1A2E] text-slate-300 hover:text-white hover:border-white/20 rounded-lg transition-colors flex items-center justify-center">
                        <span className="material-symbols-outlined text-[20px]">download</span>
                    </button>
                </div>
            </div>

            {/* High-Level KPIs */}
            <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div className="bg-[#1A1A2E]/80 backdrop-blur-sm border border-white/5 rounded-2xl p-6 relative overflow-hidden group">
                    <div className="flex justify-between items-start mb-4">
                        <div className="flex items-center gap-2">
                            <div className="w-8 h-8 rounded-lg bg-indigo-500/10 flex items-center justify-center text-indigo-400">
                                <span className="material-symbols-outlined text-[18px]">account_balance_wallet</span>
                            </div>
                            <h3 className="font-label text-xs uppercase tracking-wider text-slate-400 font-semibold">Total Revenue (YTD)</h3>
                        </div>
                    </div>
                    <div className="flex items-end gap-4">
                        <div className="font-headline text-4xl font-bold text-white tracking-tight">$2.45M</div>
                        <div className="flex items-center gap-1 text-emerald-400 bg-emerald-400/10 px-2 py-0.5 rounded text-sm font-medium mb-1 border border-emerald-400/20">
                            <span className="material-symbols-outlined text-[14px]">trending_up</span> 14.2%
                        </div>
                    </div>
                    <p className="text-xs text-slate-500 mt-2">vs. $2.14M last year same period</p>
                </div>

                <div className="bg-[#1A1A2E]/80 backdrop-blur-sm border border-white/5 rounded-2xl p-6 relative overflow-hidden group">
                    <div className="flex justify-between items-start mb-4">
                        <div className="flex items-center gap-2">
                            <div className="w-8 h-8 rounded-lg bg-purple-500/10 flex items-center justify-center text-purple-400">
                                <span className="material-symbols-outlined text-[18px]">emoji_events</span>
                            </div>
                            <h3 className="font-label text-xs uppercase tracking-wider text-slate-400 font-semibold">Network Rank</h3>
                        </div>
                    </div>
                    <div className="flex items-end gap-4">
                        <div className="font-headline text-4xl font-bold text-white tracking-tight">#1</div>
                        <div className="text-slate-300 font-medium mb-1">of 12 Branches</div>
                    </div>
                    <div className="w-full bg-[#0F0F1A] rounded-full h-1.5 mt-4 overflow-hidden border border-white/5">
                        <div className="bg-gradient-to-r from-indigo-500 to-purple-500 h-1.5 rounded-full" style={{ width: '92%' }}></div>
                    </div>
                    <p className="text-xs text-slate-500 mt-2">Top 8% performance tier</p>
                </div>

                <div className="bg-[#1A1A2E]/80 backdrop-blur-sm border border-white/5 rounded-2xl p-6 relative overflow-hidden group">
                    <div className="flex justify-between items-start mb-4">
                        <div className="flex items-center gap-2">
                            <div className="w-8 h-8 rounded-lg bg-cyan-500/10 flex items-center justify-center text-cyan-400">
                                <span className="material-symbols-outlined text-[18px]">receipt_long</span>
                            </div>
                            <h3 className="font-label text-xs uppercase tracking-wider text-slate-400 font-semibold">Avg Transaction</h3>
                        </div>
                    </div>
                    <div className="flex items-end gap-4">
                        <div className="font-headline text-4xl font-bold text-white tracking-tight">$845</div>
                        <div className="flex items-center gap-1 text-rose-400 bg-rose-400/10 px-2 py-0.5 rounded text-sm font-medium mb-1 border border-rose-400/20">
                            <span className="material-symbols-outlined text-[14px]">trending_down</span> 2.1%
                        </div>
                    </div>
                    <p className="text-xs text-slate-500 mt-2">Slight dip due to Q3 scholarship grants</p>
                </div>
            </div>

            {/* Main Chart Area */}
            <div className="bg-[#1A1A2E]/90 backdrop-blur-md border border-white/5 rounded-2xl p-6 shadow-xl mb-6">
                <div className="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
                    <div>
                        <h3 className="font-headline text-lg font-bold text-white">Monthly Revenue Trend</h3>
                        <p className="text-sm text-slate-400">Main Campus vs. Network Average (2024)</p>
                    </div>
                </div>
                <div className="relative w-full h-[280px] bg-[#0F0F1A]/30 rounded-xl border border-white/5 p-4 flex flex-col justify-end">
                    <svg className="w-full h-full text-indigo-500" viewBox="0 0 100 100" preserveAspectRatio="none">
                        <path d="M0,80 Q20,60 40,65 T80,30 T100,10 L100,100 L0,100 Z" fill="currentColor" fillOpacity="0.1"></path>
                        <path d="M0,80 Q20,60 40,65 T80,30 T100,10" fill="none" stroke="currentColor" strokeWidth="2"></path>
                    </svg>
                </div>
            </div>
        </AdminLayout>
    );
}
