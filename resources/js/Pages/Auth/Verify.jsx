import React, { useState, useRef, useEffect } from 'react';
import { Head, Link, router, usePage } from '@inertiajs/react';

export default function Verify() {
    const { errors, flash } = usePage().props;
    const [otp, setOtp] = useState(['', '', '', '', '', '']);
    const [isSubmitting, setIsSubmitting] = useState(false);
    const inputRefs = useRef([]);

    useEffect(() => {
        inputRefs.current[0]?.focus();
    }, []);

    const handleChange = (idx, val) => {
        if (!/^\d?$/.test(val)) return;
        const next = [...otp];
        next[idx] = val;
        setOtp(next);
        if (val && idx < 5) inputRefs.current[idx + 1]?.focus();
    };

    const handleKeyDown = (idx, e) => {
        if (e.key === 'Backspace' && !otp[idx] && idx > 0) {
            inputRefs.current[idx - 1]?.focus();
        }
    };

    const handleSubmit = (e) => {
        e.preventDefault();
        const code = otp.join('');
        if (code.length < 6) return;
        setIsSubmitting(true);
        router.post('/verify', { otp: code }, { onFinish: () => setIsSubmitting(false) });
    };

    const handleResend = () => {
        router.post('/otp/send');
    };

    return (
        <>
            <Head title="2FA Verification | Creatix ERP" />
            <div className="bg-[#0F0F1A] text-slate-200 font-body antialiased min-h-screen flex flex-col overflow-hidden">
                {/* TopNavBar */}
                <header className="fixed top-0 left-0 w-full z-50 flex justify-between items-center px-6 py-4 bg-[#0F0F1A] border-b border-white/5 backdrop-blur-md">
                    <div className="text-2xl font-headline font-black text-white">Creatix ERP</div>
                    <div className="flex items-center gap-6">
                        <button className="text-slate-400 hover:text-indigo-300 transition-colors flex items-center gap-2">
                            <span className="material-symbols-outlined">help</span>
                            <span className="hidden md:inline text-sm">Contact Support</span>
                        </button>
                    </div>
                </header>

                {/* Background */}
                <div className="fixed inset-0 z-0 overflow-hidden pointer-events-none">
                    <div className="absolute inset-0" style={{ background: 'radial-gradient(at 0% 0%, rgba(99,102,241,0.15) 0px, transparent 50%), radial-gradient(at 100% 100%, rgba(139,92,246,0.15) 0px, transparent 50%)' }}></div>
                    <div className="absolute inset-0 opacity-20" style={{ backgroundImage: 'radial-gradient(circle at 2px 2px, rgba(255,255,255,0.05) 1px, transparent 0)', backgroundSize: '32px 32px' }}></div>
                </div>

                {/* Main Content */}
                <main className="flex-grow flex items-center justify-center relative z-10 px-4 pt-20 pb-20">
                    <div className="w-full max-w-md">
                        <div className="bg-[#1A1A2E]/70 backdrop-blur-xl border border-white/10 p-8 md:p-10 rounded-2xl shadow-2xl relative overflow-hidden">
                            <div className="absolute -top-24 -right-24 w-48 h-48 bg-violet-500/10 rounded-full blur-3xl"></div>

                            {/* Header */}
                            <div className="flex flex-col items-center text-center mb-10">
                                <div className="w-16 h-16 rounded-2xl bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center mb-6">
                                    <span className="material-symbols-outlined text-indigo-400 text-4xl" style={{ fontVariationSettings: "'FILL' 1" }}>shield_person</span>
                                </div>
                                <h1 className="font-headline text-2xl md:text-3xl font-bold tracking-tight text-white mb-3">Two-Factor Authentication</h1>
                                <p className="text-slate-400 text-sm leading-relaxed max-w-xs">Enter the 6-digit code from your authenticator app to secure your account.</p>
                            </div>

                            {/* Errors */}
                            {errors?.otp && (
                                <div className="mb-6 p-3 rounded-lg bg-red-500/20 border border-red-500/30 text-red-300 text-sm flex items-center gap-2">
                                    <span className="material-symbols-outlined text-[16px]">error</span>
                                    {errors.otp}
                                </div>
                            )}
                            {flash?.success && (
                                <div className="mb-6 p-3 rounded-lg bg-green-500/20 border border-green-500/30 text-green-300 text-sm flex items-center gap-2">
                                    <span className="material-symbols-outlined text-[18px]">check_circle</span>
                                    {flash.success}
                                </div>
                            )}

                            {/* OTP Form */}
                            <form onSubmit={handleSubmit} className="space-y-8">
                                <div className="flex justify-between gap-2 md:gap-3">
                                    {otp.map((digit, idx) => (
                                        <input
                                            key={idx}
                                            ref={el => inputRefs.current[idx] = el}
                                            type="text"
                                            inputMode="numeric"
                                            maxLength={1}
                                            value={digit}
                                            onChange={e => handleChange(idx, e.target.value)}
                                            onKeyDown={e => handleKeyDown(idx, e)}
                                            className="w-12 h-14 md:w-14 md:h-16 text-center text-2xl font-bold bg-[#16213E] border border-white/10 rounded-xl text-white transition-all focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500"
                                        />
                                    ))}
                                </div>
                                <button
                                    type="submit"
                                    disabled={isSubmitting || otp.join('').length < 6}
                                    className="w-full py-4 px-6 bg-indigo-500 hover:bg-indigo-400 text-white font-bold rounded-xl transition-all shadow-lg shadow-indigo-500/25 flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed"
                                >
                                    {isSubmitting ? (
                                        <><span className="material-symbols-outlined animate-spin">progress_activity</span> Verifying...</>
                                    ) : (
                                        <>Verify Identity <span className="material-symbols-outlined">arrow_forward</span></>
                                    )}
                                </button>
                            </form>

                            {/* Secondary Actions */}
                            <div className="mt-8 space-y-4 text-center">
                                <div className="flex items-center justify-center gap-4 text-sm">
                                    <button onClick={handleResend} className="text-indigo-400 hover:text-indigo-300 font-medium transition-colors">Resend code</button>
                                    <span className="w-1 h-1 rounded-full bg-white/20"></span>
                                    <button className="text-indigo-400 hover:text-indigo-300 font-medium transition-colors">Try another method</button>
                                </div>
                                <Link href="/login" className="inline-flex items-center gap-2 text-slate-500 hover:text-white transition-colors text-sm pt-4 border-t border-white/5 w-full justify-center">
                                    <span className="material-symbols-outlined text-lg">arrow_back</span>
                                    Back to login
                                </Link>
                            </div>
                        </div>
                    </div>
                </main>

                {/* Footer */}
                <footer className="fixed bottom-0 left-0 w-full flex flex-col md:flex-row justify-between items-center px-8 py-4 bg-[#0F0F1A] border-t border-white/5 z-50">
                    <p className="text-xs text-slate-500">© 2024 Creatix ERP. All rights reserved.</p>
                    <div className="flex gap-4 mt-2 md:mt-0">
                        {['Privacy Policy', 'Terms of Service', 'Security', 'Status'].map(item => (
                            <a key={item} href="#" className="text-xs text-slate-500 hover:text-indigo-400 transition-colors">{item}</a>
                        ))}
                    </div>
                </footer>
            </div>
        </>
    );
}
