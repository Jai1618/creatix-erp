import React, { useState } from 'react';
import StudentLayout from '@/Layouts/StudentLayout';

const todayClasses = [
    {
        id: 1,
        time: '09:00 AM - 11:00 AM',
        title: 'HTML5 & CSS3 Masterclass (Flexbox & Responsive Grid)',
        code: 'CS-101',
        type: 'Theory & Practical Lab',
        teacher: 'Dr. Priya Sharma',
        teacherRole: 'Senior Faculty Lead',
        room: 'Lab Alpha (Room 204)',
        status: 'Completed',
        notesAvailable: true,
        resources: ['Flexbox_Cheatsheet.pdf', 'CSS_Grid_System_Lecture_04.pdf']
    },
    {
        id: 2,
        time: '02:00 PM - 04:00 PM',
        title: 'Advanced JavaScript: Async/Await & REST API Integration',
        code: 'CS-102',
        type: 'Live Coding Workshop',
        teacher: 'Er. Sandeep Verma',
        teacherRole: 'Lead Full Stack Architect',
        room: 'AI & Web Lab C (Room 302)',
        status: 'Upcoming',
        notesAvailable: true,
        resources: ['Async_JS_Code_Starter.zip', 'Fetch_API_Guide.pdf']
    },
];

const weeklySchedule = [
    { day: 'Monday', classes: ['09:00 AM: HTML5 & CSS3 (Lab A)', '02:00 PM: React Basics (Lab C)'] },
    { day: 'Tuesday', classes: ['09:00 AM: HTML5 & CSS3 (Lab A)', '02:00 PM: JavaScript ES6+ (Lab C)'] },
    { day: 'Wednesday', classes: ['09:00 AM: CSS Layouts (Lab A)', '02:00 PM: Advanced JS Async (Lab C)'] },
    { day: 'Thursday', classes: ['09:00 AM: React Component Lifecycle (Lab C)', '02:00 PM: UI/UX Tailwind Lab (Lab B)'] },
    { day: 'Friday', classes: ['09:00 AM: Redux Toolkit Lab (Lab C)', '02:00 PM: Project Review & Mentorship (Auditorium)'] },
];

export default function TodayClasses() {
    const [viewMode, setViewMode] = useState('today');
    const [selectedClassNotes, setSelectedClassNotes] = useState(null);
    const [toast, setToast] = useState(null);

    const handleDownloadResource = (filename) => {
        setToast(`Downloading ${filename}...`);
        setTimeout(() => setToast(null), 3000);
    };

    return (
        <StudentLayout activePage="classes.today" pageTitle="Today's Academic Schedule">
            <div className="space-y-8 pb-8 max-w-6xl mx-auto w-full">
                {/* Header Banner */}
                <div className="p-6 sm:p-7 rounded-2xl bg-gradient-to-r from-[#0F172A] via-[#1E293B] to-[#0F172A] border border-slate-700/80 shadow-lg flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div>
                        <div className="flex items-center gap-2 mb-1.5">
                            <span className="text-indigo-400 text-xs font-bold uppercase tracking-wider font-mono">TIMETABLE & LECTURES</span>
                            <span className="text-slate-600 text-xs">•</span>
                            <span className="text-emerald-400 text-xs font-semibold">2 Scheduled Today</span>
                        </div>
                        <h2 className="text-2xl sm:text-3xl font-headline font-black text-white tracking-tight">Class Routine & Live Sessions</h2>
                        <p className="text-slate-300 text-xs sm:text-sm mt-1">Access lecture rooms, timings, instructor agendas, and downloadable study material.</p>
                    </div>

                    <div className="flex items-center gap-2 bg-slate-800/80 p-1.5 rounded-2xl border border-slate-700 shrink-0">
                        <button
                            onClick={() => setViewMode('today')}
                            className={`px-4 py-2 rounded-xl text-xs font-bold transition-all ${
                                viewMode === 'today' ? 'bg-indigo-600 text-white shadow-md' : 'text-slate-400 hover:text-white'
                            }`}
                        >
                            Today's Routine
                        </button>
                        <button
                            onClick={() => setViewMode('weekly')}
                            className={`px-4 py-2 rounded-xl text-xs font-bold transition-all ${
                                viewMode === 'weekly' ? 'bg-indigo-600 text-white shadow-md' : 'text-slate-400 hover:text-white'
                            }`}
                        >
                            Weekly Timetable
                        </button>
                    </div>
                </div>

                {/* Toast feedback */}
                {toast && (
                    <div className="p-4 rounded-xl bg-emerald-950/90 border border-emerald-500/50 text-emerald-200 text-sm font-semibold flex items-center gap-2 shadow-lg animate-in fade-in duration-200">
                        <span className="material-symbols-outlined text-emerald-400">download_done</span>
                        {toast}
                    </div>
                )}

                {/* View 1: Today's Classes */}
                {viewMode === 'today' && (
                    <div className="space-y-5">
                        {todayClasses.map((c) => (
                            <div 
                                key={c.id} 
                                className="bg-[#0F172A] border border-slate-700/80 hover:border-slate-600 rounded-2xl p-6 sm:p-7 shadow-lg transition-all space-y-5"
                            >
                                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-800 pb-4">
                                    <div className="flex items-center gap-3">
                                        <span className="px-3 py-1 rounded-xl bg-indigo-500/10 text-indigo-400 font-mono text-xs font-bold border border-indigo-500/20">
                                            {c.code}
                                        </span>
                                        <span className="text-xs font-mono font-bold text-slate-300 flex items-center gap-1">
                                            <span className="material-symbols-outlined text-[16px] text-indigo-400">schedule</span>
                                            {c.time}
                                        </span>
                                    </div>
                                    <span className={`inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold border w-fit ${
                                        c.status === 'Completed' 
                                            ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/30' 
                                            : 'bg-indigo-500/15 text-indigo-300 border-indigo-500/30 animate-pulse'
                                    }`}>
                                        <span className={`w-1.5 h-1.5 rounded-full ${c.status === 'Completed' ? 'bg-emerald-400' : 'bg-indigo-400'}`}></span>
                                        {c.status}
                                    </span>
                                </div>

                                <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                                    <div className="lg:col-span-2 space-y-2">
                                        <h3 className="font-headline font-bold text-white text-lg sm:text-xl">{c.title}</h3>
                                        <p className="text-xs font-medium text-indigo-400">{c.type}</p>
                                        <p className="text-xs text-slate-300 mt-1 flex items-center gap-1.5">
                                            <span className="material-symbols-outlined text-[16px] text-slate-400">location_on</span>
                                            Location: <strong className="text-white">{c.room}</strong>
                                        </p>
                                    </div>

                                    <div className="p-4 rounded-xl bg-slate-800/60 border border-slate-700/80 flex flex-col justify-between gap-3">
                                        <div>
                                            <div className="text-[11px] text-slate-400 uppercase font-bold tracking-wider">Instructor</div>
                                            <div className="font-bold text-white text-sm mt-0.5">{c.teacher}</div>
                                            <div className="text-xs text-slate-400">{c.teacherRole}</div>
                                        </div>

                                        <div className="flex items-center gap-2">
                                            <button 
                                                onClick={() => setSelectedClassNotes(c)}
                                                className="w-full py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs flex items-center justify-center gap-1.5 transition-all shadow-md shadow-indigo-600/20"
                                            >
                                                <span className="material-symbols-outlined text-[16px]">folder</span>
                                                Lecture Slides & Notes
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        ))}
                    </div>
                )}

                {/* View 2: Weekly Schedule */}
                {viewMode === 'weekly' && (
                    <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl p-6 sm:p-8 shadow-lg space-y-6">
                        <div className="border-b border-slate-800 pb-4">
                            <h3 className="font-headline font-bold text-white text-base">Weekly Class Routine (Semester 3)</h3>
                            <p className="text-xs text-slate-400 mt-0.5">Regular batch timings: 09:00 AM – 04:00 PM</p>
                        </div>

                        <div className="space-y-4">
                            {weeklySchedule.map((item, i) => (
                                <div key={i} className="p-4 sm:p-5 rounded-xl bg-slate-800/40 border border-slate-700/70 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                    <div className="sm:w-36 font-headline font-bold text-white text-sm sm:text-base flex items-center gap-2">
                                        <span className="w-2.5 h-2.5 rounded-full bg-indigo-500"></span>
                                        {item.day}
                                    </div>
                                    <div className="flex-1 flex flex-col sm:flex-row gap-3">
                                        {item.classes.map((cls, idx) => (
                                            <div key={idx} className="flex-1 p-3 rounded-lg bg-slate-800 border border-slate-700 text-xs font-semibold text-slate-200 flex items-center gap-2">
                                                <span className="material-symbols-outlined text-indigo-400 text-[16px]">school</span>
                                                {cls}
                                            </div>
                                        ))}
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>
                )}

                {/* Notes & Resources Modal */}
                {selectedClassNotes && (
                    <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-sm animate-in fade-in duration-200">
                        <div className="bg-[#0F172A] border border-slate-700 rounded-3xl max-w-lg w-full p-6 sm:p-7 shadow-2xl space-y-5">
                            <div className="flex items-center justify-between pb-3 border-b border-slate-800">
                                <div>
                                    <h3 className="font-headline font-bold text-white text-base">Lecture Resources & Notes</h3>
                                    <p className="text-xs text-indigo-400">{selectedClassNotes.code} · {selectedClassNotes.title}</p>
                                </div>
                                <button onClick={() => setSelectedClassNotes(null)} className="text-slate-400 hover:text-white">
                                    <span className="material-symbols-outlined">close</span>
                                </button>
                            </div>

                            <div className="space-y-3">
                                {selectedClassNotes.resources.map((res, i) => (
                                    <div key={i} className="p-4 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-between gap-3">
                                        <div className="flex items-center gap-3">
                                            <span className="material-symbols-outlined text-indigo-400 text-[24px]">description</span>
                                            <div>
                                                <div className="text-xs font-bold text-white">{res}</div>
                                                <div className="text-[10px] text-slate-400">PDF Document · Official Syllabus Material</div>
                                            </div>
                                        </div>
                                        <button 
                                            onClick={() => handleDownloadResource(res)}
                                            className="px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold flex items-center gap-1 transition-all"
                                        >
                                            <span className="material-symbols-outlined text-[15px]">download</span>
                                            Download
                                        </button>
                                    </div>
                                ))}
                            </div>

                            <div className="pt-2 border-t border-slate-800 flex justify-end">
                                <button 
                                    onClick={() => setSelectedClassNotes(null)} 
                                    className="px-4 py-2 rounded-xl bg-slate-800 text-slate-300 hover:text-white text-xs font-bold"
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
