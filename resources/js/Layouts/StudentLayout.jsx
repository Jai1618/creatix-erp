import React, { useState, useEffect, useRef } from 'react';
import { Link, usePage, router } from '@inertiajs/react';

export default function StudentLayout({ children, activePage = 'dashboard', pageTitle = 'Dashboard' }) {
    const { auth, flash } = usePage().props;
    const user = auth?.user;
    const userName = user?.name || 'Aryan Sharma';

    const [isSidebarOpen, setIsSidebarOpen] = useState(false);
    const [toasts, setToasts] = useState([]);
    const [isProfileOpen, setIsProfileOpen] = useState(false);
    const profileRef = useRef(null);

    const progressActive = ['progress', 'progress.completed', 'progress.overall'].includes(activePage);
    const attendanceActive = ['attendance', 'attendance.record', 'attendance.percentage'].includes(activePage);
    const assignmentsActive = ['assignments', 'assignments.submit'].includes(activePage);
    const feesActive = ['fees', 'fees.history', 'fees.pay'].includes(activePage);

    const [openSubmenus, setOpenSubmenus] = useState({
        progress: progressActive,
        attendance: attendanceActive,
        assignments: assignmentsActive,
        fees: feesActive,
    });
    const toggleSubmenu = (key) => setOpenSubmenus(prev => ({ ...prev, [key]: !prev[key] }));

    useEffect(() => {
        const handler = (e) => {
            if (profileRef.current && !profileRef.current.contains(e.target)) setIsProfileOpen(false);
        };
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

    const NavLink = ({ href, icon, label, active, badge }) => (
        <Link href={href} className={`flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium transition-all ${active ? 'bg-indigo-500/20 text-indigo-400 border border-indigo-500/30' : 'text-slate-400 hover:text-white hover:bg-white/5'}`}>
            <span className="material-symbols-outlined" style={{ fontSize: '18px' }}>{icon}</span>
            {label}
            {badge && <span className="ml-auto bg-red-500 text-white text-[9px] font-bold px-1.5 py-0.5 rounded-full">{badge}</span>}
        </Link>
    );

    const SubLink = ({ href, icon, label, active }) => (
        <Link href={href} className={`flex items-center gap-2 pl-8 pr-3 py-1.5 rounded-lg text-xs font-medium transition-all ${active ? 'text-indigo-400 bg-indigo-500/10' : 'text-slate-500 hover:text-white hover:bg-white/5'}`}>
            <span className="material-symbols-outlined" style={{ fontSize: '14px' }}>{icon}</span>
            {label}
        </Link>
    );

    const SubMenuButton = ({ menuKey, icon, label, active }) => (
        <div>
            <button onClick={() => toggleSubmenu(menuKey)} className="w-full flex items-center justify-between px-3 py-2 rounded-lg text-sm font-medium text-slate-400 hover:text-white hover:bg-white/5 transition-all">
                <span className="flex items-center gap-2.5">
                    <span className="material-symbols-outlined" style={{ fontSize: '18px' }}>{icon}</span>
                    {label}
                </span>
                <span className={`material-symbols-outlined text-[16px] transition-transform duration-200 ${openSubmenus[menuKey] ? 'rotate-180' : ''}`}>expand_more</span>
            </button>
        </div>
    );

    return (
        <div className="min-h-screen bg-[#0F0F1A] text-slate-200 font-body antialiased flex">
            {/* Sidebar */}
            <nav className={`flex flex-col h-screen py-4 bg-[#16213E] border-r border-white/10 fixed left-0 top-0 w-60 z-50 overflow-y-auto transition-transform duration-300 ${isSidebarOpen ? 'translate-x-0' : '-translate-x-full'} md:translate-x-0`}>
                {/* Brand */}
                <div className="px-5 mb-5 flex items-center gap-3 shrink-0">
                    <div className="w-8 h-8 rounded-lg bg-indigo-500/20 border border-indigo-500/30 flex items-center justify-center">
                        <span className="material-symbols-outlined text-indigo-400" style={{ fontSize: '18px' }}>school</span>
                    </div>
                    <div>
                        <div className="text-indigo-400 font-headline font-bold text-base leading-tight">Creatix ERP</div>
                        <div className="text-slate-500 text-[10px] tracking-wider">Student Portal</div>
                    </div>
                </div>

                {/* User Profile Card */}
                <div className="mx-4 mb-4 p-3 rounded-xl bg-[#1A1A2E] border border-white/10 flex items-center gap-3">
                    <div className="w-9 h-9 rounded-full bg-indigo-500/20 border border-indigo-500/30 flex items-center justify-center shrink-0 font-bold text-indigo-400 text-sm">
                        {userName.split(' ').map(n => n[0]).join('').slice(0,2).toUpperCase()}
                    </div>
                    <div className="min-w-0">
                        <div className="text-white text-xs font-semibold truncate">{userName}</div>
                        <div className="text-slate-500 text-[10px] truncate">Student</div>
                    </div>
                </div>

                {/* Nav Items */}
                <div className="flex-1 px-3 flex flex-col gap-0.5 overflow-y-auto">
                    <div className="text-slate-600 text-[10px] font-bold uppercase tracking-widest px-3 pt-2 pb-1">Main</div>
                    <NavLink href="/student" icon="dashboard" label="Dashboard" active={isActive('dashboard')} />
                    <NavLink href="/student/profile" icon="person" label="My Profile" active={isActive('profile')} />

                    <div className="text-slate-600 text-[10px] font-bold uppercase tracking-widest px-3 pt-3 pb-1">Academics</div>

                    {/* Course Progress Submenu */}
                    <SubMenuButton menuKey="progress" icon="trending_up" label="Course Progress" />
                    {openSubmenus.progress && (
                        <div className="flex flex-col gap-0.5">
                            <SubLink href="/student/progress" icon="bar_chart" label="Overview" active={isActive('progress')} />
                            <SubLink href="/student/progress/completed" icon="check_circle" label="Completed Modules" active={isActive('progress.completed')} />
                            <SubLink href="/student/progress/overall" icon="insights" label="Overall Progress" active={isActive('progress.overall')} />
                        </div>
                    )}

                    {/* Attendance Submenu */}
                    <SubMenuButton menuKey="attendance" icon="how_to_reg" label="Attendance" />
                    {openSubmenus.attendance && (
                        <div className="flex flex-col gap-0.5">
                            <SubLink href="/student/attendance" icon="calendar_month" label="Overview" active={isActive('attendance')} />
                            <SubLink href="/student/attendance/record" icon="event_note" label="Attendance Record" active={isActive('attendance.record')} />
                            <SubLink href="/student/attendance/percentage" icon="donut_large" label="Percentage" active={isActive('attendance.percentage')} />
                        </div>
                    )}

                    <NavLink href="/student/classes/today" icon="today" label="Today's Classes" active={isActive('classes.today')} />

                    {/* Assignments Submenu */}
                    <SubMenuButton menuKey="assignments" icon="assignment" label="Assignments" />
                    {openSubmenus.assignments && (
                        <div className="flex flex-col gap-0.5">
                            <SubLink href="/student/assignments" icon="list_alt" label="View Assignments" active={isActive('assignments')} />
                            <SubLink href="/student/assignments/submit" icon="upload_file" label="Submit Assignment" active={isActive('assignments.submit')} />
                        </div>
                    )}

                    <div className="text-slate-600 text-[10px] font-bold uppercase tracking-widest px-3 pt-3 pb-1">Finance</div>

                    {/* Fees Submenu */}
                    <SubMenuButton menuKey="fees" icon="payments" label="Fee Status" />
                    {openSubmenus.fees && (
                        <div className="flex flex-col gap-0.5">
                            <SubLink href="/student/fees" icon="receipt_long" label="Fee Status" active={isActive('fees')} />
                            <SubLink href="/student/fees/history" icon="history" label="Payment History" active={isActive('fees.history')} />
                            <SubLink href="/student/fees/pay" icon="credit_card" label="Pay Online" active={isActive('fees.pay')} />
                        </div>
                    )}

                    <div className="text-slate-600 text-[10px] font-bold uppercase tracking-widest px-3 pt-3 pb-1">Other</div>
                    <NavLink href="/student/notifications" icon="notifications" label="Notifications" active={isActive('notifications')} badge="3" />
                    <NavLink href="/student/certificates" icon="workspace_premium" label="Certificates" active={isActive('certificates')} />
                </div>

                {/* Bottom */}
                <div className="px-3 pt-3 border-t border-white/10 mt-2 flex flex-col gap-0.5 shrink-0">
                    <button onClick={() => router.post('/logout')} className="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium text-slate-500 hover:text-red-400 hover:bg-red-500/5 transition-all w-full text-left">
                        <span className="material-symbols-outlined" style={{ fontSize: '18px' }}>logout</span>
                        Logout
                    </button>
                </div>
            </nav>

            {/* Mobile overlay */}
            {isSidebarOpen && (
                <div className="fixed inset-0 z-40 bg-black/60 md:hidden" onClick={() => setIsSidebarOpen(false)} />
            )}

            {/* Main Content */}
            <div className="flex-1 md:ml-60 flex flex-col min-h-screen">
                {/* Topbar */}
                <header className="sticky top-0 z-30 h-16 bg-[#16213E]/80 backdrop-blur-md border-b border-white/10 flex items-center justify-between px-6">
                    <div className="flex items-center gap-4">
                        <button className="md:hidden text-slate-400 hover:text-white" onClick={() => setIsSidebarOpen(!isSidebarOpen)}>
                            <span className="material-symbols-outlined">menu</span>
                        </button>
                        <div>
                            <h1 className="font-headline font-bold text-white text-base">{pageTitle}</h1>
                            <p className="text-slate-500 text-xs">Student Portal</p>
                        </div>
                    </div>
                    <div className="flex items-center gap-3" ref={profileRef}>
                        <Link href="/student/notifications" className="relative p-2 text-slate-400 hover:text-white rounded-lg hover:bg-white/5 transition-all">
                            <span className="material-symbols-outlined">notifications</span>
                            <span className="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                        </Link>
                        <div className="relative">
                            <button onClick={() => setIsProfileOpen(!isProfileOpen)} className="flex items-center gap-2 px-3 py-1.5 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 transition-all">
                                <div className="w-7 h-7 rounded-full bg-indigo-500/30 text-indigo-400 flex items-center justify-center text-xs font-bold">
                                    {userName.split(' ').map(n => n[0]).join('').slice(0,2).toUpperCase()}
                                </div>
                                <span className="text-sm font-medium text-white hidden sm:block">{userName.split(' ')[0]}</span>
                                <span className="material-symbols-outlined text-slate-400 text-[16px]">expand_more</span>
                            </button>
                            {isProfileOpen && (
                                <div className="absolute right-0 top-full mt-2 w-48 bg-[#16213E] border border-white/10 rounded-xl shadow-2xl py-1 z-50">
                                    <div className="px-4 py-2 border-b border-white/10">
                                        <p className="text-white text-sm font-semibold">{userName}</p>
                                        <p className="text-slate-500 text-xs">Student</p>
                                    </div>
                                    <Link href="/student/profile" className="flex items-center gap-2 px-4 py-2 text-sm text-slate-300 hover:bg-white/5 transition-colors">
                                        <span className="material-symbols-outlined text-[16px]">person</span>
                                        My Profile
                                    </Link>
                                    <button onClick={() => router.post('/logout')} className="w-full flex items-center gap-2 px-4 py-2 text-sm text-red-400 hover:bg-red-500/10 transition-colors">
                                        <span className="material-symbols-outlined text-[16px]">logout</span>
                                        Logout
                                    </button>
                                </div>
                            )}
                        </div>
                    </div>
                </header>

                {/* Page Content */}
                <main className="flex-1 p-6 lg:p-8">
                    {children}
                </main>
            </div>

            {/* Toast Notifications */}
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
