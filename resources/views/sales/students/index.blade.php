@extends('sales.layout')
@section('title', 'Student Management')
@php $activePage = 'students'; $pageTitle = 'Student Management'; $adminName = 'Sales Executive'; $adminRole = 'Sales Team'; @endphp

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h2 class="font-headline text-2xl lg:text-3xl font-bold text-white">Student Management</h2>
        <p class="text-slate-400 text-sm mt-1">Manage enrolled students, courses, and fees</p>
    </div>
    <button onclick="window.location='{{ route('sales.admission') }}'" class="flex items-center gap-2 px-4 py-2 rounded-lg bg-primary text-white text-sm font-bold shadow-lg shadow-indigo-500/20 hover:scale-[1.02] active:scale-95 transition-all">
        <span class="material-symbols-outlined text-[16px]">person_add</span>New Admission
    </button>
</div>

{{-- Filters --}}
<div class="glass-card rounded-xl p-4 mb-6 flex flex-wrap items-center gap-4">
    <div class="relative group flex-1 min-w-[200px]">
        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">search</span>
        <input type="text" placeholder="Search by student name or ID..."
            class="w-full bg-surface1 border border-white/10 rounded-lg pl-10 pr-4 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-1 focus:ring-primary/50 transition-all">
    </div>
    <select class="bg-surface1 border border-white/10 text-slate-300 text-sm rounded-lg px-4 py-2 focus:ring-primary/50">
        <option value="">All Courses</option>
        <option>Full Stack Development</option>
        <option>Data Science Pro</option>
        <option>UI/UX Design</option>
    </select>
    <select class="bg-surface1 border border-white/10 text-slate-300 text-sm rounded-lg px-4 py-2 focus:ring-primary/50">
        <option value="">Fee Status</option>
        <option>Fully Paid</option>
        <option>Installments Pending</option>
        <option>Overdue</option>
    </select>
</div>

{{-- Students Table --}}
<div class="glass-card rounded-2xl overflow-hidden mb-6">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-white/5 border-b border-white/10">
                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Student Profile</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Course Allocation</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Fee Status</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @foreach([
                    ['John Doe', 'STU-1001', 'Full Stack Development', 'Batch Oct-24 Morning', 'Fully Paid', 'emerald', '₹ 45,000 / ₹ 45,000', '100%'],
                    ['Sarah Smith', 'STU-1002', 'Data Science Pro', 'Batch Nov-24 Evening', 'Pending', 'amber', '₹ 25,000 / ₹ 50,000', '50%'],
                    ['Mike Johnson', 'STU-1003', 'UI/UX Design', 'Batch Oct-24 Morning', 'Overdue', 'red', '₹ 10,000 / ₹ 30,000', '33%'],
                    ['Emma Davis', 'STU-1004', 'Cloud Computing', 'Batch Dec-24 Weekend', 'Fully Paid', 'emerald', '₹ 40,000 / ₹ 40,000', '100%'],
                ] as [$name, $id, $course, $batch, $feeStatus, $feeColor, $feeAmount, $feePct])
                <tr class="hover:bg-white/5 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-slate-500/20 flex items-center justify-center text-slate-300 font-bold">
                                {{ substr($name, 0, 1) }}
                            </div>
                            <div>
                                <p class="text-sm font-bold text-white">{{ $name }}</p>
                                <p class="text-[11px] font-semibold text-slate-500">{{ $id }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <p class="text-sm font-bold text-slate-300">{{ $course }}</p>
                        <p class="text-[11px] text-slate-500">{{ $batch }}</p>
                    </td>
                    <td class="px-6 py-4">
                        <div class="mb-1 flex items-center justify-between">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-{{ $feeColor }}-500/10 text-{{ $feeColor }}-400 uppercase tracking-wider border border-{{ $feeColor }}-500/20">{{ $feeStatus }}</span>
                            <span class="text-xs text-slate-400 font-medium">{{ $feeAmount }}</span>
                        </div>
                        <div class="w-full bg-white/5 h-1.5 rounded-full overflow-hidden">
                            <div class="bg-{{ $feeColor }}-400 h-full transition-all" style="width:{{ $feePct }}"></div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <button onclick="openStudentModal('{{ $name }}', '{{ $id }}', '{{ $course }}', '{{ $feeStatus }}')" class="px-3 py-1.5 rounded-lg bg-surface1 border border-white/10 text-slate-300 text-xs font-semibold hover:bg-white/10 hover:text-white transition-all">
                            View Profile
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- ============================
     STUDENT PROFILE MODAL
     ============================ --}}
<div id="studentModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0" onclick="closeModal('studentModal')"></div>
    <div class="relative w-full max-w-2xl bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up flex flex-col max-h-[90vh]">
        <div class="flex items-center justify-between px-6 py-4 border-b border-white/10 shrink-0">
            <h3 class="font-headline font-bold text-white text-base">Student Details</h3>
            <button onclick="closeModal('studentModal')" class="text-slate-400 hover:text-white hover:bg-white/5 p-1.5 rounded-lg transition-all">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        
        <div class="overflow-y-auto p-6" x-data="{ tab: 'profile' }">
            {{-- Profile Header --}}
            <div class="flex items-center gap-4 mb-6">
                <div class="w-16 h-16 rounded-full bg-primary/20 text-primary flex items-center justify-center text-xl font-bold border border-primary/30">
                    <span id="modalStudentInitial">J</span>
                </div>
                <div>
                    <h2 class="text-xl font-headline font-bold text-white" id="modalStudentName">John Doe</h2>
                    <p class="text-xs text-primary font-bold mt-0.5" id="modalStudentId">STU-1001</p>
                </div>
            </div>

            {{-- Tabs --}}
            <div class="flex border-b border-white/10 mb-6 gap-6">
                <button @click="tab = 'profile'" class="pb-2 text-sm font-semibold transition-colors border-b-2" :class="tab === 'profile' ? 'border-primary text-primary' : 'border-transparent text-slate-400 hover:text-white'">Profile</button>
                <button @click="tab = 'course'" class="pb-2 text-sm font-semibold transition-colors border-b-2" :class="tab === 'course' ? 'border-primary text-primary' : 'border-transparent text-slate-400 hover:text-white'">Course Allocation</button>
                <button @click="tab = 'fees'" class="pb-2 text-sm font-semibold transition-colors border-b-2" :class="tab === 'fees' ? 'border-primary text-primary' : 'border-transparent text-slate-400 hover:text-white'">Fee Status</button>
            </div>

            {{-- Tab Contents --}}
            <div x-show="tab === 'profile'" class="space-y-4">
                <div class="grid grid-cols-2 gap-y-4">
                    <div><p class="text-xs text-slate-500 uppercase tracking-wider mb-1">Email</p><p class="text-sm font-semibold text-white">john.doe@example.com</p></div>
                    <div><p class="text-xs text-slate-500 uppercase tracking-wider mb-1">Phone</p><p class="text-sm font-semibold text-white">+91 98765 43210</p></div>
                    <div><p class="text-xs text-slate-500 uppercase tracking-wider mb-1">Date of Admission</p><p class="text-sm font-semibold text-white">Oct 15, 2024</p></div>
                    <div><p class="text-xs text-slate-500 uppercase tracking-wider mb-1">Status</p><span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">Active</span></div>
                </div>
            </div>

            <div x-show="tab === 'course'" x-cloak class="space-y-4">
                <div class="bg-surface1 p-4 rounded-xl border border-white/5">
                    <p class="text-xs text-slate-500 uppercase tracking-wider mb-1">Enrolled Course</p>
                    <p class="text-base font-bold text-white mb-3" id="modalStudentCourse">Full Stack Development</p>
                    
                    <div class="flex justify-between items-center text-sm border-t border-white/10 pt-3">
                        <span class="text-slate-400">Batch: <strong class="text-white">Oct-24 Morning</strong></span>
                        <span class="text-slate-400">Start: <strong class="text-white">Nov 1, 2024</strong></span>
                    </div>
                </div>
            </div>

            <div x-show="tab === 'fees'" x-cloak class="space-y-4">
                <div class="bg-surface1 p-4 rounded-xl border border-white/5">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-sm font-bold text-white">Total Fee: ₹ 45,000</span>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20" id="modalStudentFeeStatus">Fully Paid</span>
                    </div>
                    
                    <div class="space-y-2 mt-4 pt-4 border-t border-white/10">
                        <div class="flex justify-between text-xs">
                            <span class="text-slate-400">Oct 15, 2024 (Admission)</span>
                            <span class="text-emerald-400 font-bold">+ ₹ 15,000</span>
                        </div>
                        <div class="flex justify-between text-xs">
                            <span class="text-slate-400">Nov 1, 2024 (Installment 1)</span>
                            <span class="text-emerald-400 font-bold">+ ₹ 15,000</span>
                        </div>
                        <div class="flex justify-between text-xs">
                            <span class="text-slate-400">Dec 1, 2024 (Installment 2)</span>
                            <span class="text-emerald-400 font-bold">+ ₹ 15,000</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

@section('scripts')
<script>
    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
    }
    
    function openStudentModal(name, id, course, feeStatus) {
        document.getElementById('modalStudentName').textContent = name;
        document.getElementById('modalStudentInitial').textContent = name.charAt(0);
        document.getElementById('modalStudentId').textContent = id;
        document.getElementById('modalStudentCourse').textContent = course;
        
        const feeBadge = document.getElementById('modalStudentFeeStatus');
        feeBadge.textContent = feeStatus;
        feeBadge.className = feeStatus === 'Fully Paid' 
            ? 'px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' 
            : (feeStatus === 'Overdue' 
                ? 'px-2 py-0.5 rounded text-[10px] font-bold bg-red-500/10 text-red-400 border border-red-500/20' 
                : 'px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500/10 text-amber-400 border border-amber-500/20');
        
        document.getElementById('studentModal').classList.remove('hidden');
    }

    // Hash handling
    window.onload = function() {
        if(window.location.hash === '#student-profile' || window.location.hash === '#course-allocation' || window.location.hash === '#fee-status') {
            openStudentModal('Sarah Smith', 'STU-1002', 'Data Science Pro', 'Pending');
            history.replaceState(null, null, ' ');
        }
    }
</script>
@endsection

@endsection
