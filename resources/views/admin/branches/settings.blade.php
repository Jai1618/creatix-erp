<!DOCTYPE html>

<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Creatix ERP - Settings</title>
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
                        primary: {
                            DEFAULT: '#6366F1', // Indigo
                            container: 'rgba(99, 102, 241, 0.1)',
                        },
                        secondary: {
                            DEFAULT: '#8B5CF6', // Violet
                        },
                        accent: {
                            DEFAULT: '#06B6D4', // Cyan
                        },
                        surface: {
                            1: '#1A1A2E',
                            2: '#16213E',
                        },
                        background: '#0F0F1A',
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    fontFamily: {
                        headline: ["Plus Jakarta Sans"],
                        display: ["Plus Jakarta Sans"],
                        body: ["Inter"],
                        label: ["Inter"]
                    },
                },
            },
        }
    </script>
<style>
        body {
            background-color: theme('colors.background');
            color: white;
            font-family: theme('fontFamily.body');
        }
        
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .glass-panel {
            background: rgba(26, 26, 46, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        
        .input-field {
            background-color: theme('colors.surface.2');
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
        }
        
        .input-field:focus {
            border-color: theme('colors.primary.DEFAULT');
            outline: none;
            box-shadow: 0 0 0 1px theme('colors.primary.DEFAULT');
        }
    </style>
</head>
<body class="antialiased min-h-screen flex">
<!-- SideNavBar -->
<nav class="bg-[#16213E] h-screen w-[240px] fixed left-0 top-0 border-r border-white/10 shadow-2xl flex flex-col py-6 z-50">
<div class="px-6 mb-8 flex items-center gap-3">
<div class="w-8 h-8 rounded-lg bg-primary flex items-center justify-center text-white font-bold">C</div>
<div>
<div class="text-xl font-headline font-bold text-white tracking-tight">Creatix ERP</div>
<div class="text-[10px] text-slate-400 uppercase tracking-widest font-semibold">Enterprise Suite</div>
</div>
</div>
<div class="flex-1 overflow-y-auto px-4 space-y-1 scrollbar-hide">
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 ease-in-out hover:brightness-110 active:scale-95 group font-display text-sm font-semibold tracking-wide" href="{{ route('login') }}">
<span class="material-symbols-outlined text-lg group-hover:text-primary transition-colors">dashboard</span>
                Dashboard
            </a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 ease-in-out hover:brightness-110 active:scale-95 group font-display text-sm font-semibold tracking-wide" href="{{ route('admin.students') }}">
<span class="material-symbols-outlined text-lg group-hover:text-primary transition-colors">school</span>
                Students
            </a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 ease-in-out hover:brightness-110 active:scale-95 group font-display text-sm font-semibold tracking-wide" href="{{ route('admin.teachers') }}">
<span class="material-symbols-outlined text-lg group-hover:text-primary transition-colors">person_4</span>
                Teachers
            </a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 ease-in-out hover:brightness-110 active:scale-95 group font-display text-sm font-semibold tracking-wide" href="{{ route('crm') }}">
<span class="material-symbols-outlined text-lg group-hover:text-primary transition-colors">leaderboard</span>
                Sales CRM
            </a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 ease-in-out hover:brightness-110 active:scale-95 group font-display text-sm font-semibold tracking-wide" href="{{ route('admin.courses') }}">
<span class="material-symbols-outlined text-lg group-hover:text-primary transition-colors">menu_book</span>
                Courses
            </a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 ease-in-out hover:brightness-110 active:scale-95 group font-display text-sm font-semibold tracking-wide" href="{{ route('attendance') }}">
<span class="material-symbols-outlined text-lg group-hover:text-primary transition-colors">calendar_today</span>
                Attendance
            </a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 ease-in-out hover:brightness-110 active:scale-95 group font-display text-sm font-semibold tracking-wide" href="{{ route('admin.fees') }}">
<span class="material-symbols-outlined text-lg group-hover:text-primary transition-colors">payments</span>
                Fees
            </a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 ease-in-out hover:brightness-110 active:scale-95 group font-display text-sm font-semibold tracking-wide" href="{{ route('teacher.assignments') }}">
<span class="material-symbols-outlined text-lg group-hover:text-primary transition-colors">assignment</span>
                Assignments
            </a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 ease-in-out hover:brightness-110 active:scale-95 group font-display text-sm font-semibold tracking-wide" href="{{ route('ai.assistant') }}">
<span class="material-symbols-outlined text-lg group-hover:text-secondary transition-colors" style="font-variation-settings: 'FILL' 1;">smart_toy</span>
                AI Assistant
            </a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 ease-in-out hover:brightness-110 active:scale-95 group font-display text-sm font-semibold tracking-wide" href="{{ route('admin.reports') }}">
<span class="material-symbols-outlined text-lg group-hover:text-primary transition-colors">analytics</span>
                Reports
            </a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-[#6366F1]/10 text-[#6366F1] border-r-4 border-[#6366F1] shadow-[0_0_15px_rgba(99,102,241,0.3)] transition-all duration-200 ease-in-out hover:brightness-110 active:scale-95 group font-display text-sm font-semibold tracking-wide" href="{{ route('admin.settings') }}">
<span class="material-symbols-outlined text-lg" style="font-variation-settings: 'FILL' 1;">settings</span>
                Settings
            </a>
</div>
<div class="px-4 mt-auto pt-4 border-t border-white/10">
<div class="flex items-center gap-3 px-3 py-2">
<img class="w-8 h-8 rounded-full object-cover" data-alt="A small, professional headshot of an administrator in a dark, moody enterprise software UI environment. High quality, well-lit portrait." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAHz0lMgFkYCSU63lGqohXN_5tKagcPFUok2Jlu8Di7oGKGp1U8-2VqL4DCmFdo-xrxEHbieWBPUTKsjda4N9BEY_hsc1pV38_ENKlAJ6T7xW37Z8qicD9rhYcgU5ZymyWIx9u65czyCAG_grolU6JTk_L7ymLb-aTyuzYXkyhq-o9sB8OUHQGi-ytpTcW_Xo_okTKNxtk90D8tcIUrf5VIi5ZBlYmZGzc7JiSUvLIUD_VRATc9BI8mE3XFxy7PwgNhZgDf_8XXM_Q"/>
<div class="flex-1 min-w-0">
<p class="text-sm font-medium text-white truncate">Admin User</p>
<p class="text-xs text-slate-400 truncate">admin@creatix.edu</p>
</div>
</div>
</div>
</nav>
<!-- Main Content Wrapper -->
<div class="ml-[240px] flex-1 flex flex-col min-h-screen">
<!-- TopNavBar -->
<header class="bg-[#0F0F1A]/80 backdrop-blur-md fixed top-0 right-0 w-[calc(100%-240px)] h-16 border-b border-white/10 flex items-center justify-between px-8 z-40">
<div class="flex items-center gap-4">
<h1 class="font-headline text-lg font-bold text-white">Settings &amp; Configuration</h1>
<span class="material-symbols-outlined text-slate-500 text-sm">chevron_right</span>
<span class="text-[#6366F1] font-body text-sm font-bold">Branch Management</span>
</div>
<div class="flex items-center gap-4">
<div class="relative hidden md:block">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm">search</span>
<input class="bg-surface-2/50 border border-white/10 rounded-lg pl-9 pr-4 py-1.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-primary/50 focus:ring-1 focus:ring-primary/50 w-64 transition-all" placeholder="Search settings..." type="text"/>
</div>
<div class="flex items-center gap-2 border-l border-white/10 pl-4">
<button class="p-2 text-slate-400 hover:text-white hover:bg-white/5 rounded-lg transition-colors duration-150">
<span class="material-symbols-outlined text-xl">notifications</span>
</button>
<button class="p-2 text-slate-400 hover:text-white hover:bg-white/5 rounded-lg transition-colors duration-150">
<span class="material-symbols-outlined text-xl">help</span>
</button>
<button class="p-2 text-slate-400 hover:text-white hover:bg-white/5 rounded-lg transition-colors duration-150">
<span class="material-symbols-outlined text-xl">dark_mode</span>
</button>
</div>
<button class="ml-2 bg-primary hover:bg-primary/90 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-lg shadow-primary/20 flex items-center gap-2">
<span class="material-symbols-outlined text-sm">save</span>
                    Save Changes
                </button>
</div>
</header>
<!-- Page Content -->
<main class="flex-1 pt-24 px-8 pb-12 overflow-y-auto">
<div class="max-w-5xl mx-auto space-y-6">
<!-- Header -->
<div class="flex justify-between items-end mb-8">
<div>
<h2 class="font-headline text-2xl font-bold text-white mb-2">Edit Branch Details</h2>
<p class="text-slate-400 text-sm">Manage configuration, working hours, and operational details for the North Campus branch.</p>
</div>
<div class="flex items-center gap-2 bg-surface-2 px-3 py-1.5 rounded-full border border-white/10">
<div class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></div>
<span class="text-xs font-medium text-slate-300">Active Branch</span>
</div>
</div>
<!-- Bento Grid Layout -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
<!-- Left Column: Core Info -->
<div class="lg:col-span-2 space-y-6">
<!-- General Info Card -->
<div class="glass-panel rounded-xl p-6">
<div class="flex items-center gap-3 mb-6 border-b border-white/10 pb-4">
<div class="w-8 h-8 rounded-lg bg-primary/20 flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-lg">domain</span>
</div>
<h3 class="font-headline text-lg font-semibold">General Information</h3>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
<div class="space-y-1.5">
<label class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Branch Name</label>
<input class="w-full input-field rounded-lg px-3 py-2 text-sm" type="text" value="North Campus Main"/>
</div>
<div class="space-y-1.5">
<label class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Branch Code</label>
<input class="w-full bg-surface-2/50 border border-white/5 rounded-lg px-3 py-2 text-sm text-slate-500 cursor-not-allowed" disabled="" type="text" value="BR-NC-01"/>
</div>
<div class="space-y-1.5 md:col-span-2">
<label class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Address</label>
<textarea class="w-full input-field rounded-lg px-3 py-2 text-sm resize-none" rows="2">124 Tech Park Avenue, Innovation District, Sector 4, Silicon Valley</textarea>
</div>
<div class="space-y-1.5">
<label class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Contact Email</label>
<input class="w-full input-field rounded-lg px-3 py-2 text-sm" type="email" value="admin.north@creatix.edu"/>
</div>
<div class="space-y-1.5">
<label class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Phone Number</label>
<input class="w-full input-field rounded-lg px-3 py-2 text-sm" type="tel" value="+1 (555) 123-4567"/>
</div>
</div>
</div>
<!-- Working Hours Card -->
<div class="glass-panel rounded-xl p-6">
<div class="flex items-center justify-between mb-6 border-b border-white/10 pb-4">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded-lg bg-accent/20 flex items-center justify-center text-accent">
<span class="material-symbols-outlined text-lg">schedule</span>
</div>
<h3 class="font-headline text-lg font-semibold">Working Hours Configuration</h3>
</div>
<button class="text-xs text-primary hover:text-primary/80 font-medium">Apply to all days</button>
</div>
<div class="space-y-3">
<!-- Day Row -->
<div class="flex items-center justify-between p-3 rounded-lg bg-surface-2/50 border border-white/5 hover:border-white/10 transition-colors">
<div class="flex items-center gap-4 w-32">
<label class="relative inline-flex items-center cursor-pointer">
<input checked="" class="sr-only peer" type="checkbox"/>
<div class="w-9 h-5 bg-slate-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-primary"></div>
</label>
<span class="text-sm font-medium">Monday</span>
</div>
<div class="flex items-center gap-3 flex-1 justify-end">
<input class="input-field rounded-md px-2 py-1 text-sm w-28" type="time" value="08:00"/>
<span class="text-slate-500 text-sm">to</span>
<input class="input-field rounded-md px-2 py-1 text-sm w-28" type="time" value="17:00"/>
</div>
</div>
<!-- Day Row -->
<div class="flex items-center justify-between p-3 rounded-lg bg-surface-2/50 border border-white/5 hover:border-white/10 transition-colors">
<div class="flex items-center gap-4 w-32">
<label class="relative inline-flex items-center cursor-pointer">
<input checked="" class="sr-only peer" type="checkbox"/>
<div class="w-9 h-5 bg-slate-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-primary"></div>
</label>
<span class="text-sm font-medium">Tuesday</span>
</div>
<div class="flex items-center gap-3 flex-1 justify-end">
<input class="input-field rounded-md px-2 py-1 text-sm w-28" type="time" value="08:00"/>
<span class="text-slate-500 text-sm">to</span>
<input class="input-field rounded-md px-2 py-1 text-sm w-28" type="time" value="17:00"/>
</div>
</div>
<!-- Day Row (Weekend) -->
<div class="flex items-center justify-between p-3 rounded-lg bg-surface-2/30 border border-white/5 opacity-60">
<div class="flex items-center gap-4 w-32">
<label class="relative inline-flex items-center cursor-pointer">
<input class="sr-only peer" type="checkbox"/>
<div class="w-9 h-5 bg-slate-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-primary"></div>
</label>
<span class="text-sm font-medium">Saturday</span>
</div>
<div class="flex items-center gap-3 flex-1 justify-end pointer-events-none">
<span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Closed</span>
</div>
</div>
</div>
</div>
</div>
<!-- Right Column: Meta & Widgets -->
<div class="space-y-6">
<!-- Management Assignment -->
<div class="glass-panel rounded-xl p-6 border-t-4 border-t-secondary relative overflow-hidden">
<!-- Subtle AI decorative element -->
<div class="absolute -right-10 -top-10 w-32 h-32 bg-secondary/20 rounded-full blur-3xl"></div>
<h3 class="font-headline text-lg font-semibold mb-4 relative z-10 flex items-center gap-2">
<span class="material-symbols-outlined text-secondary">manage_accounts</span>
                                Branch Management
                            </h3>
<div class="space-y-4 relative z-10">
<div class="space-y-1.5">
<label class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Assigned Manager</label>
<div class="relative">
<select class="w-full input-field rounded-lg pl-10 pr-4 py-2.5 text-sm appearance-none">
<option>Select Manager</option>
<option selected="">Rajesh Kumar</option>
<option>Sarah Jenkins</option>
<option>Michael Chen</option>
</select>
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm">person</span>
<span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none">expand_more</span>
</div>
</div>
<!-- Manager preview mini-card -->
<div class="flex items-center gap-3 p-3 bg-surface-2 rounded-lg border border-white/5">
<img class="w-10 h-10 rounded-full object-cover" data-alt="A small profile picture of a professional Indian male manager in a dark mode UI. High quality, clear face." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBW2tkyyTNhatdmLWMRDtq0C6UDSM_MHz77_auq_OhzGe1BEoEWqJ6pJpSgN2iB0Iyg8Z4tY2-1Ty_ZOZtmNEV9d6FAv2dSO6Yibz2J5zXDhnV0LBXl8MviDyeXhR30ZZVVdIurc794bq0uLDgaaUdtHJ82eCx6kmBOgBLV74979BzTy6P5AyCNL8iqzvyRVaS8gIeM7QvBtmpEOSQ2ZoGgMkAHmzz_xkAvi0-Kau0eyydCcEGQwHdKExpkq0L8DpBPblgdwrVoeA8"/>
<div>
<p class="text-sm font-medium text-white">Rajesh Kumar</p>
<p class="text-xs text-slate-400">Senior Branch Director</p>
</div>
<button class="ml-auto text-xs text-secondary hover:text-white transition-colors">View Profile</button>
</div>
</div>
</div>
<!-- Holiday Calendar Widget -->
<div class="glass-panel rounded-xl p-6">
<div class="flex items-center justify-between mb-4">
<h3 class="font-headline text-md font-semibold flex items-center gap-2">
<span class="material-symbols-outlined text-accent text-sm">event</span>
                                    Upcoming Holidays
                                </h3>
<button class="text-slate-400 hover:text-white transition-colors">
<span class="material-symbols-outlined text-sm">edit</span>
</button>
</div>
<div class="space-y-2">
<div class="flex justify-between items-center p-2 rounded bg-surface-2/50 border-l-2 border-primary">
<div>
<p class="text-sm font-medium text-white">National Science Day</p>
<p class="text-xs text-slate-400">Feb 28, 2024</p>
</div>
<span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-primary/20 text-primary uppercase tracking-wider">Campus Closed</span>
</div>
<div class="flex justify-between items-center p-2 rounded bg-surface-2/50 border-l-2 border-slate-600">
<div>
<p class="text-sm font-medium text-white">Spring Break Starts</p>
<p class="text-xs text-slate-400">Mar 15, 2024</p>
</div>
<span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-700 text-slate-300 uppercase tracking-wider">Partial Ops</span>
</div>
</div>
<button class="w-full mt-4 py-2 border border-white/10 rounded-lg text-sm font-medium text-slate-300 hover:bg-white/5 transition-colors flex items-center justify-center gap-2">
<span class="material-symbols-outlined text-sm">calendar_month</span>
                                Open Full Calendar
                            </button>
</div>
</div>
</div>
<!-- Action Footer -->
<div class="flex justify-end gap-3 mt-8 pt-6 border-t border-white/10">
<button class="px-6 py-2 rounded-lg text-sm font-medium text-slate-300 hover:text-white hover:bg-white/5 transition-colors border border-transparent hover:border-white/10">
                        Cancel
                    </button>
<button class="bg-primary hover:bg-primary/90 text-white px-8 py-2 rounded-lg text-sm font-medium transition-colors shadow-lg shadow-primary/20">
                        Save Configuration
                    </button>
</div>
</div>
</main>
</div>
</body></html>