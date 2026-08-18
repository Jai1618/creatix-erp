import React, { useState } from 'react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Timetable() {
    const [isAddSlotOpen, setIsAddSlotOpen] = useState(false);

    return (
        <AdminLayout activePage="timetable" pageTitle="Class Timetable">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Class Timetable</h2>
                    <p className="text-slate-400 text-sm mt-1">Schedule and monitor weekly class slots and room allotments</p>
                </div>
                <button
                    onClick={() => setIsAddSlotOpen(true)}
                    className="flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all"
                >
                    <span className="material-symbols-outlined text-[16px]">add</span>Add Time Slot
                </button>
            </div>

            {/* Weekly Grid */}
            <div className="glass-card rounded-2xl p-6 overflow-x-auto">
                <div className="min-w-[800px] space-y-4">
                    {/* Days columns header */}
                    <div className="grid grid-cols-6 gap-3 text-center text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">
                        <div>Timings</div><div>Monday</div><div>Tuesday</div><div>Wednesday</div><div>Thursday</div><div>Friday</div>
                    </div>

                    {/* Row 1: Morning Slot */}
                    <div className="grid grid-cols-6 gap-3 items-center">
                        <div className="text-xs font-mono font-bold text-slate-500 py-4 text-center bg-[#1A1A2E]/30 rounded-xl">09:00 AM - 11:30 AM</div>
                        <div className="bg-indigo-500/10 border border-indigo-500/20 rounded-xl p-3.5 text-center">
                            <p className="text-xs font-bold text-white">DS-Oct23</p>
                            <p className="text-[10px] text-slate-400 mt-0.5">Prof. Anita</p>
                            <span className="text-[9px] text-indigo-400 font-bold block mt-1 font-mono">Room 302</span>
                        </div>
                        <div className="text-slate-600 text-center py-4 bg-white/[0.01] border border-dashed border-white/5 rounded-xl text-xs">— No Class —</div>
                        <div className="bg-indigo-500/10 border border-indigo-500/20 rounded-xl p-3.5 text-center">
                            <p className="text-xs font-bold text-white">DS-Oct23</p>
                            <p className="text-[10px] text-slate-400 mt-0.5">Prof. Anita</p>
                            <span className="text-[9px] text-indigo-400 font-bold block mt-1 font-mono">Room 302</span>
                        </div>
                        <div className="text-slate-600 text-center py-4 bg-white/[0.01] border border-dashed border-white/5 rounded-xl text-xs">— No Class —</div>
                        <div className="bg-indigo-500/10 border border-indigo-500/20 rounded-xl p-3.5 text-center">
                            <p className="text-xs font-bold text-white">DS-Oct23</p>
                            <p className="text-[10px] text-slate-400 mt-0.5">Prof. Anita</p>
                            <span className="text-[9px] text-indigo-400 font-bold block mt-1 font-mono">Room 302</span>
                        </div>
                    </div>

                    {/* Row 2: Afternoon Slot */}
                    <div className="grid grid-cols-6 gap-3 items-center">
                        <div className="text-xs font-mono font-bold text-slate-500 py-4 text-center bg-[#1A1A2E]/30 rounded-xl">02:00 PM - 04:30 PM</div>
                        <div className="text-slate-600 text-center py-4 bg-white/[0.01] border border-dashed border-white/5 rounded-xl text-xs">— No Class —</div>
                        <div className="bg-purple-500/10 border border-purple-500/20 rounded-xl p-3.5 text-center">
                            <p className="text-xs font-bold text-white">FS-Nov23</p>
                            <p className="text-[10px] text-slate-400 mt-0.5">Dr. Rajesh</p>
                            <span className="text-[9px] text-purple-400 font-bold block mt-1 font-mono">Room 304</span>
                        </div>
                        <div className="text-slate-600 text-center py-4 bg-white/[0.01] border border-dashed border-white/5 rounded-xl text-xs">— No Class —</div>
                        <div className="bg-purple-500/10 border border-purple-500/20 rounded-xl p-3.5 text-center">
                            <p className="text-xs font-bold text-white">FS-Nov23</p>
                            <p className="text-[10px] text-slate-400 mt-0.5">Dr. Rajesh</p>
                            <span className="text-[9px] text-purple-400 font-bold block mt-1 font-mono">Room 304</span>
                        </div>
                        <div className="text-slate-600 text-center py-4 bg-white/[0.01] border border-dashed border-white/5 rounded-xl text-xs">— No Class —</div>
                    </div>
                </div>
            </div>

            {/* ADD SLOT MODAL */}
            {isAddSlotOpen && (
                <div className="fixed inset-0 z-[60] flex items-center justify-center p-4">
                    <div className="modal-backdrop absolute inset-0 bg-black/60" onClick={() => setIsAddSlotOpen(false)}></div>
                    <div className="relative w-full max-w-md bg-[#16213E] border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
                        <div className="flex items-center justify-between px-6 py-4 border-b border-white/10">
                            <h3 className="font-headline font-bold text-white text-base">Add Class Time Slot</h3>
                            <button onClick={() => setIsAddSlotOpen(false)} className="text-slate-400 hover:text-white p-1.5 rounded-lg"><span className="material-symbols-outlined">close</span></button>
                        </div>
                        <div className="px-6 py-5 space-y-4">
                            <div className="grid grid-cols-2 gap-4">
                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Select Batch</label>
                                    <select className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"><option>DS-Oct23</option><option>FS-Nov23</option></select>
                                </div>
                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Room No</label>
                                    <select className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"><option>Room 302</option><option>Room 304</option></select>
                                </div>
                            </div>
                        </div>
                        <div className="flex justify-between px-6 py-4 border-t border-white/10">
                            <button onClick={() => setIsAddSlotOpen(false)} className="px-4 py-2 text-sm text-slate-400 hover:text-white rounded-lg">Cancel</button>
                            <button onClick={() => setIsAddSlotOpen(false)} className="px-5 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Add Slot</button>
                        </div>
                    </div>
                </div>
            )}
        </AdminLayout>
    );
}
