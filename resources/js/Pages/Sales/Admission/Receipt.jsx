import React from 'react';
import SalesLayout from '@/Layouts/SalesLayout';

export default function Receipt() {
    return (
        <SalesLayout activePage="admission-receipt" pageTitle="Receipt Generation">
            <div className="max-w-md mx-auto glass-card rounded-xl p-6 text-center space-y-4">
                <div className="w-12 h-12 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center mx-auto">
                    <span className="material-symbols-outlined text-2xl">receipt</span>
                </div>
                <h3 className="font-headline font-bold text-white text-lg">Generate Fee Receipt</h3>
                <p className="text-slate-400 text-xs">Receipt #REC-2026-0099 ready for download or print</p>
                <div className="p-4 rounded-lg bg-[#1A1A2E] text-left text-xs space-y-1">
                    <div className="flex justify-between text-slate-400"><span>Student:</span><span className="text-white font-bold">Aryan Sharma</span></div>
                    <div className="flex justify-between text-slate-400"><span>Amount:</span><span className="text-emerald-400 font-bold">₹15,000</span></div>
                    <div className="flex justify-between text-slate-400"><span>Date:</span><span className="text-white">25 Jul 2026</span></div>
                </div>
                <button className="w-full py-2.5 bg-cyan-600 hover:bg-cyan-500 text-white font-bold text-sm rounded-lg shadow-lg shadow-cyan-500/20 transition-all">Print & Download Receipt</button>
            </div>
        </SalesLayout>
    );
}
