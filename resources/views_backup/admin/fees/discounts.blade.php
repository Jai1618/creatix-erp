@extends('admin.layout')
@section('title', 'Discount & Scholarships')
@php $activePage = 'discounts'; $pageTitle = 'Discount & Scholarships'; @endphp
@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h2 class="font-headline text-2xl font-bold text-white">Discount & Scholarship Schemes</h2>
        <p class="text-slate-400 text-sm mt-1">Configure merit-based scholarships and operational fee waivers</p>
    </div>
    <button onclick="document.getElementById('createDiscountModal').classList.remove('hidden')"
        class="flex items-center gap-2 px-4 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all">
        <span class="material-symbols-outlined text-[16px]">add</span>Create Discount
    </button>
</div>

{{-- Discount Schemes List --}}
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 mb-8">
    @foreach([
        ['Merit-Based Scholarship','Waiver for top-tier academic student profiles','15% off','Active','emerald'],
        ['Early Bird Waiver','Offered for registrations received 30 days prior','10% off','Active','emerald'],
        ['Special COVID/Welfare Support','Waiver for students from under-served groups','20% off','Active','emerald'],
        ['Staff Dependent Waiver','Available to children of institute staff members','25% off','Active','emerald']
    ] as [$title,$desc,$value,$status,$c])
    <div class="glass-card rounded-xl p-5 hover:border-primary/30 transition-all group flex flex-col justify-between">
        <div>
            <div class="flex justify-between items-start mb-3">
                <h4 class="font-headline font-bold text-white text-sm group-hover:text-primary transition-colors">{{ $title }}</h4>
                <span class="px-2 py-0.5 bg-{{ $c }}-500/10 text-{{ $c }}-400 text-[10px] font-bold rounded-full border border-{{ $c }}-500/20 capitalize">{{ $status }}</span>
            </div>
            <p class="text-xs text-slate-500 mb-4 leading-relaxed">{{ $desc }}</p>
        </div>
        <div class="flex items-center justify-between border-t border-white/5 pt-3">
            <span class="text-xs text-slate-400">Discount Value:</span>
            <span class="text-sm font-mono font-bold text-emerald-400">{{ $value }}</span>
        </div>
    </div>
    @endforeach
</div>

{{-- CREATE DISCOUNT MODAL --}}
<div id="createDiscountModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0" onclick="document.getElementById('createDiscountModal').classList.add('hidden')"></div>
    <div class="relative w-full max-w-md bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
        <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
            <h3 class="font-headline font-bold text-white text-base">Create Discount Scheme</h3>
            <button onclick="document.getElementById('createDiscountModal').classList.add('hidden')" class="text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-white/5"><span class="material-symbols-outlined">close</span></button>
        </div>
        <div class="px-6 py-5 space-y-4">
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Scheme Name *</label>
                <input type="text" placeholder="e.g. Merit Scholarship" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white focus:ring-1 focus:ring-primary/50">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Discount Value (%) *</label>
                    <input type="text" placeholder="e.g. 15%" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white focus:ring-1 focus:ring-primary/50">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Status</label>
                    <select class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white"><option>Active</option><option>Inactive</option></select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Details</label>
                <textarea rows="2" placeholder="Waiver eligibility requirements..." class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white resize-none"></textarea>
            </div>
        </div>
        <div class="flex justify-between px-6 py-4 border-t border-white/10">
            <button onclick="document.getElementById('createDiscountModal').classList.add('hidden')" class="px-4 py-2 text-sm text-slate-400 hover:text-white rounded-lg">Cancel</button>
            <button onclick="showToast('Discount scheme created!','success'); document.getElementById('createDiscountModal').classList.add('hidden')" class="px-5 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Create</button>
        </div>
    </div>
</div>
@endsection
