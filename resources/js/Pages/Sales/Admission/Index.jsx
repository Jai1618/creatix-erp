import React from 'react';
import SalesLayout from '@/Layouts/SalesLayout';
import { Link } from '@inertiajs/react';

export default function AdmissionIndex() {
    return (
        <SalesLayout activePage="admission" pageTitle="Admissions Overview">
            <div className="flex items-center justify-between mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Admissions Console</h2>
                    <p className="text-slate-400 text-sm mt-1">Manage new student registrations and fee receipts</p>
                </div>
                <Link href="/sales/admission/register" className="flex items-center gap-2 px-4 py-2 bg-cyan-600 hover:bg-cyan-500 text-white text-sm font-bold rounded-lg shadow-lg shadow-cyan-500/20 transition-all">
                    <span className="material-symbols-outlined text-[16px]">person_add</span> Register New Student
                </Link>
            </div>
            <div className="grid grid-cols-3 gap-4 mb-6">
                <div className="glass-card rounded-xl p-5"><div className="text-3xl font-bold text-white">38</div><div className="text-xs text-slate-400 mt-1">This Month Admissions</div></div>
                <div className="glass-card rounded-xl p-5"><div className="text-3xl font-bold text-emerald-400">₹5.70L</div><div className="text-xs text-slate-400 mt-1">Fees Collected</div></div>
                <div className="glass-card rounded-xl p-5"><div className="text-3xl font-bold text-cyan-400">12</div><div className="text-xs text-slate-400 mt-1">Pending Documents</div></div>
            </div>
        </SalesLayout>
    );
}
