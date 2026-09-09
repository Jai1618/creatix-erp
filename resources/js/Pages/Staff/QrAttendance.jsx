import React, { useState } from 'react';
import { usePage, router } from '@inertiajs/react';
import StaffLayout from '@/Layouts/StaffLayout';

export default function QrAttendance({ user: initialUser, profile: initialProfile }) {
    const { auth } = usePage().props;
    const user = initialUser || auth?.user;
    const userName = user?.name || 'Staff Member';
    const staffId = initialProfile?.employee_id || (user?.id ? `STF-2023-${user.id}` : 'STF-2023-084');
    const dept = initialProfile?.department || 'Computer Science & IT';

    const [isScanning, setIsScanning] = useState(false);
    const [scannedSuccess, setScannedSuccess] = useState(false);

    const triggerScanSimulate = () => {
        setIsScanning(true);
        router.post('/staff/attendance/qr-scan', { token: 'qr-badge-token-' + (user?.id || 1) }, {
            preserveScroll: true,
            onSuccess: () => {
                setScannedSuccess(true);
                setIsScanning(false);
                setTimeout(() => setScannedSuccess(false), 4000);
            },
            onError: () => setIsScanning(false),
        });
    };

    return (
        <StaffLayout activePage="qr" pageTitle="Staff QR Check-in & Digital Badge">
            <div className="max-w-4xl mx-auto space-y-8">
                {/* Header */}
                <div className="text-center space-y-2">
                    <h2 className="font-headline text-3xl font-extrabold text-white tracking-tight">Digital Staff ID & Contactless Attendance</h2>
                    <p className="text-slate-300 text-sm max-w-xl mx-auto font-medium">
                        Scan your personalized digital QR badge at campus biometric terminals or kiosk cameras to record check-in instantly.
                    </p>
                </div>

                {/* Simulated Scan Alert */}
                {scannedSuccess && (
                    <div className="bg-emerald-950/90 border-2 border-emerald-500/50 text-emerald-200 p-5 rounded-2xl flex items-center justify-between shadow-2xl animate-fade-in">
                        <div className="flex items-center gap-3.5">
                            <span className="material-symbols-outlined text-3xl text-emerald-400">verified</span>
                            <div>
                                <p className="font-bold text-sm text-white">Attendance Verified & Recorded in Database!</p>
                                <p className="text-xs text-emerald-300">Logged check-in timestamp at {new Date().toLocaleTimeString()}</p>
                            </div>
                        </div>
                        <span className="px-3.5 py-1.5 bg-emerald-500 text-slate-950 font-extrabold text-xs rounded-xl uppercase tracking-wider">Success</span>
                    </div>
                )}

                {/* ID Card Box */}
                <div className="max-w-sm mx-auto bg-[#0F172A] border-2 border-slate-700 rounded-3xl overflow-hidden shadow-2xl relative group">
                    {/* Header gradient banner */}
                    <div className="h-32 bg-gradient-to-r from-cyan-600 via-blue-600 to-indigo-600 p-5 flex justify-between items-start">
                        <div>
                            <p className="text-white font-headline font-extrabold text-base tracking-wider">CREATIX ERP</p>
                            <p className="text-cyan-100 text-[10px] uppercase tracking-widest font-bold">Official Staff Pass</p>
                        </div>
                        <span className="material-symbols-outlined text-white text-2xl">school</span>
                    </div>

                    {/* Avatar Overlap */}
                    <div className="px-6 relative -mt-12 flex justify-between items-end">
                        <div className="w-22 h-22 rounded-2xl bg-[#1E293B] border-4 border-[#0F172A] flex items-center justify-center text-3xl font-extrabold text-cyan-400 shadow-2xl">
                            {userName.split(' ').map(n => n[0]).join('').slice(0,2).toUpperCase()}
                        </div>
                        <span className="px-3 py-1 bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 rounded-full text-xs font-extrabold uppercase mb-1 shadow-sm">
                            Active Duty
                        </span>
                    </div>

                    {/* Content */}
                    <div className="p-6 text-center space-y-5">
                        <div>
                            <h3 className="text-xl font-headline font-bold text-white">{userName}</h3>
                            <p className="text-xs text-cyan-400 font-bold mt-0.5">{dept}</p>
                            <p className="text-xs text-slate-300 font-mono mt-1 font-semibold">ID: {staffId}</p>
                        </div>

                        {/* QR Code Container */}
                        <div className="bg-white p-4 rounded-2xl inline-block shadow-xl mx-auto border-4 border-slate-800">
                            {/* SVG QR Code Simulation */}
                            <svg className="w-44 h-44" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect width="100" height="100" fill="white"/>
                                <path d="M10 10H40V40H10V10ZM20 20V30H30V20H20Z" fill="#0A0D14"/>
                                <path d="M60 10H90V40H60V10ZM70 20V30H80V20H70Z" fill="#0A0D14"/>
                                <path d="M10 60H40V90H10V60ZM20 70V80H30V70H20Z" fill="#0A0D14"/>
                                <rect x="45" y="10" width="10" height="10" fill="#00A3FF"/>
                                <rect x="45" y="30" width="10" height="20" fill="#0A0D14"/>
                                <rect x="60" y="50" width="30" height="10" fill="#0A0D14"/>
                                <rect x="50" y="70" width="15" height="20" fill="#00A3FF"/>
                                <rect x="75" y="70" width="15" height="15" fill="#0A0D14"/>
                            </svg>
                        </div>

                        <p className="text-xs text-slate-300 font-medium">Present this QR code to the kiosk scanner camera</p>

                        <div className="pt-2 flex gap-3">
                            <button 
                                onClick={triggerScanSimulate}
                                disabled={isScanning}
                                className="flex-1 py-3 bg-cyan-600 hover:bg-cyan-500 text-white font-extrabold text-xs rounded-xl shadow-lg shadow-cyan-950/50 transition-all flex items-center justify-center gap-2 cursor-pointer disabled:opacity-50"
                            >
                                <span className="material-symbols-outlined text-[18px]">qr_code_scanner</span>
                                {isScanning ? 'Verifying...' : 'Test Check-in'}
                            </button>
                            <button 
                                onClick={() => window.print()}
                                className="px-4 py-3 bg-slate-800 hover:bg-slate-700 text-slate-200 font-bold text-xs rounded-xl border border-slate-700 transition-all cursor-pointer"
                            >
                                Print Pass
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </StaffLayout>
    );
}
