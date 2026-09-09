import React, { useState, useEffect } from 'react';
import TeacherLayout from '@/Layouts/TeacherLayout';
import { router } from '@inertiajs/react';

export default function Student({ batches = [], selectedBatch = 'FS-Nov23', sessionCode = 'CRX-8829-LIVE', liveScannedCount = 27, totalStudentsInBatch = 32, studentsRoster = [] }) {
    const [currentBatch, setCurrentBatch] = useState(selectedBatch);
    const [viewMode, setViewMode] = useState('qr'); // 'qr' | 'manual'
    const [roster, setRoster] = useState(studentsRoster);
    const [qrTimer, setQrTimer] = useState(15);
    const [code, setCode] = useState(sessionCode);

    useEffect(() => {
        const interval = setInterval(() => {
            setQrTimer(prev => {
                if (prev <= 1) {
                    // refresh session token
                    setCode(`CRX-${Math.floor(1000 + Math.random() * 9000)}-LIVE`);
                    return 15;
                }
                return prev - 1;
            });
        }, 1000);
        return () => clearInterval(interval);
    }, []);

    const setStatus = (id, newStatus) => {
        setRoster(prev => prev.map(s => s.id === id ? { ...s, status: newStatus } : s));
    };

    const markAllPresent = () => {
        setRoster(prev => prev.map(s => ({ ...s, status: 'present', scanTime: s.scanTime || 'Manual Verified' })));
    };

    const saveManualAttendance = () => {
        router.post('/teacher/attendance/student/save', {
            batch: currentBatch,
            roster: roster,
        });
    };

    const presentCount = roster.filter(s => s.status === 'present').length;
    const lateCount = roster.filter(s => s.status === 'late').length;
    const absentCount = roster.filter(s => s.status === 'absent').length;

    return (
        <TeacherLayout activePage="attendance.student" pageTitle="Student Attendance & QR Broadcast">
            <div className="max-w-7xl mx-auto space-y-8 pb-8">
                {/* Header Banner */}
                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-6 rounded-2xl bg-gradient-to-r from-[#0F172A] via-[#1E293B] to-[#0F172A] border border-slate-700/80 shadow-lg">
                    <div>
                        <span className="text-indigo-400 text-xs font-bold uppercase tracking-wider">Classroom Attendance System</span>
                        <h2 className="text-2xl md:text-3xl font-headline font-extrabold text-white tracking-tight mt-1">
                            Student QR Code & Attendance
                        </h2>
                        <p className="text-slate-300 text-sm mt-1">Broadcast dynamic QR for smart student check-in or manually verify cohort attendance.</p>
                    </div>
                    {/* Mode Toggle */}
                    <div className="flex items-center bg-slate-900 p-1.5 rounded-2xl border border-slate-700/80 shrink-0">
                        <button
                            onClick={() => setViewMode('qr')}
                            className={`flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all cursor-pointer ${
                                viewMode === 'qr'
                                    ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/30'
                                    : 'text-slate-400 hover:text-white'
                            }`}
                        >
                            <span className="material-symbols-outlined text-[18px]">qr_code_2</span>
                            Projector QR Mode
                        </button>
                        <button
                            onClick={() => setViewMode('manual')}
                            className={`flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all cursor-pointer ${
                                viewMode === 'manual'
                                    ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/30'
                                    : 'text-slate-400 hover:text-white'
                            }`}
                        >
                            <span className="material-symbols-outlined text-[18px]">checklist</span>
                            Manual Roster
                        </button>
                    </div>
                </div>

                {/* Batch Selector & Live KPI Bar */}
                <div className="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-[#0F172A] p-4 rounded-2xl border border-slate-700/80">
                    <div className="flex items-center gap-3">
                        <span className="text-xs font-bold text-slate-400 uppercase tracking-wider">Select Cohort:</span>
                        <div className="flex items-center gap-2 overflow-x-auto">
                            {batches.map((b) => (
                                <button
                                    key={b.id}
                                    onClick={() => setCurrentBatch(b.id)}
                                    className={`px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all cursor-pointer ${
                                        currentBatch === b.id
                                            ? 'bg-indigo-500/20 text-indigo-300 border border-indigo-500/40 shadow-sm'
                                            : 'bg-slate-800 border border-slate-700 text-slate-400 hover:text-white'
                                    }`}
                                >
                                    {b.name}
                                </button>
                            ))}
                        </div>
                    </div>
                    {/* Counter badges */}
                    <div className="flex items-center gap-2 text-xs font-bold">
                        <span className="px-3 py-1 rounded-xl bg-emerald-500/15 text-emerald-300 border border-emerald-500/30">
                            {presentCount} Present
                        </span>
                        <span className="px-3 py-1 rounded-xl bg-amber-500/15 text-amber-300 border border-amber-500/30">
                            {lateCount} Late
                        </span>
                        <span className="px-3 py-1 rounded-xl bg-red-500/15 text-red-300 border border-red-500/30">
                            {absentCount} Absent
                        </span>
                    </div>
                </div>

                {/* VIEW 1: QR Broadcast Mode */}
                {viewMode === 'qr' && (
                    <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        {/* Left 2 Cols: QR Projector Display */}
                        <div className="lg:col-span-2 bg-[#0F172A] border border-slate-700/80 rounded-2xl p-8 shadow-xl flex flex-col items-center justify-center text-center space-y-6">
                            <div className="space-y-1">
                                <span className="text-xs uppercase font-bold text-indigo-400 tracking-wider">Classroom Live Broadcaster</span>
                                <h3 className="text-2xl font-headline font-bold text-white">Scan with Creatix Student App</h3>
                                <p className="text-xs text-slate-400">Position this screen on the classroom projector</p>
                            </div>

                            {/* Rotating QR Box */}
                            <div className="relative p-6 bg-white rounded-3xl shadow-2xl shadow-indigo-500/20 border-4 border-indigo-500/50 group">
                                <div className="w-56 h-56 bg-slate-950 rounded-2xl flex flex-col items-center justify-center p-4 relative overflow-hidden">
                                    {/* QR Visual Pattern Simulation */}
                                    <div className="grid grid-cols-6 gap-2 w-full h-full p-2">
                                        {Array.from({ length: 36 }).map((_, i) => (
                                            <div 
                                                key={i} 
                                                className={`rounded-sm transition-all duration-500 ${
                                                    (i % 3 === 0 || i % 7 === 0 || i < 6 || i % 6 === 0) 
                                                        ? 'bg-indigo-400' 
                                                        : 'bg-slate-800'
                                                }`}
                                            ></div>
                                        ))}
                                    </div>
                                    <div className="absolute inset-0 flex items-center justify-center">
                                        <div className="p-3 rounded-2xl bg-white shadow-lg">
                                            <span className="material-symbols-outlined text-indigo-600 text-[28px]">qr_code_2</span>
                                        </div>
                                    </div>
                                </div>
                                <div className="absolute -top-3 -right-3 px-3 py-1 rounded-full bg-slate-900 border border-indigo-500 text-indigo-300 font-mono text-[11px] font-bold shadow-lg">
                                    Rotates in {qrTimer}s
                                </div>
                            </div>

                            {/* Session Passcode Fallback */}
                            <div className="p-4 rounded-2xl bg-slate-800/80 border border-slate-700 max-w-sm w-full space-y-1">
                                <span className="text-[11px] text-slate-400 font-bold uppercase tracking-wider">Manual Attendance Passcode</span>
                                <div className="text-2xl font-mono font-extrabold text-indigo-300 tracking-widest">{code}</div>
                                <span className="text-[10px] text-slate-500 block">Valid only for active session in Room Lab Alpha</span>
                            </div>
                        </div>

                        {/* Right 1 Col: Live Scan Stream */}
                        <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl p-5 shadow-lg space-y-4">
                            <div className="flex items-center justify-between pb-3 border-b border-slate-800">
                                <div>
                                    <h4 className="text-sm font-headline font-bold text-white">Live Check-in Stream</h4>
                                    <span className="text-xs text-slate-400">{liveScannedCount} of {totalStudentsInBatch} checked in</span>
                                </div>
                                <span className="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-ping"></span>
                            </div>

                            <div className="space-y-2.5 max-h-[420px] overflow-y-auto pr-1">
                                {roster.filter(s => s.status === 'present').map((s) => (
                                    <div key={s.id} className="p-3 rounded-xl bg-slate-800/60 border border-slate-700/60 flex items-center justify-between">
                                        <div className="flex items-center gap-2.5">
                                            <div className="w-7 h-7 rounded-lg bg-emerald-500/20 text-emerald-300 font-bold flex items-center justify-center text-[10px]">
                                                {s.name.split(' ').map(n=>n[0]).join('')}
                                            </div>
                                            <div>
                                                <div className="text-xs font-bold text-white">{s.name}</div>
                                                <div className="text-[10px] text-slate-400 font-mono">{s.roll}</div>
                                            </div>
                                        </div>
                                        <span className="text-[11px] font-mono text-emerald-400 font-semibold">{s.scanTime || '09:00 AM'}</span>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </div>
                )}

                {/* VIEW 2: Manual Roster Marking Mode */}
                {viewMode === 'manual' && (
                    <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl shadow-lg p-5 space-y-4">
                        <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-800">
                            <div>
                                <h3 className="text-base font-headline font-bold text-white">Interactive Roster Grid</h3>
                                <p className="text-xs text-slate-400">Click status buttons to mark or adjust attendance manually</p>
                            </div>
                            <div className="flex items-center gap-2">
                                <button
                                    onClick={markAllPresent}
                                    className="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 border border-slate-700 text-xs font-bold text-slate-200 transition-all cursor-pointer"
                                >
                                    Mark All Present
                                </button>
                                <button
                                    onClick={saveManualAttendance}
                                    className="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold transition-all shadow-md shadow-indigo-600/30 cursor-pointer"
                                >
                                    Save Changes
                                </button>
                            </div>
                        </div>

                        <div className="overflow-x-auto">
                            <table className="w-full text-left text-xs border-collapse">
                                <thead>
                                    <tr className="bg-slate-800/80 text-slate-300 font-bold uppercase tracking-wider border-b border-slate-700">
                                        <th className="p-3.5">Roll No</th>
                                        <th className="p-3.5">Student Name</th>
                                        <th className="p-3.5">Check-in Timestamp</th>
                                        <th className="p-3.5 text-center">Status</th>
                                        <th className="p-3.5 text-right">Attendance Action</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-slate-800">
                                    {roster.map((s) => (
                                        <tr key={s.id} className="hover:bg-slate-800/40 transition-colors">
                                            <td className="p-3.5 font-mono font-semibold text-slate-400">{s.roll}</td>
                                            <td className="p-3.5 font-bold text-white">{s.name}</td>
                                            <td className="p-3.5 font-mono text-slate-400">{s.scanTime || 'Not recorded'}</td>
                                            <td className="p-3.5 text-center">
                                                <span className={`px-2.5 py-1 rounded-full text-[10px] font-bold capitalize ${
                                                    s.status === 'present' ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-500/30' :
                                                    s.status === 'late' ? 'bg-amber-500/15 text-amber-300 border border-amber-500/30' :
                                                    'bg-red-500/15 text-red-300 border border-red-500/30'
                                                }`}>
                                                    {s.status}
                                                </span>
                                            </td>
                                            <td className="p-3.5 text-right">
                                                <div className="inline-flex items-center gap-1 bg-slate-900 p-1 rounded-xl border border-slate-800">
                                                    <button 
                                                        onClick={() => setStatus(s.id, 'present')}
                                                        className={`px-3 py-1 rounded-lg text-xs font-bold transition-all cursor-pointer ${
                                                            s.status === 'present' ? 'bg-emerald-600 text-white' : 'text-slate-400 hover:text-white'
                                                        }`}
                                                    >
                                                        Present
                                                    </button>
                                                    <button 
                                                        onClick={() => setStatus(s.id, 'late')}
                                                        className={`px-3 py-1 rounded-lg text-xs font-bold transition-all cursor-pointer ${
                                                            s.status === 'late' ? 'bg-amber-600 text-white' : 'text-slate-400 hover:text-white'
                                                        }`}
                                                    >
                                                        Late
                                                    </button>
                                                    <button 
                                                        onClick={() => setStatus(s.id, 'absent')}
                                                        className={`px-3 py-1 rounded-lg text-xs font-bold transition-all cursor-pointer ${
                                                            s.status === 'absent' ? 'bg-red-600 text-white' : 'text-slate-400 hover:text-white'
                                                        }`}
                                                    >
                                                        Absent
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    </div>
                )}
            </div>
        </TeacherLayout>
    );
}
