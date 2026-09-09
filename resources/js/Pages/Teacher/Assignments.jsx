import React, { useState } from 'react';
import TeacherLayout from '@/Layouts/TeacherLayout';
import { Link, router } from '@inertiajs/react';

export default function Assignments({ batches = [], assignments = [], stats = {} }) {
    const [isCreateOpen, setIsCreateOpen] = useState(false);
    const [filterStatus, setFilterStatus] = useState('all');
    const [searchQuery, setSearchQuery] = useState('');
    const [formData, setFormData] = useState({
        title: '',
        batch: batches[1] || 'FS-Nov23',
        due: '',
        maxMarks: 50,
        description: '',
    });

    const filteredAssignments = assignments.filter(a => {
        const matchesStatus = filterStatus === 'all' || a.status.toLowerCase() === filterStatus.toLowerCase();
        const matchesSearch = a.title.toLowerCase().includes(searchQuery.toLowerCase()) || 
                              a.batch.toLowerCase().includes(searchQuery.toLowerCase());
        return matchesStatus && matchesSearch;
    });

    const handleCreate = (e) => {
        e.preventDefault();
        router.post('/teacher/assignments', formData, {
            onSuccess: () => {
                setIsCreateOpen(false);
                setFormData({ title: '', batch: batches[1] || 'FS-Nov23', due: '', maxMarks: 50, description: '' });
            }
        });
    };

    const handleDelete = (id) => {
        if (confirm('Are you sure you want to delete this assignment?')) {
            router.delete(`/teacher/assignments/${id}`);
        }
    };

    return (
        <TeacherLayout activePage="assignments" pageTitle="Coursework & Assignments">
            <div className="max-w-7xl mx-auto space-y-8 pb-8">
                {/* Header Banner */}
                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-6 rounded-2xl bg-gradient-to-r from-[#0F172A] via-[#1E293B] to-[#0F172A] border border-slate-700/80 shadow-lg">
                    <div>
                        <span className="text-indigo-400 text-xs font-bold uppercase tracking-wider">Assignments & Submissions Pipeline</span>
                        <h2 className="text-2xl md:text-3xl font-headline font-extrabold text-white tracking-tight mt-1">
                            Course Assignments
                        </h2>
                        <p className="text-slate-300 text-sm mt-1">Publish coursework, specify grading rubrics, and evaluate student project uploads.</p>
                    </div>
                    <button
                        onClick={() => setIsCreateOpen(true)}
                        className="px-5 py-2.5 rounded-xl bg-gradient-to-r from-indigo-600 to-cyan-600 hover:from-indigo-500 hover:to-cyan-500 text-white text-xs font-bold shadow-lg shadow-indigo-600/30 transition-all flex items-center gap-2 cursor-pointer shrink-0"
                    >
                        <span className="material-symbols-outlined text-[18px]">add</span>
                        Create Assignment
                    </button>
                </div>

                {/* KPI Metrics */}
                <div className="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <div className="p-4 rounded-2xl bg-[#0F172A] border border-slate-700/80 shadow-md">
                        <span className="text-xs uppercase tracking-wider font-bold text-slate-400">Total Assignments</span>
                        <div className="text-2xl font-bold text-white mt-1">{stats.totalAssignments || 8} Published</div>
                        <span className="text-xs text-indigo-400 mt-1 block">Across all active batches</span>
                    </div>
                    <div className="p-4 rounded-2xl bg-[#0F172A] border border-slate-700/80 shadow-md">
                        <span className="text-xs uppercase tracking-wider font-bold text-slate-400">Active Deadlines</span>
                        <div className="text-2xl font-bold text-emerald-400 mt-1">{stats.activeAssignments || 3} Active</div>
                        <span className="text-xs text-emerald-500 mt-1 block">Open for student submissions</span>
                    </div>
                    <div className="p-4 rounded-2xl bg-[#0F172A] border border-slate-700/80 shadow-md">
                        <span className="text-xs uppercase tracking-wider font-bold text-slate-400">Awaiting Grade</span>
                        <div className="text-2xl font-bold text-amber-400 mt-1">{stats.pendingToGrade || 15} Submissions</div>
                        <span className="text-xs text-amber-500 mt-1 block">Ready for review</span>
                    </div>
                    <div className="p-4 rounded-2xl bg-[#0F172A] border border-slate-700/80 shadow-md">
                        <span className="text-xs uppercase tracking-wider font-bold text-slate-400">Avg Submission Rate</span>
                        <div className="text-2xl font-bold text-cyan-400 mt-1">{stats.avgSubmissionRate || '86.5%'}</div>
                        <span className="text-xs text-cyan-500 mt-1 block">High on-time turnaround</span>
                    </div>
                </div>

                {/* Filters & Search */}
                <div className="flex flex-col sm:flex-row justify-between items-stretch sm:items-center gap-4 bg-[#0F172A] p-4 rounded-2xl border border-slate-700/80">
                    <div className="flex items-center gap-2">
                        {['all', 'active', 'closed'].map((status) => (
                            <button
                                key={status}
                                onClick={() => setFilterStatus(status)}
                                className={`px-4 py-2 rounded-xl text-xs font-bold capitalize transition-all cursor-pointer ${
                                    filterStatus === status
                                        ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/30'
                                        : 'bg-slate-800 text-slate-400 hover:text-white'
                                }`}
                            >
                                {status}
                            </button>
                        ))}
                    </div>
                    <div className="relative">
                        <span className="material-symbols-outlined absolute left-3 top-2.5 text-slate-400 text-[18px]">search</span>
                        <input
                            type="text"
                            value={searchQuery}
                            onChange={(e) => setSearchQuery(e.target.value)}
                            placeholder="Search assignments..."
                            className="w-full sm:w-64 bg-slate-800/80 border border-slate-700 rounded-xl pl-9 pr-4 py-2 text-xs text-white placeholder-slate-400 focus:outline-none"
                        />
                    </div>
                </div>

                {/* Assignments List */}
                <div className="space-y-4">
                    {filteredAssignments.map((a) => (
                        <div key={a.id} className="p-5 rounded-2xl bg-[#0F172A] border border-slate-700/80 hover:border-indigo-500/50 shadow-lg flex flex-col md:flex-row md:items-center justify-between gap-5 transition-all group">
                            <div className="space-y-2 flex-1">
                                <div className="flex flex-wrap items-center gap-2">
                                    <span className="px-2.5 py-0.5 rounded-lg bg-indigo-500/15 text-indigo-300 border border-indigo-500/25 font-mono text-xs font-bold">
                                        {a.batch}
                                    </span>
                                    <span className={`px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider ${
                                        a.status === 'active' ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-500/30' :
                                        'bg-slate-800 text-slate-400 border border-slate-700'
                                    }`}>
                                        {a.status}
                                    </span>
                                    <span className="text-slate-400 text-xs">• Max Score: {a.maxMarks}M</span>
                                </div>
                                <h3 className="text-base font-bold text-white group-hover:text-indigo-300 transition-colors">{a.title}</h3>
                                <p className="text-xs text-slate-300 line-clamp-1">{a.description}</p>
                                <div className="flex flex-wrap items-center gap-4 text-xs text-slate-400 pt-1">
                                    <span className="flex items-center gap-1">
                                        <span className="material-symbols-outlined text-[16px] text-slate-400">calendar_today</span>
                                        Due: {a.due}
                                    </span>
                                    <span className="flex items-center gap-1">
                                        <span className="material-symbols-outlined text-[16px] text-slate-400">attach_file</span>
                                        {a.attachments}
                                    </span>
                                </div>
                            </div>

                            {/* Submission Progress & Actions */}
                            <div className="flex flex-col sm:flex-row sm:items-center gap-4 shrink-0 pt-3 md:pt-0 border-t md:border-t-0 border-slate-800">
                                <div className="text-left sm:text-right space-y-1">
                                    <div className="text-xs font-bold text-white">
                                        {a.submitted} / {a.total} Submitted
                                    </div>
                                    <div className="w-32 bg-slate-800 h-2 rounded-full overflow-hidden">
                                        <div 
                                            className="bg-gradient-to-r from-indigo-500 to-cyan-400 h-full rounded-full" 
                                            style={{ width: `${(a.submitted / a.total) * 100}%` }}
                                        ></div>
                                    </div>
                                    <span className="text-[10px] text-slate-400">{a.graded} Graded</span>
                                </div>

                                <div className="flex items-center gap-2">
                                    <Link
                                        href={`/teacher/assignments/submissions?id=${a.id}`}
                                        className="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold transition-all shadow-md shadow-indigo-600/30 flex items-center gap-1.5"
                                    >
                                        <span className="material-symbols-outlined text-[16px]">grading</span>
                                        Review Submissions
                                    </Link>
                                    <button
                                        onClick={() => handleDelete(a.id)}
                                        className="p-2 rounded-xl bg-slate-800 hover:bg-red-500/10 text-slate-400 hover:text-red-300 border border-slate-700 hover:border-red-500/30 transition-all cursor-pointer"
                                        title="Delete Assignment"
                                    >
                                        <span className="material-symbols-outlined text-[18px]">delete</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    ))}
                </div>

                {/* Create Assignment Modal */}
                {isCreateOpen && (
                    <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm animate-fade-in">
                        <div className="bg-[#0F172A] border border-slate-700 rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-4">
                            <div className="flex justify-between items-center pb-3 border-b border-slate-800">
                                <div>
                                    <h3 className="text-lg font-headline font-bold text-white">Create New Assignment</h3>
                                    <p className="text-xs text-slate-400">Post instructions and assignment rubric to batch portal</p>
                                </div>
                                <button onClick={() => setIsCreateOpen(false)} className="text-slate-400 hover:text-white p-1 rounded-lg hover:bg-slate-800 cursor-pointer">
                                    <span className="material-symbols-outlined">close</span>
                                </button>
                            </div>

                            <form onSubmit={handleCreate} className="space-y-4 text-xs">
                                <div>
                                    <label className="block text-slate-300 font-bold uppercase tracking-wider mb-1">Assignment Title *</label>
                                    <input
                                        type="text"
                                        required
                                        value={formData.title}
                                        onChange={(e) => setFormData({ ...formData, title: e.target.value })}
                                        placeholder="e.g. React 19 State Management & Custom Hooks Sprint"
                                        className="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500"
                                    />
                                </div>

                                <div className="grid grid-cols-2 gap-3">
                                    <div>
                                        <label className="block text-slate-300 font-bold uppercase tracking-wider mb-1">Target Cohort / Batch *</label>
                                        <select
                                            value={formData.batch}
                                            onChange={(e) => setFormData({ ...formData, batch: e.target.value })}
                                            className="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus:border-indigo-500"
                                        >
                                            {batches.filter(b => b !== 'All Batches').map(b => (
                                                <option key={b} value={b}>{b}</option>
                                            ))}
                                        </select>
                                    </div>
                                    <div>
                                        <label className="block text-slate-300 font-bold uppercase tracking-wider mb-1">Maximum Marks *</label>
                                        <input
                                            type="number"
                                            required
                                            value={formData.maxMarks}
                                            onChange={(e) => setFormData({ ...formData, maxMarks: parseInt(e.target.value) || 50 })}
                                            className="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus:border-indigo-500"
                                        />
                                    </div>
                                </div>

                                <div>
                                    <label className="block text-slate-300 font-bold uppercase tracking-wider mb-1">Submission Deadline *</label>
                                    <input
                                        type="date"
                                        required
                                        value={formData.due}
                                        onChange={(e) => setFormData({ ...formData, due: e.target.value })}
                                        className="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus:border-indigo-500"
                                    />
                                </div>

                                <div>
                                    <label className="block text-slate-300 font-bold uppercase tracking-wider mb-1">Instructions & Problem Statement</label>
                                    <textarea
                                        rows={3}
                                        value={formData.description}
                                        onChange={(e) => setFormData({ ...formData, description: e.target.value })}
                                        placeholder="Detailed deliverables, repo submission requirements..."
                                        className="w-full bg-slate-900 border border-slate-700 rounded-xl px-3.5 py-2.5 text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 resize-none"
                                    />
                                </div>

                                <div className="pt-3 border-t border-slate-800 flex justify-end gap-3">
                                    <button
                                        type="button"
                                        onClick={() => setIsCreateOpen(false)}
                                        className="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-bold transition-all cursor-pointer"
                                    >
                                        Cancel
                                    </button>
                                    <button
                                        type="submit"
                                        className="px-6 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold transition-all cursor-pointer shadow-md shadow-indigo-600/30"
                                    >
                                        Publish Assignment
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
