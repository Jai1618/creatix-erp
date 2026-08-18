import React, { useState } from 'react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Materials() {
    const [isUploadOpen, setIsUploadOpen] = useState(false);

    return (
        <AdminLayout activePage="lms-materials" pageTitle="Study Materials">
            <div className="flex items-center justify-between mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Upload Study Materials &amp; Notes</h2>
                    <p className="text-slate-400 text-sm mt-1">Upload and manage PDFs, notes, slide decks, and mock code resources</p>
                </div>
                <button
                    onClick={() => setIsUploadOpen(true)}
                    className="flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all"
                >
                    <span className="material-symbols-outlined text-[16px]">upload_file</span>Upload File
                </button>
            </div>

            <div className="glass-card rounded-xl overflow-hidden">
                <div className="px-5 py-4 border-b border-white/10 bg-[#1A1A2E]/50">
                    <h4 className="font-headline font-bold text-white text-sm">Study Materials Library</h4>
                </div>
                <table className="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr className="bg-[#1A1A2E]/30 border-b border-white/5">
                            {['Resource Title', 'Course', 'Module', 'Format', 'Size', 'Action'].map((h, i) => (
                                <th key={i} className="px-5 py-3 font-bold uppercase tracking-wider text-slate-400">{h}</th>
                            ))}
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-white/5">
                        {[
                            ['HTML5 structure outline notes', 'Full Stack Dev', 'Web Foundations', 'PDF', '2.4 MB'],
                            ['Tailwind selectors guidelines', 'Full Stack Dev', 'Web Foundations', 'PDF', '1.1 MB'],
                            ['Python Data Structures Slides', 'Data Science Pro', 'Intro to Python', 'Slide Deck', '4.8 MB'],
                        ].map(([name, course, mod, type, size], idx) => (
                            <tr key={idx} className="hover:bg-white/3">
                                <td className="px-5 py-3.5 font-bold text-white flex items-center gap-2">
                                    <span className="material-symbols-outlined text-[16px] text-slate-400">picture_as_pdf</span>{name}
                                </td>
                                <td className="px-5 py-3.5 text-slate-400">{course}</td>
                                <td className="px-5 py-3.5 text-slate-400">{mod}</td>
                                <td className="px-5 py-3.5 text-slate-500 font-mono">{type}</td>
                                <td className="px-5 py-3.5 text-slate-500 font-mono">{size}</td>
                                <td className="px-5 py-3.5">
                                    <button className="text-xs text-indigo-400 hover:underline font-bold">Download</button>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>

            {/* UPLOAD MODAL */}
            {isUploadOpen && (
                <div className="fixed inset-0 z-[60] flex items-center justify-center p-4">
                    <div className="modal-backdrop absolute inset-0 bg-black/60" onClick={() => setIsUploadOpen(false)}></div>
                    <div className="relative w-full max-w-md bg-[#16213E] border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
                        <div className="flex items-center justify-between px-6 py-4 border-b border-white/10">
                            <h3 className="font-headline font-bold text-white text-base">Upload Study Resource</h3>
                            <button onClick={() => setIsUploadOpen(false)} className="text-slate-400 hover:text-white p-1.5 rounded-lg"><span className="material-symbols-outlined">close</span></button>
                        </div>
                        <div className="px-6 py-5 space-y-4">
                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Resource Title *</label>
                                <input type="text" placeholder="e.g. Intro to CSS" className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"/>
                            </div>
                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Select Course</label>
                                <select className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"><option>Full Stack Dev</option><option>Data Science Pro</option></select>
                            </div>
                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">File *</label>
                                <div className="border-2 border-dashed border-white/10 rounded-xl p-5 text-center hover:border-indigo-500/40 transition-all cursor-pointer">
                                    <span className="material-symbols-outlined text-3xl text-slate-500 mb-2">cloud_upload</span>
                                    <p className="text-xs text-slate-400 font-bold">PDF, Slide Deck, ZIP up to 10MB</p>
                                </div>
                            </div>
                        </div>
                        <div className="flex justify-between px-6 py-4 border-t border-white/10">
                            <button onClick={() => setIsUploadOpen(false)} className="px-4 py-2 text-sm text-slate-400 hover:text-white rounded-lg">Cancel</button>
                            <button onClick={() => setIsUploadOpen(false)} className="px-5 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Upload</button>
                        </div>
                    </div>
                </div>
            )}
        </AdminLayout>
    );
}
