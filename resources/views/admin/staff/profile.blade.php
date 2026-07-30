@extends('admin.layout')
@section('title', 'Staff Profile')
@php $activePage = 'staff-profile'; $pageTitle = 'Staff Profile'; @endphp
@section('content')
<div class="glass-card rounded-2xl p-6 mb-6 relative overflow-hidden group">
    <div class="absolute top-0 right-0 w-32 h-32 bg-emerald-500/10 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-105"></div>
    <div class="flex flex-col md:flex-row items-center gap-6 relative z-10">
        <div class="w-24 h-24 rounded-full bg-gradient-to-tr from-emerald-500 to-cyan-400 p-[3px] shrink-0">
            <div class="w-full h-full rounded-full bg-[#16213E] flex items-center justify-center font-headline text-3xl font-extrabold text-white">RK</div>
        </div>
        <div class="flex-1 text-center md:text-left">
            <div class="flex flex-wrap items-center justify-center md:justify-start gap-3">
                <h2 class="font-headline text-2xl font-bold text-white">Dr. Rajesh Kumar</h2>
                <span class="px-2.5 py-0.5 text-xs font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 rounded-full">Active</span>
            </div>
            <p class="text-slate-400 text-sm mt-1">Designation: <span class="text-emerald-400 font-semibold">Senior Professor & Dept. Head</span></p>
            <div class="flex flex-wrap justify-center md:justify-start gap-4 mt-4 text-xs text-slate-500">
                <div class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px]">badge</span>Staff ID: STF-88201</div>
                <div class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px]">work</span>Development Department</div>
            </div>
        </div>
        <div class="flex gap-2">
            <button onclick="showToast('Staff details edit enabled','info')" class="px-4 py-2 border border-white/10 hover:bg-white/5 rounded-lg text-slate-300 text-xs font-bold transition-all"><span class="material-symbols-outlined text-[16px] inline mr-1">edit</span>Edit Profile</button>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="glass-card rounded-xl p-5">
        <h4 class="font-headline font-bold text-white text-sm border-b border-white/10 pb-3 mb-4">Employment Details</h4>
        <div class="space-y-3.5 text-xs text-slate-400">
            <div class="flex justify-between"><span class="font-medium">Monthly Salary:</span><span class="text-white font-semibold font-mono">₹75,000</span></div>
            <div class="flex justify-between"><span class="font-medium">Total Experience:</span><span class="text-white font-semibold">12 Years</span></div>
            <div class="flex justify-between"><span class="font-medium">Joining Date:</span><span class="text-white font-semibold">10 Jan 2021</span></div>
            <div class="flex justify-between"><span class="font-medium">Current Load:</span><span class="text-white font-semibold">3 Active Batches</span></div>
        </div>
    </div>

    <div class="glass-card rounded-xl p-5 lg:col-span-2">
        <h4 class="font-headline font-bold text-white text-sm border-b border-white/10 pb-3 mb-4">Class Schedule Load</h4>
        <div class="space-y-3">
            @foreach([
                ['FS-Oct23 (Full Stack)','Mon, Wed, Fri','09:00 AM - 11:30 AM','Room 302'],
                ['FS-Nov23 (Full Stack)','Tue, Thu','02:00 PM - 04:30 PM','Room 304'],
                ['DS-Oct23 (Data Science)','Sat (Weekend)','10:00 AM - 04:00 PM','Lab 1']
            ] as [$name,$days,$time,$room])
            <div class="flex items-center justify-between p-3.5 bg-surface1 border border-white/5 rounded-xl">
                <div>
                    <p class="text-xs font-bold text-white">{{ $name }}</p>
                    <p class="text-[10px] text-slate-500 mt-0.5">{{ $days }}</p>
                </div>
                <div class="text-right">
                    <p class="text-xs font-bold text-indigo-400 font-mono">{{ $time }}</p>
                    <p class="text-[9px] text-slate-600">{{ $room }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
