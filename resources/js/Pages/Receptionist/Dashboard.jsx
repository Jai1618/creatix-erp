import React from 'react';
import ReceptionistLayout from '@/Layouts/ReceptionistLayout';

export default function Dashboard() {
    return (
        <ReceptionistLayout activePage="dashboard" pageTitle="Receptionist & HR Portal">
            <div className="max-w-4xl mx-auto space-y-6">
                <div className="glass-card rounded-xl p-6">
                    <h2 className="font-headline font-bold text-white text-xl">Front Desk & HR Console</h2>
                    <p className="text-slate-400 text-sm mt-1">Manage walk-in visitors, inquiries, and staff attendance</p>
                </div>
                <div className="grid grid-cols-3 gap-4">
                    <div className="glass-card rounded-xl p-5"><div className="text-2xl font-bold text-cyan-400">14</div><div className="text-xs text-slate-400 mt-1">Today's Visitors</div></div>
                    <div className="glass-card rounded-xl p-5"><div className="text-2xl font-bold text-emerald-400">45</div><div className="text-xs text-slate-400 mt-1">Staff Checked In</div></div>
                    <div className="glass-card rounded-xl p-5"><div className="text-2xl font-bold text-amber-400">3</div><div className="text-xs text-slate-400 mt-1">Pending Leave Requests</div></div>
                </div>
            </div>
        </ReceptionistLayout>
    );
}
