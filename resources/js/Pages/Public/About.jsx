import React from 'react';
import { Head, Link } from '@inertiajs/react';
import PublicLayout from '@/Layouts/PublicLayout';
import { 
    GraduationCap, 
    Award, 
    Users, 
    ShieldCheck, 
    Building2, 
    Sparkles, 
    CheckCircle2, 
    TrendingUp, 
    Globe, 
    PhoneCall, 
    ArrowRight 
} from 'lucide-react';

export default function About({ branches = [] }) {
    return (
        <PublicLayout>
            <Head title="About Us | Creatix Institute Jaipur" />

            {/* Hero Section */}
            <section className="relative py-20 bg-[#FFF5F5] dark:bg-[#0B0E14] border-b border-red-500/15 overflow-hidden">
                <div className="absolute top-0 right-1/4 w-96 h-96 bg-red-600/10 rounded-full blur-3xl pointer-events-none"></div>

                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                    <div className="max-w-3xl space-y-4">
                        <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold text-[#DE2027] bg-red-600/15 border border-red-500/25">
                            <Sparkles className="w-3.5 h-3.5 text-[#FACC15]" /> Shaping the Future of Tech Education
                        </span>
                        <h1 className="font-headline font-black text-4xl sm:text-5xl text-slate-900 dark:text-white tracking-tight leading-tight">
                            Pioneering Practical Industry Excellence in Jaipur
                        </h1>
                        <p className="text-base text-slate-600 dark:text-slate-300 leading-relaxed">
                            Creatix Institute was established with a singular mission: to empower students and professionals with high-demand digital skills in Digital Marketing, Video Editing, Software Development, Graphic Design, and AI.
                        </p>
                    </div>
                </div>
            </section>

            {/* Core Values Grid */}
            <section className="py-16 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
                <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div className="rounded-2xl p-8 border border-red-500/15 dark:border-white/10 bg-white dark:bg-[#141824] space-y-4 shadow-sm">
                        <div className="w-12 h-12 rounded-xl bg-red-600/10 border border-red-500/30 flex items-center justify-center text-[#DE2027]">
                            <GraduationCap className="w-6 h-6" />
                        </div>
                        <h3 className="font-headline font-bold text-xl text-slate-900 dark:text-white">Practical Live Projects</h3>
                        <p className="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                            Our curriculum emphasizes 80% practical hands-on work with live client campaigns, digital ad accounts, and real editing timelines.
                        </p>
                    </div>

                    <div className="rounded-2xl p-8 border border-red-500/15 dark:border-white/10 bg-white dark:bg-[#141824] space-y-4 shadow-sm">
                        <div className="w-12 h-12 rounded-xl bg-[#FACC15]/20 border border-[#FACC15]/40 flex items-center justify-center text-[#F59E0B] dark:text-[#FACC15]">
                            <Users className="w-6 h-6" />
                        </div>
                        <h3 className="font-headline font-bold text-xl text-slate-900 dark:text-white">1:1 Expert Mentorship</h3>
                        <p className="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                            Every student gets individualized guidance from certified digital practitioners with weekly feedback and portfolio development sessions.
                        </p>
                    </div>

                    <div className="rounded-2xl p-8 border border-red-500/15 dark:border-white/10 bg-white dark:bg-[#141824] space-y-4 shadow-sm">
                        <div className="w-12 h-12 rounded-xl bg-red-600/10 border border-red-500/30 flex items-center justify-center text-[#DE2027]">
                            <Award className="w-6 h-6" />
                        </div>
                        <h3 className="font-headline font-bold text-xl text-slate-900 dark:text-white">100% Placement Assurance</h3>
                        <p className="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                            With 200+ hiring partner tie-ups in Rajasthan and across India, we arrange mock interviews, resume enhancements, and direct recruiter referrals.
                        </p>
                    </div>
                </div>
            </section>

            {/* Campus & Infrastructure */}
            <section className="py-16 bg-[#FFF5F5] dark:bg-[#07090F] border-t border-red-500/15">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div className="text-center max-w-2xl mx-auto space-y-3 mb-12">
                        <span className="text-xs font-extrabold text-[#DE2027] uppercase tracking-wider">Physical Campuses</span>
                        <h2 className="font-headline font-black text-3xl text-slate-900 dark:text-white">Modern Jaipur Tech Campuses</h2>
                    </div>

                    <div className="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div className="rounded-2xl overflow-hidden border border-red-500/15 dark:border-white/10 bg-white dark:bg-[#141824] group shadow-sm">
                            <img 
                                src="https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=800&auto=format&fit=crop" 
                                alt="Mansarovar Campus" 
                                className="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-500"
                            />
                            <div className="p-6 space-y-2">
                                <h3 className="font-headline font-bold text-xl text-slate-900 dark:text-white">Mansarovar Campus (Jaipur)</h3>
                                <p className="text-xs text-slate-500">Madhyam Marg, Mansarovar, Jaipur, Rajasthan 302020</p>
                                <p className="text-xs text-slate-600 dark:text-slate-300 pt-2">Equipped with high-performance editing suites, digital marketing conference rooms, and high-speed Wi-Fi.</p>
                            </div>
                        </div>

                        <div className="rounded-2xl overflow-hidden border border-red-500/15 dark:border-white/10 bg-white dark:bg-[#141824] group shadow-sm">
                            <img 
                                src="https://images.unsplash.com/photo-1497215728101-856f4ea42174?q=80&w=800&auto=format&fit=crop" 
                                alt="Pratap Nagar Campus" 
                                className="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-500"
                            />
                            <div className="p-6 space-y-2">
                                <h3 className="font-headline font-bold text-xl text-slate-900 dark:text-white">Pratap Nagar Campus (Jaipur)</h3>
                                <p className="text-xs text-slate-500">Near Haldi Ghati Gate, Pratap Nagar, Jaipur, Rajasthan 302033</p>
                                <p className="text-xs text-slate-600 dark:text-slate-300 pt-2">Dedicated software coding labs, graphic design stations, and mentor guidance pods.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

        </PublicLayout>
    );
}
