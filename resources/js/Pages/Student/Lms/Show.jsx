import React, { useState } from 'react';
import { Link } from '@inertiajs/react';
import StudentLayout from '@/Layouts/StudentLayout';

// ─── Color helpers ───────────────────────────────────────────────────────────
const COLOR_MAP = {
    indigo:  { bg: 'bg-indigo-500/15',  border: 'border-indigo-500/30',  text: 'text-indigo-400',  bar: 'bg-indigo-500',  glow: 'shadow-indigo-500/20' },
    cyan:    { bg: 'bg-cyan-500/15',    border: 'border-cyan-500/30',    text: 'text-cyan-400',    bar: 'bg-cyan-500',    glow: 'shadow-cyan-500/20' },
    violet:  { bg: 'bg-violet-500/15',  border: 'border-violet-500/30',  text: 'text-violet-400',  bar: 'bg-violet-500',  glow: 'shadow-violet-500/20' },
    emerald: { bg: 'bg-emerald-500/15', border: 'border-emerald-500/30', text: 'text-emerald-400', bar: 'bg-emerald-500', glow: 'shadow-emerald-500/20' },
};

// ─── Lesson type icon ────────────────────────────────────────────────────────
function LessonTypeIcon({ type, locked }) {
    const iconMap = { video: 'play_circle', pdf: 'picture_as_pdf', text: 'article', quiz: 'quiz' };
    const colorMap = {
        video: locked ? 'text-slate-600' : 'text-indigo-400',
        pdf:   locked ? 'text-slate-600' : 'text-red-400',
        text:  locked ? 'text-slate-600' : 'text-cyan-400',
        quiz:  locked ? 'text-slate-600' : 'text-amber-400',
    };
    return <span className={`material-symbols-outlined text-[18px] ${colorMap[type] ?? 'text-slate-400'}`}>{iconMap[type] ?? 'article'}</span>;
}

// ─── Module status badge ─────────────────────────────────────────────────────
function ModuleStatusBadge({ status }) {
    const cfg = {
        completed:  { cls: 'bg-emerald-500/15 text-emerald-400 border-emerald-500/30', icon: 'check_circle', label: 'Completed' },
        inprogress: { cls: 'bg-amber-500/15   text-amber-400   border-amber-500/30',   icon: 'pending',      label: 'In Progress' },
        unlocked:   { cls: 'bg-indigo-500/15  text-indigo-400  border-indigo-500/30',  icon: 'lock_open',    label: 'Unlocked' },
        locked:     { cls: 'bg-slate-700/40   text-slate-500   border-slate-700',      icon: 'lock',         label: 'Locked' },
    }[status] ?? { cls: 'bg-slate-700/40 text-slate-500 border-slate-700', icon: 'lock', label: 'Locked' };

    return (
        <span className={`inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold border ${cfg.cls}`}>
            <span className="material-symbols-outlined text-[11px]">{cfg.icon}</span>
            {cfg.label}
        </span>
    );
}

// ─── Single Lesson Row ───────────────────────────────────────────────────────
function LessonRow({ lesson, courseId, isLocked, color }) {
    const c = COLOR_MAP[color] ?? COLOR_MAP.indigo;
    const typeLabel = { video: 'Video', pdf: 'PDF', text: 'Reading', quiz: 'Quiz' };
    const doneIcon = lesson.status === 'completed';

    if (isLocked || lesson.status === 'locked') {
        return (
            <div className="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-slate-900/40 opacity-50 select-none">
                <span className="material-symbols-outlined text-slate-600 text-[18px]">lock</span>
                <LessonTypeIcon type={lesson.type} locked />
                <span className="text-xs text-slate-600 flex-1 truncate">{lesson.title}</span>
                <span className="text-[10px] text-slate-700 font-semibold">{lesson.duration}m</span>
            </div>
        );
    }

    return (
        <Link
            href={`/student/lms/${courseId}/learn/${lesson.id}`}
            className={`flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all border ${
                doneIcon
                    ? 'bg-emerald-500/5 border-emerald-500/20 hover:border-emerald-500/40'
                    : `${c.bg} ${c.border} hover:opacity-80`
            }`}
        >
            {doneIcon
                ? <span className="material-symbols-outlined text-emerald-400 text-[18px]">check_circle</span>
                : <span className={`material-symbols-outlined ${c.text} text-[18px]`}>radio_button_unchecked</span>
            }
            <LessonTypeIcon type={lesson.type} locked={false} />
            <div className="flex-1 min-w-0">
                <div className={`text-xs font-semibold truncate ${doneIcon ? 'text-emerald-300' : 'text-slate-200'}`}>{lesson.title}</div>
                <div className="text-[10px] text-slate-500">{typeLabel[lesson.type] ?? 'Content'}</div>
            </div>
            <span className="text-[10px] text-slate-400 font-semibold whitespace-nowrap">{lesson.duration}m</span>
            <span className={`material-symbols-outlined text-[16px] ${doneIcon ? 'text-emerald-400' : c.text}`}>chevron_right</span>
        </Link>
    );
}

// ─── Module Accordion ────────────────────────────────────────────────────────
function ModuleAccordion({ module, courseId, color, defaultOpen }) {
    const [open, setOpen] = useState(defaultOpen);
    const c = COLOR_MAP[color] ?? COLOR_MAP.indigo;
    const isLocked    = module.status === 'locked';
    const isCompleted = module.status === 'completed';

    const completedLessons = module.lessons.filter(l => l.status === 'completed').length;
    const pct = module.lessons.length > 0 ? Math.round((completedLessons / module.lessons.length) * 100) : 0;

    return (
        <div className={`rounded-2xl overflow-hidden border transition-all ${
            isLocked    ? 'border-slate-800 bg-slate-900/40' :
            isCompleted ? 'border-emerald-500/25 bg-slate-900/60' :
                          `${c.border} bg-[#0F172A]`
        }`}>
            {/* Header (click to expand) */}
            <button
                className={`w-full flex items-center gap-4 p-4 text-left transition-all ${isLocked ? 'cursor-not-allowed' : 'hover:bg-white/5'}`}
                onClick={() => !isLocked && setOpen(o => !o)}
                disabled={isLocked}
            >
                {/* Module number circle */}
                <div className={`w-9 h-9 rounded-xl flex items-center justify-center shrink-0 text-xs font-bold ${
                    isLocked    ? 'bg-slate-800 text-slate-600' :
                    isCompleted ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' :
                                  `${c.bg} ${c.text} border ${c.border}`
                }`}>
                    {isLocked ? <span className="material-symbols-outlined text-[18px]">lock</span>
                              : isCompleted ? <span className="material-symbols-outlined text-[18px]">check</span>
                              : `M${module.order}`}
                </div>

                {/* Module info */}
                <div className="flex-1 min-w-0">
                    <div className="flex items-center gap-2 mb-0.5">
                        <span className={`text-[10px] font-bold uppercase ${isLocked ? 'text-slate-600' : 'text-slate-400'}`}>Module {module.order}</span>
                        <ModuleStatusBadge status={module.status} />
                    </div>
                    <div className={`text-sm font-bold truncate ${isLocked ? 'text-slate-600' : 'text-white'}`}>{module.title}</div>
                    {!isLocked && (
                        <div className="text-[11px] text-slate-500 mt-0.5">
                            {module.lessons.length} lessons · {module.duration}m total · {completedLessons}/{module.lessons.length} done
                        </div>
                    )}
                </div>

                {/* Progress ring or lock */}
                {!isLocked && (
                    <div className="shrink-0 flex flex-col items-center gap-1">
                        <div className="relative w-10 h-10">
                            <svg className="w-full h-full -rotate-90" viewBox="0 0 40 40">
                                <circle cx="20" cy="20" r="16" fill="transparent" stroke="rgba(100,116,139,0.2)" strokeWidth="3.5"/>
                                <circle cx="20" cy="20" r="16" fill="transparent"
                                    stroke={isCompleted ? '#10b981' : '#6366f1'}
                                    strokeWidth="3.5"
                                    strokeDasharray="100.5"
                                    strokeDashoffset={100.5 - (pct / 100) * 100.5}
                                    strokeLinecap="round"
                                />
                            </svg>
                            <div className="absolute inset-0 flex items-center justify-center">
                                <span className="text-[9px] font-bold text-white">{pct}%</span>
                            </div>
                        </div>
                    </div>
                )}

                {/* Chevron */}
                {!isLocked && (
                    <span className={`material-symbols-outlined text-slate-400 text-[20px] transition-transform duration-200 ${open ? 'rotate-180' : ''}`}>
                        expand_more
                    </span>
                )}
            </button>

            {/* Expanded content */}
            {open && !isLocked && (
                <div className="px-4 pb-4 space-y-1.5">
                    {/* Lessons */}
                    {module.lessons.map(lesson => (
                        <LessonRow key={lesson.id} lesson={lesson} courseId={courseId} isLocked={false} color={color} />
                    ))}

                    {/* Quiz Row */}
                    {module.quiz && module.quiz.questions && module.quiz.questions.length > 0 && (
                        <div className="mt-2 pt-2 border-t border-slate-800">
                            {module.quiz_passed ? (
                                <div className="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-emerald-500/5 border border-emerald-500/20">
                                    <span className="material-symbols-outlined text-emerald-400 text-[18px]">check_circle</span>
                                    <span className="material-symbols-outlined text-emerald-400 text-[18px]">quiz</span>
                                    <div className="flex-1">
                                        <div className="text-xs font-semibold text-emerald-300">{module.quiz.title}</div>
                                        <div className="text-[10px] text-slate-500">Passed · Next module unlocked</div>
                                    </div>
                                    <Link
                                        href={`/student/lms/${courseId}/quiz/${module.id}`}
                                        className="text-[10px] text-emerald-400 hover:underline font-semibold"
                                    >Retake →</Link>
                                </div>
                            ) : (
                                <Link
                                    href={`/student/lms/${courseId}/quiz/${module.id}`}
                                    className={`flex items-center gap-3 px-4 py-2.5 rounded-xl border ${c.bg} ${c.border} hover:opacity-80 transition-all`}
                                >
                                    <span className={`material-symbols-outlined ${c.text} text-[18px]`}>quiz</span>
                                    <div className="flex-1">
                                        <div className={`text-xs font-bold ${c.text}`}>{module.quiz.title}</div>
                                        <div className="text-[10px] text-slate-500">Pass {module.quiz.pass_score}% to unlock next module · {module.quiz.time_limit}min</div>
                                    </div>
                                    <span className={`material-symbols-outlined ${c.text} text-[16px]`}>chevron_right</span>
                                </Link>
                            )}
                        </div>
                    )}
                </div>
            )}
        </div>
    );
}

// ─── Main Page ───────────────────────────────────────────────────────────────
export default function LmsShow({ course }) {
    const c = COLOR_MAP[course.color] ?? COLOR_MAP.indigo;
    const completedModules  = course.modules.filter(m => m.status === 'completed').length;
    const inprogressModules = course.modules.filter(m => m.status === 'inprogress').length;
    const totalLessons      = course.modules.reduce((s, m) => s + m.lessons.length, 0);
    const completedLessons  = course.modules.reduce((s, m) => s + m.lessons.filter(l => l.status === 'completed').length, 0);

    // Find the current (first non-completed) lesson to resume
    let resumeLesson = null;
    for (const mod of course.modules) {
        if (mod.status === 'locked') continue;
        for (const les of mod.lessons) {
            if (les.status !== 'completed' && les.status !== 'locked') {
                resumeLesson = les;
                break;
            }
        }
        if (resumeLesson) break;
    }

    return (
        <StudentLayout activePage="lms.show" pageTitle={course.title}>
            {/* Breadcrumb */}
            <div className="flex items-center gap-2 text-xs text-slate-500 mb-5">
                <Link href="/student/lms" className="hover:text-indigo-400 transition-colors">My Courses</Link>
                <span className="material-symbols-outlined text-[14px]">chevron_right</span>
                <span className={c.text}>{course.code}</span>
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {/* ─── Left: Module List ─────────────────────────────────── */}
                <div className="lg:col-span-2 space-y-3">
                    <div className="flex items-center justify-between mb-2">
                        <h2 className="text-base font-bold text-white">Course Curriculum</h2>
                        <div className="text-xs text-slate-400">{completedLessons}/{totalLessons} lessons done</div>
                    </div>

                    {course.modules.map((mod, idx) => (
                        <ModuleAccordion
                            key={mod.id}
                            module={mod}
                            courseId={course.id}
                            color={course.color}
                            defaultOpen={mod.status === 'inprogress' || (idx === 0 && mod.status !== 'locked')}
                        />
                    ))}
                </div>

                {/* ─── Right: Course Info Sidebar ────────────────────────── */}
                <div className="space-y-4">
                    {/* Course Banner Card */}
                    <div className={`rounded-2xl border ${c.border} bg-[#0F172A] overflow-hidden`}>
                        {/* Gradient banner */}
                        <div className={`h-24 ${c.bg} border-b ${c.border} flex items-center justify-center relative overflow-hidden`}>
                            <div className={`absolute inset-0 opacity-20 ${c.bar}`} />
                            <span className={`material-symbols-outlined ${c.text} text-[48px] relative z-10`}>menu_book</span>
                            <div className="absolute top-2 right-2">
                                <span className={`text-[10px] font-bold px-2 py-0.5 rounded ${c.bg} ${c.text} border ${c.border}`}>{course.code}</span>
                            </div>
                        </div>

                        <div className="p-4">
                            <h1 className="text-sm font-bold text-white mb-2 leading-tight">{course.title}</h1>
                            <p className="text-xs text-slate-400 mb-4 leading-relaxed">{course.description}</p>

                            {/* Stats */}
                            <div className="grid grid-cols-2 gap-2 mb-4">
                                {[
                                    { label: 'Instructor', val: course.instructor, icon: 'person' },
                                    { label: 'Duration', val: `${course.total_hours}h`, icon: 'schedule' },
                                    { label: 'Modules', val: course.total_modules, icon: 'layers' },
                                    { label: 'Level', val: course.level, icon: 'bar_chart' },
                                    { label: 'Enrolled', val: `${course.enrolled}+`, icon: 'group' },
                                    { label: 'Rating', val: `${course.rating} ★`, icon: 'star' },
                                ].map(s => (
                                    <div key={s.label} className="flex items-start gap-2 p-2 rounded-xl bg-slate-800/40">
                                        <span className={`material-symbols-outlined text-[14px] ${c.text}`}>{s.icon}</span>
                                        <div>
                                            <div className="text-[9px] text-slate-500 uppercase tracking-wider">{s.label}</div>
                                            <div className="text-[11px] font-semibold text-white truncate">{s.val}</div>
                                        </div>
                                    </div>
                                ))}
                            </div>

                            {/* Resume button */}
                            {resumeLesson ? (
                                <Link
                                    href={`/student/lms/${course.id}/learn/${resumeLesson.id}`}
                                    className={`block w-full text-center py-2.5 rounded-xl text-xs font-bold ${c.bg} ${c.text} border ${c.border} hover:opacity-80 transition-all`}
                                >
                                    <span className="material-symbols-outlined text-[14px] mr-1 align-middle">play_circle</span>
                                    Resume Learning
                                </Link>
                            ) : (
                                <div className="text-center py-2.5 rounded-xl text-xs font-bold bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">
                                    <span className="material-symbols-outlined text-[14px] mr-1 align-middle">check_circle</span>
                                    Course Completed!
                                </div>
                            )}
                        </div>
                    </div>

                    {/* Progress Card */}
                    <div className="rounded-2xl border border-slate-800 bg-[#0F172A] p-4">
                        <h3 className="text-xs font-bold text-slate-300 uppercase tracking-wider mb-3">Your Progress</h3>

                        {/* Circular progress */}
                        <div className="flex items-center gap-4 mb-4">
                            <div className="relative w-16 h-16 shrink-0">
                                <svg className="w-full h-full -rotate-90" viewBox="0 0 64 64">
                                    <circle cx="32" cy="32" r="26" fill="transparent" stroke="rgba(100,116,139,0.2)" strokeWidth="5"/>
                                    <circle cx="32" cy="32" r="26" fill="transparent"
                                        stroke={course.color === 'indigo' ? '#6366f1' : course.color === 'cyan' ? '#06b6d4' : course.color === 'violet' ? '#8b5cf6' : '#10b981'}
                                        strokeWidth="5"
                                        strokeDasharray="163.4"
                                        strokeDashoffset={163.4 - (course.progress_pct / 100) * 163.4}
                                        strokeLinecap="round"
                                    />
                                </svg>
                                <div className="absolute inset-0 flex flex-col items-center justify-center">
                                    <span className={`text-base font-bold ${c.text}`}>{course.progress_pct}%</span>
                                </div>
                            </div>
                            <div className="flex-1 space-y-1.5">
                                {[
                                    { label: 'Completed', val: completedModules, color: 'text-emerald-400' },
                                    { label: 'In Progress', val: inprogressModules, color: 'text-amber-400' },
                                    { label: 'Remaining', val: course.total_modules - completedModules - inprogressModules, color: 'text-slate-500' },
                                ].map(s => (
                                    <div key={s.label} className="flex justify-between text-[11px]">
                                        <span className="text-slate-400">{s.label}</span>
                                        <span className={`font-bold ${s.color}`}>{s.val} modules</span>
                                    </div>
                                ))}
                            </div>
                        </div>

                        {/* Module pills */}
                        <div className="grid grid-cols-6 gap-1">
                            {course.modules.map(mod => (
                                <div
                                    key={mod.id}
                                    title={mod.title}
                                    className={`h-2 rounded-full transition-all ${
                                        mod.status === 'completed'  ? (c.bar) :
                                        mod.status === 'inprogress' ? 'bg-amber-500/60' :
                                        mod.status === 'unlocked'   ? 'bg-indigo-500/25' :
                                                                       'bg-slate-800'
                                    }`}
                                />
                            ))}
                        </div>
                        <div className="flex justify-between text-[10px] text-slate-500 mt-1">
                            <span>Start</span>
                            <span>Finish</span>
                        </div>
                    </div>

                    {/* Locking info */}
                    <div className="rounded-2xl border border-amber-500/20 bg-amber-500/5 p-4">
                        <div className="flex items-start gap-2">
                            <span className="material-symbols-outlined text-amber-400 text-[18px] mt-0.5">info</span>
                            <div>
                                <div className="text-xs font-bold text-amber-300 mb-1">Sequential Unlocking</div>
                                <div className="text-[11px] text-slate-400 leading-relaxed">Complete all lessons in a module and pass the quiz (≥ passing score) to unlock the next module.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </StudentLayout>
    );
}
