@extends('admin.layout')
@section('title', 'Company Records')
@php $activePage = 'companies'; $pageTitle = 'Company Records'; @endphp
@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h2 class="font-headline text-2xl font-bold text-white">Partner Companies</h2>
        <p class="text-slate-400 text-sm mt-1">Manage corporate relations and recruitment partners</p>
    </div>
    <button onclick="document.getElementById('addCompanyModal').classList.remove('hidden')" class="flex items-center gap-2 px-4 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all">
        <span class="material-symbols-outlined text-[16px]">business</span>Add Company
    </button>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 mb-8">
    @foreach([
        ['Tata Consultancy Services (TCS)','Mumbai Branch · Tier 1 Recruitment Partner','12 Students','Active'],
        ['Wipro Technologies','Bangalore Corporate · Tier 1 Partner','8 Students','Active'],
        ['Infosys Limited','Pune Development Hub · Tier 2 Partner','6 Students','Active']
    ] as [$name,$desc,$placed,$status])
    <div class="glass-card rounded-xl p-5 hover:border-primary/30 transition-all group flex flex-col justify-between">
        <div>
            <div class="flex justify-between items-start mb-3">
                <h4 class="font-headline font-bold text-white text-sm group-hover:text-primary transition-colors">{{ $name }}</h4>
                <span class="px-2 py-0.5 bg-emerald-500/10 text-emerald-400 text-[10px] font-bold rounded-full border border-emerald-500/20 capitalize">{{ $status }}</span>
            </div>
            <p class="text-xs text-slate-500 mb-4 leading-relaxed">{{ $desc }}</p>
        </div>
        <div class="flex items-center justify-between border-t border-white/5 pt-3 text-xs text-slate-400">
            <span>Total Recruited:</span>
            <span class="font-bold text-white">{{ $placed }}</span>
        </div>
    </div>
    @endforeach
</div>

{{-- ADD COMPANY MODAL --}}
<div id="addCompanyModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0" onclick="document.getElementById('addCompanyModal').classList.add('hidden')"></div>
    <div class="relative w-full max-w-md bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
        <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
            <h3 class="font-headline font-bold text-white text-base">Add Partner Company</h3>
            <button onclick="document.getElementById('addCompanyModal').classList.add('hidden')" class="text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-white/5"><span class="material-symbols-outlined">close</span></button>
        </div>
        <div class="px-6 py-5 space-y-4">
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Company Name *</label>
                <input type="text" placeholder="e.g. TCS" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Corporate Headquarters Address</label>
                <input type="text" placeholder="e.g. Mumbai, India" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white">
            </div>
        </div>
        <div class="flex justify-between px-6 py-4 border-t border-white/10">
            <button onclick="document.getElementById('addCompanyModal').classList.add('hidden')" class="px-4 py-2 text-sm text-slate-400 hover:text-white rounded-lg">Cancel</button>
            <button onclick="showToast('Partner company added successfully!','success'); document.getElementById('addCompanyModal').classList.add('hidden')" class="px-5 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Add Partner</button>
        </div>
    </div>
</div>
@endsection

