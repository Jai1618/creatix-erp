import React from 'react';
import TeacherLayout from '@/Layouts/TeacherLayout';

export default function Tracking() {
    return (
        <TeacherLayout activePage="progress.tracking" pageTitle="Progress Tracking">
            <div className="mb-8">
                <h2 className="font-headline text-2xl font-bold text-white">Progress Tracking</h2>
                <p className="text-slate-400 text-sm mt-1">Analytics on student module completion and academic trends</p>
            </div>
            <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div className="glass-card rounded-xl p-5">
                    <h3 className="font-headline font-bold text-white text-base mb-4">FS-Nov23 Batch Analytics</h3>
                    <div className="space-y-3 text-xs">
                        <div className="flex justify-between text-slate-400"><span>HTML/CSS Module:</span><span className="text-emerald-400 font-bold">100% Completed</span></div>
                        <div className="flex justify-between text-slate-400"><span>JavaScript ES6:</span><span className="text-indigo-400 font-bold">75% Completed</span></div>
                        <div className="flex justify-between text-slate-400"><span>React Fundamentals:</span><span className="text-amber-400 font-bold">40% Completed</span></div>
                    </div>
                </div>
                <div className="glass-card rounded-xl p-5">
                    <h3 className="font-headline font-bold text-white text-base mb-4">DS-Oct23 Batch Analytics</h3>
                    <div className="space-y-3 text-xs">
                        <div className="flex justify-between text-slate-400"><span>Python Basics:</span><span className="text-emerald-400 font-bold">100% Completed</span></div>
                        <div className="flex justify-between text-slate-400"><span>Data Analysis (Pandas):</span><span className="text-indigo-400 font-bold">60% Completed</span></div>
                        <div className="flex justify-between text-slate-400"><span>Machine Learning:</span><span className="text-slate-500 font-bold">0% Started</span></div>
                    </div>
                </div>
            </div>
        </TeacherLayout>
    );
}
