import React, { useState, useRef, useEffect, useCallback } from 'react';
import { Link } from '@inertiajs/react';
import StudentLayout from '@/Layouts/StudentLayout';

// ─── Timer — uses ref pattern to avoid stale closure on onExpire ──────────────
function Timer({ totalSeconds, onExpire }) {
    const [remaining, setRemaining] = useState(totalSeconds);
    // Always hold the latest onExpire so the interval closure is never stale
    const onExpireRef = useRef(onExpire);
    useEffect(() => { onExpireRef.current = onExpire; });

    useEffect(() => {
        if (totalSeconds <= 0) { onExpireRef.current(); return; }
        const interval = setInterval(() => {
            setRemaining(prev => {
                if (prev <= 1) {
                    clearInterval(interval);
                    // Call via ref so we always get the latest callback
                    setTimeout(() => onExpireRef.current(), 0);
                    return 0;
                }
                return prev - 1;
            });
        }, 1000);
        return () => clearInterval(interval);
    }, []); // intentionally empty — managed via ref

    const mins  = Math.floor(remaining / 60);
    const secs  = remaining % 60;
    const pct   = (remaining / totalSeconds) * 100;
    const isLow = remaining > 0 && remaining <= 60;

    return (
        <div className={`flex items-center gap-2.5 px-4 py-2 rounded-xl border transition-all ${
            isLow ? 'bg-red-500/10 border-red-500/30 animate-pulse' : 'bg-slate-800/60 border-slate-700'
        }`}>
            <div className="relative w-7 h-7 shrink-0">
                <svg className="w-full h-full -rotate-90" viewBox="0 0 28 28">
                    <circle cx="14" cy="14" r="11" fill="transparent" stroke="rgba(100,116,139,0.2)" strokeWidth="2.5"/>
                    <circle cx="14" cy="14" r="11" fill="transparent"
                        stroke={isLow ? '#ef4444' : '#6366f1'}
                        strokeWidth="2.5"
                        strokeDasharray="69.1"
                        strokeDashoffset={69.1 - (pct / 100) * 69.1}
                        strokeLinecap="round"
                    />
                </svg>
                <div className="absolute inset-0 flex items-center justify-center">
                    <span className="material-symbols-outlined text-[9px]" style={{ fontSize: '9px', color: isLow ? '#ef4444' : '#818cf8' }}>timer</span>
                </div>
            </div>
            <span className={`font-mono text-sm font-bold tracking-widest ${isLow ? 'text-red-400' : 'text-white'}`}>
                {String(mins).padStart(2, '0')}:{String(secs).padStart(2, '0')}
            </span>
            {isLow && <span className="text-[10px] text-red-400 font-semibold ml-1">⚠ Hurry!</span>}
        </div>
    );
}

// ─── Score / Result Screen ────────────────────────────────────────────────────
function ResultScreen({ result, quiz, courseId, onRetake }) {
    const { score, passed, correct, total, results } = result;
    const grade =
        score >= 90 ? { label: 'Outstanding', color: 'text-emerald-400' } :
        score >= 75 ? { label: 'Good',         color: 'text-cyan-400'   } :
        score >= 60 ? { label: 'Pass',          color: 'text-amber-400'  } :
                      { label: 'Needs Improvement', color: 'text-red-400' };

    return (
        <div className="max-w-2xl mx-auto py-6 space-y-5">
            {/* Hero result card */}
            <div className={`rounded-3xl border p-8 text-center relative overflow-hidden ${
                passed ? 'bg-emerald-900/20 border-emerald-500/25' : 'bg-red-900/15 border-red-500/20'
            }`}>
                <div className={`absolute -right-8 -top-8 w-40 h-40 rounded-full blur-3xl ${passed ? 'bg-emerald-500/10' : 'bg-red-500/10'}`} />
                <div className="relative z-10">
                    <div className={`w-20 h-20 rounded-3xl mx-auto flex items-center justify-center mb-5 ${
                        passed ? 'bg-emerald-500/15 border border-emerald-500/25' : 'bg-red-500/10 border border-red-500/20'
                    }`}>
                        <span className={`material-symbols-outlined text-[44px] ${passed ? 'text-emerald-400' : 'text-red-400'}`}>
                            {passed ? 'workspace_premium' : 'sentiment_dissatisfied'}
                        </span>
                    </div>

                    <div className={`text-6xl font-bold mb-2 ${passed ? 'text-emerald-300' : 'text-red-300'}`}>{score}%</div>
                    <div className={`text-sm font-semibold mb-1 ${grade.color}`}>{grade.label}</div>
                    <div className={`text-lg font-bold mb-2 ${passed ? 'text-white' : 'text-slate-300'}`}>
                        {passed ? '🎉 You Passed!' : '😔 Not This Time'}
                    </div>
                    <p className="text-sm text-slate-400 max-w-sm mx-auto leading-relaxed mb-6">
                        {passed
                            ? `Excellent work! You got ${correct} out of ${total} correct. The next module is now unlocked.`
                            : `You scored ${correct}/${total}. You need ${quiz.pass_score}% to pass. Review the lessons and try again!`
                        }
                    </p>

                    {/* Stats */}
                    <div className="grid grid-cols-3 gap-3 mb-6 max-w-xs mx-auto">
                        {[
                            { label: 'Correct',   val: correct,       cls: 'text-emerald-400', bg: 'bg-emerald-500/10 border-emerald-500/20' },
                            { label: 'Wrong',     val: total-correct, cls: 'text-red-400',     bg: 'bg-red-500/10 border-red-500/20'         },
                            { label: 'Score',     val: `${score}%`,   cls: passed ? 'text-emerald-400' : 'text-red-400', bg: 'bg-slate-800/60 border-slate-700' },
                        ].map(s => (
                            <div key={s.label} className={`rounded-2xl border p-3 ${s.bg}`}>
                                <div className={`text-xl font-bold ${s.cls}`}>{s.val}</div>
                                <div className="text-[10px] text-slate-400 uppercase tracking-wider">{s.label}</div>
                            </div>
                        ))}
                    </div>

                    {/* Actions */}
                    <div className="flex gap-3 justify-center flex-wrap">
                        {passed ? (
                            <Link
                                href={`/student/lms/${courseId}`}
                                className="flex items-center gap-2 px-5 py-2.5 bg-emerald-500/15 text-emerald-300 border border-emerald-500/25 rounded-xl text-sm font-bold hover:opacity-80 transition"
                            >
                                <span className="material-symbols-outlined text-[18px]">arrow_forward</span>
                                Back to Course
                            </Link>
                        ) : (
                            <button
                                onClick={onRetake}
                                className="flex items-center gap-2 px-5 py-2.5 bg-indigo-500/15 text-indigo-300 border border-indigo-500/25 rounded-xl text-sm font-bold hover:opacity-80 transition"
                            >
                                <span className="material-symbols-outlined text-[18px]">refresh</span>
                                Retake Quiz
                            </button>
                        )}
                        <Link
                            href={`/student/lms/${courseId}`}
                            className="flex items-center gap-2 px-5 py-2.5 bg-slate-800 text-slate-300 border border-slate-700 rounded-xl text-sm font-bold hover:opacity-80 transition"
                        >
                            <span className="material-symbols-outlined text-[18px]">arrow_back</span>
                            Back to Course
                        </Link>
                    </div>
                </div>
            </div>

            {/* Answer review */}
            <div className="bg-[#0F172A] border border-slate-700/60 rounded-2xl p-5">
                <h3 className="text-sm font-bold text-white mb-4 flex items-center gap-2">
                    <span className="material-symbols-outlined text-indigo-400 text-[18px]">fact_check</span>
                    Answer Review
                </h3>
                <div className="space-y-3">
                    {quiz.questions.map((q, idx) => {
                        const res     = (results ?? []).find(r => r.question_id === q.id);
                        const userAns = res?.submitted !== undefined ? parseInt(res.submitted) : null;
                        const correct = res?.is_correct ?? false;

                        return (
                            <div key={q.id} className={`rounded-2xl border p-4 ${correct ? 'bg-emerald-500/5 border-emerald-500/20' : 'bg-red-500/5 border-red-500/20'}`}>
                                <div className="flex items-start gap-2 mb-3">
                                    <span className={`material-symbols-outlined text-[16px] shrink-0 mt-0.5 ${correct ? 'text-emerald-400' : 'text-red-400'}`}>
                                        {correct ? 'check_circle' : 'cancel'}
                                    </span>
                                    <p className="text-xs font-semibold text-slate-200 leading-snug">
                                        <span className="text-slate-500 mr-1">Q{idx+1}.</span>{q.text}
                                    </p>
                                </div>
                                <div className="grid grid-cols-1 gap-1.5 pl-6">
                                    {q.options.map((opt, oi) => {
                                        const isCorrectOpt = q.correct === oi;
                                        const isUserAns    = userAns === oi;
                                        return (
                                            <div key={oi} className={`flex items-center gap-2 text-[11px] px-3 py-1.5 rounded-xl ${
                                                isCorrectOpt              ? 'bg-emerald-500/15 text-emerald-300' :
                                                isUserAns && !isCorrectOpt ? 'bg-red-500/15 text-red-300' :
                                                'text-slate-600'
                                            }`}>
                                                <span className={`material-symbols-outlined text-[12px] shrink-0 ${
                                                    isCorrectOpt              ? 'text-emerald-400' :
                                                    isUserAns && !isCorrectOpt ? 'text-red-400' :
                                                    'text-slate-800'
                                                }`}>
                                                    {isCorrectOpt ? 'check_circle' : isUserAns && !isCorrectOpt ? 'cancel' : 'circle'}
                                                </span>
                                                <span className="flex-1">{opt}</span>
                                                {isCorrectOpt   && <span className="font-bold text-emerald-400 text-[10px]">✓ Correct</span>}
                                                {isUserAns && !isCorrectOpt && <span className="font-bold text-red-400 text-[10px]">Your answer</span>}
                                            </div>
                                        );
                                    })}
                                </div>
                            </div>
                        );
                    })}
                </div>
            </div>
        </div>
    );
}

// ─── Main Quiz Page ───────────────────────────────────────────────────────────
export default function LmsQuiz({ quiz, module: mod, course, quiz_passed }) {
    const [answers,   setAnswers]   = useState({});
    const [submitted, setSubmitted] = useState(false);
    const [submitting,setSubmitting]= useState(false);
    const [result,    setResult]    = useState(null);
    const [expired,   setExpired]   = useState(false);
    const [started,   setStarted]   = useState(false);

    const answeredCount = Object.keys(answers).length;
    const allAnswered   = answeredCount === quiz.questions.length;

    const handleSelect = (questionId, optionIndex) => {
        if (submitted) return;
        setAnswers(prev => ({ ...prev, [questionId]: optionIndex }));
    };

    // Use ref to hold latest answers so the timer-triggered submit is never stale
    const answersRef = useRef(answers);
    useEffect(() => { answersRef.current = answers; }, [answers]);

    const submitQuiz = async (currentAnswers) => {
        if (submitting) return;
        setSubmitting(true);
        try {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
            const res  = await fetch(`/student/lms/${course.id}/quiz/${mod.id}/submit`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ answers: currentAnswers }),
            });
            const data = await res.json();
            setResult(data);
            setSubmitted(true);
        } catch (err) {
            console.error('Quiz submit error:', err);
        }
        setSubmitting(false);
    };

    const handleSubmit = () => submitQuiz(answers);

    // Called by Timer — uses ref so it always gets the latest answers
    const handleExpire = useCallback(() => {
        if (!submitted) {
            setExpired(true);
            submitQuiz(answersRef.current);
        }
    }, [submitted]); // eslint-disable-line

    const handleRetake = () => {
        setAnswers({});
        setSubmitted(false);
        setResult(null);
        setExpired(false);
        setStarted(true);
    };

    // ─── Intro screen ─────────────────────────────────────────────────
    if (!started) {
        return (
            <StudentLayout activePage="lms.quiz" pageTitle={quiz.title}>
                <div className="max-w-xl mx-auto py-8">
                    <div className="bg-[#0F172A] border border-indigo-500/20 rounded-3xl p-10 text-center">
                        {/* Breadcrumb */}
                        <div className="flex items-center justify-center gap-1.5 text-xs text-slate-500 mb-6">
                            <Link href="/student/lms" className="hover:text-indigo-400 transition">Courses</Link>
                            <span className="material-symbols-outlined text-[13px]">chevron_right</span>
                            <Link href={`/student/lms/${course.id}`} className="hover:text-indigo-400 transition">{course.code}</Link>
                            <span className="material-symbols-outlined text-[13px]">chevron_right</span>
                            <span className="text-slate-300">Quiz</span>
                        </div>

                        <div className="w-20 h-20 mx-auto bg-amber-500/10 border border-amber-500/20 rounded-3xl flex items-center justify-center mb-5">
                            <span className="material-symbols-outlined text-amber-400 text-[44px]">quiz</span>
                        </div>

                        <div className="text-[11px] font-bold text-indigo-400 uppercase tracking-widest mb-1">Module {mod.order}</div>
                        <h1 className="text-xl font-bold text-white mb-2">{quiz.title}</h1>
                        <p className="text-sm text-slate-400 mb-8 max-w-sm mx-auto leading-relaxed">
                            Score <span className="text-amber-400 font-semibold">{quiz.pass_score}%</span> or above to pass and unlock the next module.
                        </p>

                        <div className="grid grid-cols-3 gap-3 mb-8 max-w-xs mx-auto">
                            {[
                                { icon: 'help_outline', label: 'Questions', val: quiz.questions.length },
                                { icon: 'timer', label: 'Time Limit', val: `${quiz.time_limit}m` },
                                { icon: 'grade', label: 'Pass Score', val: `${quiz.pass_score}%` },
                            ].map(s => (
                                <div key={s.label} className="bg-slate-800/40 border border-slate-700/50 rounded-2xl p-3">
                                    <span className="material-symbols-outlined text-indigo-400 text-[22px] block mb-1">{s.icon}</span>
                                    <div className="text-sm font-bold text-white">{s.val}</div>
                                    <div className="text-[10px] text-slate-500 uppercase tracking-wider">{s.label}</div>
                                </div>
                            ))}
                        </div>

                        {quiz_passed && (
                            <div className="mb-5 px-4 py-2.5 bg-emerald-500/10 border border-emerald-500/20 rounded-xl text-xs text-emerald-300 font-semibold inline-flex items-center gap-1.5">
                                <span className="material-symbols-outlined text-[14px]">check_circle</span>
                                You already passed this quiz! Retaking for practice.
                            </div>
                        )}

                        <div className="flex gap-3 justify-center">
                            <button
                                onClick={() => setStarted(true)}
                                className="flex items-center gap-2 px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-bold text-sm shadow-lg shadow-indigo-500/20 transition"
                            >
                                <span className="material-symbols-outlined text-[18px]">play_arrow</span>
                                Start Quiz
                            </button>
                            <Link
                                href={`/student/lms/${course.id}`}
                                className="flex items-center gap-2 px-5 py-3 bg-slate-800 text-slate-300 border border-slate-700 rounded-xl font-bold text-sm hover:opacity-80 transition"
                            >
                                <span className="material-symbols-outlined text-[18px]">arrow_back</span>
                                Back
                            </Link>
                        </div>
                    </div>
                </div>
            </StudentLayout>
        );
    }

    // ─── Result screen ─────────────────────────────────────────────────
    if (submitted && result) {
        return (
            <StudentLayout activePage="lms.quiz" pageTitle={quiz.title}>
                <ResultScreen result={result} quiz={quiz} courseId={course.id} onRetake={handleRetake} />
            </StudentLayout>
        );
    }

    // ─── Quiz in progress ──────────────────────────────────────────────
    return (
        <StudentLayout activePage="lms.quiz" pageTitle={quiz.title}>
            <div className="max-w-3xl mx-auto">
                {/* Quiz header */}
                <div className="flex items-center justify-between mb-5 flex-wrap gap-3">
                    <div>
                        <div className="text-[10px] font-bold text-indigo-400 uppercase tracking-widest mb-0.5">
                            {course.code} · Module {mod.order}
                        </div>
                        <h1 className="text-base font-bold text-white">{quiz.title}</h1>
                    </div>
                    <Timer totalSeconds={(quiz.time_limit ?? 15) * 60} onExpire={handleExpire} />
                </div>

                {/* Progress bar */}
                <div className="mb-5">
                    <div className="flex justify-between text-xs text-slate-400 mb-1.5">
                        <span>{answeredCount} of {quiz.questions.length} answered</span>
                        <span className={`font-semibold ${allAnswered ? 'text-emerald-400' : 'text-indigo-400'}`}>
                            {Math.round((answeredCount / quiz.questions.length) * 100)}%
                        </span>
                    </div>
                    <div className="h-1.5 rounded-full bg-slate-800 overflow-hidden">
                        <div
                            className={`h-full rounded-full transition-all duration-500 ${allAnswered ? 'bg-emerald-500' : 'bg-indigo-500'}`}
                            style={{ width: `${(answeredCount / quiz.questions.length) * 100}%` }}
                        />
                    </div>
                </div>

                {/* Time-up banner */}
                {expired && (
                    <div className="flex items-center gap-2 px-4 py-3 mb-5 bg-red-500/10 border border-red-500/20 rounded-xl text-sm text-red-300 font-semibold">
                        <span className="material-symbols-outlined text-[18px]">timer_off</span>
                        Time's up! Submitting automatically…
                    </div>
                )}

                {/* Questions */}
                <div className="space-y-4">
                    {quiz.questions.map((q, qIdx) => {
                        const selected = answers[q.id] ?? null;
                        return (
                            <div key={q.id} className={`bg-[#0F172A] border rounded-2xl overflow-hidden transition-all duration-200 ${
                                selected !== null ? 'border-indigo-500/30 shadow-lg shadow-indigo-500/5' : 'border-slate-700/50'
                            }`}>
                                {/* Question header */}
                                <div className="flex items-start gap-3 p-4 border-b border-slate-800/60">
                                    <div className={`w-7 h-7 rounded-lg flex items-center justify-center text-xs font-bold shrink-0 transition-all ${
                                        selected !== null
                                            ? 'bg-indigo-500/20 text-indigo-300 border border-indigo-500/30'
                                            : 'bg-slate-800 text-slate-500 border border-slate-700'
                                    }`}>
                                        {qIdx + 1}
                                    </div>
                                    <p className="text-sm font-semibold text-white leading-snug flex-1 pt-0.5">{q.text}</p>
                                    {selected !== null && (
                                        <span className="material-symbols-outlined text-indigo-400 text-[18px] shrink-0">check_circle</span>
                                    )}
                                </div>

                                {/* Options */}
                                <div className="p-3 space-y-2">
                                    {q.options.map((opt, oi) => {
                                        const isSelected = selected === oi;
                                        const optLetter  = String.fromCharCode(65 + oi);
                                        return (
                                            <button
                                                key={oi}
                                                onClick={() => handleSelect(q.id, oi)}
                                                disabled={submitted}
                                                className={`w-full flex items-center gap-3 px-4 py-3 rounded-xl text-left text-sm transition-all border ${
                                                    isSelected
                                                        ? 'bg-indigo-500/15 border-indigo-500/35 text-indigo-100 shadow-sm'
                                                        : 'bg-slate-800/30 border-slate-700/50 text-slate-300 hover:border-indigo-500/20 hover:bg-indigo-500/5'
                                                }`}
                                            >
                                                <div className={`w-5 h-5 rounded-full border-2 flex items-center justify-center shrink-0 transition-all ${
                                                    isSelected ? 'border-indigo-400 bg-indigo-500' : 'border-slate-600'
                                                }`}>
                                                    {isSelected && <div className="w-2 h-2 rounded-full bg-white" />}
                                                </div>
                                                <span className="flex-1">{opt}</span>
                                                <span className={`text-[11px] font-bold w-6 h-6 rounded-lg flex items-center justify-center shrink-0 ${
                                                    isSelected ? 'bg-indigo-500/30 text-indigo-200' : 'bg-slate-800 text-slate-600'
                                                }`}>
                                                    {optLetter}
                                                </span>
                                            </button>
                                        );
                                    })}
                                </div>
                            </div>
                        );
                    })}
                </div>

                {/* Submit row */}
                <div className="flex items-center justify-between mt-8 pt-6 border-t border-slate-800 gap-3 flex-wrap">
                    <p className="text-sm text-slate-400">
                        <span className={`font-bold ${allAnswered ? 'text-emerald-400' : 'text-white'}`}>{answeredCount}</span>
                        /{quiz.questions.length} answered
                        {!allAnswered && (
                            <span className="text-amber-400 ml-2 text-xs">
                                — {quiz.questions.length - answeredCount} unanswered
                            </span>
                        )}
                    </p>
                    <div className="flex gap-3">
                        <Link
                            href={`/student/lms/${course.id}`}
                            className="px-4 py-2.5 bg-slate-800 text-slate-400 border border-slate-700 rounded-xl text-sm font-bold hover:opacity-80 transition"
                        >
                            Cancel
                        </Link>
                        <button
                            onClick={handleSubmit}
                            disabled={submitting || !allAnswered}
                            className={`flex items-center gap-2 px-6 py-2.5 rounded-xl text-sm font-bold transition-all ${
                                allAnswered && !submitting
                                    ? 'bg-indigo-600 hover:bg-indigo-700 text-white shadow-lg shadow-indigo-500/20 cursor-pointer'
                                    : 'bg-slate-700/50 text-slate-500 cursor-not-allowed'
                            }`}
                        >
                            {submitting ? (
                                <><span className="material-symbols-outlined text-[16px] animate-spin">progress_activity</span> Grading…</>
                            ) : (
                                <><span className="material-symbols-outlined text-[16px]">send</span> Submit Quiz</>
                            )}
                        </button>
                    </div>
                </div>
            </div>
        </StudentLayout>
    );
}
