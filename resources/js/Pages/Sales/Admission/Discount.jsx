import React from 'react';
import SalesLayout from '@/Layouts/SalesLayout';

export default function Discount() {
    return (
        <SalesLayout activePage="admission-discount" pageTitle="Scholarship / Discount Approval">
            <div className="max-w-xl mx-auto glass-card rounded-xl p-6 space-y-4">
                <h3 className="font-headline font-bold text-white text-base">Apply Fee Discount</h3>
                <div>
                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Student</label>
                    <select className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"><option>Aryan Sharma (EN2024001)</option></select>
                </div>
                <div className="grid grid-cols-2 gap-4">
                    <div>
                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Discount Amount (₹)</label>
                        <input type="number" placeholder="5000" className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"/>
                    </div>
                    <div>
                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Reason / Scholarship</label>
                        <select className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"><option>Merit Scholarship</option><option>Early Bird Discount</option><option>Special Waiver</option></select>
                    </div>
                </div>
                <button className="w-full py-2.5 bg-cyan-600 hover:bg-cyan-500 text-white font-bold text-sm rounded-lg shadow-lg shadow-cyan-500/20 transition-all">Apply Waiver</button>
            </div>
        </SalesLayout>
    );
}
