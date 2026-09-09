import React, { useState } from 'react';
import { router } from '@inertiajs/react';
import StaffLayout from '@/Layouts/StaffLayout';

export default function Materials({ materials: initialMaterials = [] }) {
    const [isUploadModalOpen, setIsUploadModalOpen] = useState(false);
    const [isSubmitting, setIsSubmitting] = useState(false);

    const [form, setForm] = useState({
        title: '',
        course: 'CS-301',
        type: 'pdf',
    });

    const defaultMaterials = [
        { id: 1, title: 'Data Structures Module 3 - Trees & Graphs.pdf', course: 'CS-301', size: '4.2 MB', date: 'Oct 22, 2026', downloads: 48 },
        { id: 2, title: 'Database Normalization & BCNF Notes.pdf', course: 'CS-304', size: '2.8 MB', date: 'Oct 18, 2026', downloads: 62 },
        { id: 3, title: 'Lab Assignment 3 - SQL Queries.docx', course: 'CS-304L', size: '1.1 MB', date: 'Oct 15, 2026', downloads: 35 },
    ];

    const materials = initialMaterials.length > 0 ? initialMaterials : defaultMaterials;

    const handleUploadSubmit = (e) => {
        e.preventDefault();
        setIsSubmitting(true);

        router.post('/staff/materials', form, {
            preserveScroll: true,
            onSuccess: () => {
                setIsUploadModalOpen(false);
                setIsSubmitting(false);
                setForm({ title: '', course: 'CS-301', type: 'pdf' });
            },
            onError: () => setIsSubmitting(false),
        });
    };

    return (
        <StaffLayout activePage="materials" pageTitle="Study Materials & Course Content">
            <div className="max-w-7xl mx-auto space-y-6">
                {/* Header */}
                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-6 rounded-2xl bg-[#0F172A] border border-slate-700/80 shadow-lg">
                    <div>
                        <h2 className="font-headline text-2xl font-bold text-white tracking-tight">Course Resources & Study Materials</h2>
                        <p className="text-slate-300 text-sm mt-1">Upload lecture notes, assignment PDFs, lab manuals, and syllabus modules</p>
                    </div>
                    <button 
                        onClick={() => setIsUploadModalOpen(true)}
                        className="flex items-center gap-2 px-5 py-3 bg-cyan-600 hover:bg-cyan-500 text-white font-extrabold text-xs rounded-xl shadow-lg shadow-cyan-950/50 transition-all cursor-pointer shrink-0"
                    >
                        <span className="material-symbols-outlined text-[18px]">add</span>
                        Upload New Resource
                    </button>
                </div>

                {/* Upload Zone */}
                <div 
                    onClick={() => setIsUploadModalOpen(true)}
                    className="bg-[#0F172A] border-2 border-dashed border-slate-700 hover:border-cyan-500/60 p-8 rounded-3xl text-center space-y-3.5 transition-all cursor-pointer group shadow-xl"
                >
                    <div className="w-16 h-16 rounded-2xl bg-cyan-500/15 border border-cyan-500/30 flex items-center justify-center text-cyan-300 mx-auto group-hover:scale-105 transition-transform">
                        <span className="material-symbols-outlined text-4xl">cloud_upload</span>
                    </div>
                    <div>
                        <h3 className="font-bold text-white text-base">Drag & Drop Study Material Here</h3>
                        <p className="text-xs text-slate-300 font-medium mt-1">Supports PDF, DOCX, PPTX, ZIP files up to 50MB</p>
                    </div>
                    <button 
                        type="button" 
                        className="px-5 py-2.5 bg-slate-800 hover:bg-slate-700 text-cyan-300 border border-slate-700 font-bold text-xs rounded-xl transition-all"
                    >
                        Browse Files
                    </button>
                </div>

                {/* Materials List Table */}
                <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl overflow-hidden shadow-xl">
                    <div className="px-6 py-4 border-b border-slate-700 flex justify-between items-center bg-[#1E293B]">
                        <div>
                            <h3 className="font-headline font-bold text-white text-base">Uploaded Course Documents</h3>
                            <p className="text-xs text-slate-300 mt-0.5">Documents accessible by enrolled students</p>
                        </div>
                        <span className="text-xs text-cyan-300 font-bold bg-cyan-500/10 px-3 py-1 rounded-xl border border-cyan-500/30">{materials.length} Files</span>
                    </div>
                    <div className="overflow-x-auto">
                        <table className="w-full text-left text-xs">
                            <thead>
                                <tr className="bg-slate-800 text-slate-200 border-b border-slate-700 uppercase tracking-wider font-bold">
                                    <th className="px-6 py-4">Document Title</th>
                                    <th className="px-6 py-4">Course</th>
                                    <th className="px-6 py-4">File Size</th>
                                    <th className="px-6 py-4">Uploaded Date</th>
                                    <th className="px-6 py-4">Downloads</th>
                                    <th className="px-6 py-4 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-800 text-sm">
                                {materials.map(mat => (
                                    <tr key={mat.id} className="hover:bg-slate-800/40 transition-colors">
                                        <td className="px-6 py-4 font-bold text-white flex items-center gap-3">
                                            <span className="material-symbols-outlined text-cyan-400 text-xl">description</span>
                                            {mat.title}
                                        </td>
                                        <td className="px-6 py-4 text-cyan-300 font-mono font-bold text-xs">{mat.course}</td>
                                        <td className="px-6 py-4 text-slate-300 font-medium">{mat.size}</td>
                                        <td className="px-6 py-4 text-slate-400">{mat.date}</td>
                                        <td className="px-6 py-4 text-emerald-400 font-bold">{mat.downloads} times</td>
                                        <td className="px-6 py-4 text-right">
                                            <button 
                                                onClick={() => alert(`Downloading "${mat.title}"...`)}
                                                className="px-3.5 py-1.5 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-lg text-xs font-bold border border-slate-700 transition-all cursor-pointer"
                                            >
                                                Download
                                            </button>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </div>

                {/* MODAL: Upload Material */}
                {isUploadModalOpen && (
                    <div className="fixed inset-0 z-50 flex items-center justify-center p-4">
                        <div className="absolute inset-0 bg-black/80 backdrop-blur-md" onClick={() => !isSubmitting && setIsUploadModalOpen(false)} />
                        <form onSubmit={handleUploadSubmit} className="relative w-full max-w-md bg-[#0F172A] border-2 border-slate-700 rounded-3xl shadow-2xl z-10 space-y-4 p-6">
                            <div className="flex items-center justify-between pb-3 border-b border-slate-700">
                                <div>
                                    <h3 className="font-headline font-bold text-white text-base">Upload Study Resource</h3>
                                    <p className="text-xs text-slate-400">Share materials with your students</p>
                                </div>
                                <button type="button" onClick={() => setIsUploadModalOpen(false)} className="text-slate-400 hover:text-white p-1 rounded-lg hover:bg-slate-800 cursor-pointer">
                                    <span className="material-symbols-outlined">close</span>
                                </button>
                            </div>

                            <div className="space-y-4 text-xs">
                                <div>
                                    <label className="block text-slate-300 font-bold uppercase tracking-wider mb-2">Resource Title / Topic</label>
                                    <input 
                                        type="text"
                                        required
                                        placeholder="e.g. Module 4 - Graph Algorithms & DFS.pdf"
                                        value={form.title}
                                        onChange={e => setForm({ ...form, title: e.target.value })}
                                        className="w-full bg-[#1E293B] border border-slate-700 rounded-xl px-3.5 py-2.5 text-white font-medium outline-none focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400"
                                    />
                                </div>
                                <div className="grid grid-cols-2 gap-4">
                                    <div>
                                        <label className="block text-slate-300 font-bold uppercase tracking-wider mb-2">Course Code</label>
                                        <input 
                                            type="text"
                                            value={form.course}
                                            onChange={e => setForm({ ...form, course: e.target.value })}
                                            className="w-full bg-[#1E293B] border border-slate-700 rounded-xl px-3 py-2.5 text-white font-medium outline-none focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400"
                                        />
                                    </div>
                                    <div>
                                        <label className="block text-slate-300 font-bold uppercase tracking-wider mb-2">File Format</label>
                                        <select 
                                            value={form.type}
                                            onChange={e => setForm({ ...form, type: e.target.value })}
                                            className="w-full bg-[#1E293B] border border-slate-700 rounded-xl px-3 py-2.5 text-white font-medium outline-none focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400"
                                        >
                                            <option value="pdf">PDF Document</option>
                                            <option value="docx">Word Document</option>
                                            <option value="pptx">PowerPoint Presentation</option>
                                            <option value="zip">ZIP Archive</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div className="flex gap-3 pt-3 border-t border-slate-700">
                                <button 
                                    type="button" 
                                    onClick={() => setIsUploadModalOpen(false)} 
                                    className="w-1/2 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-xl font-bold text-xs border border-slate-700 cursor-pointer"
                                >
                                    Cancel
                                </button>
                                <button 
                                    type="submit" 
                                    disabled={isSubmitting}
                                    className="w-1/2 py-2.5 bg-cyan-600 hover:bg-cyan-500 text-white rounded-xl font-extrabold text-xs shadow-lg shadow-cyan-950/50 cursor-pointer disabled:opacity-50"
                                >
                                    {isSubmitting ? 'Uploading...' : 'Upload Resource'}
                                </button>
                            </div>
                        </form>
                    </div>
                )}
            </div>
        </StaffLayout>
    );
}
