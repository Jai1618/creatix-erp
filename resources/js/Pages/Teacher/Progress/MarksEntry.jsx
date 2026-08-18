import React, { useState } from 'react';
import TeacherLayout from '@/Layouts/TeacherLayout';

export default function MarksEntry() {
    const [marks, setMarks] = useState({
        'EN2024001': '85',
        'EN2024002': '72',
        'EN2024003': '94',
    });

    return (
        <TeacherLayout activePage="progress.marks" pageTitle="Marks Entry">
            <div className="flex items-center justify-between mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Marks Entry</h2>
                    <p className="text-slate-400 text-sm mt-1">Enter exam and test scores for students in FS-Nov23</p>
                </div>
                <button className="px-5 py-2 bg-indigo-600 text-white font-bold text-sm rounded-lg hover:bg-indigo-500 transition-all shadow-lg shadow-indigo-500/20">Save Marks</button>
            </div>

            <div className="glass-card rounded-xl overflow-hidden">
                <div className="px-5 py-4 border-b border-white/10 bg-[#1A1A2E]/50 flex justify-between items-center">
                    <h4 className="font-headline font-bold text-white text-sm">Assessment: Mid-Term Exam (Max: 100)</h4>
                    <span className="text-xs text-slate-400">FS-Nov23</span>
                </div>
                <div className="divide-y divide-white/5">
                    {[
                        { id: 'EN2024001', name: 'Aryan Sharma' },
                        { id: 'EN2024002', name: 'Priya Patel' },
                        { id: 'EN2024003', name: 'Rahul Singh' },
                    ].map(s => (
                        <div key={s.id} className="flex items-center justify-between px-5 py-3.5">
                            <div>
                                <div className="text-sm font-bold text-white">{s.name}</div>
                                <div className="text-[10px] text-slate-500 font-mono">{s.id}</div>
                            </div>
                            <div className="flex items-center gap-3">
                                <input type="number" max="100" min="0" value={marks[s.id] || ''} onChange={e => setMarks({ ...marks, [s.id]: e.target.value })} className="w-20 bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-1.5 text-center text-sm font-bold text-white outline-none focus:border-indigo-500"/>
                                <span className="text-xs text-slate-500">/ 100</span>
                            </div>
                        </div>
                    ))}
                </div>
            </div>
        </TeacherLayout>
    );
}
