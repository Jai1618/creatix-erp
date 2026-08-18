import React, { useState } from 'react';
import TeacherLayout from '@/Layouts/TeacherLayout';

export default function CreateTest() {
    return (
        <TeacherLayout activePage="tests.create" pageTitle="Create Test">
            <div className="flex items-center justify-between mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Create Test / Assessment</h2>
                    <p className="text-slate-400 text-sm mt-1">Configure new quiz or examination for your classes</p>
                </div>
            </div>

            <div className="glass-card rounded-xl p-6 max-w-2xl space-y-4">
                <div>
                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Test Title *</label>
                    <input type="text" placeholder="e.g. React Hooks Quiz" className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white outline-none focus:border-indigo-500"/>
                </div>
                <div className="grid grid-cols-2 gap-4">
                    <div>
                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Batch</label>
                        <select className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"><option>FS-Nov23</option><option>DS-Oct23</option></select>
                    </div>
                    <div>
                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Total Marks</label>
                        <input type="number" defaultValue="50" className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"/>
                    </div>
                </div>
                <div className="grid grid-cols-2 gap-4">
                    <div>
                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Date</label>
                        <input type="date" className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"/>
                    </div>
                    <div>
                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Duration (mins)</label>
                        <input type="number" defaultValue="45" className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"/>
                    </div>
                </div>
                <button className="w-full py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-sm rounded-lg shadow-lg shadow-indigo-500/20 transition-all">Publish Test</button>
            </div>
        </TeacherLayout>
    );
}
