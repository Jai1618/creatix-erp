import React, { useState } from 'react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function QrAttendance() {
    const [isGenQROpen, setIsGenQROpen] = useState(false);

    return (
        <AdminLayout activePage="qr-attendance" pageTitle="QR Check-In Attendance">
            <div className="flex items-center justify-between mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">QR Check-In / Check-Out</h2>
                    <p className="text-slate-400 text-sm mt-1">Staff attendance via dynamic QR codes (5-minute validity)</p>
                </div>
                <button
                    onClick={() => setIsGenQROpen(true)}
                    className="flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all"
                >
                    <span className="material-symbols-outlined text-[16px]">qr_code_2</span>Generate QR
                </button>
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                {/* QR Panel */}
                <div className="glass-card rounded-2xl p-6 flex flex-col items-center justify-center text-center">
                    <h4 className="font-headline font-bold text-white mb-2">Today's Live QR Code</h4>
                    <p className="text-xs text-slate-500 mb-5">Refreshes every 5 minutes · Valid for staff only</p>
                    <div className="w-48 h-48 bg-[#1A1A2E] border border-white/10 rounded-2xl flex items-center justify-center mb-4">
                        <div className="grid grid-cols-7 gap-0.5 p-3">
                            {Array.from({ length: 49 }).map((_, i) => (
                                <div key={i} className={`w-4 h-4 rounded-sm ${i % 2 === 0 ? 'bg-indigo-600' : 'bg-white/5'}`}></div>
                            ))}
                        </div>
                    </div>
                    <div className="flex items-center gap-2 px-3 py-1.5 bg-amber-500/10 border border-amber-500/20 rounded-full text-amber-400 text-xs font-bold mb-4">
                        <span className="material-symbols-outlined text-sm animate-pulse">timer</span>Expires in: <span>04:32</span>
                    </div>
                    <button className="flex items-center gap-2 px-4 py-2 bg-[#1A1A2E] border border-white/10 text-slate-300 text-sm font-semibold rounded-lg hover:bg-white/5 transition-all">
                        <span className="material-symbols-outlined text-[16px]">refresh</span>Refresh QR
                    </button>
                </div>

                {/* Scan Log */}
                <div className="glass-card rounded-2xl p-6">
                    <h4 className="font-headline font-bold text-white mb-4">Today's Staff Scan Log</h4>
                    <div className="space-y-3 max-h-72 overflow-y-auto">
                        {[
                            ['Dr. Rajesh Kumar', '10:02 AM', 'Check-In', 'emerald'],
                            ['Prof. Anita Sharma', '10:15 AM', 'Check-In', 'emerald'],
                            ['Vikram Singh', '10:30 AM', 'Check-In', 'emerald'],
                            ['Ms. Priya Nair', 'Not Scanned', '—', 'red'],
                            ['Rajan Mehta', '11:00 AM', 'Check-In', 'emerald'],
                        ].map(([name, time, type, c], idx) => (
                            <div key={idx} className="flex items-center justify-between py-2.5 border-b border-white/5">
                                <div className="flex items-center gap-3">
                                    <div className={`w-8 h-8 rounded-full bg-${c}-500/15 flex items-center justify-center text-xs font-bold text-${c}-400`}>
                                        {name.substring(0, 1).toUpperCase()}
                                    </div>
                                    <div>
                                        <p className="text-sm font-bold text-white">{name}</p>
                                        <p className="text-xs text-slate-500">{time}</p>
                                    </div>
                                </div>
                                <span className={`px-2 py-0.5 text-xs font-bold rounded-full bg-${c}-500/10 text-${c}-400`}>{type}</span>
                            </div>
                        ))}
                    </div>
                </div>
            </div>

            {/* MODAL */}
            {isGenQROpen && (
                <div className="fixed inset-0 z-[60] flex items-center justify-center p-4">
                    <div className="modal-backdrop absolute inset-0 bg-black/60" onClick={() => setIsGenQROpen(false)}></div>
                    <div className="relative w-full max-w-sm bg-[#16213E] border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up text-center p-6">
                        <div className="w-12 h-12 bg-indigo-500/10 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span className="material-symbols-outlined text-indigo-400 text-2xl">qr_code_2</span>
                        </div>
                        <h3 className="font-headline font-bold text-white text-lg mb-2">Generate New QR</h3>
                        <p className="text-slate-400 text-sm mb-5">This will invalidate the current QR code and generate a new one valid for 5 minutes.</p>
                        <div className="flex gap-3">
                            <button onClick={() => setIsGenQROpen(false)} className="flex-1 py-2.5 text-sm font-semibold text-slate-400 hover:text-white border border-white/10 rounded-lg">Cancel</button>
                            <button onClick={() => setIsGenQROpen(false)} className="flex-1 py-2.5 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Generate</button>
                        </div>
                    </div>
                </div>
            )}
        </AdminLayout>
    );
}
