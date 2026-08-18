import React, { useState } from 'react';
import { Head, Link } from '@inertiajs/react';
import PublicLayout from '@/Layouts/PublicLayout';
import { 
    Search, 
    Filter, 
    Clock, 
    Star, 
    ArrowRight, 
    Sparkles, 
    CheckCircle2, 
    ShieldCheck, 
    SlidersHorizontal,
    BookOpen,
    Flame,
    X
} from 'lucide-react';

export default function Courses({ courses = [], categories = [], filters = {} }) {
    const [search, setSearch] = useState(filters.search || '');
    const [selectedCategory, setSelectedCategory] = useState(filters.category || 'all');
    const [selectedMode, setSelectedMode] = useState(filters.mode || 'all');
    const [sortBy, setSortBy] = useState(filters.sort || 'popular');

    // Filter and Sort Courses
    const filteredCourses = courses.filter(course => {
        const matchesSearch = !search || 
            course.name.toLowerCase().includes(search.toLowerCase()) ||
            course.description?.toLowerCase().includes(search.toLowerCase()) ||
            course.category?.toLowerCase().includes(search.toLowerCase());
        
        const matchesCategory = selectedCategory === 'all' || course.category === selectedCategory;
        const matchesMode = selectedMode === 'all' || course.mode === selectedMode;

        return matchesSearch && matchesCategory && matchesMode;
    }).sort((a, b) => {
        if (sortBy === 'price_low') return Number(a.fee_amount) - Number(b.fee_amount);
        if (sortBy === 'price_high') return Number(b.fee_amount) - Number(a.fee_amount);
        if (sortBy === 'duration') return Number(a.duration_months) - Number(b.duration_months);
        if (sortBy === 'rating') return (Number(b.meta?.rating) || 0) - (Number(a.meta?.rating) || 0);
        return 0; // Default popular order
    });

    const resetFilters = () => {
        setSearch('');
        setSelectedCategory('all');
        setSelectedMode('all');
        setSortBy('popular');
    };

    return (
        <PublicLayout>
            <Head title="Explore Career Courses & Specializations | Creatix Institute" />

            {/* Header Banner */}
            <section className="relative py-16 bg-[#FFF5F5] dark:bg-[#0B0E14] border-b border-red-500/15 overflow-hidden">
                <div className="absolute top-0 right-1/4 w-96 h-96 bg-red-600/8 rounded-full blur-3xl pointer-events-none"></div>

                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                    <div className="max-w-3xl space-y-4">
                        <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold text-[#DE2027] bg-red-600/15 border border-red-500/25">
                            <Sparkles className="w-3.5 h-3.5 text-[#FACC15]" /> Industry-Accredited Curriculums
                        </span>
                        <h1 className="font-headline font-black text-3xl sm:text-5xl text-slate-900 dark:text-white tracking-tight">
                            Explore Career Programs
                        </h1>
                        <p className="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed">
                            Discover practical skill development programs in Digital Marketing, Video Editing, Full Stack Development, and AI with expert mentorship and 100% placement support.
                        </p>
                    </div>
                </div>
            </section>

            {/* Main Content & Filter Sidebar */}
            <section className="py-12 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
                <div className="grid grid-cols-1 lg:grid-cols-4 gap-8">
                    
                    {/* Left Filter Sidebar */}
                    <div className="lg:col-span-1 space-y-6">
                        <div className="rounded-2xl p-6 border border-red-500/15 dark:border-white/10 bg-white dark:bg-[#141824] sticky top-28 space-y-6 shadow-sm">
                            
                            <div className="flex items-center justify-between pb-4 border-b border-slate-200 dark:border-white/10">
                                <div className="flex items-center gap-2 font-headline font-bold text-slate-900 dark:text-white text-base">
                                    <SlidersHorizontal className="w-4 h-4 text-[#DE2027]" />
                                    <span>Filter Tracks</span>
                                </div>
                                {(search || selectedCategory !== 'all' || selectedMode !== 'all' || sortBy !== 'popular') && (
                                    <button 
                                        onClick={resetFilters}
                                        className="text-xs text-[#DE2027] hover:underline font-bold flex items-center gap-1"
                                    >
                                        <X className="w-3 h-3" /> Reset
                                    </button>
                                )}
                            </div>

                            {/* Search Box */}
                            <div>
                                <label className="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-2">Search</label>
                                <div className="relative">
                                    <Search className="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" />
                                    <input 
                                        type="text"
                                        value={search}
                                        onChange={e => setSearch(e.target.value)}
                                        placeholder="Search by keywords..."
                                        className="w-full pl-9 pr-3.5 py-2 rounded-xl bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-white/15 focus:border-[#DE2027] text-xs text-slate-900 dark:text-white placeholder-slate-400 outline-none"
                                    />
                                </div>
                            </div>

                            {/* Categories */}
                            <div>
                                <label className="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-2">Category</label>
                                <div className="space-y-1.5">
                                    <button
                                        onClick={() => setSelectedCategory('all')}
                                        className={`w-full px-3 py-2 rounded-xl text-left text-xs font-semibold flex items-center justify-between transition-all ${
                                            selectedCategory === 'all'
                                                ? 'bg-[#DE2027] text-white shadow-md shadow-red-600/30'
                                                : 'text-slate-600 dark:text-slate-400 hover:text-[#DE2027] hover:bg-red-50 dark:hover:bg-white/5'
                                        }`}
                                    >
                                        <span>All Categories</span>
                                        <span className="text-[10px] font-mono">{courses.length}</span>
                                    </button>
                                    {categories.map((cat, i) => {
                                        const count = courses.filter(c => c.category === cat).length;
                                        return (
                                            <button
                                                key={i}
                                                onClick={() => setSelectedCategory(cat)}
                                                className={`w-full px-3 py-2 rounded-xl text-left text-xs font-semibold flex items-center justify-between transition-all ${
                                                    selectedCategory === cat
                                                        ? 'bg-[#DE2027] text-white shadow-md shadow-red-600/30'
                                                        : 'text-slate-600 dark:text-slate-400 hover:text-[#DE2027] hover:bg-red-50 dark:hover:bg-white/5'
                                                }`}
                                            >
                                                <span>{cat}</span>
                                                <span className="text-[10px] font-mono opacity-80">{count}</span>
                                            </button>
                                        );
                                    })}
                                </div>
                            </div>

                            {/* Mode Filter */}
                            <div>
                                <label className="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-2">Delivery Mode</label>
                                <div className="grid grid-cols-3 gap-2">
                                    {[
                                        { key: 'all', label: 'All' },
                                        { key: 'hybrid', label: 'Hybrid' },
                                        { key: 'online', label: 'Online' },
                                    ].map((m) => (
                                        <button
                                            key={m.key}
                                            onClick={() => setSelectedMode(m.key)}
                                            className={`py-2 px-1 rounded-xl text-center text-xs font-bold transition-all border ${
                                                selectedMode === m.key
                                                    ? 'bg-[#DE2027] border-[#DE2027] text-white shadow-sm'
                                                    : 'bg-slate-50 dark:bg-white/5 border-slate-200 dark:border-white/10 text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'
                                            }`}
                                        >
                                            {m.label}
                                        </button>
                                    ))}
                                </div>
                            </div>

                            {/* Sort Options */}
                            <div>
                                <label className="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-2">Sort By</label>
                                <select 
                                    value={sortBy}
                                    onChange={e => setSortBy(e.target.value)}
                                    className="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-[#131926] border border-slate-200 dark:border-white/15 focus:border-[#DE2027] text-xs text-slate-900 dark:text-white outline-none"
                                >
                                    <option value="popular">Most Popular & Recommended</option>
                                    <option value="rating">Highest Rated</option>
                                    <option value="price_low">Price: Low to High</option>
                                    <option value="price_high">Price: High to Low</option>
                                    <option value="duration">Shortest Duration</option>
                                </select>
                            </div>

                        </div>
                    </div>

                    {/* Right Course Cards Listing */}
                    <div className="lg:col-span-3 space-y-6">
                        
                        {/* Results Count Bar */}
                        <div className="flex items-center justify-between text-xs text-slate-500 pb-2">
                            <span>Showing <strong className="text-slate-900 dark:text-white">{filteredCourses.length}</strong> available programs</span>
                            <span className="text-emerald-600 dark:text-emerald-400 font-semibold flex items-center gap-1">
                                <CheckCircle2 className="w-3.5 h-3.5" /> 100% Placement Assurance
                            </span>
                        </div>

                        {filteredCourses.length === 0 ? (
                            <div className="rounded-2xl p-12 text-center space-y-4 border border-red-500/15 bg-white dark:bg-[#141824] shadow-sm">
                                <BookOpen className="w-12 h-12 text-slate-400 mx-auto" />
                                <h3 className="font-headline font-bold text-lg text-slate-900 dark:text-white">No courses match your filter</h3>
                                <p className="text-xs text-slate-500 max-w-sm mx-auto">
                                    Try clearing your search terms or selecting a different category to see all available tracks.
                                </p>
                                <button 
                                    onClick={resetFilters}
                                    className="px-5 py-2.5 rounded-xl bg-[#DE2027] font-bold text-xs text-white shadow-md shadow-red-600/25"
                                >
                                    Reset Filters
                                </button>
                            </div>
                        ) : (
                            <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                                {filteredCourses.map((course) => (
                                    <div 
                                        key={course.id}
                                        className="rounded-2xl overflow-hidden border border-red-500/15 dark:border-white/10 bg-white dark:bg-[#141824] hover:border-red-500/40 transition-all flex flex-col justify-between group shadow-sm hover:shadow-xl hover:shadow-red-950/10"
                                    >
                                        <div>
                                            {/* Image & Header */}
                                            <div className="relative h-44 w-full overflow-hidden bg-slate-900">
                                                <img 
                                                    src={course.thumbnail_path || 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?q=80&w=800&auto=format&fit=crop'} 
                                                    alt={course.name}
                                                    className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                                />
                                                <div className="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-black/30"></div>
                                                
                                                <span className="absolute top-3 left-3 px-3 py-1 rounded-full text-[10px] font-bold bg-black/70 backdrop-blur-md text-white border border-white/20">
                                                    {course.category}
                                                </span>

                                                {course.meta?.badge && (
                                                    <span className="absolute top-3 right-3 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-[#DE2027] text-white shadow-md">
                                                        {course.meta.badge}
                                                    </span>
                                                )}

                                                <div className="absolute bottom-3 left-3 flex items-center gap-1.5 text-[11px] text-slate-200 bg-black/70 px-2.5 py-0.5 rounded-md backdrop-blur-md">
                                                    <Clock className="w-3 h-3 text-[#DE2027]" />
                                                    <span>{course.duration_months} Months • {course.total_hours || 200}h Live</span>
                                                </div>
                                            </div>

                                            {/* Info */}
                                            <div className="p-5 space-y-3">
                                                <div className="flex items-center justify-between text-xs text-slate-500">
                                                    <div className="flex items-center gap-1 text-[#F59E0B] dark:text-[#FACC15] font-bold">
                                                        <Star className="w-3.5 h-3.5 fill-current text-current" />
                                                        <span className="text-slate-900 dark:text-white">{course.meta?.rating || '4.95'}</span>
                                                        <span className="text-slate-400 font-normal">({course.meta?.reviews_count || '350+'})</span>
                                                    </div>
                                                    <span className="text-xs font-semibold text-slate-500 uppercase tracking-wider">{course.mode}</span>
                                                </div>

                                                <h3 className="font-headline font-bold text-lg text-slate-900 dark:text-white group-hover:text-[#DE2027] transition-colors line-clamp-2">
                                                    {course.name}
                                                </h3>

                                                <p className="text-xs text-slate-600 dark:text-slate-400 line-clamp-2 leading-relaxed">
                                                    {course.description}
                                                </p>

                                                {course.meta?.skills && (
                                                    <div className="flex flex-wrap gap-1 pt-1">
                                                        {course.meta.skills.slice(0, 4).map((sk, idx) => (
                                                            <span key={idx} className="px-2 py-0.5 rounded text-[10px] font-mono bg-slate-100 dark:bg-white/5 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-white/10">
                                                                {sk}
                                                            </span>
                                                        ))}
                                                    </div>
                                                )}
                                            </div>
                                        </div>

                                        {/* Footer / Fee & CTA */}
                                        <div className="p-5 pt-0 border-t border-slate-100 dark:border-white/10 flex items-center justify-between mt-3">
                                            <div>
                                                <div className="text-[10px] text-slate-400 uppercase tracking-wider">Course Fee</div>
                                                <div className="font-headline font-extrabold text-xl text-[#DE2027]">
                                                    ₹{Number(course.fee_amount).toLocaleString('en-IN')}
                                                </div>
                                            </div>

                                            <Link 
                                                href={`/courses/${course.code || course.id}`}
                                                className="px-4 py-2 rounded-xl bg-[#DE2027] hover:bg-[#BE1218] text-xs font-bold text-white transition-all flex items-center gap-1 shadow-md shadow-red-600/20"
                                            >
                                                <span>Syllabus & Enroll</span>
                                                <ArrowRight className="w-3.5 h-3.5" />
                                            </Link>
                                        </div>

                                    </div>
                                ))}
                            </div>
                        )}

                    </div>

                </div>
            </section>

        </PublicLayout>
    );
}
