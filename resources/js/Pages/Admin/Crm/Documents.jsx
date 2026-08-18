import React, { useState } from 'react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Documents({ convertedLeads = { data: [] } }) {
    const [isUploadOpen, setIsUploadOpen] = useState(false);
    const [viewDocTitle, setViewDocTitle] = useState(null);

    const leadList = convertedLeads?.data || (Array.isArray(convertedLeads) ? convertedLeads : []);

    return (
        <AdminLayout activePage="documents" pageTitle="Document Verification">
            <div className="flex items-center justify-between mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Document Verification</h2>
                    <p className="text-slate-400 text-sm mt-1">Review and verify student admission documents</p>
                </div>
                <button
                    onClick={() => setIsUploadOpen(true)}
                    className="flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all"
                >
                    <span className="material-symbols-outlined text-[16px]">upload</span>Upload Document
                </button>
            </div>

            <div className="grid grid-cols-3 gap-4 mb-8">
                <div className="glass-card rounded-xl p-5 flex items-center gap-4">
                    <div className="w-12 h-12 bg-amber-500/10 rounded-xl flex items-center justify-center">
                        <span className="material-symbols-outlined text-amber-400 text-2xl">warning</span>
                    </div>
                    <div>
                        <p className="text-xs font-bold uppercase tracking-wider text-slate-400">Pending Review</p>
                        <p className="font-headline text-2xl font-bold text-white">18</p>
                    </div>
                </div>
                <div className="glass-card rounded-xl p-5 flex items-center gap-4">
                    <div className="w-12 h-12 bg-emerald-500/10 rounded-xl flex items-center justify-center">
                        <span className="material-symbols-outlined text-emerald-400 text-2xl">verified</span>
                    </div>
                    <div>
                        <p className="text-xs font-bold uppercase tracking-wider text-slate-400">Verified</p>
                        <p className="font-headline text-2xl font-bold text-white">142</p>
                    </div>
                </div>
                <div className="glass-card rounded-xl p-5 flex items-center gap-4">
                    <div className="w-12 h-12 bg-red-500/10 rounded-xl flex items-center justify-center">
                        <span className="material-symbols-outlined text-red-400 text-2xl">cancel</span>
                    </div>
                    <div>
                        <p className="text-xs font-bold uppercase tracking-wider text-slate-400">Rejected</p>
                        <p className="font-headline text-2xl font-bold text-white">6</p>
                    </div>
                </div>
            </div>

            <div className="glass-card rounded-xl overflow-hidden">
                <div className="px-5 py-4 border-b border-white/10 flex items-center justify-between bg-[#1A1A2E]/50">
                    <h4 className="font-headline font-bold text-white">Pending &amp; Enrolled Student Documents</h4>
                </div>
                <table className="w-full text-left border-collapse">
                    <thead>
                        <tr className="bg-[#1A1A2E]/30 border-b border-white/5 text-slate-400 text-[11px] font-bold uppercase tracking-wider">
                            <th className="px-5 py-3.5">Student Name</th>
                            <th className="px-5 py-3.5">Course</th>
                            <th className="px-5 py-3.5">Branch</th>
                            <th className="px-5 py-3.5">Document Status</th>
                            <th className="px-5 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-white/5">
                        {leadList.map((lead, idx) => (
                            <tr key={lead.id || idx} className="hover:bg-white/3 transition-colors">
                                <td className="px-5 py-4">
                                    <div className="flex items-center gap-3">
                                        <div className="w-8 h-8 rounded-full bg-indigo-500/20 text-indigo-400 font-bold flex items-center justify-center text-xs">
                                            {(lead.name || '').substring(0, 1).toUpperCase()}
                                        </div>
                                        <div>
                                            <p className="text-sm font-bold text-white">{lead.name}</p>
                                            <p className="text-xs text-slate-500">{lead.phone}</p>
                                        </div>
                                    </div>
                                </td>
                                <td className="px-5 py-4 text-sm text-slate-300">{lead.course?.name || '—'}</td>
                                <td className="px-5 py-4 text-xs text-slate-400">{lead.branch?.name || '—'}</td>
                                <td className="px-5 py-4">
                                    <span className="px-2.5 py-1 text-xs font-bold rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                        Converted
                                    </span>
                                </td>
                                <td className="px-5 py-4 text-right">
                                    <button
                                        onClick={() => setViewDocTitle(`${lead.name} – Admission Form & ID Proof`)}
                                        className="px-2.5 py-1.5 text-xs font-bold text-slate-400 hover:text-white bg-[#1A1A2E] hover:bg-white/5 rounded-lg transition-all inline-flex items-center gap-1"
                                    >
                                        <span className="material-symbols-outlined text-[14px]">visibility</span>View Docs
                                    </button>
                                </td>
                            </tr>
                        ))}
                        {leadList.length === 0 && (
                            <tr>
                                <td colSpan="5" className="px-5 py-8 text-center text-slate-500 text-sm">No documents pending review.</td>
                            </tr>
                        )}
                    </tbody>
                </table>
            </div>

            {/* UPLOAD DOCUMENT MODAL */}
            {isUploadOpen && (
                <div className="fixed inset-0 z-[60] flex items-center justify-center p-4">
                    <div className="modal-backdrop absolute inset-0 bg-black/60" onClick={() => setIsUploadOpen(false)}></div>
                    <div className="relative w-full max-w-md bg-[#16213E] border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
                        <div className="flex items-center justify-between px-6 py-4 border-b border-white/10">
                            <h3 className="font-headline font-bold text-white">Upload Student Document</h3>
                            <button onClick={() => setIsUploadOpen(false)} className="text-slate-400 hover:text-white p-1.5 rounded-lg"><span className="material-symbols-outlined">close</span></button>
                        </div>
                        <div className="px-6 py-5 space-y-4">
                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Student</label>
                                <select className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white">
                                    <option value="">Select student...</option>
                                    {leadList.map((l) => (
                                        <option key={l.id} value={l.id}>{l.name}</option>
                                    ))}
                                </select>
                            </div>
                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Document Type</label>
                                <select className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white">
                                    <option>Aadhar Card</option>
                                    <option>10th Marksheet</option>
                                    <option>12th Marksheet</option>
                                    <option>Passport Photo</option>
                                </select>
                            </div>
                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">File</label>
                                <div className="border-2 border-dashed border-white/10 rounded-xl p-6 text-center hover:border-indigo-500/40 cursor-pointer">
                                    <span className="material-symbols-outlined text-3xl text-slate-500 mb-2">upload_file</span>
                                    <p className="text-sm text-slate-400">Click to select file (PDF, JPG, PNG)</p>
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

            {/* VIEW DOCUMENT MODAL */}
            {viewDocTitle && (
                <div className="fixed inset-0 z-[60] flex items-center justify-center p-4">
                    <div className="modal-backdrop absolute inset-0 bg-black/60" onClick={() => setViewDocTitle(null)}></div>
                    <div className="relative w-full max-w-lg bg-[#16213E] border border-white/10 rounded-2xl shadow-2xl z-10">
                        <div className="flex items-center justify-between px-6 py-4 border-b border-white/10">
                            <h3 className="font-headline font-bold text-white">View Document – <span>{viewDocTitle}</span></h3>
                            <button onClick={() => setViewDocTitle(null)} className="text-slate-400 hover:text-white p-1.5 rounded-lg"><span className="material-symbols-outlined">close</span></button>
                        </div>
                        <div className="p-6">
                            <div className="bg-[#1A1A2E] rounded-xl h-64 flex items-center justify-center border border-white/10">
                                <div className="text-center">
                                    <span className="material-symbols-outlined text-6xl text-slate-600">description</span>
                                    <p className="text-slate-400 text-sm mt-2">Admission Document Preview</p>
                                </div>
                            </div>
                            <div className="flex gap-3 mt-4">
                                <button onClick={() => setViewDocTitle(null)} className="flex-1 flex items-center justify-center gap-2 py-2.5 bg-emerald-500/10 text-emerald-400 text-sm font-bold rounded-lg hover:bg-emerald-500/20">
                                    <span className="material-symbols-outlined text-[16px]">verified</span>Verify
                                </button>
                                <button onClick={() => setViewDocTitle(null)} className="flex-1 flex items-center justify-center gap-2 py-2.5 bg-red-500/10 text-red-400 text-sm font-bold rounded-lg hover:bg-red-500/20">
                                    <span className="material-symbols-outlined text-[16px]">cancel</span>Reject
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            )}
        </AdminLayout>
    );
}
