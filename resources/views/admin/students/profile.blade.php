@extends('admin.layout')
@section('title', 'Student Profile')
@php $activePage = 'student-profile'; $pageTitle = 'Student Profile'; @endphp
@section('content')
{{-- Profile Header Card --}}
<div class="glass-card rounded-2xl p-6 mb-6 relative overflow-hidden group">
    <div class="absolute top-0 right-0 w-32 h-32 bg-primary/10 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-105"></div>
    <div class="flex flex-col md:flex-row items-center gap-6 relative z-10">
        <div class="w-24 h-24 rounded-full bg-gradient-to-tr from-indigo-500 to-cyan-400 p-[3px] shrink-0">
            <div class="w-full h-full rounded-full bg-[#16213E] flex items-center justify-center font-headline text-3xl font-extrabold text-white">AK</div>
        </div>
        <div class="flex-1 text-center md:text-left">
            <div class="flex flex-wrap items-center justify-center md:justify-start gap-3">
                <h2 class="font-headline text-2xl font-bold text-white">Arjun Kapoor</h2>
                <span class="px-2.5 py-0.5 text-xs font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 rounded-full">Active</span>
            </div>
            <p class="text-slate-400 text-sm mt-1">Roll No: <span class="font-mono text-indigo-400">CX-23001</span> &nbsp;·&nbsp; Data Science Pro</p>
            <div class="flex flex-wrap justify-center md:justify-start gap-4 mt-4 text-xs text-slate-500">
                <div class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px]">mail</span>arjun.k@example.com</div>
                <div class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px]">call</span>+91 9123456789</div>
                <div class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px]">location_on</span>Mumbai Main Branch</div>
            </div>
        </div>
        <div class="flex gap-2">
            <button onclick="showToast('Profile editing enabled','info')" class="px-4 py-2 border border-white/10 hover:bg-white/5 rounded-lg text-slate-300 text-xs font-bold transition-all flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px]">edit</span>Edit Profile</button>
            <button onclick="showToast('ID Card generated!','success')" class="px-4 py-2 bg-primary text-white text-xs font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px]">badge</span>Generate ID Card</button>
        </div>
    </div>
</div>

{{-- Profile Bento Details --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Left: Details & Batch Info --}}
    <div class="space-y-6">
        <div class="glass-card rounded-xl p-5">
            <h4 class="font-headline font-bold text-white text-sm border-b border-white/10 pb-3 mb-4">Academic Details</h4>
            <div class="space-y-3.5 text-xs text-slate-400">
                <div class="flex justify-between"><span class="font-medium">Current Batch:</span><span class="text-white font-semibold">DS-Oct23 (Morning)</span></div>
                <div class="flex justify-between"><span class="font-medium">Course Duration:</span><span class="text-white font-semibold">6 Months</span></div>
                <div class="flex justify-between"><span class="font-medium">Enrollment Date:</span><span class="text-white font-semibold">15 Oct 2023</span></div>
                <div class="flex justify-between"><span class="font-medium">Admission Counselor:</span><span class="text-white font-semibold">Ms. Ruchi Verma</span></div>
                <div class="flex justify-between"><span class="font-medium">Selected Elective:</span><span class="text-white font-semibold">Natural Language Processing</span></div>
            </div>
        </div>
        <div class="glass-card rounded-xl p-5">
            <h4 class="font-headline font-bold text-white text-sm border-b border-white/10 pb-3 mb-4">Personal Profile</h4>
            <div class="space-y-3.5 text-xs text-slate-400">
                <div class="flex justify-between"><span class="font-medium">Father's Name:</span><span class="text-white font-semibold">Mr. Sanjay Kapoor</span></div>
                <div class="flex justify-between"><span class="font-medium">Mother's Name:</span><span class="text-white font-semibold">Mrs. Poonam Kapoor</span></div>
                <div class="flex justify-between"><span class="font-medium">Date of Birth:</span><span class="text-white font-semibold">22 Feb 2001</span></div>
                <div class="flex justify-between"><span class="font-medium">Blood Group:</span><span class="text-white font-semibold">O+ Positive</span></div>
                <div class="flex justify-between"><span class="font-medium">Address:</span><span class="text-white font-semibold text-right max-w-[150px] truncate">Andheri West, Mumbai</span></div>
            </div>
        </div>
    </div>

    {{-- Center: Performance & Progress --}}
    <div class="glass-card rounded-xl p-5 lg:col-span-2">
        <h4 class="font-headline font-bold text-white text-sm border-b border-white/10 pb-3 mb-5">Performance & Attendance</h4>
        
        {{-- Progress Indicators --}}
        <div class="grid grid-cols-2 gap-4 mb-6">
            <div class="bg-surface1 rounded-xl p-4 border border-white/5">
                <p class="text-xs text-slate-500 uppercase font-bold tracking-wider mb-2">Overall Attendance</p>
                <div class="flex items-center justify-between">
                    <h3 class="font-headline text-3xl font-extrabold text-white">92%</h3>
                    <div class="w-10 h-10 bg-indigo-500/10 rounded-lg flex items-center justify-center text-indigo-400"><span class="material-symbols-outlined">event_available</span></div>
                </div>
                <div class="w-full bg-white/5 h-1.5 rounded-full mt-3"><div class="bg-primary h-full rounded-full" style="width:92%"></div></div>
            </div>
            <div class="bg-surface1 rounded-xl p-4 border border-white/5">
                <p class="text-xs text-slate-500 uppercase font-bold tracking-wider mb-2">Assignment Score</p>
                <div class="flex items-center justify-between">
                    <h3 class="font-headline text-3xl font-extrabold text-white">8.7<span class="text-xs text-slate-500">/10</span></h3>
                    <div class="w-10 h-10 bg-emerald-500/10 rounded-lg flex items-center justify-center text-emerald-400"><span class="material-symbols-outlined">analytics</span></div>
                </div>
                <div class="w-full bg-white/5 h-1.5 rounded-full mt-3"><div class="bg-emerald-400 h-full rounded-full" style="width:87%"></div></div>
            </div>
        </div>

        {{-- Grade list --}}
        <h5 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Topic Wise Assessment</h5>
        <div class="space-y-3">
            @foreach([
                ['Python Foundation','9.5/10','Completed','emerald'],
                ['Statistics for Data Science','8.2/10','Completed','emerald'],
                ['Machine Learning Algorithms','7.8/10','In Progress','amber'],
                ['SQL & Database Systems','9.0/10','Completed','emerald'],
            ] as [$name,$score,$status,$color])
            <div class="flex items-center justify-between p-3 bg-surface1 border border-white/5 rounded-xl">
                <div>
                    <p class="text-xs font-bold text-white">{{ $name }}</p>
                    <span class="text-[10px] text-{{ $color }}-400 font-semibold mt-0.5 inline-block">{{ $status }}</span>
                </div>
                <div class="text-right">
                    <p class="text-sm font-bold text-white font-mono">{{ $score }}</p>
                    <p class="text-[9px] text-slate-600">Avg: 8.0</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
