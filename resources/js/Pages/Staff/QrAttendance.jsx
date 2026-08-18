import React, { useState } from 'react';
import { usePage } from '@inertiajs/react';
import StaffLayout from '@/Layouts/StaffLayout';

export default function QrAttendance() {
    const { auth } = usePage().props;
    const user = auth?.user;
    const userName = user?.name || 'Rahul Verma';
    const staffId = user?.id ? `STF-2023-${user.id}` : 'STF-2023-084';
    const dept = 'Computer Science & IT';

    const [scannedSuccess, setScannedSuccess] = useState(false);

    const triggerScanSimulate = () => {
        setScannedSuccess(true);
        setTimeout(() => setScannedSuccess(false), 3500);
    };

    return (
        <StaffLayout activePage="qr" pageTitle="Staff QR Check-in & Digital Badge">
            <div className="max-w-4xl mx-auto space-y-8">
                {/* Header */}
                <div className="text-center space-y-2">
                    <h2 className="font-headline text-3xl font-bold text-white">Digital Staff ID & QR Attendance</h2>
                    <p className="text-slate-400 text-sm max-w-xl mx-auto">
                        Scan your personalized QR badge at campus biometric terminals or kiosk cameras to record check-in instantly.
                    </p>
                </div>

                {/* Simulated Scan Alert */}
                {scannedSuccess && (
                    <div className="bg-emerald-500/20 border border-emerald-500/30 text-emerald-300 p-4 rounded-xl flex items-center justify-between shadow-2xl animate-fade-in">
                        <div className="flex items-center gap-3">
                            <span className="material-symbols-outlined text-2xl text-emerald-400">verified</span>
                            <div>
                                <p className="font-bold text-sm">Attendance Verified!</p>
                                <p className="text-xs text-emerald-200">Logged check-in time at {new Date().toLocaleTimeString()}</p>
                            </div>
                        </div>
                        <span className="px-3 py-1 bg-emerald-500 text-black font-bold text-xs rounded-lg uppercase">Success</span>
                    </div>
                )}

                {/* ID Card Box */}
                <div className="max-w-sm mx-auto glass-card rounded-2xl overflow-hidden border border-white/10 shadow-2xl relative group">
                    {/* Header gradient banner */}
                    <div className="h-28 bg-gradient-to-r from-indigo-600 via-purple-600 to-cyan-600 p-4 flex justify-between items-start">
                        <div>
                            <p className="text-white font-headline font-bold text-sm tracking-wider">CREATIX ERP</p>
                            <p className="text-indigo-200 text-[10px] uppercase tracking-widest font-semibold">Official Staff Pass</p>
                        </div>
                        <span className="material-symbols-outlined text-white/80">widgets</span>
                    </div>

                    {/* Avatar Overlap */}
                    <div className="px-6 relative -mt-10 flex justify-between items-end">
                        <div className="w-20 h-20 rounded-2xl bg-[#16213E] border-2 border-indigo-400 flex items-center justify-center text-2xl font-bold text-indigo-400 shadow-xl">
                            {userName.split(' ').map(n => n[0]).join('').slice(0,2).toUpperCase()}
                        </div>
                        <span className="px-2.5 py-1 bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 rounded-full text-[10px] font-bold uppercase mb-1">
                            Active Duty
                        </span>
                    </div>

                    {/* Content */}
                    <div className="p-6 text-center space-y-4">
                        <div>
                            <h3 className="text-xl font-headline font-bold text-white">{userName}</h3>
                            <p className="text-xs text-indigo-400 font-semibold">{dept}</p>
                            <p className="text-[11px] text-slate-500 font-mono mt-0.5">ID: {staffId}</p>
                        </div>

                        {/* QR Code Container */}
                        <div className="bg-white p-4 rounded-xl inline-block shadow-inner mx-auto">
                            {/* SVG QR Code Simulation */}
                            <svg className="w-40 h-40" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect width="100" height="100" fill="white"/>
                                <path d="M10 10H40V40H10V10ZM20 20V30H30V20H20Z" fill="#0F0F1A"/>
                                <path d="M60 10H90V40H60V10ZM70 20V30H80V20H70Z" fill="#0F0F1A"/>
                                <path d="M10 60H40V90H10V60ZM20 70V80H30V70H20Z" fill="#0F0F1A"/>
                                <rect x="45" y="10" width="10" height="10" fill="#6366F1"/>
                                <rect x="45" y="30" width="10" height="20" fill="#0F0F1A"/>
                                <rect x="60" y="50" width="30" height="10" fill="#0F0F1A"/>
                                <rect x="50" y="70" width="15" height="20" fill="#6366F1"/>
                                <rect x="75" y="70" width="15" height="15" fill="#0F0F1A"/>
                            </svg>
                        </div>

                        <p className="text-xs text-slate-400">Present this QR code to the scanner camera</p>

                        <div className="pt-2 flex gap-3">
                            <button 
                                onClick={triggerScanSimulate}
                                className="flex-1 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs rounded-xl shadow-lg shadow-indigo-500/20 transition-all flex items-center justify-center gap-1.5 cursor-pointer"
                            >
                                <span className="material-symbols-outlined text-[16px]">qr_code_scanner</span>
                                Test Check-in
                            </button>
                            <button 
                                onClick={() => window.print()}
                                className="px-4 py-2.5 bg-white/5 hover:bg-white/10 text-slate-300 font-semibold text-xs rounded-xl border border-white/10 transition-all"
                            >
                                Print
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </StaffLayout>
    );
}
