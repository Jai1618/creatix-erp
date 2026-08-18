import React from 'react';
import SalesLayout from '@/Layouts/SalesLayout';

export default function LeadStatus() {
    return (
        <SalesLayout activePage="leads-status" pageTitle="Lead Pipeline Status">
            <div className="grid grid-cols-1 md:grid-cols-4 gap-4">
                {[
                    { stage: 'New Inquiries', count: 42, color: 'indigo' },
                    { stage: 'Contacted', count: 35, color: 'violet' },
                    { stage: 'Demo Attended', count: 18, color: 'cyan' },
                    { stage: 'Converted / Enrolled', count: 38, color: 'emerald' },
                ].map((s, i) => (
                    <div key={i} className="glass-card rounded-xl p-5">
                        <h4 className="font-headline font-bold text-white text-sm mb-2">{s.stage}</h4>
                        <div className="text-3xl font-headline font-bold text-white mb-2">{s.count}</div>
                        <span className={`px-2 py-0.5 rounded-full text-[10px] font-bold bg-${s.color}-500/10 text-${s.color}-400`}>Stage {i+1}</span>
                    </div>
                ))}
            </div>
        </SalesLayout>
    );
}
