<!DOCTYPE html>

<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Sales CRM - Creatix ERP</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&amp;family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        brand: {
                            primary: '#6366F1', // Indigo
                            secondary: '#8B5CF6', // Violet
                            accent: '#06B6D4', // Cyan
                            bg: '#0F0F1A',
                            surface1: '#1A1A2E',
                            surface2: '#16213E',
                            success: '#10B981',
                            warning: '#F59E0B',
                            danger: '#EF4444',
                            border: 'rgba(255,255,255,0.08)'
                        }
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "2xl": "1rem",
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
<style>
        body {
            background-color: #0F0F1A;
            color: #ffffff;
            font-family: 'Inter', sans-serif;
            overflow: hidden; /* App-like feel */
        }
        
        .kanban-board {
            display: flex;
            gap: 1.5rem;
            overflow-x: auto;
            padding-bottom: 1rem;
            scrollbar-width: thin;
            scrollbar-color: #374151 transparent;
            height: calc(100vh - 300px);
        }
        
        .kanban-board::-webkit-scrollbar {
            height: 6px;
        }
        .kanban-board::-webkit-scrollbar-track {
            background: transparent;
        }
        .kanban-board::-webkit-scrollbar-thumb {
            background-color: #374151;
            border-radius: 20px;
        }

        .kanban-column {
            min-width: 320px;
            max-width: 320px;
            display: flex;
            flex-direction: column;
            background: rgba(22, 33, 62, 0.4);
            border-radius: 0.75rem;
            padding: 1rem;
            height: 100%;
        }

        .kanban-cards {
            overflow-y: auto;
            flex-grow: 1;
            padding-right: 0.5rem;
            scrollbar-width: none; /* Firefox */
        }
        .kanban-cards::-webkit-scrollbar {
            display: none; /* Safari and Chrome */
        }

        .glass-panel {
            background: rgba(26, 26, 46, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .slide-panel {
            transform: translateX(100%);
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .slide-panel.open {
            transform: translateX(0);
        }

        .shimmer {
            background: linear-gradient(90deg, rgba(255,255,255,0) 0%, rgba(255,255,255,0.05) 50%, rgba(255,255,255,0) 100%);
            background-size: 200% 100%;
            animation: shimmer 2s infinite linear;
        }

        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }
        
        /* Custom Checkbox */
        .toggle-checkbox:checked {
            right: 0;
            border-color: #6366F1;
        }
        .toggle-checkbox:checked + .toggle-label {
            background-color: #6366F1;
        }
        
        /* Custom Select */
        select option {
            background-color: #1A1A2E;
            color: white;
        }
    </style>
</head>
<body class="flex h-screen w-screen overflow-hidden antialiased text-white">
<!-- Shared Component: SideNavBar -->
<nav class="bg-[#16213E] w-[240px] h-screen fixed left-0 top-0 border-r border-white/10 shadow-2xl flex flex-col h-full py-6 z-50">
<!-- Brand -->
<div class="px-6 mb-8 flex items-center gap-3">
<div class="w-10 h-10 rounded-lg bg-brand-primary flex items-center justify-center shadow-[0_0_15px_rgba(99,102,241,0.5)]">
<span class="material-symbols-outlined text-white font-bold" data-icon="school">school</span>
</div>
<div>
<h1 class="text-xl font-headline font-bold text-white tracking-tight">Creatix ERP</h1>
<p class="text-[10px] text-slate-400 font-label tracking-widest uppercase">Enterprise Platform</p>
</div>
</div>
<!-- Navigation Links -->
<div class="flex-1 overflow-y-auto px-4 space-y-1">
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 ease-in-out font-headline text-sm font-semibold tracking-wide active:scale-95" href="{{ route('login') }}">
<span class="material-symbols-outlined text-xl" data-icon="dashboard">dashboard</span>
<span>Dashboard</span>
</a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 ease-in-out font-headline text-sm font-semibold tracking-wide active:scale-95" href="{{ route('admin.students') }}">
<span class="material-symbols-outlined text-xl" data-icon="school">school</span>
<span>Students</span>
</a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 ease-in-out font-headline text-sm font-semibold tracking-wide active:scale-95" href="{{ route('admin.teachers') }}">
<span class="material-symbols-outlined text-xl" data-icon="person">person</span>
<span>Teachers</span>
</a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-[#6366F1]/10 text-[#6366F1] border-r-2 border-[#6366F1] transition-all duration-200 ease-in-out font-headline text-sm font-semibold tracking-wide active:scale-95" href="{{ route('crm') }}">
<span class="material-symbols-outlined text-xl" data-icon="point_of_sale" style="font-variation-settings: 'FILL' 1;">point_of_sale</span>
<span>Sales CRM</span>
</a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 ease-in-out font-headline text-sm font-semibold tracking-wide active:scale-95" href="{{ route('admin.courses') }}">
<span class="material-symbols-outlined text-xl" data-icon="auto_stories">auto_stories</span>
<span>Courses</span>
</a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 ease-in-out font-headline text-sm font-semibold tracking-wide active:scale-95" href="{{ route('attendance') }}">
<span class="material-symbols-outlined text-xl" data-icon="calendar_today">calendar_today</span>
<span>Attendance</span>
</a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 ease-in-out font-headline text-sm font-semibold tracking-wide active:scale-95" href="{{ route('admin.fees') }}">
<span class="material-symbols-outlined text-xl" data-icon="payments">payments</span>
<span>Fees</span>
</a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 ease-in-out font-headline text-sm font-semibold tracking-wide active:scale-95" href="{{ route('teacher.assignments') }}">
<span class="material-symbols-outlined text-xl" data-icon="assignment">assignment</span>
<span>Assignments</span>
</a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 ease-in-out font-headline text-sm font-semibold tracking-wide active:scale-95 relative overflow-hidden group" href="{{ route('ai.assistant') }}">
<div class="absolute inset-0 bg-brand-secondary/10 translate-x-[-100%] group-hover:translate-x-0 transition-transform duration-500"></div>
<span class="material-symbols-outlined text-xl text-brand-secondary" data-icon="smart_toy">smart_toy</span>
<span class="text-brand-secondary">AI Assistant</span>
<span class="ml-auto w-2 h-2 rounded-full bg-brand-secondary animate-pulse"></span>
</a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 ease-in-out font-headline text-sm font-semibold tracking-wide active:scale-95" href="{{ route('admin.reports') }}">
<span class="material-symbols-outlined text-xl" data-icon="analytics">analytics</span>
<span>Reports</span>
</a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 ease-in-out font-headline text-sm font-semibold tracking-wide active:scale-95 mt-8" href="{{ route('admin.settings') }}">
<span class="material-symbols-outlined text-xl" data-icon="settings">settings</span>
<span>Settings</span>
</a>
</div>
<!-- Footer / Upgrade CTA -->
<div class="px-4 mt-auto space-y-4">
<div class="p-4 rounded-xl bg-gradient-to-br from-brand-primary/20 to-brand-secondary/20 border border-brand-primary/30 relative overflow-hidden">
<div class="absolute top-0 right-0 -mt-2 -mr-2 w-16 h-16 bg-brand-primary/30 blur-xl rounded-full"></div>
<h4 class="font-headline font-semibold text-sm mb-1 text-white">Upgrade to Premium</h4>
<p class="text-xs text-slate-400 mb-3 font-body">Unlock advanced AI analytics</p>
<button class="w-full py-2 bg-brand-primary hover:bg-indigo-500 text-white rounded-lg text-xs font-semibold transition-colors shadow-lg shadow-brand-primary/20">Upgrade Now</button>
</div>
<div class="space-y-1">
<a class="flex items-center gap-3 px-3 py-2 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 text-sm" href="#">
<span class="material-symbols-outlined text-lg" data-icon="help">help</span>
<span>Help Center</span>
</a>
<a class="flex items-center gap-3 px-3 py-2 rounded-lg text-slate-400 hover:text-red-400 hover:bg-red-400/10 transition-all duration-200 text-sm" href="{{ route('login') }}">
<span class="material-symbols-outlined text-lg" data-icon="logout">logout</span>
<span>Logout</span>
</a>
</div>
</div>
</nav>
<!-- Main Content Wrapper -->
<div class="flex-1 ml-[240px] flex flex-col h-screen relative">
<!-- Shared Component: TopAppBar -->
<header class="bg-[#0F0F1A]/80 backdrop-blur-md h-16 fixed top-0 right-0 left-[240px] z-40 border-b border-white/5 shadow-sm flex justify-between items-center px-8">
<div class="flex items-center gap-8 h-full">
<div class="text-lg font-headline font-bold text-white flex items-center gap-2">
<span class="material-symbols-outlined text-brand-primary" data-icon="location_on">location_on</span>
                    Main Branch - Mumbai
                </div>
<!-- Nav Links -->
<nav class="hidden md:flex items-center h-full gap-6 ml-4">
<a class="font-body text-sm h-full flex items-center text-[#6366F1] font-bold border-b-2 border-[#6366F1] mt-0.5" href="{{ route('admin.dashboard') }}">Overview</a>
<a class="font-body text-sm h-full flex items-center text-slate-400 hover:text-white transition-colors" href="#">Analytics</a>
<a class="font-body text-sm h-full flex items-center text-slate-400 hover:text-white transition-colors" href="#">Activity</a>
</nav>
</div>
<div class="flex items-center gap-4">
<!-- Search (Left side logic adjusted for context) -->
<div class="relative hidden lg:block focus-within:ring-2 focus-within:ring-[#6366F1]/50 rounded-lg">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm" data-icon="search">search</span>
<input class="bg-[#1A1A2E] border border-brand-border text-white text-sm rounded-lg pl-9 pr-4 py-1.5 focus:outline-none focus:border-brand-primary w-64 placeholder-slate-500 font-body transition-all" placeholder="Search leads, students..." type="text"/>
</div>
<!-- Icon Actions -->
<div class="flex items-center gap-2 border-l border-white/10 pl-4">
<button class="w-8 h-8 rounded-full hover:bg-white/5 flex items-center justify-center text-slate-400 hover:text-white transition-colors relative">
<span class="material-symbols-outlined text-[20px]" data-icon="notifications">notifications</span>
<span class="absolute top-1.5 right-1.5 w-2 h-2 bg-brand-accent rounded-full border border-[#0F0F1A]"></span>
</button>
<button class="w-8 h-8 rounded-full hover:bg-white/5 flex items-center justify-center text-slate-400 hover:text-white transition-colors">
<span class="material-symbols-outlined text-[20px]" data-icon="apps">apps</span>
</button>
<button class="w-8 h-8 rounded-full hover:bg-white/5 flex items-center justify-center text-slate-400 hover:text-white transition-colors">
<span class="material-symbols-outlined text-[20px]" data-icon="help">help</span>
</button>
</div>
<div class="h-6 w-px bg-white/10 mx-2"></div>
<!-- Trailing Primary Action -->
<button class="bg-brand-primary hover:bg-indigo-500 text-white text-sm font-semibold py-1.5 px-4 rounded-lg transition-colors font-body hidden md:block">Create New</button>
<!-- Profile -->
<button class="w-8 h-8 rounded-full overflow-hidden border border-brand-primary/30 ml-2 relative group">
<img class="w-full h-full object-cover" data-alt="A highly detailed portrait of a professional corporate admin user in a sleek office environment, high key lighting, crisp details, conveying enterprise readiness, deep indigo tones in the background, sharp and professional style, 8k resolution." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDUS3AzN9BwotMZFcTIYDAQ0ow8hNUWKZ3buhwuq72rEdmlJSe3pDn5X3-v9BnH6Lwb3CPf7BIz981tPWoHnL-aJ0nEDPevaAj8GxJuZbfCPeRWrg7WqwkFU-iIxxkzxmRTvKy_Zw6TuYxz-22ptZY_0bjMtMJ8RIEGp8oyNeU7tlHhC_iFPXr_8QEhZKQPiVUUoxKb_bSj358AW3NAd9SNvUGLL95qO3MpBgdERVUS0QpfpFwfVZDn-ZmK3yEqVCKkLEYWMt1u0As"/>
<div class="absolute inset-0 bg-black/40 hidden group-hover:flex items-center justify-center transition-all">
<span class="material-symbols-outlined text-white text-xs" data-icon="settings">settings</span>
</div>
</button>
</div>
</header>
<!-- Page Content -->
<main class="flex-1 overflow-y-auto mt-16 p-6 pb-0 relative">
<!-- Page Header -->
<div class="mb-6 flex justify-between items-end">
<div>
<h2 class="font-headline text-3xl font-bold text-white tracking-tight flex items-center gap-3">
                        Sales CRM
                        <span class="px-2.5 py-0.5 rounded-full bg-brand-primary/10 border border-brand-primary/20 text-brand-primary text-xs font-semibold tracking-wide uppercase font-label">Lead Pipeline Management</span>
</h2>
<p class="text-slate-400 text-sm mt-1 font-body">Manage, track, and convert prospective students efficiently.</p>
</div>
<!-- Filter Bar / Controls -->
<div class="flex items-center gap-3">
<div class="flex items-center bg-[#1A1A2E] rounded-lg p-1 border border-brand-border h-10">
<button class="px-4 py-1.5 rounded-md bg-brand-primary text-white text-xs font-semibold shadow-sm transition-all">My Leads</button>
<button class="px-4 py-1.5 rounded-md text-slate-400 hover:text-white text-xs font-medium transition-all">All Leads</button>
</div>
<button class="h-10 px-4 flex items-center gap-2 bg-[#1A1A2E] border border-brand-border rounded-lg text-sm text-white hover:border-brand-primary/50 transition-colors">
<span class="material-symbols-outlined text-[18px] text-slate-400" data-icon="filter_list">filter_list</span>
                        Filters
                        <span class="bg-brand-primary/20 text-brand-primary text-[10px] font-bold px-1.5 rounded-full">3</span>
</button>
<button class="h-10 px-5 flex items-center gap-2 bg-brand-primary hover:bg-indigo-500 text-white rounded-lg text-sm font-semibold transition-all shadow-[0_0_15px_rgba(99,102,241,0.3)]">
<span class="material-symbols-outlined text-[18px]" data-icon="add">add</span>
                        Add New Lead
                    </button>
</div>
</div>
<!-- Top Metrics Row (Bento/Glassmorphism style) -->
<div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
<!-- Metric 1 -->
<div class="glass-panel rounded-xl p-4 relative overflow-hidden group">
<div class="absolute top-0 right-0 w-24 h-24 bg-white/5 rounded-full blur-2xl -mr-10 -mt-10 group-hover:bg-brand-primary/10 transition-all duration-500"></div>
<div class="flex justify-between items-start mb-2">
<span class="font-label text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Total Leads</span>
<span class="material-symbols-outlined text-slate-500 text-[18px]" data-icon="groups">groups</span>
</div>
<div class="flex items-end gap-3 mt-1">
<span class="font-headline text-3xl font-bold text-white">342</span>
<span class="flex items-center text-[11px] font-medium text-brand-success bg-brand-success/10 px-1.5 py-0.5 rounded mb-1">
<span class="material-symbols-outlined text-[12px]" data-icon="trending_up">trending_up</span> +12%
                        </span>
</div>
</div>
<!-- Metric 2 -->
<div class="glass-panel rounded-xl p-4 relative overflow-hidden group">
<div class="flex justify-between items-start mb-2">
<span class="font-label text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Contacted</span>
<span class="material-symbols-outlined text-brand-warning text-[18px]" data-icon="call">call</span>
</div>
<div class="flex items-end gap-3 mt-1">
<span class="font-headline text-3xl font-bold text-white">187</span>
<span class="flex items-center text-[11px] font-medium text-brand-success bg-brand-success/10 px-1.5 py-0.5 rounded mb-1">
<span class="material-symbols-outlined text-[12px]" data-icon="trending_up">trending_up</span> +5%
                        </span>
</div>
</div>
<!-- Metric 3 -->
<div class="glass-panel rounded-xl p-4 relative overflow-hidden group">
<div class="flex justify-between items-start mb-2">
<span class="font-label text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Demo Done</span>
<span class="material-symbols-outlined text-blue-400 text-[18px]" data-icon="present_to_all">present_to_all</span>
</div>
<div class="flex items-end gap-3 mt-1">
<span class="font-headline text-3xl font-bold text-white">94</span>
<span class="flex items-center text-[11px] font-medium text-brand-success bg-brand-success/10 px-1.5 py-0.5 rounded mb-1">
<span class="material-symbols-outlined text-[12px]" data-icon="trending_up">trending_up</span> +18%
                        </span>
</div>
</div>
<!-- Metric 4 -->
<div class="glass-panel rounded-xl p-4 relative overflow-hidden group">
<div class="absolute top-0 right-0 w-24 h-24 bg-brand-success/5 rounded-full blur-2xl -mr-10 -mt-10 group-hover:bg-brand-success/20 transition-all duration-500"></div>
<div class="flex justify-between items-start mb-2">
<span class="font-label text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Converted</span>
<span class="material-symbols-outlined text-brand-success text-[18px]" data-icon="check_circle">check_circle</span>
</div>
<div class="flex items-end gap-3 mt-1">
<span class="font-headline text-3xl font-bold text-white">89</span>
<span class="flex items-center text-[11px] font-medium text-brand-success bg-brand-success/10 px-1.5 py-0.5 rounded mb-1">
<span class="material-symbols-outlined text-[12px]" data-icon="trending_up">trending_up</span> +8%
                        </span>
</div>
</div>
<!-- Metric 5 -->
<div class="glass-panel rounded-xl p-4 relative overflow-hidden group border-brand-primary/30 bg-brand-primary/5">
<div class="flex justify-between items-start mb-2">
<span class="font-label text-[11px] uppercase tracking-wider text-brand-primary font-semibold">Conversion Rate</span>
<span class="material-symbols-outlined text-brand-primary text-[18px]" data-icon="percent">percent</span>
</div>
<div class="flex items-end gap-3 mt-1">
<span class="font-headline text-3xl font-bold text-white">26%</span>
<span class="flex items-center text-[11px] font-medium text-brand-danger bg-brand-danger/10 px-1.5 py-0.5 rounded mb-1">
<span class="material-symbols-outlined text-[12px]" data-icon="trending_down">trending_down</span> -2%
                        </span>
</div>
<!-- Mini progress bar -->
<div class="w-full h-1 bg-white/10 rounded-full mt-3 overflow-hidden">
<div class="h-full bg-brand-primary w-[26%] rounded-full"></div>
</div>
</div>
</div>
<!-- Kanban Board Area -->
<div class="kanban-board pb-8">
<!-- Column 1: New Leads -->
<div class="kanban-column border-t-2 border-brand-accent">
<div class="flex justify-between items-center mb-4 pb-2 border-b border-white/5">
<h3 class="font-headline font-semibold text-sm flex items-center gap-2">
                            New Leads
                            <span class="bg-brand-accent/20 text-brand-accent text-xs px-2 py-0.5 rounded-full font-bold">87</span>
</h3>
<div class="flex items-center gap-2">
<span class="text-[10px] text-slate-400 font-label">Rs 18.2L</span>
<button class="text-slate-400 hover:text-white transition-colors"><span class="material-symbols-outlined text-[16px]" data-icon="more_horiz">more_horiz</span></button>
</div>
</div>
<div class="kanban-cards space-y-3">
<!-- Lead Card 1 -->
<div class="bg-[#1A1A2E] p-3.5 rounded-xl border border-brand-border hover:border-brand-primary transition-all duration-200 cursor-pointer shadow-sm hover:shadow-[0_4px_20px_rgba(99,102,241,0.15)] group relative overflow-hidden" onclick="toggleSlidePanel(true)">
<div class="absolute left-0 top-0 bottom-0 w-1 bg-brand-danger"></div> <!-- Priority indicator: Hot -->
<div class="flex justify-between items-start mb-3">
<div class="flex gap-3 items-center">
<div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-xs shadow-inner">AK</div>
<div>
<h4 class="font-headline font-semibold text-sm text-white group-hover:text-brand-primary transition-colors">Arjun Kapoor</h4>
<div class="flex items-center gap-1 mt-0.5">
<span class="w-2 h-2 rounded-full bg-brand-danger animate-pulse"></span>
<span class="text-[10px] text-slate-400 font-label uppercase tracking-wider">Hot Lead</span>
</div>
</div>
</div>
<span class="material-symbols-outlined text-[16px] text-slate-500 opacity-0 group-hover:opacity-100 transition-opacity" data-icon="open_in_new">open_in_new</span>
</div>
<div class="mb-3 space-y-1.5">
<div class="inline-flex items-center gap-1.5 bg-white/5 border border-white/5 rounded px-2 py-1">
<span class="material-symbols-outlined text-[12px] text-brand-primary" data-icon="code">code</span>
<span class="text-xs text-slate-300 font-medium">Full Stack Dev</span>
</div>
<div class="flex gap-2">
<span class="inline-flex items-center gap-1 bg-blue-500/10 text-blue-400 border border-blue-500/20 rounded px-1.5 py-0.5 text-[10px] font-semibold">
<span class="material-symbols-outlined text-[10px]" data-icon="language">language</span> Website
                                    </span>
</div>
</div>
<div class="flex items-center justify-between pt-2 border-t border-white/5">
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[14px] text-slate-500" data-icon="schedule">schedule</span>
<span class="text-[11px] text-slate-400">2h ago</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[14px] text-slate-400 hover:text-white" data-icon="phone">phone</span>
<div class="w-5 h-5 rounded-full bg-slate-700 flex items-center justify-center border border-slate-600 tooltip relative">
<span class="text-[8px] font-bold">R</span>
</div>
</div>
</div>
</div>
<!-- Lead Card 2 -->
<div class="bg-[#1A1A2E] p-3.5 rounded-xl border border-brand-border hover:border-brand-primary transition-all duration-200 cursor-pointer shadow-sm hover:shadow-[0_4px_20px_rgba(99,102,241,0.15)] group relative overflow-hidden">
<div class="absolute left-0 top-0 bottom-0 w-1 bg-brand-warning"></div> <!-- Priority indicator: Warm -->
<div class="flex justify-between items-start mb-3">
<div class="flex gap-3 items-center">
<div class="w-8 h-8 rounded-full bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center text-white font-bold text-xs shadow-inner">PM</div>
<div>
<h4 class="font-headline font-semibold text-sm text-white group-hover:text-brand-primary transition-colors">Priya Sharma</h4>
<div class="flex items-center gap-1 mt-0.5">
<span class="w-2 h-2 rounded-full bg-brand-warning"></span>
<span class="text-[10px] text-slate-400 font-label uppercase tracking-wider">Warm Lead</span>
</div>
</div>
</div>
</div>
<div class="mb-3 space-y-1.5">
<div class="inline-flex items-center gap-1.5 bg-white/5 border border-white/5 rounded px-2 py-1">
<span class="material-symbols-outlined text-[12px] text-brand-secondary" data-icon="database">database</span>
<span class="text-xs text-slate-300 font-medium">Data Science</span>
</div>
<div class="flex gap-2">
<span class="inline-flex items-center gap-1 bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 rounded px-1.5 py-0.5 text-[10px] font-semibold">
<span class="material-symbols-outlined text-[10px]" data-icon="group_add">group_add</span> Referral
                                    </span>
</div>
</div>
<div class="flex items-center justify-between pt-2 border-t border-white/5">
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[14px] text-slate-500" data-icon="schedule">schedule</span>
<span class="text-[11px] text-slate-400">5h ago</span>
</div>
<div class="flex items-center gap-2">
<div class="w-5 h-5 rounded-full bg-slate-700 flex items-center justify-center border border-slate-600 relative">
<img class="w-full h-full rounded-full object-cover" data-alt="Tiny circular avatar of a female sales representative smiling slightly in a professional setting, well lit, high quality." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAVxu3zdaIDHo75AEPJXzRCkKbfFM1hsyaD2ROZvF7JooCwqL5xV_jzMElY1DvxxoLKIfl_SDy3nUbUf0gUV1uvGWkqiP-2PpQRQiCQtOARW-L3okg8zMdVY09XbzJ-ZCsl5epFJJMtur5rhIH4rnt9y-0kBEvVp4t4x1wOg8TvXdyV34iwVnzs4J8skLBeGrxpy6VLNm5Xs24HJTrHz9huJ7J6qLo_c0SYD2rqzSmLUavCNKJ9ZqJcPTKSZCjrhgwFFSYAzuyfxK8"/>
</div>
</div>
</div>
</div>
</div>
</div>
<!-- Column 2: Contacted -->
<div class="kanban-column border-t-2 border-brand-warning">
<div class="flex justify-between items-center mb-4 pb-2 border-b border-white/5">
<h3 class="font-headline font-semibold text-sm flex items-center gap-2">
                            Contacted
                            <span class="bg-brand-warning/20 text-brand-warning text-xs px-2 py-0.5 rounded-full font-bold">64</span>
</h3>
<div class="flex items-center gap-2">
<span class="text-[10px] text-slate-400 font-label">Rs 14.5L</span>
<button class="text-slate-400 hover:text-white transition-colors"><span class="material-symbols-outlined text-[16px]" data-icon="more_horiz">more_horiz</span></button>
</div>
</div>
<div class="kanban-cards space-y-3">
<!-- Lead Card 3 -->
<div class="bg-[#1A1A2E] p-3.5 rounded-xl border border-brand-border hover:border-brand-primary transition-all duration-200 cursor-pointer shadow-sm relative overflow-hidden group">
<div class="absolute left-0 top-0 bottom-0 w-1 bg-slate-500"></div> <!-- Cold -->
<div class="flex justify-between items-start mb-3">
<div class="flex gap-3 items-center">
<div class="w-8 h-8 rounded-full bg-gradient-to-br from-slate-600 to-slate-800 flex items-center justify-center text-white font-bold text-xs shadow-inner">RV</div>
<div>
<h4 class="font-headline font-semibold text-sm text-white group-hover:text-brand-primary transition-colors">Rahul Verma</h4>
</div>
</div>
</div>
<div class="mb-3 space-y-1.5">
<div class="inline-flex items-center gap-1.5 bg-white/5 border border-white/5 rounded px-2 py-1">
<span class="material-symbols-outlined text-[12px] text-brand-accent" data-icon="brush">brush</span>
<span class="text-xs text-slate-300 font-medium">UI/UX Design</span>
</div>
<div class="flex gap-2">
<span class="inline-flex items-center gap-1 bg-brand-warning/10 text-brand-warning border border-brand-warning/20 rounded px-1.5 py-0.5 text-[10px] font-semibold">
<span class="material-symbols-outlined text-[10px]" data-icon="directions_walk">directions_walk</span> Walk-in
                                    </span>
</div>
</div>
<div class="flex items-center justify-between pt-2 border-t border-white/5">
<div class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[14px] text-slate-500" data-icon="event">event</span>
<span class="text-[11px] text-slate-400">Call tmrw 10am</span>
</div>
<div class="flex items-center gap-2">
<span class="w-1.5 h-1.5 rounded-full bg-brand-accent"></span> <!-- Status dot -->
</div>
</div>
</div>
</div>
</div>
<!-- Column 3: Demo Scheduled -->
<div class="kanban-column border-t-2 border-blue-500">
<div class="flex justify-between items-center mb-4 pb-2 border-b border-white/5">
<h3 class="font-headline font-semibold text-sm flex items-center gap-2">
                            Demo Scheduled
                            <span class="bg-blue-500/20 text-blue-400 text-xs px-2 py-0.5 rounded-full font-bold">42</span>
</h3>
<button class="text-slate-400 hover:text-white transition-colors"><span class="material-symbols-outlined text-[16px]" data-icon="more_horiz">more_horiz</span></button>
</div>
<div class="kanban-cards space-y-3">
<!-- Shimmer loading state example -->
<div class="bg-[#1A1A2E] p-3.5 rounded-xl border border-brand-border h-32 shimmer relative overflow-hidden">
<div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/5 to-transparent shimmer-effect"></div>
</div>
</div>
</div>
<!-- Column 4: Proposal Sent -->
<div class="kanban-column border-t-2 border-brand-secondary">
<div class="flex justify-between items-center mb-4 pb-2 border-b border-white/5">
<h3 class="font-headline font-semibold text-sm flex items-center gap-2">
                            Proposal Sent
                            <span class="bg-brand-secondary/20 text-brand-secondary text-xs px-2 py-0.5 rounded-full font-bold">28</span>
</h3>
</div>
<div class="kanban-cards space-y-3">
<!-- Content omitted for brevity -->
</div>
</div>
<!-- Column 5: Converted -->
<div class="kanban-column border-t-2 border-brand-success opacity-80">
<div class="flex justify-between items-center mb-4 pb-2 border-b border-white/5">
<h3 class="font-headline font-semibold text-sm flex items-center gap-2">
                            Converted
                            <span class="bg-brand-success/20 text-brand-success text-xs px-2 py-0.5 rounded-full font-bold">89</span>
</h3>
</div>
<div class="kanban-cards space-y-3">
<!-- Content omitted for brevity -->
</div>
</div>
<!-- Add Column Button -->
<div class="min-w-[60px] flex items-center justify-center">
<button class="w-10 h-10 rounded-full bg-[#1A1A2E] border border-brand-border hover:border-brand-primary text-slate-400 hover:text-white flex items-center justify-center transition-all">
<span class="material-symbols-outlined" data-icon="add">add</span>
</button>
</div>
</div>
</main>
</div>
<!-- Right Slide Panel (Lead Details overlay) -->
<div class="fixed inset-y-0 right-0 w-full md:w-[450px] lg:w-[35%] bg-[#0F0F1A]/95 backdrop-blur-xl border-l border-white/10 shadow-2xl z-50 slide-panel flex flex-col pt-16" id="leadDetailPanel"> <!-- pt-16 to clear top nav if needed, or adjust z-index -->
<!-- Header -->
<div class="p-6 border-b border-white/5 flex justify-between items-start bg-[#1A1A2E]/50">
<div class="flex gap-4 items-center">
<div class="w-14 h-14 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-xl shadow-[0_0_15px_rgba(99,102,241,0.3)] relative">
                    AK
                    <div class="absolute -bottom-1 -right-1 w-5 h-5 bg-[#0F0F1A] rounded-full flex items-center justify-center">
<span class="w-3 h-3 bg-brand-danger rounded-full animate-pulse"></span>
</div>
</div>
<div>
<h2 class="font-headline text-2xl font-bold text-white tracking-tight">Arjun Kapoor</h2>
<p class="text-slate-400 text-sm font-body mt-0.5">+91 98765 43210 • arjun.k@email.com</p>
</div>
</div>
<button class="w-8 h-8 rounded-full hover:bg-white/10 flex items-center justify-center text-slate-400 hover:text-white transition-colors" onclick="toggleSlidePanel(false)">
<span class="material-symbols-outlined text-[20px]" data-icon="close">close</span>
</button>
</div>
<!-- Scrollable Content -->
<div class="flex-1 overflow-y-auto p-6 space-y-8">
<!-- Quick Info Grid -->
<div class="grid grid-cols-2 gap-4">
<div class="bg-[#1A1A2E] p-3 rounded-lg border border-white/5">
<span class="text-[11px] text-slate-500 uppercase font-semibold font-label block mb-1">Course Interest</span>
<span class="text-sm text-white font-medium flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-brand-primary" data-icon="code">code</span> Full Stack Dev
                    </span>
</div>
<div class="bg-[#1A1A2E] p-3 rounded-lg border border-white/5">
<span class="text-[11px] text-slate-500 uppercase font-semibold font-label block mb-1">Lead Source</span>
<span class="text-sm text-white font-medium flex items-center gap-2">
<span class="material-symbols-outlined text-[16px] text-blue-400" data-icon="language">language</span> Website
                    </span>
</div>
</div>
<!-- Pipeline Status Timeline -->
<div>
<h3 class="font-headline text-sm font-semibold mb-4 text-slate-300">Pipeline Status</h3>
<div class="relative pl-4 space-y-6 before:absolute before:inset-0 before:ml-5 before:-translate-x-px md:before:mx-auto md:before:translate-x-0 before:h-full before:w-0.5 before:bg-gradient-to-b before:from-brand-primary before:to-transparent">
<div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
<div class="flex items-center justify-center w-6 h-6 rounded-full border-4 border-[#0F0F1A] bg-brand-primary text-white shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 relative z-10">
<span class="material-symbols-outlined text-[12px]" data-icon="check">check</span>
</div>
<div class="w-[calc(100%-3rem)] md:w-[calc(50%-1.5rem)] p-3 rounded bg-brand-primary/10 border border-brand-primary/30 shadow">
<div class="flex items-center justify-between mb-1">
<h4 class="font-bold text-brand-primary text-xs">Call Attempted</h4>
<time class="text-[10px] text-brand-primary/80">Today, 10:30 AM</time>
</div>
<p class="text-xs text-slate-300">Discussed curriculum requirements.</p>
</div>
</div>
<div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group">
<div class="flex items-center justify-center w-6 h-6 rounded-full border-4 border-[#0F0F1A] bg-white/20 text-slate-400 shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 relative z-10">
<span class="material-symbols-outlined text-[12px]" data-icon="event">event</span>
</div>
<div class="w-[calc(100%-3rem)] md:w-[calc(50%-1.5rem)] p-3 rounded bg-[#1A1A2E] border border-white/5 opacity-60">
<h4 class="font-bold text-slate-400 text-xs">Demo Scheduled</h4>
</div>
</div>
</div>
</div>
<!-- Notes & Follow up -->
<div class="space-y-4">
<h3 class="font-headline text-sm font-semibold text-slate-300">Quick Actions</h3>
<div class="bg-[#1A1A2E] rounded-xl border border-white/5 overflow-hidden focus-within:border-brand-primary transition-colors">
<textarea class="w-full bg-transparent border-none text-sm text-white placeholder-slate-500 focus:ring-0 p-3 font-body" placeholder="Add a note or update..." rows="3"></textarea>
<div class="flex justify-between items-center p-2 bg-white/5 border-t border-white/5">
<div class="flex gap-1">
<button class="p-1.5 text-slate-400 hover:text-white rounded"><span class="material-symbols-outlined text-[18px]" data-icon="attach_file">attach_file</span></button>
<button class="p-1.5 text-slate-400 hover:text-white rounded"><span class="material-symbols-outlined text-[18px]" data-icon="event">event</span></button>
</div>
<button class="bg-brand-primary/20 text-brand-primary hover:bg-brand-primary hover:text-white text-xs font-semibold px-3 py-1.5 rounded transition-colors">Save Note</button>
</div>
</div>
</div>
<!-- Mini Donut placeholder for Source analytics context -->
<div class="p-4 rounded-xl bg-gradient-to-b from-[#1A1A2E] to-[#0F0F1A] border border-white/5 relative overflow-hidden">
<div class="absolute inset-0 opacity-20 pointer-events-none">

</div>
<h3 class="font-headline text-xs font-semibold mb-2 text-slate-400 relative z-10">Lead Insights</h3>
<div class="flex items-center gap-4 relative z-10">
<div class="w-16 h-16 rounded-full border-4 border-brand-primary/20 border-t-brand-primary animate-spin" style="animation-duration: 3s;"></div>
<div class="text-xs text-slate-300">
<p><span class="inline-block w-2 h-2 rounded-full bg-brand-primary mr-1"></span> High probability (82%)</p>
<p class="mt-1"><span class="inline-block w-2 h-2 rounded-full bg-brand-accent mr-1"></span> Ideal cohort fit</p>
</div>
</div>
</div>
</div>
<!-- Footer Actions -->
<div class="p-6 border-t border-white/5 bg-[#1A1A2E]/80 backdrop-blur-md">
<button class="w-full py-3 bg-brand-secondary hover:bg-violet-500 text-white rounded-xl text-sm font-bold shadow-[0_0_20px_rgba(139,92,246,0.3)] transition-all flex justify-center items-center gap-2 group">
<span class="material-symbols-outlined group-hover:scale-110 transition-transform" data-icon="rocket_launch">rocket_launch</span>
                Convert to Admission
            </button>
</div>
</div>
<!-- Backdrop for Slide Panel -->
<div class="fixed inset-0 bg-black/40 backdrop-blur-sm z-40 hidden" id="panelBackdrop" onclick="toggleSlidePanel(false)"></div>
<script>
        function toggleSlidePanel(show) {
            const panel = document.getElementById('leadDetailPanel');
            const backdrop = document.getElementById('panelBackdrop');
            if (show) {
                panel.classList.add('open');
                backdrop.classList.remove('hidden');
            } else {
                panel.classList.remove('open');
                backdrop.classList.add('hidden');
            }
        }
    </script>
</body></html>