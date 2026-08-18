import React from 'react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Settings() {
    return (
        <AdminLayout activePage="branches" pageTitle="Branch Settings">
            <div className="flex justify-between items-end mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white mb-2">Edit Branch Details</h2>
                    <p className="text-slate-400 text-sm">Manage configuration, working hours, and operational details for the North Campus branch.</p>
                </div>
                <div className="flex items-center gap-2 bg-[#16213E] px-3 py-1.5 rounded-full border border-white/10">
                    <div className="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></div>
                    <span className="text-xs font-medium text-slate-300">Active Branch</span>
                </div>
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div className="lg:col-span-2 space-y-6">
                    <div className="glass-card rounded-xl p-6">
                        <div className="flex items-center gap-3 mb-6 border-b border-white/10 pb-4">
                            <div className="w-8 h-8 rounded-lg bg-indigo-500/20 flex items-center justify-center text-indigo-400">
                                <span className="material-symbols-outlined text-lg">domain</span>
                            </div>
                            <h3 className="font-headline text-lg font-semibold text-white">General Information</h3>
                        </div>
                        <div className="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div className="space-y-1.5">
                                <label className="text-xs font-semibold text-slate-400 uppercase tracking-wider">Branch Name</label>
                                <input className="w-full bg-[#16213E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-indigo-500" type="text" defaultValue="North Campus Main"/>
                            </div>
                            <div className="space-y-1.5">
                                <label className="text-xs font-semibold text-slate-400 uppercase tracking-wider">Branch Code</label>
                                <input className="w-full bg-[#16213E]/50 border border-white/5 rounded-lg px-3 py-2 text-sm text-slate-500 cursor-not-allowed" disabled type="text" defaultValue="BR-NC-01"/>
                            </div>
                            <div className="space-y-1.5 md:col-span-2">
                                <label className="text-xs font-semibold text-slate-400 uppercase tracking-wider">Address</label>
                                <textarea className="w-full bg-[#16213E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white resize-none" rows="2" defaultValue="124 Tech Park Avenue, Innovation District, Sector 4, Silicon Valley"></textarea>
                            </div>
                            <div className="space-y-1.5">
                                <label className="text-xs font-semibold text-slate-400 uppercase tracking-wider">Contact Email</label>
                                <input className="w-full bg-[#16213E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white" type="email" defaultValue="admin.north@creatix.edu"/>
                            </div>
                            <div className="space-y-1.5">
                                <label className="text-xs font-semibold text-slate-400 uppercase tracking-wider">Phone Number</label>
                                <input className="w-full bg-[#16213E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white" type="tel" defaultValue="+1 (555) 123-4567"/>
                            </div>
                        </div>
                    </div>

                    <div className="glass-card rounded-xl p-6">
                        <div className="flex items-center justify-between mb-6 border-b border-white/10 pb-4">
                            <div className="flex items-center gap-3">
                                <div className="w-8 h-8 rounded-lg bg-cyan-500/20 flex items-center justify-center text-cyan-400">
                                    <span className="material-symbols-outlined text-lg">schedule</span>
                                </div>
                                <h3 className="font-headline text-lg font-semibold text-white">Working Hours Configuration</h3>
                            </div>
                        </div>
                        <div className="space-y-3">
                            {['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'].map((day, idx) => (
                                <div key={idx} className="flex items-center justify-between p-3 rounded-lg bg-[#16213E]/50 border border-white/5">
                                    <span className="text-sm font-medium text-white">{day}</span>
                                    <div className="flex items-center gap-3">
                                        <input className="bg-[#16213E] border border-white/10 rounded-md px-2 py-1 text-sm text-white" type="time" defaultValue="08:00"/>
                                        <span className="text-slate-500 text-sm">to</span>
                                        <input className="bg-[#16213E] border border-white/10 rounded-md px-2 py-1 text-sm text-white" type="time" defaultValue="17:00"/>
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>
                </div>

                <div className="space-y-6">
                    <div className="glass-card rounded-xl p-6 border-t-4 border-t-purple-500">
                        <h3 className="font-headline text-lg font-semibold mb-4 text-white flex items-center gap-2">
                            <span className="material-symbols-outlined text-purple-400">manage_accounts</span> Branch Management
                        </h3>
                        <div className="space-y-1.5">
                            <label className="text-xs font-semibold text-slate-400 uppercase tracking-wider">Assigned Manager</label>
                            <select className="w-full bg-[#16213E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white">
                                <option>Rajesh Kumar</option>
                                <option>Sarah Jenkins</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </AdminLayout>
    );
}
