import React, { useState, useEffect } from 'react';
import { router } from '@inertiajs/react';
import StaffLayout from '@/Layouts/StaffLayout';

export default function Tasks({ tasks: initialTasks = [], pendingCount = 0, completedCount = 0 }) {
    const [tasks, setTasks] = useState(initialTasks);

    useEffect(() => {
        setTasks(initialTasks);
    }, [initialTasks]);

    const defaultTasks = [
        { id: 1, title: 'Upload Mid-Term Exam Question Papers', category: 'Academics', priority: 'High', color: 'red', dueDate: 'Oct 26, 2026', completed: false },
        { id: 2, title: 'Verify Student Attendance Shortage List', category: 'Administration', priority: 'Medium', color: 'amber', dueDate: 'Oct 28, 2026', completed: false },
        { id: 3, title: 'Grade CS-301 Assignment 2 Submissions', category: 'Grading', priority: 'High', color: 'red', dueDate: 'Oct 27, 2026', completed: true },
        { id: 4, title: 'Submit AI Lab Equipment Requirement Note', category: 'Infrastructure', priority: 'Low', color: 'cyan', dueDate: 'Nov 02, 2026', completed: false },
        { id: 5, title: 'Prepare Faculty Monthly Progress Report', category: 'Reporting', priority: 'Medium', color: 'amber', dueDate: 'Nov 05, 2026', completed: false },
    ];

    const currentTasks = tasks.length > 0 ? tasks : defaultTasks;

    const toggleTask = (id) => {
        // Optimistic UI toggle
        setTasks(prev => prev.map(t => t.id === id ? { ...t, completed: !t.completed } : t));

        router.post(`/staff/tasks/${id}/toggle`, {}, {
            preserveScroll: true,
        });
    };

    const curPending = currentTasks.filter(t => !t.completed).length;
    const curCompleted = currentTasks.filter(t => t.completed).length;

    return (
        <StaffLayout activePage="tasks" pageTitle="My Tasks & Assignments">
            <div className="max-w-7xl mx-auto space-y-6">
                {/* Header */}
                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-6 rounded-2xl bg-[#0F172A] border border-slate-700/80 shadow-lg">
                    <div>
                        <h2 className="font-headline text-2xl font-bold text-white tracking-tight">Assigned Tasks & Action Items</h2>
                        <p className="text-slate-300 text-sm mt-1">Manage operational checklists, grading deadlines, and departmental deliverables</p>
                    </div>
                    <div className="flex gap-3">
                        <div className="bg-[#1E293B] border border-slate-700 px-4 py-2 rounded-xl flex items-center gap-2.5 shadow-sm">
                            <span className="w-3 h-3 rounded-full bg-amber-400 shadow-[0_0_8px_rgba(251,191,36,0.8)]"></span>
                            <span className="text-xs font-bold text-white">{curPending} Pending</span>
                        </div>
                        <div className="bg-[#1E293B] border border-slate-700 px-4 py-2 rounded-xl flex items-center gap-2.5 shadow-sm">
                            <span className="w-3 h-3 rounded-full bg-emerald-400 shadow-[0_0_8px_rgba(52,211,153,0.8)]"></span>
                            <span className="text-xs font-bold text-white">{curCompleted} Completed</span>
                        </div>
                    </div>
                </div>

                {/* Tasks List */}
                <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl overflow-hidden p-6 space-y-3.5 shadow-xl">
                    <div className="pb-3 border-b border-slate-700">
                        <h3 className="font-headline font-bold text-white text-base">Current Task Pipeline</h3>
                        <p className="text-xs text-slate-300 mt-0.5">Click the checkbox to complete an item</p>
                    </div>

                    {currentTasks.map(task => (
                        <div 
                            key={task.id}
                            className={`p-4.5 rounded-2xl border transition-all flex items-center justify-between gap-4 shadow-sm ${
                                task.completed 
                                    ? 'bg-[#1E293B]/40 border-slate-800 opacity-60' 
                                    : 'bg-[#1E293B] border-slate-700 hover:border-cyan-500/50'
                            }`}
                        >
                            <div className="flex items-center gap-4">
                                <button 
                                    type="button"
                                    onClick={() => toggleTask(task.id)}
                                    className={`w-7 h-7 rounded-xl border flex items-center justify-center transition-all cursor-pointer ${
                                        task.completed 
                                            ? 'bg-emerald-500 border-emerald-400 text-slate-950 shadow-md shadow-emerald-500/30' 
                                            : 'border-slate-600 bg-slate-800 hover:border-cyan-400 text-transparent'
                                    }`}
                                >
                                    <span className="material-symbols-outlined text-[18px] font-extrabold">check</span>
                                </button>

                                <div>
                                    <h4 className={`text-sm font-bold ${task.completed ? 'line-through text-slate-400' : 'text-white'}`}>
                                        {task.title}
                                    </h4>
                                    <div className="flex items-center gap-3 mt-1 text-xs text-slate-300 font-medium">
                                        <span className="text-cyan-400 font-bold">{task.category}</span>
                                        <span>•</span>
                                        <span className="flex items-center gap-1 font-mono text-slate-300">
                                            <span className="material-symbols-outlined text-[15px] text-slate-400">event</span>
                                            {task.dueDate}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <span className={`px-3 py-1 text-xs font-bold rounded-full uppercase tracking-wider ${
                                task.priority === 'High' ? 'bg-red-500/15 text-red-300 border border-red-500/30 shadow-sm' :
                                task.priority === 'Medium' ? 'bg-amber-500/15 text-amber-300 border border-amber-500/30 shadow-sm' :
                                'bg-cyan-500/15 text-cyan-300 border border-cyan-500/30 shadow-sm'
                            }`}>
                                {task.priority} Priority
                            </span>
                        </div>
                    ))}
                </div>
            </div>
        </StaffLayout>
    );
}
