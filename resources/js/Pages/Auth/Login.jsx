import React, { useState, useEffect } from 'react';
import { router, usePage } from '@inertiajs/react';
import { Head } from '@inertiajs/react';

const roles = [
    { key: 'admin',        label: 'Admin',  icon: 'shield',           email: 'admin@creatix.edu',        password: 'Admin@123' },
    { key: 'staff',        label: 'Staff',  icon: 'build',            email: 'staff@creatix.edu',        password: 'Staff@123' },
    { key: 'teacher',      label: 'Tchr',   icon: 'transition_chop',  email: 'teacher@creatix.edu',      password: 'Teacher@123' },
    { key: 'student',      label: 'Stdt',   icon: 'menu_book',        email: 'student@creatix.edu',      password: 'Student@123' },
    { key: 'receptionist', label: 'HR',     icon: 'business_center',  email: 'receptionist@creatix.edu', password: 'Recept@123' },
    { key: 'sales',        label: 'Sales',  icon: 'point_of_sale',    email: 'sales@creatix.edu',        password: 'Sales@123' },
];

export default function Login({ selectedRole = 'admin' }) {
    const { errors, flash } = usePage().props;
    const [activeRole, setActiveRole] = useState(selectedRole);
    const [email, setEmail]       = useState('admin@creatix.edu');
    const [password, setPassword] = useState('Admin@123');
    const [remember, setRemember] = useState(false);
    const [showPassword, setShowPassword] = useState(false);
    const [isSubmitting, setIsSubmitting] = useState(false);

    useEffect(() => {
        const found = roles.find(r => r.key === activeRole);
        if (found) { setEmail(found.email); setPassword(found.password); }
    }, [activeRole]);

    const handleSubmit = (e) => {
        e.preventDefault();
        setIsSubmitting(true);
        router.post('/login', { email, password, role: activeRole, remember }, {
            onFinish: () => setIsSubmitting(false),
        });
    };

    const allErrors = [];
    if (errors?.email) allErrors.push(errors.email);
    if (errors?.password) allErrors.push(errors.password);
    if (errors?.role) allErrors.push(errors.role);

    return (
        <>
            <Head title="Creatix ERP - Unified Login" />
            <div className="bg-[#0F0F1A] text-white font-body min-h-screen flex antialiased">
                {/* LEFT PANEL */}
                <div className="hidden lg:flex lg:w-3/5 relative bg-[#0F0F1A] overflow-hidden flex-col justify-between p-12">
                    {/* Background overlay */}
                    <div className="absolute inset-0 z-0">
                        <div className="w-full h-full" style={{
                            background: 'radial-gradient(ellipse at 20% 50%, rgba(99,102,241,0.15) 0%, transparent 60%), radial-gradient(ellipse at 80% 20%, rgba(139,92,246,0.12) 0%, transparent 60%), radial-gradient(ellipse at 60% 80%, rgba(6,182,212,0.08) 0%, transparent 60%)'
                        }}></div>
                        <div className="absolute inset-0 opacity-5" style={{ backgroundImage: 'radial-gradient(circle, #6366f1 1px, transparent 1px)', backgroundSize: '40px 40px' }}></div>
                    </div>

                    {/* Header Content */}
                    <div className="relative z-10 space-y-4">
                        <div className="flex items-center space-x-3">
                            <span className="material-symbols-outlined text-indigo-400 text-4xl" style={{ fontVariationSettings: "'FILL' 1" }}>dashboard</span>
                            <span className="font-headline font-bold text-3xl tracking-tight text-white">Creatix ERP</span>
                        </div>
                        <h1 className="font-headline text-5xl font-bold leading-tight mt-12 max-w-lg">
                            One Login.<br />
                            <span className="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-violet-400">Your World.</span>
                        </h1>
                        <p className="text-slate-400 text-lg max-w-md">
                            Unified enterprise education platform. Access your personalized dashboard instantly with intelligent role-based routing.
                        </p>
                    </div>

                    {/* Role Highlights Floating Cards */}
                    <div className="relative z-10 mt-auto grid grid-cols-2 gap-4 max-w-2xl opacity-90">
                        <div className="bg-[#1A1A2E]/60 backdrop-blur-md border border-white/10 rounded-xl p-4 flex items-center space-x-4 transform -rotate-1 hover:rotate-0 transition-transform">
                            <div className="w-10 h-10 rounded-lg bg-violet-500/20 text-violet-400 flex items-center justify-center">
                                <span className="material-symbols-outlined">shield</span>
                            </div>
                            <div>
                                <h3 className="font-headline font-semibold text-sm">Super Admin</h3>
                                <p className="text-xs text-slate-400">System control</p>
                            </div>
                        </div>
                        <div className="bg-[#1A1A2E]/60 backdrop-blur-md border border-white/10 rounded-xl p-4 flex items-center space-x-4 transform rotate-1 hover:rotate-0 transition-transform translate-y-4">
                            <div className="w-10 h-10 rounded-lg bg-cyan-500/20 text-cyan-400 flex items-center justify-center">
                                <span className="material-symbols-outlined">school</span>
                            </div>
                            <div>
                                <h3 className="font-headline font-semibold text-sm">Teacher</h3>
                                <p className="text-xs text-slate-400">Academic portal</p>
                            </div>
                        </div>
                    </div>

                    {/* Footer info */}
                    <div className="relative z-10 mt-12 flex items-center space-x-2 text-xs text-slate-500 font-label">
                        <span className="material-symbols-outlined text-[16px]">lock</span>
                        <span>SSL Secured Connection • Enterprise Grade Encryption</span>
                    </div>
                </div>

                {/* RIGHT PANEL: Login Form */}
                <div className="w-full lg:w-2/5 flex items-center justify-center p-6 sm:p-12 bg-[#1A1A2E] relative">
                    {/* Mobile background */}
                    <div className="lg:hidden absolute inset-0 z-0 opacity-10" style={{
                        background: 'radial-gradient(ellipse at center, rgba(99,102,241,0.3) 0%, transparent 70%)'
                    }}></div>

                    <div className="w-full max-w-md relative z-10">
                        {/* Mobile Logo */}
                        <div className="flex lg:hidden items-center justify-center space-x-3 mb-8">
                            <span className="material-symbols-outlined text-indigo-400 text-3xl" style={{ fontVariationSettings: "'FILL' 1" }}>dashboard</span>
                            <span className="font-headline font-bold text-2xl tracking-tight text-white">Creatix ERP</span>
                        </div>

                        {/* Login Card */}
                        <div className="bg-[#16213E]/80 backdrop-blur-xl border border-white/10 rounded-2xl p-8 shadow-2xl">
                            <div className="text-center mb-8">
                                <h2 className="font-headline text-2xl font-bold mb-2">Sign In</h2>
                                <p className="text-slate-400 text-sm">Select your role to access your dashboard</p>
                            </div>

                            {/* Role Selector */}
                            <div className="mb-8">
                                <div className="grid grid-cols-3 sm:grid-cols-6 gap-2 bg-[#0F0F1A]/50 p-1.5 rounded-lg border border-white/5">
                                    {roles.map(role => (
                                        <button
                                            key={role.key}
                                            type="button"
                                            onClick={() => setActiveRole(role.key)}
                                            className={`flex flex-col items-center justify-center py-2 rounded transition-colors group ${
                                                activeRole === role.key
                                                    ? 'bg-indigo-500/20 text-indigo-400 border border-indigo-500/30'
                                                    : 'text-slate-400 hover:text-white hover:bg-white/5'
                                            }`}
                                        >
                                            <span className="material-symbols-outlined text-lg mb-1 group-hover:scale-110 transition-transform">{role.icon}</span>
                                            <span className="text-[10px] uppercase font-semibold font-label tracking-wider">{role.label}</span>
                                        </button>
                                    ))}
                                </div>
                            </div>

                            {/* Error / Success Alerts */}
                            {allErrors.length > 0 && (
                                <div className="mb-4 p-3 rounded-lg bg-red-500/20 border border-red-500/30 text-red-300 text-sm">
                                    <ul className="space-y-1">
                                        {allErrors.map((err, i) => (
                                            <li key={i} className="flex items-center gap-2">
                                                <span className="material-symbols-outlined text-[16px]">error</span>
                                                {err}
                                            </li>
                                        ))}
                                    </ul>
                                </div>
                            )}
                            {flash?.success && (
                                <div className="mb-4 p-3 rounded-lg bg-green-500/20 border border-green-500/30 text-green-300 text-sm flex items-center gap-2">
                                    <span className="material-symbols-outlined text-[18px]">check_circle</span>
                                    {flash.success}
                                </div>
                            )}

                            {/* Form */}
                            <form onSubmit={handleSubmit} className="space-y-5">
                                <div>
                                    <label className="block text-xs font-semibold uppercase tracking-wider text-slate-300 font-label mb-2">
                                        Email or Username
                                    </label>
                                    <div className="relative">
                                        <span className="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-500 pointer-events-none">
                                            <span className="material-symbols-outlined text-[20px]">person</span>
                                        </span>
                                        <input
                                            type="email"
                                            value={email}
                                            onChange={e => setEmail(e.target.value)}
                                            className="w-full bg-[#0F0F1A]/80 border border-white/10 rounded-lg pl-10 pr-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-shadow placeholder-slate-600 text-white outline-none"
                                            placeholder="admin@creatix.edu"
                                            required
                                        />
                                    </div>
                                </div>

                                <div>
                                    <label className="block text-xs font-semibold uppercase tracking-wider text-slate-300 font-label mb-2">
                                        Password
                                    </label>
                                    <div className="relative">
                                        <span className="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-500 pointer-events-none">
                                            <span className="material-symbols-outlined text-[20px]">key</span>
                                        </span>
                                        <input
                                            type={showPassword ? 'text' : 'password'}
                                            value={password}
                                            onChange={e => setPassword(e.target.value)}
                                            className="w-full bg-[#0F0F1A]/80 border border-white/10 rounded-lg pl-10 pr-10 py-3 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-shadow placeholder-slate-600 text-white outline-none"
                                            placeholder="••••••••"
                                            required
                                        />
                                        <button type="button" onClick={() => setShowPassword(!showPassword)} className="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-500 hover:text-white">
                                            <span className="material-symbols-outlined text-[20px]">{showPassword ? 'visibility_off' : 'visibility'}</span>
                                        </button>
                                    </div>
                                </div>

                                <div className="flex items-center justify-between mt-2">
                                    <label className="flex items-center space-x-2 cursor-pointer">
                                        <input
                                            type="checkbox"
                                            checked={remember}
                                            onChange={e => setRemember(e.target.checked)}
                                            className="rounded border-white/20 bg-[#0F0F1A] text-indigo-500"
                                        />
                                        <span className="text-sm text-slate-300">Remember me</span>
                                    </label>
                                    <a href="#" className="text-sm text-indigo-400 hover:text-indigo-300 transition-colors">Forgot Password?</a>
                                </div>

                                <button
                                    type="submit"
                                    disabled={isSubmitting}
                                    className="w-full py-3 px-4 bg-gradient-to-r from-indigo-500 to-violet-500 text-white font-headline font-bold rounded-lg hover:opacity-90 transition-all shadow-lg shadow-indigo-500/25 flex items-center justify-center space-x-2 disabled:opacity-60 disabled:cursor-not-allowed"
                                >
                                    {isSubmitting ? (
                                        <>
                                            <svg className="animate-spin h-4 w-4 mr-2" viewBox="0 0 24 24" fill="none">
                                                <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4"></circle>
                                                <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                            </svg>
                                            Signing in...
                                        </>
                                    ) : (
                                        <>
                                            <span>Sign In to Dashboard</span>
                                            <span className="material-symbols-outlined text-lg">arrow_forward</span>
                                        </>
                                    )}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </>
    );
}
