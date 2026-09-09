import React, { useState } from 'react';
import { router } from '@inertiajs/react';
import StaffLayout from '@/Layouts/StaffLayout';

export default function Notifications({ notifications: initialNotifs = [] }) {
    const [filter, setFilter] = useState('all');

    const defaultNotifs = [
        { id: 1, title: 'Faculty Meeting Rescheduled', text: "Tomorrow's sync moved to 3:00 PM in Main Hall.", category: 'announcements', time: '10 mins ago', icon: 'campaign', color: 'blue', is_read: false },
        { id: 2, title: 'Leave Application Approved', text: 'Your casual leave request for Oct 26 has been approved by HOD.', category: 'leave', time: '2 hours ago', icon: 'fact_check', color: 'emerald', is_read: false },
        { id: 3, title: '15 New Assignment Submissions', text: 'Students uploaded DSA Assignment 2 for review.', category: 'tasks', time: 'Yesterday', icon: 'assignment_add', color: 'indigo', is_read: false },
        { id: 4, title: 'Exam Hall Invigilation Duties Assigned', text: 'You are assigned as chief invigilator for Block B Room 102 on Nov 05.', category: 'announcements', time: '2 days ago', icon: 'badge', color: 'purple', is_read: true },
    ];

    const notifs = initialNotifs.length > 0 ? initialNotifs : defaultNotifs;
    const filteredNotifs = filter === 'all' ? notifs : notifs.filter(n => n.category === filter);

    const markRead = (id) => {
        router.patch(`/staff/notifications/${id}/read`, {}, {
            preserveScroll: true,
        });
    };

    return (
        <StaffLayout activePage="notifications" pageTitle="Notifications & Announcements">
            <div className="max-w-7xl mx-auto space-y-6">
                {/* Header */}
                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-6 rounded-2xl bg-[#0F172A] border border-slate-700/80 shadow-lg">
                    <div>
                        <h2 className="font-headline text-2xl font-bold text-white tracking-tight">Staff Notices & Announcements</h2>
                        <p className="text-slate-300 text-sm mt-1">Official circulars, leave approvals, student submissions, and task updates</p>
                    </div>
                    <div className="flex gap-2 bg-[#1E293B] p-1.5 rounded-xl border border-slate-700">
                        {['all', 'announcements', 'leave', 'tasks'].map(cat => (
                            <button
                                key={cat}
                                onClick={() => setFilter(cat)}
                                className={`px-4 py-2 rounded-lg text-xs font-bold capitalize transition-all cursor-pointer ${
                                    filter === cat 
                                        ? 'bg-cyan-500 text-slate-950 shadow-md shadow-cyan-500/30' 
                                        : 'text-slate-300 hover:text-white hover:bg-slate-700/60'
                                }`}
                            >
                                {cat}
                            </button>
                        ))}
                    </div>
                </div>

                {/* Notifications List */}
                <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl overflow-hidden divide-y divide-slate-800 shadow-xl">
                    {filteredNotifs.length === 0 ? (
                        <div className="p-16 text-center text-slate-300">
                            <span className="material-symbols-outlined text-5xl text-slate-500 mb-2">notifications_off</span>
                            <p className="text-sm font-semibold">No notifications found under this category.</p>
                        </div>
                    ) : (
                        filteredNotifs.map(n => (
                            <div key={n.id} className="p-6 flex items-start justify-between gap-4 hover:bg-slate-800/40 transition-colors group">
                                <div className="flex items-start gap-4">
                                    <div className="w-11 h-11 rounded-xl bg-cyan-500/15 border border-cyan-500/30 flex items-center justify-center text-cyan-300 shrink-0 mt-0.5">
                                        <span className="material-symbols-outlined text-2xl">{n.icon}</span>
                                    </div>
                                    <div className="flex-1 min-w-0">
                                        <div className="flex items-center gap-3">
                                            <h4 className="font-bold text-white text-base">{n.title}</h4>
                                            {!n.is_read && (
                                                <span className="w-2.5 h-2.5 rounded-full bg-cyan-400 shadow-[0_0_8px_rgba(0,163,255,0.9)]"></span>
                                            )}
                                        </div>
                                        <p className="text-xs text-slate-300 font-medium mt-1">{n.text}</p>
                                        <span className="text-xs text-slate-400 font-mono mt-2 block font-semibold">{n.time}</span>
                                    </div>
                                </div>
                                {!n.is_read && (
                                    <button 
                                        onClick={() => markRead(n.id)}
                                        className="text-xs text-cyan-300 hover:text-cyan-200 font-bold px-3 py-1.5 rounded-xl bg-cyan-500/15 border border-cyan-500/30 hover:bg-cyan-500/25 transition-all cursor-pointer shrink-0"
                                    >
                                        Mark as Read
                                    </button>
                                )}
                            </div>
                        ))
                    )}
                </div>
            </div>
        </StaffLayout>
    );
}
