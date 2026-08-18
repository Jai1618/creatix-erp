import React, { useState, useEffect, useRef } from 'react';
import { Link, usePage, router } from '@inertiajs/react';

export default function SalesLayout({ children, activePage = 'dashboard', pageTitle = 'Dashboard' }) {
    const { auth, flash } = usePage().props;
    const user = auth?.user;
    const userName = user?.name || 'Sales Executive';

    const [isSidebarOpen, setIsSidebarOpen] = useState(false);
    const [toasts, setToasts] = useState([]);
    const [isProfileOpen, setIsProfileOpen] = useState(false);
    const profileRef = useRef(null);

    const leadsActive = ['leads', 'leads-new', 'leads-status', 'leads-notes', 'leads-followup'].includes(activePage);
    const admissionActive = ['admission', 'admission-reg', 'admission-docs', 'admission-fees', 'admission-discount', 'admission-receipt'].includes(activePage);
    const studentsActive = ['students', 'students-profile', 'students-courses', 'students-fees'].includes(activePage);
    const reportsActive = ['reports', 'reports-leads', 'reports-admission', 'reports-sales'].includes(activePage);

    const [openSubmenus, setOpenSubmenus] = useState({
        leads: leadsActive,
        admission: admissionActive,
        students: studentsActive,
        reports: reportsActive,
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

    const NavItem = ({ href, icon, label, active }) => (
        <Link href={href} className={`flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all text-sm font-semibold ${active ? 'bg-indigo-500/10 text-indigo-400 border-r-[3px] border-indigo-400' : 'text-slate-400 hover:text-white hover:bg-white/5'}`}>
            <span className="material-symbols-outlined text-[20px] shrink-0">{icon}</span>
            {label}
        </Link>
    );

    const SubItem = ({ href, label, active, color = 'violet' }) => {
        const colorMap = { violet: 'text-violet-400 bg-violet-500/10', cyan: 'text-cyan-400 bg-cyan-500/10', emerald: 'text-emerald-400 bg-emerald-500/10', orange: 'text-orange-400 bg-orange-500/10' };
        return (
            <Link href={href} className={`flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition-all ${active ? colorMap[color] : 'text-slate-500 hover:text-white hover:bg-white/5'}`}>
                <span className="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>
                {label}
            </Link>
        );
    };

    const SectionBtn = ({ menuKey, icon, label, isOpen, color = 'indigo' }) => {
        const activeColors = { violet: 'bg-violet-500/10 text-violet-400', cyan: 'bg-cyan-500/10 text-cyan-400', emerald: 'bg-emerald-500/10 text-emerald-400', orange: 'bg-orange-500/10 text-orange-400' };
        return (
            <button onClick={() => toggleSubmenu(menuKey)} className={`w-full flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all text-sm font-semibold ${isOpen ? activeColors[color] : 'text-slate-400 hover:text-white hover:bg-white/5'}`}>
                <span className="material-symbols-outlined text-[20px] shrink-0">{icon}</span>
                <span className="flex-1 text-left">{label}</span>
                <span className={`material-symbols-outlined text-sm transition-transform duration-200 ${isOpen ? 'rotate-180' : ''}`}>expand_more</span>
            </button>
        );
    };

    return (
        <div className="min-h-screen bg-[#0F0F1A] text-slate-200 font-body antialiased flex">
            {/* Sidebar */}
            <aside className={`fixed left-0 top-0 h-full w-64 bg-[#16213E] border-r border-white/10 flex flex-col pt-4 pb-6 z-50 overflow-y-auto transition-transform duration-300 ${isSidebarOpen ? 'translate-x-0' : '-translate-x-full'} lg:translate-x-0`}>
                {/* Brand */}
                <div className="px-5 mb-6 flex items-center gap-3">
                    <div className="w-10 h-10 bg-gradient-to-br from-indigo-500 to-violet-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-500/20 shrink-0">
                        <span className="material-symbols-outlined text-white text-xl">school</span>
                    </div>
                    <div>
                        <h1 className="font-headline font-extrabold text-base text-indigo-400 tracking-tight leading-tight">Creatix ERP</h1>
                        <p className="text-[10px] uppercase tracking-widest text-slate-500 font-bold">Sales Console</p>
                    </div>
                    <button className="ml-auto lg:hidden text-slate-400 hover:text-white" onClick={() => setIsSidebarOpen(false)}>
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
                        <span className="text-[10px] text-indigo-400 font-semibold">Sales Team</span>
                    </div>
                    <span className="flex h-2 w-2 relative shrink-0">
                        <span className="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span className="relative inline-flex rounded-full h-2 w-2 bg-emerald-400"></span>
                    </span>
                </div>

                {/* Navigation */}
                <nav className="flex-1 px-2 space-y-0.5">
                    <NavItem href="/sales" icon="dashboard" label="Dashboard" active={isActive('dashboard')} />

                    {/* Lead Management */}
                    <SectionBtn menuKey="leads" icon="hub" label="Lead Management" isOpen={openSubmenus.leads} color="violet" />
                    {openSubmenus.leads && (
                        <div className="pl-8 mt-0.5 space-y-0.5">
                            <SubItem href="/sales/leads" label="All Leads" active={isActive('leads')} color="violet" />
                            <SubItem href="/sales/leads/new" label="New Lead" active={isActive('leads-new')} color="violet" />
                            <SubItem href="/sales/leads/status" label="Lead Status" active={isActive('leads-status')} color="violet" />
                            <SubItem href="/sales/leads/notes" label="Call Notes" active={isActive('leads-notes')} color="violet" />
                            <SubItem href="/sales/leads/followup" label="Next Follow-up" active={isActive('leads-followup')} color="violet" />
                        </div>
                    )}

                    {/* Admissions */}
                    <SectionBtn menuKey="admission" icon="person_add" label="Admissions" isOpen={openSubmenus.admission} color="cyan" />
                    {openSubmenus.admission && (
                        <div className="pl-8 mt-0.5 space-y-0.5">
                            <SubItem href="/sales/admission" label="Overview" active={isActive('admission')} color="cyan" />
                            <SubItem href="/sales/admission/register" label="Student Registration" active={isActive('admission-reg')} color="cyan" />
                            <SubItem href="/sales/admission/documents" label="Document Upload" active={isActive('admission-docs')} color="cyan" />
                            <SubItem href="/sales/admission/fees" label="Fee Entry" active={isActive('admission-fees')} color="cyan" />
                            <SubItem href="/sales/admission/discount" label="Discount / Scholarship" active={isActive('admission-discount')} color="cyan" />
                            <SubItem href="/sales/admission/receipt" label="Receipt Generation" active={isActive('admission-receipt')} color="cyan" />
                        </div>
                    )}

                    {/* Student Mgmt */}
                    <SectionBtn menuKey="students" icon="group" label="Student Mgmt" isOpen={openSubmenus.students} color="emerald" />
                    {openSubmenus.students && (
                        <div className="pl-8 mt-0.5 space-y-0.5">
                            <SubItem href="/sales/students" label="All Students" active={isActive('students')} color="emerald" />
                            <SubItem href="/sales/students/profile" label="Student Profile" active={isActive('students-profile')} color="emerald" />
                            <SubItem href="/sales/students/courses" label="Course Allocation" active={isActive('students-courses')} color="emerald" />
                            <SubItem href="/sales/students/fee-status" label="Fee Status" active={isActive('students-fees')} color="emerald" />
                        </div>
                    )}

                    {/* Reports */}
                    <SectionBtn menuKey="reports" icon="analytics" label="Reports" isOpen={openSubmenus.reports} color="orange" />
                    {openSubmenus.reports && (
                        <div className="pl-8 mt-0.5 space-y-0.5">
                            <SubItem href="/sales/reports" label="Overview" active={isActive('reports')} color="orange" />
                            <SubItem href="/sales/reports/leads" label="Lead Conversion Report" active={isActive('reports-leads')} color="orange" />
                            <SubItem href="/sales/reports/admission" label="Admission Report" active={isActive('reports-admission')} color="orange" />
                            <SubItem href="/sales/reports/sales" label="Sales Performance" active={isActive('reports-sales')} color="orange" />
                        </div>
                    )}
                </nav>

                {/* Footer */}
                <div className="px-2 pt-3 mt-3 border-t border-white/5 space-y-0.5">
                    <a href="#" className="flex items-center gap-3 px-3 py-2 rounded-lg text-slate-500 hover:text-white hover:bg-white/5 text-sm transition-all">
                        <span className="material-symbols-outlined text-[18px]">help</span>
                        <span className="font-medium">Help Center</span>
                    </a>
                    <button onClick={() => router.post('/logout')} className="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-red-400 hover:bg-red-500/10 text-sm transition-all">
                        <span className="material-symbols-outlined text-[18px]">logout</span>
                        <span className="font-medium">Logout</span>
                    </button>
                </div>
            </aside>

            {/* Mobile overlay */}
            {isSidebarOpen && (
                <div className="fixed inset-0 z-40 bg-black/60 backdrop-blur-sm lg:hidden" onClick={() => setIsSidebarOpen(false)} />
            )}

            {/* Main Content */}
            <div className="flex-1 lg:ml-64 flex flex-col min-h-screen">
                {/* Topbar */}
                <header className="sticky top-0 z-30 h-16 bg-[#16213E]/80 backdrop-blur-md border-b border-white/10 flex items-center justify-between px-6">
                    <div className="flex items-center gap-4">
                        <button className="lg:hidden text-slate-400 hover:text-white" onClick={() => setIsSidebarOpen(!isSidebarOpen)}>
                            <span className="material-symbols-outlined">menu</span>
                        </button>
                        <div>
                            <h1 className="font-headline font-bold text-white text-base">{pageTitle}</h1>
                            <p className="text-slate-500 text-xs">Sales Console</p>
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
                                        <p className="text-slate-500 text-xs">Sales</p>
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

                <main className="flex-1 p-6 lg:p-8">
                    {children}
                </main>
            </div>

            {/* Toasts */}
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
