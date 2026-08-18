@extends('admin.layout')
@section('title', 'Student Registration')
@php $activePage = 'registration'; $pageTitle = 'Student Registration'; @endphp
@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h2 class="font-headline text-2xl font-bold text-white">Student Registration</h2>
        <p class="text-slate-400 text-sm mt-1">Register new students with complete admission details</p>
    </div>
    <div class="flex items-center gap-3">
        <button onclick="document.getElementById('importModal').classList.remove('hidden')" class="flex items-center gap-2 px-4 py-2 bg-surface1 border border-white/10 text-slate-300 text-sm font-semibold rounded-lg hover:bg-white/5 transition-all">
            <span class="material-symbols-outlined text-[16px]">upload_file</span>Import CSV
        </button>
    </div>
</div>

@if(session('success'))
<div class="mb-6 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-sm font-semibold flex items-center gap-2">
    <span class="material-symbols-outlined text-[18px]">check_circle</span>
    {{ session('success') }}
</div>
@endif

@if($errors->any())
<div class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/20 text-red-400 text-sm font-semibold">
    <ul class="list-disc pl-5 space-y-1">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

{{-- Multi-step Progress Form --}}
<div x-data="{ 
    step: 1, 
    firstName: '', 
    lastName: '', 
    dob: '', 
    gender: 'male', 
    phone: '', 
    email: '', 
    course: '', 
    batch: '', 
    feePlan: 'Full Payment', 
    discount: 'None', 
    payMode: 'UPI',
    verifyAndNext() {
        if (this.step === 1) {
            if (!this.firstName || !this.lastName || !this.phone || !this.email) {
                showToast('Please fill all required personal fields!', 'warning');
                return;
            }
        }
        this.step++;
    },
    submitForm() {
        document.getElementById('studentRegForm').submit();
    }
}" class="glass-card rounded-2xl overflow-hidden mb-8">
    {{-- Step Indicator --}}
    <div class="px-8 py-5 border-b border-white/10 bg-[#16213E]/50">
        <div class="flex items-center justify-between">
            @foreach([[1,'Personal Info'],[2,'Academic Details'],[3,'Fee & Payment'],[4,'Documents']] as [$s,$label])
            <div class="flex items-center {{ $s < 4 ? 'flex-1' : '' }}">
                <div class="flex items-center gap-2.5">
                    <div :class="step >= {{ $s }} ? 'bg-primary border-primary text-white' : 'border-white/20 text-slate-500'" 
                         class="w-9 h-9 rounded-full flex items-center justify-center text-sm font-bold border-2 transition-all duration-300">
                        <template x-if="step > {{ $s }}">
                            <span class="material-symbols-outlined text-[16px]">check</span>
                        </template>
                        <template x-if="step <= {{ $s }}">
                            <span x-text="{{ $s }}"></span>
                        </template>
                    </div>
                    <div>
                        <p :class="step >= {{ $s }} ? 'text-primary font-bold' : 'text-slate-500'" class="text-xs">Step {{ $s }}</p>
                        <p class="text-[10px] text-slate-400">{{ $label }}</p>
                    </div>
                </div>
                @if($s < 4)
                <div :class="step > {{ $s }} ? 'bg-primary' : 'bg-white/10'" class="flex-1 h-0.5 mx-4 rounded-full transition-all duration-300"></div>
                @endif
            </div>
            @endforeach
        </div>
    </div>

    {{-- Form Content --}}
    <form id="studentRegForm" method="POST" action="{{ route('admin.students.register') }}" class="p-8">
        @csrf
        {{-- Step 1: Personal Info --}}
        <div x-show="step === 1" x-transition.opacity>
            <h3 class="font-headline text-lg font-bold text-white mb-6">Personal Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">First Name *</label>
                    <input type="text" name="first_name" x-model="firstName" required placeholder="Rahul" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Last Name *</label>
                    <input type="text" name="last_name" x-model="lastName" required placeholder="Sharma" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Date of Birth</label>
                    <input type="date" name="dob" x-model="dob" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Gender</label>
                    <select name="gender" x-model="gender" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50">
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Phone *</label>
                    <input type="tel" name="phone" x-model="phone" required placeholder="+91 9876543210" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Email Address *</label>
                    <input type="email" name="email" x-model="email" required placeholder="rahul@example.com" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Default Password</label>
                    <input type="password" name="password" placeholder="Student@123" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50">
                </div>
            </div>
        </div>

        {{-- Step 2: Academic Details --}}
        <div x-show="step === 2" x-transition.opacity>
            <h3 class="font-headline text-lg font-bold text-white mb-6">Academic Details</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Course Interest</label>
                    <select x-model="course" name="course_id" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50">
                        <option value="">Select Course</option>
                        @foreach($courses as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Preferred Batch</label>
                    <select x-model="batch" name="batch_id" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50">
                        <option value="">Select Batch</option>
                        @foreach($batches as $b)
                            <option value="{{ $b->id }}">{{ $b->name }} ({{ $b->course?->name ?? 'General' }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Branch</label>
                    <select name="branch_id" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50">
                        @foreach($branches as $br)
                            <option value="{{ $br->id }}">{{ $br->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- Step 3: Fee & Payment Plan --}}
        <div x-show="step === 3" x-transition.opacity>
            <h3 class="font-headline text-lg font-bold text-white mb-6">Fee & Payment Plan</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Payment Plan</label>
                    <select x-model="feePlan" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50">
                        <option>Full Payment</option>
                        <option>Installments (3 Months)</option>
                        <option>Installments (6 Months)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Payment Mode</label>
                    <select x-model="payMode" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50">
                        <option>UPI / GPay / PhonePe</option>
                        <option>Bank Transfer / NEFT</option>
                        <option>Cash</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- Step 4: Documents Upload --}}
        <div x-show="step === 4" x-transition.opacity>
            <h3 class="font-headline text-lg font-bold text-white mb-6">Complete Registration</h3>
            <div class="p-6 bg-surface1 border border-white/10 rounded-xl text-center">
                <span class="material-symbols-outlined text-5xl text-emerald-400 mb-3">how_to_reg</span>
                <h4 class="text-base font-bold text-white">Ready to register student</h4>
                <p class="text-xs text-slate-400 mt-1 max-w-md mx-auto">Review details and click Finish Registration below to create the student account and profile.</p>
            </div>
        </div>

        {{-- Navigation Footer --}}
        <div class="flex items-center justify-between border-t border-white/10 mt-8 pt-6">
            <button type="button" x-show="step > 1" @click="step--" class="flex items-center gap-2 px-4 py-2 border border-white/10 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all text-sm font-semibold">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span> Back
            </button>
            <div class="w-px" x-show="step === 1"></div>
            
            <button type="button" x-show="step < 4" @click="verifyAndNext()" class="flex items-center gap-2 px-5 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all">
                Next Step <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
            </button>
            <button type="button" x-show="step === 4" @click="submitForm()" class="flex items-center gap-2 px-6 py-2.5 bg-emerald-500 text-white text-sm font-bold rounded-lg hover:bg-emerald-600 shadow-lg shadow-emerald-500/20 transition-all">
                <span class="material-symbols-outlined text-[16px]">check_circle</span> Finish Registration
            </button>
        </div>
    </form>
</div>

{{-- IMPORT MODAL --}}
<div id="importModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0 bg-black/60" onclick="document.getElementById('importModal').classList.add('hidden')"></div>
    <div class="relative w-full max-w-md bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
        <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
            <h3 class="font-headline font-bold text-white">Import Students via CSV</h3>
            <button onclick="document.getElementById('importModal').classList.add('hidden')" class="text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-white/5"><span class="material-symbols-outlined">close</span></button>
        </div>
        <div class="px-6 py-6">
            <div class="border-2 border-dashed border-white/10 rounded-xl p-8 text-center hover:border-primary/40 cursor-pointer">
                <span class="material-symbols-outlined text-4xl text-slate-500 mb-3">upload_file</span>
                <p class="text-sm font-bold text-slate-300">Click to upload CSV file</p>
                <input id="csvInput" type="file" accept=".csv" class="hidden">
            </div>
        </div>
        <div class="flex justify-between px-6 py-4 border-t border-white/10">
            <button onclick="document.getElementById('importModal').classList.add('hidden')" class="px-4 py-2 text-sm text-slate-400 hover:text-white rounded-lg">Cancel</button>
            <button onclick="showToast('Importing students...','info'); document.getElementById('importModal').classList.add('hidden')" class="px-5 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Import</button>
        </div>
    </div>
</div>
@endsection
