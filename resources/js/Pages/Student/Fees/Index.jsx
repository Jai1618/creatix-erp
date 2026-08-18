import React from 'react';
import StudentLayout from '@/Layouts/StudentLayout';
import { Link } from '@inertiajs/react';

export default function FeesIndex() {
    return (
        <StudentLayout activePage="fees" pageTitle="Fee Status">
            <div className="max-w-4xl mx-auto space-y-6">
                <div className="glass-card rounded-xl p-6 flex items-center justify-between">
                    <div>
                        <h3 className="font-headline font-bold text-white text-lg">Total Course Fee: ₹45,000</h3>
                        <p className="text-slate-400 text-xs mt-1">Paid: ₹30,000 · Remaining: ₹15,000</p>
                    </div>
                    <Link href="/student/fees/pay" className="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-sm rounded-lg shadow-lg shadow-indigo-500/20 transition-all">Pay Next Installment</Link>
                </div>
            </div>
        </StudentLayout>
    );
}
