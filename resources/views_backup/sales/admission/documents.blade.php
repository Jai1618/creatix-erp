@extends('sales.layout')
@section('title', 'Document Upload')
@php $activePage = 'admission-docs'; $pageTitle = 'Document Upload'; $adminName = 'Sales Executive'; $adminRole = 'Sales Team'; @endphp

@section('content')
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('sales.admission.register') }}" class="p-2 rounded-lg bg-surface1 border border-white/10 text-slate-400 hover:text-white transition-all">
        <span class="material-symbols-outlined text-[18px]">arrow_back</span>
    </a>
    <div>
        <h2 class="font-headline text-2xl font-bold text-white">Document Upload</h2>
        <p class="text-slate-400 text-sm mt-0.5">Step 2 of 4 – Upload identity & photo documents</p>
    </div>
</div>

{{-- Step Indicator --}}
<div class="flex items-center gap-0 mb-8">
    @foreach(['Registration','Documents','Fee & Discount','Receipt'] as $i => $step)
    <div class="flex items-center {{ $i < 3 ? 'flex-1' : '' }}">
        <div class="flex flex-col items-center">
            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold border-2 {{ $i < 2 ? 'bg-primary border-primary text-white' : 'border-white/20 text-slate-500' }}">
                @if($i < 1)<span class="material-symbols-outlined text-[14px]">check</span>@else {{ $i + 1 }}@endif
            </div>
            <span class="text-[10px] font-semibold mt-1 {{ $i <= 1 ? 'text-primary' : 'text-slate-500' }} hidden sm:block">{{ $step }}</span>
        </div>
        @if($i < 3)
        <div class="flex-1 h-0.5 {{ $i < 1 ? 'bg-primary' : 'bg-white/5' }} mx-2"></div>
        @endif
    </div>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    @foreach([
        ['Aadhar Card / National ID', 'badge', 'Required for age verification and address proof', 'indigo', 'PDF, JPG, PNG (Max 5MB)'],
        ['Passport Size Photo', 'portrait', 'Clear front-face photograph, white/light background', 'cyan', 'JPG, PNG (Max 2MB)'],
        ['10th / 12th Marksheet (optional)', 'school', 'Academic qualification proof', 'violet', 'PDF, JPG, PNG (Max 5MB)'],
        ['Previous Course Certificate (optional)', 'workspace_premium', 'If any prior certifications', 'emerald', 'PDF, JPG (Max 5MB)'],
    ] as [$label, $icon, $desc, $color, $formats])
    <div x-data="{ uploaded: false, filename: '' }" class="glass-card rounded-2xl p-6">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-xl bg-{{ $color }}-500/10 flex items-center justify-center text-{{ $color }}-400">
                <span class="material-symbols-outlined text-[22px]">{{ $icon }}</span>
            </div>
            <div>
                <p class="text-sm font-bold text-white">{{ $label }}</p>
                <p class="text-xs text-slate-500">{{ $desc }}</p>
            </div>
        </div>

        <div x-show="!uploaded" class="border-2 border-dashed border-white/10 rounded-xl p-8 text-center hover:border-{{ $color }}-500/40 hover:bg-white/5 transition-all cursor-pointer"
             @click="uploaded = true; filename = 'sample_document.pdf'; showToast('File uploaded!','success')">
            <span class="material-symbols-outlined text-3xl text-slate-500 mb-2">cloud_upload</span>
            <p class="text-sm font-bold text-slate-300 mb-1">Click to upload or drag & drop</p>
            <p class="text-xs text-slate-500">{{ $formats }}</p>
        </div>

        <div x-show="uploaded" x-cloak class="flex items-center gap-3 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20">
            <span class="material-symbols-outlined text-emerald-400 text-[24px]">check_circle</span>
            <div class="flex-1">
                <p class="text-sm font-bold text-white" x-text="filename"></p>
                <p class="text-xs text-emerald-400">Uploaded successfully</p>
            </div>
            <button @click="uploaded = false; filename = ''" class="text-slate-400 hover:text-red-400 transition-all">
                <span class="material-symbols-outlined text-[18px]">delete</span>
            </button>
        </div>
    </div>
    @endforeach
</div>

<div class="flex items-center justify-between mt-6 glass-card rounded-2xl p-5">
    <a href="{{ route('sales.admission.register') }}" class="flex items-center gap-2 text-sm text-slate-400 hover:text-white transition-all">
        <span class="material-symbols-outlined text-[18px]">arrow_back</span>Back to Registration
    </a>
    <a href="{{ route('sales.admission.fees') }}" class="px-6 py-2.5 bg-primary text-white text-sm font-bold rounded-xl hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all flex items-center gap-2">
        Save & Next: Fee Entry <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
    </a>
</div>
@endsection
