<!DOCTYPE html>

<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Creatix ERP - Staff Dashboard</title>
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
                        surface2: "#16213E"
                    },
                    fontFamily: {
                        headline: ["Plus Jakarta Sans", "sans-serif"],
                        body: ["Inter", "sans-serif"]
                    }
                }
            }
        }
    </script>
<style>
        body { background-color: #0F0F1A; color: white; font-family: 'Inter', sans-serif; }
        .glass-card {
            background: rgba(26, 26, 46, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 0.75rem;
            transition: all 0.2s ease;
        }
        .glass-card:hover {
            border-color: rgba(99, 102, 241, 0.3);
            box-shadow: 0 4px 20px rgba(99, 102, 241, 0.1);
        }
        .nav-active {
            background-color: rgba(99, 102, 241, 0.1);
            color: #6366F1;
            border-right: 2px solid #6366F1;
            box-shadow: 0 0 15px rgba(99,102,241,0.3);
        }
        .nav-inactive {
            color: #94a3b8;
        }
        .nav-inactive:hover {
            color: white;
            background-color: rgba(255, 255, 255, 0.05);
        }
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #475569; }
    </style>
</head>
<body class="bg-[#0F0F1A] text-slate-200 min-h-screen flex overflow-hidden font-body selection:bg-primary/30">
<!-- SideNavBar -->
<nav class="h-screen w-[240px] sticky left-0 top-0 bg-[#16213E] border-r border-white/10 shadow-xl flex flex-col py-6 z-50 shrink-0 hidden md:flex">
<div class="px-6 mb-8 flex items-center space-x-3">
<div class="w-8 h-8 rounded bg-primary/20 flex items-center justify-center text-primary">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">widgets</span>
</div>
<div>
<h1 class="text-xl font-headline font-bold text-[#6366F1] leading-tight">Creatix ERP</h1>
<p class="text-[10px] text-slate-400 font-medium uppercase tracking-widest">Enterprise Education</p>
</div>
</div>
<div class="flex-1 overflow-y-auto overflow-x-hidden w-full space-y-1 mt-2">
<!-- Active Tab: Dashboard -->
<a class="nav-active font-headline text-sm font-semibold tracking-wide flex items-center px-6 py-3 transition-all duration-200 ease-in-out w-full" href="{{ route('login') }}">
<span class="material-symbols-outlined mr-4 text-xl">dashboard</span>
                Dashboard
            </a>
<a class="nav-inactive font-headline text-sm font-semibold tracking-wide flex items-center px-6 py-3 transition-all duration-200 ease-in-out w-full" href="#">
<span class="material-symbols-outlined mr-4 text-xl">calendar_today</span>
                My Schedule
            </a>
<a class="nav-inactive font-headline text-sm font-semibold tracking-wide flex items-center px-6 py-3 transition-all duration-200 ease-in-out w-full" href="{{ route('attendance') }}">
<span class="material-symbols-outlined mr-4 text-xl">clock_loader_10</span>
                Attendance
            </a>
<a class="nav-inactive font-headline text-sm font-semibold tracking-wide flex items-center px-6 py-3 transition-all duration-200 ease-in-out w-full" href="#">
<span class="material-symbols-outlined mr-4 text-xl">event_busy</span>
                Leave Requests
            </a>
<a class="nav-inactive font-headline text-sm font-semibold tracking-wide flex items-center px-6 py-3 transition-all duration-200 ease-in-out w-full" href="#">
<span class="material-symbols-outlined mr-4 text-xl">assignment</span>
                My Tasks
            </a>
<a class="nav-inactive font-headline text-sm font-semibold tracking-wide flex items-center px-6 py-3 transition-all duration-200 ease-in-out w-full" href="#">
<span class="material-symbols-outlined mr-4 text-xl">notifications</span>
                Notifications
            </a>
<a class="nav-inactive font-headline text-sm font-semibold tracking-wide flex items-center px-6 py-3 transition-all duration-200 ease-in-out w-full" href="#">
<span class="material-symbols-outlined mr-4 text-xl">person</span>
                Profile
            </a>
</div>
<div class="px-6 mt-auto pt-6 border-t border-white/5">
<div class="flex items-center space-x-3 group cursor-pointer">
<img alt="Staff User Avatar" class="w-10 h-10 rounded-full object-cover border border-white/10 group-hover:border-primary/50 transition-colors" data-alt="Professional corporate headshot of an adult male staff member. The portrait is taken in a modern office environment with soft, high-key lighting. The background is slightly blurred (bokeh) featuring sleek glass walls and plants, indicating a premium workspace. The overall mood is confident and welcoming, suited for an enterprise software user avatar." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBHWN6FkoOFyzag3MUsca5bfzPUfDbhNNviIMCPrkNEKE4sdbPp_MwVcgLrqkDc2dpoQ5QmVexs3w3UJXF7Q3qEyH-XcsHmyRIENOsKnYBN_MvTgHITB-q9SyhgLaxhW9dU4FpGstpsMowUIzvHVEXs-i9Os8Cp1I4DTxB00-1sCokxvIFxD_DC1feXhUM-lHARtBT358djf0EhVJFZCZjztHgDhzJGf9QJ9L51VNChkneMOTNsTHEyFiYdRRHqYrPBxKUz8lJak04"/>
<div class="flex-1 min-w-0">
<p class="text-sm font-semibold text-white truncate">Rahul Verma</p>
<p class="text-xs text-slate-400 truncate">Senior Lecturer</p>
</div>
</div>
</div>
</nav>
<!-- Main Content Area -->
<div class="flex-1 flex flex-col h-screen overflow-hidden">
<!-- TopNavBar -->
<header class="sticky top-0 w-full z-40 bg-[#0F0F1A]/80 backdrop-blur-md border-b border-white/5 flex justify-between items-center px-8 py-4 shrink-0">
<!-- Mobile Menu Button (Hidden on Desktop) -->
<button class="md:hidden text-slate-300 hover:text-white mr-4">
<span class="material-symbols-outlined">menu</span>
</button>
<!-- Search Bar -->
<div class="flex-1 max-w-md relative hidden md:block group">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm group-focus-within:text-primary transition-colors">search</span>
<input class="w-full bg-white/5 border border-white/10 rounded-lg pl-10 pr-4 py-2 text-sm text-white placeholder-slate-400 focus:outline-none focus:border-primary/50 focus:ring-1 focus:ring-primary/50 transition-all font-body" placeholder="Search students, classes, or tasks..." type="text"/>
<div class="absolute right-2 top-1/2 -translate-y-1/2 flex items-center space-x-1">
<kbd class="px-1.5 py-0.5 text-[10px] font-mono bg-white/10 rounded text-slate-400">⌘</kbd>
<kbd class="px-1.5 py-0.5 text-[10px] font-mono bg-white/10 rounded text-slate-400">K</kbd>
</div>
</div>
<!-- Mobile Brand (Visible only on mobile) -->
<div class="md:hidden font-headline font-bold text-lg text-white">
                Creatix
            </div>
<!-- Actions -->
<div class="flex items-center space-x-4">
<span class="px-2.5 py-1 rounded bg-secondary/20 text-secondary border border-secondary/30 text-xs font-semibold tracking-wide uppercase hidden sm:block">Staff</span>
<button class="relative p-2 text-slate-300 hover:text-[#8B5CF6] transition-colors cursor-pointer active:scale-95 rounded-full hover:bg-white/5">
<span class="material-symbols-outlined">notifications</span>
<span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full animate-pulse"></span>
</button>
<button class="p-2 text-slate-300 hover:text-[#8B5CF6] transition-colors cursor-pointer active:scale-95 rounded-full hover:bg-white/5 hidden sm:block">
<span class="material-symbols-outlined">settings</span>
</button>
<div class="w-px h-6 bg-white/10 mx-2 hidden sm:block"></div>
<button class="bg-primary hover:bg-primary/90 text-white font-medium text-sm px-4 py-2 rounded-lg transition-colors shadow-[0_0_15px_rgba(99,102,241,0.2)] flex items-center">
<span class="material-symbols-outlined text-[18px] mr-1.5" style="font-variation-settings: 'FILL' 1;">fingerprint</span>
                    Clock In
                </button>
</div>
</header>
<!-- Main Scrollable Content -->
<main class="flex-1 overflow-y-auto p-4 sm:p-8">
<div class="max-w-7xl mx-auto space-y-8 pb-12">
<!-- Hero Section -->
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
<div>
<p class="text-slate-400 text-sm font-medium mb-1" id="current-date">Tuesday, October 24, 2023</p>
<h2 class="text-3xl font-headline font-bold text-white tracking-tight">Good Morning, Rahul! 👋</h2>
</div>
<div class="flex items-center space-x-2 text-sm">
<span class="flex items-center text-accent bg-accent/10 px-3 py-1.5 rounded-full border border-accent/20">
<span class="w-2 h-2 rounded-full bg-accent animate-pulse mr-2"></span>
                            Online &amp; Ready
                        </span>
</div>
</div>
<!-- Stats Grid (Bento style) -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
<!-- Stat 1 -->
<div class="glass-card p-5 relative overflow-hidden group">
<div class="absolute top-0 right-0 -mr-4 -mt-4 w-24 h-24 bg-primary/10 rounded-full blur-xl group-hover:bg-primary/20 transition-all"></div>
<div class="flex justify-between items-start mb-4 relative z-10">
<p class="text-xs uppercase tracking-wider font-semibold text-slate-400">Today's Classes</p>
<span class="material-symbols-outlined text-primary bg-primary/10 p-1.5 rounded text-[20px]">school</span>
</div>
<div class="flex items-baseline space-x-2 relative z-10">
<h3 class="text-4xl font-headline font-bold text-white">6</h3>
<span class="text-xs text-slate-400 font-medium">Sessions</span>
</div>
<div class="mt-3 relative z-10 h-1 w-full bg-white/5 rounded-full overflow-hidden">
<div class="h-full bg-primary w-1/3 rounded-full"></div>
</div>
<p class="text-xs text-slate-400 mt-2 relative z-10">2 completed, 4 remaining</p>
</div>
<!-- Stat 2 -->
<div class="glass-card p-5 relative overflow-hidden group">
<div class="absolute top-0 right-0 -mr-4 -mt-4 w-24 h-24 bg-amber-500/10 rounded-full blur-xl group-hover:bg-amber-500/20 transition-all"></div>
<div class="flex justify-between items-start mb-4 relative z-10">
<p class="text-xs uppercase tracking-wider font-semibold text-slate-400">Pending Tasks</p>
<span class="material-symbols-outlined text-amber-500 bg-amber-500/10 p-1.5 rounded text-[20px]">assignment_late</span>
</div>
<div class="flex items-baseline space-x-2 relative z-10">
<h3 class="text-4xl font-headline font-bold text-white">3</h3>
<span class="text-xs text-slate-400 font-medium">To Review</span>
</div>
<div class="mt-4 flex space-x-1 relative z-10">
<span class="w-1/3 h-1 bg-red-500/80 rounded-full"></span>
<span class="w-1/3 h-1 bg-amber-500/80 rounded-full"></span>
<span class="w-1/3 h-1 bg-white/10 rounded-full"></span>
</div>
<p class="text-xs text-red-400 mt-2 relative z-10 font-medium flex items-center">
<span class="material-symbols-outlined text-[14px] mr-1">priority_high</span>
                            1 high priority
                        </p>
</div>
<!-- Stat 3 -->
<div class="glass-card p-5 relative overflow-hidden group">
<div class="absolute top-0 right-0 -mr-4 -mt-4 w-24 h-24 bg-emerald-500/10 rounded-full blur-xl group-hover:bg-emerald-500/20 transition-all"></div>
<div class="flex justify-between items-start mb-4 relative z-10">
<p class="text-xs uppercase tracking-wider font-semibold text-slate-400">Leave Balance</p>
<span class="material-symbols-outlined text-emerald-500 bg-emerald-500/10 p-1.5 rounded text-[20px]">beach_access</span>
</div>
<div class="flex items-baseline space-x-2 relative z-10">
<h3 class="text-4xl font-headline font-bold text-white">12</h3>
<span class="text-xs text-slate-400 font-medium">Days</span>
</div>
<div class="mt-4 flex space-x-2 relative z-10">
<span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-white/5 text-slate-300">8 Casual</span>
<span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-white/5 text-slate-300">4 Medical</span>
</div>
</div>
<!-- Stat 4 -->
<div class="glass-card p-5 relative overflow-hidden group">
<div class="absolute top-0 right-0 -mr-4 -mt-4 w-24 h-24 bg-accent/10 rounded-full blur-xl group-hover:bg-accent/20 transition-all"></div>
<div class="flex justify-between items-start mb-4 relative z-10">
<p class="text-xs uppercase tracking-wider font-semibold text-slate-400">Attendance</p>
<span class="material-symbols-outlined text-accent bg-accent/10 p-1.5 rounded text-[20px]">how_to_reg</span>
</div>
<div class="flex items-baseline space-x-2 relative z-10">
<h3 class="text-4xl font-headline font-bold text-white">94<span class="text-2xl text-slate-300">%</span></h3>
</div>
<div class="mt-2 relative z-10">
<p class="text-xs text-emerald-400 font-medium flex items-center">
<span class="material-symbols-outlined text-[14px] mr-1">trending_up</span>
                                +2% from last month
                            </p>
</div>
<!-- Mini chart visualization -->
<div class="mt-3 h-6 flex items-end space-x-1 opacity-70">
<div class="w-full bg-accent/40 h-[60%] rounded-t-sm"></div>
<div class="w-full bg-accent/60 h-[75%] rounded-t-sm"></div>
<div class="w-full bg-accent/50 h-[70%] rounded-t-sm"></div>
<div class="w-full bg-accent/80 h-[90%] rounded-t-sm"></div>
<div class="w-full bg-accent h-[94%] rounded-t-sm shadow-[0_0_8px_rgba(6,182,212,0.5)]"></div>
</div>
</div>
</div>
<!-- Main Layout Grid: Schedule (Left) + Widgets (Right) -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
<!-- Left/Center Column (2 spans): Schedule -->
<div class="lg:col-span-2 glass-card flex flex-col h-full min-h-[400px]">
<div class="p-5 border-b border-white/5 flex justify-between items-center">
<h3 class="text-lg font-headline font-semibold text-white">My Today's Schedule</h3>
<button class="text-xs text-primary hover:text-primary/80 font-medium flex items-center transition-colors">
                                View Full Week
                                <span class="material-symbols-outlined text-[16px] ml-1">arrow_forward</span>
</button>
</div>
<div class="p-0 flex-1 overflow-x-auto">
<div class="absolute left-0 top-0 bottom-0 w-1 bg-accent shadow-[0_0_8px_rgba(6,182,212,0.6)]"></div><table class="w-full text-left border-collapse">
<thead>
<tr class="bg-white/5 text-xs uppercase tracking-wider text-slate-400 font-semibold">
<th class="p-4 font-medium w-32">Time</th>
<th class="p-4 font-medium">Subject / Task</th>
<th class="p-4 font-medium">Room / Location</th>
<th class="p-4 font-medium text-right pr-6">Status</th>
</tr>
</thead>
<tbody class="divide-y divide-white/5 text-sm">
<!-- Row 1: Done -->
<tr class="hover:bg-white/[0.02] transition-colors">
<td class="p-4 font-mono text-slate-300">09:00 - 10:30</td>
<td class="p-4">
<p class="font-semibold text-slate-200">Data Structures &amp; Algorithms</p>
<p class="text-xs text-slate-400 mt-0.5">CS-301 • Section A</p>
</td>
<td class="p-4 text-slate-300">Block B, Room 204</td>
<td class="p-4 text-right pr-6">
<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-500/10 text-emerald-500 border border-emerald-500/20">
                                                Done
                                            </span>
</td>
</tr>
<!-- Row 2: Ongoing -->
<tr class="hover:bg-white/[0.02] transition-colors relative">
<td class="p-4 font-mono text-white font-medium">11:00 - 12:30</td>
<td class="p-4">
<p class="font-semibold text-white">Database Management</p>
<p class="text-xs text-slate-400 mt-0.5">CS-304 • Section B</p>
</td>
<td class="p-4 text-slate-200">Main Lab, Floor 1</td>
<td class="p-4 text-right pr-6">
<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-accent/10 text-accent border border-accent/20">
<span class="w-1.5 h-1.5 rounded-full bg-accent animate-pulse mr-1.5"></span>
                                                Ongoing
                                            </span>
</td>
</tr>
<!-- Row 3: Upcoming -->
<tr class="hover:bg-white/[0.02] transition-colors">
<td class="p-4 font-mono text-slate-400">14:00 - 15:00</td>
<td class="p-4">
<p class="font-semibold text-slate-300">Department Meeting</p>
<p class="text-xs text-slate-500 mt-0.5">Weekly Sync</p>
</td>
<td class="p-4 text-slate-400">Conference Room C</td>
<td class="p-4 text-right pr-6">
<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-primary/10 text-primary border border-primary/20">
                                                Upcoming
                                            </span>
</td>
</tr>
<!-- Row 4: Upcoming -->
<tr class="hover:bg-white/[0.02] transition-colors">
<td class="p-4 font-mono text-slate-400">15:30 - 17:00</td>
<td class="p-4">
<p class="font-semibold text-slate-300">Student Mentoring</p>
<p class="text-xs text-slate-500 mt-0.5">Final Year Projects</p>
</td>
<td class="p-4 text-slate-400">My Office</td>
<td class="p-4 text-right pr-6">
<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-primary/10 text-primary border border-primary/20">
                                                Upcoming
                                            </span>
</td>
</tr>
</tbody>
</table>
</div>
</div>
<!-- Right Column: Widgets -->
<div class="flex flex-col space-y-6">
<!-- Quick Actions Grid -->
<div class="glass-card p-5">
<h3 class="text-sm font-headline font-semibold text-white mb-4 uppercase tracking-wider">Quick Actions</h3>
<div class="grid grid-cols-2 gap-3">
<button class="flex flex-col items-center justify-center p-4 rounded-xl bg-[#1A1A2E]/50 border border-white/5 hover:bg-primary/10 hover:border-primary/30 transition-all group">
<div class="w-10 h-10 rounded-full bg-surface2 flex items-center justify-center mb-2 group-hover:bg-primary group-hover:text-white text-slate-300 transition-colors">
<span class="material-symbols-outlined">how_to_reg</span>
</div>
<span class="text-xs font-medium text-slate-300 group-hover:text-white">Mark Attendance</span>
</button>
<button class="flex flex-col items-center justify-center p-4 rounded-xl bg-[#1A1A2E]/50 border border-white/5 hover:bg-primary/10 hover:border-primary/30 transition-all group">
<div class="w-10 h-10 rounded-full bg-surface2 flex items-center justify-center mb-2 group-hover:bg-primary group-hover:text-white text-slate-300 transition-colors">
<span class="material-symbols-outlined">event_busy</span>
</div>
<span class="text-xs font-medium text-slate-300 group-hover:text-white">Apply Leave</span>
</button>
<button class="flex flex-col items-center justify-center p-4 rounded-xl bg-[#1A1A2E]/50 border border-white/5 hover:bg-primary/10 hover:border-primary/30 transition-all group">
<div class="w-10 h-10 rounded-full bg-surface2 flex items-center justify-center mb-2 group-hover:bg-primary group-hover:text-white text-slate-300 transition-colors">
<span class="material-symbols-outlined">calendar_month</span>
</div>
<span class="text-xs font-medium text-slate-300 group-hover:text-white">View Timetable</span>
</button>
<button class="flex flex-col items-center justify-center p-4 rounded-xl bg-[#1A1A2E]/50 border border-white/5 hover:bg-secondary/10 hover:border-secondary/30 transition-all group">
<div class="w-10 h-10 rounded-full bg-surface2 flex items-center justify-center mb-2 group-hover:bg-secondary group-hover:text-white text-slate-300 transition-colors shadow-[0_0_10px_rgba(139,92,246,0)] group-hover:shadow-[0_0_15px_rgba(139,92,246,0.4)]">
<span class="material-symbols-outlined">cloud_upload</span>
</div>
<span class="text-xs font-medium text-slate-300 group-hover:text-white">Upload Material</span>
</button>
</div>
</div>
<!-- Recent Notifications -->
<div class="glass-card p-5 flex-1">
<div class="flex justify-between items-center mb-4">
<h3 class="text-sm font-headline font-semibold text-white uppercase tracking-wider">Recent Updates</h3>
<button class="text-slate-400 hover:text-white transition-colors">
<span class="material-symbols-outlined text-[18px]">more_horiz</span>
</button>
</div>
<div class="space-y-4">
<!-- Notice 1 -->
<div class="flex items-start space-x-3 group cursor-pointer">
<div class="w-8 h-8 rounded-full bg-blue-500/10 flex items-center justify-center text-blue-400 shrink-0 mt-0.5 group-hover:bg-blue-500/20 transition-colors">
<span class="material-symbols-outlined text-[16px]">campaign</span>
</div>
<div>
<p class="text-sm font-medium text-slate-200 group-hover:text-white transition-colors">Faculty Meeting Rescheduled</p>
<p class="text-xs text-slate-400 mt-0.5 line-clamp-1">Tomorrow's sync moved to 3:00 PM in Main Hall.</p>
<p class="text-[10px] text-slate-500 mt-1 font-medium">10 mins ago</p>
</div>
</div>
<!-- Notice 2 -->
<div class="flex items-start space-x-3 group cursor-pointer">
<div class="w-8 h-8 rounded-full bg-emerald-500/10 flex items-center justify-center text-emerald-400 shrink-0 mt-0.5 group-hover:bg-emerald-500/20 transition-colors">
<span class="material-symbols-outlined text-[16px]">fact_check</span>
</div>
<div>
<p class="text-sm font-medium text-slate-200 group-hover:text-white transition-colors">Leave Approved</p>
<p class="text-xs text-slate-400 mt-0.5 line-clamp-1">Your casual leave request for Oct 26 has been approved.</p>
<p class="text-[10px] text-slate-500 mt-1 font-medium">2 hours ago</p>
</div>
</div>
<!-- Notice 3 -->
<div class="flex items-start space-x-3 group cursor-pointer">
<div class="w-8 h-8 rounded-full bg-secondary/10 flex items-center justify-center text-secondary shrink-0 mt-0.5 group-hover:bg-secondary/20 transition-colors">
<span class="material-symbols-outlined text-[16px]">assignment_add</span>
</div>
<div>
<p class="text-sm font-medium text-slate-200 group-hover:text-white transition-colors">New Assignments Submitted</p>
<p class="text-xs text-slate-400 mt-0.5 line-clamp-1">15 students submitted 'DSA Assignment 2'.</p>
<p class="text-[10px] text-slate-500 mt-1 font-medium">Yesterday</p>
</div>
</div>
</div>
<button class="w-full mt-5 py-2 text-xs font-medium text-slate-400 hover:text-white border border-white/5 hover:bg-white/5 rounded-lg transition-all text-center">
                                View All Notifications
                            </button>
</div>
</div>
</div>
<!-- Bottom Section: Upcoming Deadlines -->
<div class="glass-card p-5">
<h3 class="text-lg font-headline font-semibold text-white mb-4">Upcoming Deadlines &amp; Milestones</h3>
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
<div class="bg-[#1A1A2E]/50 border border-white/5 p-4 rounded-xl hover:border-primary/30 transition-colors group">
<div class="flex justify-between items-start mb-2">
<h4 class="text-sm font-semibold text-slate-200">Mid-Term Grades Submission</h4>
<span class="bg-red-500/10 text-red-400 border border-red-500/20 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider">Due Soon</span>
</div>
<p class="text-xs text-slate-400 mb-4 line-clamp-2">Finalize and upload all mid-term grades for CS-301 and CS-304 to the central portal.</p>
<div class="flex items-center text-xs text-slate-300 font-medium">
<span class="material-symbols-outlined text-[14px] mr-1 text-slate-400">event</span>
                                Oct 26, 2023
                            </div>
</div>
<div class="bg-[#1A1A2E]/50 border border-white/5 p-4 rounded-xl hover:border-primary/30 transition-colors group">
<div class="flex justify-between items-start mb-2">
<h4 class="text-sm font-semibold text-slate-200">Research Proposal Draft</h4>
<span class="bg-amber-500/10 text-amber-400 border border-amber-500/20 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider">Pending</span>
</div>
<p class="text-xs text-slate-400 mb-4 line-clamp-2">Submit draft for the upcoming AI in Education conference paper.</p>
<div class="flex items-center text-xs text-slate-300 font-medium">
<span class="material-symbols-outlined text-[14px] mr-1 text-slate-400">event</span>
                                Oct 30, 2023
                            </div>
</div>
<div class="bg-[#1A1A2E]/50 border border-white/5 p-4 rounded-xl hover:border-primary/30 transition-colors group">
<div class="flex justify-between items-start mb-2">
<h4 class="text-sm font-semibold text-slate-200">Department Review Meeting</h4>
<span class="bg-slate-500/10 text-slate-300 border border-slate-500/20 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider">Scheduled</span>
</div>
<p class="text-xs text-slate-400 mb-4 line-clamp-2">Monthly curriculum review and planning for next semester.</p>
<div class="flex items-center text-xs text-slate-300 font-medium">
<span class="material-symbols-outlined text-[14px] mr-1 text-slate-400">event</span>
                                Nov 02, 2023
                            </div>
</div>
</div>
</div>
</div>
</main>
</div>
<script>
        // Simple script to set today's date dynamically
        document.addEventListener('DOMContentLoaded', () => {
            const dateElement = document.getElementById('current-date');
            if(dateElement) {
                const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
                dateElement.textContent = new Date().toLocaleDateString('en-US', options);
            }
        });
    </script>
</body></html>