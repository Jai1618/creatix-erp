import React from 'react';
import SalesLayout from '@/Layouts/SalesLayout';

export default function StudentProfile() {
    return (
        <SalesLayout activePage="students-profile" pageTitle="Student Sales Profile">
            <div className="max-w-2xl mx-auto glass-card rounded-xl p-6 space-y-4">
                <h3 className="font-headline font-bold text-white text-base">Aryan Sharma Profile</h3>
                <div className="text-xs space-y-2 text-slate-300">
                    <div><span className="text-slate-500 font-bold uppercase">Enrolled Course:</span> Full Stack Web Development</div>
                    <div><span className="text-slate-500 font-bold uppercase">Total Fee:</span> ₹45,000</div>
                    <div><span className="text-slate-500 font-bold uppercase">Paid:</span> ₹30,000</div>
                    <div><span className="text-slate-500 font-bold uppercase">Sales Executive:</span> Sales Exec A</div>
                </div>
            </div>
        </SalesLayout>
    );
}
