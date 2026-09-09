import React, { useState } from 'react';
import StudentLayout from '@/Layouts/StudentLayout';
import { usePage } from '@inertiajs/react';

export default function Profile() {
    const { auth } = usePage().props;
    const user = auth?.user;
    const userName = user?.name || 'Rahul Sharma';
    const userEmail = user?.email || 'rahul.student@creatix.edu';

    const [activeTab, setActiveTab] = useState('personal');
    const [isIdCardModalOpen, setIsIdCardModalOpen] = useState(false);
    const [savedToast, setSavedToast] = useState(false);

    const [formData, setFormData] = useState({
        phone: '+91 98765 43210',
        emergencyContact: '+91 98765 00000',
        dob: '2002-05-14',
        bloodGroup: 'O+',
        address: 'Flat 402, Greenfield Residency, Sector 62, Noida, UP - 201301',
        guardianName: 'Sanjay Sharma',
        guardianRelation: 'Father',
        guardianPhone: '+91 98765 11111',
    });

    const handleSave = (e) => {
        e.preventDefault();
        setSavedToast(true);
        setTimeout(() => setSavedToast(false), 3500);
    };

    return (
        <StudentLayout activePage="profile" pageTitle="My Student Profile">
            <div className="space-y-8 pb-8 w-full max-w-6xl mx-auto">
                {/* Profile Header Banner */}
                <div className="p-6 sm:p-8 rounded-2xl bg-gradient-to-r from-[#0F172A] via-[#1E293B] to-[#0F172A] border border-slate-700/80 shadow-lg relative overflow-hidden flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div className="flex items-center gap-5 relative z-10">
                        <div className="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl bg-gradient-to-tr from-indigo-600 via-indigo-500 to-cyan-500 text-white border-2 border-indigo-400/40 flex items-center justify-center font-headline font-black text-3xl shadow-xl shadow-indigo-600/30 shrink-0">
                            {userName.split(' ').map(n => n[0]).join('').slice(0, 2).toUpperCase()}
                        </div>
                        <div>
                            <div className="flex flex-wrap items-center gap-2 mb-1">
                                <span className="px-2.5 py-0.5 rounded-full bg-emerald-500/10 text-emerald-400 text-xs font-bold border border-emerald-500/20 flex items-center gap-1">
                                    <span className="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                    Enrolled Student
                                </span>
                                <span className="px-2.5 py-0.5 rounded-full bg-indigo-500/10 text-indigo-300 text-xs font-semibold border border-indigo-500/20">
                                    Batch FS-Nov23
                                </span>
                            </div>
                            <h2 className="font-headline font-black text-2xl sm:text-3xl text-white tracking-tight">{userName}</h2>
                            <p className="text-slate-300 text-xs sm:text-sm mt-0.5">
                                Enrollment ID: <span className="font-mono text-indigo-400 font-bold">EN2024001</span> · Full Stack Web & AI
                            </p>
                        </div>
                    </div>

                    <div className="flex flex-wrap items-center gap-3 relative z-10">
                        <button 
                            onClick={() => setIsIdCardModalOpen(true)}
                            className="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold shadow-lg shadow-indigo-600/25 transition-all"
                        >
                            <span className="material-symbols-outlined text-[18px]">badge</span>
                            View Digital ID Card
                        </button>
                    </div>

                    {/* Background glow */}
                    <div className="absolute -right-10 -bottom-10 w-48 h-48 bg-cyan-500/10 rounded-full blur-3xl pointer-events-none"></div>
                </div>

                {/* Toast alert */}
                {savedToast && (
                    <div className="p-4 rounded-xl bg-emerald-950/90 border border-emerald-500/50 text-emerald-200 text-sm font-semibold flex items-center gap-2 shadow-lg animate-in fade-in duration-200">
                        <span className="material-symbols-outlined text-emerald-400">check_circle</span>
                        Student profile changes updated successfully!
                    </div>
                )}

                {/* Tabs Navigation */}
                <div className="flex items-center gap-2 border-b border-slate-800 pb-2 overflow-x-auto">
                    {[
                        { id: 'personal', label: 'Personal Information', icon: 'person' },
                        { id: 'academic', label: 'Academic & Course Details', icon: 'school' },
                        { id: 'guardian', label: 'Guardian & Emergency', icon: 'family_restroom' },
                        { id: 'security', label: 'Login & Password', icon: 'lock' },
                    ].map(tab => (
                        <button
                            key={tab.id}
                            onClick={() => setActiveTab(tab.id)}
                            className={`flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all whitespace-nowrap ${
                                activeTab === tab.id
                                    ? 'bg-indigo-500/15 text-indigo-300 border border-indigo-500/30 shadow-[0_0_12px_rgba(99,102,241,0.15)]'
                                    : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/60'
                            }`}
                        >
                            <span className="material-symbols-outlined text-[18px]">{tab.icon}</span>
                            {tab.label}
                        </button>
                    ))}
                </div>

                {/* Tab 1: Personal Information */}
                {activeTab === 'personal' && (
                    <form onSubmit={handleSave} className="bg-[#0F172A] border border-slate-700/80 rounded-2xl p-6 sm:p-8 shadow-lg space-y-6">
                        <div className="flex items-center justify-between border-b border-slate-800 pb-4">
                            <h3 className="font-headline font-bold text-white text-base">Contact & Personal Details</h3>
                            <span className="text-xs text-slate-400">Manage contact information</span>
                        </div>

                        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Full Name</label>
                                <input 
                                    type="text" 
                                    disabled 
                                    value={userName} 
                                    className="w-full bg-slate-800/50 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-slate-300 cursor-not-allowed font-medium"
                                />
                            </div>

                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Email Address</label>
                                <input 
                                    type="email" 
                                    disabled 
                                    value={userEmail} 
                                    className="w-full bg-slate-800/50 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-slate-300 cursor-not-allowed font-medium"
                                />
                            </div>

                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Mobile Number</label>
                                <input 
                                    type="tel" 
                                    value={formData.phone}
                                    onChange={(e) => setFormData({ ...formData, phone: e.target.value })}
                                    className="w-full bg-slate-800 border border-slate-700 focus:border-indigo-500 rounded-xl px-4 py-2.5 text-sm text-white font-medium outline-none transition-colors"
                                />
                            </div>

                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Date of Birth</label>
                                <input 
                                    type="date" 
                                    value={formData.dob}
                                    onChange={(e) => setFormData({ ...formData, dob: e.target.value })}
                                    className="w-full bg-slate-800 border border-slate-700 focus:border-indigo-500 rounded-xl px-4 py-2.5 text-sm text-white font-medium outline-none transition-colors"
                                />
                            </div>

                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Blood Group</label>
                                <select 
                                    value={formData.bloodGroup}
                                    onChange={(e) => setFormData({ ...formData, bloodGroup: e.target.value })}
                                    className="w-full bg-slate-800 border border-slate-700 focus:border-indigo-500 rounded-xl px-4 py-2.5 text-sm text-white font-medium outline-none transition-colors"
                                >
                                    <option value="A+">A+</option>
                                    <option value="A-">A-</option>
                                    <option value="B+">B+</option>
                                    <option value="B-">B-</option>
                                    <option value="O+">O+</option>
                                    <option value="O-">O-</option>
                                    <option value="AB+">AB+</option>
                                    <option value="AB-">AB-</option>
                                </select>
                            </div>

                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Emergency Phone</label>
                                <input 
                                    type="tel" 
                                    value={formData.emergencyContact}
                                    onChange={(e) => setFormData({ ...formData, emergencyContact: e.target.value })}
                                    className="w-full bg-slate-800 border border-slate-700 focus:border-indigo-500 rounded-xl px-4 py-2.5 text-sm text-white font-medium outline-none transition-colors"
                                />
                            </div>

                            <div className="sm:col-span-2 lg:col-span-3">
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Residential Address</label>
                                <textarea 
                                    rows="2"
                                    value={formData.address}
                                    onChange={(e) => setFormData({ ...formData, address: e.target.value })}
                                    className="w-full bg-slate-800 border border-slate-700 focus:border-indigo-500 rounded-xl px-4 py-2.5 text-sm text-white font-medium outline-none transition-colors"
                                />
                            </div>
                        </div>

                        <div className="flex justify-end pt-4 border-t border-slate-800">
                            <button 
                                type="submit"
                                className="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-sm shadow-lg shadow-indigo-600/30 transition-all flex items-center gap-2"
                            >
                                <span className="material-symbols-outlined text-[18px]">save</span>
                                Save Changes
                            </button>
                        </div>
                    </form>
                )}

                {/* Tab 2: Academic & Course Details */}
                {activeTab === 'academic' && (
                    <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl p-6 sm:p-8 shadow-lg space-y-6">
                        <div className="flex items-center justify-between border-b border-slate-800 pb-4">
                            <h3 className="font-headline font-bold text-white text-base">Academic Enrollment Information</h3>
                            <span className="text-xs text-emerald-400 font-bold bg-emerald-500/10 px-2.5 py-1 rounded-full border border-emerald-500/20">Verified & Active</span>
                        </div>

                        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 text-sm">
                            <div className="p-4 rounded-xl bg-slate-800/50 border border-slate-700/70">
                                <span className="text-slate-400 block text-xs font-bold uppercase mb-1">Course Program</span>
                                <span className="text-white font-bold text-base">Full Stack Web Development & AI</span>
                            </div>
                            <div className="p-4 rounded-xl bg-slate-800/50 border border-slate-700/70">
                                <span className="text-slate-400 block text-xs font-bold uppercase mb-1">Batch Code</span>
                                <span className="text-indigo-400 font-mono font-bold text-base">FS-Nov23</span>
                            </div>
                            <div className="p-4 rounded-xl bg-slate-800/50 border border-slate-700/70">
                                <span className="text-slate-400 block text-xs font-bold uppercase mb-1">Enrollment / Roll No</span>
                                <span className="text-cyan-400 font-mono font-bold text-base">EN2024001</span>
                            </div>
                            <div className="p-4 rounded-xl bg-slate-800/50 border border-slate-700/70">
                                <span className="text-slate-400 block text-xs font-bold uppercase mb-1">Admission Date</span>
                                <span className="text-white font-medium">15 Nov 2023</span>
                            </div>
                            <div className="p-4 rounded-xl bg-slate-800/50 border border-slate-700/70">
                                <span className="text-slate-400 block text-xs font-bold uppercase mb-1">Current Semester</span>
                                <span className="text-white font-medium">Semester 3 (Advanced Frameworks)</span>
                            </div>
                            <div className="p-4 rounded-xl bg-slate-800/50 border border-slate-700/70">
                                <span className="text-slate-400 block text-xs font-bold uppercase mb-1">Mentor Faculty</span>
                                <span className="text-white font-medium">Dr. Priya Sharma (Tech Lead)</span>
                            </div>
                        </div>
                    </div>
                )}

                {/* Tab 3: Guardian Details */}
                {activeTab === 'guardian' && (
                    <form onSubmit={handleSave} className="bg-[#0F172A] border border-slate-700/80 rounded-2xl p-6 sm:p-8 shadow-lg space-y-6">
                        <div className="flex items-center justify-between border-b border-slate-800 pb-4">
                            <h3 className="font-headline font-bold text-white text-base">Parent / Guardian Records</h3>
                            <span className="text-xs text-slate-400">Official emergency contact details</span>
                        </div>

                        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Guardian Name</label>
                                <input 
                                    type="text" 
                                    value={formData.guardianName}
                                    onChange={(e) => setFormData({ ...formData, guardianName: e.target.value })}
                                    className="w-full bg-slate-800 border border-slate-700 focus:border-indigo-500 rounded-xl px-4 py-2.5 text-sm text-white font-medium outline-none"
                                />
                            </div>

                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Relationship</label>
                                <input 
                                    type="text" 
                                    value={formData.guardianRelation}
                                    onChange={(e) => setFormData({ ...formData, guardianRelation: e.target.value })}
                                    className="w-full bg-slate-800 border border-slate-700 focus:border-indigo-500 rounded-xl px-4 py-2.5 text-sm text-white font-medium outline-none"
                                />
                            </div>

                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Guardian Phone</label>
                                <input 
                                    type="tel" 
                                    value={formData.guardianPhone}
                                    onChange={(e) => setFormData({ ...formData, guardianPhone: e.target.value })}
                                    className="w-full bg-slate-800 border border-slate-700 focus:border-indigo-500 rounded-xl px-4 py-2.5 text-sm text-white font-medium outline-none"
                                />
                            </div>
                        </div>

                        <div className="flex justify-end pt-4 border-t border-slate-800">
                            <button 
                                type="submit"
                                className="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-sm shadow-lg shadow-indigo-600/30 transition-all flex items-center gap-2"
                            >
                                <span className="material-symbols-outlined text-[18px]">save</span>
                                Update Guardian Details
                            </button>
                        </div>
                    </form>
                )}

                {/* Tab 4: Security */}
                {activeTab === 'security' && (
                    <form onSubmit={handleSave} className="bg-[#0F172A] border border-slate-700/80 rounded-2xl p-6 sm:p-8 shadow-lg space-y-6 max-w-xl">
                        <div className="flex items-center justify-between border-b border-slate-800 pb-4">
                            <h3 className="font-headline font-bold text-white text-base">Change Student Account Password</h3>
                        </div>

                        <div className="space-y-4">
                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Current Password</label>
                                <input 
                                    type="password" 
                                    placeholder="••••••••" 
                                    className="w-full bg-slate-800 border border-slate-700 focus:border-indigo-500 rounded-xl px-4 py-2.5 text-sm text-white outline-none"
                                />
                            </div>
                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">New Password</label>
                                <input 
                                    type="password" 
                                    placeholder="••••••••" 
                                    className="w-full bg-slate-800 border border-slate-700 focus:border-indigo-500 rounded-xl px-4 py-2.5 text-sm text-white outline-none"
                                />
                            </div>
                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Confirm New Password</label>
                                <input 
                                    type="password" 
                                    placeholder="••••••••" 
                                    className="w-full bg-slate-800 border border-slate-700 focus:border-indigo-500 rounded-xl px-4 py-2.5 text-sm text-white outline-none"
                                />
                            </div>
                        </div>

                        <div className="flex justify-end pt-4 border-t border-slate-800">
                            <button 
                                type="submit"
                                className="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-sm shadow-lg shadow-indigo-600/30 transition-all flex items-center gap-2"
                            >
                                <span className="material-symbols-outlined text-[18px]">key</span>
                                Update Password
                            </button>
                        </div>
                    </form>
                )}

                {/* Digital ID Card Modal */}
                {isIdCardModalOpen && (
                    <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-sm animate-in fade-in duration-200">
                        <div className="bg-[#0F172A] border border-slate-700 rounded-3xl max-w-md w-full p-6 sm:p-7 shadow-2xl space-y-6">
                            <div className="flex items-center justify-between pb-3 border-b border-slate-800">
                                <h3 className="font-headline font-bold text-white text-base flex items-center gap-2">
                                    <span className="material-symbols-outlined text-indigo-400">badge</span>
                                    Digital Student ID Card
                                </h3>
                                <button onClick={() => setIsIdCardModalOpen(false)} className="text-slate-400 hover:text-white">
                                    <span className="material-symbols-outlined">close</span>
                                </button>
                            </div>

                            {/* ID Card preview card */}
                            <div className="rounded-2xl p-6 bg-gradient-to-br from-indigo-900/90 via-[#1E293B] to-[#0F172A] border-2 border-indigo-500/40 shadow-2xl text-white relative overflow-hidden">
                                <div className="flex items-center justify-between border-b border-white/10 pb-4 mb-4">
                                    <div className="flex items-center gap-2.5">
                                        <div className="w-8 h-8 rounded-lg bg-indigo-500/30 border border-indigo-400 flex items-center justify-center">
                                            <span className="material-symbols-outlined text-indigo-300 text-[18px]">school</span>
                                        </div>
                                        <div>
                                            <h4 className="font-headline font-black text-sm text-white leading-tight">CREATIX INSTITUTE</h4>
                                            <p className="text-[9px] text-indigo-300 font-semibold tracking-wider uppercase">Center of AI & Tech Excellence</p>
                                        </div>
                                    </div>
                                    <span className="px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-300 text-[9px] font-bold border border-emerald-400/30 uppercase">STUDENT</span>
                                </div>

                                <div className="flex gap-4 items-center">
                                    <div className="w-16 h-16 rounded-xl bg-indigo-600/40 border border-indigo-400/50 flex items-center justify-center font-headline font-black text-2xl text-white shrink-0 shadow-lg">
                                        {userName.split(' ').map(n => n[0]).join('').slice(0, 2).toUpperCase()}
                                    </div>
                                    <div>
                                        <h3 className="font-headline font-extrabold text-lg text-white leading-tight">{userName}</h3>
                                        <p className="text-xs text-indigo-300 font-semibold">Full Stack Web & AI Apps</p>
                                        <p className="text-[11px] font-mono text-slate-300 mt-1">Roll No: <span className="font-bold text-white">EN2024001</span></p>
                                    </div>
                                </div>

                                <div className="grid grid-cols-2 gap-2 mt-4 pt-4 border-t border-white/10 text-[11px]">
                                    <div><span className="text-slate-400 block text-[9px] uppercase font-bold">Batch</span><span className="font-semibold text-white">FS-Nov23</span></div>
                                    <div><span className="text-slate-400 block text-[9px] uppercase font-bold">Valid Thru</span><span className="font-semibold text-white">Nov 2026</span></div>
                                    <div><span className="text-slate-400 block text-[9px] uppercase font-bold">Blood Group</span><span className="font-semibold text-white">{formData.bloodGroup}</span></div>
                                    <div><span className="text-slate-400 block text-[9px] uppercase font-bold">Emergency</span><span className="font-semibold text-white">{formData.emergencyContact}</span></div>
                                </div>

                                <div className="mt-4 pt-3 border-t border-white/10 flex items-center justify-between text-[9px] text-slate-400">
                                    <span>Authorized Signature: <span className="font-serif italic text-white font-bold">Registrar, Creatix</span></span>
                                    <span className="font-mono text-indigo-300 font-bold">QR VERIFIED ✓</span>
                                </div>
                            </div>

                            <div className="flex items-center justify-end gap-3 pt-2">
                                <button 
                                    onClick={() => window.print()} 
                                    className="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs flex items-center gap-1.5 shadow-md"
                                >
                                    <span className="material-symbols-outlined text-[16px]">print</span>
                                    Print / Download ID
                                </button>
                                <button 
                                    onClick={() => setIsIdCardModalOpen(false)} 
                                    className="px-4 py-2 rounded-xl bg-slate-800 text-slate-300 hover:text-white font-bold text-xs"
                                >
                                    Close
                                </button>
                            </div>
                        </div>
                    </div>
                )}
            </div>
        </StudentLayout>
    );
}
