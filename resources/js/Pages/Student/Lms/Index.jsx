import React, { useState } from 'react';
import { Link } from '@inertiajs/react';
import StudentLayout from '@/Layouts/StudentLayout';

// ─── Helpers ────────────────────────────────────────────────────────────────
const COLOR_MAP = {
    indigo:  { bg: 'bg-indigo-500/15',  border: 'border-indigo-500/30',  text: 'text-indigo-400',  ring: 'bg-indigo-500',  bar: 'bg-indigo-500' },
    cyan:    { bg: 'bg-cyan-500/15',    border: 'border-cyan-500/30',    text: 'text-cyan-400',    ring: 'bg-cyan-500',    bar: 'bg-cyan-500' },
    violet:  { bg: 'bg-violet-500/15',  border: 'border-violet-500/30',  text: 'text-violet-400',  ring: 'bg-violet-500',  bar: 'bg-violet-500' },
    emerald: { bg: 'bg-emerald-500/15', border: 'border-emerald-500/30', text: 'text-emerald-400', ring: 'bg-emerald-500', bar: 'bg-emerald-500' },
};

const LEVEL_BADGE = {
    Beginner:     'bg-emerald-500/15 text-emerald-400 border-emerald-500/30',
    Intermediate: 'bg-amber-500/15   text-amber-400   border-amber-500/30',
    Advanced:     'bg-red-500/15     text-red-400     border-red-500/30',
};

function StatusPill({ completed, total, inprogress }) {
    if (completed === total) return <span className="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 flex items-center gap-1"><span className="material-symbols-outlined text-[12px]">check_circle</span>Completed</span>;
    if (inprogress > 0)      return <span className="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500/20 text-amber-400 border border-amber-500/30 flex items-center gap-1"><span className="material-symbols-outlined text-[12px]">pending</span>In Progress</span>;
    return                          <span className="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-500/20 text-slate-400 border border-slate-600/30">Not Started</span>;
}

function CourseCard({ course }) {
    const c = COLOR_MAP[course.color] ?? COLOR_MAP.indigo;
    const lockPct = course.progress_pct;

    return (
        <div className={`relative bg-[#0F172A] border ${c.border} rounded-2xl overflow-hidden group hover:border-opacity-60 hover:shadow-xl transition-all duration-300`}>
            {/* Top accent bar */}
            <div className={`h-1 w-full ${c.ring}`} />

            {/* Card Body */}
            <div className="p-5">
                {/* Header row */}
                <div className="flex items-start justify-between mb-3">
                    <div className="flex items-center gap-3">
                        <div className={`w-11 h-11 rounded-xl ${c.bg} border ${c.border} flex items-center justify-center shrink-0`}>
                            <span className={`material-symbols-outlined ${c.text} text-[22px]`}>menu_book</span>
                        </div>
                        <div>
                            <span className={`text-[10px] font-bold uppercase px-2 py-0.5 rounded ${c.bg} ${c.text} border ${c.border} inline-block mb-1`}>{course.code}</span>
                            <h3 className="text-sm font-bold text-white leading-tight line-clamp-2">{course.title}</h3>
                        </div>
                    </div>
                    <StatusPill completed={course.completed_modules} total={course.total_modules} inprogress={course.inprogress_modules} />
                </div>

                {/* Instructor */}
                <div className="flex items-center gap-1.5 text-slate-400 text-xs mb-3">
                    <span className="material-symbols-outlined text-[15px]">person</span>
                    {course.instructor}
                </div>

                {/* Stats row */}
                <div className="flex items-center gap-4 mb-3 text-xs text-slate-400">
                    <div className="flex items-center gap-1">
                        <span className="material-symbols-outlined text-[14px] text-slate-500">schedule</span>
                        {course.total_hours}h
                    </div>
                    <div className="flex items-center gap-1">
                        <span className="material-symbols-outlined text-[14px] text-slate-500">layers</span>
                        {course.total_modules} Modules
                    </div>
                    <div className="flex items-center gap-1">
                        <span className={`text-[10px] font-semibold px-1.5 py-0.5 rounded border ${LEVEL_BADGE[course.level] ?? ''}`}>{course.level}</span>
                    </div>
                    <div className="flex items-center gap-1 ml-auto">
                        <span className="material-symbols-outlined text-[14px] text-amber-400">star</span>
                        <span className="text-amber-400 font-semibold">{course.rating}</span>
                    </div>
                </div>

                {/* Progress bar */}
                <div className="mb-3">
                    <div className="flex justify-between items-center mb-1">
                        <span className="text-[10px] text-slate-400 font-semibold uppercase tracking-wider">Progress</span>
                        <span className={`text-[11px] font-bold ${c.text}`}>{lockPct}%</span>
                    </div>
                    <div className="h-1.5 rounded-full bg-slate-800 overflow-hidden">
                        <div
                            className={`h-full rounded-full ${c.bar} transition-all duration-700`}
                            style={{ width: `${lockPct}%` }}
                        />
                    </div>
                    <div className="flex justify-between text-[10px] text-slate-500 mt-1">
                        <span>{course.completed_modules} completed</span>
                        <span>{course.total_modules - course.completed_modules} remaining</span>
                    </div>
                </div>

                {/* CTA */}
                <Link
                    href={`/student/lms/${course.id}`}
                    className={`block w-full text-center py-2.5 rounded-xl text-xs font-bold ${c.bg} ${c.text} border ${c.border} hover:opacity-80 transition-all group-hover:scale-[1.02] duration-200`}
                >
                    {course.progress_pct === 0 ? 'Start Course' : course.progress_pct === 100 ? 'Review Course' : 'Continue Learning'} →
                </Link>
            </div>
        </div>
    );
}

// ─── Overall Stats Banner ────────────────────────────────────────────────────
function StatsBanner({ courses }) {
    const totalCourses  = courses.length;
    const completed     = courses.filter(c => c.completed_modules === c.total_modules).length;
    const inprogress    = courses.filter(c => c.inprogress_modules > 0).length;
    const avgProgress   = Math.round(courses.reduce((s, c) => s + c.progress_pct, 0) / (totalCourses || 1));

    return (
        <div className="bg-gradient-to-r from-indigo-900/40 via-slate-900 to-violet-900/40 border border-indigo-500/20 rounded-2xl p-6 mb-6 relative overflow-hidden">
            <div className="absolute -right-10 -top-10 w-48 h-48 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none" />
            <div className="relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-5">
                <div>
                    <p className="text-xs font-bold text-indigo-400 uppercase tracking-widest mb-1">Learning Management System</p>
                    <h1 className="text-2xl font-bold text-white mb-1">My Enrolled Courses</h1>
                    <p className="text-sm text-slate-400">Track your progress, watch lectures, read PDFs, and take quizzes to unlock the next module.</p>
                </div>
                <div className="grid grid-cols-4 gap-5 shrink-0">
                    {[
                        { label: 'Enrolled', val: totalCourses,  icon: 'school',           col: 'text-indigo-400' },
                        { label: 'Completed',val: completed,      icon: 'check_circle',     col: 'text-emerald-400' },
                        { label: 'Active',   val: inprogress,     icon: 'play_circle',      col: 'text-amber-400' },
                        { label: 'Avg. Progress', val: `${avgProgress}%`, icon: 'trending_up', col: 'text-violet-400' },
                    ].map(s => (
                        <div key={s.label} className="text-center">
                            <span className={`material-symbols-outlined ${s.col} text-[22px]`}>{s.icon}</span>
                            <div className={`text-xl font-bold text-white mt-0.5`}>{s.val}</div>
                            <div className="text-[10px] text-slate-400 uppercase tracking-wider">{s.label}</div>
                        </div>
                    ))}
                </div>
            </div>
        </div>
    );
}

// ─── Main Page ───────────────────────────────────────────────────────────────
export default function LmsIndex({ courses = [] }) {
    const [search, setSearch]     = useState('');
    const [category, setCategory] = useState('All');
    const [filter, setFilter]     = useState('all'); // all | inprogress | completed | notstarted

    const categories = ['All', ...new Set(courses.map(c => c.category))];

    const filtered = courses.filter(c => {
        const matchSearch   = c.title.toLowerCase().includes(search.toLowerCase()) || c.code.toLowerCase().includes(search.toLowerCase()) || c.instructor.toLowerCase().includes(search.toLowerCase());
        const matchCategory = category === 'All' || c.category === category;
        const matchFilter   =
            filter === 'all'        ? true :
            filter === 'inprogress' ? c.inprogress_modules > 0 :
            filter === 'completed'  ? c.completed_modules === c.total_modules :
                                      c.completed_modules === 0 && c.inprogress_modules === 0;
        return matchSearch && matchCategory && matchFilter;
    });

    return (
        <StudentLayout activePage="lms.index" pageTitle="My Courses – LMS">
            <div className="max-w-7xl mx-auto px-4 py-6 space-y-0">
                <StatsBanner courses={courses} />

                {/* Filter Bar */}
                <div className="flex flex-col sm:flex-row gap-3 mb-6">
                    {/* Search */}
                    <div className="relative flex-1">
                        <span className="absolute left-3 top-1/2 -translate-y-1/2 material-symbols-outlined text-slate-500 text-[18px]">search</span>
                        <input
                            type="text"
                            placeholder="Search by course, code, or instructor…"
                            value={search}
                            onChange={e => setSearch(e.target.value)}
                            className="w-full pl-9 pr-4 py-2.5 bg-[#0F172A] border border-slate-700 rounded-xl text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:border-indigo-500/50"
                        />
                    </div>

                    {/* Category */}
                    <select
                        value={category}
                        onChange={e => setCategory(e.target.value)}
                        className="px-3 py-2.5 bg-[#0F172A] border border-slate-700 rounded-xl text-sm text-slate-200 focus:outline-none focus:border-indigo-500/50"
                    >
                        {categories.map(cat => <option key={cat}>{cat}</option>)}
                    </select>

                    {/* Status filter pills */}
                    <div className="flex gap-1.5">
                        {[['all','All'],['inprogress','In Progress'],['completed','Done'],['notstarted','Not Started']].map(([val, label]) => (
                            <button
                                key={val}
                                onClick={() => setFilter(val)}
                                className={`px-3 py-2 rounded-xl text-xs font-semibold transition-all border ${
                                    filter === val
                                        ? 'bg-indigo-500/20 text-indigo-300 border-indigo-500/40'
                                        : 'text-slate-400 border-slate-700 hover:border-slate-600 hover:text-slate-200'
                                }`}
                            >
                                {label}
                            </button>
                        ))}
                    </div>
                </div>

                {/* Course Grid */}
                {filtered.length === 0 ? (
                    <div className="text-center py-20 text-slate-500">
                        <span className="material-symbols-outlined text-[48px] block mb-3">search_off</span>
                        No courses match your filters.
                    </div>
                ) : (
                    <div className="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-2 gap-5">
                        {filtered.map(course => (
                            <CourseCard key={course.id} course={course} />
                        ))}
                    </div>
                )}
            </div>
        </StudentLayout>
    );
}
