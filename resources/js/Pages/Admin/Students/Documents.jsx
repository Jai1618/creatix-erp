import React, { useState } from 'react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Documents() {
    const [isUploadOpen, setIsUploadOpen] = useState(false);

    return (
        <AdminLayout activePage="student-documents" pageTitle="Student Documents">
            <div className="flex items-center justify-between mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Student Documents Repository</h2>
                    <p className="text-slate-400 text-sm mt-1">Manage and verify all uploaded student documentation</p>
                </div>
                <button
                    onClick={() => setIsUploadOpen(true)}
                    className="flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all"
                >
                    <span className="material-symbols-outlined text-[16px]">upload</span>Upload Document
                </button>
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {/* Upload stats */}
                <div className="glass-card rounded-xl p-5 h-fit">
                    <h4 className="font-headline font-bold text-white text-sm border-b border-white/10 pb-3 mb-4">Document Verification Stats</h4>
                    <div className="space-y-3.5 text-xs">
                        <div className="flex justify-between"><span className="text-slate-400">Total Uploaded:</span><span className="text-white font-bold">12 Files</span></div>
                        <div className="flex justify-between"><span className="text-slate-400">Verified:</span><span className="text-emerald-400 font-bold">8 Files</span></div>
                        <div className="flex justify-between"><span className="text-slate-400">Pending Review:</span><span className="text-amber-400 font-bold">3 Files</span></div>
                        <div className="flex justify-between"><span className="text-slate-400">Rejected:</span><span className="text-red-400 font-bold">1 File</span></div>
                    </div>
                </div>

                {/* Documents Table */}
                <div className="glass-card rounded-xl overflow-hidden lg:col-span-2">
                    <div className="px-5 py-4 border-b border-white/10 bg-[#1A1A2E]/50 flex items-center justify-between">
                        <h4 className="font-headline font-bold text-white text-sm">Uploaded Documents List</h4>
                    </div>
                    <table className="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr className="bg-[#1A1A2E]/30 border-b border-white/5">
                                {['Document Name', 'Format', 'Size', 'Status', 'Actions'].map((h, i) => (
                                    <th key={i} className="px-5 py-3 font-bold uppercase tracking-wider text-slate-400">{h}</th>
                                ))}
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-white/5">
                            {[
                                ['Arjun_Aadhar_Card.pdf', 'PDF', '245 KB', 'verified', 'emerald'],
                                ['Arjun_10th_Marksheet.jpg', 'JPEG', '1.2 MB', 'pending', 'amber'],
                                ['Arjun_SLC.pdf', 'PDF', '512 KB', 'rejected', 'red'],
                                ['Passport_Photo.png', 'PNG', '120 KB', 'verified', 'emerald'],
                            ].map(([file, type, size, status, c], idx) => (
                                <tr key={idx} className="hover:bg-white/3">
                                    <td className="px-5 py-3.5 font-bold text-white flex items-center gap-2">
                                        <span className="material-symbols-outlined text-[16px] text-slate-400">description</span>{file}
                                    </td>
                                    <td className="px-5 py-3.5 text-slate-400">{type}</td>
                                    <td className="px-5 py-3.5 text-slate-500 font-mono">{size}</td>
                                    <td className="px-5 py-3.5">
                                        <span className={`px-2 py-0.5 rounded-full font-bold text-[10px] bg-${c}-500/10 text-${c}-400 border border-${c}-500/20 capitalize`}>
                                            {status}
                                        </span>
                                    </td>
                                    <td className="px-5 py-3.5">
                                        <div className="flex gap-2">
                                            <button className="text-xs text-indigo-400 hover:underline font-bold">Download</button>
                                            {status === 'pending' && (
                                                <button className="text-xs text-emerald-400 hover:underline">Verify</button>
                                            )}
                                        </div>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            </div>

            {/* UPLOAD DOCUMENT MODAL */}
            {isUploadOpen && (
                <div className="fixed inset-0 z-[60] flex items-center justify-center p-4">
                    <div className="modal-backdrop absolute inset-0 bg-black/60" onClick={() => setIsUploadOpen(false)}></div>
                    <div className="relative w-full max-w-md bg-[#16213E] border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
                        <div className="flex items-center justify-between px-6 py-4 border-b border-white/10">
                            <h3 className="font-headline font-bold text-white text-base">Upload Document</h3>
                            <button onClick={() => setIsUploadOpen(false)} className="text-slate-400 hover:text-white p-1.5 rounded-lg"><span className="material-symbols-outlined">close</span></button>
                        </div>
                        <div className="px-6 py-5 space-y-4">
                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Document Title *</label>
                                <input type="text" placeholder="e.g. Graduation Marksheet" className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white"/>
                            </div>
                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Select File *</label>
                                <div className="border-2 border-dashed border-white/10 rounded-xl p-6 text-center hover:border-indigo-500/40 cursor-pointer">
                                    <span className="material-symbols-outlined text-3xl text-slate-500 mb-2">cloud_upload</span>
                                    <p className="text-xs text-slate-400">PDF, JPG, PNG up to 5MB</p>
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
