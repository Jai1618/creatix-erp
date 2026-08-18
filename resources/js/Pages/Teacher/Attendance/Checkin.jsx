import React, { useState } from 'react';
import TeacherLayout from '@/Layouts/TeacherLayout';

export default function Checkin() {
    const [checkedIn, setCheckedIn] = useState(false);
    const [time, setTime] = useState('');

    const handleCheckin = () => {
        setCheckedIn(true);
        setTime(new Date().toLocaleTimeString());
    };

    return (
        <TeacherLayout activePage="attendance.teacher-checkin" pageTitle="Teacher QR Check-In">
            <div className="max-w-xl mx-auto text-center py-8">
                <h2 className="font-headline text-2xl font-bold text-white mb-2">Teacher Attendance Check-In</h2>
                <p className="text-slate-400 text-sm mb-8">Scan QR code or click below to mark your daily check-in</p>

                <div className="glass-card rounded-2xl p-8 max-w-sm mx-auto flex flex-col items-center">
                    <div className="w-48 h-48 bg-white p-3 rounded-xl shadow-2xl mb-6 flex items-center justify-center border border-indigo-500/30">
                        <span className="material-symbols-outlined text-[140px] text-slate-900">qr_code_2</span>
                    </div>

                    {checkedIn ? (
                        <div className="p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 w-full mb-4">
                            <span className="material-symbols-outlined text-2xl block mb-1">check_circle</span>
                            <div className="font-bold text-sm">Checked In Successfully!</div>
                            <div className="text-xs text-slate-400 mt-1">Time: {time}</div>
                        </div>
                    ) : (
                        <button onClick={handleCheckin} className="w-full py-3 bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-sm rounded-xl shadow-lg shadow-indigo-500/30 transition-all flex items-center justify-center gap-2">
                            <span className="material-symbols-outlined">login</span> Confirm Check-In
                        </button>
                    )}
                </div>
            </div>
        </TeacherLayout>
    );
}
