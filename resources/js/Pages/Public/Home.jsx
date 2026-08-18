import React, { useState, useEffect, useRef } from 'react';
import { Head, Link } from '@inertiajs/react';
import PublicLayout from '@/Layouts/PublicLayout';
import HeroSlider from '@/Components/HeroSlider';
import { 
    Sparkles, 
    BookOpen, 
    Code, 
    Cpu, 
    Cloud, 
    ShieldAlert, 
    Palette, 
    BarChart3, 
    Briefcase,
    ArrowRight, 
    CheckCircle2, 
    Star, 
    Users, 
    Award, 
    Clock, 
    Calendar, 
    Play, 
    Building2, 
    TrendingUp, 
    Compass, 
    Search,
    ChevronRight,
    ChevronLeft,
    HelpCircle,
    ChevronDown,
    Flame,
    Quote,
    PhoneCall,
    Terminal,
    Zap,
    ShieldCheck,
    MonitorPlay,
    SlidersHorizontal,
    Camera
} from 'lucide-react';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

export default function Home({
    courses = [],
    categories = [],
    upcomingBatches = [],
    heroSlides = [],
    testimonials = [],
    faqs = [],
    galleryImages = [],
    siteStats = {},
}) {
    const [selectedCategory, setSelectedCategory] = useState('all');
    const [searchQuery, setSearchQuery] = useState('');
    const [openFaq, setOpenFaq] = useState(null);
    const [activePathway, setActivePathway] = useState(0);
    const [campusSlideIdx, setCampusSlideIdx] = useState(0);
    const [testimonialIdx, setTestimonialIdx] = useState(0);

    const mainContainerRef = useRef(null);
    const statsSectionRef = useRef(null);
    const coursesSectionRef = useRef(null);
    const pillarsSectionRef = useRef(null);
    const roadmapSectionRef = useRef(null);
    const mentorsSectionRef = useRef(null);

    // Number Counter Refs for GSAP
    const stat1Ref = useRef(null);
    const stat2Ref = useRef(null);
    const stat3Ref = useRef(null);
    const stat4Ref = useRef(null);
    const stat5Ref = useRef(null);

    // Filter courses
    const filteredCourses = courses.filter(course => {
        const matchesCategory = selectedCategory === 'all' || course.category === selectedCategory;
        const matchesSearch = !searchQuery || 
            course.name.toLowerCase().includes(searchQuery.toLowerCase()) ||
            course.description?.toLowerCase().includes(searchQuery.toLowerCase()) ||
            course.category?.toLowerCase().includes(searchQuery.toLowerCase());
        return matchesCategory && matchesSearch;
    });

    // GSAP ScrollTrigger Animations — using autoAlpha so visibility is guaranteed
    useEffect(() => {
        // Small delay to let React finish rendering before GSAP kicks in
        const initTimer = setTimeout(() => {
            const ctx = gsap.context(() => {

                // ── 1. Stats Number Counter ──────────────────────────────────
                const stat1Target = parseFloat((siteStats.total_students || '15000').replace(/[^0-9.]/g, '')) || 15000;
                const stat2Target = parseFloat((siteStats.placement_rate || '98.4').replace(/[^0-9.]/g, '')) || 98.4;
                const stat3Target = parseFloat((siteStats.hiring_partners || '180').replace(/[^0-9.]/g, '')) || 180;
                const stat4Target = parseFloat((siteStats.highest_package || '32.5').replace(/[^0-9.]/g, '')) || 32.5;
                const stat5Target = parseFloat((siteStats.rating || '4.95').replace(/[^0-9.]/g, '')) || 4.95;

                const counterObj = { count1: 0, count2: 0, count3: 0, count4: 0, count5: 0 };
                ScrollTrigger.create({
                    trigger: statsSectionRef.current,
                    start: 'top 90%',
                    once: true,
                    onEnter: () => {
                        gsap.to(counterObj, {
                            count1: stat1Target,
                            count2: stat2Target,
                            count3: stat3Target,
                            count4: stat4Target,
                            count5: stat5Target,
                            duration: 2.2,
                            ease: 'power2.out',
                            onUpdate: () => {
                                if (stat1Ref.current) stat1Ref.current.innerText = Math.floor(counterObj.count1).toLocaleString() + '+';
                                if (stat2Ref.current) stat2Ref.current.innerText = counterObj.count2.toFixed(1) + '%';
                                if (stat3Ref.current) stat3Ref.current.innerText = Math.floor(counterObj.count3) + '+';
                                if (stat4Ref.current) stat4Ref.current.innerText = counterObj.count4.toFixed(1) + ' LPA';
                                if (stat5Ref.current) stat5Ref.current.innerText = counterObj.count5.toFixed(2) + ' ★';
                            }
                        });
                    }
                });

                // Stat items slide up
                gsap.fromTo('.gsap-stat-item',
                    { autoAlpha: 0, y: 30 },
                    {
                        scrollTrigger: {
                            trigger: statsSectionRef.current,
                            start: 'top 90%',
                            once: true,
                        },
                        autoAlpha: 1, y: 0, duration: 0.7, stagger: 0.1, ease: 'power3.out'
                    }
                );

                // ── 2. Course Cards ──────────────────────────────────────────
                gsap.fromTo('.gsap-course-card',
                    { autoAlpha: 0, y: 40 },
                    {
                        scrollTrigger: {
                            trigger: coursesSectionRef.current,
                            start: 'top 90%',
                            once: true,
                        },
                        autoAlpha: 1, y: 0, duration: 0.65, stagger: 0.12, ease: 'power3.out'
                    }
                );

                // ── 3. Pillar Cards ──────────────────────────────────────────
                gsap.fromTo('.gsap-pillar-card',
                    { autoAlpha: 0, y: 45, scale: 0.95 },
                    {
                        scrollTrigger: {
                            trigger: pillarsSectionRef.current,
                            start: 'top 90%',
                            once: true,
                        },
                        autoAlpha: 1, y: 0, scale: 1, duration: 0.65, stagger: 0.1, ease: 'back.out(1.4)'
                    }
                );

                // ── 4. Roadmap Steps ─────────────────────────────────────────
                gsap.fromTo('.gsap-roadmap-step',
                    { autoAlpha: 0, x: -30 },
                    {
                        scrollTrigger: {
                            trigger: roadmapSectionRef.current,
                            start: 'top 90%',
                            once: true,
                        },
                        autoAlpha: 1, x: 0, duration: 0.6, stagger: 0.14, ease: 'power2.out'
                    }
                );

                // ── 5. Mentor Cards ──────────────────────────────────────────
                gsap.fromTo('.gsap-mentor-card',
                    { autoAlpha: 0, y: 35 },
                    {
                        scrollTrigger: {
                            trigger: mentorsSectionRef.current,
                            start: 'top 90%',
                            once: true,
                        },
                        autoAlpha: 1, y: 0, duration: 0.65, stagger: 0.1, ease: 'power3.out'
                    }
                );

                ScrollTrigger.refresh();
            }, mainContainerRef);

            return () => ctx.revert();
        }, 400);

        return () => clearTimeout(initTimer);
    }, [filteredCourses.length]);

    const defaultCampusSlides = [
        {
            title: 'Bangalore AI Supercomputing Lab',
            location: 'Outer Ring Road HQ Campus, Bangalore',
            desc: 'Dedicated NVIDIA GPU server clusters for student deep learning training, model fine-tuning, and low-latency inference labs.',
            image: 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?q=80&w=1200&auto=format&fit=crop',
            badge: '⚡ 24/7 GPU Access'
        },
        {
            title: 'Hyderabad Cyber Range & SOC War Room',
            location: 'HITEC City Phase 2, Hyderabad',
            desc: 'Isolated red-team vs blue-team sandbox where students perform real-time defensive monitoring, penetration tests, and incident response.',
            image: 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?q=80&w=1200&auto=format&fit=crop',
            badge: '🛡️ Live Cyber Sandboxes'
        },
        {
            title: 'Collaborative Hacker Lounges & Pods',
            location: 'Innovation Floor, All Campuses',
            desc: 'High-speed gigabit fiber, ergonomic standing desks, whiteboard brainstorming zones, and 1:1 mentor review pods.',
            image: 'https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=1200&auto=format&fit=crop',
            badge: '🚀 Maker Spaces'
        },
        {
            title: 'Annual Placement Drives & Hackathons',
            location: 'Auditorium & Partner Tech Hubs',
            desc: '48-hour prototype hackathons judged by Engineering Directors and direct campus recruitment rounds with 180+ hiring partners.',
            image: 'https://images.unsplash.com/photo-1515187029135-18ee286d815b?q=80&w=1200&auto=format&fit=crop',
            badge: '🏆 100% Placement Drives'
        }
    ];

    const campusSlides = (galleryImages && galleryImages.length > 0)
        ? galleryImages.map(img => ({
            title: img.caption || 'Creatix Campus Facility',
            location: img.category ? `${img.category.charAt(0).toUpperCase() + img.category.slice(1)} Hub` : 'Innovation Lab',
            desc: img.caption || 'Equipped with high-end tech, ultra-fast fiber, and collaborative learning pods.',
            image: img.image_url,
            badge: img.category ? `📍 ${img.category.toUpperCase()}` : '📍 Campus Hub'
        }))
        : defaultCampusSlides;

    const hiringPartners = [
        { name: 'Google', role: 'Cloud & AI' },
        { name: 'Microsoft', role: 'Software Systems' },
        { name: 'Amazon', role: 'AWS & Distributed' },
        { name: 'Razorpay', role: 'Fintech Engineering' },
        { name: 'Swiggy', role: 'Platform Tech' },
        { name: 'Flipkart', role: 'E-commerce Arch' },
        { name: 'Snowflake', role: 'Data Engineering' },
        { name: 'Adobe', role: 'Design & Systems' },
        { name: 'Walmart Global', role: 'Enterprise Systems' },
        { name: 'CRED', role: 'Mobile & Backend' }
    ];

    const pathways = [
        {
            title: '01. Foundational Architecture',
            badge: 'Weeks 1–4',
            desc: 'Master computational thinking, advanced data structures, design patterns, and clean code principles under weekly code reviews.',
            skills: ['Core Algorithms', 'Design Patterns', 'Git & CI Pipelines', 'System Architecture']
        },
        {
            title: '02. Production Engineering',
            badge: 'Weeks 5–16',
            desc: 'Build scalable distributed systems, cloud microservices, and AI pipelines with industry-standard stacks and high-availability design.',
            skills: ['Microservices', 'Distributed Databases', 'Containerization', 'AI Integration']
        },
        {
            title: '03. Capstone Real-World Defense',
            badge: 'Weeks 17–20',
            desc: 'Deploy live enterprise systems handling 100k+ simulated concurrent users. Present and defend architecture before VP of Engineering panels.',
            skills: ['Load Testing', 'Observability', 'Security Hardening', 'Architecture Defense']
        },
        {
            title: '04. Dedicated Placement Drives',
            badge: 'Weeks 21–24',
            desc: 'Direct hiring pipelines with 180+ tech partners. Rigorous 1:1 FAANG mock interviews, resume fine-tuning, and guaranteed placement rounds.',
            skills: ['1:1 Mock Interviews', 'System Design Rounds', 'HR & Negotiation', 'Guaranteed Referrals']
        }
    ];

    const mentors = [
        {
            name: 'Vikramaditya Verma',
            role: 'Ex-Senior Staff Architect @ Microsoft',
            experience: '14+ Years Exp • Mentored 3k+ Engineers',
            image: 'https://images.unsplash.com/photo-1560250097-0b93528c311a?q=80&w=400&auto=format&fit=crop',
            tags: ['Full-Stack', 'Distributed Systems', 'GenAI']
        },
        {
            name: 'Dr. Ananya Ray, Ph.D.',
            role: 'AI Research Scientist @ Google DeepMind Alum',
            experience: '11+ NeurIPS Papers • IISc Alum',
            image: 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=400&auto=format&fit=crop',
            tags: ['PyTorch', 'Transformers', 'LLM RAG']
        },
        {
            name: 'Siddharth Menon',
            role: 'Lead Cloud Architect @ AWS Community Hero',
            experience: '12+ Years Exp • Multi-Cloud Expert',
            image: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=400&auto=format&fit=crop',
            tags: ['Kubernetes', 'Terraform', 'DevOps']
        },
        {
            name: 'Meera Sen',
            role: 'Lead Product Designer @ Swiggy & ex-Adobe',
            experience: '10+ Years Exp • Design System Lead',
            image: 'https://images.unsplash.com/photo-1580489944761-15a19d654956?q=80&w=400&auto=format&fit=crop',
            tags: ['Figma', 'UX Research', 'Design Tokens']
        }
    ];

    const defaultTestimonials = [
        {
            name: 'Rohan Deshmukh',
            role: 'Software Development Engineer II @ Microsoft',
            package: '32.5 LPA Package (180% Hike)',
            image: 'https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?q=80&w=300&auto=format&fit=crop',
            content: 'Creatix Institute completely transformed my career trajectory. The 1:1 code reviews and real-world microservices capstone project were identical to what I do at Microsoft today.',
            course: 'Full-Stack MERN & Next.js Bootcamp'
        },
        {
            name: 'Sneha Kulkarni',
            role: 'AI / MLOps Engineer @ Walmart Global Tech',
            package: '26.8 LPA Package (160% Hike)',
            image: 'https://images.unsplash.com/photo-1517841905240-472988babdf9?q=80&w=300&auto=format&fit=crop',
            content: 'The hands-on GPU labs and PyTorch deep learning curriculum gave me the confidence to crack high-paying AI engineering interviews effortlessly. Top notch mentors!',
            course: 'AI, ML & Deep Learning Fellowship'
        },
        {
            name: 'Aditya Bhattacharya',
            role: 'Senior DevOps Architect @ Razorpay',
            package: '29.0 LPA Package',
            image: 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=300&auto=format&fit=crop',
            content: 'The Kubernetes and Terraform sandboxes were unbelievable. Real production outage simulations prepared me better than any theoretical degree could ever do.',
            course: 'Cloud DevOps & Kubernetes Specialization'
        }
    ];

    const displayTestimonials = (testimonials && testimonials.length > 0)
        ? testimonials.map(t => ({
            name: t.name,
            role: t.role || 'Alumni Engineer',
            package: t.company ? `@ ${t.company}` : `${t.batch_year ? `Batch ${t.batch_year}` : 'Alumni'}`,
            image: t.avatar_url || 'https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?q=80&w=300&auto=format&fit=crop',
            content: t.content,
            course: t.course?.name || 'Advanced Tech Program'
        }))
        : defaultTestimonials;

    const defaultFaqs = [
        {
            q: 'How does Creatix Institute guarantee 100% placement assurance?',
            a: 'We maintain a dedicated Career Operations Cell with over 180+ active hiring partners across top tech multinationals and high-growth unicorns. Students who complete the curriculum and maintain attendance receive unlimited interview referrals until placed.'
        },
        {
            q: 'What is the Creatix Merit Scholarship and how can I apply?',
            a: 'The Creatix National Aptitude Test (CNAT) is conducted weekly online. Based on your problem solving and logical reasoning score, you can receive up to 40% scholarship on program tuition fees.'
        },
        {
            q: 'Are the live classes recorded for later review?',
            a: 'Yes! All live sessions are recorded in 4K resolution and uploaded within 2 hours to your Creatix LMS portal with AI-generated summary notes, lecture transcripts, and downloadable code repositories.'
        },
        {
            q: 'Can working professionals take these programs on weekends?',
            a: 'Absolutely. We offer dedicated Weekend and Evening cohorts specifically tailored for working engineers and college students with flexible lab schedules and 24/7 sandbox access.'
        }
    ];

    const displayFaqs = (faqs && faqs.length > 0)
        ? faqs.map(f => ({
            q: f.question,
            a: f.answer,
        }))
        : defaultFaqs;

    const pillars = [
        {
            icon: Users,
            color: '#DE2027',
            bg: 'bg-red-500/10 dark:bg-red-950/20',
            border: 'border-red-500/30',
            title: '1:1 Expert Tech Mentors',
            desc: 'Get mentored directly by seasoned industry practitioners from top tech companies with weekly live code reviews and guidance.',
            badge: 'Weekly 1:1 Reviews'
        },
        {
            icon: Award,
            color: '#FACC15',
            bg: 'bg-yellow-500/10 dark:bg-yellow-950/20',
            border: 'border-yellow-500/30',
            title: '100% Placement Assurance',
            desc: 'Our dedicated Career Operations Cell works with 200+ hiring partners to organize recruitment drives, mock interviews, and resume building.',
            badge: '200+ Hiring Partners'
        },
        {
            icon: Cpu,
            color: '#DE2027',
            bg: 'bg-red-500/10 dark:bg-red-950/20',
            border: 'border-red-500/30',
            title: '24/7 Practical Lab Access',
            desc: 'Full unlimited access to high-spec workstation labs, AI development environments, cloud sandboxes, and modern creative editing suites.',
            badge: 'High-Tech Labs'
        },
        {
            icon: Code,
            color: '#FACC15',
            bg: 'bg-yellow-500/10 dark:bg-yellow-950/20',
            border: 'border-yellow-500/30',
            title: 'Real Production Capstones',
            desc: 'No toy projects. You will build, deploy, and showcase live digital marketing campaigns, full-stack web applications, and video portfolios.',
            badge: 'Portfolio Grade'
        },
        {
            icon: ShieldAlert,
            color: '#DE2027',
            bg: 'bg-red-500/10 dark:bg-red-950/20',
            border: 'border-red-500/30',
            title: 'ISO Certified Academy',
            desc: 'Receive globally recognized ISO 9001:2015 and industry-endorsed certifications that add verifiable weight to your resume.',
            badge: 'ISO 9001:2015'
        },
        {
            icon: Building2,
            color: '#FACC15',
            bg: 'bg-yellow-500/10 dark:bg-yellow-950/20',
            border: 'border-yellow-500/30',
            title: 'Modern Jaipur Campuses',
            desc: 'State-of-the-art tech campuses in Mansarovar and Pratap Nagar with collaborative creative spaces and fast fiber internet.',
            badge: 'Mansarovar & Pratap Ngr'
        }
    ];

    return (
        <PublicLayout>
            <Head title="Creatix Institute of Advanced Technologies & Excellence | Leading Ed-Tech Academy" />

            <div ref={mainContainerRef} className="w-full overflow-x-hidden">

                {/* ── 1. Hero Slider ──────────────────────────────────────── */}
                <HeroSlider
                    slides={heroSlides}
                    onOpenInquiry={(course) => {
                        const btn = document.querySelector('button[title="Book Free Demo"]');
                        if (btn) btn.click();
                    }}
                />

                {/* ── 2. Hiring Partners Ticker ───────────────────────────── */}
                <div className="py-3 bg-[#FFF5F5] dark:bg-[#07090F] border-y border-red-500/15 overflow-hidden">
                    <div className="max-w-7xl mx-auto px-4 flex items-center gap-5 overflow-x-auto no-scrollbar">
                        <span className="text-[11px] font-extrabold uppercase tracking-widest text-[#DE2027] shrink-0 flex items-center gap-1.5">
                            <Zap className="w-3.5 h-3.5 text-[#FACC15]" /> Alumni At:
                        </span>
                        <div className="flex items-center gap-3 whitespace-nowrap">
                            {hiringPartners.map((hp, idx) => (
                                <div key={idx} className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white dark:bg-white/5 border border-red-500/15 dark:border-white/8 text-xs text-slate-700 dark:text-slate-300 shrink-0 hover:border-red-500/40 transition-colors shadow-sm">
                                    <Building2 className="w-3 h-3 text-[#DE2027]" />
                                    <strong className="text-slate-900 dark:text-white">{hp.name}</strong>
                                </div>
                            ))}
                        </div>
                    </div>
                </div>

                {/* ── 3. Stats Counter Strip ──────────────────────────────── */}
                <section ref={statsSectionRef} className="py-14 bg-[#FFF8F8] dark:bg-[#0E121B] border-b border-red-500/15 relative">
                    {/* Glows */}
                    <div className="absolute left-1/4 top-0 w-64 h-32 bg-red-500/10 rounded-full blur-3xl pointer-events-none" />
                    <div className="absolute right-1/4 bottom-0 w-64 h-32 bg-[#FACC15]/10 rounded-full blur-3xl pointer-events-none" />
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                        <div className="grid grid-cols-2 md:grid-cols-5 gap-6 text-center">
                            <div className="gsap-stat-item px-3 py-4 rounded-2xl border border-red-500/15 dark:border-white/5 bg-white dark:bg-white/5 shadow-sm">
                                <h3 ref={stat1Ref} className="font-headline font-black text-3xl sm:text-4xl text-[#DE2027]">15,000+</h3>
                                <div className="w-8 h-0.5 bg-[#DE2027]/40 mx-auto my-2 rounded-full" />
                                <p className="text-[11px] font-semibold text-slate-600 dark:text-slate-400 uppercase tracking-wider">Alumni Placed</p>
                            </div>
                            <div className="gsap-stat-item px-3 py-4 rounded-2xl border border-red-500/15 dark:border-white/5 bg-white dark:bg-white/5 shadow-sm">
                                <h3 ref={stat2Ref} className="font-headline font-black text-3xl sm:text-4xl text-[#DE2027]">98.4%</h3>
                                <div className="w-8 h-0.5 bg-[#DE2027]/40 mx-auto my-2 rounded-full" />
                                <p className="text-[11px] font-semibold text-slate-600 dark:text-slate-400 uppercase tracking-wider">Placement Rate</p>
                            </div>
                            <div className="gsap-stat-item px-3 py-4 rounded-2xl border border-red-500/15 dark:border-white/5 bg-white dark:bg-white/5 shadow-sm">
                                <h3 ref={stat3Ref} className="font-headline font-black text-3xl sm:text-4xl text-[#DE2027]">200+</h3>
                                <div className="w-8 h-0.5 bg-[#DE2027]/40 mx-auto my-2 rounded-full" />
                                <p className="text-[11px] font-semibold text-slate-600 dark:text-slate-400 uppercase tracking-wider">Hiring Partners</p>
                            </div>
                            <div className="gsap-stat-item px-3 py-4 rounded-2xl border border-red-500/15 dark:border-white/5 bg-white dark:bg-white/5 shadow-sm">
                                <h3 ref={stat4Ref} className="font-headline font-black text-3xl sm:text-4xl text-[#DE2027]">32.5 LPA</h3>
                                <div className="w-8 h-0.5 bg-[#DE2027]/40 mx-auto my-2 rounded-full" />
                                <p className="text-[11px] font-semibold text-slate-600 dark:text-slate-400 uppercase tracking-wider">Highest Package</p>
                            </div>
                            <div className="gsap-stat-item px-3 py-4 rounded-2xl border border-red-500/15 dark:border-white/5 bg-white dark:bg-white/5 shadow-sm col-span-2 md:col-span-1">
                                <h3 ref={stat5Ref} className="font-headline font-black text-3xl sm:text-4xl text-[#F59E0B] dark:text-[#FACC15]">4.95 ★</h3>
                                <div className="w-8 h-0.5 bg-[#FACC15]/50 mx-auto my-2 rounded-full" />
                                <p className="text-[11px] font-semibold text-slate-600 dark:text-slate-400 uppercase tracking-wider">Student Rating</p>
                            </div>
                        </div>
                    </div>
                </section>

                {/* ── 4. Course Search & Filter ───────────────────────────── */}
                <section className="py-10 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
                    <div className="rounded-2xl p-6 border border-red-500/15 dark:border-white/10 bg-[#FFF8F8] dark:bg-[#141824] space-y-5 shadow-sm">
                        <div className="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                            <div>
                                <span className="text-xs font-bold text-[#DE2027] uppercase tracking-wider block">Find Your Track</span>
                                <h2 className="font-headline font-bold text-2xl text-slate-900 dark:text-white">Explore Career Programs</h2>
                            </div>
                            <div className="relative w-full md:w-80">
                                <Search className="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
                                <input
                                    type="text"
                                    value={searchQuery}
                                    onChange={e => setSearchQuery(e.target.value)}
                                    placeholder="Search Digital Marketing, Video Editing, AI..."
                                    className="w-full pl-10 pr-4 py-2.5 rounded-xl bg-white dark:bg-white/5 border border-slate-300 dark:border-white/15 focus:border-[#DE2027] focus:outline-none text-sm text-slate-900 dark:text-white placeholder-slate-400 transition-colors"
                                />
                            </div>
                        </div>
                        <div className="flex flex-wrap items-center gap-2 pt-2 border-t border-slate-200 dark:border-white/8">
                            <button
                                onClick={() => setSelectedCategory('all')}
                                className={`px-4 py-2 rounded-xl text-xs font-bold transition-all ${
                                    selectedCategory === 'all'
                                        ? 'bg-[#DE2027] text-white shadow-md shadow-red-600/30'
                                        : 'bg-white dark:bg-white/5 text-slate-700 dark:text-slate-300 hover:text-[#DE2027] border border-slate-200 dark:border-white/10'
                                }`}
                            >
                                All Disciplines ({courses.length})
                            </button>
                            {categories.map((cat, idx) => (
                                <button
                                    key={idx}
                                    onClick={() => setSelectedCategory(cat)}
                                    className={`px-4 py-2 rounded-xl text-xs font-bold transition-all ${
                                        selectedCategory === cat
                                            ? 'bg-[#DE2027] text-white shadow-md shadow-red-600/30'
                                            : 'bg-white dark:bg-white/5 text-slate-700 dark:text-slate-300 hover:text-[#DE2027] border border-slate-200 dark:border-white/10'
                                    }`}
                                >
                                    {cat}
                                </button>
                            ))}
                        </div>
                    </div>
                </section>

                {/* ── 5. Course Cards Grid ────────────────────────────────── */}
                <section ref={coursesSectionRef} className="pb-12 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
                    {filteredCourses.length === 0 ? (
                        <div className="text-center py-16 text-slate-400">
                            <BookOpen className="w-12 h-12 mx-auto mb-3 text-slate-400 dark:text-slate-600" />
                            <p className="font-headline font-bold text-lg text-slate-800 dark:text-white">No programs found</p>
                            <p className="text-sm mt-1 text-slate-500">Try a different category or search term.</p>
                        </div>
                    ) : (
                        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            {filteredCourses.map((course) => (
                                <div
                                    key={course.id}
                                    className="gsap-course-card rounded-2xl overflow-hidden border border-red-500/15 dark:border-white/10 bg-white dark:bg-[#141824] hover:border-red-500/40 transition-all flex flex-col justify-between group shadow-sm hover:shadow-xl hover:shadow-red-950/10"
                                >
                                    <div>
                                        <div className="relative h-48 w-full overflow-hidden bg-slate-900">
                                            <img
                                                src={course.thumbnail_path || 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?q=80&w=800&auto=format&fit=crop'}
                                                alt={course.name}
                                                className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                            />
                                            <div className="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-black/20" />
                                            <span className="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[10px] font-bold bg-black/70 backdrop-blur-md text-white border border-white/15">
                                                {course.category}
                                            </span>
                                            {course.meta?.badge && (
                                                <span className="absolute top-3 right-3 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-[#DE2027] text-white shadow-md">
                                                    {course.meta.badge}
                                                </span>
                                            )}
                                            <div className="absolute bottom-3 left-3 flex items-center gap-1.5 text-[11px] text-slate-200 bg-black/70 px-2.5 py-1 rounded-md backdrop-blur-md">
                                                <Clock className="w-3 h-3 text-[#DE2027]" />
                                                <span>{course.duration_months} Months • {course.mode?.toUpperCase()}</span>
                                            </div>
                                        </div>
                                        <div className="p-5 space-y-3">
                                            <div className="flex items-center justify-between text-xs">
                                                <div className="flex items-center gap-1 text-[#F59E0B] dark:text-[#FACC15] font-bold">
                                                    <Star className="w-3.5 h-3.5 fill-current text-current" />
                                                    <span className="text-slate-900 dark:text-white">{course.meta?.rating || '4.95'}</span>
                                                    <span className="text-slate-400 font-normal">({course.meta?.reviews_count || '350+'})</span>
                                                </div>
                                                <span className="text-emerald-600 dark:text-emerald-400 font-bold">{course.meta?.enrolled_count || '500+'} Enrolled</span>
                                            </div>
                                            <h3 className="font-headline font-bold text-lg text-slate-900 dark:text-white group-hover:text-[#DE2027] transition-colors line-clamp-2">
                                                {course.name}
                                            </h3>
                                            <p className="text-xs text-slate-600 dark:text-slate-400 line-clamp-2 leading-relaxed">
                                                {course.description}
                                            </p>
                                            {course.meta?.skills && (
                                                <div className="flex flex-wrap gap-1.5 pt-1">
                                                    {course.meta.skills.slice(0, 4).map((sk, idx) => (
                                                        <span key={idx} className="px-2 py-0.5 rounded text-[10px] font-mono bg-slate-100 dark:bg-white/5 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-white/10">
                                                            {sk}
                                                        </span>
                                                    ))}
                                                </div>
                                            )}
                                        </div>
                                    </div>
                                    <div className="p-5 pt-0 border-t border-slate-100 dark:border-white/8 flex items-center justify-between mt-3">
                                        <div>
                                            <div className="text-[10px] text-slate-400 uppercase tracking-wider">Course Fee</div>
                                            <div className="font-headline font-black text-xl text-[#DE2027]">
                                                ₹{Number(course.fee_amount).toLocaleString('en-IN')}
                                            </div>
                                        </div>
                                        <Link
                                            href={`/courses/${course.code || course.id}`}
                                            className="px-4 py-2 rounded-xl bg-[#DE2027] hover:bg-[#BE1218] text-xs font-bold text-white transition-all flex items-center gap-1.5 shadow-md shadow-red-600/20"
                                        >
                                            <span>View Details</span>
                                            <ArrowRight className="w-3.5 h-3.5" />
                                        </Link>
                                    </div>
                                </div>
                            ))}
                        </div>
                    )}
                </section>

                {/* ── 6. Campus Labs Photo Slider ─────────────────────────── */}
                <section className="py-16 bg-[#FFF5F5] dark:bg-[#0E121B] border-t border-b border-red-500/15 relative overflow-hidden">
                    <div className="absolute -top-20 right-0 w-96 h-96 bg-red-500/6 rounded-full blur-3xl pointer-events-none" />
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                        <div className="flex flex-col md:flex-row items-center justify-between gap-6 mb-10">
                            <div>
                                <span className="px-3.5 py-1.5 rounded-full text-xs font-extrabold text-[#DE2027] bg-red-600/10 border border-red-500/20 uppercase tracking-wider flex items-center gap-1.5 w-fit mb-3">
                                    <Camera className="w-3.5 h-3.5 text-[#FACC15]" /> World-Class Infrastructure
                                </span>
                                <h2 className="font-headline font-black text-3xl sm:text-4xl text-slate-900 dark:text-white">
                                    State-of-the-Art Campuses & Super-Labs
                                </h2>
                                <p className="text-sm text-slate-600 dark:text-slate-400 mt-2">Where digital & tech excellence is built with hands-on practice.</p>
                            </div>
                            <div className="flex items-center gap-3 shrink-0">
                                <span className="text-xs font-mono font-bold text-slate-600 dark:text-slate-400 bg-white dark:bg-white/5 px-3 py-1.5 rounded-lg border border-slate-200 dark:border-white/8">
                                    0{campusSlideIdx + 1} / 0{campusSlides.length}
                                </span>
                                <button
                                    onClick={() => setCampusSlideIdx((campusSlideIdx - 1 + campusSlides.length) % campusSlides.length)}
                                    className="w-10 h-10 rounded-xl bg-white dark:bg-white/5 hover:bg-[#DE2027] border border-slate-200 dark:border-white/10 flex items-center justify-center text-slate-800 dark:text-white hover:text-white transition-all shadow-sm"
                                ><ChevronLeft className="w-5 h-5" /></button>
                                <button
                                    onClick={() => setCampusSlideIdx((campusSlideIdx + 1) % campusSlides.length)}
                                    className="w-10 h-10 rounded-xl bg-white dark:bg-white/5 hover:bg-[#DE2027] border border-slate-200 dark:border-white/10 flex items-center justify-center text-slate-800 dark:text-white hover:text-white transition-all shadow-sm"
                                ><ChevronRight className="w-5 h-5" /></button>
                            </div>
                        </div>

                        <div className="rounded-3xl overflow-hidden border border-red-500/15 dark:border-white/12 bg-white dark:bg-[#141824] shadow-xl">
                            <div className="grid grid-cols-1 lg:grid-cols-12">
                                <div className="lg:col-span-7 h-72 sm:h-[380px] relative overflow-hidden bg-slate-900">
                                    <img
                                        src={campusSlides[campusSlideIdx].image}
                                        alt={campusSlides[campusSlideIdx].title}
                                        className="w-full h-full object-cover transition-all duration-700"
                                    />
                                    <div className="absolute inset-0 bg-black/20" />
                                    <span className="absolute top-4 left-4 px-3 py-1.5 rounded-full text-xs font-bold bg-[#DE2027] text-white shadow-lg">
                                        {campusSlides[campusSlideIdx].badge}
                                    </span>
                                </div>
                                <div className="lg:col-span-5 p-8 sm:p-10 space-y-5 flex flex-col justify-between">
                                    <div className="space-y-4">
                                        <span className="text-xs font-bold text-[#DE2027] uppercase tracking-wider flex items-center gap-1.5">
                                            <Compass className="w-3.5 h-3.5" />
                                            {campusSlides[campusSlideIdx].location}
                                        </span>
                                        <h3 className="font-headline font-bold text-2xl sm:text-3xl text-slate-900 dark:text-white leading-tight">
                                            {campusSlides[campusSlideIdx].title}
                                        </h3>
                                        <p className="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                                            {campusSlides[campusSlideIdx].desc}
                                        </p>
                                    </div>
                                    <div className="pt-4 border-t border-slate-200 dark:border-white/8 flex items-center gap-3">
                                        {campusSlides.map((slide, i) => (
                                            <button
                                                key={i}
                                                onClick={() => setCampusSlideIdx(i)}
                                                className={`w-16 h-12 rounded-xl overflow-hidden border-2 transition-all ${
                                                    campusSlideIdx === i
                                                        ? 'border-[#DE2027] scale-105 shadow-md shadow-red-600/30'
                                                        : 'border-slate-200 dark:border-white/10 opacity-60 hover:opacity-100'
                                                }`}
                                            >
                                                <img src={slide.image} alt={slide.title} className="w-full h-full object-cover" />
                                            </button>
                                        ))}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                {/* ── 7. Pillars of Excellence ────────────────────────────── */}
                <section ref={pillarsSectionRef} className="py-20 relative overflow-hidden bg-white dark:bg-[#07090F]">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                        <div className="text-center max-w-2xl mx-auto space-y-4 mb-16">
                            <span className="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-extrabold text-[#DE2027] bg-red-600/10 border border-red-500/25 uppercase tracking-wider">
                                <Award className="w-3.5 h-3.5 text-[#FACC15]" /> Pillars of Excellence
                            </span>
                            <h2 className="font-headline font-black text-3xl sm:text-4xl text-slate-900 dark:text-white">
                                Why Students <span className="text-[#DE2027]">Choose Creatix</span>
                            </h2>
                            <p className="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                                Engineered from the ground up to replace outdated college curriculums with rigorous, industry-grade practical fellowships.
                            </p>
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            {pillars.map((pillar, i) => {
                                const IconComp = pillar.icon;
                                return (
                                    <div key={i} className={`gsap-pillar-card rounded-2xl p-7 border ${pillar.bg} ${pillar.border} hover:scale-[1.02] transition-all space-y-4 shadow-sm`}>
                                        <div className="w-11 h-11 rounded-xl flex items-center justify-center bg-white dark:bg-black/40 border border-red-500/20">
                                            <IconComp className="w-5 h-5" style={{color: pillar.color}} />
                                        </div>
                                        <div>
                                            <h3 className="font-headline font-bold text-lg text-slate-900 dark:text-white mb-2">{pillar.title}</h3>
                                            <p className="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">{pillar.desc}</p>
                                        </div>
                                        <div className="pt-2 text-xs font-bold flex items-center gap-1.5" style={{color: pillar.color}}>
                                            <CheckCircle2 className="w-3.5 h-3.5 text-emerald-500" />
                                            <span>{pillar.badge}</span>
                                        </div>
                                    </div>
                                );
                            })}
                        </div>
                    </div>
                </section>

                {/* ── 8. Roadmap ──────────────────────────────────────────── */}
                <section ref={roadmapSectionRef} className="py-20 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
                    <div className="rounded-3xl border border-red-500/20 dark:border-white/10 bg-[#FFF8F8] dark:bg-[#141824] shadow-xl overflow-hidden">
                        {/* Top accent line */}
                        <div className="h-1.5 bg-[#DE2027]" />

                        <div className="p-8 sm:p-12 space-y-10">
                            <div className="flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                                <div>
                                    <span className="text-xs font-extrabold text-[#DE2027] uppercase tracking-wider block mb-2">
                                        Structured Learning Blueprint
                                    </span>
                                    <h2 className="font-headline font-black text-2xl sm:text-3xl text-slate-900 dark:text-white">
                                        Your Pathway: Beginner → Job Ready Professional
                                    </h2>
                                </div>
                                <Link
                                    href="/admissions"
                                    className="px-5 py-2.5 rounded-xl bg-[#DE2027] hover:bg-[#BE1218] text-xs font-bold text-white flex items-center gap-2 shrink-0 transition-all shadow-md shadow-red-600/25"
                                >
                                    <span>Apply for Admission</span>
                                    <ArrowRight className="w-3.5 h-3.5 text-white" />
                                </Link>
                            </div>

                            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                                {pathways.map((step, idx) => (
                                    <div
                                        key={idx}
                                        onClick={() => setActivePathway(idx)}
                                        className={`gsap-roadmap-step p-6 rounded-2xl border transition-all cursor-pointer space-y-4 ${
                                            activePathway === idx
                                                ? 'bg-white dark:bg-red-950/20 border-[#DE2027] shadow-lg shadow-red-600/15'
                                                : 'bg-white/80 dark:bg-white/5 border-slate-200 dark:border-white/8 hover:border-red-400'
                                        }`}
                                    >
                                        <div className="flex items-center justify-between">
                                            <span className="text-[11px] font-mono font-bold text-[#DE2027] bg-red-600/15 px-2.5 py-1 rounded-lg">
                                                {step.badge}
                                            </span>
                                            <div className={`w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold ${activePathway === idx ? 'bg-[#DE2027] text-white' : 'bg-slate-200 dark:bg-white/10 text-slate-600 dark:text-slate-400'}`}>
                                                {idx + 1}
                                            </div>
                                        </div>
                                        <h3 className="font-headline font-bold text-base text-slate-900 dark:text-white">{step.title}</h3>
                                        <p className="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">{step.desc}</p>
                                        <div className="pt-2 border-t border-slate-200 dark:border-white/8 space-y-1.5">
                                            {step.skills.map((s, i) => (
                                                <div key={i} className="text-[11px] text-slate-700 dark:text-slate-300 flex items-center gap-1.5">
                                                    <CheckCircle2 className="w-3 h-3 text-emerald-500 shrink-0" />
                                                    <span>{s}</span>
                                                </div>
                                            ))}
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </div>
                </section>

                {/* ── 9. Mentors & Faculty ────────────────────────────────── */}
                <section ref={mentorsSectionRef} className="py-20 relative overflow-hidden bg-white dark:bg-[#07090F]">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                        <div className="text-center max-w-2xl mx-auto space-y-4 mb-14">
                            <span className="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-extrabold text-[#DE2027] bg-red-600/10 border border-red-500/25 uppercase tracking-wider">
                                <Users className="w-3.5 h-3.5 text-[#DE2027]" /> Faculty & Mentorship
                            </span>
                            <h2 className="font-headline font-black text-3xl sm:text-4xl text-slate-900 dark:text-white">
                                Learn From <span className="text-[#DE2027]">Industry Practitioners</span>
                            </h2>
                            <p className="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                                Our instructors don't just teach theory. They have years of field experience building real client campaigns, software systems, and design portfolios.
                            </p>
                        </div>

                        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                            {mentors.map((m, idx) => (
                                <div key={idx} className="gsap-mentor-card rounded-2xl overflow-hidden border border-red-500/15 dark:border-white/10 bg-[#FFF8F8] dark:bg-[#141824] hover:border-red-500/40 transition-all p-6 text-center space-y-4 shadow-sm hover:shadow-lg">
                                    <div className="relative w-24 h-24 mx-auto">
                                        <div className="w-full h-full rounded-full overflow-hidden border-2 border-[#DE2027] shadow-md">
                                            <img src={m.image} alt={m.name} className="w-full h-full object-cover" />
                                        </div>
                                    </div>
                                    <div>
                                        <h3 className="font-headline font-bold text-lg text-slate-900 dark:text-white">{m.name}</h3>
                                        <p className="text-xs text-[#DE2027] font-semibold mt-1">{m.role}</p>
                                        <p className="text-[11px] text-slate-500 dark:text-slate-400 mt-1">{m.experience}</p>
                                    </div>
                                    <div className="flex flex-wrap justify-center gap-1.5 pt-2 border-t border-slate-200 dark:border-white/8">
                                        {m.tags.map((t, i) => (
                                            <span key={i} className="px-2 py-0.5 rounded text-[10px] font-mono bg-white dark:bg-white/5 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-white/10">
                                                {t}
                                            </span>
                                        ))}
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>
                </section>

                {/* ── 10. Testimonials Carousel ───────────────────────────── */}
                <section className="py-20 bg-[#FFF5F5] dark:bg-[#0B0E14] border-t border-b border-red-500/15">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div className="flex flex-col md:flex-row items-center justify-between gap-6 mb-12">
                            <div>
                                <span className="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-extrabold text-[#DE2027] bg-red-600/10 border border-red-500/25 uppercase tracking-wider mb-3">
                                    <Star className="w-3.5 h-3.5 text-[#FACC15] fill-[#FACC15]" /> Alumni Success Stories
                                </span>
                                <h2 className="font-headline font-black text-3xl sm:text-4xl text-slate-900 dark:text-white">
                                    Student Reviews & Testimonials
                                </h2>
                            </div>
                            <div className="flex items-center gap-2">
                                <button
                                    onClick={() => setTestimonialIdx((testimonialIdx - 1 + displayTestimonials.length) % displayTestimonials.length)}
                                    className="w-10 h-10 rounded-xl bg-white dark:bg-white/5 hover:bg-[#DE2027] hover:text-white border border-slate-200 dark:border-white/10 flex items-center justify-center text-slate-800 dark:text-white transition-all shadow-sm"
                                ><ChevronLeft className="w-5 h-5" /></button>
                                <button
                                    onClick={() => setTestimonialIdx((testimonialIdx + 1) % displayTestimonials.length)}
                                    className="w-10 h-10 rounded-xl bg-white dark:bg-white/5 hover:bg-[#DE2027] hover:text-white border border-slate-200 dark:border-white/10 flex items-center justify-center text-slate-800 dark:text-white transition-all shadow-sm"
                                ><ChevronRight className="w-5 h-5" /></button>
                            </div>
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                            {displayTestimonials.map((t, idx) => (
                                <div
                                    key={idx}
                                    className={`rounded-2xl p-7 border flex flex-col justify-between space-y-5 transition-all shadow-sm ${
                                        testimonialIdx === idx
                                            ? 'border-red-500/40 bg-white dark:bg-[#141824] shadow-xl shadow-red-600/10 scale-[1.02]'
                                            : 'border-slate-200 dark:border-white/8 bg-white dark:bg-[#141824]/90 opacity-90'
                                    }`}
                                >
                                    <div className="space-y-4">
                                        <Quote className="w-7 h-7 text-[#DE2027] opacity-60" />
                                        <p className="text-sm text-slate-700 dark:text-slate-300 italic leading-relaxed">"{t.content}"</p>
                                    </div>
                                    <div>
                                        <div className="pt-4 border-t border-slate-200 dark:border-white/8 flex items-center gap-3">
                                            <img src={t.image} alt={t.name} className="w-12 h-12 rounded-full object-cover border-2 border-[#DE2027]" />
                                            <div>
                                                <h4 className="font-headline font-bold text-sm text-slate-900 dark:text-white">{t.name}</h4>
                                                <p className="text-[11px] text-slate-500">{t.role}</p>
                                                <span className="text-[11px] font-bold text-[#DE2027]">{t.package}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            ))}
                        </div>

                        {/* Dots */}
                        <div className="flex items-center justify-center gap-2 mt-8">
                            {displayTestimonials.map((_, i) => (
                                <button
                                    key={i}
                                    onClick={() => setTestimonialIdx(i)}
                                    className={`h-1.5 rounded-full transition-all ${testimonialIdx === i ? 'w-8 bg-[#DE2027]' : 'w-3 bg-slate-300 dark:bg-white/20'}`}
                                />
                            ))}
                        </div>
                    </div>
                </section>

                {/* ── 11. FAQ Accordion ───────────────────────────────────── */}
                <section className="py-20 px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto">
                    <div className="text-center space-y-3 mb-12">
                        <span className="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-extrabold text-[#DE2027] bg-red-600/10 border border-red-500/25 uppercase tracking-wider">
                            <HelpCircle className="w-3.5 h-3.5" /> Common Inquiries
                        </span>
                        <h2 className="font-headline font-black text-3xl sm:text-4xl text-slate-900 dark:text-white">Frequently Asked Questions</h2>
                    </div>
                    <div className="space-y-3">
                        {displayFaqs.map((faq, index) => (
                            <div key={index} className="rounded-xl border border-slate-200 dark:border-white/8 bg-white dark:bg-[#141824] overflow-hidden transition-all shadow-sm">
                                <button
                                    onClick={() => setOpenFaq(openFaq === index ? null : index)}
                                    className="w-full px-6 py-4 text-left font-headline font-semibold text-sm text-slate-900 dark:text-white flex items-center justify-between hover:text-[#DE2027] transition-colors"
                                >
                                    <span>{faq.q}</span>
                                    <ChevronDown className={`w-4 h-4 text-[#DE2027] transition-transform duration-300 shrink-0 ml-4 ${openFaq === index ? 'rotate-180' : ''}`} />
                                </button>
                                {openFaq === index && (
                                    <div className="px-6 pb-5 text-sm text-slate-600 dark:text-slate-300 leading-relaxed border-t border-slate-100 dark:border-white/5 pt-3">
                                        {faq.a}
                                    </div>
                                )}
                            </div>
                        ))}
                    </div>
                </section>

                {/* ── 12. CTA Banner ──────────────────────────────────────── */}
                <section className="py-16 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
                    <div className="relative rounded-3xl overflow-hidden p-10 sm:p-16 text-center space-y-6 border border-red-500/25 bg-[#0B0E14] text-white">
                        {/* Ambient Glows */}
                        <div className="absolute top-0 right-0 w-80 h-80 bg-red-600/15 rounded-full blur-3xl pointer-events-none" />
                        <div className="absolute bottom-0 left-0 w-80 h-80 bg-[#FACC15]/10 rounded-full blur-3xl pointer-events-none" />

                        <div className="relative z-10 space-y-6">
                            <span className="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-xs font-bold text-[#DE2027] bg-red-600/20 border border-red-500/30">
                                <Sparkles className="w-3.5 h-3.5 text-[#FACC15]" /> Book Your 1:1 Counseling — Free
                            </span>
                            <h2 className="font-headline font-black text-3xl sm:text-5xl text-white max-w-3xl mx-auto leading-tight">
                                Ready to Build Your <span className="text-[#DE2027]">Career in Tech & AI?</span>
                            </h2>
                            <p className="text-sm sm:text-base text-slate-300 max-w-xl mx-auto leading-relaxed">
                                Speak with our academic advisors at Mansarovar or Pratap Nagar campus, review customized syllabus modules, and schedule your free demo class today.
                            </p>
                            <div className="flex flex-wrap justify-center gap-4 pt-2">
                                <button
                                    onClick={() => {
                                        const btn = document.querySelector('button[title="Book Free Demo"]');
                                        if (btn) btn.click();
                                    }}
                                    className="px-8 py-4 rounded-xl bg-[#DE2027] hover:bg-[#BE1218] font-bold text-sm text-white shadow-xl shadow-red-600/30 active:scale-95 transition-all flex items-center gap-2"
                                >
                                    <PhoneCall className="w-4 h-4 text-[#FACC15]" />
                                    <span>Request Free Counselor Call</span>
                                </button>
                                <Link
                                    href="/courses"
                                    className="px-8 py-4 rounded-xl bg-white/10 hover:bg-white/15 border border-[#FACC15]/40 text-[#FACC15] font-bold text-sm transition-all flex items-center gap-2"
                                >
                                    <span>Browse All Programs</span>
                                    <ArrowRight className="w-4 h-4" />
                                </Link>
                            </div>
                        </div>
                    </div>
                </section>

            </div>
        </PublicLayout>
    );
}
