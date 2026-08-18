import React from 'react';
import SalesLayout from '@/Layouts/SalesLayout';

export default function ReportsSales() {
    return (
        <SalesLayout activePage="reports-sales" pageTitle="Sales Performance Report">
            <div className="glass-card rounded-xl p-6">
                <h3 className="font-headline font-bold text-white text-base mb-4">Executive Sales Leaderboard</h3>
                <div className="space-y-3 text-xs">
                    <div className="flex justify-between text-slate-400"><span>Sales Exec A:</span><span className="text-emerald-400 font-bold">15 Admissions (₹2.25L)</span></div>
                    <div className="flex justify-between text-slate-400"><span>Sales Exec B:</span><span className="text-cyan-400 font-bold">12 Admissions (₹1.80L)</span></div>
                    <div className="flex justify-between text-slate-400"><span>Sales Exec C:</span><span className="text-violet-400 font-bold">11 Admissions (₹1.65L)</span></div>
                </div>
            </div>
        </SalesLayout>
    );
}
