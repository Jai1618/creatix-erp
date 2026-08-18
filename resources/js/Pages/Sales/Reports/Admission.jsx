import React from 'react';
import SalesLayout from '@/Layouts/SalesLayout';

export default function ReportsAdmission() {
    return (
        <SalesLayout activePage="reports-admission" pageTitle="Admission Report">
            <div className="glass-card rounded-xl p-6">
                <h3 className="font-headline font-bold text-white text-base mb-4">Course-wise Admissions (July 2026)</h3>
                <div className="space-y-3 text-xs">
                    <div className="flex justify-between text-slate-400"><span>Full Stack Web Development:</span><span className="text-white font-bold">18 Admissions</span></div>
                    <div className="flex justify-between text-slate-400"><span>Data Science Pro:</span><span className="text-white font-bold">12 Admissions</span></div>
                    <div className="flex justify-between text-slate-400"><span>Web Development:</span><span className="text-white font-bold">8 Admissions</span></div>
                </div>
            </div>
        </SalesLayout>
    );
}
