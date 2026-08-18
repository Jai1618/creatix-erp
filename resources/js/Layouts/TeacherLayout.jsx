import React, { useState, useEffect, useRef } from 'react';
import { Link, usePage, router } from '@inertiajs/react';

export default function TeacherLayout({ children, activePage = 'dashboard', pageTitle = 'Dashboard' }) {
    const { auth, flash } = usePage().props;
    const user = auth?.user;
    const userName = user?.name || 'Dr. Priya Sharma';

    const [isSidebarOpen, setIsSidebarOpen] = useState(false);
    const [toasts, setToasts] = useState([]);
    const [isProfileOpen, setIsProfileOpen] = useState(false);
    const profileRef = useRef(null);

    // Submenu open states based on activePage
    const attStudentActive = ['attendance.student', 'attendance.student-report'].includes(activePage);
    const attTeacherActive = ['attendance.teacher-checkin', 'attendance.teacher-checkout'].includes(activePage);
    const [openSubmenus, setOpenSubmenus] = useState({
        attStudent: attStudentActive,
        attTeacher: attTeacherActive,
    });
    const toggleSubmenu = (key) => setOpenSubmenus(prev => ({ ...prev, [key]: !prev[key] }));

    useEffect(() => {
        const handler = (e) => {
            if (profileRef.current && !profileRef.current.contains(e.target)) setIsProfileOpen(false);
        };
        document.addEventListener('mousedown', handler);
        return () => document.removeEventListener('mousedown', handler);
    }, []);

    // Flash toasts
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

    const SubLink = ({ href, icon, label, active }) => (
        <Link href={href} className={`flex items-center gap-2 pl-8 pr-3 py-1.5 rounded-lg text-xs font-medium transition-all ${active ? 'text-indigo-400 bg-indigo-500/10' : 'text-slate-500 hover:text-white hover:bg-white/5'}`}>
            <span className="material-symbols-outlined" style={{ fontSize: '14px' }}>{icon}</span>
            {label}
        </Link>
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
                        <div className="text-slate-500 text-[10px] tracking-wider">Teacher Portal</div>
                    </div>
                </div>

                {/* User Profile Card */}
                <div className="mx-4 mb-4 p-3 rounded-xl bg-[#1A1A2E] border border-white/10 flex items-center gap-3">
                    <div className="w-9 h-9 rounded-full bg-indigo-500/20 border border-indigo-500/30 flex items-center justify-center shrink-0 font-bold text-indigo-400 text-sm">
                        {userName.split(' ').map(n => n[0]).join('').slice(0,2).toUpperCase()}
                    </div>
                    <div className="min-w-0">
                        <div className="text-white text-xs font-semibold truncate">{userName}</div>
                        <div className="text-slate-500 text-[10px] truncate">Senior Faculty</div>
                    </div>
                </div>

                {/* Nav Items */}
                <div className="flex-1 px-3 flex flex-col gap-0.5 overflow-y-auto">
                    <div className="text-slate-600 text-[10px] font-bold uppercase tracking-widest px-3 pt-2 pb-1">Main</div>
                    <NavLink href="/teacher" icon="dashboard" label="Dashboard" active={isActive('dashboard')} />

                    <div className="text-slate-600 text-[10px] font-bold uppercase tracking-widest px-3 pt-3 pb-1">Class Management</div>
                    <NavLink href="/teacher/classes/batches" icon="groups" label="Batch-wise Classes" active={isActive('classes.batches')} />
                    <NavLink href="/teacher/classes/schedule" icon="calendar_month" label="Class Schedule" active={isActive('classes.schedule')} />
                    <NavLink href="/teacher/classes/start" icon="play_circle" label="Start Class" active={isActive('classes.start')} />

                    <div className="text-slate-600 text-[10px] font-bold uppercase tracking-widest px-3 pt-3 pb-1">Attendance</div>
                    {/* Student Attendance Submenu */}
                    <div>
                        <button onClick={() => toggleSubmenu('attStudent')} className="w-full flex items-center justify-between px-3 py-2 rounded-lg text-sm font-medium text-slate-400 hover:text-white hover:bg-white/5 transition-all">
                            <span className="flex items-center gap-2.5">
                                <span className="material-symbols-outlined" style={{ fontSize: '18px' }}>how_to_reg</span>
                                Student Attendance
                            </span>
                            <span className={`material-symbols-outlined text-[16px] transition-transform duration-200 ${openSubmenus.attStudent ? 'rotate-180' : ''}`}>expand_more</span>
                        </button>
                        {openSubmenus.attStudent && (
                            <div className="mt-0.5 flex flex-col gap-0.5">
                                <SubLink href="/teacher/attendance/student" icon="qr_code_2" label="Generate QR Code" active={isActive('attendance.student')} />
                                <SubLink href="/teacher/attendance/student-report" icon="bar_chart" label="Attendance Report" active={isActive('attendance.student-report')} />
                            </div>
                        )}
                    </div>
                    {/* Teacher Attendance Submenu */}
                    <div>
                        <button onClick={() => toggleSubmenu('attTeacher')} className="w-full flex items-center justify-between px-3 py-2 rounded-lg text-sm font-medium text-slate-400 hover:text-white hover:bg-white/5 transition-all">
                            <span className="flex items-center gap-2.5">
                                <span className="material-symbols-outlined" style={{ fontSize: '18px' }}>badge</span>
                                Teacher Attendance
                            </span>
                            <span className={`material-symbols-outlined text-[16px] transition-transform duration-200 ${openSubmenus.attTeacher ? 'rotate-180' : ''}`}>expand_more</span>
                        </button>
                        {openSubmenus.attTeacher && (
                            <div className="mt-0.5 flex flex-col gap-0.5">
                                <SubLink href="/teacher/attendance/teacher-checkin" icon="login" label="QR Check-In" active={isActive('attendance.teacher-checkin')} />
                                <SubLink href="/teacher/attendance/teacher-checkout" icon="logout" label="QR Check-Out" active={isActive('attendance.teacher-checkout')} />
                            </div>
                        )}
                    </div>

                    <div className="text-slate-600 text-[10px] font-bold uppercase tracking-widest px-3 pt-3 pb-1">Assignments</div>
                    <NavLink href="/teacher/assignments" icon="upload_file" label="Upload Assignments" active={isActive('assignments')} />
                    <NavLink href="/teacher/assignments/submissions" icon="task_alt" label="View Submissions" active={isActive('assignments.submissions')} />

                    <div className="text-slate-600 text-[10px] font-bold uppercase tracking-widest px-3 pt-3 pb-1">Student Progress</div>
                    <NavLink href="/teacher/progress/marks" icon="edit_note" label="Marks Entry" active={isActive('progress.marks')} />
                    <NavLink href="/teacher/progress/remarks" icon="rate_review" label="Remarks" active={isActive('progress.remarks')} />
                    <NavLink href="/teacher/progress/tracking" icon="insights" label="Progress Tracking" active={isActive('progress.tracking')} />

                    <div className="text-slate-600 text-[10px] font-bold uppercase tracking-widest px-3 pt-3 pb-1">Test & Assessment</div>
                    <NavLink href="/teacher/tests/create" icon="add_circle" label="Create Tests" active={isActive('tests.create')} />
                    <NavLink href="/teacher/tests/results" icon="leaderboard" label="Manage Results" active={isActive('tests.results')} />
                </div>

                {/* Bottom */}
                <div className="px-3 pt-3 border-t border-white/10 mt-2 flex flex-col gap-0.5 shrink-0">
                    <NavLink href="/teacher/grading" icon="grade" label="Grade Book" active={isActive('grading')} />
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
                            <p className="text-slate-500 text-xs">Teacher Portal</p>
                        </div>
                    </div>
                    <div className="flex items-center gap-3" ref={profileRef}>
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
                                        <p className="text-slate-500 text-xs">Teacher</p>
                                    </div>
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
                    <div key={t.id} className={`flex items-center gap-3 px-4 py-3 rounded-xl shadow-2xl border text-sm font-medium animate-slide-up ${t.type === 'success' ? 'bg-emerald-500/20 border-emerald-500/30 text-emerald-300' : 'bg-red-500/20 border-red-500/30 text-red-300'}`}>
                        <span className="material-symbols-outlined text-[18px]">{t.type === 'success' ? 'check_circle' : 'error'}</span>
                        {t.msg}
                    </div>
                ))}
            </div>
        </div>
    );
}
