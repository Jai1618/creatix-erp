<!DOCTYPE html>

<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Creatix ERP - Branch Revenue</title>
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&amp;family=Plus+Jakarta+Sans:wght@500;600;700;800&amp;display=swap" rel="stylesheet"/>
<!-- Material Symbols -->
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<!-- Tailwind Config from Design System -->
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#6366F1",
                        secondary: "#8B5CF6",
                        accent: "#06B6D4",
                        bgBase: "#0F0F1A",
                        surface1: "#1A1A2E",
                        surface2: "#16213E"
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
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .material-symbols-outlined.filled {
            font-variation-settings: 'FILL' 1;
        }
        
        /* Custom Scrollbar for dark theme */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #0F0F1A;
        }
        ::-webkit-scrollbar-thumb {
            background: #1A1A2E;
            border-radius: 4px;
            border: 1px solid rgba(255,255,255,0.05);
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #6366F1;
        }

        /* Chart Animations */
        @keyframes dash {
            to {
                stroke-dashoffset: 0;
            }
        }
        .chart-path {
            stroke-dasharray: 1000;
            stroke-dashoffset: 1000;
            animation: dash 2s ease-out forwards;
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .stagger-1 { animation: fadeUp 0.4s ease-out 0.1s forwards; opacity: 0; }
        .stagger-2 { animation: fadeUp 0.4s ease-out 0.2s forwards; opacity: 0; }
        .stagger-3 { animation: fadeUp 0.4s ease-out 0.3s forwards; opacity: 0; }
    </style>
</head>
<body class="bg-[#0F0F1A] text-slate-200 font-body antialiased overflow-x-hidden selection:bg-primary selection:text-white">
<!-- JSON Component: SideNavBar -->
<nav aria-label="Sidebar Navigation" class="h-screen w-[240px] fixed left-0 top-0 bg-[#16213E] border-r border-white/10 shadow-2xl flex flex-col h-full py-6 z-50 transition-all duration-300 md:translate-x-0 -translate-x-full">
<!-- Brand / Header -->
<div class="px-6 mb-10 flex items-center gap-3 group cursor-pointer">
<div class="w-10 h-10 rounded-lg bg-gradient-to-br from-primary to-secondary flex items-center justify-center shadow-lg shadow-primary/20">
<span class="material-symbols-outlined text-white text-xl">account_balance</span>
</div>
<div>
<h1 class="font-headline text-lg font-bold text-white tracking-tight">Creatix ERP</h1>
<p class="text-xs text-slate-400 font-label tracking-wide uppercase">Enterprise Suite</p>
</div>
</div>
<!-- Navigation Links -->
<div class="flex-1 overflow-y-auto px-4 space-y-1">
<!-- Inactive Tabs -->
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 ease-in-out hover:brightness-110 active:scale-95" href="{{ route('login') }}">
<span class="material-symbols-outlined text-[20px]">dashboard</span>
<span class="font-display text-sm font-semibold tracking-wide">Dashboard</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 ease-in-out hover:brightness-110 active:scale-95" href="{{ route('admin.students') }}">
<span class="material-symbols-outlined text-[20px]">school</span>
<span class="font-display text-sm font-semibold tracking-wide">Students</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 ease-in-out hover:brightness-110 active:scale-95" href="{{ route('admin.teachers') }}">
<span class="material-symbols-outlined text-[20px]">person_4</span>
<span class="font-display text-sm font-semibold tracking-wide">Teachers</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 ease-in-out hover:brightness-110 active:scale-95" href="{{ route('crm') }}">
<span class="material-symbols-outlined text-[20px]">leaderboard</span>
<span class="font-display text-sm font-semibold tracking-wide">Sales CRM</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 ease-in-out hover:brightness-110 active:scale-95" href="{{ route('admin.courses') }}">
<span class="material-symbols-outlined text-[20px]">menu_book</span>
<span class="font-display text-sm font-semibold tracking-wide">Courses</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 ease-in-out hover:brightness-110 active:scale-95" href="{{ route('attendance') }}">
<span class="material-symbols-outlined text-[20px]">calendar_today</span>
<span class="font-display text-sm font-semibold tracking-wide">Attendance</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 ease-in-out hover:brightness-110 active:scale-95" href="{{ route('admin.fees') }}">
<span class="material-symbols-outlined text-[20px]">payments</span>
<span class="font-display text-sm font-semibold tracking-wide">Fees</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 ease-in-out hover:brightness-110 active:scale-95" href="{{ route('teacher.assignments') }}">
<span class="material-symbols-outlined text-[20px]">assignment</span>
<span class="font-display text-sm font-semibold tracking-wide">Assignments</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 ease-in-out hover:brightness-110 active:scale-95" href="{{ route('ai.assistant') }}">
<span class="material-symbols-outlined text-[20px]">smart_toy</span>
<span class="font-display text-sm font-semibold tracking-wide">AI Assistant</span>
</a>
<!-- Active Tab: Reports (Best semantic match for Revenue Analytics) -->
<a class="flex items-center gap-3 px-4 py-3 rounded-lg bg-[#6366F1]/10 text-[#6366F1] border-r-4 border-[#6366F1] shadow-[0_0_15px_rgba(99,102,241,0.3)] transition-all duration-200 ease-in-out hover:brightness-110 active:scale-95 relative" href="{{ route('admin.reports') }}">
<div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-8 bg-primary rounded-r-full hidden"></div>
<span class="material-symbols-outlined filled text-[20px]">analytics</span>
<span class="font-display text-sm font-semibold tracking-wide">Reports</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 ease-in-out hover:brightness-110 active:scale-95" href="{{ route('admin.settings') }}">
<span class="material-symbols-outlined text-[20px]">settings</span>
<span class="font-display text-sm font-semibold tracking-wide">Settings</span>
</a>
</div>
<!-- Bottom User/Context Area -->
<div class="mt-auto px-6 pt-6 border-t border-white/5">
<div class="flex items-center gap-3 bg-[#0F0F1A]/50 p-3 rounded-xl border border-white/5">
<div class="w-2 h-2 rounded-full bg-accent animate-pulse"></div>
<span class="text-xs font-medium text-slate-300">Live Sync Active</span>
</div>
</div>
</nav>
<!-- JSON Component: TopNavBar -->
<header class="fixed top-0 right-0 w-full md:w-[calc(100%-240px)] h-16 bg-[#0F0F1A]/80 backdrop-blur-md border-b border-white/10 z-40 flex items-center justify-between px-8 transition-all duration-150">
<!-- Left Area: Context / Search -->
<div class="flex items-center gap-6">
<h2 class="font-headline text-lg font-bold text-white hidden md:block">Settings &amp; Configuration</h2>
<div class="relative group">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm group-focus-within:text-primary transition-colors">search</span>
<input class="bg-[#1A1A2E]/50 border border-white/10 text-sm font-body text-white rounded-lg pl-9 pr-4 py-2 w-64 focus:outline-none focus:border-primary/50 focus:ring-1 focus:ring-primary/50 transition-all placeholder:text-slate-500" placeholder="Search data..." type="text"/>
</div>
</div>
<!-- Right Area: Actions & Profile -->
<div class="flex items-center gap-4">
<div class="flex items-center gap-1 border-r border-white/10 pr-4">
<button class="p-2 text-slate-400 hover:text-white hover:bg-white/5 rounded-lg transition-colors duration-150 relative">
<span class="material-symbols-outlined text-[22px]">notifications</span>
<span class="absolute top-2 right-2 w-2 h-2 bg-secondary rounded-full border border-[#0F0F1A]"></span>
</button>
<button class="p-2 text-slate-400 hover:text-white hover:bg-white/5 rounded-lg transition-colors duration-150">
<span class="material-symbols-outlined text-[22px]">help</span>
</button>
<button class="p-2 text-primary hover:text-white hover:bg-white/5 rounded-lg transition-colors duration-150">
<span class="material-symbols-outlined filled text-[22px]">dark_mode</span>
</button>
</div>
<button class="hidden md:flex items-center gap-2 bg-primary hover:bg-primary/90 text-white font-body text-sm font-medium px-4 py-2 rounded-lg transition-colors shadow-lg shadow-primary/20">
<span class="material-symbols-outlined text-[18px]">save</span>
                Save Changes
            </button>
<button class="w-9 h-9 rounded-full overflow-hidden border-2 border-white/10 hover:border-primary/50 transition-colors ml-2">
<img alt="Administrator Profile" class="w-full h-full object-cover" data-alt="A high-quality, professional headshot of a corporate administrator in a modern office environment. The lighting is soft and flattering, with a subtle dark academia aesthetic. The subject is wearing a tailored dark suit, exuding competence and enterprise authority. Shot on a 50mm lens with shallow depth of field." src="https://lh3.googleusercontent.com/aida-public/AB6AXuArNTaAGBhWOab6gN1nP16ok8jtgCMRtWQzA2Pknil0xT8Z_GduEJHNqgY0jlF4OYqY3YhC38PIsaEKqArzw1KQy1nSIu1nzA_me8e6K-XOeZ193feONEIpaut-JkgXq6b5rX0CLEwbYmKnETdNm6t0MUVue_oUrOnLfR4PxcuN7btSg4SY0Kyo1YPqm3zGLvBrFCrL4W2IoIoM2fn1yXDck3Vm04GwEIUshJcJxoiH0kVcB-BbxHGET3VHYuf5rGvTF4IYod9VryM"/>
</button>
</div>
</header>
<!-- Main Content Canvas -->
<main class="pt-16 md:ml-[240px] min-h-screen p-6 lg:p-8 flex flex-col gap-8">
<!-- Page Header & Global Filters -->
<div class="flex flex-col md:flex-row md:items-end justify-between gap-4 stagger-1">
<div>
<div class="flex items-center gap-2 text-slate-400 text-sm mb-1">
<span>Branch Management</span>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
<span class="text-primary font-medium">Main Campus</span>
</div>
<h1 class="font-headline text-2xl lg:text-3xl font-bold text-white flex items-center gap-3">
                    Revenue Analytics
                    <span class="bg-emerald-500/10 text-emerald-400 text-xs font-label uppercase tracking-wider px-2.5 py-1 rounded-full border border-emerald-500/20 flex items-center gap-1">
<span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Live
                    </span>
</h1>
</div>
<div class="flex items-center gap-3">
<div class="bg-[#1A1A2E] border border-white/5 rounded-lg p-1 flex">
<button class="px-4 py-1.5 text-sm font-medium rounded-md bg-white/5 text-white shadow-sm">Monthly</button>
<button class="px-4 py-1.5 text-sm font-medium rounded-md text-slate-400 hover:text-white hover:bg-white/5 transition-colors">Quarterly</button>
<button class="px-4 py-1.5 text-sm font-medium rounded-md text-slate-400 hover:text-white hover:bg-white/5 transition-colors">YTD</button>
</div>
<button class="p-2 border border-white/10 bg-[#1A1A2E] text-slate-300 hover:text-white hover:border-white/20 rounded-lg transition-colors flex items-center justify-center">
<span class="material-symbols-outlined text-[20px]">download</span>
</button>
</div>
</div>
<!-- High-Level KPIs (Bento Grid Style) -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 stagger-2">
<!-- Total Revenue Card -->
<div class="bg-[#1A1A2E]/80 backdrop-blur-sm border border-white/5 rounded-2xl p-6 relative overflow-hidden group">
<!-- Abstract Glow -->
<div class="absolute -top-10 -right-10 w-32 h-32 bg-primary/20 rounded-full blur-3xl group-hover:bg-primary/30 transition-colors duration-500"></div>
<div class="flex justify-between items-start mb-4">
<div class="flex items-center gap-2">
<div class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[18px]">account_balance_wallet</span>
</div>
<h3 class="font-label text-xs uppercase tracking-wider text-slate-400 font-semibold">Total Revenue (YTD)</h3>
</div>
<button class="text-slate-500 hover:text-white"><span class="material-symbols-outlined text-[18px]">more_vert</span></button>
</div>
<div class="flex items-end gap-4">
<div class="font-display text-4xl font-bold text-white tracking-tight">$2.45M</div>
<div class="flex items-center gap-1 text-emerald-400 bg-emerald-400/10 px-2 py-0.5 rounded text-sm font-medium mb-1 border border-emerald-400/20">
<span class="material-symbols-outlined text-[14px]">trending_up</span>
                        14.2%
                    </div>
</div>
<p class="text-xs text-slate-500 mt-2">vs. $2.14M last year same period</p>
</div>
<!-- Branch Rank/Performance Card -->
<div class="bg-[#1A1A2E]/80 backdrop-blur-sm border border-white/5 rounded-2xl p-6 relative overflow-hidden group">
<div class="absolute -top-10 -right-10 w-32 h-32 bg-secondary/20 rounded-full blur-3xl group-hover:bg-secondary/30 transition-colors duration-500"></div>
<div class="flex justify-between items-start mb-4">
<div class="flex items-center gap-2">
<div class="w-8 h-8 rounded-lg bg-secondary/10 flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[18px]">emoji_events</span>
</div>
<h3 class="font-label text-xs uppercase tracking-wider text-slate-400 font-semibold">Network Rank</h3>
</div>
</div>
<div class="flex items-end gap-4">
<div class="font-display text-4xl font-bold text-white tracking-tight">#1</div>
<div class="text-slate-300 font-medium mb-1">of 12 Branches</div>
</div>
<div class="w-full bg-[#0F0F1A] rounded-full h-1.5 mt-4 overflow-hidden border border-white/5">
<div class="bg-gradient-to-r from-primary to-secondary h-1.5 rounded-full" style="width: 92%"></div>
</div>
<p class="text-xs text-slate-500 mt-2">Top 8% performance tier</p>
</div>
<!-- Avg Transaction Size -->
<div class="bg-[#1A1A2E]/80 backdrop-blur-sm border border-white/5 rounded-2xl p-6 relative overflow-hidden group">
<div class="absolute -top-10 -right-10 w-32 h-32 bg-accent/10 rounded-full blur-3xl group-hover:bg-accent/20 transition-colors duration-500"></div>
<div class="flex justify-between items-start mb-4">
<div class="flex items-center gap-2">
<div class="w-8 h-8 rounded-lg bg-accent/10 flex items-center justify-center text-accent">
<span class="material-symbols-outlined text-[18px]">receipt_long</span>
</div>
<h3 class="font-label text-xs uppercase tracking-wider text-slate-400 font-semibold">Avg Transaction</h3>
</div>
</div>
<div class="flex items-end gap-4">
<div class="font-display text-4xl font-bold text-white tracking-tight">$845</div>
<div class="flex items-center gap-1 text-rose-400 bg-rose-400/10 px-2 py-0.5 rounded text-sm font-medium mb-1 border border-rose-400/20">
<span class="material-symbols-outlined text-[14px]">trending_down</span>
                        2.1%
                    </div>
</div>
<p class="text-xs text-slate-500 mt-2">Slight dip due to Q3 scholarship grants</p>
</div>
</div>
<!-- Main Chart Area -->
<div class="bg-[#1A1A2E]/90 backdrop-blur-md border border-white/5 rounded-2xl p-6 shadow-xl stagger-3">
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
<div>
<h3 class="font-headline text-lg font-bold text-white">Monthly Revenue Trend</h3>
<p class="text-sm text-slate-400">Main Campus vs. Network Average (2024)</p>
</div>
<div class="flex items-center gap-4 text-sm font-medium">
<div class="flex items-center gap-2">
<span class="w-3 h-3 rounded-full bg-primary shadow-[0_0_8px_#6366F1]"></span>
<span class="text-slate-200">Main Campus</span>
</div>
<div class="flex items-center gap-2">
<span class="w-3 h-3 rounded-full border-2 border-slate-500 border-dashed"></span>
<span class="text-slate-400">Network Avg</span>
</div>
</div>
</div>
<!-- SVG Line Chart Mockup -->
<div class="relative w-full h-[320px] bg-[#0F0F1A]/30 rounded-xl border border-white/5 p-4 flex flex-col justify-end">
<!-- Y-Axis Labels -->
<div class="absolute left-4 top-4 bottom-8 flex flex-col justify-between text-xs text-slate-500 font-label z-10 pointer-events-none">
<span>$300k</span>
<span>$200k</span>
<span>$100k</span>
<span>$0</span>
</div>
<!-- Grid Lines -->
<div class="absolute inset-0 left-14 right-4 top-6 bottom-8 border-b border-white/5 flex flex-col justify-between z-0">
<div class="w-full border-t border-white/5 border-dashed"></div>
<div class="w-full border-t border-white/5 border-dashed"></div>
<div class="w-full border-t border-white/5 border-dashed"></div>
</div>
<!-- SVG Paths -->
<svg class="absolute inset-0 left-14 right-4 top-6 bottom-8 h-[calc(100%-3.5rem)] w-[calc(100%-4.5rem)] overflow-visible z-10" preserveaspectratio="none" viewbox="0 0 100 100">
<defs>
<lineargradient id="areaGradient" x1="0%" x2="0%" y1="0%" y2="100%">
<stop offset="0%" stop-color="#6366F1" stop-opacity="0.4"></stop>
<stop offset="100%" stop-color="#6366F1" stop-opacity="0"></stop>
</lineargradient>
</defs>
<!-- Network Avg (Dashed) -->
<path class="chart-path" d="M0,70 Q10,65 20,68 T40,60 T60,55 T80,58 T100,50" fill="none" stroke="#64748b" stroke-dasharray="4,4" stroke-width="2" vector-effect="non-scaling-stroke"></path>
<!-- Main Campus Area -->
<path class="chart-path" d="M0,60 Q10,50 20,55 T40,40 T60,20 T80,30 T100,10 L100,100 L0,100 Z" fill="url(#areaGradient)" opacity="0.8"></path>
<!-- Main Campus Line -->
<path class="chart-path" d="M0,60 Q10,50 20,55 T40,40 T60,20 T80,30 T100,10" fill="none" stroke="#6366F1" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" style="filter: drop-shadow(0 4px 6px rgba(99,102,241,0.4));" vector-effect="non-scaling-stroke"></path>
<!-- Data Points (Main) -->
<circle class="hover:r-2 transition-all cursor-pointer" cx="60" cy="20" fill="#0F0F1A" r="1.5" stroke="#6366F1" stroke-width="0.8" vector-effect="non-scaling-stroke"></circle>
<circle class="hover:r-2 transition-all cursor-pointer" cx="100" cy="10" fill="#0F0F1A" r="1.5" stroke="#6366F1" stroke-width="0.8" vector-effect="non-scaling-stroke"></circle>
</svg>
<!-- X-Axis Labels -->
<div class="absolute bottom-2 left-14 right-4 flex justify-between text-xs text-slate-500 font-label z-10 pointer-events-none">
<span>Jan</span>
<span>Mar</span>
<span>May</span>
<span>Jul</span>
<span>Sep</span>
<span>Nov</span>
</div>
</div>
</div>
<!-- Bottom Row: 2-Col Grid -->
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6 stagger-3">
<!-- Revenue Breakdown -->
<div class="xl:col-span-1 bg-[#1A1A2E]/80 backdrop-blur-sm border border-white/5 rounded-2xl p-6 flex flex-col">
<div class="flex justify-between items-center mb-6">
<h3 class="font-headline text-lg font-bold text-white">By Department</h3>
<button class="text-xs text-primary hover:text-white transition-colors font-medium">View All</button>
</div>
<div class="space-y-5 flex-1">
<!-- Dept 1 -->
<div class="group">
<div class="flex justify-between items-end mb-2">
<div>
<span class="text-sm font-semibold text-white block">Engineering Faculty</span>
<span class="text-xs text-slate-400">Undergrad &amp; Postgrad</span>
</div>
<div class="text-right">
<span class="text-sm font-bold text-white block">$1.1M</span>
<span class="text-xs text-emerald-400 block">+5.2%</span>
</div>
</div>
<div class="w-full bg-[#0F0F1A] rounded-full h-2 border border-white/5 overflow-hidden">
<div class="bg-primary h-2 rounded-full relative group-hover:brightness-125 transition-all" style="width: 45%">
<div class="absolute right-0 top-0 bottom-0 w-4 bg-gradient-to-l from-white/30 to-transparent"></div>
</div>
</div>
</div>
<!-- Dept 2 -->
<div class="group">
<div class="flex justify-between items-end mb-2">
<div>
<span class="text-sm font-semibold text-white block">Business School</span>
<span class="text-xs text-slate-400">MBA &amp; Economics</span>
</div>
<div class="text-right">
<span class="text-sm font-bold text-white block">$850K</span>
<span class="text-xs text-emerald-400 block">+2.1%</span>
</div>
</div>
<div class="w-full bg-[#0F0F1A] rounded-full h-2 border border-white/5 overflow-hidden">
<div class="bg-secondary h-2 rounded-full relative group-hover:brightness-125 transition-all" style="width: 35%"></div>
</div>
</div>
<!-- Dept 3 -->
<div class="group">
<div class="flex justify-between items-end mb-2">
<div>
<span class="text-sm font-semibold text-white block">Arts &amp; Humanities</span>
<span class="text-xs text-slate-400">Design &amp; Lit</span>
</div>
<div class="text-right">
<span class="text-sm font-bold text-white block">$500K</span>
<span class="text-xs text-rose-400 block">-1.4%</span>
</div>
</div>
<div class="w-full bg-[#0F0F1A] rounded-full h-2 border border-white/5 overflow-hidden">
<div class="bg-accent h-2 rounded-full relative group-hover:brightness-125 transition-all" style="width: 20%"></div>
</div>
</div>
</div>
<div class="mt-6 pt-4 border-t border-white/10 flex items-center justify-between text-xs text-slate-400">
<span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-primary"></span> Top Performer: Eng</span>
<span>Total Departments: 8</span>
</div>
</div>
<!-- Recent Transactions Table -->
<div class="xl:col-span-2 bg-[#1A1A2E]/80 backdrop-blur-sm border border-white/5 rounded-2xl overflow-hidden flex flex-col">
<!-- Table Header Actions -->
<div class="p-6 border-b border-white/5 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-[#1A1A2E]">
<div>
<h3 class="font-headline text-lg font-bold text-white">Recent Transactions</h3>
<p class="text-sm text-slate-400">Latest fee collections for Main Campus</p>
</div>
<div class="flex gap-2">
<div class="relative">
<span class="material-symbols-outlined absolute left-2.5 top-1/2 -translate-y-1/2 text-slate-500 text-[18px]">search</span>
<input class="bg-[#0F0F1A] border border-white/10 text-xs font-body text-white rounded-md pl-8 pr-3 py-1.5 focus:outline-none focus:border-primary/50 w-40" placeholder="Search Txn ID..." type="text"/>
</div>
<button class="p-1.5 bg-[#0F0F1A] border border-white/10 rounded-md text-slate-400 hover:text-white transition-colors">
<span class="material-symbols-outlined text-[18px]">filter_list</span>
</button>
</div>
</div>
<!-- Table Content -->
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-[#0F0F1A]/50 border-b border-white/5 text-slate-400 font-label text-xs uppercase tracking-wider">
<th class="px-6 py-3 font-semibold">Txn ID</th>
<th class="px-6 py-3 font-semibold">Date</th>
<th class="px-6 py-3 font-semibold">Student/Entity</th>
<th class="px-6 py-3 font-semibold">Category</th>
<th class="px-6 py-3 font-semibold text-right">Amount</th>
<th class="px-6 py-3 font-semibold text-center">Status</th>
</tr>
</thead>
<tbody class="text-sm font-body text-slate-200 divide-y divide-white/5">
<!-- Row 1 -->
<tr class="hover:bg-white/[0.02] transition-colors group">
<td class="px-6 py-4 font-mono text-xs text-slate-400 group-hover:text-primary transition-colors">#TX-89241</td>
<td class="px-6 py-4 text-slate-400">Oct 24, 09:41 AM</td>
<td class="px-6 py-4">
<div class="font-medium text-white">Sarah Jenkins</div>
<div class="text-xs text-slate-500">ID: STU-2204</div>
</td>
<td class="px-6 py-4">Tuition - Fall Q4</td>
<td class="px-6 py-4 text-right font-medium text-white">$4,250.00</td>
<td class="px-6 py-4 text-center">
<span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                        Completed
                                    </span>
</td>
</tr>
<!-- Row 2 -->
<tr class="hover:bg-white/[0.02] transition-colors group">
<td class="px-6 py-4 font-mono text-xs text-slate-400 group-hover:text-primary transition-colors">#TX-89240</td>
<td class="px-6 py-4 text-slate-400">Oct 24, 08:15 AM</td>
<td class="px-6 py-4">
<div class="font-medium text-white">Marcus Chen</div>
<div class="text-xs text-slate-500">ID: STU-1992</div>
</td>
<td class="px-6 py-4">Lab Fees - Eng</td>
<td class="px-6 py-4 text-right font-medium text-white">$350.00</td>
<td class="px-6 py-4 text-center">
<span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                        Completed
                                    </span>
</td>
</tr>
<!-- Row 3 -->
<tr class="hover:bg-white/[0.02] transition-colors group">
<td class="px-6 py-4 font-mono text-xs text-slate-400 group-hover:text-primary transition-colors">#TX-89239</td>
<td class="px-6 py-4 text-slate-400">Oct 23, 16:30 PM</td>
<td class="px-6 py-4">
<div class="font-medium text-white">Corporate Spon. LLC</div>
<div class="text-xs text-slate-500">B2B Partner</div>
</td>
<td class="px-6 py-4">Research Grant</td>
<td class="px-6 py-4 text-right font-medium text-white">$15,000.00</td>
<td class="px-6 py-4 text-center">
<span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-amber-500/10 text-amber-400 border border-amber-500/20">
                                        Processing
                                    </span>
</td>
</tr>
<!-- Row 4 -->
<tr class="hover:bg-white/[0.02] transition-colors group">
<td class="px-6 py-4 font-mono text-xs text-slate-400 group-hover:text-primary transition-colors">#TX-89238</td>
<td class="px-6 py-4 text-slate-400">Oct 23, 14:05 PM</td>
<td class="px-6 py-4">
<div class="font-medium text-white">Elena Rodriguez</div>
<div class="text-xs text-slate-500">ID: STU-3310</div>
</td>
<td class="px-6 py-4">Library Fines</td>
<td class="px-6 py-4 text-right font-medium text-white">$45.00</td>
<td class="px-6 py-4 text-center">
<span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-rose-500/10 text-rose-400 border border-rose-500/20">
                                        Failed
                                    </span>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Pagination minimal -->
<div class="p-4 border-t border-white/5 bg-[#0F0F1A]/30 flex justify-between items-center text-xs text-slate-400">
<span>Showing 1 to 4 of 1,204 entries</span>
<div class="flex gap-1">
<button class="px-2 py-1 rounded bg-[#1A1A2E] border border-white/10 hover:text-white disabled:opacity-50" disabled="">Prev</button>
<button class="px-2 py-1 rounded bg-primary/20 text-primary border border-primary/30">1</button>
<button class="px-2 py-1 rounded bg-[#1A1A2E] border border-white/10 hover:text-white">2</button>
<button class="px-2 py-1 rounded bg-[#1A1A2E] border border-white/10 hover:text-white">Next</button>
</div>
</div>
</div>
</div>
</main>
</body></html>