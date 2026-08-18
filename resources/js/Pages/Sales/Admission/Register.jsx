import React from 'react';
import SalesLayout from '@/Layouts/SalesLayout';

export default function Register() {
    return (
        <SalesLayout activePage="admission-reg" pageTitle="Student Registration">
            <div className="max-w-2xl mx-auto glass-card rounded-xl p-6 space-y-4">
                <h3 className="font-headline font-bold text-white text-base">New Student Admission Form</h3>
                <div className="grid grid-cols-2 gap-4">
                    <div>
                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Full Name *</label>
                        <input type="text" placeholder="Student name" className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white outline-none focus:border-cyan-500"/>
                    </div>
                    <div>
                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Email Address *</label>
                        <input type="email" placeholder="student@email.com" className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white outline-none focus:border-cyan-500"/>
                    </div>
                </div>
                <div className="grid grid-cols-2 gap-4">
                    <div>
                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Mobile Phone *</label>
                        <input type="tel" placeholder="+91 98765 43210" className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white outline-none focus:border-cyan-500"/>
                    </div>
                    <div>
                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Select Course</label>
                        <select className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"><option>Full Stack Web Development</option><option>Data Science Pro</option></select>
                    </div>
                </div>
                <button className="w-full py-2.5 bg-cyan-600 hover:bg-cyan-500 text-white font-bold text-sm rounded-lg shadow-lg shadow-cyan-500/20 transition-all">Submit Registration</button>
            </div>
        </SalesLayout>
    );
}
