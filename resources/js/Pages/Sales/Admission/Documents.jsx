import React from 'react';
import SalesLayout from '@/Layouts/SalesLayout';

export default function Documents() {
    return (
        <SalesLayout activePage="admission-docs" pageTitle="Document Upload">
            <div className="max-w-xl mx-auto glass-card rounded-xl p-6 space-y-4">
                <h3 className="font-headline font-bold text-white text-base">Upload Admission Verification Documents</h3>
                <div>
                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Select Student</label>
                    <select className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"><option>Aryan Sharma (EN2024001)</option><option>Priya Patel (EN2024002)</option></select>
                </div>
                <div>
                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Government ID Proof (Aadhaar / Passport)</label>
                    <input type="file" className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-xs text-slate-400"/>
                </div>
                <div>
                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">10th / 12th Marksheet</label>
                    <input type="file" className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-xs text-slate-400"/>
                </div>
                <button className="w-full py-2.5 bg-cyan-600 hover:bg-cyan-500 text-white font-bold text-sm rounded-lg shadow-lg shadow-cyan-500/20 transition-all">Upload Documents</button>
            </div>
        </SalesLayout>
    );
}
