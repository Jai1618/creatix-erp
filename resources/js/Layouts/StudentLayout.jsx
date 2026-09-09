import React, { useState, useEffect, useRef } from 'react';
import { Link, usePage, router } from '@inertiajs/react';

export default function StudentLayout({ children, activePage = 'dashboard', pageTitle = 'Dashboard' }) {
    const { auth, flash } = usePage().props;
    const user = auth?.user;
    const userName = user?.name || 'Rahul Sharma';
    const userEmail = user?.email || 'rahul.student@creatix.edu';

    const [isSidebarOpen, setIsSidebarOpen] = useState(false);
    const [toasts, setToasts] = useState([]);
    const [isProfileOpen, setIsProfileOpen] = useState(false);
    const profileRef = useRef(null);

    const progressActive = ['progress', 'progress.completed', 'progress.overall'].includes(activePage);
    const attendanceActive = ['attendance', 'attendance.record', 'attendance.percentage'].includes(activePage);
    const assignmentsActive = ['assignments', 'assignments.submit'].includes(activePage);
    const feesActive = ['fees', 'fees.history', 'fees.pay'].includes(activePage);
    const lmsActive = activePage === 'lms.index' || activePage?.startsWith?.('lms');

    const [openSubmenus, setOpenSubmenus] = useState({
        progress: progressActive,
        attendance: attendanceActive,
        assignments: assignmentsActive,
        fees: feesActive,
        lms: lmsActive,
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
        <Link 
            href={href} 
            className={`flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all ${
                active 
                    ? 'bg-indigo-500/15 text-indigo-300 border border-indigo-500/30 shadow-[0_0_15px_rgba(99,102,241,0.18)]' 
                    : 'text-slate-300 hover:text-white hover:bg-slate-800/80'
            }`}
        >
            <div className="flex items-center gap-2.5">
                <span className={`material-symbols-outlined text-[19px] ${active ? 'text-indigo-400' : 'text-slate-400'}`}>{icon}</span>
                <span>{label}</span>
            </div>
            {badge && (
                <span className={`px-2 py-0.5 rounded-full text-[10px] font-bold ${
                    active ? 'bg-indigo-500/30 text-indigo-200' : 'bg-red-500 text-white shadow-sm'
                }`}>
                    {badge}
                </span>
            )}
        </Link>
    );

    const SubLink = ({ href, icon, label, active }) => (
        <Link 
            href={href} 
            className={`flex items-center gap-2 pl-9 pr-3 py-2 rounded-xl text-xs font-semibold transition-all ${
                active 
                    ? 'text-indigo-300 bg-indigo-500/15 border border-indigo-500/25 shadow-sm' 
                    : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/50'
            }`}
        >
            <span className={`material-symbols-outlined text-[16px] ${active ? 'text-indigo-400' : 'text-slate-500'}`}>{icon}</span>
            <span>{label}</span>
        </Link>
    );

    const SubMenuButton = ({ menuKey, icon, label, active }) => (
        <div>
            <button 
                onClick={() => toggleSubmenu(menuKey)} 
                className={`w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all ${
                    active 
                        ? 'text-indigo-300 bg-indigo-500/10 border border-indigo-500/20' 
                        : 'text-slate-300 hover:text-white hover:bg-slate-800/80'
                }`}
            >
                <div className="flex items-center gap-2.5">
                    <span className={`material-symbols-outlined text-[19px] ${active ? 'text-indigo-400' : 'text-slate-400'}`}>{icon}</span>
                    <span>{label}</span>
                </div>
                <span className={`material-symbols-outlined text-[18px] text-slate-400 transition-transform duration-200 ${openSubmenus[menuKey] ? 'rotate-180 text-indigo-400' : ''}`}>expand_more</span>
            </button>
        </div>
    );

    return (
        <div className="min-h-screen bg-[#080C14] text-slate-100 font-sans antialiased flex">
            {/* Sidebar */}
            <nav className={`flex flex-col h-screen py-5 bg-[#0F172A] border-r border-slate-800 fixed left-0 top-0 w-64 z-50 overflow-y-auto transition-transform duration-300 ${isSidebarOpen ? 'translate-x-0' : '-translate-x-full'} md:translate-x-0`}>
                {/* Brand Header */}
                <div className="px-6 mb-5 flex items-center gap-3 shrink-0">
                    <div className="w-9 h-9 rounded-xl bg-gradient-to-tr from-indigo-600 via-indigo-500 to-cyan-500 flex items-center justify-center shadow-lg shadow-indigo-500/20">
                        <span className="material-symbols-outlined text-white text-[20px]">school</span>
                    </div>
                    <div>
                        <div className="text-white font-headline font-bold text-base leading-tight tracking-tight flex items-center gap-1.5">
                            Creatix ERP
                            <span className="text-[10px] font-bold px-1.5 py-0.2 rounded bg-indigo-500/20 text-indigo-400 border border-indigo-500/30">STUDENT</span>
                        </div>
                        <div className="text-slate-400 text-[11px] font-medium">Student Learning Portal</div>
                    </div>
                </div>

                {/* User Profile Summary Card */}
                <div className="mx-4 mb-4 p-3.5 rounded-2xl bg-gradient-to-r from-[#1E293B] to-[#0F172A] border border-slate-700/80 flex items-center gap-3 shadow-md">
                    <div className="w-10 h-10 rounded-xl bg-indigo-500/20 border border-indigo-500/30 flex items-center justify-center shrink-0 font-bold text-indigo-300 text-sm shadow-inner">
                        {userName.split(' ').map(n => n[0]).join('').slice(0,2).toUpperCase()}
                    </div>
                    <div className="min-w-0">
                        <div className="text-white text-xs font-bold truncate">{userName}</div>
                        <div className="text-indigo-400 text-[10px] font-semibold flex items-center gap-1">
                            <span className="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            EN2024001 · Sem 3
                        </div>
                    </div>
                </div>

                {/* Nav Items */}
                <div className="flex-1 px-3 flex flex-col gap-1 overflow-y-auto">
                    <div className="text-slate-500 text-[10px] font-bold uppercase tracking-widest px-3 pt-2 pb-1">Main Menu</div>
                    <NavLink href="/student" icon="dashboard" label="Dashboard" active={isActive('dashboard')} />
                    <NavLink href="/student/profile" icon="badge" label="My Profile" active={isActive('profile')} />

                    <div className="text-slate-500 text-[10px] font-bold uppercase tracking-widest px-3 pt-3 pb-1">Academics</div>

                    {/* LMS Submenu */}
                    <SubMenuButton menuKey="lms" icon="menu_book" label="My Courses (LMS)" active={lmsActive} />
                    {openSubmenus.lms && (
                        <div className="flex flex-col gap-0.5 mt-0.5 ml-1 pl-2 border-l border-slate-800">
                            <SubLink href="/student/lms" icon="library_books" label="All My Courses" active={activePage === 'lms.index'} />
                        </div>
                    )}

                    {/* Course Progress Submenu */}
                    <SubMenuButton menuKey="progress" icon="trending_up" label="Course Progress" active={progressActive} />
                    {openSubmenus.progress && (
                        <div className="flex flex-col gap-0.5 mt-0.5 ml-1 pl-2 border-l border-slate-800">
                            <SubLink href="/student/progress" icon="bar_chart" label="Curriculum Overview" active={isActive('progress')} />
                            <SubLink href="/student/progress/completed" icon="verified" label="Completed Modules" active={isActive('progress.completed')} />
                            <SubLink href="/student/progress/overall" icon="insights" label="Performance Analytics" active={isActive('progress.overall')} />
                        </div>
                    )}

                    {/* Attendance Submenu */}
                    <SubMenuButton menuKey="attendance" icon="how_to_reg" label="Attendance" active={attendanceActive} />
                    {openSubmenus.attendance && (
                        <div className="flex flex-col gap-0.5 mt-0.5 ml-1 pl-2 border-l border-slate-800">
                            <SubLink href="/student/attendance" icon="calendar_month" label="Attendance Overview" active={isActive('attendance')} />
                            <SubLink href="/student/attendance/record" icon="event_note" label="Daily Attendance Log" active={isActive('attendance.record')} />
                            <SubLink href="/student/attendance/percentage" icon="donut_large" label="Percentage & Eligibility" active={isActive('attendance.percentage')} />
                        </div>
                    )}

                    <NavLink href="/student/classes/today" icon="today" label="Today's Classes" active={isActive('classes.today')} />

                    {/* Assignments Submenu */}
                    <SubMenuButton menuKey="assignments" icon="assignment" label="Assignments" active={assignmentsActive} />
                    {openSubmenus.assignments && (
                        <div className="flex flex-col gap-0.5 mt-0.5 ml-1 pl-2 border-l border-slate-800">
                            <SubLink href="/student/assignments" icon="list_alt" label="All Assignments" active={isActive('assignments')} />
                            <SubLink href="/student/assignments/submit" icon="upload_file" label="Submit Assignment" active={isActive('assignments.submit')} />
                        </div>
                    )}

                    <div className="text-slate-500 text-[10px] font-bold uppercase tracking-widest px-3 pt-3 pb-1">Finance & Accounts</div>

                    {/* Fees Submenu */}
                    <SubMenuButton menuKey="fees" icon="payments" label="Fee Management" active={feesActive} />
                    {openSubmenus.fees && (
                        <div className="flex flex-col gap-0.5 mt-0.5 ml-1 pl-2 border-l border-slate-800">
                            <SubLink href="/student/fees" icon="receipt_long" label="Fee Overview & Balance" active={isActive('fees')} />
                            <SubLink href="/student/fees/history" icon="history" label="Payment Receipts" active={isActive('fees.history')} />
                            <SubLink href="/student/fees/pay" icon="credit_card" label="Pay Fees Online" active={isActive('fees.pay')} />
                        </div>
                    )}

                    <div className="text-slate-500 text-[10px] font-bold uppercase tracking-widest px-3 pt-3 pb-1">Badges & Records</div>
                    <NavLink href="/student/notifications" icon="notifications" label="Notifications" active={isActive('notifications')} badge="3" />
                    <NavLink href="/student/certificates" icon="workspace_premium" label="Certificates & Credentials" active={isActive('certificates')} />
                </div>

                {/* Bottom Logout */}
                <div className="px-3 pt-3 border-t border-slate-800 mt-2 shrink-0">
                    <button 
                        onClick={() => router.post('/logout')} 
                        className="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-400 hover:text-red-300 hover:bg-red-500/10 border border-transparent hover:border-red-500/20 transition-all w-full text-left"
                    >
                        <span className="material-symbols-outlined text-[19px]">logout</span>
                        Sign Out
                    </button>
                </div>
            </nav>

            {/* Mobile overlay */}
            {isSidebarOpen && (
                <div className="fixed inset-0 z-40 bg-black/70 backdrop-blur-sm md:hidden" onClick={() => setIsSidebarOpen(false)} />
            )}

            {/* Main Content Area */}
            <div className="flex-1 md:ml-64 flex flex-col min-h-screen min-w-0">
                {/* Topbar */}
                <header className="sticky top-0 z-30 h-16 bg-[#0F172A]/90 backdrop-blur-md border-b border-slate-800 flex items-center justify-between px-6">
                    <div className="flex items-center gap-4">
                        <button className="md:hidden p-2 rounded-lg bg-slate-800 text-slate-300 hover:text-white" onClick={() => setIsSidebarOpen(!isSidebarOpen)}>
                            <span className="material-symbols-outlined">menu</span>
                        </button>
                        <div>
                            <h1 className="font-headline font-bold text-white text-base leading-tight">{pageTitle}</h1>
                            <p className="text-slate-400 text-xs">Creatix Tech Institute · Student Dashboard</p>
                        </div>
                    </div>

                    <div className="flex items-center gap-3" ref={profileRef}>
                        <Link href="/student/notifications" className="relative p-2.5 text-slate-300 hover:text-white rounded-xl bg-slate-800/80 hover:bg-slate-800 border border-slate-700/60 transition-all">
                            <span className="material-symbols-outlined text-[20px]">notifications</span>
                            <span className="absolute top-1.5 right-1.5 w-2 h-2 bg-indigo-500 rounded-full ring-2 ring-[#0F172A] animate-pulse"></span>
                        </Link>

                        <div className="relative">
                            <button 
                                onClick={() => setIsProfileOpen(!isProfileOpen)} 
                                className="flex items-center gap-2.5 px-3 py-1.5 rounded-xl bg-slate-800/80 hover:bg-slate-800 border border-slate-700/80 transition-all"
                            >
                                <div className="w-7 h-7 rounded-lg bg-indigo-500/25 text-indigo-300 flex items-center justify-center text-xs font-bold border border-indigo-500/30">
                                    {userName.split(' ').map(n => n[0]).join('').slice(0,2).toUpperCase()}
                                </div>
                                <div className="text-left hidden sm:block">
                                    <div className="text-xs font-bold text-white leading-none">{userName.split(' ')[0]}</div>
                                    <div className="text-[10px] text-slate-400 leading-tight">Student</div>
                                </div>
                                <span className="material-symbols-outlined text-slate-400 text-[16px]">expand_more</span>
                            </button>

                            {isProfileOpen && (
                                <div className="absolute right-0 top-full mt-2 w-56 bg-[#0F172A] border border-slate-700 rounded-2xl shadow-2xl py-2 z-50 animate-in fade-in zoom-in-95 duration-100">
                                    <div className="px-4 py-2.5 border-b border-slate-800">
                                        <p className="text-white text-sm font-bold truncate">{userName}</p>
                                        <p className="text-indigo-400 text-xs font-medium truncate">{userEmail}</p>
                                        <span className="inline-block mt-1 px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-400 text-[10px] font-bold border border-emerald-500/20">
                                            Enrolled · Full Stack
                                        </span>
                                    </div>
                                    <div className="py-1">
                                        <Link href="/student/profile" className="flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-slate-300 hover:text-white hover:bg-slate-800 transition-colors">
                                            <span className="material-symbols-outlined text-[17px] text-slate-400">person</span>
                                            My Profile & ID Card
                                        </Link>
                                        <Link href="/student/fees" className="flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-slate-300 hover:text-white hover:bg-slate-800 transition-colors">
                                            <span className="material-symbols-outlined text-[17px] text-slate-400">receipt_long</span>
                                            Fee Status
                                        </Link>
                                        <Link href="/student/certificates" className="flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-slate-300 hover:text-white hover:bg-slate-800 transition-colors">
                                            <span className="material-symbols-outlined text-[17px] text-slate-400">workspace_premium</span>
                                            My Certificates
                                        </Link>
                                    </div>
                                    <div className="border-t border-slate-800 pt-1">
                                        <button 
                                            onClick={() => router.post('/logout')} 
                                            className="w-full flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-red-400 hover:bg-red-500/10 transition-colors"
                                        >
                                            <span className="material-symbols-outlined text-[17px]">logout</span>
                                            Sign Out
                                        </button>
                                    </div>
                                </div>
                            )}
                        </div>
                    </div>
                </header>

                {/* Main Viewport Content */}
                <main className="flex-1 p-6 lg:p-8 max-w-7xl w-full mx-auto">
                    {children}
                </main>
            </div>

            {/* Live Toast Notifications */}
            <div className="fixed bottom-5 right-5 z-[100] flex flex-col gap-2 pointer-events-none">
                {toasts.map(t => (
                    <div 
                        key={t.id} 
                        className={`pointer-events-auto flex items-center gap-3 px-4 py-3 rounded-xl shadow-2xl border text-sm font-semibold animate-in slide-in-from-bottom-2 duration-200 ${
                            t.type === 'success' 
                                ? 'bg-emerald-950/90 border-emerald-500/50 text-emerald-200 shadow-emerald-950/40' 
                                : 'bg-red-950/90 border-red-500/50 text-red-200 shadow-red-950/40'
                        }`}
                    >
                        <span className="material-symbols-outlined text-[19px]">{t.type === 'success' ? 'check_circle' : 'error'}</span>
                        <span>{t.msg}</span>
                    </div>
                ))}
            </div>
        </div>
    );
}
