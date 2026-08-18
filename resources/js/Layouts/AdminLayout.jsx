import React, { useState, useEffect, useRef } from 'react';
import { Link, usePage, router } from '@inertiajs/react';

export default function AdminLayout({ children, activePage = 'dashboard', pageTitle = 'Dashboard' }) {
    const { auth, flash } = usePage().props;
    const user = auth?.user;
    const userName = user?.name || 'Administrator';
    const userRole = user?.role === 'admin' ? 'Super Admin' : (user?.role ? user.role.charAt(0).toUpperCase() + user.role.slice(1) : 'Admin');
    const branchName = 'Main Branch';

    const [isSidebarOpen, setIsSidebarOpen] = useState(false);
    const [isNotifOpen, setIsNotifOpen] = useState(false);
    const [isProfileOpen, setIsProfileOpen] = useState(false);
    const [toasts, setToasts] = useState([]);

    // Open submenus based on active page
    const crmActive = ['leads', 'followup', 'registration', 'documents', 'admission-status'].includes(activePage);
    const studentActive = ['students', 'student-profile', 'batch-allocation', 'student-attendance', 'student-progress', 'certificates', 'student-documents'].includes(activePage);
    const teacherActive = ['teachers', 'staff-profile', 'qr-attendance', 'staff-leave', 'performance'].includes(activePage);
    const courseActive = ['courses', 'batches', 'timetable', 'teacher-allocation'].includes(activePage);
    const feeActive = ['fees', 'pending-fees', 'discounts', 'receipts', 'online-payments'].includes(activePage);
    const attActive = ['student-att', 'staff-att', 'att-reports'].includes(activePage);
    const lmsActive = ['lms-modules', 'lms-materials', 'lms-assignments', 'lms-quizzes', 'lms-progress'].includes(activePage);
    const placementActive = ['placement-resume', 'interviews', 'placement-status', 'companies'].includes(activePage);
    const websiteActive = ['website', 'hero-slides', 'testimonials', 'faqs', 'gallery', 'website-settings'].includes(activePage);
    const settingsActive = ['settings', 'users', 'branches'].includes(activePage);

    const [openSubmenus, setOpenSubmenus] = useState({
        crm: crmActive,
        student: studentActive,
        teacher: teacherActive,
        course: courseActive,
        fee: feeActive,
        att: attActive,
        lms: lmsActive,
        placement: placementActive,
        website: websiteActive,
        settings: settingsActive,
    });

    const toggleSubmenu = (menuKey) => {
        setOpenSubmenus(prev => ({ ...prev, [menuKey]: !prev[menuKey] }));
    };

    // Close dropdowns on outside click
    const notifRef = useRef(null);
    const profileRef = useRef(null);

    useEffect(() => {
        const handleClickOutside = (e) => {
            if (notifRef.current && !notifRef.current.contains(e.target)) {
                setIsNotifOpen(false);
            }
            if (profileRef.current && !profileRef.current.contains(e.target)) {
                setIsProfileOpen(false);
            }
        };
        document.addEventListener('mousedown', handleClickOutside);
        return () => document.removeEventListener('mousedown', handleClickOutside);
    }, []);

    // Flash message listener
    useEffect(() => {
        if (flash?.success) showToast(flash.success, 'success');
        if (flash?.error) showToast(flash.error, 'error');
        if (flash?.warning) showToast(flash.warning, 'warning');
        if (flash?.info) showToast(flash.info, 'info');
    }, [flash]);

    const showToast = (msg, type = 'success') => {
        const id = Date.now();
        setToasts(prev => [...prev, { id, msg, type }]);
        setTimeout(() => {
            setToasts(prev => prev.filter(t => t.id !== id));
        }, 3500);
    };

    const handleLogout = (e) => {
        e.preventDefault();
        router.post('/logout');
    };

    return (
        <div className="font-body antialiased min-h-screen flex bg-[#0F0F1A] text-slate-100">
            {/* Sidebar */}
            <aside
                id="adminSidebar"
                className={`fixed left-0 top-0 h-full w-64 bg-[#16213E] border-r border-white/10 flex flex-col pt-4 pb-6 z-50 transition-all duration-300 ease-in-out overflow-y-auto sidebar-scroll ${
                    isSidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'
                }`}
            >
                {/* Brand */}
                <div className="px-5 mb-6 flex items-center gap-3">
                    <div className="w-10 h-10 bg-gradient-to-br from-indigo-500 to-violet-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-500/20 shrink-0">
                        <span className="material-symbols-outlined text-white text-xl">school</span>
                    </div>
                    <div>
                        <h1 className="font-headline font-extrabold text-base text-indigo-400 tracking-tight leading-tight">Creatix ERP</h1>
                        <p className="text-[10px] uppercase tracking-widest text-slate-500 font-bold">Admin Console</p>
                    </div>
                    {/* Mobile close button */}
                    <button
                        onClick={() => setIsSidebarOpen(false)}
                        className="ml-auto lg:hidden text-slate-400 hover:text-white"
                    >
                        <span className="material-symbols-outlined">close</span>
                    </button>
                </div>

                {/* Role Badge */}
                <div className="mx-3 mb-4 p-3 rounded-xl bg-[#1A1A2E] border border-white/5 flex items-center gap-3">
                    <div className="w-9 h-9 rounded-full bg-gradient-to-tr from-indigo-500 to-cyan-400 p-[2px] shrink-0">
                        <div className="w-full h-full rounded-full border-2 border-[#16213E] bg-indigo-600 flex items-center justify-center">
                            <span className="material-symbols-outlined text-white text-sm">manage_accounts</span>
                        </div>
                    </div>
                    <div className="flex-1 min-w-0">
                        <span className="text-xs font-bold text-slate-100 block truncate">{userName}</span>
                        <span className="text-[10px] text-indigo-400 font-semibold">{userRole}</span>
                    </div>
                    <span className="flex h-2 w-2 relative shrink-0">
                        <span className="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span className="relative inline-flex rounded-full h-2 w-2 bg-emerald-400"></span>
                    </span>
                </div>

                {/* Navigation */}
                <nav className="flex-1 px-2 space-y-0.5">
                    {/* 1. Dashboard */}
                    <Link
                        href="/admin"
                        className={`nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 group ${
                            activePage === 'dashboard'
                                ? 'bg-indigo-500/10 text-indigo-400 border-r-[3px] border-indigo-500'
                                : 'text-slate-400 hover:text-white hover:bg-white/5'
                        }`}
                    >
                        <span className="material-symbols-outlined text-[20px] shrink-0">dashboard</span>
                        <span className="text-sm font-semibold">Dashboard</span>
                    </Link>

                    {/* 2. Admission & CRM */}
                    <div>
                        <button
                            onClick={() => toggleSubmenu('crm')}
                            className={`w-full nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 group ${
                                crmActive ? 'bg-violet-500/10 text-violet-400' : 'text-slate-400 hover:text-white hover:bg-white/5'
                            }`}
                        >
                            <span className="material-symbols-outlined text-[20px] shrink-0">hub</span>
                            <span className="text-sm font-semibold flex-1 text-left">Admission & CRM</span>
                            <span className={`material-symbols-outlined text-sm transition-transform ${openSubmenus.crm ? 'rotate-180' : ''}`}>
                                expand_more
                            </span>
                        </button>
                        {openSubmenus.crm && (
                            <div className="pl-8 mt-0.5 space-y-0.5">
                                {[
                                    ['leads', 'Leads', '/admin/crm/leads'],
                                    ['followup', 'Follow-up', '/admin/crm/followup'],
                                    ['registration', 'Registration', '/admin/crm/registration'],
                                    ['documents', 'Doc Verification', '/admin/crm/documents'],
                                    ['admission-status', 'Admission Status', '/admin/crm/status'],
                                ].map(([key, label, route]) => (
                                    <Link
                                        key={key}
                                        href={route}
                                        className={`sub-item flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition-all ${
                                            activePage === key ? 'text-violet-400 bg-violet-500/10' : 'text-slate-500 hover:text-white hover:bg-white/5'
                                        }`}
                                    >
                                        <span className="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>
                                        {label}
                                    </Link>
                                ))}
                            </div>
                        )}
                    </div>

                    {/* 3. Student Management */}
                    <div>
                        <button
                            onClick={() => toggleSubmenu('student')}
                            className={`w-full nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 group ${
                                studentActive ? 'bg-cyan-500/10 text-cyan-400' : 'text-slate-400 hover:text-white hover:bg-white/5'
                            }`}
                        >
                            <span className="material-symbols-outlined text-[20px] shrink-0">group</span>
                            <span className="text-sm font-semibold flex-1 text-left">Students</span>
                            <span className={`material-symbols-outlined text-sm transition-transform ${openSubmenus.student ? 'rotate-180' : ''}`}>
                                expand_more
                            </span>
                        </button>
                        {openSubmenus.student && (
                            <div className="pl-8 mt-0.5 space-y-0.5">
                                {[
                                    ['students', 'All Students', '/admin/students'],
                                    ['student-profile', 'Student Profile', '/admin/students/profile'],
                                    ['batch-allocation', 'Batch Allocation', '/admin/students/batch'],
                                    ['student-attendance', 'Attendance Report', '/admin/students/attendance'],
                                    ['student-progress', 'Progress Report', '/admin/students/progress'],
                                    ['certificates', 'Certificates', '/admin/students/certificates'],
                                    ['student-documents', 'Documents', '/admin/students/documents'],
                                ].map(([key, label, route]) => (
                                    <Link
                                        key={key}
                                        href={route}
                                        className={`sub-item flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition-all ${
                                            activePage === key ? 'text-cyan-400 bg-cyan-500/10' : 'text-slate-500 hover:text-white hover:bg-white/5'
                                        }`}
                                    >
                                        <span className="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>
                                        {label}
                                    </Link>
                                ))}
                            </div>
                        )}
                    </div>

                    {/* 4. Teacher & Staff */}
                    <div>
                        <button
                            onClick={() => toggleSubmenu('teacher')}
                            className={`w-full nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 group ${
                                teacherActive ? 'bg-emerald-500/10 text-emerald-400' : 'text-slate-400 hover:text-white hover:bg-white/5'
                            }`}
                        >
                            <span className="material-symbols-outlined text-[20px] shrink-0">record_voice_over</span>
                            <span className="text-sm font-semibold flex-1 text-left">Teacher & Staff</span>
                            <span className={`material-symbols-outlined text-sm transition-transform ${openSubmenus.teacher ? 'rotate-180' : ''}`}>
                                expand_more
                            </span>
                        </button>
                        {openSubmenus.teacher && (
                            <div className="pl-8 mt-0.5 space-y-0.5">
                                {[
                                    ['teachers', 'Teacher Profile', '/admin/teachers'],
                                    ['staff-profile', 'Staff Profile', '/admin/staff/profile'],
                                    ['qr-attendance', 'QR Attendance', '/admin/staff/qr'],
                                    ['staff-leave', 'Leave Management', '/admin/staff/leave'],
                                    ['performance', 'Performance', '/admin/staff/performance'],
                                ].map(([key, label, route]) => (
                                    <Link
                                        key={key}
                                        href={route}
                                        className={`sub-item flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition-all ${
                                            activePage === key ? 'text-emerald-400 bg-emerald-500/10' : 'text-slate-500 hover:text-white hover:bg-white/5'
                                        }`}
                                    >
                                        <span className="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>
                                        {label}
                                    </Link>
                                ))}
                            </div>
                        )}
                    </div>

                    {/* 5. Course & Batch */}
                    <div>
                        <button
                            onClick={() => toggleSubmenu('course')}
                            className={`w-full nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 group ${
                                courseActive ? 'bg-orange-500/10 text-orange-400' : 'text-slate-400 hover:text-white hover:bg-white/5'
                            }`}
                        >
                            <span className="material-symbols-outlined text-[20px] shrink-0">layers</span>
                            <span className="text-sm font-semibold flex-1 text-left">Courses & Batches</span>
                            <span className={`material-symbols-outlined text-sm transition-transform ${openSubmenus.course ? 'rotate-180' : ''}`}>
                                expand_more
                            </span>
                        </button>
                        {openSubmenus.course && (
                            <div className="pl-8 mt-0.5 space-y-0.5">
                                {[
                                    ['courses', 'Manage Courses', '/admin/courses'],
                                    ['batches', 'Batch Management', '/admin/courses/batches'],
                                    ['timetable', 'Timetable', '/admin/courses/timetable'],
                                    ['teacher-allocation', 'Teacher Allocation', '/admin/courses/teacher-allocation'],
                                ].map(([key, label, route]) => (
                                    <Link
                                        key={key}
                                        href={route}
                                        className={`sub-item flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition-all ${
                                            activePage === key ? 'text-orange-400 bg-orange-500/10' : 'text-slate-500 hover:text-white hover:bg-white/5'
                                        }`}
                                    >
                                        <span className="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>
                                        {label}
                                    </Link>
                                ))}
                            </div>
                        )}
                    </div>

                    {/* 6. Fee Management */}
                    <div>
                        <button
                            onClick={() => toggleSubmenu('fee')}
                            className={`w-full nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 group ${
                                feeActive ? 'bg-amber-500/10 text-amber-400' : 'text-slate-400 hover:text-white hover:bg-white/5'
                            }`}
                        >
                            <span className="material-symbols-outlined text-[20px] shrink-0">payments</span>
                            <span className="text-sm font-semibold flex-1 text-left">Fee Management</span>
                            <span className={`material-symbols-outlined text-sm transition-transform ${openSubmenus.fee ? 'rotate-180' : ''}`}>
                                expand_more
                            </span>
                        </button>
                        {openSubmenus.fee && (
                            <div className="pl-8 mt-0.5 space-y-0.5">
                                {[
                                    ['fees', 'Fee Collection', '/admin/fees'],
                                    ['pending-fees', 'Pending Dues', '/admin/fees/pending'],
                                    ['discounts', 'Discount/Scholarship', '/admin/fees/discounts'],
                                    ['receipts', 'Receipts & Invoices', '/admin/fees/receipts'],
                                    ['online-payments', 'Online Payments', '/admin/fees/online'],
                                ].map(([key, label, route]) => (
                                    <Link
                                        key={key}
                                        href={route}
                                        className={`sub-item flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition-all ${
                                            activePage === key ? 'text-amber-400 bg-amber-500/10' : 'text-slate-500 hover:text-white hover:bg-white/5'
                                        }`}
                                    >
                                        <span className="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>
                                        {label}
                                    </Link>
                                ))}
                            </div>
                        )}
                    </div>

                    {/* 7. Attendance */}
                    <div>
                        <button
                            onClick={() => toggleSubmenu('att')}
                            className={`w-full nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 group ${
                                attActive ? 'bg-teal-500/10 text-teal-400' : 'text-slate-400 hover:text-white hover:bg-white/5'
                            }`}
                        >
                            <span className="material-symbols-outlined text-[20px] shrink-0">event_available</span>
                            <span className="text-sm font-semibold flex-1 text-left">Attendance</span>
                            <span className={`material-symbols-outlined text-sm transition-transform ${openSubmenus.att ? 'rotate-180' : ''}`}>
                                expand_more
                            </span>
                        </button>
                        {openSubmenus.att && (
                            <div className="pl-8 mt-0.5 space-y-0.5">
                                {[
                                    ['student-att', 'Student Attendance', '/admin/attendance/student'],
                                    ['staff-att', 'Staff Attendance', '/admin/attendance/staff'],
                                    ['att-reports', 'Reports', '/admin/attendance/reports'],
                                ].map(([key, label, route]) => (
                                    <Link
                                        key={key}
                                        href={route}
                                        className={`sub-item flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition-all ${
                                            activePage === key ? 'text-teal-400 bg-teal-500/10' : 'text-slate-500 hover:text-white hover:bg-white/5'
                                        }`}
                                    >
                                        <span className="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>
                                        {label}
                                    </Link>
                                ))}
                            </div>
                        )}
                    </div>

                    {/* 8. LMS */}
                    <div>
                        <button
                            onClick={() => toggleSubmenu('lms')}
                            className={`w-full nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 group ${
                                lmsActive ? 'bg-blue-500/10 text-blue-400' : 'text-slate-400 hover:text-white hover:bg-white/5'
                            }`}
                        >
                            <span className="material-symbols-outlined text-[20px] shrink-0">auto_stories</span>
                            <span className="text-sm font-semibold flex-1 text-left">LMS</span>
                            <span className={`material-symbols-outlined text-sm transition-transform ${openSubmenus.lms ? 'rotate-180' : ''}`}>
                                expand_more
                            </span>
                        </button>
                        {openSubmenus.lms && (
                            <div className="pl-8 mt-0.5 space-y-0.5">
                                {[
                                    ['lms-modules', 'Course Modules', '/admin/lms/modules'],
                                    ['lms-materials', 'Study Materials', '/admin/lms/materials'],
                                    ['lms-assignments', 'Assignments', '/admin/lms/assignments'],
                                    ['lms-quizzes', 'Tests & Quizzes', '/admin/lms/quizzes'],
                                    ['lms-progress', 'Student Progress', '/admin/lms/progress'],
                                ].map(([key, label, route]) => (
                                    <Link
                                        key={key}
                                        href={route}
                                        className={`sub-item flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition-all ${
                                            activePage === key ? 'text-blue-400 bg-blue-500/10' : 'text-slate-500 hover:text-white hover:bg-white/5'
                                        }`}
                                    >
                                        <span className="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>
                                        {label}
                                    </Link>
                                ))}
                            </div>
                        )}
                    </div>

                    {/* 9. Placement */}
                    <div>
                        <button
                            onClick={() => toggleSubmenu('placement')}
                            className={`w-full nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 group ${
                                placementActive ? 'bg-pink-500/10 text-pink-400' : 'text-slate-400 hover:text-white hover:bg-white/5'
                            }`}
                        >
                            <span className="material-symbols-outlined text-[20px] shrink-0">work</span>
                            <span className="text-sm font-semibold flex-1 text-left">Placement</span>
                            <span className={`material-symbols-outlined text-sm transition-transform ${openSubmenus.placement ? 'rotate-180' : ''}`}>
                                expand_more
                            </span>
                        </button>
                        {openSubmenus.placement && (
                            <div className="pl-8 mt-0.5 space-y-0.5">
                                {[
                                    ['placement-resume', 'Student Resume', '/admin/placement/resume'],
                                    ['interviews', 'Interview Tracking', '/admin/placement/interviews'],
                                    ['placement-status', 'Placement Status', '/admin/placement/status'],
                                    ['companies', 'Company Records', '/admin/placement/companies'],
                                ].map(([key, label, route]) => (
                                    <Link
                                        key={key}
                                        href={route}
                                        className={`sub-item flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition-all ${
                                            activePage === key ? 'text-pink-400 bg-pink-500/10' : 'text-slate-500 hover:text-white hover:bg-white/5'
                                        }`}
                                    >
                                        <span className="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>
                                        {label}
                                    </Link>
                                ))}
                            </div>
                        )}
                    </div>

                    {/* AI Assistant */}
                    <Link
                        href="/ai/assistant"
                        className={`nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 group ${
                            activePage === 'ai-assistant'
                                ? 'bg-purple-500/10 text-purple-400 border-r-[3px] border-purple-500'
                                : 'text-slate-400 hover:text-white hover:bg-white/5'
                        }`}
                    >
                        <div className="relative">
                            <span className="material-symbols-outlined text-[20px] text-purple-400 group-hover:scale-110 transition-transform">smart_toy</span>
                            <div className="absolute -top-1 -right-1 w-1.5 h-1.5 bg-purple-400 rounded-full animate-pulse"></div>
                        </div>
                        <span className="text-sm font-semibold text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-indigo-400">AI Assistant</span>
                    </Link>

                    {/* 10. Reports & Analytics */}
                    <Link
                        href="/admin/reports"
                        className={`nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 group ${
                            activePage === 'reports'
                                ? 'bg-indigo-500/10 text-indigo-400 border-r-[3px] border-indigo-500'
                                : 'text-slate-400 hover:text-white hover:bg-white/5'
                        }`}
                    >
                        <span className="material-symbols-outlined text-[20px] shrink-0">analytics</span>
                        <span className="text-sm font-semibold">Reports & Analytics</span>
                    </Link>

                    {/* 11. Website CMS */}
                    <div>
                        <button
                            onClick={() => toggleSubmenu('website')}
                            className={`w-full nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 group ${
                                websiteActive ? 'bg-cyan-500/10 text-cyan-400' : 'text-slate-400 hover:text-white hover:bg-white/5'
                            }`}
                        >
                            <span className="material-symbols-outlined text-[20px] shrink-0">web</span>
                            <span className="text-sm font-semibold flex-1 text-left">Website CMS</span>
                            <span className={`material-symbols-outlined text-sm transition-transform ${openSubmenus.website ? 'rotate-180' : ''}`}>
                                expand_more
                            </span>
                        </button>
                        {openSubmenus.website && (
                            <div className="pl-8 mt-0.5 space-y-0.5">
                                {[
                                    ['hero-slides', 'Hero Carousel', '/admin/website/hero-slides'],
                                    ['testimonials', 'Testimonials', '/admin/website/testimonials'],
                                    ['faqs', 'FAQs', '/admin/website/faqs'],
                                    ['gallery', 'Campus Gallery', '/admin/website/gallery'],
                                    ['website-settings', 'Site Settings', '/admin/website/settings'],
                                ].map(([key, label, route]) => (
                                    <Link
                                        key={key}
                                        href={route}
                                        className={`sub-item flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition-all ${
                                            activePage === key ? 'text-cyan-400 bg-cyan-500/10' : 'text-slate-500 hover:text-white hover:bg-white/5'
                                        }`}
                                    >
                                        <span className="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>
                                        {label}
                                    </Link>
                                ))}
                            </div>
                        )}
                    </div>

                    {/* 12. Settings */}
                    <div>
                        <button
                            onClick={() => toggleSubmenu('settings')}
                            className={`w-full nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 group ${
                                settingsActive ? 'bg-slate-500/10 text-slate-300' : 'text-slate-400 hover:text-white hover:bg-white/5'
                            }`}
                        >
                            <span className="material-symbols-outlined text-[20px] shrink-0">settings</span>
                            <span className="text-sm font-semibold flex-1 text-left">Settings</span>
                            <span className={`material-symbols-outlined text-sm transition-transform ${openSubmenus.settings ? 'rotate-180' : ''}`}>
                                expand_more
                            </span>
                        </button>
                        {openSubmenus.settings && (
                            <div className="pl-8 mt-0.5 space-y-0.5">
                                {[
                                    ['users', 'User & Roles', '/admin/users'],
                                    ['branches', 'Branch Management', '/admin/branches'],
                                    ['settings', 'System Settings', '/admin/settings'],
                                ].map(([key, label, route]) => (
                                    <Link
                                        key={key}
                                        href={route}
                                        className={`sub-item flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition-all ${
                                            activePage === key ? 'text-slate-200 bg-slate-500/10' : 'text-slate-500 hover:text-white hover:bg-white/5'
                                        }`}
                                    >
                                        <span className="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>
                                        {label}
                                    </Link>
                                ))}
                            </div>
                        )}
                    </div>
                </nav>

                {/* Footer */}
                <div className="px-2 pt-3 mt-3 border-t border-white/5 space-y-0.5">
                    <a href="#" className="flex items-center gap-3 px-3 py-2 rounded-lg text-slate-500 hover:text-white hover:bg-white/5 text-sm transition-all">
                        <span className="material-symbols-outlined text-[18px]">help</span>
                        <span className="font-medium">Help Center</span>
                    </a>
                    <button onClick={handleLogout} className="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-red-400 hover:bg-red-500/10 text-sm transition-all text-left">
                        <span className="material-symbols-outlined text-[18px]">logout</span>
                        <span className="font-medium">Logout</span>
                    </button>
                </div>
            </aside>

            {/* Mobile Overlay */}
            {isSidebarOpen && (
                <div
                    className="fixed inset-0 bg-black/60 backdrop-blur-sm z-40 lg:hidden"
                    onClick={() => setIsSidebarOpen(false)}
                ></div>
            )}

            {/* Main wrapper */}
            <div className="flex-1 lg:ml-64 flex flex-col min-h-screen transition-all duration-300">
                {/* Topbar */}
                <header className="fixed top-0 left-0 lg:left-64 right-0 h-16 bg-[#0F0F1A]/90 backdrop-blur-md border-b border-white/10 flex items-center justify-between px-4 lg:px-8 z-40 transition-all duration-300">
                    {/* Left: Hamburger + Search */}
                    <div className="flex items-center gap-4 flex-1">
                        <button
                            className="lg:hidden p-2 text-slate-400 hover:text-white hover:bg-white/5 rounded-lg transition-all"
                            onClick={() => setIsSidebarOpen(true)}
                        >
                            <span className="material-symbols-outlined">menu</span>
                        </button>

                        <div className="relative group hidden md:block">
                            <span className="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[18px] group-focus-within:text-indigo-500 transition-colors">
                                search
                            </span>
                            <input
                                type="text"
                                id="globalSearch"
                                placeholder="Search students, courses, fees... (Ctrl+K)"
                                className="w-72 lg:w-96 bg-white/5 border border-white/10 rounded-lg pl-10 pr-4 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-1 focus:ring-indigo-500/50 focus:border-indigo-500/40 transition-all"
                            />
                        </div>
                    </div>

                    {/* Center: Title on Mobile */}
                    <div className="lg:hidden absolute left-1/2 -translate-x-1/2">
                        <span className="text-sm font-bold font-headline text-white">{pageTitle}</span>
                    </div>

                    {/* Right: Branch + Notifications + Profile */}
                    <div className="flex items-center gap-2 lg:gap-4">
                        <button className="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-lg bg-[#1A1A2E] border border-white/10 hover:bg-white/5 transition-all">
                            <span className="material-symbols-outlined text-cyan-400 text-[16px]">location_on</span>
                            <span className="text-xs font-semibold text-slate-300 hidden lg:block">{branchName}</span>
                            <span className="material-symbols-outlined text-slate-500 text-[14px]">expand_more</span>
                        </button>

                        {/* Notifications */}
                        <div className="relative" ref={notifRef}>
                            <button
                                className="relative p-2 text-slate-400 hover:text-white hover:bg-white/5 rounded-lg transition-all"
                                onClick={() => {
                                    setIsNotifOpen(!isNotifOpen);
                                    setIsProfileOpen(false);
                                }}
                            >
                                <span className="material-symbols-outlined text-[20px]">notifications</span>
                                <span className="absolute top-1.5 right-1.5 w-2 h-2 bg-indigo-500 rounded-full border-2 border-[#0F0F1A]"></span>
                            </button>

                            {isNotifOpen && (
                                <div className="absolute top-12 right-0 w-80 bg-[#1A1A2E] border border-white/10 rounded-xl shadow-2xl z-50 overflow-hidden">
                                    <div className="px-4 py-3 border-b border-white/10 flex items-center justify-between">
                                        <h4 className="text-sm font-bold text-white">Notifications</h4>
                                        <span className="text-xs text-indigo-400 font-semibold cursor-pointer">Mark all read</span>
                                    </div>
                                    <div className="max-h-72 overflow-y-auto divide-y divide-white/5">
                                        {[
                                            ['payment', 'Payment Received', 'Amit Sharma paid ₹15,000 - Q1 Fee', '2 min ago', 'emerald'],
                                            ['person_add', 'New Lead Added', 'Priya Mehta enquired for Python course', '15 min ago', 'indigo'],
                                            ['warning', 'Attendance Alert', 'Batch DS-Oct23 below 75% threshold', '1 hr ago', 'amber'],
                                            ['assignment', 'Quiz Published', 'Mid-term quiz for Web Dev 101 live', '2 hr ago', 'violet'],
                                        ].map(([icon, title, desc, time, color], idx) => (
                                            <div key={idx} className="px-4 py-3 hover:bg-white/5 cursor-pointer transition-colors">
                                                <div className="flex gap-3 items-start">
                                                    <div className={`w-8 h-8 rounded-full bg-${color}-500/20 flex items-center justify-center shrink-0 mt-0.5`}>
                                                        <span className={`material-symbols-outlined text-${color}-400 text-sm`}>{icon}</span>
                                                    </div>
                                                    <div className="flex-1 min-w-0">
                                                        <p className="text-xs font-bold text-slate-200">{title}</p>
                                                        <p className="text-[11px] text-slate-500 mt-0.5 leading-snug">{desc}</p>
                                                    </div>
                                                    <span className="text-[10px] text-slate-600 shrink-0">{time}</span>
                                                </div>
                                            </div>
                                        ))}
                                    </div>
                                    <div className="px-4 py-3 border-t border-white/10 text-center">
                                        <a href="#" className="text-xs text-indigo-400 font-semibold hover:underline">View All Notifications</a>
                                    </div>
                                </div>
                            )}
                        </div>

                        {/* Profile */}
                        <div className="relative" ref={profileRef}>
                            <button
                                onClick={() => {
                                    setIsProfileOpen(!isProfileOpen);
                                    setIsNotifOpen(false);
                                }}
                                className="flex items-center gap-2 group"
                            >
                                <div className="w-8 h-8 rounded-full bg-gradient-to-tr from-indigo-500 to-cyan-400 p-[2px]">
                                    <div className="w-full h-full rounded-full border-2 border-[#0F0F1A] bg-indigo-600 flex items-center justify-center">
                                        <span className="material-symbols-outlined text-white text-sm">person</span>
                                    </div>
                                </div>
                                <span className="hidden lg:block text-sm font-semibold group-hover:text-indigo-400 transition-colors">{userName}</span>
                                <span className="material-symbols-outlined text-slate-500 text-sm hidden lg:block">expand_more</span>
                            </button>

                            {isProfileOpen && (
                                <div className="absolute top-12 right-0 w-52 bg-[#1A1A2E] border border-white/10 rounded-xl shadow-2xl z-50 overflow-hidden">
                                    <div className="px-4 py-3 border-b border-white/10">
                                        <p className="text-xs font-bold text-white">{userName}</p>
                                        <p className="text-[10px] text-indigo-400">{userRole}</p>
                                    </div>
                                    <Link href="#" className="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-400 hover:text-white hover:bg-white/5 transition-colors">
                                        <span className="material-symbols-outlined text-[16px]">manage_accounts</span>My Profile
                                    </Link>
                                    <Link href="/admin/settings" className="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-400 hover:text-white hover:bg-white/5 transition-colors">
                                        <span className="material-symbols-outlined text-[16px]">settings</span>Settings
                                    </Link>
                                    <Link href="#" className="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-400 hover:text-white hover:bg-white/5 transition-colors">
                                        <span className="material-symbols-outlined text-[16px]">help</span>Help Center
                                    </Link>
                                    <div className="border-t border-white/10">
                                        <button onClick={handleLogout} className="w-full flex items-center gap-3 px-4 py-2.5 text-sm text-red-400 hover:bg-red-500/10 transition-colors text-left">
                                            <span className="material-symbols-outlined text-[16px]">logout</span>Logout
                                        </button>
                                    </div>
                                </div>
                            )}
                        </div>
                    </div>
                </header>

                {/* Content */}
                <main className="flex-1 mt-16 p-4 lg:p-8 max-w-[1440px] mx-auto w-full">
                    {children}
                </main>
            </div>

            {/* Toasts */}
            <div id="toastContainer" className="fixed bottom-6 right-6 z-[100] space-y-3 pointer-events-none">
                {toasts.map(t => {
                    const colors = { success: 'bg-emerald-500', error: 'bg-red-500', warning: 'bg-amber-500', info: 'bg-indigo-500' };
                    const icons = { success: 'check_circle', error: 'cancel', warning: 'warning', info: 'info' };
                    return (
                        <div
                            key={t.id}
                            className={`toast flex items-center gap-3 px-4 py-3 rounded-xl ${colors[t.type]} text-white text-sm font-semibold shadow-xl pointer-events-auto max-w-sm`}
                        >
                            <span className="material-symbols-outlined text-lg">{icons[t.type]}</span>
                            <span>{t.msg}</span>
                        </div>
                    );
                })}
            </div>
        </div>
    );
}
