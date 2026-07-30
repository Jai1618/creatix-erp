<!DOCTYPE html>

<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>QR Attendance System - Creatix ERP</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&amp;family=Inter:wght@400;500;600&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#6366F1",
                        secondary: "#8B5CF6",
                        accent: "#06B6D4",
                        background: "#0F0F1A",
                        surface1: "#1A1A2E",
                        surface2: "#16213E",
                        borderSubtle: "rgba(255,255,255,0.08)"
                    },
                    borderRadius: {
                        DEFAULT: "0.25rem",
                        lg: "0.5rem",
                        xl: "0.75rem",
                        "2xl": "1rem",
                        full: "9999px"
                    },
                    fontFamily: {
                        headline: ["Plus Jakarta Sans", "sans-serif"],
                        display: ["Plus Jakarta Sans", "sans-serif"],
                        body: ["Inter", "sans-serif"],
                        label: ["Inter", "sans-serif"]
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
        }
        
        .pulse-glow {
            box-shadow: 0 0 15px 2px rgba(6, 182, 212, 0.4);
            animation: pulse-border 2s infinite alternate;
        }

        @keyframes pulse-border {
            0% { box-shadow: 0 0 10px 0px rgba(6, 182, 212, 0.3); }
            100% { box-shadow: 0 0 25px 5px rgba(6, 182, 212, 0.6); }
        }
        
        .fade-in-up {
            animation: fadeInUp 0.4s ease-out forwards;
            opacity: 0;
            transform: translateY(10px);
        }
        
        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .timer-ring {
            stroke-dasharray: 283;
            stroke-dashoffset: 80;
            transition: stroke-dashoffset 1s linear;
        }
        
        /* Stagger list items */
        .list-item:nth-child(1) { animation-delay: 0.1s; }
        .list-item:nth-child(2) { animation-delay: 0.15s; }
        .list-item:nth-child(3) { animation-delay: 0.2s; }
        .list-item:nth-child(4) { animation-delay: 0.25s; }
        .list-item:nth-child(5) { animation-delay: 0.3s; }
        .list-item:nth-child(6) { animation-delay: 0.35s; }
        .list-item:nth-child(7) { animation-delay: 0.4s; }
    </style>
</head>
<body class="bg-background text-white min-h-screen flex overflow-hidden">
<!-- SideNavBar -->
<aside class="w-[240px] h-screen fixed left-0 top-0 bg-[#16213E] border-r border-white/10 shadow-2xl flex flex-col h-full py-6 z-50">
<div class="px-6 mb-8 flex items-center gap-3">
<div class="w-8 h-8 rounded-lg bg-gradient-to-br from-primary to-secondary flex items-center justify-center shadow-lg shadow-primary/20">
<span class="material-symbols-outlined text-white text-lg">school</span>
</div>
<div>
<h1 class="text-xl font-headline font-bold text-white leading-tight">Creatix ERP</h1>
<p class="text-[10px] text-slate-400 font-label tracking-wider uppercase">Enterprise Platform</p>
</div>
</div>
<nav class="flex-1 px-4 space-y-1 overflow-y-auto">
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 ease-in-out font-headline text-sm font-semibold tracking-wide active:scale-95 group" href="{{ route('login') }}">
<span class="material-symbols-outlined text-[20px] group-hover:text-primary transition-colors">dashboard</span>
                Dashboard
            </a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 ease-in-out font-headline text-sm font-semibold tracking-wide active:scale-95 group" href="{{ route('admin.students') }}">
<span class="material-symbols-outlined text-[20px] group-hover:text-primary transition-colors">school</span>
                Students
            </a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 ease-in-out font-headline text-sm font-semibold tracking-wide active:scale-95 group" href="{{ route('admin.teachers') }}">
<span class="material-symbols-outlined text-[20px] group-hover:text-primary transition-colors">person</span>
                Teachers
            </a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 ease-in-out font-headline text-sm font-semibold tracking-wide active:scale-95 group" href="{{ route('crm') }}">
<span class="material-symbols-outlined text-[20px] group-hover:text-primary transition-colors">point_of_sale</span>
                Sales CRM
            </a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 ease-in-out font-headline text-sm font-semibold tracking-wide active:scale-95 group" href="{{ route('admin.courses') }}">
<span class="material-symbols-outlined text-[20px] group-hover:text-primary transition-colors">auto_stories</span>
                Courses
            </a>
<!-- ACTIVE TAB -->
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-[#6366F1]/10 text-[#6366F1] border-r-2 border-[#6366F1] font-headline text-sm font-semibold tracking-wide transition-all duration-200 ease-in-out relative" href="{{ route('attendance') }}">
<span class="material-symbols-outlined text-[20px]">calendar_today</span>
                Attendance
                <span class="absolute right-3 w-2 h-2 rounded-full bg-accent shadow-[0_0_8px_rgba(6,182,212,0.8)]"></span>
</a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 ease-in-out font-headline text-sm font-semibold tracking-wide active:scale-95 group" href="{{ route('admin.fees') }}">
<span class="material-symbols-outlined text-[20px] group-hover:text-primary transition-colors">payments</span>
                Fees
            </a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 ease-in-out font-headline text-sm font-semibold tracking-wide active:scale-95 group" href="{{ route('teacher.assignments') }}">
<span class="material-symbols-outlined text-[20px] group-hover:text-primary transition-colors">assignment</span>
                Assignments
            </a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 ease-in-out font-headline text-sm font-semibold tracking-wide active:scale-95 group relative overflow-hidden" href="{{ route('ai.assistant') }}">
<div class="absolute inset-0 bg-gradient-to-r from-secondary/0 via-secondary/10 to-secondary/0 translate-x-[-100%] group-hover:translate-x-[100%] transition-transform duration-1000"></div>
<span class="material-symbols-outlined text-[20px] text-secondary">smart_toy</span>
                AI Assistant
            </a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 ease-in-out font-headline text-sm font-semibold tracking-wide active:scale-95 group" href="{{ route('admin.reports') }}">
<span class="material-symbols-outlined text-[20px] group-hover:text-primary transition-colors">analytics</span>
                Reports
            </a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 ease-in-out font-headline text-sm font-semibold tracking-wide active:scale-95 group mt-4" href="{{ route('admin.settings') }}">
<span class="material-symbols-outlined text-[20px] group-hover:text-primary transition-colors">settings</span>
                Settings
            </a>
</nav>
<div class="px-4 mt-auto pt-6 border-t border-white/5 space-y-4">
<button class="w-full bg-gradient-to-r from-primary to-secondary hover:from-primary/90 hover:to-secondary/90 text-white font-headline text-sm font-semibold py-2.5 px-4 rounded-lg shadow-lg shadow-primary/25 transition-all active:scale-95">
                Upgrade to Premium
            </button>
<div class="space-y-1">
<a class="flex items-center gap-3 px-3 py-2 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all text-sm group" href="#">
<span class="material-symbols-outlined text-[18px]">help</span> Help Center
                </a>
<a class="flex items-center gap-3 px-3 py-2 rounded-lg text-slate-400 hover:text-red-400 hover:bg-red-400/10 transition-all text-sm group" href="{{ route('login') }}">
<span class="material-symbols-outlined text-[18px]">logout</span> Logout
                </a>
</div>
</div>
</aside>
<!-- Main Content Wrapper -->
<div class="flex-1 ml-[240px] flex flex-col h-screen overflow-hidden">
<!-- TopAppBar -->
<header class="h-16 fixed top-0 right-0 left-[240px] z-40 bg-[#0F0F1A]/80 backdrop-blur-md border-b border-white/5 shadow-sm flex justify-between items-center px-8">
<div class="flex items-center gap-6">
<div class="text-lg font-headline font-bold text-white">Main Branch - Mumbai</div>
<!-- Top Nav Links -->
<nav class="hidden md:flex items-center gap-6 h-16 ml-4">
<a class="text-slate-400 hover:text-white text-sm font-body h-full flex items-center transition-colors" href="{{ route('admin.dashboard') }}">Overview</a>
<a class="text-[#6366F1] font-bold border-b-2 border-[#6366F1] text-sm font-body h-full flex items-center pt-0.5" href="#">Analytics</a>
<a class="text-slate-400 hover:text-white text-sm font-body h-full flex items-center transition-colors" href="#">Activity</a>
</nav>
</div>
<div class="flex items-center gap-5">
<!-- Search -->
<div class="relative hidden lg:block group">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[18px] group-focus-within:text-primary transition-colors">search</span>
<input class="bg-surface1 border border-white/10 rounded-full pl-9 pr-4 py-1.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-primary/50 focus:ring-1 focus:ring-primary/50 w-64 transition-all" placeholder="Search..." type="text"/>
</div>
<div class="flex items-center gap-2">
<button class="p-2 text-slate-400 hover:text-white hover:bg-white/5 rounded-lg transition-all relative">
<span class="material-symbols-outlined text-[20px]">notifications</span>
<span class="absolute top-2 right-2 w-1.5 h-1.5 bg-accent rounded-full shadow-[0_0_4px_#06B6D4]"></span>
</button>
<button class="p-2 text-slate-400 hover:text-white hover:bg-white/5 rounded-lg transition-all">
<span class="material-symbols-outlined text-[20px]">apps</span>
</button>
<button class="p-2 text-slate-400 hover:text-white hover:bg-white/5 rounded-lg transition-all">
<span class="material-symbols-outlined text-[20px]">help</span>
</button>
</div>
<button class="bg-surface2 hover:bg-surface2/80 border border-white/10 text-white text-sm font-medium py-1.5 px-4 rounded-lg transition-all">
                    Create New
                </button>
<div class="w-8 h-8 rounded-full border border-white/20 overflow-hidden ml-2">
<img alt="Admin User Profile" class="w-full h-full object-cover" data-alt="A small, professional portrait photograph of an administrative user, brightly lit against a dark background, conveying a high-quality modern enterprise interface aesthetic. The portrait is crisp, professional, and visually fits perfectly within a dark-themed UI dashboard header." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAsUH6l1kpAuDncYn2sMGLEsuxc8361UA-Kp0KO3m_WBIGLluZvbdMC9uKpvXgvAlX-ouiAeQiTIOmqZ5e-2g_dFt6C16S0QdyMUVylWJzikDIY1b_9BEfXDvITi1x4sNeS4oCGadJ_ajlkWxdJMvdwJ_XHT2czHyu8Bpz52aCuElmqPszvVgRPYtMS-3jRH7uVIg6O3ss4konE8vz3TT8QlS4TWP2RqjzpbJgjmyRuGdzTvLTNNPi1xxna48yeNBx5HbN2IPCnma0"/>
</div>
</div>
</header>
<!-- Page Content -->
<main class="flex-1 mt-16 p-6 overflow-hidden flex flex-col">
<!-- Header Section with Tabs -->
<div class="flex justify-between items-end mb-6 shrink-0">
<div>
<h2 class="font-headline text-[28px] font-bold text-white mb-1">QR Attendance System</h2>
<p class="text-slate-400 text-sm font-body">Manage live sessions and track real-time student check-ins.</p>
</div>
<div class="bg-surface1 p-1 rounded-lg border border-white/5 flex gap-1 shadow-sm">
<button class="px-4 py-2 bg-surface2 text-primary font-medium text-sm rounded-md shadow-sm border border-white/5 flex items-center gap-2 transition-all">
<span class="material-symbols-outlined text-[18px]">play_circle</span>
                        Today's Sessions
                    </button>
<button class="px-4 py-2 text-slate-400 hover:text-white hover:bg-white/5 font-medium text-sm rounded-md transition-all">
                        Attendance History
                    </button>
<button class="px-4 py-2 text-slate-400 hover:text-white hover:bg-white/5 font-medium text-sm rounded-md transition-all">
                        QR Logs
                    </button>
</div>
</div>
<!-- Two Panel Layout -->
<div class="flex-1 flex gap-6 min-h-0">
<!-- LEFT PANEL (55%) -->
<div class="w-[55%] flex flex-col gap-4">
<!-- Session Selector -->
<div class="bg-surface1 rounded-xl p-4 border border-white/10 flex items-center justify-between shadow-lg shrink-0 group hover:border-white/20 transition-all cursor-pointer">
<div class="flex items-center gap-4">
<div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center border border-primary/20 text-primary">
<span class="material-symbols-outlined">calculate</span>
</div>
<div>
<h3 class="font-headline font-semibold text-white">Mathematics - Batch A</h3>
<div class="flex items-center gap-3 text-xs text-slate-400 mt-0.5">
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">meeting_room</span> Room 201</span>
<span class="w-1 h-1 rounded-full bg-slate-600"></span>
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">schedule</span> Mon 9:00 AM - 10:30 AM</span>
</div>
</div>
</div>
<span class="material-symbols-outlined text-slate-400 group-hover:text-white transition-colors">expand_more</span>
</div>
<!-- Live QR Card -->
<div class="bg-surface1 rounded-xl border border-white/10 shadow-lg flex-1 flex flex-col overflow-hidden relative">
<!-- Top Bar of Card -->
<div class="px-6 py-4 border-b border-white/5 flex justify-between items-center bg-surface2/50">
<div class="flex items-center gap-3">
<span class="relative flex h-3 w-3">
<span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
<span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
</span>
<span class="text-sm font-semibold text-green-400 tracking-wide">SESSION ACTIVE</span>
</div>
<div class="text-xs font-label text-slate-400 px-2.5 py-1 bg-background rounded border border-white/10">
                                ID: SES-2024-001847
                            </div>
</div>
<!-- Card Content -->
<div class="flex-1 flex flex-col items-center justify-center p-8 relative">
<!-- Background Decor -->
<div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-accent/5 via-background to-transparent pointer-events-none"></div>
<!-- QR Code Container -->
<div class="relative bg-white p-4 rounded-xl pulse-glow mb-8 group z-10 transition-transform hover:scale-[1.02] duration-300">
<!-- Corner Brackets -->
<div class="absolute top-0 left-0 w-8 h-8 border-t-2 border-l-2 border-accent rounded-tl-xl -translate-x-2 -translate-y-2 opacity-50 group-hover:opacity-100 transition-opacity"></div>
<div class="absolute top-0 right-0 w-8 h-8 border-t-2 border-r-2 border-accent rounded-tr-xl translate-x-2 -translate-y-2 opacity-50 group-hover:opacity-100 transition-opacity"></div>
<div class="absolute bottom-0 left-0 w-8 h-8 border-b-2 border-l-2 border-accent rounded-bl-xl -translate-x-2 translate-y-2 opacity-50 group-hover:opacity-100 transition-opacity"></div>
<div class="absolute bottom-0 right-0 w-8 h-8 border-b-2 border-r-2 border-accent rounded-br-xl translate-x-2 translate-y-2 opacity-50 group-hover:opacity-100 transition-opacity"></div>
<img alt="Attendance QR Code" class="w-64 h-64 object-contain rounded-lg shadow-inner" data-alt="A high-contrast, crisp black and white QR code design, isolated on a bright white square background. The design is stark and modern, fitting perfectly as a functional digital element within a sophisticated dark-mode enterprise interface. The lighting is flat and neutral to emphasize the geometric data pattern." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCopmveEzigZjTprZHtrTv92hdVRQPchOwQMt2KOI6DzpJ6ea-uphXTB7uVEtn8pQWwECo-zFcxl62BuKxsUYOxWvg8CHKylSCQdpyQK6E48fntKAiVf9KyJAj2DsY1BcOFS2kkevjJvk2DNXsixKc3fnT8ni1TNWoCKDJJSlbERlqOIR8kUaBYY5ubYq8MmePJU17SI5bnK6coaf99kSg02ySeqzrnUNr-ehjDZHhir94yioacnVbh6r0IwGrmlrwJk2NR2HtOxx8"/>
<!-- Scan Line Animation overlay -->
<div class="absolute top-0 left-0 right-0 h-1 bg-accent/80 shadow-[0_0_10px_#06B6D4] opacity-50" style="animation: scan 3s linear infinite;"></div>
<style>
                                    @keyframes scan {
                                        0% { top: 10px; opacity: 0; }
                                        10% { opacity: 1; }
                                        90% { opacity: 1; }
                                        100% { top: calc(100% - 10px); opacity: 0; }
                                    }
                                </style>
</div>
<!-- Timer -->
<div class="flex items-center gap-4 bg-surface2 px-6 py-3 rounded-full border border-white/5 shadow-inner mb-6 z-10">
<div class="relative w-10 h-10 flex items-center justify-center">
<svg class="transform -rotate-90 w-10 h-10">
<circle class="text-white/10" cx="20" cy="20" fill="transparent" r="18" stroke="currentColor" stroke-width="3"></circle>
<circle class="text-accent timer-ring" cx="20" cy="20" fill="transparent" r="18" stroke="currentColor" stroke-width="3"></circle>
</svg>
<span class="material-symbols-outlined absolute text-[18px] text-accent">timer</span>
</div>
<div class="flex flex-col">
<span class="text-2xl font-headline font-bold text-accent tracking-tight" id="countdown">04:32</span>
<span class="text-[10px] text-slate-400 uppercase tracking-widest">Remaining</span>
</div>
</div>
<div class="flex gap-4 w-full justify-center z-10">
<button class="px-6 py-2.5 rounded-lg border border-white/10 hover:border-white/20 hover:bg-white/5 text-white font-medium text-sm transition-all flex items-center gap-2">
<span class="material-symbols-outlined text-[18px]">refresh</span>
                                    Regenerate QR
                                </button>
<button class="px-6 py-2.5 rounded-lg bg-primary hover:bg-primary/90 text-white font-medium text-sm transition-all shadow-lg shadow-primary/25 flex items-center gap-2">
<span class="material-symbols-outlined text-[18px]">share</span>
                                    Share Screen
                                </button>
</div>
</div>
</div>
</div>
<!-- RIGHT PANEL (45%) -->
<div class="w-[45%] flex flex-col bg-surface1 border border-white/10 rounded-xl overflow-hidden shadow-lg relative">
<!-- Right Panel Header -->
<div class="p-5 border-b border-white/5 flex items-center justify-between bg-surface2/30 shrink-0 z-10">
<div>
<h3 class="font-headline font-semibold text-lg text-white mb-1">Real-time Attendance</h3>
<p class="text-xs text-slate-400">Data Science • Batch 2024</p>
</div>
<div class="flex items-center gap-3 bg-surface2 px-3 py-2 rounded-lg border border-white/5">
<div class="relative w-12 h-12 flex items-center justify-center">
<svg class="transform -rotate-90 w-12 h-12">
<circle class="text-white/10" cx="24" cy="24" fill="transparent" r="20" stroke="currentColor" stroke-width="4"></circle>
<circle class="text-accent" cx="24" cy="24" fill="transparent" r="20" stroke="currentColor" stroke-dasharray="125" stroke-dashoffset="43" stroke-width="4"></circle>
</svg>
<span class="absolute text-xs font-bold text-white">65%</span>
</div>
<div class="flex flex-col">
<span class="text-xl font-headline font-bold text-white leading-none">23 <span class="text-sm text-slate-500 font-medium">/ 35</span></span>
<span class="text-[10px] text-slate-400 uppercase tracking-wider mt-1">Present</span>
</div>
</div>
</div>
<!-- Search & Filter Bar -->
<div class="px-4 py-3 border-b border-white/5 flex gap-2 shrink-0 bg-surface1">
<div class="relative flex-1">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-500 text-[16px]">search</span>
<input class="w-full bg-background border border-white/10 rounded-md pl-9 pr-3 py-1.5 text-xs text-white placeholder-slate-500 focus:border-primary/50 focus:ring-1 focus:ring-primary/50 focus:outline-none transition-all" placeholder="Search student..." type="text"/>
</div>
<button class="px-3 py-1.5 bg-background border border-white/10 rounded-md text-xs text-slate-300 hover:text-white flex items-center gap-1 transition-all">
<span class="material-symbols-outlined text-[14px]">filter_list</span> Filter
                        </button>
</div>
<!-- Scrollable List -->
<div class="flex-1 overflow-y-auto p-2 space-y-1 custom-scrollbar relative">
<!-- Abstract overlay for empty state feeling just in case -->
<!-- List Item 1 -->
<div class="list-item fade-in-up flex items-center justify-between p-3 rounded-lg hover:bg-white/5 transition-colors border border-transparent hover:border-white/5 group">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-sm shadow-md border border-white/10">
                                    AK
                                </div>
<div>
<h4 class="text-sm font-medium text-white group-hover:text-primary transition-colors">Arjun Kapoor</h4>
<div class="flex items-center gap-2 mt-0.5">
<span class="text-xs text-slate-500 font-mono">CX-23001</span>
<span class="w-1 h-1 rounded-full bg-slate-600"></span>
<span class="text-xs text-slate-400">09:02 AM</span>
</div>
</div>
</div>
<div class="flex items-center gap-2">
<span class="px-2.5 py-1 rounded-full bg-green-500/10 border border-green-500/20 text-green-400 text-[10px] font-semibold tracking-wide flex items-center gap-1">
<span class="material-symbols-outlined text-[12px]">check_circle</span> Present
                                </span>
</div>
</div>
<!-- List Item 2 -->
<div class="list-item fade-in-up flex items-center justify-between p-3 rounded-lg hover:bg-white/5 transition-colors border border-transparent hover:border-white/5 group">
<div class="flex items-center gap-3">
<img alt="Priya Sharma" class="w-10 h-10 rounded-full object-cover border border-white/10 shadow-md" data-alt="A small, circular avatar portrait of a young female university student, softly lit, isolated against a dark background to seamlessly integrate into an enterprise software student list UI." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDw-iaNtPI7oMA2tp1xa3CUcbImfQtzMfY4o1jWzQzrA7yVZXMu6CKe3n_qQkSPeHsXY3xfSCWsi2199kXhIhWP60BEbhzq5OlpHFHC0UaVg2I-oTj83ebY706fiqO3OGjB_4DC3X1Y9n0glkLr110MQMkVLpgGtRUD7wsExn4RBzADoJEHR5SnEFVSR2QJcir9Kdn1FwxMxeYxEE6MsJA3HT-0tCzK3YqOLgiUwypTlrGerjZRd24c0WV0cI8gXEkxwHp0GZc6IvM"/>
<div>
<h4 class="text-sm font-medium text-white group-hover:text-primary transition-colors">Priya Sharma</h4>
<div class="flex items-center gap-2 mt-0.5">
<span class="text-xs text-slate-500 font-mono">CX-23004</span>
<span class="w-1 h-1 rounded-full bg-slate-600"></span>
<span class="text-xs text-slate-400">09:04 AM</span>
</div>
</div>
</div>
<div class="flex items-center gap-2">
<span class="px-2.5 py-1 rounded-full bg-green-500/10 border border-green-500/20 text-green-400 text-[10px] font-semibold tracking-wide flex items-center gap-1">
<span class="material-symbols-outlined text-[12px]">check_circle</span> Present
                                </span>
</div>
</div>
<!-- List Item 3 -->
<div class="list-item fade-in-up flex items-center justify-between p-3 rounded-lg hover:bg-white/5 transition-colors border border-transparent hover:border-white/5 group bg-primary/5 border-primary/10 relative overflow-hidden">
<div class="absolute left-0 top-0 bottom-0 w-1 bg-accent rounded-r-full shadow-[0_0_8px_#06B6D4]"></div>
<div class="flex items-center gap-3 pl-2">
<div class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center text-slate-300 font-bold text-sm shadow-md border border-white/10">
                                    RV
                                </div>
<div>
<h4 class="text-sm font-medium text-white group-hover:text-primary transition-colors">Rahul Verma</h4>
<div class="flex items-center gap-2 mt-0.5">
<span class="text-xs text-slate-500 font-mono">CX-23012</span>
<span class="w-1 h-1 rounded-full bg-slate-600"></span>
<span class="text-xs text-accent">Just now</span>
</div>
</div>
</div>
<div class="flex items-center gap-2">
<span class="px-2.5 py-1 rounded-full bg-green-500/10 border border-green-500/20 text-green-400 text-[10px] font-semibold tracking-wide flex items-center gap-1 animate-pulse">
<span class="material-symbols-outlined text-[12px]">check_circle</span> Present
                                </span>
</div>
</div>
<!-- List Item 4 -->
<div class="list-item fade-in-up flex items-center justify-between p-3 rounded-lg hover:bg-white/5 transition-colors border border-transparent hover:border-white/5 group">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-gradient-to-br from-cyan-600 to-blue-700 flex items-center justify-center text-white font-bold text-sm shadow-md border border-white/10">
                                    SM
                                </div>
<div>
<h4 class="text-sm font-medium text-white group-hover:text-primary transition-colors">Sarah Mathews</h4>
<div class="flex items-center gap-2 mt-0.5">
<span class="text-xs text-slate-500 font-mono">CX-23018</span>
<span class="w-1 h-1 rounded-full bg-slate-600"></span>
<span class="text-xs text-slate-400">09:12 AM</span>
</div>
</div>
</div>
<div class="flex items-center gap-2">
<span class="px-2.5 py-1 rounded-full bg-green-500/10 border border-green-500/20 text-green-400 text-[10px] font-semibold tracking-wide flex items-center gap-1">
<span class="material-symbols-outlined text-[12px]">check_circle</span> Present
                                </span>
</div>
</div>
<!-- List Item 5 (Pending/Absent visual) -->
<div class="list-item fade-in-up flex items-center justify-between p-3 rounded-lg hover:bg-white/5 transition-colors border border-transparent hover:border-white/5 group opacity-60 hover:opacity-100">
<div class="flex items-center gap-3">
<img alt="David Chen" class="w-10 h-10 rounded-full object-cover border border-white/10 shadow-md grayscale" data-alt="A small, circular avatar portrait of a male university student looking serious, softly lit, isolated against a dark background to blend smoothly into an enterprise dark UI list component." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDcqI1w6poab6KQZjYgUuOGmC0wzvorPRgBALIkcSFiiCAnqGslV85DaTcyUoYV2IYohKG1Uut4zVDfEg0c9HoNfRaUxsuuUHSo2ct1iU0MJFtRwOOn7EsN7e1PcNO8XWdr2nCM_nDxdXWag2gdT1tqlAVdww2EOYcA8F9XXx0LbfWGjvj1-b_pqESve4b5uzj9rem3-_5Mi7I9SsSX7yCLMnImCi5JRoDI1LHuDrCaeoFGV9T4te4ZKa3LTHKWJUwx_ngykCbYQno"/>
<div>
<h4 class="text-sm font-medium text-slate-300">David Chen</h4>
<div class="flex items-center gap-2 mt-0.5">
<span class="text-xs text-slate-500 font-mono">CX-23022</span>
</div>
</div>
</div>
<div class="flex items-center gap-2">
<span class="px-2.5 py-1 rounded-full bg-slate-500/10 border border-slate-500/20 text-slate-400 text-[10px] font-medium tracking-wide flex items-center gap-1">
<span class="material-symbols-outlined text-[12px]">schedule</span> Pending
                                </span>
</div>
</div>
</div>
<!-- Gradient shadow for scroll indication -->
<div class="absolute bottom-16 left-0 right-0 h-8 bg-gradient-to-t from-surface1 to-transparent pointer-events-none z-10"></div>
<!-- Footer Actions -->
<div class="p-4 border-t border-white/5 bg-surface2/50 shrink-0 flex items-center justify-between z-20">
<button class="text-xs font-medium text-slate-400 hover:text-white transition-colors flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">download</span> Export CSV
                        </button>
<div class="flex gap-3">
<button class="px-4 py-2 rounded-lg border border-white/10 hover:bg-white/5 text-white text-xs font-medium transition-all">
                                Mark All Present
                            </button>
<button class="px-4 py-2 rounded-lg bg-red-500/10 hover:bg-red-500/20 text-red-400 border border-red-500/20 text-xs font-medium transition-all shadow-sm">
                                End Session
                            </button>
</div>
</div>
</div>
</div>
</main>
</div>
<!-- Scrollbar styling -->
<style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }
    </style>
<script>
        // Simple script to animate countdown slightly just for visual effect
        let time = 272; // 4:32 in seconds
        const timerEl = document.getElementById('countdown');
        
        setInterval(() => {
            time--;
            if(time < 0) time = 0;
            const m = Math.floor(time / 60);
            const s = time % 60;
            timerEl.textContent = `0${m}:${s < 10 ? '0' : ''}${s}`;
        }, 1000);
    </script>
</body></html>