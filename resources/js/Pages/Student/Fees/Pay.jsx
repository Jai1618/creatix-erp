import React from 'react';
import StudentLayout from '@/Layouts/StudentLayout';

export default function Pay() {
    return (
        <StudentLayout activePage="fees.pay" pageTitle="Pay Fees Online">
            <div className="max-w-md mx-auto glass-card rounded-xl p-6 space-y-4">
                <h3 className="font-headline font-bold text-white text-base">Pay Installment #3</h3>
                <div className="p-4 rounded-lg bg-[#1A1A2E] border border-white/10 flex justify-between items-center text-sm">
                    <span className="text-slate-400 font-medium">Amount Due:</span>
                    <span className="text-xl font-bold text-white">₹15,000</span>
                </div>
                <div>
                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Payment Method</label>
                    <select className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"><option>UPI (Google Pay / PhonePe / Paytm)</option><option>Credit / Debit Card</option><option>Net Banking</option></select>
                </div>
                <button className="w-full py-3 bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-sm rounded-lg shadow-lg shadow-emerald-500/20 transition-all">Proceed to Gateway ₹15,000</button>
            </div>
        </StudentLayout>
    );
}
