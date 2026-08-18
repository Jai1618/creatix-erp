import React, { useState } from 'react';
import StudentLayout from '@/Layouts/StudentLayout';

export default function SubmitAssignment() {
    const [submitted, setSubmitted] = useState(false);

    return (
        <StudentLayout activePage="assignments.submit" pageTitle="Submit Assignment">
            <div className="max-w-xl mx-auto glass-card rounded-xl p-8 space-y-5">
                <h3 className="font-headline font-bold text-white text-lg">Submit HTML Responsive Portfolio</h3>
                <p className="text-slate-400 text-xs">Upload your zip file or link to repository before the due date (24 Jul 2026)</p>

                <div>
                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">GitHub / Demo URL</label>
                    <input type="url" placeholder="https://github.com/username/project" className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white outline-none focus:border-indigo-500"/>
                </div>

                <div>
                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Upload ZIP File</label>
                    <input type="file" className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-xs text-slate-400"/>
                </div>

                {submitted ? (
                    <div className="p-3 rounded-lg bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs font-bold text-center">
                        ✓ Assignment submitted successfully!
                    </div>
                ) : (
                    <button onClick={() => setSubmitted(true)} className="w-full py-3 bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-sm rounded-lg shadow-lg shadow-indigo-500/20 transition-all">Submit Now</button>
                )}
            </div>
        </StudentLayout>
    );
}
