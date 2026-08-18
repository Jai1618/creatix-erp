import React from 'react';
import SalesLayout from '@/Layouts/SalesLayout';

export default function NewLead() {
    return (
        <SalesLayout activePage="leads-new" pageTitle="New Lead Entry">
            <div className="max-w-2xl mx-auto glass-card rounded-xl p-6 space-y-4">
                <h3 className="font-headline font-bold text-white text-base">Add New Student Inquiry</h3>
                <div className="grid grid-cols-2 gap-4">
                    <div>
                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Student Name *</label>
                        <input type="text" placeholder="e.g. Vikas Sharma" className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white outline-none focus:border-violet-500"/>
                    </div>
                    <div>
                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Mobile Number *</label>
                        <input type="tel" placeholder="+91 98765 43210" className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white outline-none focus:border-violet-500"/>
                    </div>
                </div>
                <div className="grid grid-cols-2 gap-4">
                    <div>
                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Interested Course</label>
                        <select className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"><option>Full Stack Web Development</option><option>Data Science Pro</option><option>Web Development</option></select>
                    </div>
                    <div>
                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Lead Source</label>
                        <select className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"><option>Website Inquiry</option><option>Instagram Ad</option><option>Walk-in</option><option>Referral</option></select>
                    </div>
                </div>
                <div>
                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Remarks / Inquiry Details</label>
                    <textarea rows="3" className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white resize-none outline-none focus:border-violet-500" placeholder="Student asked about weekend batch timing..."></textarea>
                </div>
                <button className="w-full py-2.5 bg-violet-600 hover:bg-violet-500 text-white font-bold text-sm rounded-lg shadow-lg shadow-violet-500/20 transition-all">Save Lead Entry</button>
            </div>
        </SalesLayout>
    );
}
