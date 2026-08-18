import React, { useState } from 'react';
import { usePage } from '@inertiajs/react';
import StaffLayout from '@/Layouts/StaffLayout';

export default function Profile() {
    const { auth } = usePage().props;
    const user = auth?.user;
    const userName = user?.name || 'Rahul Verma';
    const email = user?.email || 'rahul.verma@creatix.edu';

    const [isEditing, setIsEditing] = useState(false);
    const [phone, setPhone] = useState('+91 98765 43210');
    const [address, setAddress] = useState('Flat 402, Green Glen Heights, Sector 14, City');

    return (
        <StaffLayout activePage="profile" pageTitle="My Profile & Settings">
            <div className="max-w-7xl mx-auto space-y-6">
                {/* Header Profile Card */}
                <div className="glass-card p-6 flex flex-col md:flex-row items-center justify-between gap-6">
                    <div className="flex flex-col md:flex-row items-center gap-5 text-center md:text-left">
                        <div className="w-20 h-20 rounded-2xl bg-indigo-500/20 border-2 border-indigo-500/30 flex items-center justify-center text-3xl font-bold text-indigo-400">
                            {userName.split(' ').map(n => n[0]).join('').slice(0,2).toUpperCase()}
                        </div>
                        <div>
                            <h2 className="text-2xl font-headline font-bold text-white">{userName}</h2>
                            <p className="text-sm text-indigo-400 font-semibold">Senior Lecturer • Computer Science & IT</p>
                            <p className="text-xs text-slate-400 mt-1 font-mono">{email} | ID: STF-2023-084</p>
                        </div>
                    </div>
                    <button 
                        onClick={() => setIsEditing(true)}
                        className="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs rounded-xl shadow-lg shadow-indigo-500/20 transition-all flex items-center gap-1.5 cursor-pointer"
                    >
                        <span className="material-symbols-outlined text-[16px]">edit</span>
                        Edit Profile
                    </button>
                </div>

                {/* Profile Details Cards */}
                <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {/* Employment Info */}
                    <div className="glass-card p-6 space-y-4">
                        <h3 className="font-headline font-bold text-white text-base pb-2 border-b border-white/10">Employment & Position Details</h3>
                        <div className="space-y-3 text-xs">
                            <div className="flex justify-between py-1 border-b border-white/5">
                                <span className="text-slate-400">Designation:</span>
                                <span className="font-semibold text-white">Senior Lecturer</span>
                            </div>
                            <div className="flex justify-between py-1 border-b border-white/5">
                                <span className="text-slate-400">Department:</span>
                                <span className="font-semibold text-white">Computer Science & IT</span>
                            </div>
                            <div className="flex justify-between py-1 border-b border-white/5">
                                <span className="text-slate-400">Date of Joining:</span>
                                <span className="font-semibold text-white font-mono">August 12, 2020</span>
                            </div>
                            <div className="flex justify-between py-1 border-b border-white/5">
                                <span className="text-slate-400">Shift Timings:</span>
                                <span className="font-semibold text-emerald-400 font-mono">09:00 AM - 05:00 PM</span>
                            </div>
                            <div className="flex justify-between py-1">
                                <span className="text-slate-400">Employment Status:</span>
                                <span className="font-bold text-emerald-400 uppercase">Permanent / Full-Time</span>
                            </div>
                        </div>
                    </div>

                    {/* Contact & Personal */}
                    <div className="glass-card p-6 space-y-4">
                        <h3 className="font-headline font-bold text-white text-base pb-2 border-b border-white/10">Contact & Personal Details</h3>
                        <div className="space-y-3 text-xs">
                            <div className="flex justify-between py-1 border-b border-white/5">
                                <span className="text-slate-400">Phone Number:</span>
                                <span className="font-semibold text-white font-mono">{phone}</span>
                            </div>
                            <div className="flex justify-between py-1 border-b border-white/5">
                                <span className="text-slate-400">Work Email:</span>
                                <span className="font-semibold text-white font-mono">{email}</span>
                            </div>
                            <div className="flex justify-between py-1 border-b border-white/5">
                                <span className="text-slate-400">Residential Address:</span>
                                <span className="font-semibold text-white max-w-xs text-right truncate">{address}</span>
                            </div>
                            <div className="flex justify-between py-1 border-b border-white/5">
                                <span className="text-slate-400">Emergency Contact:</span>
                                <span className="font-semibold text-white font-mono">+91 98765 00000 (Spouse)</span>
                            </div>
                        </div>
                    </div>
                </div>

                {/* EDIT PROFILE MODAL */}
                {isEditing && (
                    <div className="fixed inset-0 z-50 flex items-center justify-center p-4">
                        <div className="absolute inset-0 bg-black/70 backdrop-blur-sm" onClick={() => setIsEditing(false)} />
                        <div className="relative w-full max-w-md bg-[#16213E] border border-white/10 rounded-2xl shadow-2xl z-10 space-y-4 p-6">
                            <div className="flex items-center justify-between pb-3 border-b border-white/10">
                                <h3 className="font-headline font-bold text-white text-base">Edit Profile Information</h3>
                                <button onClick={() => setIsEditing(false)} className="text-slate-400 hover:text-white">
                                    <span className="material-symbols-outlined">close</span>
                                </button>
                            </div>
                            <div className="space-y-4 text-xs">
                                <div>
                                    <label className="block text-slate-400 font-bold uppercase tracking-wider mb-2">Phone Number</label>
                                    <input 
                                        type="text" 
                                        value={phone} 
                                        onChange={e => setPhone(e.target.value)} 
                                        className="w-full bg-[#1A1A2E] border border-white/10 rounded-xl px-3.5 py-2.5 text-white outline-none focus:border-indigo-500 font-mono"
                                    />
                                </div>
                                <div>
                                    <label className="block text-slate-400 font-bold uppercase tracking-wider mb-2">Residential Address</label>
                                    <textarea 
                                        rows="3" 
                                        value={address} 
                                        onChange={e => setAddress(e.target.value)} 
                                        className="w-full bg-[#1A1A2E] border border-white/10 rounded-xl p-3 text-white resize-none outline-none focus:border-indigo-500"
                                    />
                                </div>
                            </div>
                            <div className="flex gap-3 pt-3 border-t border-white/10">
                                <button onClick={() => setIsEditing(false)} className="w-1/2 py-2.5 bg-white/5 hover:bg-white/10 text-slate-300 rounded-xl font-semibold text-xs">Cancel</button>
                                <button onClick={() => setIsEditing(false)} className="w-1/2 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl font-bold text-xs shadow-lg shadow-indigo-500/20">Save Changes</button>
                            </div>
                        </div>
                    </div>
                )}
            </div>
        </StaffLayout>
    );
}
