import React, { useState } from 'react';
import StaffLayout from '@/Layouts/StaffLayout';

export default function Notifications() {
    const [filter, setFilter] = useState('all');

    const notifs = [
        { id: 1, title: 'Faculty Meeting Rescheduled', text: "Tomorrow's sync moved to 3:00 PM in Main Hall.", category: 'announcements', time: '10 mins ago', icon: 'campaign', color: 'blue' },
        { id: 2, title: 'Leave Application Approved', text: 'Your casual leave request for Oct 26 has been approved by HOD.', category: 'leave', time: '2 hours ago', icon: 'fact_check', color: 'emerald' },
        { id: 3, title: '15 New Assignment Submissions', text: 'Students uploaded DSA Assignment 2 for review.', category: 'tasks', time: 'Yesterday', icon: 'assignment_add', color: 'indigo' },
        { id: 4, title: 'Exam Hall Invigilation Duties Assigned', text: 'You are assigned as chief invigilator for Block B Room 102 on Nov 05.', category: 'announcements', time: '2 days ago', icon: 'badge', color: 'purple' },
    ];

    const filteredNotifs = filter === 'all' ? notifs : notifs.filter(n => n.category === filter);

    return (
        <StaffLayout activePage="notifications" pageTitle="Notifications & Announcements">
            <div className="max-w-7xl mx-auto space-y-6">
                {/* Header */}
                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h2 className="font-headline text-2xl font-bold text-white">Staff Notifications & Notice Board</h2>
                        <p className="text-slate-400 text-sm mt-1">Official circulars, leave status alerts, and task notifications</p>
                    </div>
                    <div className="flex gap-2">
                        {['all', 'announcements', 'leave', 'tasks'].map(cat => (
                            <button
                                key={cat}
                                onClick={() => setFilter(cat)}
                                className={`px-3.5 py-1.5 rounded-lg text-xs font-bold capitalize transition-all ${
                                    filter === cat 
                                        ? 'bg-indigo-600 text-white shadow-md' 
                                        : 'bg-white/5 text-slate-400 hover:text-white hover:bg-white/10'
                                }`}
                            >
                                {cat}
                            </button>
                        ))}
                    </div>
                </div>

                {/* Notifications List */}
                <div className="glass-card rounded-xl overflow-hidden divide-y divide-white/5">
                    {filteredNotifs.map(n => (
                        <div key={n.id} className="p-5 flex items-start gap-4 hover:bg-white/[0.01] transition-colors">
                            <div className="w-10 h-10 rounded-xl bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center text-indigo-400 shrink-0">
                                <span className="material-symbols-outlined">{n.icon}</span>
                            </div>
                            <div className="flex-1 min-w-0">
                                <div className="flex justify-between items-baseline">
                                    <h4 className="font-bold text-white text-base">{n.title}</h4>
                                    <span className="text-xs text-slate-500 font-mono">{n.time}</span>
                                </div>
                                <p className="text-xs text-slate-400 mt-1">{n.text}</p>
                            </div>
                        </div>
                    ))}
                </div>
            </div>
        </StaffLayout>
    );
}
