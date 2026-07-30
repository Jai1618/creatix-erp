@extends('sales.layout')
@section('title', 'Admission Management')
@php $activePage = 'admission'; $pageTitle = 'Admission Management'; $adminName = 'Sales Executive'; $adminRole = 'Sales Team'; @endphp

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h2 class="font-headline text-2xl lg:text-3xl font-bold text-white">Admission Wizard</h2>
        <p class="text-slate-400 text-sm mt-1">Complete the enrollment process step-by-step</p>
    </div>
</div>

<div x-data="{ step: 1 }" class="glass-card rounded-2xl overflow-hidden mb-8 flex flex-col md:flex-row">
    
    {{-- Sidebar / Progress Steps --}}
    <div class="w-full md:w-64 bg-surface2 border-b md:border-b-0 md:border-r border-white/10 p-6 shrink-0">
        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-6">Admission Steps</h3>
        
        <div class="space-y-6 relative before:absolute before:inset-y-0 before:left-3.5 before:w-0.5 before:bg-white/5">
            {{-- Step 1 --}}
            <button @click="step = 1" class="relative flex items-start gap-4 text-left group w-full">
                <div class="w-7 h-7 rounded-full flex items-center justify-center shrink-0 z-10 transition-colors"
                    :class="step >= 1 ? 'bg-primary text-white shadow-lg shadow-indigo-500/20' : 'bg-surface1 border-2 border-white/10 text-slate-500 group-hover:border-primary/50'">
                    <span class="text-xs font-bold" x-show="step <= 1">1</span>
                    <span class="material-symbols-outlined text-[14px]" x-show="step > 1">check</span>
                </div>
                <div class="pt-1">
                    <p class="text-sm font-bold transition-colors" :class="step >= 1 ? 'text-white' : 'text-slate-400'">Registration</p>
                    <p class="text-[10px] text-slate-500 mt-0.5">Basic student details</p>
                </div>
            </button>
            
            {{-- Step 2 --}}
            <button @click="step = 2" class="relative flex items-start gap-4 text-left group w-full">
                <div class="w-7 h-7 rounded-full flex items-center justify-center shrink-0 z-10 transition-colors"
                    :class="step >= 2 ? 'bg-primary text-white shadow-lg shadow-indigo-500/20' : 'bg-surface1 border-2 border-white/10 text-slate-500 group-hover:border-primary/50'">
                    <span class="text-xs font-bold" x-show="step <= 2">2</span>
                    <span class="material-symbols-outlined text-[14px]" x-show="step > 2">check</span>
                </div>
                <div class="pt-1">
                    <p class="text-sm font-bold transition-colors" :class="step >= 2 ? 'text-white' : 'text-slate-400'">Documents</p>
                    <p class="text-[10px] text-slate-500 mt-0.5">Upload ID & Photos</p>
                </div>
            </button>
            
            {{-- Step 3 --}}
            <button @click="step = 3" class="relative flex items-start gap-4 text-left group w-full">
                <div class="w-7 h-7 rounded-full flex items-center justify-center shrink-0 z-10 transition-colors"
                    :class="step >= 3 ? 'bg-primary text-white shadow-lg shadow-indigo-500/20' : 'bg-surface1 border-2 border-white/10 text-slate-500 group-hover:border-primary/50'">
                    <span class="text-xs font-bold" x-show="step <= 3">3</span>
                    <span class="material-symbols-outlined text-[14px]" x-show="step > 3">check</span>
                </div>
                <div class="pt-1">
                    <p class="text-sm font-bold transition-colors" :class="step >= 3 ? 'text-white' : 'text-slate-400'">Fee & Discount</p>
                    <p class="text-[10px] text-slate-500 mt-0.5">Configure payments</p>
                </div>
            </button>

            {{-- Step 4 --}}
            <button @click="step = 4" class="relative flex items-start gap-4 text-left group w-full">
                <div class="w-7 h-7 rounded-full flex items-center justify-center shrink-0 z-10 transition-colors"
                    :class="step >= 4 ? 'bg-primary text-white shadow-lg shadow-indigo-500/20' : 'bg-surface1 border-2 border-white/10 text-slate-500 group-hover:border-primary/50'">
                    <span class="text-xs font-bold">4</span>
                </div>
                <div class="pt-1">
                    <p class="text-sm font-bold transition-colors" :class="step >= 4 ? 'text-white' : 'text-slate-400'">Receipt</p>
                    <p class="text-[10px] text-slate-500 mt-0.5">Generate final invoice</p>
                </div>
            </button>
        </div>
    </div>

    {{-- Main Form Area --}}
    <div class="flex-1 p-6 lg:p-10 relative">
        
        {{-- Step 1: Registration --}}
        <div x-show="step === 1" x-transition.opacity.duration.300ms class="space-y-6">
            <h3 class="font-headline text-xl font-bold text-white flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">person_add</span>
                Student Registration
            </h3>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">First Name *</label>
                    <input type="text" placeholder="John" class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none transition-all">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Last Name</label>
                    <input type="text" placeholder="Doe" class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none transition-all">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Email Address *</label>
                    <input type="email" placeholder="john@example.com" class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none transition-all">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Phone Number *</label>
                    <input type="tel" placeholder="+91" class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none transition-all">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Select Course *</label>
                    <select class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none transition-all">
                        <option value="">Choose a course...</option>
                        <option>Full Stack Development</option>
                        <option>Data Science Pro</option>
                        <option>UI/UX Design Masterclass</option>
                    </select>
                </div>
            </div>
            
            <div class="flex justify-end pt-4 border-t border-white/5">
                <button @click="step = 2" class="px-6 py-2.5 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 transition-all flex items-center gap-2 shadow-lg shadow-indigo-500/20">
                    Save & Continue <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </button>
            </div>
        </div>

        {{-- Step 2: Document Upload --}}
        <div x-show="step === 2" x-cloak x-transition.opacity.duration.300ms class="space-y-6">
            <h3 class="font-headline text-xl font-bold text-white flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">upload_file</span>
                Document Verification
            </h3>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                {{-- ID Proof --}}
                <div class="border-2 border-dashed border-white/10 rounded-2xl p-6 text-center hover:border-primary/50 hover:bg-white/5 transition-all cursor-pointer group">
                    <div class="w-12 h-12 rounded-full bg-primary/10 text-primary flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined text-[24px]">badge</span>
                    </div>
                    <p class="text-sm font-bold text-white mb-1">Aadhar Card / ID Proof</p>
                    <p class="text-xs text-slate-500 mb-3">Upload PDF or JPG (Max 5MB)</p>
                    <button class="px-4 py-1.5 text-xs font-bold text-primary bg-primary/10 rounded-lg">Browse File</button>
                </div>

                {{-- Photo --}}
                <div class="border-2 border-dashed border-white/10 rounded-2xl p-6 text-center hover:border-primary/50 hover:bg-white/5 transition-all cursor-pointer group">
                    <div class="w-12 h-12 rounded-full bg-primary/10 text-primary flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined text-[24px]">portrait</span>
                    </div>
                    <p class="text-sm font-bold text-white mb-1">Passport Size Photo</p>
                    <p class="text-xs text-slate-500 mb-3">Upload JPG or PNG (Max 2MB)</p>
                    <button class="px-4 py-1.5 text-xs font-bold text-primary bg-primary/10 rounded-lg">Browse File</button>
                </div>
            </div>

            <div class="flex justify-between pt-4 border-t border-white/5">
                <button @click="step = 1" class="px-4 py-2.5 text-slate-400 hover:text-white text-sm font-bold transition-all">Back</button>
                <button @click="step = 3" class="px-6 py-2.5 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 transition-all flex items-center gap-2 shadow-lg shadow-indigo-500/20">
                    Verify & Continue <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </button>
            </div>
        </div>

        {{-- Step 3: Fee & Discount --}}
        <div x-show="step === 3" x-cloak x-transition.opacity.duration.300ms class="space-y-6">
            <h3 class="font-headline text-xl font-bold text-white flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">payments</span>
                Fee Configuration
            </h3>
            
            <div class="bg-surface2 rounded-xl p-5 border border-white/5">
                <div class="flex items-center justify-between mb-4 pb-4 border-b border-white/5">
                    <div>
                        <p class="text-xs text-slate-400 font-semibold uppercase">Selected Course</p>
                        <p class="text-sm font-bold text-white mt-0.5">Full Stack Development</p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-slate-400 font-semibold uppercase">Base Fee</p>
                        <p class="text-lg font-bold text-emerald-400 mt-0.5">₹ 45,000</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Discount Type</label>
                        <select class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none transition-all">
                            <option>None</option>
                            <option>Early Bird (10%)</option>
                            <option>Merit Scholarship (15%)</option>
                            <option>Custom Amount</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Payment Mode</label>
                        <select class="w-full bg-surface1 border border-white/10 rounded-xl px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-primary/50 outline-none transition-all">
                            <option>Lumpsum (One-time)</option>
                            <option>Installments (3 Months)</option>
                        </select>
                    </div>
                </div>
                
                <div class="p-4 bg-indigo-500/10 border border-indigo-500/20 rounded-xl flex justify-between items-center">
                    <span class="text-sm font-bold text-indigo-100">Final Payable Amount:</span>
                    <span class="text-2xl font-headline font-bold text-white">₹ 40,500</span>
                </div>
            </div>

            <div class="flex justify-between pt-4 border-t border-white/5">
                <button @click="step = 2" class="px-4 py-2.5 text-slate-400 hover:text-white text-sm font-bold transition-all">Back</button>
                <button @click="step = 4" class="px-6 py-2.5 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 transition-all flex items-center gap-2 shadow-lg shadow-indigo-500/20">
                    Confirm Fees <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </button>
            </div>
        </div>

        {{-- Step 4: Receipt --}}
        <div x-show="step === 4" x-cloak x-transition.opacity.duration.300ms class="space-y-6">
            <div class="text-center py-6">
                <div class="w-16 h-16 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center mx-auto mb-4 border border-emerald-500/30">
                    <span class="material-symbols-outlined text-[32px]">check_circle</span>
                </div>
                <h3 class="font-headline text-2xl font-bold text-white mb-2">Admission Successful!</h3>
                <p class="text-slate-400 text-sm max-w-md mx-auto">John Doe has been successfully registered for Full Stack Development. The invoice has been generated.</p>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-4">
                <button onclick="showToast('Receipt Downloaded', 'success')" class="px-6 py-2.5 bg-surface2 border border-white/10 text-white text-sm font-bold rounded-lg hover:bg-white/5 transition-all flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">download</span> Download Receipt
                </button>
                <button @click="step = 1; showToast('Form Reset', 'info')" class="px-6 py-2.5 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 transition-all flex items-center gap-2 shadow-lg shadow-indigo-500/20">
                    <span class="material-symbols-outlined text-[18px]">person_add</span> Enroll Another Student
                </button>
            </div>
        </div>

    </div>
</div>

{{-- Script for handling specific hash to open tabs automatically --}}
@section('scripts')
<script>
    window.onload = function() {
        if(window.location.hash === '#admission-reg') { document.querySelector('[x-data]').__x.$data.step = 1; }
        if(window.location.hash === '#admission-docs') { document.querySelector('[x-data]').__x.$data.step = 2; }
        if(window.location.hash === '#admission-fee') { document.querySelector('[x-data]').__x.$data.step = 3; }
        if(window.location.hash === '#admission-receipt') { document.querySelector('[x-data]').__x.$data.step = 4; }
        history.replaceState(null, null, ' ');
    }
</script>
@endsection

@endsection
