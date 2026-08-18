import React from 'react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Progress() {
    return (
        <AdminLayout activePage="lms-progress" pageTitle="Student Progress">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">LMS Course Progress Tracking</h2>
                    <p className="text-slate-400 text-sm mt-1">Monitor learning path, watches, and assignment submission progress for students</p>
                </div>
            </div>

            <div className="glass-card rounded-xl overflow-hidden">
                <div className="px-5 py-4 border-b border-white/10 bg-[#1A1A2E]/50 flex justify-between items-center">
                    <h4 className="font-headline font-bold text-white text-sm">Student Performance Index</h4>
                </div>
                <table className="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr className="bg-[#1A1A2E]/30 border-b border-white/5">
                            {['Student Name', 'Enrolled Course', 'Video Lessons Watched', 'Submitted Assignments', 'Completed Quizzes'].map((h, i) => (
                                <th key={i} className="px-5 py-3 font-bold uppercase tracking-wider text-slate-400">{h}</th>
                            ))}
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-white/5">
                        {[
                            ['Arjun Kapoor', 'Data Science Pro', '18 / 20', '4 / 4', '3 / 3', 'emerald'],
                            ['Priya Sharma', 'Full Stack Dev', '12 / 24', '2 / 3', '1 / 2', 'amber'],
                            ['Rahul Menon', 'Data Science Pro', '4 / 20', '1 / 4', '0 / 3', 'red'],
                        ].map(([name, course, video, assign, quiz, c], idx) => (
                            <tr key={idx} className="hover:bg-white/3">
                                <td className="px-5 py-3.5 font-bold text-white">{name}</td>
                                <td className="px-5 py-3.5 text-slate-400">{course}</td>
                                <td className="px-5 py-3.5 font-mono text-slate-300">{video}</td>
                                <td className="px-5 py-3.5 font-mono text-slate-300">{assign}</td>
                                <td className="px-5 py-3.5">
                                    <span className={`px-2.5 py-1 text-xs font-bold rounded bg-${c}-500/10 text-${c}-400 border border-${c}-500/20 capitalize font-mono`}>
                                        {quiz}
                                    </span>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </AdminLayout>
    );
}
