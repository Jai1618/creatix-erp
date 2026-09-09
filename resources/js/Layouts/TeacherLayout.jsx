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
    const classActive = ['classes.batches', 'classes.schedule', 'classes.start'].includes(activePage);
    const progressActive = ['progress.marks', 'progress.remarks', 'progress.tracking'].includes(activePage);
    const testsActive = ['tests.create', 'tests.results'].includes(activePage);
    const assignActive = ['assignments', 'assignments.submissions'].includes(activePage);

    const [openSubmenus, setOpenSubmenus] = useState({
        classes: classActive,
        attStudent: attStudentActive,
        attTeacher: attTeacherActive,
        progress: progressActive,
        tests: testsActive,
        assignments: assignActive,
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
                    active ? 'bg-indigo-500/30 text-indigo-200' : 'bg-slate-800 text-slate-400'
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

    return (
        <div className="min-h-screen bg-[#080C14] text-slate-100 font-sans antialiased flex">
            {/* Sidebar */}
            <nav className={`flex flex-col h-screen py-5 bg-[#0F172A] border-r border-slate-800 fixed left-0 top-0 w-64 z-50 overflow-y-auto transition-transform duration-300 ${isSidebarOpen ? 'translate-x-0' : '-translate-x-full'} md:translate-x-0`}>
                {/* Logo & Portal Identifier */}
                <div className="px-6 mb-6 flex items-center gap-3 shrink-0">
                    <div className="w-9 h-9 rounded-xl bg-gradient-to-tr from-indigo-600 via-indigo-500 to-cyan-500 flex items-center justify-center shadow-lg shadow-indigo-500/20">
                        <span className="material-symbols-outlined text-white text-[20px]">school</span>
                    </div>
                    <div>
                        <div className="text-white font-headline font-bold text-lg leading-tight tracking-tight">Creatix ERP</div>
                        <div className="text-indigo-400 text-xs font-semibold uppercase tracking-wider">Teacher Portal</div>
                    </div>
                </div>

                {/* Profile Card */}
                <div className="mx-4 mb-5 p-3.5 rounded-xl bg-[#1E293B] border border-slate-700/70 flex items-center gap-3 shadow-sm">
                    <div className="w-10 h-10 rounded-xl bg-indigo-500/20 border border-indigo-500/30 flex items-center justify-center shrink-0 font-bold text-indigo-300 text-sm shadow-sm">
                        {userName.split(' ').map(n => n[0]).join('').slice(0,2).toUpperCase()}
                    </div>
                    <div className="min-w-0 flex-1">
                        <div className="text-white text-xs font-bold truncate">{userName}</div>
                        <div className="text-slate-400 text-[11px] font-medium truncate flex items-center gap-1">
                            <span className="w-1.5 h-1.5 rounded-full bg-emerald-400 inline-block"></span>
                            Faculty • Computer Science
                        </div>
                    </div>
                </div>

                {/* Navigation Links */}
                <div className="flex-1 px-3.5 flex flex-col gap-1 overflow-y-auto">
                    <div className="text-slate-400 text-[11px] font-bold uppercase tracking-widest px-3 pt-2 pb-1">Main</div>
                    <NavLink href="/teacher" icon="dashboard" label="Dashboard" active={isActive('dashboard')} />

                    {/* Class Management */}
                    <div className="text-slate-400 text-[11px] font-bold uppercase tracking-widest px-3 pt-4 pb-1">Class Management</div>
                    <div>
                        <button 
                            onClick={() => toggleSubmenu('classes')} 
                            className="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-300 hover:text-white hover:bg-slate-800/80 transition-all cursor-pointer"
                        >
                            <span className="flex items-center gap-2.5">
                                <span className="material-symbols-outlined text-[19px] text-slate-400">groups</span>
                                Classes & Batches
                            </span>
                            <span className={`material-symbols-outlined text-[16px] text-slate-400 transition-transform duration-200 ${openSubmenus.classes ? 'rotate-180' : ''}`}>expand_more</span>
                        </button>
                        {openSubmenus.classes && (
                            <div className="mt-1 flex flex-col gap-0.5">
                                <SubLink href="/teacher/classes/batches" icon="view_module" label="Batch-wise Classes" active={isActive('classes.batches')} />
                                <SubLink href="/teacher/classes/schedule" icon="calendar_month" label="Class Schedule" active={isActive('classes.schedule')} />
                                <SubLink href="/teacher/classes/start" icon="play_circle" label="Start Live Session" active={isActive('classes.start')} />
                            </div>
                        )}
                    </div>

                    {/* Attendance */}
                    <div className="text-slate-400 text-[11px] font-bold uppercase tracking-widest px-3 pt-4 pb-1">Attendance</div>
                    <div>
                        <button 
                            onClick={() => toggleSubmenu('attStudent')} 
                            className="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-300 hover:text-white hover:bg-slate-800/80 transition-all cursor-pointer"
                        >
                            <span className="flex items-center gap-2.5">
                                <span className="material-symbols-outlined text-[19px] text-slate-400">how_to_reg</span>
                                Student Attendance
                            </span>
                            <span className={`material-symbols-outlined text-[16px] text-slate-400 transition-transform duration-200 ${openSubmenus.attStudent ? 'rotate-180' : ''}`}>expand_more</span>
                        </button>
                        {openSubmenus.attStudent && (
                            <div className="mt-1 flex flex-col gap-0.5">
                                <SubLink href="/teacher/attendance/student" icon="qr_code_2" label="QR Attendance & Roster" active={isActive('attendance.student')} />
                                <SubLink href="/teacher/attendance/student-report" icon="analytics" label="Attendance Analytics" active={isActive('attendance.student-report')} />
                            </div>
                        )}
                    </div>

                    <div>
                        <button 
                            onClick={() => toggleSubmenu('attTeacher')} 
                            className="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-300 hover:text-white hover:bg-slate-800/80 transition-all cursor-pointer"
                        >
                            <span className="flex items-center gap-2.5">
                                <span className="material-symbols-outlined text-[19px] text-slate-400">badge</span>
                                Teacher Punch Logs
                            </span>
                            <span className={`material-symbols-outlined text-[16px] text-slate-400 transition-transform duration-200 ${openSubmenus.attTeacher ? 'rotate-180' : ''}`}>expand_more</span>
                        </button>
                        {openSubmenus.attTeacher && (
                            <div className="mt-1 flex flex-col gap-0.5">
                                <SubLink href="/teacher/attendance/teacher-checkin" icon="login" label="Check-In (Scanner)" active={isActive('attendance.teacher-checkin')} />
                                <SubLink href="/teacher/attendance/teacher-checkout" icon="logout" label="Check-Out" active={isActive('attendance.teacher-checkout')} />
                            </div>
                        )}
                    </div>

                    {/* Assignments */}
                    <div className="text-slate-400 text-[11px] font-bold uppercase tracking-widest px-3 pt-4 pb-1">Assignments</div>
                    <div>
                        <button 
                            onClick={() => toggleSubmenu('assignments')} 
                            className="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-300 hover:text-white hover:bg-slate-800/80 transition-all cursor-pointer"
                        >
                            <span className="flex items-center gap-2.5">
                                <span className="material-symbols-outlined text-[19px] text-slate-400">upload_file</span>
                                Course Work
                            </span>
                            <span className={`material-symbols-outlined text-[16px] text-slate-400 transition-transform duration-200 ${openSubmenus.assignments ? 'rotate-180' : ''}`}>expand_more</span>
                        </button>
                        {openSubmenus.assignments && (
                            <div className="mt-1 flex flex-col gap-0.5">
                                <SubLink href="/teacher/assignments" icon="assignment" label="Assignments List" active={isActive('assignments')} />
                                <SubLink href="/teacher/assignments/submissions" icon="grading" label="Submissions & Grading" active={isActive('assignments.submissions')} />
                            </div>
                        )}
                    </div>

                    {/* Student Progress */}
                    <div className="text-slate-400 text-[11px] font-bold uppercase tracking-widest px-3 pt-4 pb-1">Progress & Evaluation</div>
                    <div>
                        <button 
                            onClick={() => toggleSubmenu('progress')} 
                            className="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-300 hover:text-white hover:bg-slate-800/80 transition-all cursor-pointer"
                        >
                            <span className="flex items-center gap-2.5">
                                <span className="material-symbols-outlined text-[19px] text-slate-400">insights</span>
                                Student Progress
                            </span>
                            <span className={`material-symbols-outlined text-[16px] text-slate-400 transition-transform duration-200 ${openSubmenus.progress ? 'rotate-180' : ''}`}>expand_more</span>
                        </button>
                        {openSubmenus.progress && (
                            <div className="mt-1 flex flex-col gap-0.5">
                                <SubLink href="/teacher/progress/marks" icon="edit_note" label="Marks Entry" active={isActive('progress.marks')} />
                                <SubLink href="/teacher/progress/remarks" icon="rate_review" label="Student Remarks" active={isActive('progress.remarks')} />
                                <SubLink href="/teacher/progress/tracking" icon="timeline" label="Syllabus Tracking" active={isActive('progress.tracking')} />
                            </div>
                        )}
                    </div>

                    {/* Tests & Assessment */}
                    <div className="text-slate-400 text-[11px] font-bold uppercase tracking-widest px-3 pt-4 pb-1">Tests & Assessments</div>
                    <div>
                        <button 
                            onClick={() => toggleSubmenu('tests')} 
                            className="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-300 hover:text-white hover:bg-slate-800/80 transition-all cursor-pointer"
                        >
                            <span className="flex items-center gap-2.5">
                                <span className="material-symbols-outlined text-[19px] text-slate-400">quiz</span>
                                Tests & Quizzes
                            </span>
                            <span className={`material-symbols-outlined text-[16px] text-slate-400 transition-transform duration-200 ${openSubmenus.tests ? 'rotate-180' : ''}`}>expand_more</span>
                        </button>
                        {openSubmenus.tests && (
                            <div className="mt-1 flex flex-col gap-0.5">
                                <SubLink href="/teacher/tests/create" icon="add_circle" label="Create New Test" active={isActive('tests.create')} />
                                <SubLink href="/teacher/tests/results" icon="leaderboard" label="Manage Results" active={isActive('tests.results')} />
                            </div>
                        )}
                    </div>

                    {/* Grade Book */}
                    <div className="text-slate-400 text-[11px] font-bold uppercase tracking-widest px-3 pt-4 pb-1">Grading</div>
                    <NavLink href="/teacher/grading" icon="grade" label="Grade Book & GPA" active={isActive('grading')} />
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

            {/* Mobile Overlay */}
            {isSidebarOpen && (
                <div className="fixed inset-0 z-40 bg-black/70 backdrop-blur-sm md:hidden" onClick={() => setIsSidebarOpen(false)} />
            )}

            {/* Main Content Area */}
            <div className="flex-1 md:ml-64 flex flex-col min-h-screen min-w-0 w-full overflow-x-hidden">
                {/* Header Bar */}
                <header className="sticky top-0 z-30 h-16 bg-[#0F172A]/90 backdrop-blur-md border-b border-slate-800 flex items-center justify-between px-4 sm:px-6 lg:px-8 w-full">
                    <div className="flex items-center gap-4">
                        <button className="md:hidden text-slate-400 hover:text-white p-1 rounded-lg hover:bg-slate-800" onClick={() => setIsSidebarOpen(!isSidebarOpen)}>
                            <span className="material-symbols-outlined">menu</span>
                        </button>
                        <div>
                            <h1 className="font-headline font-bold text-white text-lg tracking-tight">{pageTitle}</h1>
                            <p className="text-slate-400 text-xs font-medium">Creatix ERP • Academic Management</p>
                        </div>
                    </div>

                    <div className="flex items-center gap-4" ref={profileRef}>
                        {/* Quick Active Badge */}
                        <div className="hidden sm:flex items-center gap-2 px-3 py-1 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs font-semibold">
                            <span className="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            Faculty Active
                        </div>

                        {/* Profile Dropdown */}
                        <div className="relative">
                            <button 
                                onClick={() => setIsProfileOpen(!isProfileOpen)} 
                                className="flex items-center gap-2.5 px-3 py-1.5 rounded-xl bg-slate-800/80 hover:bg-slate-800 border border-slate-700/80 transition-all cursor-pointer"
                            >
                                <div className="w-7 h-7 rounded-lg bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 flex items-center justify-center text-xs font-bold">
                                    {userName.split(' ').map(n => n[0]).join('').slice(0,2).toUpperCase()}
                                </div>
                                <span className="text-xs font-bold text-slate-200 hidden sm:block">{userName.split(' ')[0]}</span>
                                <span className="material-symbols-outlined text-[16px] text-slate-400">expand_more</span>
                            </button>

                            {isProfileOpen && (
                                <div className="absolute right-0 top-full mt-2 w-56 bg-[#0F172A] border border-slate-700 rounded-xl shadow-2xl py-1.5 z-50 animate-fade-in">
                                    <div className="px-4 py-2.5 border-b border-slate-800">
                                        <p className="text-xs font-bold text-white truncate">{userName}</p>
                                        <p className="text-[11px] text-slate-400 truncate">{user?.email || 'teacher@creatix.edu'}</p>
                                    </div>
                                    <Link href="/teacher/attendance/teacher-checkin" className="flex items-center gap-2 px-4 py-2 text-xs font-medium text-slate-300 hover:text-white hover:bg-slate-800 transition-colors">
                                        <span className="material-symbols-outlined text-[16px] text-slate-400">badge</span>
                                        Attendance Status
                                    </Link>
                                    <Link href="/teacher/classes/schedule" className="flex items-center gap-2 px-4 py-2 text-xs font-medium text-slate-300 hover:text-white hover:bg-slate-800 transition-colors">
                                        <span className="material-symbols-outlined text-[16px] text-slate-400">calendar_month</span>
                                        My Schedule
                                    </Link>
                                    <div className="my-1 border-t border-slate-800"></div>
                                    <button 
                                        onClick={() => router.post('/logout')} 
                                        className="w-full flex items-center gap-2 px-4 py-2 text-xs font-semibold text-red-400 hover:bg-red-500/10 transition-colors cursor-pointer text-left"
                                    >
                                        <span className="material-symbols-outlined text-[16px]">logout</span>
                                        Sign Out
                                    </button>
                                </div>
                            )}
                        </div>
                    </div>
                </header>

                <main className="flex-1 p-4 sm:p-6 lg:p-8 min-w-0 w-full">{children}</main>
            </div>

            {/* Toast Notifications */}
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
