import React, { useState } from 'react';
import StudentLayout from '@/Layouts/StudentLayout';
import { Link } from '@inertiajs/react';

const curriculumModules = [
    {
        id: 1,
        title: 'Module 1: HTML5 Semantic Web & Modern CSS3 Layouts',
        category: 'frontend',
        status: 'Completed',
        pct: 100,
        score: '92 / 100',
        topics: ['Semantic Elements', 'Flexbox & CSS Grid', 'Responsive Media Queries', 'Animations & Keyframes'],
        instructor: 'Dr. Priya Sharma',
        completedDate: '15 Dec 2023',
    },
    {
        id: 2,
        title: 'Module 2: JavaScript ES6+ Fundamentals & Async Core',
        category: 'frontend',
        status: 'Completed',
        pct: 100,
        score: '88 / 100',
        topics: ['Closures & Scope', 'Promises & Async/Await', 'DOM Events & Delegation', 'Fetch & Web APIs'],
        instructor: 'Er. Sandeep Verma',
        completedDate: '20 Jan 2024',
    },
    {
        id: 3,
        title: 'Module 3: React.js Architecture & Modern Hooks',
        category: 'frontend',
        status: 'Completed',
        pct: 100,
        score: '95 / 100',
        topics: ['Virtual DOM & JSX', 'Custom Hooks (useFetch, useDebounce)', 'Context API', 'Component Composition'],
        instructor: 'Dr. Priya Sharma',
        completedDate: '28 Feb 2024',
    },
    {
        id: 4,
        title: 'Module 4: Global State Management (Redux Toolkit & Zustand)',
        category: 'frontend',
        status: 'Completed',
        pct: 100,
        score: '90 / 100',
        topics: ['Redux Slices & Thunks', 'RTK Query Caching', 'Zustand Store Patterns', 'DevTools Profiling'],
        instructor: 'Dr. Priya Sharma',
        completedDate: '15 Apr 2024',
    },
    {
        id: 5,
        title: 'Module 5: TypeScript for Scalable Frontend Apps',
        category: 'frontend',
        status: 'Completed',
        pct: 100,
        score: '94 / 100',
        topics: ['Generics & Interfaces', 'Type Narrowing & Guards', 'React Props Typing', 'Strict Config Setup'],
        instructor: 'Er. Sandeep Verma',
        completedDate: '30 May 2024',
    },
    {
        id: 6,
        title: 'Module 6: Node.js Core, Streams & Express.js REST APIs',
        category: 'backend',
        status: 'Completed',
        pct: 100,
        score: '89 / 100',
        topics: ['Event Loop & Buffers', 'Express Middleware Pipeline', 'JWT Auth & Security', 'Error Handling Framework'],
        instructor: 'Prof. Anil Gupta',
        completedDate: '10 Jul 2024',
    },
    {
        id: 7,
        title: 'Module 7: MongoDB, Mongoose & Document Modeling',
        category: 'backend',
        status: 'Completed',
        pct: 100,
        score: '91 / 100',
        topics: ['Aggregation Pipelines', 'Indexing & Query Performance', 'Schema Hooks', 'Transactions & ACID'],
        instructor: 'Prof. Anil Gupta',
        completedDate: '05 Aug 2024',
    },
    {
        id: 8,
        title: 'Module 8: PostgreSQL, Relational DBs & Prisma ORM',
        category: 'backend',
        status: 'Completed',
        pct: 100,
        score: '93 / 100',
        topics: ['SQL Joins & Normalization', 'Prisma Schema & Migrations', 'Stored Procedures', 'Connection Pooling'],
        instructor: 'Prof. Anil Gupta',
        completedDate: '20 Aug 2024',
    },
    {
        id: 9,
        title: 'Module 9: Full Stack Full-Cycle Capstone Integration',
        category: 'backend',
        status: 'In Progress',
        pct: 65,
        score: 'Under Evaluation',
        topics: ['Next.js 14 App Router', 'Server Actions & SSR', 'OAuth 2.0 & Stripe', 'Realtime WebSockets'],
        instructor: 'Dr. Priya Sharma & Team',
        completedDate: 'Expected Sep 2024',
    },
    {
        id: 10,
        title: 'Module 10: Cloud Deployment, Docker & CI/CD Pipelines',
        category: 'devops',
        status: 'Upcoming',
        pct: 0,
        score: 'Pending',
        topics: ['Docker Multi-stage Builds', 'GitHub Actions CI/CD', 'AWS ECS & S3 Storage', 'Nginx Reverse Proxy'],
        instructor: 'Er. Sandeep Verma',
        completedDate: 'Oct 2024',
    },
    {
        id: 11,
        title: 'Module 11: AI Integration & LLM APIs (OpenAI / Gemini SDK)',
        category: 'devops',
        status: 'Upcoming',
        pct: 0,
        score: 'Pending',
        topics: ['RAG Pipeline Architecture', 'Vector Databases (Pinecone/Chroma)', 'Embeddings & Prompt Eng', 'AI Agents'],
        instructor: 'Dr. Priya Sharma',
        completedDate: 'Nov 2024',
    },
    {
        id: 12,
        title: 'Module 12: Enterprise Production Readiness & Final Viva',
        category: 'devops',
        status: 'Upcoming',
        pct: 0,
        score: 'Pending',
        topics: ['System Architecture Defense', 'Security Hardening', 'Mock Technical Interviews', 'Placement Portfolio'],
        instructor: 'Academic Board',
        completedDate: 'Dec 2024',
    },
];

export default function ProgressIndex() {
    const [selectedTrack, setSelectedTrack] = useState('all');

    const filteredModules = curriculumModules.filter(m => 
        selectedTrack === 'all' || m.category === selectedTrack
    );

    const completedCount = curriculumModules.filter(m => m.status === 'Completed').length;
    const progressPct = Math.round((completedCount / curriculumModules.length) * 100);

    return (
        <StudentLayout activePage="progress" pageTitle="Course Progress & Curriculum">
            <div className="space-y-8 pb-8 max-w-6xl mx-auto w-full">
                {/* Header */}
                <div className="p-6 sm:p-7 rounded-2xl bg-gradient-to-r from-[#0F172A] via-[#1E293B] to-[#0F172A] border border-slate-700/80 shadow-lg flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div>
                        <div className="flex items-center gap-2 mb-1.5">
                            <span className="text-indigo-400 text-xs font-bold uppercase tracking-wider font-mono">ACADEMIC ROADMAP</span>
                            <span className="text-slate-600 text-xs">•</span>
                            <span className="text-emerald-400 text-xs font-semibold">{completedCount} of 12 Modules Completed</span>
                        </div>
                        <h2 className="text-2xl sm:text-3xl font-headline font-black text-white tracking-tight">Curriculum & Syllabus Roadmap</h2>
                        <p className="text-slate-300 text-xs sm:text-sm mt-1">Full Stack Web Development & AI Apps · Batch FS-Nov23</p>
                    </div>

                    <div className="flex flex-wrap items-center gap-3 shrink-0">
                        <Link 
                            href="/student/progress/completed" 
                            className="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold shadow-lg shadow-indigo-600/30 transition-all"
                        >
                            <span className="material-symbols-outlined text-[18px]">verified</span>
                            Completed Modules ({completedCount})
                        </Link>
                        <Link 
                            href="/student/progress/overall" 
                            className="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 hover:text-white border border-slate-700 text-xs font-bold transition-all"
                        >
                            <span className="material-symbols-outlined text-[18px]">insights</span>
                            GPA & Performance
                        </Link>
                    </div>
                </div>

                {/* Overall Course Progress Card */}
                <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl p-6 sm:p-7 shadow-lg space-y-4">
                    <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <span className="text-xs uppercase font-bold text-slate-400">Total Program Milestone</span>
                            <h3 className="font-headline font-bold text-white text-xl mt-0.5">Overall Course Completion</h3>
                        </div>
                        <div className="text-right">
                            <span className="text-3xl font-headline font-black text-indigo-400">{progressPct}%</span>
                            <div className="text-[10px] font-mono text-slate-400 uppercase font-semibold">8 of 12 Modules Done</div>
                        </div>
                    </div>

                    <div className="h-3 w-full bg-slate-800 rounded-full overflow-hidden">
                        <div 
                            className="h-full bg-gradient-to-r from-indigo-500 via-cyan-400 to-emerald-400 rounded-full shadow-[0_0_12px_rgba(99,102,241,0.8)]"
                            style={{ width: `${progressPct}%` }}
                        ></div>
                    </div>
                </div>

                {/* Track Filters */}
                <div className="flex items-center gap-2 overflow-x-auto pb-1">
                    {[
                        { id: 'all', label: 'All 12 Modules' },
                        { id: 'frontend', label: 'Frontend Track (Modules 1-5)' },
                        { id: 'backend', label: 'Backend & DB Track (Modules 6-9)' },
                        { id: 'devops', label: 'Cloud & AI Track (Modules 10-12)' },
                    ].map(t => (
                        <button
                            key={t.id}
                            onClick={() => setSelectedTrack(t.id)}
                            className={`px-4 py-2 rounded-xl text-xs font-bold transition-all whitespace-nowrap ${
                                selectedTrack === t.id
                                    ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/30'
                                    : 'bg-slate-800 text-slate-400 hover:text-white hover:bg-slate-700'
                            }`}
                        >
                            {t.label}
                        </button>
                    ))}
                </div>

                {/* Modules Grid */}
                <div className="space-y-4">
                    {filteredModules.map((m) => (
                        <div 
                            key={m.id} 
                            className="bg-[#0F172A] border border-slate-700/80 hover:border-slate-600 rounded-2xl p-6 shadow-lg transition-all space-y-4"
                        >
                            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-800 pb-3">
                                <div>
                                    <h4 className="font-headline font-bold text-white text-base sm:text-lg">{m.title}</h4>
                                    <p className="text-xs text-slate-400 mt-0.5">Faculty Lead: <span className="text-slate-200 font-medium">{m.instructor}</span></p>
                                </div>
                                <div className="flex items-center gap-3">
                                    <span className={`px-3 py-1 rounded-full text-xs font-bold border ${
                                        m.status === 'Completed' ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/30' :
                                        m.status === 'In Progress' ? 'bg-indigo-500/15 text-indigo-300 border-indigo-500/30 animate-pulse' :
                                        'bg-slate-800 text-slate-500 border-slate-700'
                                    }`}>
                                        {m.status}
                                    </span>
                                </div>
                            </div>

                            <div className="space-y-2">
                                <div className="flex justify-between text-xs text-slate-400 font-medium">
                                    <span>Topics & Core Competencies:</span>
                                    <span className="text-indigo-300 font-bold font-mono">Score: {m.score}</span>
                                </div>
                                <div className="flex flex-wrap gap-2">
                                    {m.topics.map((top, idx) => (
                                        <span key={idx} className="px-2.5 py-1 rounded-lg bg-slate-800/80 border border-slate-700/80 text-xs text-slate-300">
                                            {top}
                                        </span>
                                    ))}
                                </div>
                            </div>

                            <div className="pt-2">
                                <div className="h-1.5 w-full bg-slate-800 rounded-full overflow-hidden">
                                    <div 
                                        className={`h-full rounded-full ${
                                            m.status === 'Completed' ? 'bg-emerald-400' : 'bg-indigo-500'
                                        }`}
                                        style={{ width: `${m.pct}%` }}
                                    ></div>
                                </div>
                            </div>
                        </div>
                    ))}
                </div>
            </div>
        </StudentLayout>
    );
}
