import React, { useState } from 'react';
import StudentLayout from '@/Layouts/StudentLayout';
import { usePage } from '@inertiajs/react';

const certificates = [
    {
        id: 'CRT-2024-8891',
        title: 'HTML5 & Modern CSS3 Design Specialist',
        issuedDate: '15 Feb 2024',
        status: 'Issued & Verified',
        grade: 'Grade A+ (Distinction)',
        instructor: 'Dr. Priya Sharma',
        description: 'Demonstrated mastery in semantic HTML5 markup, responsive CSS grid systems, flexbox architecture, and web performance optimization.'
    },
    {
        id: 'CRT-2024-9120',
        title: 'Modern JavaScript ES6+ & Asynchronous Systems',
        issuedDate: '28 May 2024',
        status: 'Issued & Verified',
        grade: 'Grade A (Excellent)',
        instructor: 'Er. Sandeep Verma',
        description: 'Demonstrated proficiency in JavaScript closures, event loop internals, asynchronous promises, Fetch API, and DOM design patterns.'
    },
    {
        id: 'CRT-2024-9840',
        title: 'React.js & State Management Specialist',
        issuedDate: '15 Aug 2024',
        status: 'Issued & Verified',
        grade: 'Grade A+ (Distinction)',
        instructor: 'Dr. Priya Sharma',
        description: 'Demonstrated excellence in building production-ready single-page apps using React 18, Custom Hooks, Redux Toolkit, and TailwindCSS.'
    },
    {
        id: 'DIP-2026-PENDING',
        title: 'Executive Diploma in Full Stack Web Development & AI',
        issuedDate: 'Expected Nov 2026',
        status: 'In Progress (75%)',
        grade: 'Enrolled',
        instructor: 'Academic Council',
        description: 'Comprehensive 12-module accreditation covering modern frontend, backend microservices, SQL/NoSQL databases, cloud DevOps, and AI integrations.'
    },
];

export default function Certificates() {
    const { auth } = usePage().props;
    const userName = auth?.user?.name || 'Rahul Sharma';

    const [selectedCert, setSelectedCert] = useState(null);

    return (
        <StudentLayout activePage="certificates" pageTitle="Certificates & Academic Credentials">
            <div className="space-y-8 pb-8 max-w-6xl mx-auto w-full">
                {/* Header */}
                <div className="p-6 sm:p-7 rounded-2xl bg-gradient-to-r from-[#0F172A] via-[#1E293B] to-[#0F172A] border border-slate-700/80 shadow-lg flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div>
                        <div className="flex items-center gap-2 mb-1.5">
                            <span className="text-amber-400 text-xs font-bold uppercase tracking-wider font-mono">DIGITAL CREDENTIALS</span>
                            <span className="text-slate-600 text-xs">•</span>
                            <span className="text-emerald-400 text-xs font-semibold">3 Issued Certificates</span>
                        </div>
                        <h2 className="text-2xl sm:text-3xl font-headline font-black text-white tracking-tight">Accredited Diplomas & Certificates</h2>
                        <p className="text-slate-300 text-xs sm:text-sm mt-1">Tamper-evident verified digital credentials issued by Creatix Institute.</p>
                    </div>

                    <div className="flex items-center gap-3 shrink-0">
                        <button 
                            onClick={() => window.print()}
                            className="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold shadow-lg shadow-indigo-600/30 transition-all"
                        >
                            <span className="material-symbols-outlined text-[18px]">print</span>
                            Print Certificate Portfolio
                        </button>
                    </div>
                </div>

                {/* Certificates Grid */}
                <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {certificates.map((c, i) => (
                        <div 
                            key={i} 
                            className="bg-[#0F172A] border border-slate-700/80 hover:border-amber-500/40 rounded-2xl p-6 sm:p-7 shadow-lg transition-all flex flex-col justify-between gap-6 relative overflow-hidden group"
                        >
                            <div className="space-y-4">
                                <div className="flex items-start justify-between gap-3">
                                    <div className="w-14 h-14 rounded-2xl bg-amber-500/15 border border-amber-500/30 text-amber-400 flex items-center justify-center shrink-0 shadow-inner group-hover:scale-105 transition-transform">
                                        <span className="material-symbols-outlined text-3xl">workspace_premium</span>
                                    </div>
                                    <span className={`px-3 py-1 rounded-full text-xs font-bold border ${
                                        c.status.includes('Issued') 
                                            ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/30' 
                                            : 'bg-indigo-500/10 text-indigo-400 border-indigo-500/30'
                                    }`}>
                                        {c.status}
                                    </span>
                                </div>

                                <div>
                                    <h3 className="font-headline font-bold text-white text-lg sm:text-xl leading-snug">{c.title}</h3>
                                    <p className="text-xs text-slate-300 mt-2 leading-relaxed">{c.description}</p>
                                </div>
                            </div>

                            <div className="space-y-4 pt-3 border-t border-slate-800 text-xs">
                                <div className="grid grid-cols-2 gap-2 text-slate-400">
                                    <div><span className="text-slate-500 block text-[10px] uppercase font-bold">Issued Date</span><span className="font-mono text-slate-200">{c.issuedDate}</span></div>
                                    <div><span className="text-slate-500 block text-[10px] uppercase font-bold">Grade</span><span className="font-semibold text-emerald-400">{c.grade}</span></div>
                                    <div><span className="text-slate-500 block text-[10px] uppercase font-bold">Credential ID</span><span className="font-mono text-indigo-400">{c.id}</span></div>
                                    <div><span className="text-slate-500 block text-[10px] uppercase font-bold">Faculty Lead</span><span className="text-slate-200">{c.instructor}</span></div>
                                </div>

                                {c.status.includes('Issued') ? (
                                    <div className="flex gap-2">
                                        <button 
                                            onClick={() => setSelectedCert(c)}
                                            className="flex-1 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs shadow-md shadow-indigo-600/30 transition-all flex items-center justify-center gap-1.5"
                                        >
                                            <span className="material-symbols-outlined text-[16px]">visibility</span>
                                            Preview Certificate
                                        </button>
                                    </div>
                                ) : (
                                    <div className="p-3 rounded-xl bg-slate-800/60 border border-slate-700 text-[11px] text-indigo-300 font-medium flex items-center gap-2">
                                        <span className="material-symbols-outlined text-[16px] text-indigo-400 animate-spin">autorenew</span>
                                        Available upon completing Module 12 final project defense.
                                    </div>
                                )}
                            </div>
                        </div>
                    ))}
                </div>

                {/* Certificate Preview Modal */}
                {selectedCert && (
                    <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm animate-in fade-in duration-200">
                        <div className="bg-[#0F172A] border border-slate-700 rounded-3xl max-w-2xl w-full p-6 sm:p-8 shadow-2xl space-y-6">
                            <div className="flex items-center justify-between pb-3 border-b border-slate-800">
                                <h3 className="font-headline font-bold text-white text-base">Verified Academic Certificate</h3>
                                <button onClick={() => setSelectedCert(null)} className="text-slate-400 hover:text-white">
                                    <span className="material-symbols-outlined">close</span>
                                </button>
                            </div>

                            {/* Certificate Parchment Design */}
                            <div className="p-8 rounded-2xl bg-gradient-to-b from-[#FFFDF7] to-[#FBF6E9] text-slate-900 border-4 border-[#C5A059] shadow-2xl relative space-y-6 text-center">
                                <div className="border border-[#D4AF37] p-6 rounded-xl space-y-5">
                                    <div className="space-y-1">
                                        <div className="text-amber-800 text-xs uppercase tracking-widest font-bold">Creatix Institute of Technology & AI</div>
                                        <h2 className="font-serif font-bold text-2xl text-slate-900 tracking-wide">Certificate of Achievement</h2>
                                        <div className="w-16 h-0.5 bg-[#C5A059] mx-auto mt-2"></div>
                                    </div>

                                    <div className="text-xs text-slate-600">This is to proudly certify that</div>
                                    <div className="font-serif font-black text-2xl sm:text-3xl text-indigo-950 underline decoration-[#C5A059]">
                                        {userName}
                                    </div>

                                    <div className="text-xs text-slate-700 max-w-md mx-auto leading-relaxed">
                                        has successfully met all theoretical and practical standards for the credential of
                                    </div>

                                    <div className="font-sans font-bold text-lg text-slate-900 bg-amber-50 p-2 rounded-lg border border-amber-200 inline-block px-6">
                                        {selectedCert.title}
                                    </div>

                                    <div className="text-xs font-semibold text-slate-800">
                                        Performance: <span className="text-emerald-800 font-bold">{selectedCert.grade}</span>
                                    </div>

                                    <div className="pt-4 border-t border-[#E5D7B5] flex justify-between items-end text-left text-[10px] text-slate-600">
                                        <div>
                                            <div>Issue Date: <strong className="text-slate-900">{selectedCert.issuedDate}</strong></div>
                                            <div>Credential ID: <strong className="text-slate-900 font-mono">{selectedCert.id}</strong></div>
                                        </div>
                                        <div className="text-center">
                                            <div className="font-serif italic font-bold text-xs text-slate-900">{selectedCert.instructor}</div>
                                            <div className="text-[9px] uppercase tracking-wider text-slate-500">Lead Academic Director</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div className="flex items-center justify-end gap-3 pt-2">
                                <button 
                                    onClick={() => window.print()}
                                    className="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs flex items-center gap-1.5 shadow-md shadow-indigo-600/30 transition-all"
                                >
                                    <span className="material-symbols-outlined text-[16px]">print</span>
                                    Print Certificate
                                </button>
                                <button 
                                    onClick={() => setSelectedCert(null)}
                                    className="px-4 py-2.5 rounded-xl bg-slate-800 text-slate-300 hover:text-white font-bold text-xs"
                                >
                                    Close
                                </button>
                            </div>
                        </div>
                    </div>
                )}
            </div>
        </StudentLayout>
    );
}
