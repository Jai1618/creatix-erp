import React, { useState } from 'react';
import TeacherLayout from '@/Layouts/TeacherLayout';
import { router } from '@inertiajs/react';

export default function Checkout({ isCheckedIn = true, checkinTime = '08:45 AM', durationElapsed = '6 Hours 45 Minutes', classesConductedToday = 3, totalAssignedClasses = 4, pendingTasks = 2 }) {
    const [notes, setNotes] = useState('');
    const [isConfirmed, setIsConfirmed] = useState(false);

    const handleCheckout = (e) => {
        e.preventDefault();
        router.post('/teacher/attendance/teacher-checkout', { notes }, {
            onSuccess: () => setIsConfirmed(true)
        });
    };

    return (
        <TeacherLayout activePage="attendance.teacher-checkout" pageTitle="Teacher Shift Check-out">
            <div className="max-w-4xl mx-auto space-y-8 pb-8">
                {/* Header Banner */}
                <div className="p-6 rounded-2xl bg-gradient-to-r from-[#0F172A] via-[#1E293B] to-[#0F172A] border border-slate-700/80 shadow-lg text-center space-y-2">
                    <div className="inline-flex p-3 rounded-2xl bg-indigo-500/15 border border-indigo-500/30 text-indigo-400 mb-1">
                        <span className="material-symbols-outlined text-[32px]">logout</span>
                    </div>
                    <h2 className="text-2xl md:text-3xl font-headline font-extrabold text-white tracking-tight">
                        Conclude Daily Academic Duty
                    </h2>
                    <p className="text-slate-300 text-sm max-w-lg mx-auto">
                        Review your daily lecture completion, student attendance submissions, and clock out for today.
                    </p>
                </div>

                {/* Shift Summary Cards */}
                <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div className="p-5 rounded-2xl bg-[#0F172A] border border-slate-700/80 text-center shadow-md">
                        <span className="text-xs font-bold uppercase tracking-wider text-slate-400">Shift Check-In</span>
                        <div className="text-2xl font-mono font-bold text-white mt-1">{checkinTime}</div>
                        <span className="text-xs text-indigo-400 mt-1 block">Campus Gate 1 QR</span>
                    </div>
                    <div className="p-5 rounded-2xl bg-[#0F172A] border border-slate-700/80 text-center shadow-md">
                        <span className="text-xs font-bold uppercase tracking-wider text-slate-400">Active Shift Duration</span>
                        <div className="text-2xl font-mono font-bold text-emerald-400 mt-1">{durationElapsed}</div>
                        <span className="text-xs text-emerald-500 mt-1 block">Full Day Target Met</span>
                    </div>
                    <div className="p-5 rounded-2xl bg-[#0F172A] border border-slate-700/80 text-center shadow-md">
                        <span className="text-xs font-bold uppercase tracking-wider text-slate-400">Lectures Completed</span>
                        <div className="text-2xl font-mono font-bold text-cyan-400 mt-1">{classesConductedToday} / {totalAssignedClasses}</div>
                        <span className="text-xs text-cyan-500 mt-1 block">Attendance Synced</span>
                    </div>
                </div>

                {/* Check-Out Action Form */}
                <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl p-6 shadow-xl space-y-6">
                    <h3 className="text-base font-headline font-bold text-white">Daily Faculty Handoff & Log</h3>

                    <form onSubmit={handleCheckout} className="space-y-4">
                        <div>
                            <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">
                                Daily Summary Notes / Handover Comments (Optional)
                            </label>
                            <textarea
                                value={notes}
                                onChange={(e) => setNotes(e.target.value)}
                                rows={3}
                                placeholder="E.g. Completed React 19 State chapter for Batch FS-Nov23; assigned homework questions; Lab Alpha computers powered down..."
                                className="w-full bg-slate-900 border border-slate-700 rounded-xl p-3.5 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 resize-none"
                            />
                        </div>

                        <div className="p-4 rounded-xl bg-slate-800/60 border border-slate-700 flex items-start gap-3">
                            <span className="material-symbols-outlined text-indigo-400 text-[20px] shrink-0 mt-0.5">verified_user</span>
                            <p className="text-xs text-slate-300 leading-relaxed">
                                By clocking out, your today's attendance duration will be stamped on the ERP server and synced with payroll calculation logs.
                            </p>
                        </div>

                        <div className="pt-2 flex justify-end">
                            <button
                                type="submit"
                                className="px-8 py-3 rounded-xl bg-gradient-to-r from-red-600 to-rose-600 hover:from-red-500 hover:to-rose-500 text-white text-xs font-bold shadow-lg shadow-red-600/30 transition-all flex items-center gap-2 cursor-pointer"
                            >
                                <span className="material-symbols-outlined text-[18px]">lock_clock</span>
                                Clock Out & End Shift
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </TeacherLayout>
    );
}
