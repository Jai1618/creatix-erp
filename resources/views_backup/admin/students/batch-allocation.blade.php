@extends('admin.layout')
@section('title', 'Batch Allocation')
@php $activePage = 'batch-allocation'; $pageTitle = 'Batch Allocation'; @endphp
@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h2 class="font-headline text-2xl font-bold text-white">Course & Batch Allocation</h2>
        <p class="text-slate-400 text-sm mt-1">Assign and transfer students between batches</p>
    </div>
    <button onclick="document.getElementById('allocateModal').classList.remove('hidden')"
        class="flex items-center gap-2 px-4 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all">
        <span class="material-symbols-outlined text-[16px]">add</span>Allocate Student
    </button>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    {{-- Left: Allocation Panel Form --}}
    <div class="glass-card rounded-xl p-5 h-fit">
        <h4 class="font-headline font-bold text-white text-sm border-b border-white/10 pb-3 mb-4">Quick Batch Allocator</h4>
        <div class="space-y-4">
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Select Student *</label>
                <select id="allocStudent" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white focus:ring-1 focus:ring-primary/50">
                    <option value="">Choose student...</option>
                    <option>Arjun Kapoor (CX-23001)</option>
                    <option>Priya Sharma (CX-23042)</option>
                    <option>Rahul Menon (CX-23105)</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Selected Course *</label>
                <select id="allocCourse" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white focus:ring-1 focus:ring-primary/50">
                    <option value="">Choose course...</option>
                    <option>Data Science Pro</option>
                    <option>Full Stack Dev</option>
                    <option>UI/UX Design</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Allocate Target Batch *</label>
                <select id="allocBatch" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white focus:ring-1 focus:ring-primary/50">
                    <option value="">Choose batch...</option>
                    <option>DS-Oct23 (Morning)</option>
                    <option>FS-Nov23 (Evening)</option>
                    <option>UX-Dec23 (Weekend)</option>
                </select>
            </div>
            <button onclick="showToast('Student allocated successfully!','success')" class="w-full py-2.5 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-[18px]">group_add</span>Confirm Allocation
            </button>
        </div>
    </div>

    {{-- Right: Allocation List --}}
    <div class="glass-card rounded-xl overflow-hidden lg:col-span-2">
        <div class="px-5 py-4 border-b border-white/10 bg-surface1/50 flex items-center justify-between">
            <h4 class="font-headline font-bold text-white text-sm">Recent Allocations</h4>
            <div class="relative">
                <span class="material-symbols-outlined absolute left-2.5 top-1/2 -translate-y-1/2 text-slate-500 text-[14px]">search</span>
                <input placeholder="Search list..." class="bg-surface1 border border-white/10 rounded px-2 pl-7 py-1 text-xs text-white focus:ring-1 focus:ring-primary/50">
            </div>
        </div>
        <table class="w-full text-left">
            <thead>
                <tr class="bg-surface1/30 border-b border-white/5">
                    @foreach(['Student','Course','Allocated Batch','Allocated On','Action'] as $h)
                    <th class="px-5 py-3 text-[10px] font-bold uppercase tracking-wider text-slate-400">{{ $h }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5 text-xs">
                @foreach([
                    ['Arjun Kapoor','Data Science Pro','DS-Oct23 (Morning)','15 Oct 2023'],
                    ['Priya Sharma','Full Stack Dev','FS-Nov23 (Evening)','10 Nov 2023'],
                    ['Rahul Menon','Data Science Pro','DS-Oct23 (Morning)','15 Oct 2023'],
                    ['Sneha Kumar','UI/UX Design','UX-Dec23 (Weekend)','01 Dec 2023']
                ] as [$st,$cr,$bt,$dt])
                <tr class="hover:bg-white/3">
                    <td class="px-5 py-3 font-bold text-white">{{ $st }}</td>
                    <td class="px-5 py-3 text-slate-400">{{ $cr }}</td>
                    <td class="px-5 py-3"><span class="px-2 py-0.5 bg-primary/10 text-primary text-[10px] rounded font-mono font-bold">{{ $bt }}</span></td>
                    <td class="px-5 py-3 text-slate-500">{{ $dt }}</td>
                    <td class="px-5 py-3">
                        <button onclick="showToast('Transfer request initiated','info')" class="text-xs text-primary hover:underline font-semibold">Change Batch</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- ALLOCATE MODAL --}}
<div id="allocateModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0" onclick="document.getElementById('allocateModal').classList.add('hidden')"></div>
    <div class="relative w-full max-w-md bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
        <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
            <h3 class="font-headline font-bold text-white text-base">Allocate Course & Batch</h3>
            <button onclick="document.getElementById('allocateModal').classList.add('hidden')" class="text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-white/5"><span class="material-symbols-outlined">close</span></button>
        </div>
        <div class="px-6 py-5 space-y-4">
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Student</label>
                <select class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50"><option>Arjun Kapoor</option><option>Priya Sharma</option></select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Course</label>
                <select class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50"><option>Data Science Pro</option><option>Full Stack Dev</option></select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Batch</label>
                <select class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50"><option>DS-Oct23 (Morning)</option><option>FS-Nov23 (Evening)</option></select>
            </div>
        </div>
        <div class="flex justify-between px-6 py-4 border-t border-white/10">
            <button onclick="document.getElementById('allocateModal').classList.add('hidden')" class="px-4 py-2 text-sm text-slate-400 hover:text-white rounded-lg">Cancel</button>
            <button onclick="showToast('Allocated successfully!','success'); document.getElementById('allocateModal').classList.add('hidden')" class="px-5 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Allocate</button>
        </div>
    </div>
</div>
@endsection
