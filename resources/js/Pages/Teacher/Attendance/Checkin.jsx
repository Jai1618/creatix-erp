import React, { useState, useEffect } from 'react';
import TeacherLayout from '@/Layouts/TeacherLayout';
import { router } from '@inertiajs/react';

export default function Checkin({ isCheckedIn = true, todayCheckinTime = '08:45:12 AM', facultyId = 'FAC-2024-8841', department = 'Computer Science & Engineering', roomAssigned = 'Staff Cabin 14 (Floor 2)', recentPunchLogs = [] }) {
    const [currentTime, setCurrentTime] = useState('');
    const [isScanning, setIsScanning] = useState(false);
    const [manualToken, setManualToken] = useState('');
    const [scanSuccess, setScanSuccess] = useState(false);

    useEffect(() => {
        const updateClock = () => {
            const now = new Date();
            setCurrentTime(now.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', second: '2-digit' }));
        };
        updateClock();
        const timer = setInterval(updateClock, 1000);
        return () => clearInterval(timer);
    }, []);

    const simulateScan = () => {
        setIsScanning(true);
        setTimeout(() => {
            setIsScanning(false);
            setScanSuccess(true);
            router.post('/teacher/attendance/teacher-checkin', { token: 'CAMPUS-GATE1-FACULTY-QR' });
        }, 1800);
    };

    const handleManualSubmit = (e) => {
        e.preventDefault();
        if (!manualToken) return;
        router.post('/teacher/attendance/teacher-checkin', { token: manualToken });
        setManualToken('');
    };

    return (
        <TeacherLayout activePage="attendance.teacher-checkin" pageTitle="Teacher QR Check-in">
            <div className="max-w-7xl mx-auto space-y-8 pb-8">
                {/* Header Banner */}
                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-6 rounded-2xl bg-gradient-to-r from-[#0F172A] via-[#1E293B] to-[#0F172A] border border-slate-700/80 shadow-lg">
                    <div>
                        <span className="text-indigo-400 text-xs font-bold uppercase tracking-wider">Campus Biometrics & Geofenced Punch</span>
                        <h2 className="text-2xl md:text-3xl font-headline font-extrabold text-white tracking-tight mt-1">
                            Teacher Attendance Check-In
                        </h2>
                        <p className="text-slate-300 text-sm mt-1">Scan campus gate QR code or authenticate with your faculty terminal token.</p>
                    </div>
                    {/* Live Clock Badge */}
                    <div className="px-5 py-2.5 rounded-2xl bg-slate-900 border border-indigo-500/30 text-center shrink-0">
                        <span className="text-[10px] uppercase font-bold text-slate-400 block tracking-wider">Campus Standard Time</span>
                        <span className="text-xl font-mono font-extrabold text-indigo-300">{currentTime || '09:00:00 AM'}</span>
                    </div>
                </div>

                <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    {/* Left 2 Cols: Scanner Viewfinder & Verification */}
                    <div className="lg:col-span-2 space-y-6">
                        <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl p-6 shadow-xl space-y-6">
                            <div className="flex justify-between items-center pb-4 border-b border-slate-800">
                                <div>
                                    <h3 className="text-base font-headline font-bold text-white">QR Code Scanner Viewfinder</h3>
                                    <p className="text-xs text-slate-400">Position the campus kiosk QR code within the frame</p>
                                </div>
                                <span className="px-3 py-1 rounded-full text-xs font-bold bg-indigo-500/10 text-indigo-400 border border-indigo-500/20">
                                    Camera Ready
                                </span>
                            </div>

                            {/* Camera Viewfinder Box */}
                            <div className="relative w-full max-w-md mx-auto aspect-square rounded-3xl bg-slate-950 border-2 border-indigo-500/40 p-6 flex flex-col items-center justify-center overflow-hidden shadow-2xl group">
                                {/* Corner Framing Marks */}
                                <div className="absolute top-4 left-4 w-8 h-8 border-t-4 border-l-4 border-indigo-400 rounded-tl-lg"></div>
                                <div className="absolute top-4 right-4 w-8 h-8 border-t-4 border-r-4 border-indigo-400 rounded-tr-lg"></div>
                                <div className="absolute bottom-4 left-4 w-8 h-8 border-b-4 border-l-4 border-indigo-400 rounded-bl-lg"></div>
                                <div className="absolute bottom-4 right-4 w-8 h-8 border-b-4 border-r-4 border-indigo-400 rounded-br-lg"></div>

                                {/* Animated Laser Scanline */}
                                {isScanning && (
                                    <div className="absolute inset-x-0 h-1 bg-gradient-to-r from-transparent via-cyan-400 to-transparent shadow-[0_0_15px_rgba(6,182,212,1)] animate-bounce"></div>
                                )}

                                {/* Center Target */}
                                <div className="p-6 rounded-2xl bg-indigo-500/10 border border-indigo-500/30 flex flex-col items-center gap-3 text-center">
                                    <span className="material-symbols-outlined text-indigo-400 text-[48px] animate-pulse">qr_code_scanner</span>
                                    <p className="text-xs font-medium text-slate-300">
                                        {isScanning ? 'Verifying faculty token on server...' : 'Align Campus Gate QR Code Here'}
                                    </p>
                                </div>

                                <div className="absolute bottom-6 inset-x-6 flex justify-center">
                                    <button
                                        onClick={simulateScan}
                                        disabled={isScanning}
                                        className="px-6 py-2.5 rounded-xl bg-gradient-to-r from-indigo-600 to-cyan-600 hover:from-indigo-500 hover:to-cyan-500 text-white text-xs font-bold shadow-lg shadow-indigo-600/30 transition-all cursor-pointer flex items-center gap-2"
                                    >
                                        <span className="material-symbols-outlined text-[18px]">camera_alt</span>
                                        {isScanning ? 'Scanning...' : 'Simulate Live Scan'}
                                    </button>
                                </div>
                            </div>

                            {/* Manual Punch Form */}
                            <form onSubmit={handleManualSubmit} className="pt-4 border-t border-slate-800 flex flex-col sm:flex-row gap-3">
                                <input
                                    type="text"
                                    value={manualToken}
                                    onChange={(e) => setManualToken(e.target.value)}
                                    placeholder="Enter manual 6-digit punch token from kiosk..."
                                    className="flex-1 bg-slate-900 border border-slate-700 rounded-xl px-4 py-2.5 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 font-mono"
                                />
                                <button
                                    type="submit"
                                    className="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 border border-slate-700 text-white text-xs font-bold transition-all cursor-pointer"
                                >
                                    Verify Code
                                </button>
                            </form>
                        </div>
                    </div>

                    {/* Right 1 Col: Faculty Dossier & Logs */}
                    <div className="space-y-6">
                        {/* Profile Status Card */}
                        <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl p-5 shadow-lg space-y-4">
                            <h3 className="text-sm font-headline font-bold text-white uppercase tracking-wider">Faculty Details</h3>
                            <div className="space-y-2.5 text-xs">
                                <div className="flex justify-between py-1.5 border-b border-slate-800">
                                    <span className="text-slate-400">Faculty ID:</span>
                                    <span className="font-mono font-bold text-indigo-300">{facultyId}</span>
                                </div>
                                <div className="flex justify-between py-1.5 border-b border-slate-800">
                                    <span className="text-slate-400">Department:</span>
                                    <span className="font-semibold text-slate-200">{department}</span>
                                </div>
                                <div className="flex justify-between py-1.5 border-b border-slate-800">
                                    <span className="text-slate-400">Cabin Room:</span>
                                    <span className="font-semibold text-slate-200">{roomAssigned}</span>
                                </div>
                                <div className="flex justify-between py-1.5">
                                    <span className="text-slate-400">Today's Check-In:</span>
                                    <span className="font-mono font-bold text-emerald-400">{todayCheckinTime}</span>
                                </div>
                            </div>
                        </div>

                        {/* Recent Punch History */}
                        <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl p-5 shadow-lg space-y-3">
                            <h3 className="text-sm font-headline font-bold text-white uppercase tracking-wider flex items-center gap-2">
                                <span className="material-symbols-outlined text-indigo-400 text-[18px]">history</span>
                                Recent Punch Logs
                            </h3>
                            <div className="space-y-2.5">
                                {recentPunchLogs.map((log, i) => (
                                    <div key={i} className="p-3 rounded-xl bg-slate-800/60 border border-slate-700/60 space-y-1">
                                        <div className="flex justify-between items-center">
                                            <span className="text-xs font-bold text-white">{log.date}</span>
                                            <span className="text-[10px] font-mono text-emerald-300 bg-emerald-500/10 px-2 py-0.5 rounded-full border border-emerald-500/20 font-bold">
                                                {log.inTime}
                                            </span>
                                        </div>
                                        <div className="text-[11px] text-slate-400 flex items-center justify-between">
                                            <span>Out: {log.outTime}</span>
                                            <span className="text-slate-500 text-[10px]">{log.mode}</span>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </TeacherLayout>
    );
}
