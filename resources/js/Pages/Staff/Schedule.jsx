import React, { useState } from 'react';
import StaffLayout from '@/Layouts/StaffLayout';

export default function Schedule({ timetable: initialTimetable = {}, days: initialDays = [] }) {
    const days = initialDays.length > 0 ? initialDays : ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
    const [selectedDay, setSelectedDay] = useState('Monday');

    const defaultTimetable = {
        Monday: [
            { time: '09:00 - 10:30', course: 'Data Structures (CS-301)', section: 'Section A', room: 'Block B, Rm 204', type: 'Lecture' },
            { time: '11:00 - 12:30', course: 'Database Lab (CS-304L)', section: 'Section B', room: 'Main Lab, Fl 1', type: 'Lab Session' },
            { time: '14:00 - 15:30', course: 'Curriculum & Faculty Sync', section: 'Department', room: 'Conf Room C', type: 'Meeting' },
        ],
        Tuesday: [
            { time: '09:00 - 10:30', course: 'Data Structures (CS-301)', section: 'Section A', room: 'Block B, Rm 204', type: 'Lecture' },
            { time: '11:00 - 12:30', course: 'Database Systems (CS-304)', section: 'Section B', room: 'Block A, Rm 102', type: 'Lecture' },
            { time: '15:30 - 17:00', course: 'Final Year Mentoring', section: 'Projects Group', room: 'Staff Cabin 12', type: 'Mentoring' },
        ],
        Wednesday: [
            { time: '10:00 - 11:30', course: 'Algorithms & Complexity', section: 'Section C', room: 'Block C, Rm 301', type: 'Lecture' },
            { time: '13:30 - 15:00', course: 'Database Systems (CS-304)', section: 'Section B', room: 'Block A, Rm 102', type: 'Lecture' },
        ],
        Thursday: [
            { time: '09:00 - 10:30', course: 'Data Structures (CS-301)', section: 'Section A', room: 'Block B, Rm 204', type: 'Lecture' },
            { time: '11:00 - 13:00', course: 'DSA Lab (CS-301L)', section: 'Section A', room: 'Lab 3, Fl 2', type: 'Lab Session' },
        ],
        Friday: [
            { time: '09:30 - 11:00', course: 'Research & AI Seminar', section: 'Faculty Council', room: 'Auditorium B', type: 'Seminar' },
            { time: '14:00 - 16:00', course: 'Student Doubt Clearing', section: 'Open Hours', room: 'Staff Cabin 12', type: 'Office Hours' },
        ]
    };

    const timetable = Object.keys(initialTimetable).length > 0 ? initialTimetable : defaultTimetable;
    const currentSchedule = timetable[selectedDay] || [];

    return (
        <StaffLayout activePage="schedule" pageTitle="My Weekly Schedule">
            <div className="max-w-7xl mx-auto space-y-6">
                {/* Header */}
                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-6 rounded-2xl bg-[#0F172A] border border-slate-700/80 shadow-lg">
                    <div>
                        <h2 className="font-headline text-2xl font-bold text-white tracking-tight">Weekly Timetable & Schedule</h2>
                        <p className="text-slate-300 text-sm mt-1">View class sessions, room allocations, meetings, and lab hours</p>
                    </div>
                    <div className="flex gap-2 bg-[#1E293B] p-1.5 rounded-xl border border-slate-700 overflow-x-auto">
                        {days.map(d => (
                            <button
                                key={d}
                                onClick={() => setSelectedDay(d)}
                                className={`px-4 py-2 rounded-lg text-xs font-bold transition-all cursor-pointer ${
                                    selectedDay === d 
                                        ? 'bg-cyan-500 text-slate-950 shadow-md shadow-cyan-500/30' 
                                        : 'text-slate-300 hover:text-white hover:bg-slate-700/60'
                                }`}
                            >
                                {d}
                            </button>
                        ))}
                    </div>
                </div>

                {/* Day Schedule Cards Grid */}
                <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl p-6 space-y-5 shadow-xl">
                    <div className="flex justify-between items-center pb-4 border-b border-slate-700">
                        <div>
                            <h3 className="font-headline font-bold text-lg text-white">{selectedDay} Schedule</h3>
                            <p className="text-xs text-slate-300 mt-0.5">Assigned time slots for current semester</p>
                        </div>
                        <span className="text-xs text-cyan-300 font-bold bg-cyan-500/10 px-3 py-1.5 rounded-xl border border-cyan-500/30">
                            {currentSchedule.length} Sessions Scheduled
                        </span>
                    </div>

                    {currentSchedule.length === 0 ? (
                        <div className="text-center py-16 text-slate-300">
                            <span className="material-symbols-outlined text-5xl text-slate-500 mb-2">event_busy</span>
                            <p className="text-sm font-semibold">No sessions scheduled for {selectedDay}.</p>
                        </div>
                    ) : (
                        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 pt-2">
                            {currentSchedule.map((item, idx) => (
                                <div key={idx} className="bg-[#1E293B] border border-slate-700 hover:border-cyan-500/50 rounded-2xl p-5 space-y-3.5 transition-all shadow-md group">
                                    <div className="flex justify-between items-start">
                                        <span className="font-mono text-xs font-bold text-cyan-300 bg-cyan-500/15 border border-cyan-500/30 px-3 py-1 rounded-xl">
                                            {item.time}
                                        </span>
                                        <span className={`text-[11px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider ${
                                            item.type === 'Lab Session' ? 'bg-cyan-500/15 text-cyan-300 border border-cyan-500/30' :
                                            item.type === 'Meeting' ? 'bg-purple-500/15 text-purple-300 border border-purple-500/30' :
                                            'bg-emerald-500/15 text-emerald-300 border border-emerald-500/30'
                                        }`}>
                                            {item.type}
                                        </span>
                                    </div>
                                    <div>
                                        <h4 className="font-bold text-white text-base group-hover:text-cyan-300 transition-colors">{item.course}</h4>
                                        <p className="text-xs text-slate-300 font-semibold mt-1">{item.section}</p>
                                    </div>
                                    <div className="pt-3 border-t border-slate-700/80 flex items-center text-xs text-slate-200 font-semibold gap-1.5">
                                        <span className="material-symbols-outlined text-[17px] text-cyan-400">location_on</span>
                                        {item.room}
                                    </div>
                                </div>
                            ))}
                        </div>
                    )}
                </div>
            </div>
        </StaffLayout>
    );
}
