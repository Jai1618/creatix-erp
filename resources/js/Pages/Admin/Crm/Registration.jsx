import React, { useState } from 'react';
import { useForm } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Registration({ convertedLeads = [], courses = [], batches = [], branches = [] }) {
    const [step, setStep] = useState(1);
    const [isImportOpen, setIsImportOpen] = useState(false);

    const form = useForm({
        first_name: '',
        last_name: '',
        dob: '',
        gender: 'male',
        phone: '',
        email: '',
        password: '',
        course_id: '',
        batch_id: '',
        branch_id: branches[0]?.id || '',
        fee_plan: 'Full Payment',
        pay_mode: 'UPI',
    });

    const verifyAndNext = () => {
        if (step === 1) {
            if (!form.data.first_name || !form.data.last_name || !form.data.phone || !form.data.email) {
                alert('Please fill all required personal fields!');
                return;
            }
        }
        setStep(prev => prev + 1);
    };

    const submitForm = (e) => {
        e.preventDefault();
        form.post('/admin/students/register', {
            onSuccess: () => {
                setStep(1);
                form.reset();
            },
        });
    };

    return (
        <AdminLayout activePage="registration" pageTitle="Student Registration">
            <div className="flex items-center justify-between mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Student Registration</h2>
                    <p className="text-slate-400 text-sm mt-1">Register new students with complete admission details</p>
                </div>
                <div className="flex items-center gap-3">
                    <button
                        onClick={() => setIsImportOpen(true)}
                        className="flex items-center gap-2 px-4 py-2 bg-[#1A1A2E] border border-white/10 text-slate-300 text-sm font-semibold rounded-lg hover:bg-white/5 transition-all"
                    >
                        <span className="material-symbols-outlined text-[16px]">upload_file</span>Import CSV
                    </button>
                </div>
            </div>

            {/* Multi-step Progress Form */}
            <div className="glass-card rounded-2xl overflow-hidden mb-8">
                {/* Step Indicator */}
                <div className="px-8 py-5 border-b border-white/10 bg-[#16213E]/50">
                    <div className="flex items-center justify-between">
                        {[
                            [1, 'Personal Info'],
                            [2, 'Academic Details'],
                            [3, 'Fee & Payment'],
                            [4, 'Documents'],
                        ].map(([s, label]) => (
                            <div key={s} className={`flex items-center ${s < 4 ? 'flex-1' : ''}`}>
                                <div className="flex items-center gap-2.5">
                                    <div
                                        className={`w-9 h-9 rounded-full flex items-center justify-center text-sm font-bold border-2 transition-all duration-300 ${
                                            step >= s ? 'bg-indigo-600 border-indigo-600 text-white' : 'border-white/20 text-slate-500'
                                        }`}
                                    >
                                        {step > s ? (
                                            <span className="material-symbols-outlined text-[16px]">check</span>
                                        ) : (
                                            <span>{s}</span>
                                        )}
                                    </div>
                                    <div>
                                        <p className={`text-xs ${step >= s ? 'text-indigo-400 font-bold' : 'text-slate-500'}`}>Step {s}</p>
                                        <p className="text-[10px] text-slate-400">{label}</p>
                                    </div>
                                </div>
                                {s < 4 && (
                                    <div className={`flex-1 h-0.5 mx-4 rounded-full transition-all duration-300 ${step > s ? 'bg-indigo-600' : 'bg-white/10'}`}></div>
                                )}
                            </div>
                        ))}
                    </div>
                </div>

                {/* Form Content */}
                <form onSubmit={submitForm} className="p-8">
                    {/* Step 1: Personal Info */}
                    {step === 1 && (
                        <div>
                            <h3 className="font-headline text-lg font-bold text-white mb-6">Personal Information</h3>
                            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">First Name *</label>
                                    <input
                                        type="text"
                                        required
                                        value={form.data.first_name}
                                        onChange={(e) => form.setData('first_name', e.target.value)}
                                        placeholder="Rahul"
                                        className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-indigo-500/50"
                                    />
                                </div>
                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Last Name *</label>
                                    <input
                                        type="text"
                                        required
                                        value={form.data.last_name}
                                        onChange={(e) => form.setData('last_name', e.target.value)}
                                        placeholder="Sharma"
                                        className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-indigo-500/50"
                                    />
                                </div>
                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Date of Birth</label>
                                    <input
                                        type="date"
                                        value={form.data.dob}
                                        onChange={(e) => form.setData('dob', e.target.value)}
                                        className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-indigo-500/50"
                                    />
                                </div>
                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Gender</label>
                                    <select
                                        value={form.data.gender}
                                        onChange={(e) => form.setData('gender', e.target.value)}
                                        className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-indigo-500/50"
                                    >
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Phone *</label>
                                    <input
                                        type="tel"
                                        required
                                        value={form.data.phone}
                                        onChange={(e) => form.setData('phone', e.target.value)}
                                        placeholder="+91 9876543210"
                                        className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-indigo-500/50"
                                    />
                                </div>
                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Email Address *</label>
                                    <input
                                        type="email"
                                        required
                                        value={form.data.email}
                                        onChange={(e) => form.setData('email', e.target.value)}
                                        placeholder="rahul@example.com"
                                        className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-indigo-500/50"
                                    />
                                </div>
                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Default Password</label>
                                    <input
                                        type="password"
                                        value={form.data.password}
                                        onChange={(e) => form.setData('password', e.target.value)}
                                        placeholder="Student@123"
                                        className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-indigo-500/50"
                                    />
                                </div>
                            </div>
                        </div>
                    )}

                    {/* Step 2: Academic Details */}
                    {step === 2 && (
                        <div>
                            <h3 className="font-headline text-lg font-bold text-white mb-6">Academic Details</h3>
                            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Course Interest</label>
                                    <select
                                        value={form.data.course_id}
                                        onChange={(e) => form.setData('course_id', e.target.value)}
                                        className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-indigo-500/50"
                                    >
                                        <option value="">Select Course</option>
                                        {courses.map((c) => (
                                            <option key={c.id} value={c.id}>{c.name}</option>
                                        ))}
                                    </select>
                                </div>
                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Preferred Batch</label>
                                    <select
                                        value={form.data.batch_id}
                                        onChange={(e) => form.setData('batch_id', e.target.value)}
                                        className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-indigo-500/50"
                                    >
                                        <option value="">Select Batch</option>
                                        {batches.map((b) => (
                                            <option key={b.id} value={b.id}>{b.name}</option>
                                        ))}
                                    </select>
                                </div>
                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Branch</label>
                                    <select
                                        value={form.data.branch_id}
                                        onChange={(e) => form.setData('branch_id', e.target.value)}
                                        className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-indigo-500/50"
                                    >
                                        {branches.map((br) => (
                                            <option key={br.id} value={br.id}>{br.name}</option>
                                        ))}
                                    </select>
                                </div>
                            </div>
                        </div>
                    )}

                    {/* Step 3: Fee & Payment Plan */}
                    {step === 3 && (
                        <div>
                            <h3 className="font-headline text-lg font-bold text-white mb-6">Fee &amp; Payment Plan</h3>
                            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Payment Plan</label>
                                    <select
                                        value={form.data.fee_plan}
                                        onChange={(e) => form.setData('fee_plan', e.target.value)}
                                        className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-indigo-500/50"
                                    >
                                        <option>Full Payment</option>
                                        <option>Installments (3 Months)</option>
                                        <option>Installments (6 Months)</option>
                                    </select>
                                </div>
                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Payment Mode</label>
                                    <select
                                        value={form.data.pay_mode}
                                        onChange={(e) => form.setData('pay_mode', e.target.value)}
                                        className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-indigo-500/50"
                                    >
                                        <option>UPI / GPay / PhonePe</option>
                                        <option>Bank Transfer / NEFT</option>
                                        <option>Cash</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    )}

                    {/* Step 4: Documents Upload */}
                    {step === 4 && (
                        <div>
                            <h3 className="font-headline text-lg font-bold text-white mb-6">Complete Registration</h3>
                            <div className="p-6 bg-[#1A1A2E] border border-white/10 rounded-xl text-center">
                                <span className="material-symbols-outlined text-5xl text-emerald-400 mb-3">how_to_reg</span>
                                <h4 className="text-base font-bold text-white">Ready to register student</h4>
                                <p className="text-xs text-slate-400 mt-1 max-w-md mx-auto">Review details and click Finish Registration below to create the student account and profile.</p>
                            </div>
                        </div>
                    )}

                    {/* Navigation Footer */}
                    <div className="flex items-center justify-between border-t border-white/10 mt-8 pt-6">
                        {step > 1 ? (
                            <button
                                type="button"
                                onClick={() => setStep(prev => prev - 1)}
                                className="flex items-center gap-2 px-4 py-2 border border-white/10 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all text-sm font-semibold"
                            >
                                <span className="material-symbols-outlined text-[16px]">arrow_back</span> Back
                            </button>
                        ) : (
                            <div className="w-px"></div>
                        )}

                        {step < 4 ? (
                            <button
                                type="button"
                                onClick={verifyAndNext}
                                className="flex items-center gap-2 px-5 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all"
                            >
                                Next Step <span className="material-symbols-outlined text-[16px]">arrow_forward</span>
                            </button>
                        ) : (
                            <button
                                type="submit"
                                disabled={form.processing}
                                className="flex items-center gap-2 px-6 py-2.5 bg-emerald-500 text-white text-sm font-bold rounded-lg hover:bg-emerald-600 shadow-lg shadow-emerald-500/20 transition-all"
                            >
                                <span className="material-symbols-outlined text-[16px]">check_circle</span> Finish Registration
                            </button>
                        )}
                    </div>
                </form>
            </div>

            {/* IMPORT MODAL */}
            {isImportOpen && (
                <div className="fixed inset-0 z-[60] flex items-center justify-center p-4">
                    <div className="modal-backdrop absolute inset-0 bg-black/60" onClick={() => setIsImportOpen(false)}></div>
                    <div className="relative w-full max-w-md bg-[#16213E] border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
                        <div className="flex items-center justify-between px-6 py-4 border-b border-white/10">
                            <h3 className="font-headline font-bold text-white">Import Students via CSV</h3>
                            <button onClick={() => setIsImportOpen(false)} className="text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-white/5"><span className="material-symbols-outlined">close</span></button>
                        </div>
                        <div className="px-6 py-6">
                            <div className="border-2 border-dashed border-white/10 rounded-xl p-8 text-center hover:border-indigo-500/40 cursor-pointer">
                                <span className="material-symbols-outlined text-4xl text-slate-500 mb-3">upload_file</span>
                                <p className="text-sm font-bold text-slate-300">Click to upload CSV file</p>
                                <input type="file" accept=".csv" className="hidden"/>
                            </div>
                        </div>
                        <div className="flex justify-between px-6 py-4 border-t border-white/10">
                            <button onClick={() => setIsImportOpen(false)} className="px-4 py-2 text-sm text-slate-400 hover:text-white rounded-lg">Cancel</button>
                            <button onClick={() => setIsImportOpen(false)} className="px-5 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Import</button>
                        </div>
                    </div>
                </div>
            )}
        </AdminLayout>
    );
}
