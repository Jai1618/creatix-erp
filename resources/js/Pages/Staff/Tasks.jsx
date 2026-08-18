import React, { useState } from 'react';
import StaffLayout from '@/Layouts/StaffLayout';

export default function Tasks() {
    const [tasks, setTasks] = useState([
        { id: 1, title: 'Upload Mid-Term Exam Question Papers', category: 'Academics', priority: 'High', color: 'red', dueDate: 'Oct 26, 2023', completed: false },
        { id: 2, title: 'Verify Student Attendance Shortage List', category: 'Administration', priority: 'Medium', color: 'amber', dueDate: 'Oct 28, 2023', completed: false },
        { id: 3, title: 'Grade CS-301 Assignment 2 Submissions', category: 'Grading', priority: 'High', color: 'red', dueDate: 'Oct 27, 2023', completed: true },
        { id: 4, title: 'Submit AI Lab Equipment Requirement Note', category: 'Infrastructure', priority: 'Low', color: 'cyan', dueDate: 'Nov 02, 2023', completed: false },
        { id: 5, title: 'Prepare Faculty Monthly Progress Report', category: 'Reporting', priority: 'Medium', color: 'amber', dueDate: 'Nov 05, 2023', completed: false },
    ]);

    const toggleTask = (id) => {
        setTasks(prev => prev.map(t => t.id === id ? { ...t, completed: !t.completed } : t));
    };

    const pendingCount = tasks.filter(t => !t.completed).length;
    const completedCount = tasks.filter(t => t.completed).length;

    return (
        <StaffLayout activePage="tasks" pageTitle="My Tasks & Assignments">
            <div className="max-w-7xl mx-auto space-y-6">
                {/* Header */}
                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h2 className="font-headline text-2xl font-bold text-white">Tasks & Work Milestones</h2>
                        <p className="text-slate-400 text-sm mt-1">Manage assigned operational, grading, and administrative tasks</p>
                    </div>
                    <div className="flex gap-4">
                        <div className="glass-card px-4 py-2 flex items-center gap-3">
                            <span className="w-3 h-3 rounded-full bg-amber-400"></span>
                            <span className="text-xs font-bold text-white">{pendingCount} Pending</span>
                        </div>
                        <div className="glass-card px-4 py-2 flex items-center gap-3">
                            <span className="w-3 h-3 rounded-full bg-emerald-400"></span>
                            <span className="text-xs font-bold text-white">{completedCount} Completed</span>
                        </div>
                    </div>
                </div>

                {/* Tasks List */}
                <div className="glass-card rounded-xl overflow-hidden p-6 space-y-3">
                    {tasks.map(task => (
                        <div 
                            key={task.id}
                            className={`p-4 rounded-xl border transition-all flex items-center justify-between gap-4 ${
                                task.completed 
                                    ? 'bg-[#1A1A2E]/30 border-white/5 opacity-60' 
                                    : 'bg-[#1A1A2E]/70 border-white/10 hover:border-indigo-500/40'
                            }`}
                        >
                            <div className="flex items-center gap-4">
                                <button 
                                    onClick={() => toggleTask(task.id)}
                                    className={`w-6 h-6 rounded-lg border flex items-center justify-center transition-all ${
                                        task.completed 
                                            ? 'bg-emerald-500 border-emerald-400 text-black' 
                                            : 'border-white/20 hover:border-indigo-400 text-transparent'
                                    }`}
                                >
                                    <span className="material-symbols-outlined text-[16px] font-bold">check</span>
                                </button>

                                <div>
                                    <h4 className={`text-sm font-semibold text-white ${task.completed ? 'line-through text-slate-400' : ''}`}>
                                        {task.title}
                                    </h4>
                                    <div className="flex items-center gap-3 mt-1 text-xs text-slate-400">
                                        <span>{task.category}</span>
                                        <span>•</span>
                                        <span className="flex items-center gap-1 font-mono">
                                            <span className="material-symbols-outlined text-[14px]">event</span>
                                            {task.dueDate}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <span className={`px-2.5 py-1 text-[10px] font-bold rounded-full uppercase tracking-wider ${
                                task.priority === 'High' ? 'bg-red-500/10 text-red-400 border border-red-500/20' :
                                task.priority === 'Medium' ? 'bg-amber-500/10 text-amber-400 border border-amber-500/20' :
                                'bg-cyan-500/10 text-cyan-400 border border-cyan-500/20'
                            }`}>
                                {task.priority}
                            </span>
                        </div>
                    ))}
                </div>
            </div>
        </StaffLayout>
    );
}
