import React, { useState, useEffect } from 'react';
import { Link, usePage } from '@inertiajs/react';
import { 
    GraduationCap, 
    BookOpen, 
    Sparkles, 
    Compass, 
    Users, 
    Award, 
    Phone, 
    Sun, 
    Moon, 
    ChevronDown, 
    Search, 
    ArrowRight, 
    ShieldCheck, 
    Layers, 
    Code, 
    Cpu, 
    Cloud, 
    ShieldAlert, 
    Palette, 
    BarChart3, 
    Briefcase,
    X,
    Menu,
    CheckCircle2,
    Calendar,
    Send,
    MapPin,
    Mail,
    Globe
} from 'lucide-react';

export default function PublicLayout({ children }) {
    const { flash = {} } = usePage().props;
    const [theme, setTheme] = useState('dark');
    const [mobileMenuOpen, setMobileMenuOpen] = useState(false);
    const [megaMenuOpen, setMegaMenuOpen] = useState(false);
    const [inquiryModalOpen, setInquiryModalOpen] = useState(false);
    const [inquiryCourse, setInquiryCourse] = useState(null);
    const [formSubmitted, setFormSubmitted] = useState(false);
    const [formData, setFormData] = useState({
        name: '',
        email: '',
        phone: '',
        course_name: '',
        mode: 'hybrid',
        preferred_time: 'Evening (6 PM - 9 PM)',
        message: ''
    });

    useEffect(() => {
        const savedTheme = localStorage.getItem('creatix_theme') || 'dark';
        setTheme(savedTheme);
        if (savedTheme === 'light') {
            document.documentElement.classList.remove('dark');
            document.documentElement.classList.add('light');
        } else {
            document.documentElement.classList.add('dark');
            document.documentElement.classList.remove('light');
        }
    }, []);

    const toggleTheme = () => {
        const nextTheme = theme === 'dark' ? 'light' : 'dark';
        setTheme(nextTheme);
        localStorage.setItem('creatix_theme', nextTheme);
        if (nextTheme === 'light') {
            document.documentElement.classList.remove('dark');
            document.documentElement.classList.add('light');
        } else {
            document.documentElement.classList.add('dark');
            document.documentElement.classList.remove('light');
        }
    };

    const openInquiry = (courseName = '') => {
        setInquiryCourse(courseName);
        setFormData(prev => ({ ...prev, course_name: courseName || 'General Career Counseling' }));
        setInquiryModalOpen(true);
    };

    const handleFormSubmit = (e) => {
        e.preventDefault();
        fetch('/inquiry', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
            },
            body: JSON.stringify(formData)
        }).catch(() => {});
        setFormSubmitted(true);
        setTimeout(() => {
            setFormSubmitted(false);
            setInquiryModalOpen(false);
        }, 2500);
    };

    return (
        <div className="min-h-screen w-full max-w-[100vw] overflow-x-hidden bg-[#FFFFFF] text-slate-900 dark:bg-[#0B0E14] dark:text-slate-100 transition-colors duration-300 relative selection:bg-[#DE2027] selection:text-white">
            
            {/* Top Announcement Bar (Solid Brand Red with Shiny Yellow Highlights) */}
            <div className="w-full overflow-hidden bg-[#DE2027] text-white text-[11px] sm:text-xs font-semibold py-1.5 px-3 text-center relative z-50 flex items-center justify-center gap-2 shadow-md">
                <span className="bg-[#B91C1C] text-[#FACC15] border border-[#FCD34D]/40 px-2.5 py-0.5 rounded-full text-[9px] sm:text-[10px] uppercase tracking-wider font-extrabold flex items-center gap-1 shrink-0 shadow-sm">
                    <Sparkles className="w-3 h-3 text-[#FACC15] animate-spin" /> Admissions Open
                </span>
                <span className="truncate hidden sm:inline text-white font-medium">Fall 2026 Cohorts Starting Soon — Get up to 40% Merit Scholarship via CNAT!</span>
                <span className="sm:hidden text-[10px] text-white">Fall 2026 Batches Open — 40% Scholarship!</span>
                <button 
                    onClick={() => openInquiry('Merit Scholarship Test 2026')}
                    className="text-[#FACC15] hover:text-yellow-100 transition-colors font-extrabold underline underline-offset-2 shrink-0 ml-1"
                >
                    Apply Now &rarr;
                </button>
            </div>

            {/* Main Navigation Bar (Clean single-line layout, zero overflow) */}
            <nav className="sticky top-0 z-40 w-full glass-panel border-b border-red-500/15 dark:border-white/10 dark:bg-[#0B0E14]/95 bg-white/95 backdrop-blur-xl shadow-sm transition-all duration-300">
                <div className="max-w-7xl mx-auto px-3 sm:px-6 h-16 sm:h-20 flex items-center justify-between gap-2 xl:gap-4">
                    
                    {/* Official Creatix Brand Logo */}
                    <Link href="/" className="flex items-center gap-2.5 group shrink-0">
                        {/* Circular Emblem from Logo */}
                        <div className="relative w-9 h-9 sm:w-10 sm:h-10 flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                            <svg className="w-9 h-9 sm:w-10 sm:h-10" viewBox="0 0 100 100" fill="none">
                                <circle cx="50" cy="50" r="42" stroke="#DE2027" strokeWidth="6" strokeDasharray="180 30" strokeLinecap="round" />
                                <circle cx="50" cy="50" r="34" stroke="#FACC15" strokeWidth="3.5" strokeDasharray="70 20 50 20" strokeLinecap="round" />
                                <circle cx="26" cy="22" r="3.5" fill="#FACC15" />
                                <circle cx="75" cy="35" r="3.5" fill="#2B4A92" />
                                <circle cx="76" cy="65" r="3.5" fill="#FACC15" />
                                <text x="50" y="66" textAnchor="middle" fill="#DE2027" fontSize="50" fontWeight="900" fontFamily="Outfit, sans-serif">C</text>
                                <circle cx="50" cy="52" r="4.5" fill="#2B4A92" />
                            </svg>
                        </div>
                        <div>
                            <div className="flex items-center">
                                <span className="font-headline font-black text-lg sm:text-2xl tracking-wider text-[#DE2027]">
                                    CREATIX
                                </span>
                                <span className="text-[#DE2027] font-headline font-extrabold text-[10px] sm:text-xs tracking-widest uppercase ml-1.5 px-1.5 py-0.5 rounded bg-red-500/10 border border-red-500/20">
                                    INSTITUTE
                                </span>
                            </div>
                            <span className="text-[8px] sm:text-[9px] tracking-wider uppercase font-semibold text-slate-500 dark:text-slate-400 block -mt-0.5">
                                Academy of Tech & AI Excellence
                            </span>
                        </div>
                    </Link>

                    {/* Desktop Navigation Links (Strictly single line, compact, zero overflow) */}
                    <div className="hidden lg:flex items-center space-x-0.5 xl:space-x-1 shrink-0 whitespace-nowrap">
                        
                        {/* Mega Menu Trigger */}
                        <div 
                            className="relative"
                            onMouseEnter={() => setMegaMenuOpen(true)}
                            onMouseLeave={() => setMegaMenuOpen(false)}
                        >
                            <button className="flex items-center gap-1 px-2.5 xl:px-3 py-1.5 rounded-lg text-xs xl:text-sm font-semibold text-slate-700 dark:text-slate-200 hover:text-[#DE2027] dark:hover:text-[#DE2027] hover:bg-red-50 dark:hover:bg-white/5 transition-all whitespace-nowrap">
                                <BookOpen className="w-3.5 h-3.5 text-[#DE2027]" />
                                <span>Programs & Tracks</span>
                                <ChevronDown className={`w-3.5 h-3.5 transition-transform duration-200 ${megaMenuOpen ? 'rotate-180 text-[#DE2027]' : 'text-slate-400'}`} />
                            </button>

                            {/* Mega Menu Dropdown Card (Centered to avoid side scroll) */}
                            {megaMenuOpen && (
                                <div className="absolute top-full left-1/2 -translate-x-1/2 w-[760px] max-w-[calc(100vw-2rem)] pt-3 z-50 animate-fade-in">
                                    <div className="glass-card rounded-2xl p-5 shadow-2xl border border-red-500/20 dark:border-white/10 dark:bg-[#141824] bg-white text-slate-900 dark:text-slate-100">
                                        <div className="grid grid-cols-3 gap-5">
                                            
                                            {/* Column 1: Software & AI */}
                                            <div className="space-y-2.5">
                                                <div className="flex items-center gap-1.5 pb-2 border-b border-red-500/20 text-[#DE2027] font-bold text-xs uppercase tracking-wider">
                                                    <Code className="w-3.5 h-3.5" /> Software & AI
                                                </div>
                                                <div className="space-y-1.5">
                                                    <Link href="/courses/FS-NEXT-01" className="block p-2 rounded-xl hover:bg-red-50 dark:hover:bg-white/5 group transition-colors">
                                                        <div className="text-xs font-bold text-slate-800 dark:text-white group-hover:text-[#DE2027] transition-colors flex items-center justify-between">
                                                            <span>Full-Stack MERN</span>
                                                            <span className="text-[9px] bg-red-500/15 text-[#DE2027] px-1.5 py-0.5 rounded font-mono font-bold">HOT</span>
                                                        </div>
                                                        <p className="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5 line-clamp-1">Next.js 15, Node, GenAI</p>
                                                    </Link>
                                                    <Link href="/courses/AI-ML-02" className="block p-2 rounded-xl hover:bg-red-50 dark:hover:bg-white/5 group transition-colors">
                                                        <div className="text-xs font-bold text-slate-800 dark:text-white group-hover:text-[#DE2027] transition-colors flex items-center justify-between">
                                                            <span>AI, ML & Deep Learning</span>
                                                            <span className="text-[9px] bg-yellow-500/20 text-[#B45309] dark:text-[#FACC15] px-1.5 py-0.5 rounded font-mono font-bold">⭐ TOP</span>
                                                        </div>
                                                        <p className="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5 line-clamp-1">PyTorch, LLMs & Transformers</p>
                                                    </Link>
                                                    <Link href="/courses/MOB-DEV-07" className="block p-2 rounded-xl hover:bg-red-50 dark:hover:bg-white/5 group transition-colors">
                                                        <div className="text-xs font-bold text-slate-800 dark:text-white group-hover:text-[#DE2027] transition-colors">
                                                            Mobile Engineering
                                                        </div>
                                                        <p className="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5 line-clamp-1">Flutter & React Native</p>
                                                    </Link>
                                                </div>
                                            </div>

                                            {/* Column 2: Cloud, Cyber & Data */}
                                            <div className="space-y-2.5">
                                                <div className="flex items-center gap-1.5 pb-2 border-b border-red-500/20 text-[#DE2027] font-bold text-xs uppercase tracking-wider">
                                                    <Cloud className="w-3.5 h-3.5" /> Cloud & Security
                                                </div>
                                                <div className="space-y-1.5">
                                                    <Link href="/courses/CLOUD-DEV-03" className="block p-2 rounded-xl hover:bg-red-50 dark:hover:bg-white/5 group transition-colors">
                                                        <div className="text-xs font-bold text-slate-800 dark:text-white group-hover:text-[#DE2027] transition-colors">
                                                            Cloud DevOps & K8s
                                                        </div>
                                                        <p className="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5 line-clamp-1">AWS, Terraform, Docker</p>
                                                    </Link>
                                                    <Link href="/courses/CYBER-SEC-04" className="block p-2 rounded-xl hover:bg-red-50 dark:hover:bg-white/5 group transition-colors">
                                                        <div className="text-xs font-bold text-slate-800 dark:text-white group-hover:text-[#DE2027] transition-colors">
                                                            Cyber Security & SOC
                                                        </div>
                                                        <p className="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5 line-clamp-1">Ethical Hacking & Defense</p>
                                                    </Link>
                                                    <Link href="/courses/DATA-ENG-06" className="block p-2 rounded-xl hover:bg-red-50 dark:hover:bg-white/5 group transition-colors">
                                                        <div className="text-xs font-bold text-slate-800 dark:text-white group-hover:text-[#DE2027] transition-colors">
                                                            Big Data & BI
                                                        </div>
                                                        <p className="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5 line-clamp-1">Snowflake & PySpark</p>
                                                    </Link>
                                                </div>
                                            </div>

                                            {/* Column 3: Design & Leadership */}
                                            <div className="space-y-2.5">
                                                <div className="flex items-center gap-1.5 pb-2 border-b border-red-500/20 text-[#DE2027] font-bold text-xs uppercase tracking-wider">
                                                    <Palette className="w-3.5 h-3.5" /> Design & Product
                                                </div>
                                                <div className="space-y-1.5">
                                                    <Link href="/courses/UIUX-PRO-05" className="block p-2 rounded-xl hover:bg-red-50 dark:hover:bg-white/5 group transition-colors">
                                                        <div className="text-xs font-bold text-slate-800 dark:text-white group-hover:text-[#DE2027] transition-colors">
                                                            UI/UX Product Design
                                                        </div>
                                                        <p className="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5 line-clamp-1">Figma & Design Systems</p>
                                                    </Link>
                                                    <Link href="/courses/PROD-MGMT-08" className="block p-2 rounded-xl hover:bg-red-50 dark:hover:bg-white/5 group transition-colors">
                                                        <div className="text-xs font-bold text-slate-800 dark:text-white group-hover:text-[#DE2027] transition-colors">
                                                            Product Management
                                                        </div>
                                                        <p className="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5 line-clamp-1">PRD, Growth Loops</p>
                                                    </Link>
                                                </div>
                                                <div className="mt-2 p-2.5 rounded-xl bg-red-50 dark:bg-red-950/30 border border-red-500/20 flex items-center justify-between">
                                                    <span className="text-[11px] font-bold text-slate-900 dark:text-white">All 8+ Tracks</span>
                                                    <Link href="/courses" className="text-[11px] font-bold text-[#DE2027] hover:underline flex items-center gap-1">
                                                        View All <ArrowRight className="w-3 h-3" />
                                                    </Link>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            )}
                        </div>

                        <Link href="/courses" className="whitespace-nowrap px-2 xl:px-2.5 py-1.5 rounded-lg text-xs xl:text-sm font-semibold text-slate-700 dark:text-slate-200 hover:text-[#DE2027] dark:hover:text-[#DE2027] hover:bg-red-50 dark:hover:bg-white/5 transition-all">
                            All Courses
                        </Link>
                        <Link href="/admissions" className="whitespace-nowrap px-2 xl:px-2.5 py-1.5 rounded-lg text-xs xl:text-sm font-semibold text-slate-700 dark:text-slate-200 hover:text-[#DE2027] dark:hover:text-[#DE2027] hover:bg-red-50 dark:hover:bg-white/5 transition-all">
                            Admissions & Fees
                        </Link>
                        <Link href="/about" className="whitespace-nowrap px-2 xl:px-2.5 py-1.5 rounded-lg text-xs xl:text-sm font-semibold text-slate-700 dark:text-slate-200 hover:text-[#DE2027] dark:hover:text-[#DE2027] hover:bg-red-50 dark:hover:bg-white/5 transition-all">
                            About Institute
                        </Link>
                        <Link href="/contact" className="whitespace-nowrap px-2 xl:px-2.5 py-1.5 rounded-lg text-xs xl:text-sm font-semibold text-slate-700 dark:text-slate-200 hover:text-[#DE2027] dark:hover:text-[#DE2027] hover:bg-red-50 dark:hover:bg-white/5 transition-all">
                            Campuses & Contact
                        </Link>
                    </div>

                    {/* Right Header Actions (Sleek single-line alignment, zero wrap) */}
                    <div className="flex items-center gap-1.5 sm:gap-2.5 shrink-0 whitespace-nowrap">
                        
                        {/* Theme Toggle Button */}
                        <button 
                            onClick={toggleTheme} 
                            className="p-2 rounded-xl border border-slate-200 dark:border-white/10 hover:border-red-400/40 text-slate-600 dark:text-slate-300 hover:text-[#DE2027] transition-all bg-slate-100 dark:bg-white/5"
                            title={`Switch to ${theme === 'dark' ? 'Light' : 'Dark'} Mode`}
                        >
                            {theme === 'dark' ? (
                                <Sun className="w-4 h-4 text-[#FACC15]" />
                            ) : (
                                <Moon className="w-4 h-4 text-[#DE2027]" />
                            )}
                        </button>

                        {/* Search Icon Shortcut */}
                        <Link 
                            href="/courses"
                            className="p-2 rounded-xl border border-slate-200 dark:border-white/10 hover:border-red-400/40 text-slate-600 dark:text-slate-300 hover:text-[#DE2027] transition-all bg-slate-100 dark:bg-white/5 hidden sm:flex items-center"
                            title="Search Courses"
                        >
                            <Search className="w-4 h-4" />
                        </Link>

                        {/* Solid Brand Red "Book Free Demo" CTA Button */}
                        <button 
                            onClick={() => openInquiry('Header Action')}
                            className="inline-flex items-center justify-center gap-1.5 px-3.5 sm:px-4 py-2 rounded-xl font-bold text-xs whitespace-nowrap text-white bg-[#DE2027] hover:bg-[#BE1218] shadow-md shadow-red-600/25 active:scale-95 transition-all shrink-0"
                        >
                            <Sparkles className="w-3.5 h-3.5 text-[#FACC15]" />
                            <span>Book Free Demo</span>
                        </button>

                        {/* Mobile Menu Hamburger */}
                        <button 
                            onClick={() => setMobileMenuOpen(!mobileMenuOpen)}
                            className="lg:hidden p-2 rounded-xl border border-slate-200 dark:border-white/10 text-slate-700 dark:text-slate-300 bg-slate-100 dark:bg-white/5"
                        >
                            {mobileMenuOpen ? <X className="w-5 h-5" /> : <Menu className="w-5 h-5" />}
                        </button>

                    </div>
                </div>

                {/* Mobile Drawer Menu */}
                {mobileMenuOpen && (
                    <div className="lg:hidden glass-panel border-b border-red-500/20 px-6 py-6 space-y-4 animate-fade-in bg-white dark:bg-[#141824] text-slate-900 dark:text-slate-100">
                        <Link href="/courses" onClick={() => setMobileMenuOpen(false)} className="block py-2 text-base font-bold text-slate-800 dark:text-white hover:text-[#DE2027]">
                            📚 Explore All Courses
                        </Link>
                        <Link href="/admissions" onClick={() => setMobileMenuOpen(false)} className="block py-2 text-base font-bold text-slate-800 dark:text-white hover:text-[#DE2027]">
                            🎓 Admissions & Fees
                        </Link>
                        <Link href="/about" onClick={() => setMobileMenuOpen(false)} className="block py-2 text-base font-bold text-slate-800 dark:text-white hover:text-[#DE2027]">
                            🏛️ About Creatix Institute
                        </Link>
                        <Link href="/contact" onClick={() => setMobileMenuOpen(false)} className="block py-2 text-base font-bold text-slate-800 dark:text-white hover:text-[#DE2027]">
                            📍 Campuses & Contact
                        </Link>
                        <div className="pt-4 border-t border-slate-200 dark:border-white/10 flex flex-col gap-3">
                            <Link href="/login" onClick={() => setMobileMenuOpen(false)} className="text-center py-2.5 rounded-xl border border-red-500/30 font-bold text-sm text-[#DE2027] hover:bg-red-50 dark:hover:bg-white/5">
                                Student / Faculty Portal Login
                            </Link>
                            <button 
                                onClick={() => { setMobileMenuOpen(false); openInquiry('Mobile Drawer'); }}
                                className="w-full py-3 rounded-xl bg-[#DE2027] hover:bg-[#BE1218] font-bold text-sm text-white shadow-lg shadow-red-600/30 flex items-center justify-center gap-2"
                            >
                                <Sparkles className="w-4 h-4 text-[#FACC15]" />
                                <span>Book Free Counseling / Demo</span>
                            </button>
                        </div>
                    </div>
                )}
            </nav>

            {/* Page Content */}
            <main className="w-full overflow-x-hidden">
                {children}
            </main>

            {/* Rich Multi-column Footer */}
            <footer className="relative bg-[#07090F] border-t border-red-500/20 text-slate-400 pt-16 pb-12 overflow-hidden">
                <div className="absolute top-0 left-1/2 -translate-x-1/2 w-3/4 h-32 bg-red-600/10 blur-3xl pointer-events-none"></div>

                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                    <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 pb-12 border-b border-white/10">
                        
                        {/* Column 1: Brand & Bio */}
                        <div className="lg:col-span-2 space-y-4">
                            <div className="flex items-center gap-3">
                                <div className="relative w-10 h-10 flex items-center justify-center shrink-0">
                                    <svg className="w-10 h-10" viewBox="0 0 100 100" fill="none">
                                        <circle cx="50" cy="50" r="42" stroke="#DE2027" strokeWidth="6" strokeDasharray="180 30" strokeLinecap="round" />
                                        <circle cx="50" cy="50" r="34" stroke="#FACC15" strokeWidth="3.5" strokeDasharray="70 20 50 20" strokeLinecap="round" />
                                        <circle cx="26" cy="22" r="3.5" fill="#FACC15" />
                                        <circle cx="75" cy="35" r="3.5" fill="#2B4A92" />
                                        <circle cx="76" cy="65" r="3.5" fill="#FACC15" />
                                        <text x="50" y="66" textAnchor="middle" fill="#DE2027" fontSize="50" fontWeight="900" fontFamily="Outfit, sans-serif">C</text>
                                        <circle cx="50" cy="52" r="4.5" fill="#2B4A92" />
                                    </svg>
                                </div>
                                <div>
                                    <span className="font-headline font-black text-xl text-[#DE2027] tracking-wider">
                                        CREATIX <span className="text-white">INSTITUTE</span>
                                    </span>
                                    <span className="text-[9px] tracking-wider uppercase font-semibold text-slate-400 block">
                                        Academy of Tech & AI Excellence
                                    </span>
                                </div>
                            </div>
                            <p className="text-sm text-slate-400 leading-relaxed max-w-sm">
                                India’s premier next-generation technology coaching institute. Empowering future Software Architects, AI Engineers, Cloud Leaders, and Cybersecurity Defenders with 100% placement-driven industry fellowships.
                            </p>

                            {/* Social Icons Bar */}
                            <div className="pt-2">
                                <p className="text-xs font-bold text-slate-300 uppercase tracking-wider mb-3">Connect With Us</p>
                                <div className="flex items-center gap-3">
                                    {[
                                        { name: 'YouTube', icon: 'smart_display', href: 'https://youtube.com', color: 'hover:text-[#DE2027]' },
                                        { name: 'LinkedIn', icon: 'work', href: 'https://linkedin.com', color: 'hover:text-[#FACC15]' },
                                        { name: 'Twitter', icon: 'tag', href: 'https://twitter.com', color: 'hover:text-[#DE2027]' },
                                        { name: 'Instagram', icon: 'photo_camera', href: 'https://instagram.com', color: 'hover:text-pink-400' },
                                        { name: 'GitHub', icon: 'terminal', href: 'https://github.com', color: 'hover:text-[#FACC15]' },
                                    ].map((s, idx) => (
                                        <a 
                                            key={idx} 
                                            href={s.href} 
                                            target="_blank" 
                                            rel="noreferrer"
                                            className={`w-9 h-9 rounded-lg bg-white/5 border border-white/10 flex items-center justify-center text-slate-300 ${s.color} hover:bg-white/10 hover:border-red-500/40 transition-all`}
                                            title={s.name}
                                        >
                                            <span className="material-symbols-outlined text-[18px]">{s.icon}</span>
                                        </a>
                                    ))}
                                </div>
                            </div>
                        </div>

                        {/* Column 2: Flagship Programs */}
                        <div className="space-y-3">
                            <h4 className="font-headline font-bold text-sm text-white uppercase tracking-wider">Top Programs</h4>
                            <ul className="space-y-2 text-sm">
                                <li><Link href="/courses/FS-NEXT-01" className="hover:text-[#DE2027] transition-colors">Full-Stack MERN & Next.js</Link></li>
                                <li><Link href="/courses/AI-ML-02" className="hover:text-[#DE2027] transition-colors">AI, ML & Generative AI</Link></li>
                                <li><Link href="/courses/CLOUD-DEV-03" className="hover:text-[#DE2027] transition-colors">Cloud DevOps & Kubernetes</Link></li>
                                <li><Link href="/courses/CYBER-SEC-04" className="hover:text-[#DE2027] transition-colors">Cybersecurity & SOC</Link></li>
                                <li><Link href="/courses/DATA-ENG-06" className="hover:text-[#DE2027] transition-colors">Big Data & Snowflake BI</Link></li>
                                <li><Link href="/courses/UIUX-PRO-05" className="hover:text-[#DE2027] transition-colors">UI/UX Product Design</Link></li>
                            </ul>
                        </div>

                        {/* Column 3: Quick Links */}
                        <div className="space-y-3">
                            <h4 className="font-headline font-bold text-sm text-white uppercase tracking-wider">Admissions & Campus</h4>
                            <ul className="space-y-2 text-sm">
                                <li><Link href="/admissions" className="hover:text-[#DE2027] transition-colors">Admission Procedure</Link></li>
                                <li><Link href="/admissions" className="hover:text-[#DE2027] transition-colors">Merit Scholarship Test</Link></li>
                                <li><Link href="/about" className="hover:text-[#DE2027] transition-colors">Faculty & Mentors</Link></li>
                                <li><Link href="/about" className="hover:text-[#DE2027] transition-colors">Placement Records</Link></li>
                                <li><Link href="/contact" className="hover:text-[#DE2027] transition-colors">Campuses (Mansarovar & Pratap Nagar)</Link></li>
                                <li><Link href="/login" className="hover:text-[#DE2027] transition-colors">LMS ERP Portal</Link></li>
                            </ul>
                        </div>

                        {/* Column 4: Contact & Helpline */}
                        <div className="space-y-3">
                            <h4 className="font-headline font-bold text-sm text-white uppercase tracking-wider">Admissions Office</h4>
                            <div className="space-y-2.5 text-xs text-slate-400">
                                <div className="flex items-start gap-2">
                                    <MapPin className="w-4 h-4 text-[#DE2027] shrink-0 mt-0.5" />
                                    <span>Mansarovar Campus: Sector 12, Mansarovar, Jaipur 302020</span>
                                </div>
                                <div className="flex items-center gap-2">
                                    <Phone className="w-4 h-4 text-[#DE2027] shrink-0" />
                                    <span className="font-mono text-slate-200">+91 88548 00811</span>
                                </div>
                                <div className="flex items-center gap-2">
                                    <Mail className="w-4 h-4 text-[#DE2027] shrink-0" />
                                    <span className="text-slate-200">admissions@creatix-institute.com</span>
                                </div>
                            </div>
                            <div className="pt-2">
                                <button 
                                    onClick={() => openInquiry('Counseling Helpline')}
                                    className="w-full py-2 px-3 rounded-lg bg-red-600/15 hover:bg-red-600/25 border border-red-500/30 text-xs font-bold text-[#DE2027] transition-colors flex items-center justify-center gap-1.5"
                                >
                                    <Phone className="w-3.5 h-3.5" />
                                    Request Instant Callback
                                </button>
                            </div>
                        </div>

                    </div>

                    {/* Bottom Accreditation & Copyright */}
                    <div className="pt-8 flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-slate-500">
                        <div className="flex items-center gap-2">
                            <ShieldCheck className="w-4 h-4 text-emerald-400" />
                            <span>ISO 9001:2015 Certified Educational Institute • 95%+ Placement Track Record</span>
                        </div>
                        <div>
                            © 2026 Creatix Institute of Advanced Technologies. All rights reserved.
                        </div>
                        <div className="flex gap-4">
                            <a href="#" className="hover:text-slate-300">Privacy Policy</a>
                            <a href="#" className="hover:text-slate-300">Terms of Admission</a>
                            <a href="#" className="hover:text-slate-300">Refund Policy</a>
                        </div>
                    </div>
                </div>
            </footer>

            {/* Quick Inquire / Demo Booking Modal */}
            {inquiryModalOpen && (
                <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-md animate-fade-in">
                    <div className="glass-card max-w-lg w-full rounded-2xl p-6 sm:p-8 border border-red-500/25 dark:border-white/20 dark:bg-[#141824] bg-white text-slate-900 dark:text-slate-100 shadow-2xl relative">
                        
                        <button 
                            onClick={() => setInquiryModalOpen(false)}
                            className="absolute top-4 right-4 p-2 rounded-xl text-slate-400 hover:text-slate-700 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-white/10 transition-colors"
                        >
                            <X className="w-5 h-5" />
                        </button>

                        {formSubmitted ? (
                            <div className="text-center py-8 space-y-4 animate-scale-up">
                                <div className="w-16 h-16 rounded-full bg-emerald-500/20 text-emerald-500 mx-auto flex items-center justify-center border border-emerald-500/40">
                                    <CheckCircle2 className="w-8 h-8" />
                                </div>
                                <h3 className="font-headline font-bold text-2xl text-slate-900 dark:text-white">Application Received!</h3>
                                <p className="text-sm text-slate-600 dark:text-slate-300 max-w-sm mx-auto">
                                    Thank you, <span className="font-semibold text-slate-900 dark:text-white">{formData.name}</span>! Our senior academic counselor will call you at <span className="font-mono text-[#DE2027] font-bold">{formData.phone}</span> within 15 minutes with free demo access details.
                                </p>
                            </div>
                        ) : (
                            <div>
                                <div className="flex items-center gap-2 text-xs font-extrabold uppercase tracking-wider text-[#DE2027] mb-1">
                                    <Sparkles className="w-3.5 h-3.5 text-[#FACC15]" /> Instant Free Demo Class
                                </div>
                                <h3 className="font-headline font-extrabold text-2xl text-slate-900 dark:text-white">
                                    Start Your Tech Journey
                                </h3>
                                <p className="text-xs text-slate-500 dark:text-slate-400 mb-6">
                                    Get 1:1 career guidance, live classroom walkthrough, and syllabus roadmap.
                                </p>

                                <form onSubmit={handleFormSubmit} className="space-y-4">
                                    <div>
                                        <label className="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Your Full Name *</label>
                                        <input 
                                            type="text" 
                                            required
                                            value={formData.name}
                                            onChange={e => setFormData({ ...formData, name: e.target.value })}
                                            placeholder="e.g. Rahul Sharma"
                                            className="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-white/5 border border-slate-300 dark:border-white/15 focus:border-[#DE2027] focus:ring-1 focus:ring-[#DE2027] text-sm text-slate-900 dark:text-white placeholder-slate-400"
                                        />
                                    </div>

                                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div>
                                            <label className="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Email Address *</label>
                                            <input 
                                                type="email" 
                                                required
                                                value={formData.email}
                                                onChange={e => setFormData({ ...formData, email: e.target.value })}
                                                placeholder="you@email.com"
                                                className="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-white/5 border border-slate-300 dark:border-white/15 focus:border-[#DE2027] focus:ring-1 focus:ring-[#DE2027] text-sm text-slate-900 dark:text-white placeholder-slate-400"
                                            />
                                        </div>
                                        <div>
                                            <label className="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Phone / WhatsApp *</label>
                                            <input 
                                                type="tel" 
                                                required
                                                value={formData.phone}
                                                onChange={e => setFormData({ ...formData, phone: e.target.value })}
                                                placeholder="+91 98765 43210"
                                                className="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-white/5 border border-slate-300 dark:border-white/15 focus:border-[#DE2027] focus:ring-1 focus:ring-[#DE2027] text-sm text-slate-900 dark:text-white placeholder-slate-400 font-mono"
                                            />
                                        </div>
                                    </div>

                                    <div>
                                        <label className="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Target Program / Track</label>
                                        <input 
                                            type="text" 
                                            value={formData.course_name}
                                            onChange={e => setFormData({ ...formData, course_name: e.target.value })}
                                            placeholder="e.g. Full-Stack Web Dev or Digital Marketing"
                                            className="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-white/5 border border-slate-300 dark:border-white/15 focus:border-[#DE2027] focus:ring-1 focus:ring-[#DE2027] text-sm text-slate-900 dark:text-white placeholder-slate-400"
                                        />
                                    </div>

                                    <div className="grid grid-cols-2 gap-4">
                                        <div>
                                            <label className="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Preferred Mode</label>
                                            <select 
                                                value={formData.mode}
                                                onChange={e => setFormData({ ...formData, mode: e.target.value })}
                                                className="w-full px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-[#131926] border border-slate-300 dark:border-white/15 focus:border-[#DE2027] text-xs text-slate-900 dark:text-white"
                                            >
                                                <option value="hybrid">Hybrid (Online + Offline Labs)</option>
                                                <option value="online">100% Online Live Classes</option>
                                                <option value="offline">Classroom (Jaipur Campus)</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label className="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Preferred Slot</label>
                                            <select 
                                                value={formData.preferred_time}
                                                onChange={e => setFormData({ ...formData, preferred_time: e.target.value })}
                                                className="w-full px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-[#131926] border border-slate-300 dark:border-white/15 focus:border-[#DE2027] text-xs text-slate-900 dark:text-white"
                                            >
                                                <option value="Evening (6 PM - 9 PM)">Evening (6 PM - 9 PM)</option>
                                                <option value="Morning (9 AM - 12 PM)">Morning (9 AM - 12 PM)</option>
                                                <option value="Weekend Special">Weekend Special (Sat & Sun)</option>
                                            </select>
                                        </div>
                                    </div>

                                    <button 
                                        type="submit"
                                        className="w-full py-3.5 rounded-xl bg-[#DE2027] hover:bg-[#BE1218] font-bold text-sm text-white shadow-xl shadow-red-600/30 flex items-center justify-center gap-2 mt-4 active:scale-98 transition-all"
                                    >
                                        <Send className="w-4 h-4" />
                                        <span>Confirm Demo Class & Counseling</span>
                                    </button>

                                    <p className="text-[11px] text-center text-slate-500">
                                        🔒 Zero spam guarantee. Your details are safe with Creatix Institute.
                                    </p>
                                </form>
                            </div>
                        )}

                    </div>
                </div>
            )}

        </div>
    );
}
