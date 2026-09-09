import React, { useState } from 'react';
import StudentLayout from '@/Layouts/StudentLayout';
import { Link } from '@inertiajs/react';

const initialNotifications = [
    {
        id: 1,
        category: 'exam',
        title: 'Mid-Term Assessment Schedule Released',
        body: 'The mid-term examinations for Semester 3 will commence from August 05, 2026. Please check the curriculum tab for module-wise syllabus coverage.',
        time: '2 hours ago',
        read: false,
        icon: 'event_available',
        color: 'indigo'
    },
    {
        id: 2,
        category: 'academic',
        title: 'Assignment #2 Graded: 92 / 100',
        body: 'Your JavaScript DOM Interactive Quiz submission has been evaluated by Dr. Priya Sharma. Review faculty remarks in the Assignments tab.',
        time: 'Yesterday at 04:15 PM',
        read: false,
        icon: 'grade',
        color: 'emerald'
    },
    {
        id: 3,
        category: 'fees',
        title: 'Fee Installment #3 Due Reminder',
        body: 'Receipt #REC-2024-042 was generated earlier. Installment #3 for ₹15,000 is now due. Please clear before August 15 to avoid registration hold.',
        time: '3 days ago',
        read: true,
        icon: 'payments',
        color: 'amber'
    },
    {
        id: 4,
        category: 'academic',
        title: 'New Lecture Notes Uploaded for CS-102',
        body: 'Er. Sandeep Verma uploaded "Async_JS_Code_Starter.zip" and "Fetch_API_Guide.pdf". Accessible in Today\'s Classes page.',
        time: '4 days ago',
        read: true,
        icon: 'description',
        color: 'cyan'
    },
    {
        id: 5,
        category: 'exam',
        title: 'Attendance Debarment Safe-Zone Verification',
        body: 'Your monthly attendance percentage has been compiled at 92.4%. You are in the institutional Safe Zone for all upcoming lab vivas.',
        time: '1 week ago',
        read: true,
        icon: 'verified_user',
        color: 'emerald'
    },
];

export default function Notifications() {
    const [notifications, setNotifications] = useState(initialNotifications);
    const [filter, setFilter] = useState('all');
    const [toast, setToast] = useState(null);

    const toggleRead = (id) => {
        setNotifications(prev => prev.map(n => n.id === id ? { ...n, read: !n.read } : n));
    };

    const markAllRead = () => {
        setNotifications(prev => prev.map(n => ({ ...n, read: true })));
        setToast('All notifications marked as read.');
        setTimeout(() => setToast(null), 3000);
    };

    const filtered = notifications.filter(n => {
        if (filter === 'all') return true;
        if (filter === 'unread') return !n.read;
        return n.category === filter;
    });

    const unreadCount = notifications.filter(n => !n.read).length;

    return (
        <StudentLayout activePage="notifications" pageTitle="Campus Notifications & Alerts">
            <div className="space-y-8 pb-8 max-w-5xl mx-auto w-full">
                {/* Header */}
                <div className="p-6 sm:p-7 rounded-2xl bg-gradient-to-r from-[#0F172A] via-[#1E293B] to-[#0F172A] border border-slate-700/80 shadow-lg flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <div className="flex items-center gap-2 mb-1.5">
                            <span className="text-indigo-400 text-xs font-bold uppercase tracking-wider font-mono">ACTIVITY INBOX</span>
                            <span className="text-slate-600 text-xs">•</span>
                            <span className="text-emerald-400 text-xs font-semibold">{unreadCount} Unread Alerts</span>
                        </div>
                        <h2 className="text-2xl sm:text-3xl font-headline font-black text-white tracking-tight">Campus Bulletin & Notices</h2>
                        <p className="text-slate-300 text-xs sm:text-sm mt-1">Official circulars, grades, fee due alerts, and schedule changes.</p>
                    </div>

                    <div className="flex items-center gap-3 shrink-0">
                        <button 
                            onClick={markAllRead}
                            className="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold shadow-lg shadow-indigo-600/30 transition-all"
                        >
                            <span className="material-symbols-outlined text-[18px]">done_all</span>
                            Mark All as Read
                        </button>
                    </div>
                </div>

                {toast && (
                    <div className="p-4 rounded-xl bg-emerald-950/90 border border-emerald-500/50 text-emerald-200 text-sm font-semibold flex items-center gap-2 shadow-lg animate-in fade-in duration-200">
                        <span className="material-symbols-outlined text-emerald-400">check_circle</span>
                        {toast}
                    </div>
                )}

                {/* Filter Tabs */}
                <div className="flex items-center gap-2 overflow-x-auto pb-1">
                    {[
                        { id: 'all', label: 'All Notices', count: notifications.length },
                        { id: 'unread', label: 'Unread Only', count: unreadCount },
                        { id: 'academic', label: 'Academics & Grades' },
                        { id: 'exam', label: 'Examinations' },
                        { id: 'fees', label: 'Fees & Dues' },
                    ].map(tab => (
                        <button
                            key={tab.id}
                            onClick={() => setFilter(tab.id)}
                            className={`flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold transition-all whitespace-nowrap ${
                                filter === tab.id
                                    ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/30'
                                    : 'bg-slate-800 text-slate-400 hover:text-white hover:bg-slate-700'
                            }`}
                        >
                            <span>{tab.label}</span>
                            {tab.count !== undefined && (
                                <span className={`px-1.5 py-0.2 rounded-full text-[10px] ${filter === tab.id ? 'bg-indigo-800 text-white' : 'bg-slate-700 text-slate-300'}`}>{tab.count}</span>
                            )}
                        </button>
                    ))}
                </div>

                {/* Notifications List */}
                <div className="space-y-3.5">
                    {filtered.length > 0 ? (
                        filtered.map((n) => (
                            <div 
                                key={n.id}
                                className={`rounded-2xl p-5 sm:p-6 transition-all border flex items-start justify-between gap-4 ${
                                    !n.read 
                                        ? 'bg-[#131C31] border-indigo-500/40 shadow-lg shadow-indigo-500/5 ring-1 ring-indigo-500/20' 
                                        : 'bg-[#0F172A] border-slate-700/80 opacity-85 hover:opacity-100'
                                }`}
                            >
                                <div className="flex items-start gap-4">
                                    <div className={`w-11 h-11 rounded-2xl flex items-center justify-center shrink-0 border ${
                                        n.color === 'indigo' ? 'bg-indigo-500/20 text-indigo-400 border-indigo-500/30' :
                                        n.color === 'emerald' ? 'bg-emerald-500/20 text-emerald-400 border-emerald-500/30' :
                                        n.color === 'amber' ? 'bg-amber-500/20 text-amber-400 border-amber-500/30' :
                                        'bg-cyan-500/20 text-cyan-400 border-cyan-500/30'
                                    }`}>
                                        <span className="material-symbols-outlined text-[22px]">{n.icon}</span>
                                    </div>
                                    <div className="space-y-1">
                                        <div className="flex flex-wrap items-center gap-2">
                                            <h3 className="font-headline font-bold text-white text-base">{n.title}</h3>
                                            {!n.read && (
                                                <span className="px-2 py-0.5 rounded-full bg-indigo-500 text-white text-[9px] font-bold uppercase tracking-wider">
                                                    New
                                                </span>
                                            )}
                                        </div>
                                        <p className="text-xs sm:text-sm text-slate-300 leading-relaxed">{n.body}</p>
                                        <span className="text-[11px] text-slate-400 font-mono mt-1 block">{n.time}</span>
                                    </div>
                                </div>

                                <button
                                    onClick={() => toggleRead(n.id)}
                                    className="p-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800 transition-colors shrink-0"
                                    title={n.read ? 'Mark as Unread' : 'Mark as Read'}
                                >
                                    <span className="material-symbols-outlined text-[20px]">
                                        {n.read ? 'mark_chat_unread' : 'mark_chat_read'}
                                    </span>
                                </button>
                            </div>
                        ))
                    ) : (
                        <div className="p-12 text-center text-slate-400 bg-[#0F172A] border border-slate-700/80 rounded-2xl">
                            No notifications found in this category.
                        </div>
                    )}
                </div>
            </div>
        </StudentLayout>
    );
}
