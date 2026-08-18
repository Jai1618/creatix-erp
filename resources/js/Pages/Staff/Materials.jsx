import React, { useState } from 'react';
import StaffLayout from '@/Layouts/StaffLayout';

export default function Materials() {
    const [materials, setMaterials] = useState([
        { id: 1, title: 'Data Structures Module 3 - Trees & Graphs.pdf', course: 'CS-301', size: '4.2 MB', date: 'Oct 22, 2023', downloads: 48 },
        { id: 2, title: 'Database Normalization & BCNF Notes.pdf', course: 'CS-304', size: '2.8 MB', date: 'Oct 18, 2023', downloads: 62 },
        { id: 3, title: 'Lab Assignment 3 - SQL Queries.docx', course: 'CS-304L', size: '1.1 MB', date: 'Oct 15, 2023', downloads: 35 },
    ]);

    return (
        <StaffLayout activePage="materials" pageTitle="Study Materials & Course Content">
            <div className="max-w-7xl mx-auto space-y-6">
                {/* Header */}
                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h2 className="font-headline text-2xl font-bold text-white">Course Resources & Materials</h2>
                        <p className="text-slate-400 text-sm mt-1">Upload lecture notes, assignment PDFs, and lab manuals for enrolled students</p>
                    </div>
                </div>

                {/* Upload Zone */}
                <div className="glass-card p-8 border-2 border-dashed border-white/10 hover:border-indigo-500/50 rounded-2xl text-center space-y-3 transition-colors cursor-pointer group">
                    <div className="w-14 h-14 rounded-2xl bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center text-indigo-400 mx-auto group-hover:scale-110 transition-transform">
                        <span className="material-symbols-outlined text-3xl">cloud_upload</span>
                    </div>
                    <div>
                        <h3 className="font-bold text-white text-base">Drag & Drop Study Material Here</h3>
                        <p className="text-xs text-slate-400 mt-1">Supports PDF, DOCX, PPTX, ZIP files up to 50MB</p>
                    </div>
                    <button className="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs rounded-xl shadow-lg shadow-indigo-500/20 transition-all cursor-pointer">
                        Browse Files
                    </button>
                </div>

                {/* Materials List Table */}
                <div className="glass-card rounded-xl overflow-hidden">
                    <div className="px-6 py-4 border-b border-white/10 flex justify-between items-center bg-[#16213E]/50">
                        <h3 className="font-headline font-bold text-white text-base">Uploaded Documents</h3>
                        <span className="text-xs text-slate-400">{materials.length} Files Uploaded</span>
                    </div>
                    <div className="overflow-x-auto">
                        <table className="w-full text-left text-xs">
                            <thead>
                                <tr className="bg-white/5 border-b border-white/5 text-slate-400 uppercase tracking-wider">
                                    <th className="px-6 py-3.5 font-bold">Document Name</th>
                                    <th className="px-6 py-3.5 font-bold">Course Code</th>
                                    <th className="px-6 py-3.5 font-bold">File Size</th>
                                    <th className="px-6 py-3.5 font-bold">Upload Date</th>
                                    <th className="px-6 py-3.5 font-bold">Downloads</th>
                                    <th className="px-6 py-3.5 font-bold text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-white/5">
                                {materials.map(mat => (
                                    <tr key={mat.id} className="hover:bg-white/[0.02] transition-colors">
                                        <td className="px-6 py-4 font-bold text-white flex items-center gap-3">
                                            <span className="material-symbols-outlined text-indigo-400">description</span>
                                            {mat.title}
                                        </td>
                                        <td className="px-6 py-4 text-slate-300 font-mono">{mat.course}</td>
                                        <td className="px-6 py-4 text-slate-400">{mat.size}</td>
                                        <td className="px-6 py-4 text-slate-500">{mat.date}</td>
                                        <td className="px-6 py-4 text-emerald-400 font-bold">{mat.downloads} times</td>
                                        <td className="px-6 py-4 text-right">
                                            <button className="px-3 py-1.5 bg-white/5 hover:bg-white/10 text-slate-300 rounded-lg text-xs font-semibold transition-all">
                                                Download
                                            </button>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </StaffLayout>
    );
}
