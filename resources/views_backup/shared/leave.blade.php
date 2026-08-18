<!DOCTYPE html>

<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Creatix ERP - Leave Management</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&amp;family=Inter:wght@400;500;600&amp;family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<style>
        .font-headline { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-display { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-body { font-family: 'Inter', sans-serif; }
        .font-label { font-family: 'Inter', sans-serif; }
        
        /* Pulse Animation for Status Indicators */
        @keyframes pulse-ring {
            0% { transform: scale(0.8); opacity: 0.5; }
            100% { transform: scale(1.5); opacity: 0; }
        }
        .pulse-indicator::before {
            content: '';
            position: absolute;
            left: -4px;
            top: -4px;
            right: -4px;
            bottom: -4px;
            border-radius: 50%;
            border: 2px solid currentColor;
            animation: pulse-ring 2s cubic-bezier(0.215, 0.61, 0.355, 1) infinite;
        }
    </style>
<script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: '#6366F1',
                        secondary: '#8B5CF6',
                        accent: '#06B6D4',
                        background: '#0F0F1A',
                        surface1: '#1A1A2E',
                        surface2: '#16213E',
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    fontFamily: {
                        "headline": ["Plus Jakarta Sans", "sans-serif"],
                        "display": ["Plus Jakarta Sans", "sans-serif"],
                        "body": ["Inter", "sans-serif"],
                        "label": ["Inter", "sans-serif"]
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-background text-white font-body antialiased flex h-screen overflow-hidden">
<!-- Top Navigation (Mobile Only - Simplified for Demo) -->
<nav class="md:hidden flex justify-between items-center w-full px-6 h-16 sticky top-0 z-50 bg-[#0F0F1A] border-b border-white/10 backdrop-blur-md shadow-sm">
<div class="text-xl font-bold font-headline text-white">Creatix ERP</div>
<div class="flex items-center gap-4 text-[#6366F1]">
<span class="material-symbols-outlined">menu</span>
</div>
</nav>
<!-- SideNavBar (Web Only) -->
<nav class="hidden md:flex flex-col fixed left-0 top-0 h-full z-40 py-4 bg-[#16213E] border-r border-white/5 shadow-2xl w-[240px]">
<!-- Brand Header -->
<div class="px-6 mb-8 flex items-center gap-3">
<div class="w-8 h-8 rounded-lg bg-primary/20 flex items-center justify-center border border-primary/30">
<span class="material-symbols-outlined text-primary text-xl">bolt</span>
</div>
<div>
<h1 class="text-lg font-black font-headline text-[#6366F1] leading-tight">Creatix ERP</h1>
<p class="text-[10px] text-slate-400 font-label tracking-wider uppercase">Education Portal</p>
</div>
</div>
<!-- CTA Button -->
<div class="px-4 mb-6">
<button class="w-full bg-primary hover:bg-primary/90 text-white py-2.5 rounded-lg text-sm font-semibold transition-colors flex items-center justify-center gap-2 shadow-lg shadow-primary/20">
<span class="material-symbols-outlined text-[18px]">add</span>
                New Application
            </button>
</div>
<!-- Navigation Links -->
<div class="flex-1 px-3 space-y-1 overflow-y-auto">
<!-- Dashboard -->
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 group font-body text-[14px] leading-relaxed" href="{{ route('login') }}">
<span class="material-symbols-outlined text-[20px] group-hover:text-primary transition-colors">dashboard</span>
<span class="group-hover:translate-x-1 transition-transform">Dashboard</span>
</a>
<!-- Academics -->
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 group font-body text-[14px] leading-relaxed" href="#">
<span class="material-symbols-outlined text-[20px] group-hover:text-primary transition-colors">school</span>
<span class="group-hover:translate-x-1 transition-transform">Academics</span>
</a>
<!-- Leave Management (ACTIVE) -->
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-[#6366F1]/10 text-[#6366F1] border-r-2 border-[#6366F1] shadow-[inset_0_0_20px_rgba(99,102,241,0.1)] transition-all duration-200 group font-body text-[14px] leading-relaxed" href="#">
<span class="material-symbols-outlined text-[20px]">event_busy</span>
<span class="font-semibold">Leave Management</span>
</a>
<!-- Admissions -->
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 group font-body text-[14px] leading-relaxed" href="#">
<span class="material-symbols-outlined text-[20px] group-hover:text-primary transition-colors">person_add</span>
<span class="group-hover:translate-x-1 transition-transform">Admissions</span>
</a>
<!-- Finance -->
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 group font-body text-[14px] leading-relaxed" href="#">
<span class="material-symbols-outlined text-[20px] group-hover:text-primary transition-colors">payments</span>
<span class="group-hover:translate-x-1 transition-transform">Finance</span>
</a>
<!-- Reports -->
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 group font-body text-[14px] leading-relaxed" href="{{ route('admin.reports') }}">
<span class="material-symbols-outlined text-[20px] group-hover:text-primary transition-colors">analytics</span>
<span class="group-hover:translate-x-1 transition-transform">Reports</span>
</a>
</div>
<!-- Footer Links -->
<div class="px-3 mt-auto pt-4 border-t border-white/5 space-y-1">
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 group font-body text-[14px] leading-relaxed" href="#">
<span class="material-symbols-outlined text-[20px]">help_outline</span>
<span>Support</span>
</a>
<button class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 group font-body text-[14px] leading-relaxed">
<span class="material-symbols-outlined text-[20px]">dark_mode</span>
<span>Dark Mode</span>
</button>
</div>
</nav>
<!-- Main Content Area -->
<main class="flex-1 md:ml-[240px] h-full overflow-y-auto bg-background custom-scrollbar">
<!-- Top App Bar Content (Header) -->
<header class="sticky top-0 z-30 bg-background/80 backdrop-blur-xl border-b border-white/5 px-8 py-5 flex items-center justify-between">
<div>
<h2 class="font-headline text-[28px] font-bold text-white leading-tight">Leave Management</h2>
<p class="text-sm text-slate-400 mt-1">Manage employee and student leave applications.</p>
</div>
<div class="flex items-center gap-4">
<div class="relative">
<span class="material-symbols-outlined text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 text-[20px]">search</span>
<input class="bg-surface1 border border-white/10 rounded-full py-2 pl-10 pr-4 text-sm text-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary w-64 transition-all" placeholder="Search requests..." type="text"/>
</div>
<button class="w-10 h-10 rounded-full bg-surface1 border border-white/10 flex items-center justify-center text-slate-400 hover:text-white hover:bg-white/5 transition-colors relative">
<span class="material-symbols-outlined text-[20px]">notifications</span>
<span class="absolute top-2 right-2 w-2 h-2 bg-accent rounded-full pulse-indicator text-accent"></span>
</button>
<div class="w-10 h-10 rounded-full overflow-hidden border border-white/20 ml-2">
<img alt="User Profile" class="w-full h-full object-cover" data-alt="A close-up portrait of a professional corporate employee with a warm smile, set against a dark, moody background with subtle violet and indigo lighting accents, reflecting a high-end enterprise software aesthetic." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCKiY9o0DDttnzMH339hlT3aaFRnyWSLdgFR4IzNEZmEyDQFzJ1jQfgn-89uUWFbz6GrVOf2dIUqoL3QF5nklOMcvi7WDFU9xOgRhNjU6gVTaL39z7bnj7n4VR-uhx6qmWPRYe17sGf5pKUDAC09Gm-L1uyxecnFrmLYl3mlLtjCz-67nKvW4bJ5fv5TqIaQzbC4mXAfz1N787rFV1VYwK0oBInWq-08akGj--8jPTAP33DZPj8VpgdPesahzIBPlksLx2zvQpJvas"/>
</div>
</div>
</header>
<div class="p-8 max-w-[1440px] mx-auto space-y-6">
<!-- Stats Row (4 Cards) -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
<!-- Pending Approval -->
<div class="bg-surface1 rounded-xl p-5 border border-white/5 shadow-lg relative overflow-hidden group hover:border-white/10 transition-colors">
<div class="absolute top-0 right-0 p-4">
<div class="w-3 h-3 rounded-full bg-amber-500 relative pulse-indicator text-amber-500"></div>
</div>
<div class="flex items-center gap-3 mb-4">
<div class="w-10 h-10 rounded-lg bg-amber-500/10 flex items-center justify-center">
<span class="material-symbols-outlined text-amber-500">pending_actions</span>
</div>
<h3 class="font-label text-xs uppercase tracking-wider text-slate-400">Pending Approval</h3>
</div>
<div class="flex items-end justify-between">
<span class="font-headline text-[36px] font-bold text-white leading-none">12</span>
<span class="text-amber-500 text-sm font-medium flex items-center">
<span class="material-symbols-outlined text-[16px]">arrow_upward</span> 2 from yesterday
                        </span>
</div>
</div>
<!-- Approved This Month -->
<div class="bg-surface1 rounded-xl p-5 border border-white/5 shadow-lg relative overflow-hidden group hover:border-white/10 transition-colors">
<div class="flex items-center gap-3 mb-4">
<div class="w-10 h-10 rounded-lg bg-green-500/10 flex items-center justify-center">
<span class="material-symbols-outlined text-green-500">check_circle</span>
</div>
<h3 class="font-label text-xs uppercase tracking-wider text-slate-400">Approved This Month</h3>
</div>
<div class="flex items-end justify-between">
<span class="font-headline text-[36px] font-bold text-green-400 leading-none">34</span>
</div>
</div>
<!-- Rejected -->
<div class="bg-surface1 rounded-xl p-5 border border-white/5 shadow-lg relative overflow-hidden group hover:border-white/10 transition-colors">
<div class="flex items-center gap-3 mb-4">
<div class="w-10 h-10 rounded-lg bg-red-500/10 flex items-center justify-center">
<span class="material-symbols-outlined text-red-500">cancel</span>
</div>
<h3 class="font-label text-xs uppercase tracking-wider text-slate-400">Rejected</h3>
</div>
<div class="flex items-end justify-between">
<span class="font-headline text-[36px] font-bold text-red-400 leading-none">8</span>
</div>
</div>
<!-- Total Applications -->
<div class="bg-surface1 rounded-xl p-5 border border-white/5 shadow-lg relative overflow-hidden group hover:border-white/10 transition-colors">
<div class="absolute -right-4 -bottom-4 opacity-10">
<span class="material-symbols-outlined text-[100px] text-primary">folder_open</span>
</div>
<div class="flex items-center gap-3 mb-4">
<div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center">
<span class="material-symbols-outlined text-primary">summarize</span>
</div>
<h3 class="font-label text-xs uppercase tracking-wider text-slate-400">Total Applications</h3>
</div>
<div class="flex items-end justify-between">
<span class="font-headline text-[36px] font-bold text-primary leading-none">89</span>
</div>
</div>
</div>
<!-- Main Layout (Two Columns) -->
<div class="flex flex-col lg:flex-row gap-6">
<!-- Left Panel (35%): Apply for Leave -->
<div class="w-full lg:w-[35%] space-y-6">
<div class="bg-[#1A1A2E] rounded-xl border border-white/5 shadow-lg overflow-hidden">
<div class="p-5 border-b border-white/5 flex items-center justify-between">
<h3 class="font-headline text-lg font-semibold text-white">Apply for Leave</h3>
<button class="text-slate-400 hover:text-white transition-colors">
<span class="material-symbols-outlined text-[20px]">more_horiz</span>
</button>
</div>
<form class="p-5 space-y-5">
<!-- Auto-filled Name -->
<div>
<label class="block font-label text-xs text-slate-400 mb-1.5 uppercase tracking-wider">Applicant Name</label>
<input class="w-full bg-background border border-white/5 rounded-lg py-2.5 px-3 text-sm text-slate-300 opacity-70 cursor-not-allowed" disabled="" type="text" value="Jane Doe (Admin)"/>
</div>
<!-- Type Toggle -->
<div>
<label class="block font-label text-xs text-slate-400 mb-1.5 uppercase tracking-wider">Applicant Role</label>
<div class="flex bg-background rounded-lg p-1 border border-white/5">
<button class="flex-1 bg-surface2 text-white py-1.5 rounded-md text-sm font-medium shadow-sm transition-all" type="button">Employee</button>
<button class="flex-1 text-slate-400 hover:text-white py-1.5 rounded-md text-sm font-medium transition-all" type="button">Student</button>
</div>
</div>
<!-- Leave Type -->
<div>
<label class="block font-label text-xs text-slate-400 mb-1.5 uppercase tracking-wider">Leave Type</label>
<div class="relative">
<select class="w-full bg-background border border-white/10 rounded-lg py-2.5 px-3 text-sm text-white appearance-none focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all">
<option value="medical">Medical Leave</option>
<option value="casual">Casual Leave</option>
<option value="annual">Annual Leave</option>
<option value="emergency">Emergency</option>
<option value="maternity">Maternity/Paternity</option>
</select>
<span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">expand_more</span>
</div>
</div>
<!-- Dates -->
<div class="grid grid-cols-2 gap-4">
<div>
<label class="block font-label text-xs text-slate-400 mb-1.5 uppercase tracking-wider">From Date</label>
<div class="relative">
<input class="w-full bg-background border border-white/10 rounded-lg py-2.5 px-3 text-sm text-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all [color-scheme:dark]" type="date"/>
</div>
</div>
<div>
<label class="block font-label text-xs text-slate-400 mb-1.5 uppercase tracking-wider">To Date</label>
<div class="relative">
<input class="w-full bg-background border border-white/10 rounded-lg py-2.5 px-3 text-sm text-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all [color-scheme:dark]" type="date"/>
</div>
</div>
</div>
<!-- Duration Badge -->
<div class="flex items-center gap-2">
<span class="text-sm text-slate-400">Duration:</span>
<span class="px-2 py-0.5 rounded-md bg-accent/10 text-accent text-xs font-semibold border border-accent/20">3 Days</span>
</div>
<!-- Reason -->
<div>
<label class="block font-label text-xs text-slate-400 mb-1.5 uppercase tracking-wider">Reason</label>
<textarea class="w-full bg-background border border-white/10 rounded-lg py-2.5 px-3 text-sm text-white focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all resize-none" placeholder="Provide a brief explanation..." rows="3"></textarea>
</div>
<!-- Document Upload -->
<div>
<label class="block font-label text-xs text-slate-400 mb-1.5 uppercase tracking-wider">Supporting Document</label>
<div class="border-2 border-dashed border-white/10 rounded-lg p-6 flex flex-col items-center justify-center text-center hover:border-primary/50 transition-colors cursor-pointer bg-background/50">
<span class="material-symbols-outlined text-3xl text-slate-400 mb-2">upload_file</span>
<p class="text-sm text-slate-300">Drag &amp; drop or <span class="text-primary font-medium">browse</span></p>
<p class="text-[10px] text-slate-500 mt-1">PDF, JPG, PNG (Max 5MB)</p>
</div>
</div>
<!-- Submit -->
<button class="w-full bg-primary hover:bg-primary/90 text-white py-2.5 rounded-lg text-sm font-semibold transition-colors flex items-center justify-center gap-2 shadow-lg shadow-primary/20" type="button">
                                Submit Request
                            </button>
</form>
</div>
<!-- My Recent Requests -->
<div class="bg-surface1 rounded-xl border border-white/5 shadow-lg p-5">
<h3 class="font-headline text-sm font-semibold text-white mb-4">My Recent Requests</h3>
<div class="space-y-3">
<!-- Item 1 -->
<div class="flex items-center justify-between p-3 rounded-lg bg-background border border-white/5">
<div>
<p class="text-sm font-medium text-white">Medical Leave</p>
<p class="text-xs text-slate-400 mt-0.5">Oct 12 - Oct 14</p>
</div>
<span class="px-2.5 py-1 rounded-full bg-amber-500/10 text-amber-400 text-[10px] font-semibold uppercase tracking-wider border border-amber-500/20">Pending</span>
</div>
<!-- Item 2 -->
<div class="flex items-center justify-between p-3 rounded-lg bg-background border border-white/5">
<div>
<p class="text-sm font-medium text-white">Casual Leave</p>
<p class="text-xs text-slate-400 mt-0.5">Sep 05 - Sep 06</p>
</div>
<span class="px-2.5 py-1 rounded-full bg-green-500/10 text-green-400 text-[10px] font-semibold uppercase tracking-wider border border-green-500/20">Approved</span>
</div>
<!-- Item 3 -->
<div class="flex items-center justify-between p-3 rounded-lg bg-background border border-white/5">
<div>
<p class="text-sm font-medium text-white">Emergency</p>
<p class="text-xs text-slate-400 mt-0.5">Aug 22</p>
</div>
<span class="px-2.5 py-1 rounded-full bg-red-500/10 text-red-400 text-[10px] font-semibold uppercase tracking-wider border border-red-500/20">Rejected</span>
</div>
</div>
</div>
</div>
<!-- Right Panel (65%): Leave Requests Table & Sidebar Integration -->
<div class="w-full lg:w-[65%] flex flex-col gap-6">
<!-- Table Section -->
<div class="bg-surface1 rounded-xl border border-white/5 shadow-lg overflow-hidden flex-1 flex flex-col">
<!-- Table Header & Tabs -->
<div class="p-5 border-b border-white/5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
<h3 class="font-headline text-lg font-semibold text-white">Leave Requests</h3>
<div class="flex bg-background rounded-lg p-1 border border-white/5 overflow-x-auto custom-scrollbar">
<button class="px-4 py-1.5 text-sm font-medium rounded-md bg-surface2 text-white shadow-sm whitespace-nowrap">Pending (12)</button>
<button class="px-4 py-1.5 text-sm font-medium rounded-md text-slate-400 hover:text-white transition-colors whitespace-nowrap">All</button>
<button class="px-4 py-1.5 text-sm font-medium rounded-md text-slate-400 hover:text-white transition-colors whitespace-nowrap">Approved</button>
<button class="px-4 py-1.5 text-sm font-medium rounded-md text-slate-400 hover:text-white transition-colors whitespace-nowrap">Rejected</button>
</div>
</div>
<!-- Table -->
<div class="overflow-x-auto flex-1">
<table class="w-full text-left border-collapse min-w-[800px]">
<thead>
<tr class="border-b border-white/5 bg-surface2/50">
<th class="py-3 px-5 font-label text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Applicant</th>
<th class="py-3 px-5 font-label text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Leave Details</th>
<th class="py-3 px-5 font-label text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Dates &amp; Duration</th>
<th class="py-3 px-5 font-label text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Status</th>
<th class="py-3 px-5 font-label text-[11px] uppercase tracking-wider text-slate-400 font-semibold text-right">Actions</th>
</tr>
</thead>
<tbody class="divide-y divide-white/5 text-sm">
<!-- Row 1 -->
<tr class="hover:bg-white/5 transition-colors group">
<td class="py-3 px-5">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded-full bg-indigo-500/20 flex items-center justify-center text-indigo-400 font-bold text-xs border border-indigo-500/30">
                                                    MS
                                                </div>
<div>
<p class="font-medium text-white">Michael Scott</p>
<span class="inline-block px-1.5 py-0.5 mt-0.5 rounded text-[9px] bg-slate-800 text-slate-300 border border-slate-700 uppercase tracking-wide">Staff</span>
</div>
</div>
</td>
<td class="py-3 px-5">
<span class="inline-block px-2 py-0.5 rounded-md bg-blue-500/10 text-blue-400 text-xs border border-blue-500/20 mb-1">Medical</span>
<p class="text-xs text-slate-400 truncate max-w-[150px]" title="Feeling unwell, severe headache.">Feeling unwell, severe headache...</p>
</td>
<td class="py-3 px-5">
<p class="text-slate-300 text-xs">Oct 15 - Oct 16</p>
<p class="text-accent text-xs font-medium mt-0.5">2 Days</p>
</td>
<td class="py-3 px-5">
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-500/10 text-amber-400 text-[10px] font-semibold uppercase tracking-wider border border-amber-500/20">
<span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span> Pending
                                            </span>
</td>
<td class="py-3 px-5 text-right">
<div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
<button class="w-7 h-7 rounded bg-green-500/10 text-green-400 hover:bg-green-500/20 flex items-center justify-center transition-colors" title="Approve">
<span class="material-symbols-outlined text-[16px]">check</span>
</button>
<button class="w-7 h-7 rounded bg-red-500/10 text-red-400 hover:bg-red-500/20 flex items-center justify-center transition-colors" title="Reject">
<span class="material-symbols-outlined text-[16px]">close</span>
</button>
<button class="w-7 h-7 rounded bg-white/5 text-slate-300 hover:bg-white/10 flex items-center justify-center transition-colors ml-1" title="View Details">
<span class="material-symbols-outlined text-[16px]">visibility</span>
</button>
</div>
</td>
</tr>
<!-- Row 2 -->
<tr class="hover:bg-white/5 transition-colors group">
<td class="py-3 px-5">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded-full overflow-hidden border border-white/10">
<img alt="Student Profile" class="w-full h-full object-cover" data-alt="A small avatar portrait of a female university student looking cheerful, dark aesthetic." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCSnUiR4C4WWKSsrAdyk3yGY8TltuOgH1n3rleetwOmvBPih0bLCR5a-FQYAIrvSm7gq2fdcRs4LjTmloAVzSlskWryStT98o0_HtlE2K3OpKiF7C7Q1ZJ4IVTT1pnsWJhw6mekHtEzllMp3PIHsQ681PLh26S3ANcjpGcOXF8KaLkz9OPoiGS51-_FPBiUS1TXzsyvtXF1ME8LT1irbQV37Xar5zPrP3Jebp0mGVLuS3KwT1nfVDW7RDHes4tMyL0K16QPiQQ5rWc"/>
</div>
<div>
<p class="font-medium text-white">Pam Beesly</p>
<span class="inline-block px-1.5 py-0.5 mt-0.5 rounded text-[9px] bg-purple-500/10 text-purple-400 border border-purple-500/20 uppercase tracking-wide">Student</span>
</div>
</div>
</td>
<td class="py-3 px-5">
<span class="inline-block px-2 py-0.5 rounded-md bg-teal-500/10 text-teal-400 text-xs border border-teal-500/20 mb-1">Casual</span>
<p class="text-xs text-slate-400 truncate max-w-[150px]">Attending family wedding.</p>
</td>
<td class="py-3 px-5">
<p class="text-slate-300 text-xs">Oct 20 - Oct 24</p>
<p class="text-accent text-xs font-medium mt-0.5">5 Days</p>
</td>
<td class="py-3 px-5">
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-500/10 text-amber-400 text-[10px] font-semibold uppercase tracking-wider border border-amber-500/20">
<span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span> Pending
                                            </span>
</td>
<td class="py-3 px-5 text-right">
<div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
<button class="w-7 h-7 rounded bg-green-500/10 text-green-400 hover:bg-green-500/20 flex items-center justify-center transition-colors" title="Approve">
<span class="material-symbols-outlined text-[16px]">check</span>
</button>
<button class="w-7 h-7 rounded bg-red-500/10 text-red-400 hover:bg-red-500/20 flex items-center justify-center transition-colors" title="Reject">
<span class="material-symbols-outlined text-[16px]">close</span>
</button>
<button class="w-7 h-7 rounded bg-white/5 text-slate-300 hover:bg-white/10 flex items-center justify-center transition-colors ml-1" title="View Details">
<span class="material-symbols-outlined text-[16px]">visibility</span>
</button>
</div>
</td>
</tr>
<!-- Row 3 -->
<tr class="hover:bg-white/5 transition-colors group bg-white/[0.02]">
<td class="py-3 px-5">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded-full overflow-hidden border border-white/10">
<img alt="Teacher Profile" class="w-full h-full object-cover" data-alt="A small avatar portrait of a male teacher in his 40s wearing glasses, professional lighting, dark background." src="https://lh3.googleusercontent.com/aida-public/AB6AXuA8iPJDeXZr7Vubf2Ix2itIcuU9ChDz6zWbHZo-o8qwXgNvN8m5AbvKLwPpQovc7DQhvgD2KGhXYAc7LspTgDkhZg6sfyRKo1D8a__Xmu6Nf34C0-1danwSQDm-KGV__bBIgXbgRXNHLLDiZPZKJAk3RCrl6K-My72-WrQ4EPnX0YhMR2lklxZtPAlree0U0Ed7cFtvkWR5vJZwq4dGDr2dQ9QYSPQoq4f2K2grSB7OwC5OY07F2c3vI7TBkEcCCTAnUvR_IOH4d3M"/>
</div>
<div>
<p class="font-medium text-white">Jim Halpert</p>
<span class="inline-block px-1.5 py-0.5 mt-0.5 rounded text-[9px] bg-secondary/10 text-secondary border border-secondary/30 uppercase tracking-wide">Teacher</span>
</div>
</div>
</td>
<td class="py-3 px-5">
<span class="inline-block px-2 py-0.5 rounded-md bg-orange-500/10 text-orange-400 text-xs border border-orange-500/20 mb-1">Annual</span>
<p class="text-xs text-slate-400 truncate max-w-[150px]">Pre-planned vacation.</p>
</td>
<td class="py-3 px-5">
<p class="text-slate-300 text-xs">Nov 01 - Nov 10</p>
<p class="text-accent text-xs font-medium mt-0.5">10 Days</p>
</td>
<td class="py-3 px-5">
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-green-500/10 text-green-400 text-[10px] font-semibold uppercase tracking-wider border border-green-500/20">
<span class="w-1.5 h-1.5 rounded-full bg-green-400"></span> Approved
                                            </span>
</td>
<td class="py-3 px-5 text-right">
<div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
<button class="w-7 h-7 rounded bg-white/5 text-slate-300 hover:bg-white/10 flex items-center justify-center transition-colors ml-1" title="View Details">
<span class="material-symbols-outlined text-[16px]">visibility</span>
</button>
</div>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Pagination -->
<div class="p-4 border-t border-white/5 flex items-center justify-between text-xs text-slate-400">
<p>Showing 1 to 3 of 20 entries</p>
<div class="flex items-center gap-2">
<button class="p-1 rounded hover:bg-white/5 transition-colors disabled:opacity-50" disabled="">
<span class="material-symbols-outlined text-[18px]">chevron_left</span>
</button>
<button class="w-6 h-6 rounded bg-primary text-white flex items-center justify-center">1</button>
<button class="w-6 h-6 rounded hover:bg-white/5 flex items-center justify-center transition-colors">2</button>
<button class="w-6 h-6 rounded hover:bg-white/5 flex items-center justify-center transition-colors">3</button>
<span class="px-1">...</span>
<button class="p-1 rounded hover:bg-white/5 transition-colors">
<span class="material-symbols-outlined text-[18px]">chevron_right</span>
</button>
</div>
</div>
</div>
<!-- Right Column Bottom: Widgets (Calendar & Chart) -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 h-auto">
<!-- Mini Calendar -->
<div class="bg-surface1 rounded-xl border border-white/5 shadow-lg p-5">
<div class="flex items-center justify-between mb-4">
<h3 class="font-headline text-sm font-semibold text-white">October 2023</h3>
<div class="flex gap-1">
<button class="p-1 rounded hover:bg-white/5 text-slate-400 transition-colors"><span class="material-symbols-outlined text-[16px]">chevron_left</span></button>
<button class="p-1 rounded hover:bg-white/5 text-slate-400 transition-colors"><span class="material-symbols-outlined text-[16px]">chevron_right</span></button>
</div>
</div>
<!-- Minimalist Calendar Grid -->
<div class="grid grid-cols-7 gap-1 text-center text-[10px] font-label font-medium text-slate-500 mb-2">
<div>MO</div><div>TU</div><div>WE</div><div>TH</div><div>FR</div><div>SA</div><div>SU</div>
</div>
<div class="grid grid-cols-7 gap-1 text-center text-xs">
<!-- Example Days (Simplified) -->
<div class="py-1 text-slate-600">25</div><div class="py-1 text-slate-600">26</div><div class="py-1 text-slate-600">27</div><div class="py-1 text-slate-600">28</div><div class="py-1 text-slate-600">29</div><div class="py-1 text-slate-600">30</div><div class="py-1 text-white relative">1</div>
<div class="py-1 text-white relative">2</div><div class="py-1 text-white relative">3</div><div class="py-1 text-white relative">4</div><div class="py-1 text-white relative">5</div><div class="py-1 text-white relative">6</div><div class="py-1 text-white relative">7</div><div class="py-1 text-white relative">8</div>
<div class="py-1 text-white relative">9</div><div class="py-1 text-white relative">10</div><div class="py-1 text-white relative">11</div><div class="py-1 text-white bg-primary text-white rounded-md font-bold">12</div><div class="py-1 text-white relative">13</div><div class="py-1 text-white relative">14</div><div class="py-1 text-white relative">15<span class="absolute bottom-0 left-1/2 -translate-x-1/2 w-1 h-1 bg-amber-400 rounded-full"></span></div>
<div class="py-1 text-white relative">16<span class="absolute bottom-0 left-1/2 -translate-x-1/2 w-1 h-1 bg-amber-400 rounded-full"></span></div><div class="py-1 text-white relative">17</div><div class="py-1 text-white relative">18</div><div class="py-1 text-white relative">19</div><div class="py-1 text-white relative">20<span class="absolute bottom-0 left-1/2 -translate-x-1/2 w-1 h-1 bg-green-400 rounded-full"></span></div><div class="py-1 text-white relative">21</div><div class="py-1 text-white relative">22</div>
</div>
</div>
<!-- Donut Chart Placeholder -->
<div class="bg-surface1 rounded-xl border border-white/5 shadow-lg p-5 flex flex-col items-center justify-center relative">
<h3 class="font-headline text-sm font-semibold text-white absolute top-5 left-5">Leave by Type</h3>
<!-- CSS-based pseudo donut chart -->
<div class="mt-8 w-32 h-32 rounded-full border-[12px] border-surface2 relative flex items-center justify-center" style="background: conic-gradient(from 0deg, #6366F1 0% 45%, #06B6D4 45% 75%, #8B5CF6 75% 90%, #f59e0b 90% 100%); border-color: transparent; padding: 2px;">
<div class="w-full h-full rounded-full bg-surface1 flex items-center justify-center flex-col shadow-inner">
<span class="text-xl font-bold text-white">89</span>
<span class="text-[9px] text-slate-400 uppercase tracking-wide">Total</span>
</div>
</div>
<div class="flex flex-wrap justify-center gap-x-4 gap-y-2 mt-4 text-[10px] text-slate-400">
<div class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-[#6366F1]"></span> Medical (45%)</div>
<div class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-[#06B6D4]"></span> Casual (30%)</div>
<div class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-[#8B5CF6]"></span> Annual (15%)</div>
</div>
</div>
</div>
</div>
</div>
</div>
</main>
</body></html>