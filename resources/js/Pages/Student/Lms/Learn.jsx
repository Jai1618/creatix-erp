import React, { useState, useRef, useEffect } from 'react';
import { Link } from '@inertiajs/react';
import StudentLayout from '@/Layouts/StudentLayout';

// ─── Simple Markdown-to-JSX renderer ─────────────────────────────────────────
function MarkdownContent({ content }) {
    if (!content) return null;

    const lines = content.split('\n');
    const elements = [];
    let i = 0;
    let inCodeBlock = false;
    let codeLines = [];
    let codeLang = '';
    let inTable = false;
    let tableRows = [];

    const flushTable = (key) => {
        if (tableRows.length < 2) { tableRows = []; inTable = false; return; }
        const headers = tableRows[0].split('|').filter(s => s.trim() && !s.match(/^[-\s|]+$/)).map(h => h.trim());
        const dataRows = tableRows.slice(2).map(r => r.split('|').filter(s => s.trim() && !s.match(/^[-\s|]+$/)).map(c => c.trim()));
        elements.push(
            <div key={key} className="overflow-x-auto my-4 rounded-xl border border-slate-700">
                <table className="min-w-full text-xs border-collapse">
                    <thead>
                        <tr className="bg-slate-800/80">
                            {headers.map((h, hi) => (
                                <th key={hi} className="px-4 py-2.5 text-left text-slate-200 font-bold border-b border-slate-700">{h}</th>
                            ))}
                        </tr>
                    </thead>
                    <tbody>
                        {dataRows.map((row, ri) => (
                            <tr key={ri} className={ri % 2 === 0 ? 'bg-slate-900/30' : 'bg-slate-800/20'}>
                                {row.map((cell, ci) => (
                                    <td key={ci} className="px-4 py-2 text-slate-300 border-b border-slate-800/50">{cell}</td>
                                ))}
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        );
        tableRows = [];
        inTable = false;
    };

    const inlineFormat = (text) =>
        text
            .replace(/\*\*(.*?)\*\*/g, '<strong class="text-white font-semibold">$1</strong>')
            .replace(/`(.*?)`/g, '<code class="bg-slate-800 px-1.5 py-0.5 rounded text-indigo-300 font-mono text-[11px]">$1</code>');

    while (i < lines.length) {
        const line = lines[i];

        // Code block toggle
        if (line.startsWith('```')) {
            if (!inCodeBlock) {
                if (inTable) flushTable(`table-${i}`);
                inCodeBlock = true;
                codeLang = line.slice(3).trim();
                codeLines = [];
            } else {
                elements.push(
                    <div key={`code-${i}`} className="my-4 rounded-2xl overflow-hidden border border-slate-700/80 shadow-lg">
                        {codeLang && (
                            <div className="px-4 py-1.5 bg-slate-800 flex items-center gap-2">
                                <span className="text-[10px] text-indigo-400 font-mono font-bold uppercase tracking-widest">{codeLang}</span>
                            </div>
                        )}
                        <pre className="p-5 bg-[#0a0f1c] overflow-x-auto text-xs text-slate-300 font-mono leading-relaxed">
                            {codeLines.join('\n')}
                        </pre>
                    </div>
                );
                inCodeBlock = false;
                codeLines = [];
                codeLang = '';
            }
            i++; continue;
        }

        if (inCodeBlock) { codeLines.push(line); i++; continue; }

        // Table rows
        if (line.startsWith('|')) {
            inTable = true;
            tableRows.push(line);
            i++; continue;
        } else if (inTable) {
            flushTable(`table-${i}`);
        }

        // Headings
        if (line.startsWith('### ')) {
            elements.push(<h3 key={i} className="text-sm font-bold text-indigo-300 mt-5 mb-1.5">{line.slice(4)}</h3>);
        } else if (line.startsWith('## ')) {
            elements.push(
                <h2 key={i} className="text-base font-bold text-white mt-6 mb-2 pb-1.5 border-b border-slate-700/60">
                    {line.slice(3)}
                </h2>
            );
        } else if (line.startsWith('# ')) {
            elements.push(<h1 key={i} className="text-lg font-bold text-white mt-4 mb-2">{line.slice(2)}</h1>);
        } else if (line.startsWith('- ') || line.startsWith('* ')) {
            const items = [];
            while (i < lines.length && (lines[i].startsWith('- ') || lines[i].startsWith('* '))) {
                items.push(lines[i].slice(2));
                i++;
            }
            elements.push(
                <ul key={`ul-${i}`} className="my-2 space-y-1.5 pl-2">
                    {items.map((item, ii) => (
                        <li key={ii} className="flex items-start gap-2 text-xs text-slate-300 leading-relaxed">
                            <span className="text-indigo-400 mt-0.5 shrink-0 font-bold">•</span>
                            <span dangerouslySetInnerHTML={{ __html: inlineFormat(item) }} />
                        </li>
                    ))}
                </ul>
            );
            continue;
        } else if (/^\d+\. /.test(line)) {
            const items = [];
            while (i < lines.length && /^\d+\. /.test(lines[i])) {
                items.push(lines[i].replace(/^\d+\. /, ''));
                i++;
            }
            elements.push(
                <ol key={`ol-${i}`} className="my-2 space-y-1.5 pl-4">
                    {items.map((item, ii) => (
                        <li key={ii} className="text-xs text-slate-300 leading-relaxed list-decimal"
                            dangerouslySetInnerHTML={{ __html: inlineFormat(item) }}
                        />
                    ))}
                </ol>
            );
            continue;
        } else if (line === '') {
            elements.push(<div key={i} className="h-1.5" />);
        } else {
            elements.push(
                <p key={i} className="text-xs text-slate-300 leading-relaxed my-1"
                    dangerouslySetInnerHTML={{ __html: inlineFormat(line) }}
                />
            );
        }
        i++;
    }

    if (inTable) flushTable('table-end');
    return <div className="space-y-0.5">{elements}</div>;
}

// ─── Video Player ─────────────────────────────────────────────────────────────
function VideoPlayer({ url }) {
    if (url && url.includes('youtube.com/embed')) {
        return (
            <div className="relative w-full rounded-2xl overflow-hidden border border-slate-700/60 shadow-2xl"
                style={{ paddingBottom: '56.25%' }}>
                <iframe
                    src={`${url}?rel=0&modestbranding=1&color=white`}
                    className="absolute inset-0 w-full h-full"
                    frameBorder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowFullScreen
                    title="Lecture Video"
                />
            </div>
        );
    }
    return (
        <div className="w-full rounded-2xl overflow-hidden border border-slate-700/60 bg-slate-900/60 aspect-video flex flex-col items-center justify-center gap-3">
            <span className="material-symbols-outlined text-[52px] text-slate-700">video_library</span>
            <p className="text-sm text-slate-500">Video content will be available here once uploaded by your instructor.</p>
        </div>
    );
}

// ─── PDF Viewer ───────────────────────────────────────────────────────────────
function PdfViewer({ url }) {
    if (!url) {
        return (
            <div className="w-full min-h-64 rounded-2xl border border-slate-700/60 bg-slate-900/60 flex flex-col items-center justify-center gap-4 py-12">
                <div className="w-16 h-16 rounded-2xl bg-red-500/10 border border-red-500/20 flex items-center justify-center">
                    <span className="material-symbols-outlined text-red-400 text-[36px]">picture_as_pdf</span>
                </div>
                <div className="text-center">
                    <p className="text-sm font-semibold text-slate-300 mb-1">PDF Document</p>
                    <p className="text-xs text-slate-500">Resource will be uploaded here by your instructor.</p>
                </div>
                <button className="flex items-center gap-2 px-4 py-2 bg-red-500/10 text-red-400 border border-red-500/20 rounded-xl text-xs font-semibold hover:opacity-80 transition">
                    <span className="material-symbols-outlined text-[14px]">download</span>
                    Download PDF
                </button>
            </div>
        );
    }
    return (
        <iframe
            src={url}
            className="w-full rounded-2xl border border-slate-700/60"
            style={{ minHeight: '600px' }}
            title="PDF Document"
        />
    );
}

// ─── Lesson Sidebar ───────────────────────────────────────────────────────────
function LessonSidebar({ allLessons, currentLessonId, courseId }) {
    const typeIcon  = { video: 'play_circle', pdf: 'picture_as_pdf', text: 'article', quiz: 'quiz' };
    const typeColor = { video: 'text-indigo-400', pdf: 'text-red-400', text: 'text-cyan-400', quiz: 'text-amber-400' };
    let lastModule  = null;

    return (
        <div className="space-y-0.5">
            {allLessons.map(lesson => {
                const showHeader = lesson.module_title !== lastModule;
                lastModule = lesson.module_title;
                const isCurrent = lesson.id === currentLessonId;
                const isDone    = lesson.status === 'completed';
                const isLocked  = lesson.status === 'locked';

                return (
                    <React.Fragment key={lesson.id}>
                        {showHeader && (
                            <div className="text-[10px] font-bold text-slate-500 uppercase tracking-widest px-2 pt-4 pb-1.5">
                                M{lesson.module_order} · {lesson.module_title}
                            </div>
                        )}
                        {isLocked ? (
                            <div className="flex items-center gap-2 px-3 py-2 rounded-xl opacity-35 select-none cursor-not-allowed">
                                <span className="material-symbols-outlined text-slate-700 text-[14px]">lock</span>
                                <span className="text-[11px] text-slate-700 truncate flex-1">{lesson.title}</span>
                            </div>
                        ) : (
                            <Link
                                href={`/student/lms/${courseId}/learn/${lesson.id}`}
                                className={`flex items-center gap-2 px-3 py-2 rounded-xl transition-all group ${
                                    isCurrent
                                        ? 'bg-indigo-500/15 border border-indigo-500/25 text-indigo-300'
                                        : 'hover:bg-slate-800/60 text-slate-400 hover:text-slate-200'
                                }`}
                            >
                                {isDone
                                    ? <span className="material-symbols-outlined text-emerald-400 text-[13px] shrink-0">check_circle</span>
                                    : isCurrent
                                        ? <span className="material-symbols-outlined text-indigo-400 text-[13px] shrink-0">radio_button_checked</span>
                                        : <span className="material-symbols-outlined text-slate-700 text-[13px] shrink-0 group-hover:text-slate-500">radio_button_unchecked</span>
                                }
                                <span className={`material-symbols-outlined text-[13px] shrink-0 ${typeColor[lesson.type] ?? 'text-slate-400'}`}>
                                    {typeIcon[lesson.type] ?? 'article'}
                                </span>
                                <span className={`text-[11px] truncate flex-1 leading-snug ${isCurrent ? 'font-semibold text-indigo-200' : ''}`}>
                                    {lesson.title}
                                </span>
                                <span className="text-[10px] text-slate-600 shrink-0 font-mono">{lesson.duration}m</span>
                            </Link>
                        )}
                    </React.Fragment>
                );
            })}
        </div>
    );
}

// ─── Main Page ────────────────────────────────────────────────────────────────
export default function LmsLearn({ lesson, course, prev_lesson, next_lesson, all_lessons }) {
    const [isCompleted, setIsCompleted] = useState(lesson.status === 'completed');
    const [completing,  setCompleting]  = useState(false);
    const [showSidebar, setShowSidebar] = useState(false);
    const typeLabel = { video: 'Video Lecture', pdf: 'PDF Resource', text: 'Reading Material' };

    const handleMarkComplete = async () => {
        if (isCompleted || completing) return;
        setCompleting(true);
        try {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
            const res  = await fetch(`/student/lms/${course.id}/lesson/${lesson.id}/complete`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrf, 'Content-Type': 'application/json' },
            });
            if (res.ok) setIsCompleted(true);
        } catch { /* silent — UI already optimistic */ }
        setCompleting(false);
    };

    return (
        <StudentLayout activePage="lms.learn" pageTitle={lesson.title}>
            {/* Top action bar */}
            <div className="flex items-center gap-3 mb-4 flex-wrap">
                {/* Mobile sidebar toggle */}
                <button
                    className="lg:hidden flex items-center gap-1.5 px-3 py-2 text-xs text-slate-400 border border-slate-700 rounded-xl hover:text-white hover:border-slate-600 transition"
                    onClick={() => setShowSidebar(true)}
                >
                    <span className="material-symbols-outlined text-[16px]">menu</span>
                    Lessons
                </button>

                {/* Breadcrumb */}
                <div className="flex items-center gap-1.5 text-xs text-slate-500 flex-1 min-w-0">
                    <Link href="/student/lms" className="hover:text-indigo-400 transition">Courses</Link>
                    <span className="material-symbols-outlined text-[13px]">chevron_right</span>
                    <Link href={`/student/lms/${course.id}`} className="hover:text-indigo-400 transition truncate">{course.code}</Link>
                    <span className="material-symbols-outlined text-[13px]">chevron_right</span>
                    <span className="text-slate-300 truncate">{lesson.title}</span>
                </div>

                {/* Actions right */}
                <div className="flex items-center gap-2 shrink-0">
                    {isCompleted ? (
                        <span className="flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-bold bg-emerald-500/15 text-emerald-400 border border-emerald-500/25">
                            <span className="material-symbols-outlined text-[14px]">check_circle</span>
                            Completed
                        </span>
                    ) : (
                        <button
                            onClick={handleMarkComplete}
                            disabled={completing}
                            className="flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-bold bg-indigo-500/15 text-indigo-400 border border-indigo-500/25 hover:bg-indigo-500/25 transition disabled:opacity-50"
                        >
                            <span className={`material-symbols-outlined text-[14px] ${completing ? 'animate-spin' : ''}`}>
                                {completing ? 'progress_activity' : 'check'}
                            </span>
                            {completing ? 'Saving…' : 'Mark Complete'}
                        </button>
                    )}
                    {prev_lesson && (
                        <Link
                            href={`/student/lms/${course.id}/learn/${prev_lesson.id}`}
                            title={`Previous: ${prev_lesson.title}`}
                            className="p-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800 border border-slate-700 hover:border-slate-600 transition"
                        >
                            <span className="material-symbols-outlined text-[17px]">arrow_back</span>
                        </Link>
                    )}
                    {next_lesson && (
                        <Link
                            href={`/student/lms/${course.id}/learn/${next_lesson.id}`}
                            title={`Next: ${next_lesson.title}`}
                            className="flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 transition shadow-lg shadow-indigo-500/20"
                        >
                            Next <span className="material-symbols-outlined text-[16px]">arrow_forward</span>
                        </Link>
                    )}
                </div>
            </div>

            {/* Main layout: sidebar + content */}
            <div className="flex gap-5 items-start">

                {/* ─── Sidebar (desktop: sticky column) ─────────────────── */}
                <div className="hidden lg:block w-64 xl:w-72 shrink-0">
                    <div className="sticky top-20 bg-[#0F172A] border border-slate-800 rounded-2xl overflow-hidden">
                        <div className="px-4 py-3 border-b border-slate-800 bg-slate-900/50">
                            <div className="text-[10px] font-bold text-slate-500 uppercase tracking-wider">{course.code}</div>
                            <div className="text-xs font-bold text-white truncate mt-0.5">{course.title}</div>
                        </div>
                        <div className="p-3 max-h-[calc(100vh-200px)] overflow-y-auto">
                            <LessonSidebar allLessons={all_lessons} currentLessonId={lesson.id} courseId={course.id} />
                        </div>
                    </div>
                </div>

                {/* Mobile sidebar drawer */}
                {showSidebar && (
                    <>
                        <div
                            className="fixed inset-0 bg-black/60 z-40 lg:hidden"
                            onClick={() => setShowSidebar(false)}
                        />
                        <div className="fixed left-0 top-0 bottom-0 w-72 bg-[#0F172A] border-r border-slate-800 z-50 overflow-y-auto lg:hidden">
                            <div className="px-4 py-3 border-b border-slate-800 flex items-center justify-between sticky top-0 bg-[#0F172A]">
                                <div>
                                    <div className="text-[10px] text-slate-500 uppercase tracking-wider">{course.code}</div>
                                    <div className="text-xs font-bold text-white">{course.title}</div>
                                </div>
                                <button onClick={() => setShowSidebar(false)} className="text-slate-400 hover:text-white">
                                    <span className="material-symbols-outlined text-[20px]">close</span>
                                </button>
                            </div>
                            <div className="p-3">
                                <LessonSidebar allLessons={all_lessons} currentLessonId={lesson.id} courseId={course.id} />
                            </div>
                        </div>
                    </>
                )}

                {/* ─── Main content ──────────────────────────────────────── */}
                <div className="flex-1 min-w-0">
                    {/* Lesson title */}
                    <div className="flex items-center gap-3 mb-5">
                        <div className={`w-10 h-10 rounded-xl flex items-center justify-center shrink-0 ${
                            lesson.type === 'video' ? 'bg-indigo-500/15 border border-indigo-500/25' :
                            lesson.type === 'pdf'   ? 'bg-red-500/15 border border-red-500/25' :
                                                       'bg-cyan-500/15 border border-cyan-500/25'
                        }`}>
                            <span className={`material-symbols-outlined text-[20px] ${
                                lesson.type === 'video' ? 'text-indigo-400' :
                                lesson.type === 'pdf'   ? 'text-red-400' :
                                                           'text-cyan-400'
                            }`}>
                                {lesson.type === 'video' ? 'play_circle' : lesson.type === 'pdf' ? 'picture_as_pdf' : 'article'}
                            </span>
                        </div>
                        <div>
                            <h1 className="text-base font-bold text-white">{lesson.title}</h1>
                            <p className="text-xs text-slate-400">
                                {typeLabel[lesson.type] ?? 'Content'} · {lesson.module_title} · {lesson.duration} min
                            </p>
                        </div>
                    </div>

                    {/* Content by type */}
                    {lesson.type === 'video' && <VideoPlayer url={lesson.video_url} />}
                    {lesson.type === 'pdf'   && <PdfViewer  url={lesson.pdf_url}   />}
                    {lesson.type === 'text'  && (
                        <div className="bg-[#0F172A] border border-slate-700/60 rounded-2xl p-6 lg:p-8">
                            <MarkdownContent content={lesson.content} />
                        </div>
                    )}

                    {/* Bottom nav */}
                    <div className="flex items-center justify-between mt-8 pt-6 border-t border-slate-800">
                        <div>
                            {prev_lesson && (
                                <Link
                                    href={`/student/lms/${course.id}/learn/${prev_lesson.id}`}
                                    className="flex items-center gap-2 text-sm text-slate-400 hover:text-white transition group"
                                >
                                    <span className="material-symbols-outlined text-[20px] group-hover:-translate-x-0.5 transition-transform">arrow_back</span>
                                    <div>
                                        <div className="text-[10px] text-slate-500 uppercase tracking-wider">Previous</div>
                                        <div className="text-xs font-semibold line-clamp-1">{prev_lesson.title}</div>
                                    </div>
                                </Link>
                            )}
                        </div>
                        <div className="text-right">
                            {next_lesson ? (
                                <Link
                                    href={`/student/lms/${course.id}/learn/${next_lesson.id}`}
                                    className="flex items-center gap-2 text-sm text-slate-400 hover:text-white transition group"
                                >
                                    <div>
                                        <div className="text-[10px] text-slate-500 uppercase tracking-wider text-right">Next Lesson</div>
                                        <div className="text-xs font-semibold line-clamp-1">{next_lesson.title}</div>
                                    </div>
                                    <span className="material-symbols-outlined text-[20px] group-hover:translate-x-0.5 transition-transform">arrow_forward</span>
                                </Link>
                            ) : (
                                <Link
                                    href={`/student/lms/${course.id}/quiz/${lesson.module_id}`}
                                    className="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-amber-500/15 text-amber-300 border border-amber-500/25 hover:opacity-80 transition text-sm font-semibold"
                                >
                                    <span className="material-symbols-outlined text-[18px]">quiz</span>
                                    Take Module Quiz
                                </Link>
                            )}
                        </div>
                    </div>
                </div>
            </div>
        </StudentLayout>
    );
}
