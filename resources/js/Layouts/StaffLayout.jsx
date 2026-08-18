import React, { useState, useEffect, useRef } from 'react';
import { Link, usePage, router } from '@inertiajs/react';

export default function StaffLayout({ children, activePage = 'dashboard', pageTitle = 'Dashboard' }) {
    const { auth, flash } = usePage().props;
    const user = auth?.user;
    const userName = user?.name || 'Staff Member';
    const [isSidebarOpen, setIsSidebarOpen] = useState(false);
    const [toasts, setToasts] = useState([]);
    const [isProfileOpen, setIsProfileOpen] = useState(false);
    const profileRef = useRef(null);

    useEffect(() => {
        const handler = (e) => { if (profileRef.current && !profileRef.current.contains(e.target)) setIsProfileOpen(false); };
        document.addEventListener('mousedown', handler);
        return () => document.removeEventListener('mousedown', handler);
    }, []);

    useEffect(() => {
        if (flash?.success) addToast(flash.success, 'success');
        if (flash?.error) addToast(flash.error, 'error');
    }, [flash]);

    const addToast = (msg, type = 'success') => {
        const id = Date.now();
        setToasts(prev => [...prev, { id, msg, type }]);
        setTimeout(() => setToasts(prev => prev.filter(t => t.id !== id)), 4000);
    };

    const isActive = (page) => activePage === page;
    const NavLink = ({ href, icon, label, active }) => (
        <Link href={href} className={`flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium transition-all ${active ? 'bg-indigo-500/20 text-indigo-400 border border-indigo-500/30' : 'text-slate-400 hover:text-white hover:bg-white/5'}`}>
            <span className="material-symbols-outlined" style={{ fontSize: '18px' }}>{icon}</span>
            {label}
        </Link>
    );

    return (
        <div className="min-h-screen bg-[#0F0F1A] text-slate-200 font-body antialiased flex">
            <nav className={`flex flex-col h-screen py-4 bg-[#16213E] border-r border-white/10 fixed left-0 top-0 w-60 z-50 overflow-y-auto transition-transform duration-300 ${isSidebarOpen ? 'translate-x-0' : '-translate-x-full'} md:translate-x-0`}>
                <div className="px-5 mb-5 flex items-center gap-3 shrink-0">
                    <div className="w-8 h-8 rounded-lg bg-indigo-500/20 border border-indigo-500/30 flex items-center justify-center">
                        <span className="material-symbols-outlined text-indigo-400" style={{ fontSize: '18px' }}>build</span>
                    </div>
                    <div>
                        <div className="text-indigo-400 font-headline font-bold text-base leading-tight">Creatix ERP</div>
                        <div className="text-slate-500 text-[10px] tracking-wider">Staff Portal</div>
                    </div>
                </div>
                <div className="mx-4 mb-4 p-3 rounded-xl bg-[#1A1A2E] border border-white/10 flex items-center gap-3">
                    <div className="w-9 h-9 rounded-full bg-indigo-500/20 border border-indigo-500/30 flex items-center justify-center shrink-0 font-bold text-indigo-400 text-sm">
                        {userName.split(' ').map(n => n[0]).join('').slice(0,2).toUpperCase()}
                    </div>
                    <div className="min-w-0">
                        <div className="text-white text-xs font-semibold truncate">{userName}</div>
                        <div className="text-slate-500 text-[10px] truncate">Staff</div>
                    </div>
                </div>
                <div className="flex-1 px-3 flex flex-col gap-0.5 overflow-y-auto">
                    <div className="text-slate-500 text-[10px] font-bold uppercase tracking-widest px-3 pt-2 pb-1">Main</div>
                    <NavLink href="/staff" icon="dashboard" label="Dashboard" active={isActive('dashboard')} />

                    <div className="text-slate-500 text-[10px] font-bold uppercase tracking-widest px-3 pt-3 pb-1">Time & Attendance</div>
                    <NavLink href="/staff/attendance" icon="clock_loader_10" label="Attendance Log" active={isActive('attendance')} />
                    <NavLink href="/staff/attendance/qr" icon="qr_code_scanner" label="QR Check-in" active={isActive('qr')} />

                    <div className="text-slate-500 text-[10px] font-bold uppercase tracking-widest px-3 pt-3 pb-1">Work & Schedule</div>
                    <NavLink href="/staff/schedule" icon="calendar_today" label="My Schedule" active={isActive('schedule')} />
                    <NavLink href="/staff/leave" icon="event_busy" label="Leave Requests" active={isActive('leave')} />
                    <NavLink href="/staff/tasks" icon="assignment" label="My Tasks" active={isActive('tasks')} />

                    <div className="text-slate-500 text-[10px] font-bold uppercase tracking-widest px-3 pt-3 pb-1">Performance & Content</div>
                    <NavLink href="/staff/performance" icon="trending_up" label="Performance" active={isActive('performance')} />
                    <NavLink href="/staff/materials" icon="folder" label="Study Materials" active={isActive('materials')} />

                    <div className="text-slate-500 text-[10px] font-bold uppercase tracking-widest px-3 pt-3 pb-1">Account</div>
                    <NavLink href="/staff/notifications" icon="notifications" label="Notifications" active={isActive('notifications')} />
                    <NavLink href="/staff/profile" icon="person" label="My Profile" active={isActive('profile')} />
                </div>

                <div className="px-3 pt-3 border-t border-white/10 mt-2 flex flex-col gap-0.5 shrink-0">
                    <button onClick={() => router.post('/logout')} className="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium text-slate-500 hover:text-red-400 hover:bg-red-500/5 transition-all w-full text-left">
                        <span className="material-symbols-outlined" style={{ fontSize: '18px' }}>logout</span>
                        Logout
                    </button>
                </div>
            </nav>
            {isSidebarOpen && <div className="fixed inset-0 z-40 bg-black/60 md:hidden" onClick={() => setIsSidebarOpen(false)} />}
            <div className="flex-1 md:ml-60 flex flex-col min-h-screen">
                <header className="sticky top-0 z-30 h-16 bg-[#16213E]/80 backdrop-blur-md border-b border-white/10 flex items-center justify-between px-6">
                    <div className="flex items-center gap-4">
                        <button className="md:hidden text-slate-400 hover:text-white" onClick={() => setIsSidebarOpen(!isSidebarOpen)}>
                            <span className="material-symbols-outlined">menu</span>
                        </button>
                        <div>
                            <h1 className="font-headline font-bold text-white text-base">{pageTitle}</h1>
                            <p className="text-slate-500 text-xs">Staff Portal</p>
                        </div>
                    </div>
                    <div className="flex items-center gap-3" ref={profileRef}>
                        <div className="relative">
                            <button onClick={() => setIsProfileOpen(!isProfileOpen)} className="flex items-center gap-2 px-3 py-1.5 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 transition-all">
                                <div className="w-7 h-7 rounded-full bg-indigo-500/30 text-indigo-400 flex items-center justify-center text-xs font-bold">
                                    {userName.split(' ').map(n => n[0]).join('').slice(0,2).toUpperCase()}
                                </div>
                                <span className="text-sm font-medium text-white hidden sm:block">{userName.split(' ')[0]}</span>
                            </button>
                            {isProfileOpen && (
                                <div className="absolute right-0 top-full mt-2 w-48 bg-[#16213E] border border-white/10 rounded-xl shadow-2xl py-1 z-50">
                                    <button onClick={() => router.post('/logout')} className="w-full flex items-center gap-2 px-4 py-2 text-sm text-red-400 hover:bg-red-500/10 transition-colors">
                                        <span className="material-symbols-outlined text-[16px]">logout</span>
                                        Logout
                                    </button>
                                </div>
                            )}
                        </div>
                    </div>
                </header>
                <main className="flex-1 p-6 lg:p-8">{children}</main>
            </div>
            <div className="fixed bottom-5 right-5 z-[100] flex flex-col gap-2">
                {toasts.map(t => (
                    <div key={t.id} className={`flex items-center gap-3 px-4 py-3 rounded-xl shadow-2xl border text-sm font-medium ${t.type === 'success' ? 'bg-emerald-500/20 border-emerald-500/30 text-emerald-300' : 'bg-red-500/20 border-red-500/30 text-red-300'}`}>
                        <span className="material-symbols-outlined text-[18px]">{t.type === 'success' ? 'check_circle' : 'error'}</span>
                        {t.msg}
                    </div>
                ))}
            </div>
        </div>
    );
}
