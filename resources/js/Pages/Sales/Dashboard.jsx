import React from 'react';
import SalesLayout from '@/Layouts/SalesLayout';
import { Link } from '@inertiajs/react';

export default function Dashboard() {
    return (
        <SalesLayout activePage="dashboard" pageTitle="Sales Dashboard">
            <div className="max-w-7xl mx-auto space-y-6">
                <div className="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                    <div>
                        <h1 className="font-headline font-bold text-2xl md:text-3xl text-white">Sales & Admissions Overview</h1>
                        <p className="text-slate-400 text-sm mt-0.5">Welcome back, Sales Team! Real-time conversion metrics</p>
                    </div>
                    <Link href="/sales/leads/new" className="flex items-center gap-2 px-4 py-2 bg-violet-600 hover:bg-violet-500 text-white font-bold text-sm rounded-lg shadow-lg shadow-violet-500/20 transition-all">
                        <span className="material-symbols-outlined text-[16px]">add</span> Add New Lead
                    </Link>
                </div>

                {/* KPI Cards */}
                <div className="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    {[
                        { label: 'Total Leads', val: '142', icon: 'hub', color: 'violet', sub: '+12 this week' },
                        { label: 'New Admissions', val: '38', icon: 'person_add', color: 'cyan', sub: 'Jul 2026 Target: 45' },
                        { label: 'Conversion Rate', val: '26.7%', icon: 'analytics', color: 'emerald', sub: '+3.2% vs last month' },
                        { label: 'Revenue Generated', val: '₹5.70L', icon: 'payments', color: 'orange', sub: 'Collections Jul 2026' },
                    ].map((s, i) => (
                        <div key={i} className="glass-card rounded-xl p-4">
                            <div className="flex items-center justify-between mb-2">
                                <span className="material-symbols-outlined text-xl">{s.icon}</span>
                                <span className="text-[10px] text-slate-500 font-bold">{s.sub}</span>
                            </div>
                            <div className="text-3xl font-headline font-bold text-white">{s.val}</div>
                            <div className="text-xs text-slate-400 mt-1 font-medium">{s.label}</div>
                        </div>
                    ))}
                </div>

                {/* Recent Leads + Admissions Table */}
                <div className="grid grid-cols-1 xl:grid-cols-2 gap-6">
                    <div className="glass-card rounded-xl overflow-hidden">
                        <div className="px-5 py-3.5 border-b border-white/10 bg-[#1A1A2E]/50 flex justify-between items-center">
                            <h3 className="font-headline font-bold text-white text-sm">Recent Active Leads</h3>
                            <Link href="/sales/leads" className="text-xs text-violet-400 font-bold hover:underline">View All</Link>
                        </div>
                        <div className="divide-y divide-white/5 text-xs">
                            {[
                                { name: 'Amit Verma', course: 'Full Stack Web Dev', status: 'Hot Lead', phone: '+91 98111 22334' },
                                { name: 'Sonal Kapoor', course: 'Data Science Pro', status: 'Follow-up', phone: '+91 98222 33445' },
                                { name: 'Rohan Mehta', course: 'Web Development', status: 'Contacted', phone: '+91 98333 44556' },
                            ].map((l, i) => (
                                <div key={i} className="px-5 py-3 flex items-center justify-between hover:bg-white/3">
                                    <div>
                                        <div className="font-bold text-white text-sm">{l.name}</div>
                                        <div className="text-slate-400 text-[11px]">{l.course} · {l.phone}</div>
                                    </div>
                                    <span className="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-violet-500/10 text-violet-400 border border-violet-500/20">{l.status}</span>
                                </div>
                            ))}
                        </div>
                    </div>

                    <div className="glass-card rounded-xl overflow-hidden">
                        <div className="px-5 py-3.5 border-b border-white/10 bg-[#1A1A2E]/50 flex justify-between items-center">
                            <h3 className="font-headline font-bold text-white text-sm">Recent Admissions</h3>
                            <Link href="/sales/admission" className="text-xs text-cyan-400 font-bold hover:underline">View All</Link>
                        </div>
                        <div className="divide-y divide-white/5 text-xs">
                            {[
                                { student: 'Aryan Sharma', course: 'Full Stack Dev', fee: '₹45,000', date: '20 Jul 2026' },
                                { student: 'Priya Patel', course: 'Full Stack Dev', fee: '₹45,000', date: '19 Jul 2026' },
                                { student: 'Rahul Singh', course: 'Data Science Pro', fee: '₹55,000', date: '18 Jul 2026' },
                            ].map((a, i) => (
                                <div key={i} className="px-5 py-3 flex items-center justify-between hover:bg-white/3">
                                    <div>
                                        <div className="font-bold text-white text-sm">{a.student}</div>
                                        <div className="text-slate-400 text-[11px]">{a.course} · {a.date}</div>
                                    </div>
                                    <span className="font-bold text-emerald-400 text-sm">{a.fee}</span>
                                </div>
                            ))}
                        </div>
                    </div>
                </div>
            </div>
        </SalesLayout>
    );
}
