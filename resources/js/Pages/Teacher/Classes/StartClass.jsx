import React, { useState, useEffect } from 'react';
import TeacherLayout from '@/Layouts/TeacherLayout';
import { router } from '@inertiajs/react';

export default function StartClass({ activeBatch = {}, curriculumChecklist = [], students = [] }) {
    const [secondsElapsed, setSecondsElapsed] = useState(1420); // 23 mins 40 sec
    const [isTimerRunning, setIsTimerRunning] = useState(true);
    const [checklist, setChecklist] = useState(curriculumChecklist);
    const [studentList, setStudentList] = useState(students);
    const [sessionNotes, setSessionNotes] = useState('Covered React 19 Action hooks and custom state reducers. Assigned homework challenge #4.');
    const [isEndModalOpen, setIsEndModalOpen] = useState(false);

    useEffect(() => {
        let interval = null;
        if (isTimerRunning) {
            interval = setInterval(() => setSecondsElapsed(prev => prev + 1), 1000);
        }
        return () => clearInterval(interval);
    }, [isTimerRunning]);

    const formatTime = (totalSeconds) => {
        const hrs = Math.floor(totalSeconds / 3600);
        const mins = Math.floor((totalSeconds % 3600) / 60);
        const secs = totalSeconds % 60;
        return `${hrs > 0 ? `${hrs}:` : ''}${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
    };

    const toggleChecklistItem = (id) => {
        setChecklist(prev => prev.map(item => item.id === id ? { ...item, done: !item.done } : item));
    };

    const setStudentStatus = (id, newStatus) => {
        setStudentList(prev => prev.map(s => s.id === id ? { ...s, status: newStatus } : s));
    };

    const handleEndSession = () => {
        router.post('/teacher/classes/end-session', {
            batchId: activeBatch.id,
            durationSeconds: secondsElapsed,
            notes: sessionNotes,
            students: studentList,
        }, {
            onSuccess: () => {
                setIsEndModalOpen(false);
            }
        });
    };

    const presentCount = studentList.filter(s => s.status === 'Present').length;
    const absentCount = studentList.filter(s => s.status === 'Absent').length;
    const lateCount = studentList.filter(s => s.status === 'Late').length;

    return (
        <TeacherLayout activePage="classes.start" pageTitle="Live Class Session Cockpit">
            <div className="max-w-7xl mx-auto space-y-8 pb-8">
                {/* Live Class Header Banner */}
                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-6 rounded-2xl bg-gradient-to-r from-[#0F172A] via-[#1E293B] to-[#0F172A] border border-indigo-500/40 shadow-xl shadow-indigo-950/40">
                    <div className="space-y-1">
                        <div className="flex items-center gap-2">
                            <span className="px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 text-[11px] font-bold flex items-center gap-1.5 animate-pulse">
                                <span className="w-2 h-2 rounded-full bg-emerald-400"></span>
                                Live Lecture In Session
                            </span>
                            <span className="text-slate-400 text-xs font-mono">Token: {activeBatch.sessionToken}</span>
                        </div>
                        <h2 className="text-2xl md:text-3xl font-headline font-extrabold text-white tracking-tight">
                            {activeBatch.name} • {activeBatch.subject}
                        </h2>
                        <p className="text-slate-300 text-xs font-medium flex items-center gap-2">
                            <span className="material-symbols-outlined text-[16px] text-slate-400">room</span>
                            {activeBatch.room} • {activeBatch.plannedDuration} Session
                        </p>
                    </div>

                    {/* Timer & Controls */}
                    <div className="flex flex-wrap items-center gap-3 shrink-0">
                        <div className="px-5 py-2.5 rounded-xl bg-slate-900 border border-indigo-500/40 text-center shadow-inner">
                            <span className="text-[10px] uppercase font-bold text-slate-400 tracking-wider block">Elapsed Time</span>
                            <span className="text-2xl font-mono font-extrabold text-indigo-300 tracking-widest">{formatTime(secondsElapsed)}</span>
                        </div>
                        <button 
                            onClick={() => setIsTimerRunning(!isTimerRunning)}
                            className="px-3.5 py-3 rounded-xl bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-300 hover:text-white transition-all cursor-pointer"
                            title={isTimerRunning ? 'Pause Session' : 'Resume Session'}
                        >
                            <span className="material-symbols-outlined text-[20px]">{isTimerRunning ? 'pause' : 'play_arrow'}</span>
                        </button>
                        <button 
                            onClick={() => setIsEndModalOpen(true)}
                            className="px-5 py-3 rounded-xl bg-red-600 hover:bg-red-500 text-white text-xs font-bold shadow-lg shadow-red-600/30 transition-all flex items-center gap-1.5 cursor-pointer"
                        >
                            <span className="material-symbols-outlined text-[18px]">stop_circle</span>
                            End Class
                        </button>
                    </div>
                </div>

                {/* Main 2-Column Layout: Left Roster & Attendance (2 cols) + Right Checklist & Notes (1 col) */}
                <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    {/* Left: Student Attendance Live Roster */}
                    <div className="lg:col-span-2 space-y-6">
                        <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl shadow-lg p-5">
                            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                                <div>
                                    <h3 className="text-base font-headline font-bold text-white">Live Student Roster</h3>
                                    <p className="text-xs text-slate-400">Mark or verify attendance for this session</p>
                                </div>
                                {/* Live counters */}
                                <div className="flex items-center gap-2">
                                    <span className="px-3 py-1 rounded-xl bg-emerald-500/15 text-emerald-300 text-xs font-bold border border-emerald-500/30">
                                        {presentCount} Present
                                    </span>
                                    <span className="px-3 py-1 rounded-xl bg-amber-500/15 text-amber-300 text-xs font-bold border border-amber-500/30">
                                        {lateCount} Late
                                    </span>
                                    <span className="px-3 py-1 rounded-xl bg-red-500/15 text-red-300 text-xs font-bold border border-red-500/30">
                                        {absentCount} Absent
                                    </span>
                                </div>
                            </div>

                            <div className="overflow-x-auto">
                                <table className="w-full text-left text-xs border-collapse">
                                    <thead>
                                        <tr className="bg-slate-800/80 text-slate-300 font-bold uppercase tracking-wider border-b border-slate-700">
                                            <th className="p-3">Roll No</th>
                                            <th className="p-3">Student</th>
                                            <th className="p-3">Scan Time</th>
                                            <th className="p-3 text-center">Status</th>
                                            <th className="p-3 text-right">Quick Toggle</th>
                                        </tr>
                                    </thead>
                                    <tbody className="divide-y divide-slate-800">
                                        {studentList.map((s) => (
                                            <tr key={s.id} className="hover:bg-slate-800/40 transition-colors">
                                                <td className="p-3 font-mono font-semibold text-slate-400">{s.rollNo}</td>
                                                <td className="p-3">
                                                    <div className="flex items-center gap-2.5">
                                                        <div className="w-7 h-7 rounded-lg bg-indigo-500/20 text-indigo-300 font-bold flex items-center justify-center text-[10px]">
                                                            {s.avatar}
                                                        </div>
                                                        <span className="font-bold text-white text-xs">{s.name}</span>
                                                    </div>
                                                </td>
                                                <td className="p-3 font-mono text-slate-400">{s.time}</td>
                                                <td className="p-3 text-center">
                                                    <span className={`px-2.5 py-0.5 rounded-full text-[10px] font-bold ${
                                                        s.status === 'Present' ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-500/30' :
                                                        s.status === 'Late' ? 'bg-amber-500/15 text-amber-300 border border-amber-500/30' :
                                                        'bg-red-500/15 text-red-300 border border-red-500/30'
                                                    }`}>
                                                        {s.status}
                                                    </span>
                                                </td>
                                                <td className="p-3 text-right">
                                                    <div className="inline-flex items-center gap-1 bg-slate-900 p-1 rounded-xl border border-slate-800">
                                                        <button 
                                                            onClick={() => setStudentStatus(s.id, 'Present')}
                                                            className={`px-2 py-0.5 rounded-lg text-[10px] font-bold transition-all cursor-pointer ${
                                                                s.status === 'Present' ? 'bg-emerald-600 text-white' : 'text-slate-400 hover:text-white'
                                                            }`}
                                                        >
                                                            P
                                                        </button>
                                                        <button 
                                                            onClick={() => setStudentStatus(s.id, 'Late')}
                                                            className={`px-2 py-0.5 rounded-lg text-[10px] font-bold transition-all cursor-pointer ${
                                                                s.status === 'Late' ? 'bg-amber-600 text-white' : 'text-slate-400 hover:text-white'
                                                            }`}
                                                        >
                                                            L
                                                        </button>
                                                        <button 
                                                            onClick={() => setStudentStatus(s.id, 'Absent')}
                                                            className={`px-2 py-0.5 rounded-lg text-[10px] font-bold transition-all cursor-pointer ${
                                                                s.status === 'Absent' ? 'bg-red-600 text-white' : 'text-slate-400 hover:text-white'
                                                            }`}
                                                        >
                                                            A
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        ))}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {/* Right: Lesson Checklist & Whiteboard Notes */}
                    <div className="space-y-6">
                        {/* Lesson Plan Checklist */}
                        <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl shadow-lg p-5">
                            <h3 className="text-sm font-headline font-bold text-white uppercase tracking-wider mb-3 flex items-center justify-between">
                                <span>Lesson Milestones</span>
                                <span className="text-xs text-indigo-400 font-mono">
                                    {checklist.filter(c => c.done).length}/{checklist.length} Done
                                </span>
                            </h3>
                            <div className="space-y-2.5">
                                {checklist.map((item) => (
                                    <div 
                                        key={item.id}
                                        onClick={() => toggleChecklistItem(item.id)}
                                        className={`p-3 rounded-xl border flex items-start gap-3 cursor-pointer transition-all ${
                                            item.done 
                                                ? 'bg-emerald-950/30 border-emerald-500/30 text-slate-300' 
                                                : 'bg-slate-800/60 border-slate-700 text-white hover:border-slate-600'
                                        }`}
                                    >
                                        <input 
                                            type="checkbox" 
                                            checked={item.done} 
                                            onChange={() => {}}
                                            className="mt-0.5 rounded text-emerald-500 focus:ring-0 cursor-pointer"
                                        />
                                        <span className={`text-xs font-medium leading-snug ${item.done ? 'line-through text-slate-400' : ''}`}>
                                            {item.text}
                                        </span>
                                    </div>
                                ))}
                            </div>
                        </div>

                        {/* Lecture Notes & Whiteboard Area */}
                        <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl shadow-lg p-5 space-y-3">
                            <h3 className="text-sm font-headline font-bold text-white uppercase tracking-wider flex items-center gap-2">
                                <span className="material-symbols-outlined text-indigo-400 text-[18px]">edit_note</span>
                                Session Summary & Notes
                            </h3>
                            <textarea
                                value={sessionNotes}
                                onChange={(e) => setSessionNotes(e.target.value)}
                                rows={4}
                                placeholder="Record topics completed, homework instructions or student questions..."
                                className="w-full bg-slate-900 border border-slate-700 rounded-xl p-3 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 resize-none"
                            />
                            <p className="text-[11px] text-slate-400">Notes will be automatically logged to the batch syllabus journal.</p>
                        </div>
                    </div>
                </div>

                {/* End Session Confirmation Modal */}
                {isEndModalOpen && (
                    <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm animate-fade-in">
                        <div className="bg-[#0F172A] border border-slate-700 rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-4">
                            <div className="flex items-center gap-3 text-amber-400">
                                <div className="p-2.5 rounded-xl bg-amber-500/15 border border-amber-500/30">
                                    <span className="material-symbols-outlined text-[24px]">help</span>
                                </div>
                                <div>
                                    <h3 className="text-lg font-headline font-bold text-white">Conclude Lecture?</h3>
                                    <p className="text-xs text-slate-400">Batch {activeBatch.name} • {formatTime(secondsElapsed)} duration</p>
                                </div>
                            </div>
                            <p className="text-xs text-slate-300 leading-relaxed">
                                Ending the session will finalize the {presentCount} Present and {absentCount} Absent attendance logs and archive your lesson notes.
                            </p>
                            <div className="pt-3 border-t border-slate-800 flex justify-end gap-3">
                                <button 
                                    onClick={() => setIsEndModalOpen(false)}
                                    className="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-bold transition-all cursor-pointer"
                                >
                                    Continue Class
                                </button>
                                <button 
                                    onClick={handleEndSession}
                                    className="px-5 py-2 rounded-xl bg-red-600 hover:bg-red-500 text-white text-xs font-bold transition-all cursor-pointer shadow-lg shadow-red-600/30"
                                >
                                    End & Save Attendance
                                </button>
                            </div>
                        </div>
                    </div>
                )}
            </div>
        </TeacherLayout>
    );
}
