import React, { useState } from 'react';
import TeacherLayout from '@/Layouts/TeacherLayout';
import { router } from '@inertiajs/react';

export default function Remarks({ batches = [], selectedBatch = 'FS-Nov23', remarksHistory = [] }) {
    const [currentBatch, setCurrentBatch] = useState('All Batches');
    const [isAddModalOpen, setIsAddModalOpen] = useState(false);
    const [newRemark, setNewRemark] = useState({
        studentName: '',
        rollNo: '',
        batch: batches[1] || 'FS-Nov23',
        tag: 'Top Performer',
        remark: '',
    });

    const tags = ['Top Performer', 'Needs Attendance Attention', 'Improvement Noticed', 'Consistent Effort', 'Doubt Clearing Required'];

    const filteredRemarks = remarksHistory.filter(r => {
        if (currentBatch === 'All Batches') return true;
        return r.batch === currentBatch;
    });

    const handleAddRemark = (e) => {
        e.preventDefault();
        router.post('/teacher/progress/remarks', newRemark, {
            onSuccess: () => {
                setIsAddModalOpen(false);
                setNewRemark({ studentName: '', rollNo: '', batch: batches[1] || 'FS-Nov23', tag: 'Top Performer', remark: '' });
            }
        });
    };

    return (
        <TeacherLayout activePage="progress.remarks" pageTitle="Student Academic & Behavioral Remarks">
            <div className="max-w-7xl mx-auto space-y-8 pb-8">
                {/* Header Banner */}
                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-6 rounded-2xl bg-gradient-to-r from-[#0F172A] via-[#1E293B] to-[#0F172A] border border-slate-700/80 shadow-lg">
                    <div>
                        <span className="text-indigo-400 text-xs font-bold uppercase tracking-wider">Student Mentoring Journal</span>
                        <h2 className="text-2xl md:text-3xl font-headline font-extrabold text-white tracking-tight mt-1">
                            Student Performance Remarks
                        </h2>
                        <p className="text-slate-300 text-sm mt-1">Log feedback, behavioral notes, and academic guidance into the official student dossier.</p>
                    </div>
                    <button
                        onClick={() => setIsAddModalOpen(true)}
                        className="px-5 py-2.5 rounded-xl bg-gradient-to-r from-indigo-600 to-cyan-600 hover:from-indigo-500 hover:to-cyan-500 text-white text-xs font-bold shadow-lg shadow-indigo-600/30 transition-all flex items-center gap-2 cursor-pointer shrink-0"
                    >
                        <span className="material-symbols-outlined text-[18px]">add_comment</span>
                        Add Student Remark
                    </button>
                </div>

                {/* Filter Tabs */}
                <div className="flex items-center gap-2 overflow-x-auto bg-[#0F172A] p-4 rounded-2xl border border-slate-700/80">
                    <span className="text-xs font-bold text-slate-400 uppercase tracking-wider mr-2">Filter Cohort:</span>
                    {batches.map((b) => (
                        <button
                            key={b}
                            onClick={() => setCurrentBatch(b)}
                            className={`px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all cursor-pointer ${
                                currentBatch === b
                                    ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/30'
                                    : 'bg-slate-800 text-slate-400 hover:text-white'
                            }`}
                        >
                            {b}
                        </button>
                    ))}
                </div>

                {/* Remarks Timeline Grid */}
                <div className="grid grid-cols-1 md:grid-cols-2 gap-5">
                    {filteredRemarks.map((rem) => (
                        <div key={rem.id} className="p-5 rounded-2xl bg-[#0F172A] border border-slate-700/80 hover:border-indigo-500/50 shadow-lg space-y-3 transition-all">
                            <div className="flex items-start justify-between">
                                <div>
                                    <h3 className="font-bold text-white text-sm">{rem.studentName}</h3>
                                    <div className="flex items-center gap-2 mt-0.5">
                                        <span className="text-[11px] font-mono text-slate-400">{rem.rollNo}</span>
                                        <span className="text-slate-600">•</span>
                                        <span className="text-[11px] font-mono text-indigo-300 font-bold">{rem.batch}</span>
                                    </div>
                                </div>
                                <span className={`px-2.5 py-0.5 rounded-full text-[10px] font-bold ${
                                    rem.tagColor === 'emerald' ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-500/30' :
                                    rem.tagColor === 'red' ? 'bg-red-500/15 text-red-300 border border-red-500/30' :
                                    'bg-cyan-500/15 text-cyan-300 border border-cyan-500/30'
                                }`}>
                                    {rem.tag}
                                </span>
                            </div>

                            <p className="text-xs text-slate-300 leading-relaxed p-3 rounded-xl bg-slate-800/60 border border-slate-700/60">
                                "{rem.remark}"
                            </p>

                            <div className="flex justify-between items-center text-[11px] text-slate-400 pt-1 border-t border-slate-800">
                                <span>Logged by: {rem.author}</span>
                                <span className="font-mono">{rem.date}</span>
                            </div>
                        </div>
                    ))}
                </div>

                {/* Add Remark Modal */}
                {isAddModalOpen && (
                    <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm animate-fade-in">
                        <div className="bg-[#0F172A] border border-slate-700 rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-4">
                            <div className="flex justify-between items-center pb-3 border-b border-slate-800">
                                <div>
                                    <h3 className="text-lg font-headline font-bold text-white">Record Student Remark</h3>
                                    <p className="text-xs text-slate-400">Save guidance and behavioral notes to dossier</p>
                                </div>
                                <button onClick={() => setIsAddModalOpen(false)} className="text-slate-400 hover:text-white p-1 rounded-lg hover:bg-slate-800 cursor-pointer">
                                    <span className="material-symbols-outlined">close</span>
                                </button>
                            </div>

                            <form onSubmit={handleAddRemark} className="space-y-4 text-xs">
                                <div className="grid grid-cols-2 gap-3">
                                    <div>
                                        <label className="block text-slate-300 font-bold uppercase tracking-wider mb-1">Student Full Name *</label>
                                        <input
                                            type="text"
                                            required
                                            value={newRemark.studentName}
                                            onChange={(e) => setNewRemark({ ...newRemark, studentName: e.target.value })}
                                            placeholder="e.g. Aarav Patel"
                                            className="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2 text-white focus:outline-none focus:border-indigo-500"
                                        />
                                    </div>
                                    <div>
                                        <label className="block text-slate-300 font-bold uppercase tracking-wider mb-1">Roll Number *</label>
                                        <input
                                            type="text"
                                            required
                                            value={newRemark.rollNo}
                                            onChange={(e) => setNewRemark({ ...newRemark, rollNo: e.target.value })}
                                            placeholder="e.g. FS23-001"
                                            className="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2 text-white font-mono focus:outline-none focus:border-indigo-500"
                                        />
                                    </div>
                                </div>

                                <div className="grid grid-cols-2 gap-3">
                                    <div>
                                        <label className="block text-slate-300 font-bold uppercase tracking-wider mb-1">Batch *</label>
                                        <select
                                            value={newRemark.batch}
                                            onChange={(e) => setNewRemark({ ...newRemark, batch: e.target.value })}
                                            className="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2 text-white focus:outline-none focus:border-indigo-500"
                                        >
                                            {batches.filter(b => b !== 'All Batches').map(b => (
                                                <option key={b} value={b}>{b}</option>
                                            ))}
                                        </select>
                                    </div>
                                    <div>
                                        <label className="block text-slate-300 font-bold uppercase tracking-wider mb-1">Category Tag</label>
                                        <select
                                            value={newRemark.tag}
                                            onChange={(e) => setNewRemark({ ...newRemark, tag: e.target.value })}
                                            className="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2 text-white focus:outline-none focus:border-indigo-500"
                                        >
                                            {tags.map(t => <option key={t} value={t}>{t}</option>)}
                                        </select>
                                    </div>
                                </div>

                                <div>
                                    <label className="block text-slate-300 font-bold uppercase tracking-wider mb-1">Faculty Remark & Guidance *</label>
                                    <textarea
                                        rows={3}
                                        required
                                        value={newRemark.remark}
                                        onChange={(e) => setNewRemark({ ...newRemark, remark: e.target.value })}
                                        placeholder="Detailed feedback regarding project performance, attendance pattern, or mentoring outcome..."
                                        className="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2 text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 resize-none"
                                    />
                                </div>

                                <div className="pt-3 border-t border-slate-800 flex justify-end gap-3">
                                    <button
                                        type="button"
                                        onClick={() => setIsAddModalOpen(false)}
                                        className="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-bold transition-all cursor-pointer"
                                    >
                                        Cancel
                                    </button>
                                    <button
                                        type="submit"
                                        className="px-6 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold transition-all cursor-pointer shadow-md shadow-indigo-600/30"
                                    >
                                        Record Remark
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                )}
            </div>
        </TeacherLayout>
    );
}
