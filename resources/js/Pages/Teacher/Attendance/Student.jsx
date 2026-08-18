import React, { useState } from 'react';
import TeacherLayout from '@/Layouts/TeacherLayout';

const students = [
    { id: 'EN2024001', name: 'Aryan Sharma', batch: 'FS-Nov23', status: 'present' },
    { id: 'EN2024002', name: 'Priya Patel', batch: 'FS-Nov23', status: 'absent' },
    { id: 'EN2024003', name: 'Rahul Singh', batch: 'FS-Nov23', status: 'present' },
    { id: 'EN2024004', name: 'Neha Gupta', batch: 'FS-Nov23', status: 'present' },
    { id: 'EN2024005', name: 'Vikram Kumar', batch: 'FS-Nov23', status: 'leave' },
];

export default function StudentAttendance() {
    const [attendance, setAttendance] = useState(students.reduce((a, s) => ({ ...a, [s.id]: s.status }), {}));

    const toggle = (id, status) => setAttendance(prev => ({ ...prev, [id]: status }));
    const present = Object.values(attendance).filter(v => v === 'present').length;
    const total = students.length;

    return (
        <TeacherLayout activePage="attendance.student" pageTitle="Student Attendance">
            <div className="flex items-center justify-between mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Student Attendance</h2>
                    <p className="text-slate-400 text-sm mt-1">Mark and generate QR attendance for FS-Nov23</p>
                </div>
                <div className="flex gap-2">
                    <button className="flex items-center gap-2 px-4 py-2 bg-cyan-600/20 text-cyan-400 border border-cyan-500/30 text-sm font-bold rounded-lg hover:bg-cyan-600/30 transition-all">
                        <span className="material-symbols-outlined text-[16px]">qr_code_2</span>Generate QR
                    </button>
                    <button className="flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500 transition-all">
                        <span className="material-symbols-outlined text-[16px]">save</span>Save
                    </button>
                </div>
            </div>

            {/* Stats */}
            <div className="grid grid-cols-3 gap-4 mb-6">
                {[
                    { label: 'Present', value: present, color: 'emerald', icon: 'check_circle' },
                    { label: 'Absent', value: Object.values(attendance).filter(v => v === 'absent').length, color: 'red', icon: 'cancel' },
                    { label: 'On Leave', value: Object.values(attendance).filter(v => v === 'leave').length, color: 'amber', icon: 'info' },
                ].map((s, i) => (
                    <div key={i} className="glass-card rounded-xl p-4 flex items-center gap-3">
                        <div className={`text-${s.color}-400`}><span className="material-symbols-outlined text-2xl">{s.icon}</span></div>
                        <div>
                            <div className="text-2xl font-headline font-bold text-white">{s.value}</div>
                            <div className="text-xs text-slate-400">{s.label}</div>
                        </div>
                    </div>
                ))}
            </div>

            <div className="glass-card rounded-xl overflow-hidden">
                <div className="px-5 py-4 border-b border-white/10 bg-[#1A1A2E]/50 flex items-center justify-between">
                    <h4 className="font-headline font-bold text-white text-sm">Mark Attendance – {new Date().toLocaleDateString()}</h4>
                    <span className="text-xs text-slate-400">{present}/{total} Present ({Math.round((present/total)*100)}%)</span>
                </div>
                <div className="divide-y divide-white/5">
                    {students.map((s) => (
                        <div key={s.id} className="flex items-center justify-between px-5 py-3.5">
                            <div className="flex items-center gap-3">
                                <div className="w-8 h-8 rounded-full bg-indigo-500/20 text-indigo-400 flex items-center justify-center text-xs font-bold shrink-0">
                                    {s.name.split(' ').map(n => n[0]).join('')}
                                </div>
                                <div>
                                    <div className="text-sm font-bold text-white">{s.name}</div>
                                    <div className="text-[10px] text-slate-500 font-mono">{s.id}</div>
                                </div>
                            </div>
                            <div className="flex gap-2">
                                {['present', 'absent', 'leave'].map(status => (
                                    <button key={status} onClick={() => toggle(s.id, status)} className={`px-3 py-1.5 rounded-lg text-xs font-bold capitalize transition-all ${attendance[s.id] === status ? (status === 'present' ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : status === 'absent' ? 'bg-red-500/20 text-red-400 border border-red-500/30' : 'bg-amber-500/20 text-amber-400 border border-amber-500/30') : 'bg-white/5 text-slate-500 hover:bg-white/10'}`}>{status}</button>
                                ))}
                            </div>
                        </div>
                    ))}
                </div>
            </div>
        </TeacherLayout>
    );
}
