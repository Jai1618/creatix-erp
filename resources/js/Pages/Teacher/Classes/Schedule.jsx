import React, { useState } from 'react';
import TeacherLayout from '@/Layouts/TeacherLayout';
import { Link } from '@inertiajs/react';

export default function Schedule({ days = [], activeDay = 'Monday', weeklyTimetable = {} }) {
    const [currentDay, setCurrentDay] = useState(activeDay);
    const [selectedType, setSelectedType] = useState('All');

    const daySlots = weeklyTimetable[currentDay] || [];
    const types = ['All', 'Practical Lab', 'Workshop', 'Theory', 'Sprint', 'Mentoring'];

    const filteredSlots = daySlots.filter(s => {
        if (selectedType === 'All') return true;
        return s.type.toLowerCase().includes(selectedType.toLowerCase());
    });

    return (
        <TeacherLayout activePage="classes.schedule" pageTitle="Faculty Timetable & Schedule">
            <div className="max-w-7xl mx-auto space-y-6 pb-8 w-full min-w-0">
                {/* Header Banner */}
                <div className="flex flex-col xl:flex-row xl:items-center justify-between gap-4 p-5 sm:p-6 rounded-2xl bg-gradient-to-r from-[#0F172A] via-[#1E293B] to-[#0F172A] border border-slate-700/80 shadow-lg w-full min-w-0">
                    <div className="space-y-1 min-w-0">
                        <span className="text-indigo-400 text-xs font-bold uppercase tracking-wider">Weekly Academic Schedule</span>
                        <h2 className="text-2xl sm:text-3xl font-headline font-extrabold text-white tracking-tight">
                            Timetable & Lecture Slots
                        </h2>
                        <p className="text-slate-300 text-xs sm:text-sm">View your assigned laboratory hours, lecture rooms, and mentoring sessions.</p>
                    </div>
                    <div className="flex flex-wrap items-center gap-2.5 shrink-0">
                        <button 
                            onClick={() => window.print()}
                            className="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-200 text-xs font-bold flex items-center gap-2 transition-colors cursor-pointer"
                        >
                            <span className="material-symbols-outlined text-[18px]">print</span>
                            Print Timetable
                        </button>
                        <Link 
                            href="/teacher/classes/start"
                            className="px-4 py-2.5 rounded-xl bg-gradient-to-r from-indigo-600 to-cyan-600 hover:from-indigo-500 hover:to-cyan-500 text-white text-xs font-bold shadow-lg shadow-indigo-500/25 flex items-center gap-2 transition-all"
                        >
                            <span className="material-symbols-outlined text-[18px]">play_circle</span>
                            Start Today's Class
                        </Link>
                    </div>
                </div>

                {/* Day Navigation Grid: 2 cols on mobile, 3 cols on tablet, 6 cols on desktop (No overflow/cutoff) */}
                <div className="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-6 gap-2.5 w-full min-w-0">
                    {days.map((day) => {
                        const count = (weeklyTimetable[day] || []).length;
                        const isSelected = currentDay === day;
                        return (
                            <button
                                key={day}
                                onClick={() => setCurrentDay(day)}
                                className={`p-3 rounded-xl font-bold text-xs flex flex-col sm:flex-row items-center justify-between gap-1.5 transition-all w-full cursor-pointer min-w-0 ${
                                    isSelected
                                        ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30 scale-[1.02] border border-indigo-400/40'
                                        : 'bg-[#0F172A] border border-slate-800 text-slate-400 hover:text-slate-200 hover:bg-slate-800/80'
                                }`}
                            >
                                <div className="flex items-center gap-1.5 truncate">
                                    <span className="material-symbols-outlined text-[16px] shrink-0">calendar_today</span>
                                    <span className="truncate">{day}</span>
                                </div>
                                <span className={`px-2 py-0.5 rounded-full text-[10px] font-mono shrink-0 ${
                                    isSelected ? 'bg-indigo-800/90 text-indigo-100' : 'bg-slate-800 text-slate-400'
                                }`}>
                                    {count} {count === 1 ? 'Slot' : 'Slots'}
                                </span>
                            </button>
                        );
                    })}
                </div>

                {/* Type Filters with Wrap */}
                <div className="flex flex-wrap items-center gap-2 bg-[#0F172A] p-3.5 rounded-2xl border border-slate-700/80 w-full min-w-0">
                    <span className="text-xs font-bold text-slate-400 uppercase tracking-wider mr-2">Filter Type:</span>
                    {types.map((type) => (
                        <button
                            key={type}
                            onClick={() => setSelectedType(type)}
                            className={`px-3 py-1.5 rounded-xl text-xs font-bold transition-all cursor-pointer ${
                                selectedType === type
                                    ? 'bg-cyan-500/20 text-cyan-300 border border-cyan-500/40 shadow-sm'
                                    : 'bg-slate-900 border border-slate-800 text-slate-400 hover:text-white'
                            }`}
                        >
                            {type}
                        </button>
                    ))}
                </div>

                {/* Schedule List for Selected Day */}
                {filteredSlots.length === 0 ? (
                    <div className="p-10 text-center rounded-2xl bg-[#0F172A] border border-slate-800 text-slate-400 space-y-3 w-full">
                        <span className="material-symbols-outlined text-4xl text-slate-600">event_busy</span>
                        <p className="text-sm font-semibold">No lecture sessions scheduled for {currentDay} under "{selectedType}".</p>
                    </div>
                ) : (
                    <div className="space-y-4 w-full min-w-0">
                        {filteredSlots.map((slot, i) => (
                            <div 
                                key={i}
                                className="p-4 sm:p-5 rounded-2xl bg-[#0F172A] border border-slate-700/80 hover:border-indigo-500/50 shadow-lg flex flex-col lg:flex-row lg:items-center justify-between gap-4 transition-all group w-full min-w-0"
                            >
                                <div className="flex flex-col sm:flex-row sm:items-center gap-4 min-w-0 flex-1">
                                    {/* Time Box */}
                                    <div className="px-3.5 py-2.5 sm:px-4 sm:py-3 rounded-xl bg-[#1E293B] border border-slate-700/80 text-center shrink-0 sm:w-40">
                                        <div className="flex sm:flex-col items-center justify-center gap-1.5 sm:gap-0.5">
                                            <span className="material-symbols-outlined text-indigo-400 text-[18px] mb-0.5">schedule</span>
                                            <div className="text-xs font-mono font-bold text-white tracking-tight">{slot.time}</div>
                                        </div>
                                        <span className="text-[10px] text-slate-400 font-semibold block mt-0.5">Duration: 90m</span>
                                    </div>

                                    {/* Details */}
                                    <div className="space-y-1.5 min-w-0 flex-1">
                                        <div className="flex flex-wrap items-center gap-2">
                                            <span className="px-2.5 py-0.5 rounded-lg bg-indigo-500/15 text-indigo-300 border border-indigo-500/25 font-mono text-xs font-bold shrink-0">
                                                {slot.batch}
                                            </span>
                                            <span className={`px-2.5 py-0.5 rounded-lg text-[10px] font-bold uppercase tracking-wider shrink-0 ${
                                                slot.type.includes('Lab') ? 'bg-cyan-500/15 text-cyan-300 border border-cyan-500/25' :
                                                slot.type.includes('Workshop') ? 'bg-amber-500/15 text-amber-300 border border-amber-500/25' :
                                                slot.type.includes('Mentoring') ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-500/25' :
                                                'bg-violet-500/15 text-violet-300 border border-violet-500/25'
                                            }`}>
                                                {slot.type}
                                            </span>
                                            {slot.status === 'Ongoing' && (
                                                <span className="px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 text-[10px] font-bold border border-emerald-500/40 animate-pulse shrink-0">
                                                    Live Now
                                                </span>
                                            )}
                                        </div>
                                        <h3 className="text-base font-bold text-white group-hover:text-indigo-300 transition-colors break-words">
                                            {slot.subject}
                                        </h3>
                                        <div className="flex items-center gap-2 text-xs text-slate-400">
                                            <span className="material-symbols-outlined text-[16px] text-slate-400 shrink-0">room</span>
                                            <span className="truncate">{slot.room}</span>
                                        </div>
                                    </div>
                                </div>

                                {/* Actions */}
                                <div className="flex flex-wrap items-center gap-2.5 shrink-0 pt-3 lg:pt-0 border-t lg:border-t-0 border-slate-800">
                                    <Link 
                                        href="/teacher/attendance/student"
                                        className="px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-300 hover:text-white text-xs font-bold transition-all text-center flex-1 sm:flex-none"
                                    >
                                        Attendance
                                    </Link>
                                    <Link 
                                        href="/teacher/classes/start"
                                        className="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold transition-all shadow-md shadow-indigo-600/25 flex items-center justify-center gap-1.5 flex-1 sm:flex-none"
                                    >
                                        <span className="material-symbols-outlined text-[16px]">play_arrow</span>
                                        Start Class
                                    </Link>
                                </div>
                            </div>
                        ))}
                    </div>
                )}
            </div>
        </TeacherLayout>
    );
}
