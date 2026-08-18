import React, { useState, useEffect, useRef } from 'react';
import { Link } from '@inertiajs/react';
import {
    Sparkles,
    ArrowRight,
    Play,
    ShieldCheck,
    Award,
    Users,
    TrendingUp,
    ChevronLeft,
    ChevronRight,
    Star,
    CheckCircle2,
    Calendar,
    Flame,
    Cpu,
    Cloud,
    Code,
    Lock,
    Zap
} from 'lucide-react';
import gsap from 'gsap';

const DEFAULT_SLIDES = [
    {
        id: 'slide-1',
        tag: '🚀 Flagship Tech Bootcamp 2026',
        headline: 'Master Full-Stack &',
        highlight: 'AI-Powered Engineering',
        subtitle: 'Transform into a 10x Full-Stack Product Engineer. Build scalable web architectures, Next.js 15 apps, and production-grade software with 1:1 senior mentorship.',
        courseId: 'FS-NEXT-01',
        badgeText: '95%+ Placement Track Record',
        stats: [
            { label: 'Highest Package', value: '32.5 LPA' },
            { label: 'Avg CTC Hike', value: '145%' },
            { label: 'Hiring Partners', value: '200+' }
        ],
        bgImage: 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?q=80&w=1600&auto=format&fit=crop',
        techBadges: ['React 19', 'Next.js 15', 'Node.js', 'Python AI', 'Docker', 'AWS'],
        accentColor: '#DE2027',
        rating: '4.95/5 (500+ Reviews)',
        nextBatch: 'Sep 1, 2026'
    },
    {
        id: 'slide-2',
        tag: '🧠 Elite AI & Digital Excellence Fellowship',
        headline: 'Learn Digital Marketing &',
        highlight: 'Generative AI Systems',
        subtitle: 'Master AI-driven digital campaigns, Meta Ads, SEO automation, Prompt Engineering, and high-converting analytics pipelines for fast career growth.',
        courseId: 'AI-ML-02',
        badgeText: 'ISO Accredited AI Academy',
        stats: [
            { label: 'Live Projects', value: '25+ Campaigns' },
            { label: 'Certifications', value: 'Google & Meta' },
            { label: 'Placement Support', value: '100% Guaranteed' }
        ],
        bgImage: 'https://images.unsplash.com/photo-1620712943543-bcc4688e7485?q=80&w=1600&auto=format&fit=crop',
        techBadges: ['ChatGPT 4o', 'Midjourney', 'Meta Ads', 'Google SEO', 'Python', 'Analytics'],
        accentColor: '#DE2027',
        rating: '4.98/5 (480+ Reviews)',
        nextBatch: 'Sep 5, 2026'
    },
    {
        id: 'slide-3',
        tag: '🎬 Creative Media & Design Mastery',
        headline: 'Video Editing, Motion Graphics &',
        highlight: 'UI/UX Design',
        subtitle: 'Master Adobe Premiere Pro, After Effects, DaVinci Resolve, and Figma. Build a showreel portfolio and land high-paying creative agency roles.',
        courseId: 'UIUX-PRO-05',
        badgeText: 'Portfolio-First Training',
        stats: [
            { label: 'Live Showreels', value: '15+ Projects' },
            { label: 'Design Tools', value: 'Adobe & Figma' },
            { label: 'Freelance Ready', value: 'Day 45+' }
        ],
        bgImage: 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?q=80&w=1600&auto=format&fit=crop',
        techBadges: ['Premiere Pro', 'After Effects', 'Figma', 'DaVinci', 'Runway AI', 'CapCut'],
        accentColor: '#DE2027',
        rating: '4.94/5 (510+ Reviews)',
        nextBatch: 'Sep 12, 2026'
    }
];

export default function HeroSlider({ slides = [], onOpenInquiry }) {
    // Normalize slides from database or default
    const normalizedSlides = (slides && slides.length > 0)
        ? slides.map((s, idx) => ({
            id: s.id || `slide-${idx}`,
            tag: s.tag_text || s.tag || '🚀 Flagship Tech Bootcamp',
            headline: s.headline || s.title || 'Master Modern Tech',
            highlight: s.highlight_text || s.highlight || '',
            subtitle: s.subtitle || '',
            courseId: s.course_id || s.courseId || 1,
            badgeText: s.badge_text || s.badgeText || 'Industry Recognized Certificate',
            stats: Array.isArray(s.stats) && s.stats.length > 0
                ? s.stats
                : [
                    { label: 'Highest Package', value: '32.5 LPA' },
                    { label: 'Avg CTC Hike', value: '145%' },
                    { label: 'Hiring Partners', value: '200+' }
                ],
            bgImage: s.bg_image_url || s.bgImage || 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?q=80&w=1600&auto=format&fit=crop',
            techBadges: Array.isArray(s.tech_badges)
                ? s.tech_badges
                : (Array.isArray(s.techBadges) ? s.techBadges : ['React 19', 'Next.js 15', 'Python AI', 'AWS']),
            accentColor: '#DE2027',
            rating: s.rating_text || s.rating || '4.95/5 (500+ Reviews)',
            nextBatch: s.next_batch_date || s.nextBatch || 'Upcoming Soon',
        }))
        : DEFAULT_SLIDES;

    const [currentSlide, setCurrentSlide] = useState(0);
    const [isPaused, setIsPaused] = useState(false);
    const [animating, setAnimating] = useState(false);
    const sliderContainerRef = useRef(null);
    const contentRef = useRef(null);
    const progressRef = useRef(null);
    const progressTween = useRef(null);
    const autoTimer = useRef(null);

    const activeSlide = normalizedSlides[currentSlide] || normalizedSlides[0];

    // Animate content in when slide changes
    const animateIn = () => {
        if (!contentRef.current) return;
        gsap.fromTo(contentRef.current,
            { autoAlpha: 0, y: 18 },
            { autoAlpha: 1, y: 0, duration: 0.55, ease: 'power3.out', clearProps: 'all' }
        );
    };

    const goToSlide = (idx) => {
        if (animating || idx === currentSlide) return;
        setAnimating(true);
        // Fade out current content
        if (contentRef.current) {
            gsap.to(contentRef.current, {
                autoAlpha: 0, y: -12, duration: 0.25, ease: 'power2.in',
                onComplete: () => {
                    setCurrentSlide(idx);
                    setAnimating(false);
                }
            });
        } else {
            setCurrentSlide(idx);
            setAnimating(false);
        }
    };

    const goNext = () => goToSlide((currentSlide + 1) % normalizedSlides.length);
    const goPrev = () => goToSlide((currentSlide - 1 + normalizedSlides.length) % normalizedSlides.length);

    // Animate content in after slide change
    useEffect(() => {
        animateIn();
    }, [currentSlide]);

    // Progress bar + auto-advance
    useEffect(() => {
        if (progressTween.current) {
            progressTween.current.kill();
        }
        if (autoTimer.current) {
            clearTimeout(autoTimer.current);
        }

        if (isPaused) {
            if (progressRef.current) {
                gsap.set(progressRef.current, { width: '0%' });
            }
            return;
        }

        if (progressRef.current) {
            progressTween.current = gsap.fromTo(
                progressRef.current,
                { width: '0%' },
                { width: '100%', duration: 7, ease: 'linear' }
            );
        }

        autoTimer.current = setTimeout(() => {
            setCurrentSlide(prev => (prev + 1) % normalizedSlides.length);
        }, 7000);

        return () => {
            if (progressTween.current) progressTween.current.kill();
            if (autoTimer.current) clearTimeout(autoTimer.current);
        };
    }, [currentSlide, isPaused, normalizedSlides.length]);

    return (
        <section
            ref={sliderContainerRef}
            className="relative min-h-[600px] lg:min-h-[680px] flex items-center justify-center overflow-hidden bg-[#FFF5F5] dark:bg-[#0B0E14] pt-6 pb-16 select-none transition-colors duration-300"
            onMouseEnter={() => setIsPaused(true)}
            onMouseLeave={() => setIsPaused(false)}
        >
            {/* Crossfade Background Image */}
            {normalizedSlides.map((slide, i) => (
                <div
                    key={slide.id}
                    className="absolute inset-0 z-0 transition-opacity duration-1000"
                    style={{ opacity: i === currentSlide ? 1 : 0 }}
                >
                    <img
                        src={slide.bgImage}
                        alt=""
                        className="w-full h-full object-cover opacity-[0.12] dark:opacity-[0.18] blur-[2px] scale-105"
                    />
                </div>
            ))}

            {/* Overlays with warm red & tone */}
            <div className="absolute inset-0 z-1 bg-[#FFF5F5]/85 dark:bg-[#0B0E14]/85 pointer-events-none transition-colors duration-300" />

            {/* Ambient warm glow orbs */}
            <div className="absolute top-1/3 left-1/4 w-96 h-96 bg-red-600/10 rounded-full blur-3xl pointer-events-none z-1" />
            <div className="absolute bottom-1/4 right-1/5 w-80 h-80 bg-[#FACC15]/10 rounded-full blur-3xl pointer-events-none z-1" />

            {/* Big Arrow Buttons */}
            <button
                onClick={goPrev}
                className="absolute left-4 lg:left-8 top-1/2 -translate-y-1/2 z-30 w-12 h-12 rounded-2xl bg-white/90 dark:bg-black/60 hover:bg-[#DE2027] dark:hover:bg-[#DE2027] border border-slate-200 dark:border-white/12 hover:border-red-400 text-slate-700 dark:text-white backdrop-blur-md hidden md:flex items-center justify-center shadow-xl transition-all duration-200 hover:scale-110 active:scale-95 group"
                title="Previous Slide"
            >
                <ChevronLeft className="w-6 h-6 text-slate-600 dark:text-slate-300 group-hover:text-white group-hover:-translate-x-0.5 transition-all" />
            </button>

            <button
                onClick={goNext}
                className="absolute right-4 lg:right-8 top-1/2 -translate-y-1/2 z-30 w-12 h-12 rounded-2xl bg-white/90 dark:bg-black/60 hover:bg-[#DE2027] dark:hover:bg-[#DE2027] border border-slate-200 dark:border-white/12 hover:border-red-400 text-slate-700 dark:text-white backdrop-blur-md hidden md:flex items-center justify-center shadow-xl transition-all duration-200 hover:scale-110 active:scale-95 group"
                title="Next Slide"
            >
                <ChevronRight className="w-6 h-6 text-slate-600 dark:text-slate-300 group-hover:text-white group-hover:translate-x-0.5 transition-all" />
            </button>

            <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full">
                {/* Animated content wrapper */}
                <div ref={contentRef} className="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">

                    {/* ── Left Content ── */}
                    <div className="lg:col-span-7 space-y-5">

                        {/* Badge row */}
                        <div className="flex flex-wrap items-center gap-2.5">
                            <span className="px-2.5 py-1 rounded-lg text-xs font-mono font-black text-white bg-[#DE2027] shadow-sm">
                                0{currentSlide + 1} / 0{normalizedSlides.length}
                            </span>
                            <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-red-600/15 dark:bg-red-600/20 text-[#DE2027] border border-red-500/25 dark:border-red-500/30">
                                <Sparkles className="w-3.5 h-3.5 text-[#FACC15]" />
                                {activeSlide.tag}
                            </span>
                            <span className="hidden sm:inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-medium text-slate-600 dark:text-slate-300 bg-white/80 dark:bg-white/5 border border-slate-200 dark:border-white/10 shadow-sm">
                                <ShieldCheck className="w-3.5 h-3.5 text-emerald-500 dark:text-emerald-400" />
                                {activeSlide.badgeText}
                            </span>
                        </div>

                        {/* Headline */}
                        <h1 className="text-3xl sm:text-4xl lg:text-5xl font-headline font-black text-slate-900 dark:text-white tracking-tight leading-[1.12]">
                            {activeSlide.headline}{' '}
                            {activeSlide.highlight && (
                                <span className="block text-[#DE2027]">{activeSlide.highlight}</span>
                            )}
                        </h1>

                        {/* Subtitle */}
                        <p className="text-sm sm:text-[15px] text-slate-600 dark:text-slate-300 max-w-2xl leading-relaxed">
                            {activeSlide.subtitle}
                        </p>

                        {/* Tech Badges */}
                        {activeSlide.techBadges && activeSlide.techBadges.length > 0 && (
                            <div className="flex flex-wrap items-center gap-2">
                                <span className="text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Stack:</span>
                                {activeSlide.techBadges.map((badge, i) => (
                                    <span
                                        key={i}
                                        className="px-2.5 py-1 rounded-md text-xs font-mono text-slate-700 dark:text-slate-200 bg-white/90 dark:bg-white/5 border border-slate-200 dark:border-white/10 hover:border-red-500/40 transition-colors shadow-sm"
                                    >
                                        {badge}
                                    </span>
                                ))}
                            </div>
                        )}

                        {/* CTA Buttons */}
                        <div className="flex flex-wrap items-center gap-3">
                            <Link
                                href={`/courses/${activeSlide.courseId}`}
                                className="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl font-bold text-sm text-white bg-[#DE2027] hover:bg-[#BE1218] shadow-xl shadow-red-600/35 active:scale-95 transition-all group"
                            >
                                <span>Explore Curriculum</span>
                                <ArrowRight className="w-4 h-4 group-hover:translate-x-1 transition-transform" />
                            </Link>
                            <button
                                onClick={() => onOpenInquiry && onOpenInquiry(activeSlide.headline + ' ' + activeSlide.highlight)}
                                className="px-5 py-3.5 rounded-xl bg-yellow-400/15 hover:bg-yellow-400/25 dark:bg-white/5 dark:hover:bg-white/10 border border-[#FACC15]/60 hover:border-[#FACC15] text-sm font-bold text-yellow-800 dark:text-[#FACC15] hover:text-yellow-900 dark:hover:text-yellow-300 transition-all flex items-center gap-2"
                            >
                                <Play className="w-4 h-4 text-[#DE2027] dark:text-[#FACC15]" />
                                <span>Book Free Demo</span>
                            </button>
                        </div>

                        {/* Rating / Batch strip */}
                        <div className="pt-3 flex flex-wrap items-center gap-5 text-xs text-slate-500 dark:text-slate-400 border-t border-slate-200 dark:border-white/8">
                            <div className="flex items-center gap-1.5 text-amber-600 dark:text-[#FACC15] font-bold">
                                <Star className="w-3.5 h-3.5 fill-[#FACC15] text-[#FACC15]" />
                                <span className="text-slate-900 dark:text-white">{activeSlide.rating}</span>
                            </div>
                            <div className="flex items-center gap-1.5">
                                <Calendar className="w-3.5 h-3.5 text-[#DE2027]" />
                                <span>Next Cohort: <strong className="text-slate-900 dark:text-white">{activeSlide.nextBatch}</strong></span>
                            </div>
                            <div className="flex items-center gap-1 text-amber-600 dark:text-[#FACC15] font-bold">
                                <CheckCircle2 className="w-3.5 h-3.5 text-emerald-500" />
                                <span>Up to 40% Scholarship</span>
                            </div>
                        </div>

                    </div>

                    {/* ── Right Glass Card ── */}
                    <div className="lg:col-span-5">
                        <div className="rounded-3xl p-6 sm:p-7 border border-red-500/20 dark:border-white/10 bg-white dark:bg-[#141824] backdrop-blur-xl shadow-2xl relative overflow-hidden">
                            <div className="absolute -top-10 -right-10 w-36 h-36 bg-red-600/10 rounded-full blur-2xl pointer-events-none" />
                            <div className="absolute -bottom-10 -left-10 w-32 h-32 bg-[#FACC15]/10 rounded-full blur-2xl pointer-events-none" />

                            {/* Card Header */}
                            <div className="flex items-center justify-between pb-5 border-b border-slate-100 dark:border-white/8 mb-5">
                                <div>
                                    <span className="text-[11px] font-bold text-[#DE2027] uppercase tracking-wider block">Verified Track Record</span>
                                    <h3 className="font-headline font-bold text-xl text-slate-900 dark:text-white mt-0.5">Cohort Performance</h3>
                                </div>
                                <div className="w-9 h-9 rounded-xl bg-red-600/15 border border-red-500/30 flex items-center justify-center">
                                    <Flame className="w-4.5 h-4.5 text-[#DE2027]" />
                                </div>
                            </div>

                            {/* Stats Grid */}
                            <div className="grid grid-cols-3 gap-2.5 mb-5">
                                {activeSlide.stats.map((stat, idx) => (
                                    <div key={idx} className="p-3 rounded-xl bg-slate-50 dark:bg-white/4 border border-slate-100 dark:border-white/5 text-center">
                                        <p className="font-headline font-black text-lg text-slate-900 dark:text-white">{stat.value}</p>
                                        <p className="text-[10px] text-slate-500 dark:text-slate-400 mt-1 leading-tight">{stat.label}</p>
                                    </div>
                                ))}
                            </div>

                            {/* Checklist */}
                            <div className="space-y-2.5 pb-5 mb-5 border-b border-slate-100 dark:border-white/8">
                                {[
                                    '1:1 Mentorship from Expert Practitioners',
                                    'Dedicated Practical Labs with High-Speed Workstations',
                                    '100% Placement Assistance | 200+ Hiring Partners'
                                ].map((item, i) => (
                                    <div key={i} className="flex items-center gap-2 text-xs text-slate-600 dark:text-slate-300">
                                        <CheckCircle2 className="w-4 h-4 text-emerald-500 dark:text-emerald-400 shrink-0" />
                                        <span>{item}</span>
                                    </div>
                                ))}
                            </div>

                            {/* CTA */}
                            <button
                                onClick={() => onOpenInquiry && onOpenInquiry(activeSlide.headline + ' ' + activeSlide.highlight)}
                                className="w-full py-3.5 rounded-xl bg-[#DE2027] hover:bg-[#BE1218] font-bold text-sm text-white shadow-lg shadow-red-600/25 flex items-center justify-center gap-2 transition-all active:scale-[0.98]"
                            >
                                <span>Apply for Scholarship / Demo</span>
                                <ArrowRight className="w-4 h-4" />
                            </button>
                        </div>
                    </div>

                </div>

                {/* ── Bottom Controls Bar ── */}
                <div className="mt-10 pt-5 border-t border-slate-200 dark:border-white/8 flex items-center justify-between gap-4">

                    {/* Dot indicators */}
                    <div className="flex items-center gap-2">
                        {normalizedSlides.map((_, index) => (
                            <button
                                key={index}
                                onClick={() => goToSlide(index)}
                                className={`rounded-full transition-all duration-300 ${
                                    currentSlide === index
                                        ? 'w-6 h-2 bg-[#DE2027]'
                                        : 'w-2 h-2 bg-slate-300 dark:bg-white/20 hover:bg-slate-400 dark:hover:bg-white/40'
                                }`}
                            />
                        ))}
                    </div>

                    {/* Progress + Controls */}
                    <div className="flex items-center gap-4">
                        <div className="w-28 h-1 bg-slate-200 dark:bg-white/8 rounded-full overflow-hidden hidden sm:block">
                            <div
                                ref={progressRef}
                                className="h-full bg-[#DE2027] rounded-full"
                                style={{ width: '0%' }}
                            />
                        </div>
                        <div className="flex items-center gap-1.5">
                            <button
                                onClick={goPrev}
                                className="w-9 h-9 rounded-xl bg-white dark:bg-white/5 hover:bg-slate-100 dark:hover:bg-white/10 border border-slate-200 dark:border-white/10 flex items-center justify-center text-slate-700 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white transition-all shadow-sm"
                            >
                                <ChevronLeft className="w-4 h-4" />
                            </button>
                            <button
                                onClick={goNext}
                                className="w-9 h-9 rounded-xl bg-white dark:bg-white/5 hover:bg-slate-100 dark:hover:bg-white/10 border border-slate-200 dark:border-white/10 flex items-center justify-center text-slate-700 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white transition-all shadow-sm"
                            >
                                <ChevronRight className="w-4 h-4" />
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    );
}
