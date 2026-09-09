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
        <Link 
            href={href} 
            className={`flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all ${
                active 
                    ? 'bg-cyan-500/15 text-cyan-300 border border-cyan-500/30 shadow-[0_0_15px_rgba(0,163,255,0.15)]' 
                    : 'text-slate-300 hover:text-white hover:bg-slate-800/80'
            }`}
        >
            <span className={`material-symbols-outlined text-[19px] ${active ? 'text-cyan-400' : 'text-slate-400'}`}>{icon}</span>
            {label}
        </Link>
    );

    return (
        <div className="min-h-screen bg-[#080C14] text-slate-100 font-sans antialiased flex">
            {/* Sidebar */}
            <nav className={`flex flex-col h-screen py-5 bg-[#0F172A] border-r border-slate-800 fixed left-0 top-0 w-64 z-50 overflow-y-auto transition-transform duration-300 ${isSidebarOpen ? 'translate-x-0' : '-translate-x-full'} md:translate-x-0`}>
                {/* Logo */}
                <div className="px-6 mb-6 flex items-center gap-3 shrink-0">
                    <div className="w-9 h-9 rounded-xl bg-gradient-to-tr from-cyan-600 to-blue-500 flex items-center justify-center shadow-lg shadow-cyan-500/20">
                        <span className="material-symbols-outlined text-white text-[20px]">school</span>
                    </div>
                    <div>
                        <div className="text-white font-headline font-bold text-lg leading-tight tracking-tight">Creatix ERP</div>
                        <div className="text-cyan-400 text-xs font-semibold uppercase tracking-wider">Staff Portal</div>
                    </div>
                </div>

                {/* Profile Card */}
                <div className="mx-4 mb-5 p-3.5 rounded-xl bg-[#1E293B] border border-slate-700/70 flex items-center gap-3 shadow-sm">
                    <div className="w-10 h-10 rounded-xl bg-cyan-500/20 border border-cyan-500/30 flex items-center justify-center shrink-0 font-bold text-cyan-300 text-sm">
                        {userName.split(' ').map(n => n[0]).join('').slice(0,2).toUpperCase()}
                    </div>
                    <div className="min-w-0 flex-1">
                        <div className="text-white text-xs font-bold truncate">{userName}</div>
                        <div className="text-slate-400 text-[11px] font-medium truncate">Senior Faculty</div>
                    </div>
                </div>

                {/* Navigation Links */}
                <div className="flex-1 px-3.5 flex flex-col gap-1 overflow-y-auto">
                    <div className="text-slate-400 text-[11px] font-bold uppercase tracking-widest px-3 pt-2 pb-1">Main</div>
                    <NavLink href="/staff" icon="dashboard" label="Dashboard" active={isActive('dashboard')} />

                    <div className="text-slate-400 text-[11px] font-bold uppercase tracking-widest px-3 pt-4 pb-1">Time & Attendance</div>
                    <NavLink href="/staff/attendance" icon="schedule" label="Attendance Log" active={isActive('attendance')} />
                    <NavLink href="/staff/attendance/qr" icon="qr_code_scanner" label="QR Check-in" active={isActive('qr')} />

                    <div className="text-slate-400 text-[11px] font-bold uppercase tracking-widest px-3 pt-4 pb-1">Work & Schedule</div>
                    <NavLink href="/staff/schedule" icon="calendar_month" label="My Schedule" active={isActive('schedule')} />
                    <NavLink href="/staff/leave" icon="event_busy" label="Leave Requests" active={isActive('leave')} />
                    <NavLink href="/staff/tasks" icon="checklist" label="My Tasks" active={isActive('tasks')} />

                    <div className="text-slate-400 text-[11px] font-bold uppercase tracking-widest px-3 pt-4 pb-1">Performance & Content</div>
                    <NavLink href="/staff/performance" icon="trending_up" label="Performance" active={isActive('performance')} />
                    <NavLink href="/staff/materials" icon="folder_open" label="Study Materials" active={isActive('materials')} />

                    <div className="text-slate-400 text-[11px] font-bold uppercase tracking-widest px-3 pt-4 pb-1">Account & Settings</div>
                    <NavLink href="/staff/notifications" icon="notifications" label="Notifications" active={isActive('notifications')} />
                    <NavLink href="/staff/profile" icon="person" label="My Profile" active={isActive('profile')} />
                </div>

                {/* Logout Button */}
                <div className="px-3.5 pt-3 border-t border-slate-800 mt-2 flex flex-col gap-0.5 shrink-0">
                    <button 
                        onClick={() => router.post('/logout')} 
                        className="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-400 hover:text-red-300 hover:bg-red-500/10 border border-transparent hover:border-red-500/20 transition-all w-full text-left cursor-pointer"
                    >
                        <span className="material-symbols-outlined text-[19px]">logout</span>
                        Sign Out
                    </button>
                </div>
            </nav>

            {isSidebarOpen && <div className="fixed inset-0 z-40 bg-black/70 backdrop-blur-sm md:hidden" onClick={() => setIsSidebarOpen(false)} />}
            
            {/* Main Content Area */}
            <div className="flex-1 md:ml-64 flex flex-col min-h-screen">
                {/* Header Bar */}
                <header className="sticky top-0 z-30 h-16 bg-[#0F172A]/90 backdrop-blur-md border-b border-slate-800 flex items-center justify-between px-6 lg:px-8">
                    <div className="flex items-center gap-4">
                        <button className="md:hidden text-slate-400 hover:text-white p-1 rounded-lg hover:bg-slate-800" onClick={() => setIsSidebarOpen(!isSidebarOpen)}>
                            <span className="material-symbols-outlined">menu</span>
                        </button>
                        <div>
                            <h1 className="font-headline font-bold text-white text-lg tracking-tight">{pageTitle}</h1>
                            <p className="text-slate-400 text-xs font-medium">Creatix Management System</p>
                        </div>
                    </div>

                    <div className="flex items-center gap-4" ref={profileRef}>
                        <div className="relative">
                            <button 
                                onClick={() => setIsProfileOpen(!isProfileOpen)} 
                                className="flex items-center gap-2.5 px-3 py-1.5 rounded-xl bg-slate-800/80 hover:bg-slate-800 border border-slate-700/80 transition-all cursor-pointer"
                            >
                                <div className="w-7 h-7 rounded-lg bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 flex items-center justify-center text-xs font-bold">
                                    {userName.split(' ').map(n => n[0]).join('').slice(0,2).toUpperCase()}
                                </div>
                                <span className="text-xs font-bold text-slate-200 hidden sm:block">{userName.split(' ')[0]}</span>
                                <span className="material-symbols-outlined text-[16px] text-slate-400">expand_more</span>
                            </button>

                            {isProfileOpen && (
                                <div className="absolute right-0 top-full mt-2 w-52 bg-[#0F172A] border border-slate-700 rounded-xl shadow-2xl py-1.5 z-50">
                                    <div className="px-4 py-2 border-b border-slate-800">
                                        <p className="text-xs font-bold text-white truncate">{userName}</p>
                                        <p className="text-[11px] text-slate-400 truncate">{user?.email || 'staff@creatix.edu'}</p>
                                    </div>
                                    <Link href="/staff/profile" className="flex items-center gap-2 px-4 py-2 text-xs font-medium text-slate-300 hover:text-white hover:bg-slate-800 transition-colors">
                                        <span className="material-symbols-outlined text-[16px] text-slate-400">person</span>
                                        My Profile
                                    </Link>
                                    <button 
                                        onClick={() => router.post('/logout')} 
                                        className="w-full flex items-center gap-2 px-4 py-2 text-xs font-semibold text-red-400 hover:bg-red-500/10 transition-colors cursor-pointer"
                                    >
                                        <span className="material-symbols-outlined text-[16px]">logout</span>
                                        Sign Out
                                    </button>
                                </div>
                            )}
                        </div>
                    </div>
                </header>

                <main className="flex-1 p-6 lg:p-8">{children}</main>
            </div>

            {/* Floating Toast Notification */}
            <div className="fixed bottom-5 right-5 z-[100] flex flex-col gap-2">
                {toasts.map(t => (
                    <div key={t.id} className={`flex items-center gap-3 px-5 py-3.5 rounded-xl shadow-2xl border text-sm font-semibold backdrop-blur-md animate-fade-in ${t.type === 'success' ? 'bg-emerald-950/90 border-emerald-500/40 text-emerald-200' : 'bg-red-950/90 border-red-500/40 text-red-200'}`}>
                        <span className="material-symbols-outlined text-[20px]">{t.type === 'success' ? 'check_circle' : 'error'}</span>
                        {t.msg}
                    </div>
                ))}
            </div>
        </div>
    );
}
