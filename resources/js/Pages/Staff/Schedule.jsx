import React, { useState } from 'react';
import StaffLayout from '@/Layouts/StaffLayout';

export default function Schedule() {
    const [selectedDay, setSelectedDay] = useState('Monday');

    const days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];

    const timetable = {
        Monday: [
            { time: '09:00 - 10:30', course: 'Data Structures (CS-301)', section: 'Sec A', room: 'Block B, Rm 204', type: 'Lecture' },
            { time: '11:00 - 12:30', course: 'Database Lab (CS-304L)', section: 'Sec B', room: 'Main Lab, Fl 1', type: 'Lab Session' },
            { time: '02:00 - 03:30', course: 'Curriculum & Faculty Sync', section: 'Dept', room: 'Conf Room C', type: 'Meeting' },
        ],
        Tuesday: [
            { time: '09:00 - 10:30', course: 'Data Structures (CS-301)', section: 'Sec A', room: 'Block B, Rm 204', type: 'Lecture' },
            { time: '11:00 - 12:30', course: 'Database Systems (CS-304)', section: 'Sec B', room: 'Block A, Rm 102', type: 'Lecture' },
            { time: '03:30 - 05:00', course: 'Final Year Mentoring', section: 'Projects', room: 'Staff Cabin 12', type: 'Mentoring' },
        ],
        Wednesday: [
            { time: '10:00 - 11:30', course: 'Algorithms & Complexity', section: 'Sec C', room: 'Block C, Rm 301', type: 'Lecture' },
            { time: '01:30 - 03:00', course: 'Database Systems (CS-304)', section: 'Sec B', room: 'Block A, Rm 102', type: 'Lecture' },
        ],
        Thursday: [
            { time: '09:00 - 10:30', course: 'Data Structures (CS-301)', section: 'Sec A', room: 'Block B, Rm 204', type: 'Lecture' },
            { time: '11:00 - 01:00', course: 'DSA Lab (CS-301L)', section: 'Sec A', room: 'Lab 3, Fl 2', type: 'Lab Session' },
        ],
        Friday: [
            { time: '09:30 - 11:00', course: 'Research & AI Seminar', section: 'Faculty', room: 'Auditorium B', type: 'Seminar' },
            { time: '02:00 - 04:00', course: 'Student Doubt Clearing', section: 'Open', room: 'Staff Cabin 12', type: 'Office Hours' },
        ]
    };

    return (
        <StaffLayout activePage="schedule" pageTitle="My Weekly Schedule">
            <div className="max-w-7xl mx-auto space-y-6">
                {/* Header */}
                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h2 className="font-headline text-2xl font-bold text-white">Weekly Timetable & Schedule</h2>
                        <p className="text-slate-400 text-sm mt-1">View class sessions, room allocations, meetings, and office hours</p>
                    </div>
                    <div className="flex gap-2 bg-[#16213E] p-1.5 rounded-xl border border-white/10 overflow-x-auto">
                        {days.map(d => (
                            <button
                                key={d}
                                onClick={() => setSelectedDay(d)}
                                className={`px-4 py-2 rounded-lg text-xs font-bold transition-all ${
                                    selectedDay === d 
                                        ? 'bg-indigo-600 text-white shadow-lg' 
                                        : 'text-slate-400 hover:text-white hover:bg-white/5'
                                }`}
                            >
                                {d}
                            </button>
                        ))}
                    </div>
                </div>

                {/* Day Schedule Cards Grid */}
                <div className="glass-card p-6 space-y-4">
                    <div className="flex justify-between items-center pb-3 border-b border-white/10">
                        <h3 className="font-headline font-bold text-lg text-white">{selectedDay} Schedule</h3>
                        <span className="text-xs text-indigo-400 font-semibold">{timetable[selectedDay]?.length || 0} Sessions Scheduled</span>
                    </div>

                    <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 pt-2">
                        {timetable[selectedDay]?.map((item, idx) => (
                            <div key={idx} className="bg-[#1A1A2E]/60 border border-white/10 rounded-xl p-5 space-y-3 hover:border-indigo-500/40 transition-all group">
                                <div className="flex justify-between items-start">
                                    <span className="font-mono text-xs font-bold text-indigo-400 bg-indigo-500/10 border border-indigo-500/20 px-2.5 py-1 rounded-lg">
                                        {item.time}
                                    </span>
                                    <span className={`text-[10px] font-bold px-2 py-0.5 rounded-full uppercase ${
                                        item.type === 'Lab Session' ? 'bg-cyan-500/10 text-cyan-400 border border-cyan-500/20' :
                                        item.type === 'Meeting' ? 'bg-purple-500/10 text-purple-400 border border-purple-500/20' :
                                        'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20'
                                    }`}>
                                        {item.type}
                                    </span>
                                </div>
                                <div>
                                    <h4 className="font-bold text-white text-base group-hover:text-indigo-300 transition-colors">{item.course}</h4>
                                    <p className="text-xs text-slate-400 mt-0.5">{item.section}</p>
                                </div>
                                <div className="pt-2 border-t border-white/5 flex items-center text-xs text-slate-300 gap-1.5">
                                    <span className="material-symbols-outlined text-[16px] text-slate-400">location_on</span>
                                    {item.room}
                                </div>
                            </div>
                        ))}
                    </div>
                </div>
            </div>
        </StaffLayout>
    );
}
