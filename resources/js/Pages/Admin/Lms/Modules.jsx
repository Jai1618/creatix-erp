import React, { useState } from 'react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Modules() {
    const [isCreateOpen, setIsCreateOpen] = useState(false);

    return (
        <AdminLayout activePage="lms-modules" pageTitle="Course Modules">
            <div className="flex items-center justify-between mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">LMS Course Modules</h2>
                    <p className="text-slate-400 text-sm mt-1">Structure and sequence learning modules for different course syllabi</p>
                </div>
                <button
                    onClick={() => setIsCreateOpen(true)}
                    className="flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all"
                >
                    <span className="material-symbols-outlined text-[16px]">add</span>Create Module
                </button>
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                {/* Course select panel */}
                <div className="glass-card rounded-xl p-5 h-fit">
                    <h4 className="font-headline font-bold text-white text-sm border-b border-white/10 pb-3 mb-4">Select Course Syllabus</h4>
                    <select className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"><option>Full Stack Development</option><option>Data Science Pro</option></select>
                </div>

                {/* Modules Outline */}
                <div className="glass-card rounded-xl p-6 lg:col-span-2 space-y-4">
                    <h4 className="font-headline font-bold text-white text-sm border-b border-white/10 pb-3 mb-4">Module Structure Outline</h4>
                    {[
                        ['Module 1: Web Foundations', 'HTML5 tags, semantic styling, responsive design using Flexbox & grid.'],
                        ['Module 2: JavaScript Dev', 'Variables, ES6, arrays, loops, DOM selection & basic API requests.'],
                        ['Module 3: Server Side Logic', 'Node.js, Express framework routing, MongoDB schema modeling & APIs.'],
                    ].map(([title, desc], idx) => (
                        <div key={idx} className="bg-[#1A1A2E] border border-white/5 rounded-xl p-4 flex justify-between items-start">
                            <div>
                                <h5 className="text-xs font-bold text-white mb-1">{title}</h5>
                                <p className="text-[11px] text-slate-500 leading-relaxed">{desc}</p>
                            </div>
                            <button className="text-xs text-indigo-400 font-bold hover:underline">Edit</button>
                        </div>
                    ))}
                </div>
            </div>

            {/* CREATE MODULE MODAL */}
            {isCreateOpen && (
                <div className="fixed inset-0 z-[60] flex items-center justify-center p-4">
                    <div className="modal-backdrop absolute inset-0 bg-black/60" onClick={() => setIsCreateOpen(false)}></div>
                    <div className="relative w-full max-w-md bg-[#16213E] border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
                        <div className="flex items-center justify-between px-6 py-4 border-b border-white/10">
                            <h3 className="font-headline font-bold text-white text-base">Create Syllabus Module</h3>
                            <button onClick={() => setIsCreateOpen(false)} className="text-slate-400 hover:text-white p-1.5 rounded-lg"><span className="material-symbols-outlined">close</span></button>
                        </div>
                        <div className="px-6 py-5 space-y-4">
                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Module Name *</label>
                                <input type="text" placeholder="e.g. Module 4: Deployment" className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"/>
                            </div>
                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Brief Outline</label>
                                <textarea rows="2" placeholder="Topics list..." className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white resize-none"></textarea>
                            </div>
                        </div>
                        <div className="flex justify-between px-6 py-4 border-t border-white/10">
                            <button onClick={() => setIsCreateOpen(false)} className="px-4 py-2 text-sm text-slate-400 hover:text-white rounded-lg">Cancel</button>
                            <button onClick={() => setIsCreateOpen(false)} className="px-5 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Create</button>
                        </div>
                    </div>
                </div>
            )}
        </AdminLayout>
    );
}
