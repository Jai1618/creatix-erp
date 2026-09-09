import React, { useState } from 'react';
import { usePage, router } from '@inertiajs/react';
import StaffLayout from '@/Layouts/StaffLayout';

export default function Profile({ user: serverUser, profile: serverProfile }) {
    const { auth, errors } = usePage().props;
    const user = serverUser || auth?.user;
    const userName = user?.name || 'Staff Member';
    const email = user?.email || 'staff@creatix.edu';
    const profile = serverProfile || {};

    const [isEditing, setIsEditing] = useState(false);
    const [isSubmitting, setIsSubmitting] = useState(false);

    const [form, setForm] = useState({
        name: userName,
        phone: user?.phone || '+91 98765 43210',
        phone_alt: profile.phone_alt || '+91 98765 43210',
        address: profile.address || 'Flat 402, Green Glen Heights, Sector 14, City',
        city: profile.city || 'Bangalore',
        state: profile.state || 'Karnataka',
        pincode: profile.pincode || '560001',
        emergency_contact_name: profile.emergency_contact_name || 'Anjali Verma',
        emergency_contact_phone: profile.emergency_contact_phone || '+91 98765 00000',
        emergency_contact_relation: profile.emergency_contact_relation || 'Spouse',
    });

    const handleUpdateSubmit = (e) => {
        e.preventDefault();
        setIsSubmitting(true);

        router.put('/staff/profile', form, {
            preserveScroll: true,
            onSuccess: () => {
                setIsEditing(false);
                setIsSubmitting(false);
            },
            onError: () => setIsSubmitting(false),
        });
    };

    return (
        <StaffLayout activePage="profile" pageTitle="My Profile & Settings">
            <div className="max-w-7xl mx-auto space-y-6">
                {/* Header Profile Card */}
                <div className="bg-[#0F172A] border-2 border-slate-700/80 rounded-3xl p-7 flex flex-col md:flex-row items-center justify-between gap-6 shadow-xl relative overflow-hidden">
                    <div className="flex flex-col md:flex-row items-center gap-6 text-center md:text-left z-10">
                        <div className="w-24 h-24 rounded-2xl bg-[#1E293B] border-2 border-cyan-500/40 flex items-center justify-center text-4xl font-extrabold text-cyan-400 shadow-xl shadow-cyan-950/40 shrink-0">
                            {userName.split(' ').map(n => n[0]).join('').slice(0,2).toUpperCase()}
                        </div>
                        <div>
                            <div className="flex items-center justify-center md:justify-start gap-2.5">
                                <h2 className="text-2xl font-headline font-extrabold text-white tracking-tight">{userName}</h2>
                                <span className="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-cyan-500/20 text-cyan-300 border border-cyan-500/40">Verified</span>
                            </div>
                            <p className="text-sm text-cyan-400 font-bold mt-1">{profile.designation || 'Senior Lecturer'} • {profile.department || 'Computer Science & IT'}</p>
                            <p className="text-xs text-slate-300 mt-1 font-mono font-medium">{email} • ID: <span className="text-white font-bold">{profile.employee_id || 'STF-2023-084'}</span></p>
                        </div>
                    </div>
                    <button 
                        onClick={() => setIsEditing(true)}
                        className="px-5 py-3 bg-cyan-600 hover:bg-cyan-500 text-white font-extrabold text-xs rounded-xl shadow-lg shadow-cyan-950/50 transition-all flex items-center gap-2 cursor-pointer shrink-0 z-10"
                    >
                        <span className="material-symbols-outlined text-[18px]">edit</span>
                        Edit Profile Info
                    </button>
                </div>

                {/* Profile Details Cards */}
                <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {/* Employment Info */}
                    <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl p-6 space-y-4 shadow-xl">
                        <div className="pb-3 border-b border-slate-700">
                            <h3 className="font-headline font-bold text-white text-base">Employment & Official Details</h3>
                            <p className="text-xs text-slate-300 mt-0.5">Faculty designation, branch, and shift configuration</p>
                        </div>
                        <div className="space-y-3.5 text-xs">
                            <div className="flex justify-between py-2 border-b border-slate-800">
                                <span className="text-slate-400 font-semibold">Designation:</span>
                                <span className="font-bold text-white text-sm">{profile.designation || 'Senior Lecturer'}</span>
                            </div>
                            <div className="flex justify-between py-2 border-b border-slate-800">
                                <span className="text-slate-400 font-semibold">Department:</span>
                                <span className="font-bold text-white text-sm">{profile.department || 'Computer Science & IT'}</span>
                            </div>
                            <div className="flex justify-between py-2 border-b border-slate-800">
                                <span className="text-slate-400 font-semibold">Assigned Branch:</span>
                                <span className="font-bold text-cyan-300 text-sm">{profile.branch || 'Creatix HQ'}</span>
                            </div>
                            <div className="flex justify-between py-2 border-b border-slate-800">
                                <span className="text-slate-400 font-semibold">Date of Joining:</span>
                                <span className="font-bold text-white font-mono text-xs">{profile.joining_date || 'August 12, 2020'}</span>
                            </div>
                            <div className="flex justify-between py-2 border-b border-slate-800">
                                <span className="text-slate-400 font-semibold">Shift Schedule:</span>
                                <span className="font-bold text-emerald-400 font-mono text-xs">{profile.shift || '09:00 AM - 05:00 PM'}</span>
                            </div>
                            <div className="flex justify-between py-2">
                                <span className="text-slate-400 font-semibold">Employment Status:</span>
                                <span className="font-extrabold text-emerald-300 bg-emerald-500/15 px-3 py-1 rounded-full border border-emerald-500/30 uppercase text-[11px]">{profile.employment_status || 'Permanent / Full-Time'}</span>
                            </div>
                        </div>
                    </div>

                    {/* Contact & Personal */}
                    <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl p-6 space-y-4 shadow-xl">
                        <div className="pb-3 border-b border-slate-700">
                            <h3 className="font-headline font-bold text-white text-base">Contact & Residential Details</h3>
                            <p className="text-xs text-slate-300 mt-0.5">Primary communication and emergency reach info</p>
                        </div>
                        <div className="space-y-3.5 text-xs">
                            <div className="flex justify-between py-2 border-b border-slate-800">
                                <span className="text-slate-400 font-semibold">Primary Phone:</span>
                                <span className="font-bold text-white font-mono text-sm">{form.phone}</span>
                            </div>
                            <div className="flex justify-between py-2 border-b border-slate-800">
                                <span className="text-slate-400 font-semibold">Alternate Phone:</span>
                                <span className="font-bold text-white font-mono text-sm">{form.phone_alt}</span>
                            </div>
                            <div className="flex justify-between py-2 border-b border-slate-800">
                                <span className="text-slate-400 font-semibold">Work Email:</span>
                                <span className="font-bold text-cyan-300 font-mono text-xs">{email}</span>
                            </div>
                            <div className="flex justify-between py-2 border-b border-slate-800">
                                <span className="text-slate-400 font-semibold">Residential Address:</span>
                                <span className="font-bold text-white max-w-xs text-right truncate text-xs">{form.address}</span>
                            </div>
                            <div className="flex justify-between py-2">
                                <span className="text-slate-400 font-semibold">Emergency Contact:</span>
                                <span className="font-bold text-amber-300 font-mono text-xs">{form.emergency_contact_phone} ({form.emergency_contact_relation})</span>
                            </div>
                        </div>
                    </div>
                </div>

                {/* EDIT PROFILE MODAL */}
                {isEditing && (
                    <div className="fixed inset-0 z-50 flex items-center justify-center p-4">
                        <div className="absolute inset-0 bg-black/80 backdrop-blur-md" onClick={() => !isSubmitting && setIsEditing(false)} />
                        <form onSubmit={handleUpdateSubmit} className="relative w-full max-w-md bg-[#0F172A] border-2 border-slate-700 rounded-3xl shadow-2xl z-10 space-y-4 p-6">
                            <div className="flex items-center justify-between pb-3 border-b border-slate-700">
                                <div>
                                    <h3 className="font-headline font-bold text-white text-base">Edit Profile Information</h3>
                                    <p className="text-xs text-slate-400">Update your personal and contact details</p>
                                </div>
                                <button type="button" onClick={() => setIsEditing(false)} className="text-slate-400 hover:text-white p-1 rounded-lg hover:bg-slate-800 cursor-pointer">
                                    <span className="material-symbols-outlined">close</span>
                                </button>
                            </div>

                            {errors && Object.keys(errors).length > 0 && (
                                <div className="p-3 bg-red-950/80 border border-red-500/40 rounded-xl text-red-200 text-xs font-semibold">
                                    {Object.values(errors)[0]}
                                </div>
                            )}

                            <div className="space-y-3.5 text-xs">
                                <div>
                                    <label className="block text-slate-300 font-bold uppercase tracking-wider mb-1">Full Name</label>
                                    <input 
                                        type="text" 
                                        value={form.name} 
                                        onChange={e => setForm({ ...form, name: e.target.value })} 
                                        className="w-full bg-[#1E293B] border border-slate-700 rounded-xl p-2.5 text-white font-medium outline-none focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400"
                                    />
                                </div>
                                <div className="grid grid-cols-2 gap-3">
                                    <div>
                                        <label className="block text-slate-300 font-bold uppercase tracking-wider mb-1">Primary Phone</label>
                                        <input 
                                            type="text" 
                                            value={form.phone} 
                                            onChange={e => setForm({ ...form, phone: e.target.value })} 
                                            className="w-full bg-[#1E293B] border border-slate-700 rounded-xl p-2.5 text-white font-mono font-medium outline-none focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400"
                                        />
                                    </div>
                                    <div>
                                        <label className="block text-slate-300 font-bold uppercase tracking-wider mb-1">Alternate Phone</label>
                                        <input 
                                            type="text" 
                                            value={form.phone_alt} 
                                            onChange={e => setForm({ ...form, phone_alt: e.target.value })} 
                                            className="w-full bg-[#1E293B] border border-slate-700 rounded-xl p-2.5 text-white font-mono font-medium outline-none focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400"
                                        />
                                    </div>
                                </div>
                                <div>
                                    <label className="block text-slate-300 font-bold uppercase tracking-wider mb-1">Residential Address</label>
                                    <input 
                                        type="text" 
                                        value={form.address} 
                                        onChange={e => setForm({ ...form, address: e.target.value })} 
                                        className="w-full bg-[#1E293B] border border-slate-700 rounded-xl p-2.5 text-white font-medium outline-none focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400"
                                    />
                                </div>
                                <div className="grid grid-cols-2 gap-3">
                                    <div>
                                        <label className="block text-slate-300 font-bold uppercase tracking-wider mb-1">Emergency Phone</label>
                                        <input 
                                            type="text" 
                                            value={form.emergency_contact_phone} 
                                            onChange={e => setForm({ ...form, emergency_contact_phone: e.target.value })} 
                                            className="w-full bg-[#1E293B] border border-slate-700 rounded-xl p-2.5 text-white font-mono font-medium outline-none focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400"
                                        />
                                    </div>
                                    <div>
                                        <label className="block text-slate-300 font-bold uppercase tracking-wider mb-1">Relation</label>
                                        <input 
                                            type="text" 
                                            value={form.emergency_contact_relation} 
                                            onChange={e => setForm({ ...form, emergency_contact_relation: e.target.value })} 
                                            className="w-full bg-[#1E293B] border border-slate-700 rounded-xl p-2.5 text-white font-medium outline-none focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400"
                                        />
                                    </div>
                                </div>
                            </div>
                            <div className="flex gap-3 pt-3 border-t border-slate-700">
                                <button 
                                    type="button" 
                                    onClick={() => setIsEditing(false)} 
                                    className="w-1/2 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-xl font-bold text-xs border border-slate-700 cursor-pointer"
                                >
                                    Cancel
                                </button>
                                <button 
                                    type="submit" 
                                    disabled={isSubmitting}
                                    className="w-1/2 py-2.5 bg-cyan-600 hover:bg-cyan-500 text-white rounded-xl font-extrabold text-xs shadow-lg shadow-cyan-950/50 cursor-pointer disabled:opacity-50"
                                >
                                    {isSubmitting ? 'Saving...' : 'Save Changes'}
                                </button>
                            </div>
                        </form>
                    </div>
                )}
            </div>
        </StaffLayout>
    );
}
