import React from 'react';
import SalesLayout from '@/Layouts/SalesLayout';

export default function ReportsLeads() {
    return (
        <SalesLayout activePage="reports-leads" pageTitle="Lead Conversion Report">
            <div className="glass-card rounded-xl p-6">
                <h3 className="font-headline font-bold text-white text-base mb-4">Lead Source Conversion Breakdown</h3>
                <div className="space-y-3 text-xs">
                    <div className="flex justify-between text-slate-400"><span>Website Inquiries:</span><span className="text-emerald-400 font-bold">32% Converted</span></div>
                    <div className="flex justify-between text-slate-400"><span>Instagram Ads:</span><span className="text-violet-400 font-bold">22% Converted</span></div>
                    <div className="flex justify-between text-slate-400"><span>Walk-ins:</span><span className="text-cyan-400 font-bold">45% Converted</span></div>
                </div>
            </div>
        </SalesLayout>
    );
}
