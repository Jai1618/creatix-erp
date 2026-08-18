import React from 'react';
import SalesLayout from '@/Layouts/SalesLayout';

export default function LeadNotes() {
    return (
        <SalesLayout activePage="leads-notes" pageTitle="Call Notes & Logs">
            <div className="max-w-2xl mx-auto space-y-4">
                <div className="glass-card rounded-xl p-5 space-y-3">
                    <h4 className="font-headline font-bold text-white text-sm">Add Call Log Note</h4>
                    <textarea rows="3" className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white resize-none outline-none focus:border-violet-500" placeholder="Call discussion summary..."></textarea>
                    <button className="px-4 py-2 bg-violet-600 hover:bg-violet-500 text-white text-xs font-bold rounded-lg transition-all">Save Note</button>
                </div>
            </div>
        </SalesLayout>
    );
}
