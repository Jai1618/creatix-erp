import React from 'react';
import SalesLayout from '@/Layouts/SalesLayout';

export default function ReportsIndex() {
    return (
        <SalesLayout activePage="reports" pageTitle="Sales Reports & Analytics">
            <div className="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div className="glass-card rounded-xl p-5"><h4 className="font-bold text-white text-sm">Lead Conversion</h4><div className="text-2xl font-bold text-orange-400 mt-2">26.7%</div></div>
                <div className="glass-card rounded-xl p-5"><h4 className="font-bold text-white text-sm">Monthly Admission Goal</h4><div className="text-2xl font-bold text-cyan-400 mt-2">84.4%</div></div>
                <div className="glass-card rounded-xl p-5"><h4 className="font-bold text-white text-sm">Revenue Realized</h4><div className="text-2xl font-bold text-emerald-400 mt-2">₹5.70 Lakhs</div></div>
            </div>
        </SalesLayout>
    );
}
