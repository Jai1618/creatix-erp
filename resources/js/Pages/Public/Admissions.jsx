import React from 'react';
import { Head, Link } from '@inertiajs/react';
import PublicLayout from '@/Layouts/PublicLayout';
import { 
    Sparkles, 
    CheckCircle2, 
    Calendar, 
    Award, 
    ArrowRight, 
    ShieldCheck, 
    HelpCircle,
    FileText,
    Percent,
    CreditCard
} from 'lucide-react';

export default function Admissions({ courses = [] }) {
    const steps = [
        {
            step: '01',
            title: 'Program & Specialization Selection',
            desc: 'Choose your desired track from Digital Marketing, Video Editing, Software Development, Graphic Design, or AI.'
        },
        {
            step: '02',
            title: 'Book a Free 1:1 Demo & Counseling Session',
            desc: 'Visit our Mansarovar or Pratap Nagar campus or connect online to experience live classroom coaching.'
        },
        {
            step: '03',
            title: 'Scholarship & Batch Timing Finalization',
            desc: 'Avail up to 40% merit scholarship and choose between flexible Morning, Evening, or Weekend cohorts.'
        },
        {
            step: '04',
            title: 'Seat Confirmation & LMS Lab Access',
            desc: 'Complete provisional admission with easy 0% No-Cost EMI and receive immediate workstation access.'
        }
    ];

    return (
        <PublicLayout>
            <Head title="Admissions & Scholarships 2026 | Creatix Institute Jaipur" />

            {/* Header */}
            <section className="relative py-20 bg-[#FFF5F5] dark:bg-[#0B0E14] border-b border-red-500/15 overflow-hidden">
                <div className="absolute top-0 right-1/4 w-96 h-96 bg-red-600/10 rounded-full blur-3xl pointer-events-none"></div>

                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                    <div className="max-w-3xl space-y-4">
                        <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold text-[#DE2027] bg-red-600/15 border border-red-500/25">
                            <Sparkles className="w-3.5 h-3.5 text-[#FACC15]" /> Admissions Open 2026
                        </span>
                        <h1 className="font-headline font-black text-4xl sm:text-5xl text-slate-900 dark:text-white tracking-tight leading-tight">
                            Admission Process & Scholarships
                        </h1>
                        <p className="text-base text-slate-600 dark:text-slate-300 leading-relaxed">
                            Join Jaipur's premier digital training academy. Transparent admissions, merit-based scholarship waivers up to 40%, and flexible 0% No-Cost EMI payment plans.
                        </p>
                    </div>
                </div>
            </section>

            {/* Admission Steps */}
            <section className="py-16 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
                <div className="text-center max-w-2xl mx-auto space-y-3 mb-16">
                    <span className="text-xs font-extrabold text-[#DE2027] uppercase tracking-wider">Step-by-Step Procedure</span>
                    <h2 className="font-headline font-black text-3xl text-slate-900 dark:text-white">How to Get Admitted to Creatix</h2>
                </div>

                <div className="grid grid-cols-1 md:grid-cols-4 gap-6">
                    {steps.map((s, i) => (
                        <div key={i} className="rounded-2xl p-6 border border-red-500/15 dark:border-white/10 bg-white dark:bg-[#141824] space-y-4 relative shadow-sm">
                            <span className="font-headline font-black text-4xl text-[#DE2027] opacity-30">{s.step}</span>
                            <h3 className="font-headline font-bold text-lg text-slate-900 dark:text-white">{s.title}</h3>
                            <p className="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">{s.desc}</p>
                        </div>
                    ))}
                </div>
            </section>

            {/* Scholarship & EMI Benefits */}
            <section className="py-16 bg-[#FFF5F5] dark:bg-[#07090F] border-t border-red-500/15">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div className="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div className="rounded-3xl p-8 border border-red-500/15 dark:border-white/10 bg-white dark:bg-[#141824] space-y-6 shadow-sm">
                            <div className="w-12 h-12 rounded-xl bg-red-600/10 border border-red-500/30 flex items-center justify-center text-[#DE2027]">
                                <Percent className="w-6 h-6" />
                            </div>
                            <h3 className="font-headline font-bold text-2xl text-slate-900 dark:text-white">Merit Scholarship Program</h3>
                            <p className="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                                Meritorious students, women candidates, and early applicants are eligible for up to 40% tuition fee waiver based on academic performance and aptitude evaluation.
                            </p>
                            <ul className="space-y-2 text-xs text-slate-700 dark:text-slate-300">
                                <li className="flex items-center gap-2"><CheckCircle2 className="w-4 h-4 text-emerald-500" /> Academic Distinction: Up to 40% Tuition Fee Waiver</li>
                                <li className="flex items-center gap-2"><CheckCircle2 className="w-4 h-4 text-emerald-500" /> Early Bird Registration: Flat 20% Fee Waiver</li>
                                <li className="flex items-center gap-2"><CheckCircle2 className="w-4 h-4 text-emerald-500" /> Women in Tech Special Grant: Flat 15% Waiver</li>
                            </ul>
                        </div>

                        <div className="rounded-3xl p-8 border border-red-500/15 dark:border-white/10 bg-white dark:bg-[#141824] space-y-6 shadow-sm">
                            <div className="w-12 h-12 rounded-xl bg-[#FACC15]/20 border border-[#FACC15]/40 flex items-center justify-center text-[#F59E0B] dark:text-[#FACC15]">
                                <CreditCard className="w-6 h-6" />
                            </div>
                            <h3 className="font-headline font-bold text-2xl text-slate-900 dark:text-white">0% No-Cost EMI & Easy Installments</h3>
                            <p className="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                                We believe quality education should be accessible. Take advantage of flexible 3, 6, or 9-month zero-interest monthly installment plans.
                            </p>
                            <ul className="space-y-2 text-xs text-slate-700 dark:text-slate-300">
                                <li className="flex items-center gap-2"><CheckCircle2 className="w-4 h-4 text-emerald-500" /> Monthly installments with 0% interest</li>
                                <li className="flex items-center gap-2"><CheckCircle2 className="w-4 h-4 text-emerald-500" /> Instant approvals with minimal documentation</li>
                                <li className="flex items-center gap-2"><CheckCircle2 className="w-4 h-4 text-emerald-500" /> Zero processing fee or hidden charges</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>

        </PublicLayout>
    );
}
