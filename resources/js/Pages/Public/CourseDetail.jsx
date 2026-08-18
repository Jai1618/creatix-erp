import React, { useState } from 'react';
import { Head, Link } from '@inertiajs/react';
import PublicLayout from '@/Layouts/PublicLayout';
import { 
    Clock, 
    Star, 
    Calendar, 
    CheckCircle2, 
    Sparkles, 
    ShieldCheck, 
    Download, 
    Play, 
    BookOpen, 
    Award, 
    Users, 
    ChevronDown, 
    ArrowRight, 
    Layers, 
    Cpu, 
    Flame, 
    HelpCircle,
    PhoneCall,
    Share2
} from 'lucide-react';

export default function CourseDetail({ course, relatedCourses = [] }) {
    const [openModule, setOpenModule] = useState(null);
    const [enrollModalOpen, setEnrollModalOpen] = useState(false);
    const [enrolledSuccess, setEnrolledSuccess] = useState(false);

    if (!course) {
        return (
            <PublicLayout>
                <div className="py-20 text-center text-slate-900 dark:text-white">
                    <h2>Course not found</h2>
                    <Link href="/courses" className="text-[#DE2027] underline mt-4 block">Browse all courses</Link>
                </div>
            </PublicLayout>
        );
    }

    const syllabus = course.syllabus || [];
    const meta = course.meta || {};

    const handleEnrollSubmit = (e) => {
        e.preventDefault();
        setEnrolledSuccess(true);
        setTimeout(() => {
            setEnrolledSuccess(false);
            setEnrollModalOpen(false);
        }, 2500);
    };

    return (
        <PublicLayout>
            <Head title={`${course.name} | Creatix Institute`} />

            {/* Course Hero Banner */}
            <section className="relative py-16 lg:py-20 bg-[#FFF5F5] dark:bg-[#0B0E14] border-b border-red-500/15 overflow-hidden">
                <div className="absolute top-0 right-1/3 w-96 h-96 bg-red-600/10 rounded-full blur-3xl pointer-events-none"></div>

                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                    
                    {/* Breadcrumbs */}
                    <div className="flex items-center gap-2 text-xs text-slate-500 mb-6">
                        <Link href="/" className="hover:text-slate-900 dark:hover:text-white">Home</Link>
                        <span>/</span>
                        <Link href="/courses" className="hover:text-slate-900 dark:hover:text-white">Courses</Link>
                        <span>/</span>
                        <span className="text-[#DE2027] font-semibold">{course.category}</span>
                    </div>

                    <div className="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
                        
                        {/* Left Info Column */}
                        <div className="lg:col-span-8 space-y-6">
                            
                            {/* Badges */}
                            <div className="flex flex-wrap items-center gap-3">
                                <span className="px-3 py-1 rounded-full text-xs font-bold bg-red-600/15 text-[#DE2027] border border-red-500/25">
                                    {course.category}
                                </span>
                                {meta.badge && (
                                    <span className="px-3 py-1 rounded-full text-xs font-extrabold bg-[#DE2027] text-white shadow-md">
                                        {meta.badge}
                                    </span>
                                )}
                                <span className="px-3 py-1 rounded-full text-xs font-semibold text-emerald-700 dark:text-emerald-400 bg-emerald-500/10 border border-emerald-500/30 flex items-center gap-1">
                                    <ShieldCheck className="w-3.5 h-3.5" /> 100% Placement Support
                                </span>
                            </div>

                            {/* Title */}
                            <h1 className="font-headline font-black text-3xl sm:text-4xl lg:text-5xl text-slate-900 dark:text-white tracking-tight leading-tight">
                                {course.name}
                            </h1>

                            {/* Description */}
                            <p className="text-base text-slate-700 dark:text-slate-300 leading-relaxed max-w-3xl">
                                {course.description}
                            </p>

                            {/* Metadata Strip */}
                            <div className="flex flex-wrap items-center gap-6 pt-2 text-xs sm:text-sm text-slate-600 dark:text-slate-300 border-t border-slate-200 dark:border-white/10">
                                <div className="flex items-center gap-1.5 text-[#F59E0B] dark:text-[#FACC15] font-bold">
                                    <Star className="w-4 h-4 fill-current text-current" />
                                    <span className="text-slate-900 dark:text-white">{meta.rating || '4.95'}</span>
                                    <span className="text-slate-500 font-normal">({meta.reviews_count || '350+'} Reviews)</span>
                                </div>
                                <div className="flex items-center gap-1.5">
                                    <Users className="w-4 h-4 text-[#DE2027]" />
                                    <span>{meta.enrolled_count || '1,200+'} Enrolled Learners</span>
                                </div>
                                <div className="flex items-center gap-1.5">
                                    <Clock className="w-4 h-4 text-[#DE2027]" />
                                    <span>{course.duration_months} Months ({course.total_hours || 240} Hours)</span>
                                </div>
                            </div>

                            {/* Instructor Pill */}
                            {meta.instructor_name && (
                                <div className="flex items-center gap-3 p-3.5 rounded-2xl bg-white dark:bg-white/5 border border-red-500/15 dark:border-white/10 w-fit shadow-sm">
                                    <img 
                                        src={meta.instructor_avatar || 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=200&auto=format&fit=crop'} 
                                        alt={meta.instructor_name} 
                                        className="w-11 h-11 rounded-full object-cover border-2 border-[#DE2027]"
                                    />
                                    <div>
                                        <p className="text-xs text-slate-500">Led by Industry Expert</p>
                                        <p className="font-headline font-bold text-sm text-slate-900 dark:text-white">{meta.instructor_name}</p>
                                        <p className="text-[11px] text-[#DE2027] font-semibold">{meta.instructor_role}</p>
                                    </div>
                                </div>
                            )}

                        </div>

                        {/* Right Sticky Card on Desktop */}
                        <div className="lg:col-span-4">
                            <div className="rounded-3xl p-6 sm:p-7 border border-red-500/15 dark:border-white/15 bg-white dark:bg-[#141824] shadow-2xl space-y-6 sticky top-28">
                                
                                {/* Image / Video preview */}
                                <div className="relative h-48 rounded-2xl overflow-hidden bg-slate-900 border border-slate-200 dark:border-white/10 group">
                                    <img 
                                        src={course.thumbnail_path || 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?q=80&w=800&auto=format&fit=crop'} 
                                        alt={course.name} 
                                        className="w-full h-full object-cover group-hover:scale-105 transition-transform"
                                    />
                                    <div className="absolute inset-0 bg-black/40 flex items-center justify-center">
                                        <div className="w-14 h-14 rounded-full bg-[#DE2027] text-white flex items-center justify-center shadow-xl group-hover:scale-110 transition-transform">
                                            <Play className="w-6 h-6 fill-white text-white ml-0.5" />
                                        </div>
                                    </div>
                                    <span className="absolute bottom-3 left-3 text-[10px] font-bold bg-black/80 px-2 py-0.5 rounded text-white backdrop-blur-md">
                                        Course Preview Video
                                    </span>
                                </div>

                                {/* Price */}
                                <div className="space-y-1">
                                    <div className="text-xs text-slate-500">Total Program Investment</div>
                                    <div className="flex items-baseline gap-3">
                                        <span className="font-headline font-black text-3xl text-[#DE2027]">
                                            ₹{Number(course.fee_amount).toLocaleString('en-IN')}
                                        </span>
                                        {meta.emi_amount && (
                                            <span className="text-xs font-semibold text-slate-700 dark:text-slate-300">
                                                Or ₹{meta.emi_amount}/month No-Cost EMI
                                            </span>
                                        )}
                                    </div>
                                </div>

                                {/* Next Batch Warning */}
                                <div className="p-3 rounded-xl bg-red-50 dark:bg-red-950/40 border border-red-500/25 text-xs text-slate-700 dark:text-slate-300 flex items-center justify-between">
                                    <div className="flex items-center gap-2">
                                        <Flame className="w-4 h-4 text-[#DE2027] animate-pulse" />
                                        <span>Cohort Starts: <strong>{meta.next_batch_date || 'Upcoming Batch'}</strong></span>
                                    </div>
                                    <span className="font-bold text-[#DE2027] bg-red-600/15 px-2 py-0.5 rounded text-[10px]">
                                        {meta.seats_left || 5} Seats Left
                                    </span>
                                </div>

                                {/* CTAs */}
                                <div className="space-y-3">
                                    <button 
                                        onClick={() => setEnrollModalOpen(true)}
                                        className="w-full py-3.5 rounded-xl bg-[#DE2027] hover:bg-[#BE1218] font-bold text-sm text-white shadow-xl shadow-red-600/30 active:scale-98 transition-all flex items-center justify-center gap-2"
                                    >
                                        <Sparkles className="w-4 h-4 text-[#FACC15]" />
                                        <span>Enroll Now / Reserve Seat</span>
                                    </button>

                                    <button 
                                        onClick={() => {
                                            const btn = document.querySelector('button[title="Book Free Demo"]');
                                            if (btn) btn.click();
                                        }}
                                        className="w-full py-3 rounded-xl bg-slate-100 dark:bg-white/5 hover:bg-slate-200 dark:hover:bg-white/10 border border-slate-200 dark:border-white/15 text-xs font-bold text-slate-800 dark:text-slate-200 transition-all flex items-center justify-center gap-2"
                                    >
                                        <PhoneCall className="w-4 h-4 text-[#DE2027]" />
                                        <span>Talk to Senior Academic Advisor</span>
                                    </button>
                                </div>

                                {/* Features Checklist */}
                                <div className="pt-4 border-t border-slate-200 dark:border-white/10 space-y-2 text-xs text-slate-600 dark:text-slate-300">
                                    <div className="flex items-center gap-2">
                                        <CheckCircle2 className="w-4 h-4 text-emerald-500 shrink-0" />
                                        <span>{meta.projects_count || 8} Live Practical Industry Projects</span>
                                    </div>
                                    <div className="flex items-center gap-2">
                                        <CheckCircle2 className="w-4 h-4 text-emerald-500 shrink-0" />
                                        <span>1:1 Mentorship & Weekly Project Guidance</span>
                                    </div>
                                    <div className="flex items-center gap-2">
                                        <CheckCircle2 className="w-4 h-4 text-emerald-500 shrink-0" />
                                        <span>ISO 9001:2015 & Industry Accredited Certificate</span>
                                    </div>
                                    <div className="flex items-center gap-2">
                                        <CheckCircle2 className="w-4 h-4 text-emerald-500 shrink-0" />
                                        <span>Mansarovar & Pratap Nagar Campus Lab Access</span>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>
            </section>

            {/* Main Syllabus & Content Details - Full Width */}
            <section className="py-16 px-4 sm:px-6 lg:px-12 bg-white dark:bg-[#07090F]">
                <div className="space-y-12">
                    
                    {/* Highlights & Skills */}
                    {meta.highlights && (
                        <div className="rounded-2xl p-8 border border-red-500/15 dark:border-white/10 bg-[#FFF8F8] dark:bg-[#141824] space-y-6 shadow-sm">
                            <h3 className="font-headline font-bold text-2xl text-slate-900 dark:text-white">Program Highlights</h3>
                            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                                {meta.highlights.map((h, i) => (
                                    <div key={i} className="flex items-start gap-3 text-sm text-slate-700 dark:text-slate-300">
                                        <CheckCircle2 className="w-5 h-5 text-emerald-500 shrink-0 mt-0.5" />
                                        <span>{h}</span>
                                    </div>
                                ))}
                            </div>
                        </div>
                    )}

                    {/* Tech Stack Covered */}
                    {meta.skills && (
                        <div className="rounded-2xl p-8 border border-red-500/15 dark:border-white/10 bg-[#FFF8F8] dark:bg-[#141824] space-y-4 shadow-sm">
                            <h3 className="font-headline font-bold text-2xl text-slate-900 dark:text-white">Technologies & Tools You Will Master</h3>
                            <div className="flex flex-wrap gap-2 pt-2">
                                {meta.skills.map((skill, i) => (
                                    <span key={i} className="px-3 py-1.5 rounded-xl font-mono text-xs font-semibold bg-white dark:bg-white/5 text-slate-800 dark:text-slate-200 border border-slate-200 dark:border-white/15 hover:border-[#DE2027] transition-colors">
                                        {skill}
                                    </span>
                                ))}
                            </div>
                        </div>
                    )}

                    {/* Detailed Syllabus Accordion - 2 Column Layout */}
                    <div className="space-y-6">
                        <div className="flex items-center justify-between">
                            <div>
                                <span className="text-xs font-bold text-[#DE2027] uppercase tracking-wider block">Curriculum Breakdown</span>
                                <h3 className="font-headline font-black text-2xl sm:text-3xl text-slate-900 dark:text-white">
                                    Comprehensive Syllabus & Hands-On Labs
                                </h3>
                            </div>
                            <span className="text-xs text-slate-500 font-mono hidden sm:inline">
                                {syllabus.length} Core Modules
                            </span>
                        </div>

                        {/* 2-Column Syllabus Grid */}
                        <div className="grid grid-cols-1 xl:grid-cols-2 gap-4 items-start">
                            {syllabus.map((module, idx) => (
                                <div 
                                    key={idx}
                                    className="rounded-2xl border border-red-500/15 dark:border-white/10 bg-white dark:bg-[#141824] overflow-hidden transition-all shadow-sm"
                                >
                                    <button
                                        onClick={() => setOpenModule(openModule === idx ? null : idx)}
                                        className="w-full p-5 text-left flex items-center justify-between hover:text-[#DE2027] transition-colors"
                                    >
                                        <div className="space-y-1">
                                            <span className="text-[11px] font-mono font-bold text-[#DE2027] uppercase tracking-wider">
                                                Module 0{module.module_number || idx + 1} • {module.duration}
                                            </span>
                                            <h4 className="font-headline font-bold text-base text-slate-900 dark:text-white">
                                                {module.title}
                                            </h4>
                                        </div>
                                        <ChevronDown className={`w-5 h-5 text-[#DE2027] transition-transform duration-300 shrink-0 ml-3 ${openModule === idx ? 'rotate-180' : ''}`} />
                                    </button>

                                    {openModule === idx && (
                                        <div className="px-5 pb-5 pt-2 border-t border-slate-100 dark:border-white/10 space-y-4 text-sm text-slate-600 dark:text-slate-300">
                                            <p className="text-xs font-bold text-slate-500 uppercase tracking-wider">Key Topics Covered:</p>
                                            <ul className="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                                                {module.topics?.map((topic, tIdx) => (
                                                    <li key={tIdx} className="flex items-start gap-2">
                                                        <div className="w-1.5 h-1.5 rounded-full bg-[#DE2027] shrink-0 mt-1.5"></div>
                                                        <span>{topic}</span>
                                                    </li>
                                                ))}
                                            </ul>

                                            {module.lab && (
                                                <div className="p-3.5 rounded-xl bg-red-50 dark:bg-red-950/20 border border-red-500/25 text-xs flex items-center gap-2.5">
                                                    <Cpu className="w-4 h-4 text-[#DE2027] shrink-0" />
                                                    <span><strong>Practical Lab:</strong> {module.lab}</span>
                                                </div>
                                            )}
                                        </div>
                                    )}
                                </div>
                            ))}
                        </div>
                    </div>

                    {/* Instructor Bio Section */}
                    {meta.instructor_bio && (
                        <div className="rounded-2xl p-8 border border-red-500/15 dark:border-white/10 bg-[#FFF8F8] dark:bg-[#141824] space-y-6 shadow-sm">
                            <h3 className="font-headline font-bold text-2xl text-slate-900 dark:text-white">Meet Your Lead Mentor</h3>
                            <div className="flex flex-col sm:flex-row items-start sm:items-center gap-6">
                                <img 
                                    src={meta.instructor_avatar} 
                                    alt={meta.instructor_name} 
                                    className="w-20 h-20 rounded-2xl object-cover border-2 border-[#DE2027] shadow-md"
                                />
                                <div className="space-y-1">
                                    <h4 className="font-headline font-bold text-xl text-slate-900 dark:text-white">{meta.instructor_name}</h4>
                                    <p className="text-xs font-semibold text-[#DE2027]">{meta.instructor_role}</p>
                                    <p className="text-xs text-slate-600 dark:text-slate-300 leading-relaxed pt-1">{meta.instructor_bio}</p>
                                </div>
                            </div>
                        </div>
                    )}

                    {/* Prerequisites */}
                    {meta.prerequisites && (
                        <div className="rounded-2xl p-6 border border-slate-200 dark:border-white/10 bg-white dark:bg-[#141824] space-y-2 shadow-sm">
                            <h4 className="font-headline font-bold text-base text-slate-900 dark:text-white">Prerequisites & Eligibility</h4>
                            <p className="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">{meta.prerequisites}</p>
                        </div>
                    )}

                </div>
            </section>

            {/* Related Courses */}
            {relatedCourses.length > 0 && (
                <section className="py-16 bg-[#FFF5F5] dark:bg-[#07090F] border-t border-red-500/15">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <h3 className="font-headline font-bold text-2xl text-slate-900 dark:text-white mb-8">Related Career Programs</h3>
                        <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                            {relatedCourses.map((rc) => (
                                <Link 
                                    key={rc.id} 
                                    href={`/courses/${rc.code || rc.id}`}
                                    className="rounded-2xl p-6 border border-red-500/15 dark:border-white/10 bg-white dark:bg-[#141824] hover:border-red-500/40 transition-all space-y-3 group shadow-sm hover:shadow-lg"
                                >
                                    <span className="text-[10px] font-bold text-[#DE2027] uppercase">{rc.category}</span>
                                    <h4 className="font-headline font-bold text-base text-slate-900 dark:text-white group-hover:text-[#DE2027] transition-colors">{rc.name}</h4>
                                    <p className="text-xs text-slate-600 dark:text-slate-400 line-clamp-2">{rc.description}</p>
                                    <div className="pt-2 flex items-center justify-between text-xs font-bold text-slate-900 dark:text-white">
                                        <span className="text-[#DE2027]">₹{Number(rc.fee_amount).toLocaleString('en-IN')}</span>
                                        <span className="text-[#DE2027] flex items-center gap-1">Explore &rarr;</span>
                                    </div>
                                </Link>
                            ))}
                        </div>
                    </div>
                </section>
            )}

            {/* Instant Enroll Modal */}
            {enrollModalOpen && (
                <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-md animate-fade-in">
                    <div className="max-w-md w-full rounded-2xl p-6 sm:p-8 border border-red-500/20 bg-white dark:bg-[#141824] text-slate-900 dark:text-slate-100 shadow-2xl relative">
                        {enrolledSuccess ? (
                            <div className="text-center py-6 space-y-3">
                                <div className="w-14 h-14 rounded-full bg-emerald-500/20 text-emerald-500 mx-auto flex items-center justify-center border border-emerald-500/40">
                                    <CheckCircle2 className="w-7 h-7" />
                                </div>
                                <h3 className="font-headline font-bold text-xl text-slate-900 dark:text-white">Admission Seat Reserved!</h3>
                                <p className="text-xs text-slate-600 dark:text-slate-300">
                                    Your provisional seat for <strong>{course.name}</strong> is held. An admissions officer will contact you shortly with fee payment & scholarship verification instructions.
                                </p>
                            </div>
                        ) : (
                            <div>
                                <h3 className="font-headline font-bold text-xl text-slate-900 dark:text-white mb-1">Reserve Seat in {course.name}</h3>
                                <p className="text-xs text-slate-500 mb-6">Enter your details to lock in your cohort seat & demo class schedule.</p>
                                <form onSubmit={handleEnrollSubmit} className="space-y-4">
                                    <div>
                                        <label className="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Full Name</label>
                                        <input required type="text" placeholder="e.g. Rahul Sharma" className="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-white/15 focus:border-[#DE2027] text-xs text-slate-900 dark:text-white outline-none" />
                                    </div>
                                    <div>
                                        <label className="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Email Address</label>
                                        <input required type="email" placeholder="rahul@example.com" className="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-white/15 focus:border-[#DE2027] text-xs text-slate-900 dark:text-white outline-none" />
                                    </div>
                                    <div>
                                        <label className="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Phone Number</label>
                                        <input required type="tel" placeholder="+91 88548 00811" className="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-white/15 focus:border-[#DE2027] text-xs text-slate-900 dark:text-white outline-none" />
                                    </div>
                                    <button type="submit" className="w-full py-3 rounded-xl bg-[#DE2027] hover:bg-[#BE1218] font-bold text-xs text-white shadow-lg shadow-red-600/30 transition-all">
                                        Confirm Provisional Enrollment
                                    </button>
                                    <button type="button" onClick={() => setEnrollModalOpen(false)} className="w-full py-2 text-xs text-slate-500 hover:text-slate-900 dark:hover:text-white">
                                        Cancel
                                    </button>
                                </form>
                            </div>
                        )}
                    </div>
                </div>
            )}

        </PublicLayout>
    );
}
