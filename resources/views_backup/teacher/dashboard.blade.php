<!DOCTYPE html>
<html class="dark" lang="en">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Creatix ERP – Teacher Dashboard</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet"/>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script id="tailwind-config">
    tailwind.config = {
        darkMode: "class",
        theme: {
            extend: {
                colors: {
                    "primary": "#c0c1ff",
                    "primary-container": "#8083ff",
                    "on-primary": "#1000a9",
                    "on-primary-container": "#0d0096",
                    "secondary": "#4cd7f6",
                    "secondary-container": "#03b5d3",
                    "on-secondary": "#003640",
                    "tertiary": "#ffb783",
                    "tertiary-container": "#d97721",
                    "background": "#12121d",
                    "surface": "#12121d",
                    "surface-dim": "#12121d",
                    "surface-card": "#1E1E2E",
                    "surface-container": "#1f1e2a",
                    "surface-container-low": "#1b1a26",
                    "surface-container-high": "#292935",
                    "surface-container-highest": "#343440",
                    "surface-variant": "#343440",
                    "surface-border": "#313145",
                    "on-surface": "#e3e0f1",
                    "on-surface-variant": "#c7c4d7",
                    "on-background": "#e3e0f1",
                    "outline": "#908fa0",
                    "outline-variant": "#464554",
                    "surface-tint": "#c0c1ff",
                    "surface-bright": "#383845",
                    "inverse-primary": "#494bd6",
                    "error": "#ffb4ab",
                    "error-container": "#93000a",
                    "success-green": "#22C55E",
                    "danger-red": "#EF4444",
                    "warning-amber": "#F59E0B",
                    "text-muted": "#94A3B8",
                },
                fontFamily: {
                    "body": ["Inter", "sans-serif"],
                    "headline": ["Poppins", "sans-serif"],
                },
            }
        }
    }
</script>
<style>
    * { box-sizing: border-box; }
    .material-symbols-outlined { font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 20; }
    .glass-panel { background: rgba(30,30,46,0.75); backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px); border: 1px solid rgba(49,49,69,0.8); }
    .sidebar-link { display:flex; align-items:center; gap:10px; padding:8px 12px; border-radius:8px; color:#c7c4d7; font-size:13px; font-weight:500; font-family:'Inter',sans-serif; transition:all .18s; cursor:pointer; text-decoration:none; }
    .sidebar-link:hover { background:rgba(41,41,53,0.9); color:#c0c1ff; }
    .sidebar-link.active { background:rgba(41,41,53,0.9); color:#c0c1ff; border-right:2px solid #c0c1ff; }
    .sidebar-section { font-size:10px; font-weight:700; letter-spacing:.08em; color:#908fa0; padding:14px 12px 4px; font-family:'Inter',sans-serif; text-transform:uppercase; }
    .badge { display:inline-flex; align-items:center; padding:2px 8px; border-radius:999px; font-size:11px; font-weight:600; }
    .stat-gradient-blue { background: linear-gradient(135deg, rgba(192,193,255,0.12) 0%, rgba(128,131,255,0.06) 100%); }
    .stat-gradient-cyan { background: linear-gradient(135deg, rgba(76,215,246,0.12) 0%, rgba(3,181,211,0.06) 100%); }
    .stat-gradient-amber { background: linear-gradient(135deg, rgba(245,158,11,0.12) 0%, rgba(217,119,33,0.06) 100%); }
    .stat-gradient-green { background: linear-gradient(135deg, rgba(34,197,94,0.12) 0%, rgba(16,185,129,0.06) 100%); }
    .progress-bar { height:6px; border-radius:999px; overflow:hidden; background:rgba(49,49,69,0.8); }
    .progress-fill { height:100%; border-radius:999px; transition:width .6s ease; }
    ::-webkit-scrollbar { width:4px; } ::-webkit-scrollbar-track { background:transparent; } ::-webkit-scrollbar-thumb { background:#464554; border-radius:4px; }
    @media(max-width:767px){
        #sidebar { transform: translateX(-100%); position:fixed; z-index:100; transition:transform .3s; }
        #sidebar.open { transform: translateX(0); }
        #main-content { margin-left:0!important; }
        #mobile-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,.5); z-index:99; }
        #mobile-overlay.open { display:block; }
    }
    .submenu { overflow:hidden; max-height:0; transition:max-height .25s ease; }
    .submenu.open { max-height:200px; }
    .submenu-link { display:flex; align-items:center; gap:8px; padding:6px 12px 6px 36px; border-radius:6px; color:#c7c4d7; font-size:12px; font-weight:500; text-decoration:none; transition:all .18s; }
    .submenu-link:hover { color:#c0c1ff; background:rgba(41,41,53,0.7); }
    .submenu-link.active { color:#4cd7f6; }
    .chevron { transition:transform .25s; }
    .chevron.open { transform: rotate(180deg); }
    .attendance-ring { transform: rotate(-90deg); transform-origin: 50% 50%; }
</style>
</head>
<body class="bg-background text-on-surface font-body antialiased flex h-screen overflow-hidden" style="font-family:'Inter',sans-serif;">

<!-- Mobile Overlay -->
<div id="mobile-overlay" onclick="closeSidebar()"></div>

<!-- SIDEBAR -->
<nav id="sidebar" class="flex flex-col h-screen py-4 bg-surface-card border-r border-surface-border fixed left-0 top-0 w-60 z-50 overflow-y-auto">
    <!-- Logo -->
    <div class="px-5 mb-5 flex items-center gap-3 shrink-0">
        <div class="w-8 h-8 rounded-lg bg-primary/20 border border-primary/30 flex items-center justify-center">
            <span class="material-symbols-outlined text-primary" style="font-size:18px;">school</span>
        </div>
        <div>
            <div class="text-primary font-headline font-bold text-base leading-tight">Creatix ERP</div>
            <div class="text-on-surface-variant text-[10px] tracking-wider">Teacher Portal</div>
        </div>
    </div>

    <!-- Profile -->
    <div class="mx-4 mb-4 p-3 rounded-xl bg-surface-container border border-surface-border flex items-center gap-3">
        <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuC92VH3h7aPBKVpDxTXrAdWiB7RAxXuM30tR80D5N9ji_cEqBs1XIVhgazfmekR1eiyh9I1MlUNkTVT2z1lCZMZ2-3OM9Nba7cByqP9VYDMoAwVCK34tlFFF9ONNnKtmgl3ZsokM5Uamd6d_7DCvIeiwtP4zZsZApGKiiTab9GxPL0OX6tCJeNZDyO5WTBCvtAF34C676Q5SfZ6jMzR6sp60k4UgekLoA8EhvRny48Hvs8jnBH8bfrFbzzwqH1d6WLafsiumBLPDvU" alt="Teacher" class="w-9 h-9 rounded-full object-cover border border-surface-border shrink-0"/>
        <div class="min-w-0">
            <div class="text-on-surface text-xs font-semibold truncate">Dr. Priya Sharma</div>
            <div class="text-on-surface-variant text-[10px] truncate">Senior Faculty – CS</div>
        </div>
    </div>

    <!-- Nav -->
    <div class="flex-1 px-3 flex flex-col gap-0.5 overflow-y-auto">

        <div class="sidebar-section">Main</div>
        <a href="{{ route('teacher.dashboard') }}" class="sidebar-link active">
            <span class="material-symbols-outlined" style="font-size:18px;">dashboard</span> Dashboard
        </a>

        <div class="sidebar-section">Class Management</div>
        <a href="{{ route('teacher.classes.batches') }}" class="sidebar-link">
            <span class="material-symbols-outlined" style="font-size:18px;">groups</span> Batch-wise Classes
        </a>
        <a href="{{ route('teacher.classes.schedule') }}" class="sidebar-link">
            <span class="material-symbols-outlined" style="font-size:18px;">calendar_month</span> Class Schedule
        </a>
        <a href="{{ route('teacher.classes.start') }}" class="sidebar-link">
            <span class="material-symbols-outlined" style="font-size:18px;">play_circle</span> Start Class
        </a>

        <div class="sidebar-section">Attendance</div>
        <div>
            <button onclick="toggleSubmenu('att-student')" class="sidebar-link w-full justify-between">
                <span class="flex items-center gap-2.5">
                    <span class="material-symbols-outlined" style="font-size:18px;">how_to_reg</span> Student Attendance
                </span>
                <span id="chevron-att-student" class="material-symbols-outlined chevron" style="font-size:16px;fill:0;">expand_more</span>
            </button>
            <div id="att-student" class="submenu">
                <a href="{{ route('teacher.attendance.student') }}" class="submenu-link">
                    <span class="material-symbols-outlined" style="font-size:14px;fill:0;">qr_code_2</span> Generate QR Code
                </a>
                <a href="{{ route('teacher.attendance.student-report') }}" class="submenu-link">
                    <span class="material-symbols-outlined" style="font-size:14px;fill:0;">bar_chart</span> Attendance Report
                </a>
            </div>
        </div>
        <div>
            <button onclick="toggleSubmenu('att-teacher')" class="sidebar-link w-full justify-between">
                <span class="flex items-center gap-2.5">
                    <span class="material-symbols-outlined" style="font-size:18px;">badge</span> Teacher Attendance
                </span>
                <span id="chevron-att-teacher" class="material-symbols-outlined chevron" style="font-size:16px;fill:0;">expand_more</span>
            </button>
            <div id="att-teacher" class="submenu">
                <a href="{{ route('teacher.attendance.teacher-checkin') }}" class="submenu-link">
                    <span class="material-symbols-outlined" style="font-size:14px;fill:0;">login</span> QR Check-In
                </a>
                <a href="{{ route('teacher.attendance.teacher-checkout') }}" class="submenu-link">
                    <span class="material-symbols-outlined" style="font-size:14px;fill:0;">logout</span> QR Check-Out
                </a>
            </div>
        </div>

        <div class="sidebar-section">Assignments</div>
        <a href="{{ route('teacher.assignments') }}" class="sidebar-link">
            <span class="material-symbols-outlined" style="font-size:18px;">upload_file</span> Upload Assignments
        </a>
        <a href="{{ route('teacher.assignments.submissions') }}" class="sidebar-link">
            <span class="material-symbols-outlined" style="font-size:18px;">task_alt</span> View Submissions
        </a>

        <div class="sidebar-section">Student Progress</div>
        <a href="{{ route('teacher.progress.marks') }}" class="sidebar-link">
            <span class="material-symbols-outlined" style="font-size:18px;">edit_note</span> Marks Entry
        </a>
        <a href="{{ route('teacher.progress.remarks') }}" class="sidebar-link">
            <span class="material-symbols-outlined" style="font-size:18px;">rate_review</span> Remarks
        </a>
        <a href="{{ route('teacher.progress.tracking') }}" class="sidebar-link">
            <span class="material-symbols-outlined" style="font-size:18px;">insights</span> Progress Tracking
        </a>

        <div class="sidebar-section">Test & Assessment</div>
        <a href="{{ route('teacher.tests.create') }}" class="sidebar-link">
            <span class="material-symbols-outlined" style="font-size:18px;">add_circle</span> Create Tests
        </a>
        <a href="{{ route('teacher.tests.results') }}" class="sidebar-link">
            <span class="material-symbols-outlined" style="font-size:18px;">leaderboard</span> Manage Results
        </a>
    </div>

    <!-- Bottom -->
    <div class="px-3 pt-3 border-t border-surface-border mt-2 flex flex-col gap-0.5 shrink-0">
        <a href="{{ route('teacher.grading') }}" class="sidebar-link">
            <span class="material-symbols-outlined" style="font-size:18px;">grade</span> Grade Book
        </a>
        <a href="{{ route('admin.settings') }}" class="sidebar-link">
            <span class="material-symbols-outlined" style="font-size:18px;">settings</span> Settings
        </a>
        <a href="#" class="sidebar-link">
            <span class="material-symbols-outlined" style="font-size:18px;">help</span> Help Center
        </a>
    </div>
</nav>

<!-- MAIN CONTENT -->
<div id="main-content" class="flex-1 flex flex-col md:ml-60 h-screen overflow-hidden">

    <!-- TOP HEADER -->
    <header class="flex justify-between items-center px-5 md:px-8 h-14 z-40 bg-surface/80 backdrop-blur-xl border-b border-surface-border sticky top-0 shrink-0">
        <div class="flex items-center gap-3">
            <button class="md:hidden p-1.5 rounded-lg hover:bg-surface-container-high transition-colors" onclick="openSidebar()">
                <span class="material-symbols-outlined text-on-surface-variant" style="font-size:20px;">menu</span>
            </button>
            <div class="relative hidden sm:block">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant" style="font-size:16px;">search</span>
                <input class="bg-surface-card border border-surface-border rounded-lg py-1.5 pl-9 pr-4 text-sm text-on-surface placeholder:text-on-surface-variant focus:outline-none focus:border-primary w-56 transition-colors" placeholder="Search..." type="text"/>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <div id="live-time" class="text-on-surface-variant text-xs font-mono hidden md:block mr-2"></div>
            <button class="relative p-1.5 rounded-lg hover:bg-surface-container-high transition-colors">
                <span class="material-symbols-outlined text-on-surface-variant" style="font-size:20px;">notifications</span>
                <span class="absolute top-1 right-1 w-2 h-2 bg-danger-red rounded-full border border-background"></span>
            </button>
            <button class="relative p-1.5 rounded-lg hover:bg-surface-container-high transition-colors">
                <span class="material-symbols-outlined text-on-surface-variant" style="font-size:20px;">chat</span>
            </button>
            <div class="h-5 w-px bg-surface-border mx-1"></div>
            <button class="bg-primary text-on-primary text-xs font-semibold py-1.5 px-3 rounded-lg hover:bg-primary-container transition-colors flex items-center gap-1.5">
                <span class="material-symbols-outlined" style="font-size:14px;">add</span>
                <span class="hidden sm:inline">New Announcement</span>
            </button>
        </div>
    </header>

    <!-- MAIN SCROLLABLE -->
    <main class="flex-1 overflow-y-auto p-4 md:p-8 pb-20 md:pb-8">
        <div class="max-w-7xl mx-auto space-y-6">

            <!-- HERO -->
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                <div>
                    <h1 class="font-headline font-bold text-2xl md:text-3xl text-on-surface leading-tight">Welcome back, Dr. Sharma! 👋</h1>
                    <p class="text-on-surface-variant text-sm mt-0.5" id="today-date">Loading date...</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="badge bg-success-green/15 text-success-green border border-success-green/20">
                        <span class="material-symbols-outlined" style="font-size:12px;">circle</span>&nbsp; Active Session
                    </span>
                    <span class="badge bg-primary/15 text-primary border border-primary/20">AY 2025–26</span>
                </div>
            </div>

            <!-- ─── KPI STAT CARDS ─── -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Card 1: Today's Classes -->
                <div class="glass-panel stat-gradient-blue rounded-xl p-4 hover:border-primary/40 transition-all group cursor-pointer" onclick="scrollToSection('today-classes')">
                    <div class="flex justify-between items-start mb-3">
                        <div class="p-2 rounded-lg bg-primary/15 group-hover:bg-primary/25 transition-colors">
                            <span class="material-symbols-outlined text-primary" style="font-size:20px;">today</span>
                        </div>
                        <span class="badge bg-primary/10 text-primary text-[10px]">+1 vs yest.</span>
                    </div>
                    <div class="text-3xl font-headline font-bold text-on-surface">4</div>
                    <div class="text-on-surface-variant text-xs mt-1 font-medium">Today's Classes</div>
                    <div class="progress-bar mt-3">
                        <div class="progress-fill bg-primary" style="width:75%;"></div>
                    </div>
                    <div class="text-[10px] text-on-surface-variant mt-1">3 of 4 completed</div>
                </div>

                <!-- Card 2: Assigned Batches -->
                <div class="glass-panel stat-gradient-cyan rounded-xl p-4 hover:border-secondary/40 transition-all group cursor-pointer" onclick="scrollToSection('assigned-batches')">
                    <div class="flex justify-between items-start mb-3">
                        <div class="p-2 rounded-lg bg-secondary/15 group-hover:bg-secondary/25 transition-colors">
                            <span class="material-symbols-outlined text-secondary" style="font-size:20px;">groups</span>
                        </div>
                        <span class="badge bg-secondary/10 text-secondary text-[10px]">3 Active</span>
                    </div>
                    <div class="text-3xl font-headline font-bold text-on-surface">5</div>
                    <div class="text-on-surface-variant text-xs mt-1 font-medium">Assigned Batches</div>
                    <div class="progress-bar mt-3">
                        <div class="progress-fill bg-secondary" style="width:60%;"></div>
                    </div>
                    <div class="text-[10px] text-on-surface-variant mt-1">120 total students</div>
                </div>

                <!-- Card 3: Pending Assignments -->
                <div class="glass-panel stat-gradient-amber rounded-xl p-4 hover:border-warning-amber/40 transition-all group cursor-pointer border-l-2 border-l-warning-amber/60" onclick="scrollToSection('pending-assignments')">
                    <div class="flex justify-between items-start mb-3">
                        <div class="p-2 rounded-lg bg-warning-amber/15 group-hover:bg-warning-amber/25 transition-colors">
                            <span class="material-symbols-outlined text-warning-amber" style="font-size:20px;">pending_actions</span>
                        </div>
                        <span class="badge bg-danger-red/10 text-danger-red text-[10px]">Urgent</span>
                    </div>
                    <div class="text-3xl font-headline font-bold text-warning-amber">18</div>
                    <div class="text-on-surface-variant text-xs mt-1 font-medium">Pending Assignments</div>
                    <div class="progress-bar mt-3">
                        <div class="progress-fill bg-warning-amber" style="width:45%;"></div>
                    </div>
                    <div class="text-[10px] text-on-surface-variant mt-1">8 due today</div>
                </div>

                <!-- Card 4: Student Attendance -->
                <div class="glass-panel stat-gradient-green rounded-xl p-4 hover:border-success-green/40 transition-all group cursor-pointer" onclick="scrollToSection('student-attendance-section')">
                    <div class="flex justify-between items-start mb-3">
                        <div class="p-2 rounded-lg bg-success-green/15 group-hover:bg-success-green/25 transition-colors">
                            <span class="material-symbols-outlined text-success-green" style="font-size:20px;">how_to_reg</span>
                        </div>
                        <span class="badge bg-success-green/10 text-success-green text-[10px]">Good</span>
                    </div>
                    <div class="text-3xl font-headline font-bold text-success-green">87<span class="text-base font-medium">%</span></div>
                    <div class="text-on-surface-variant text-xs mt-1 font-medium">Student Attendance</div>
                    <div class="progress-bar mt-3">
                        <div class="progress-fill bg-success-green" style="width:87%;"></div>
                    </div>
                    <div class="text-[10px] text-on-surface-variant mt-1">Avg. across all batches</div>
                </div>
            </div>

            <!-- ─── GRID: TODAY'S CLASSES + ASSIGNED BATCHES ─── -->
            <div class="grid grid-cols-1 xl:grid-cols-5 gap-6">

                <!-- TODAY'S CLASSES (3/5 col) -->
                <div id="today-classes" class="xl:col-span-3 glass-panel rounded-xl overflow-hidden">
                    <div class="flex items-center justify-between px-5 py-3.5 border-b border-surface-border bg-surface-card/60">
                        <h2 class="font-headline font-semibold text-base text-on-surface flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary" style="font-size:18px;">schedule</span>
                            Today's Classes
                        </h2>
                        <a href="{{ route('teacher.classes.schedule') }}" class="text-secondary text-xs font-medium hover:underline flex items-center gap-1">
                            Full Timetable <span class="material-symbols-outlined" style="font-size:14px;fill:0;">arrow_forward</span>
                        </a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-surface-container-low text-on-surface-variant text-xs font-semibold uppercase tracking-wider">
                                    <th class="py-2.5 px-4 font-semibold">Time</th>
                                    <th class="py-2.5 px-4 font-semibold">Batch</th>
                                    <th class="py-2.5 px-4 font-semibold hidden sm:table-cell">Subject</th>
                                    <th class="py-2.5 px-4 font-semibold hidden md:table-cell">Room</th>
                                    <th class="py-2.5 px-4 font-semibold text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm text-on-surface divide-y divide-surface-border">
                                <tr class="hover:bg-surface-container-lowest/50 transition-colors">
                                    <td class="py-3 px-4 font-mono text-xs text-on-surface-variant">09:00–10:30</td>
                                    <td class="py-3 px-4">
                                        <div class="font-semibold text-on-surface text-sm">CS-101 (A)</div>
                                        <div class="text-on-surface-variant text-xs">42 students</div>
                                    </td>
                                    <td class="py-3 px-4 text-on-surface-variant text-xs hidden sm:table-cell">Intro to Programming</td>
                                    <td class="py-3 px-4 text-xs hidden md:table-cell">Lab 3</td>
                                    <td class="py-3 px-4 text-right">
                                        <span class="badge bg-success-green/10 text-success-green border border-success-green/20">
                                            <span class="material-symbols-outlined" style="font-size:11px;">check_circle</span>&nbsp;Done
                                        </span>
                                    </td>
                                </tr>
                                <tr class="hover:bg-surface-container-lowest/50 transition-colors">
                                    <td class="py-3 px-4 font-mono text-xs text-on-surface-variant">11:00–12:30</td>
                                    <td class="py-3 px-4">
                                        <div class="font-semibold text-on-surface text-sm">CS-302 (B)</div>
                                        <div class="text-on-surface-variant text-xs">38 students</div>
                                    </td>
                                    <td class="py-3 px-4 text-on-surface-variant text-xs hidden sm:table-cell">Data Structures</td>
                                    <td class="py-3 px-4 text-xs hidden md:table-cell">Room 402</td>
                                    <td class="py-3 px-4 text-right">
                                        <span class="badge bg-success-green/10 text-success-green border border-success-green/20">
                                            <span class="material-symbols-outlined" style="font-size:11px;">check_circle</span>&nbsp;Done
                                        </span>
                                    </td>
                                </tr>
                                <tr class="hover:bg-surface-container-lowest/50 transition-colors bg-primary/5">
                                    <td class="py-3 px-4 font-mono text-xs text-on-surface-variant">14:00–15:30</td>
                                    <td class="py-3 px-4">
                                        <div class="font-semibold text-primary text-sm">CS-405 (A)</div>
                                        <div class="text-on-surface-variant text-xs">35 students</div>
                                    </td>
                                    <td class="py-3 px-4 text-on-surface-variant text-xs hidden sm:table-cell">Advanced Algorithms</td>
                                    <td class="py-3 px-4 text-xs hidden md:table-cell">Room 405</td>
                                    <td class="py-3 px-4 text-right">
                                        <span class="badge bg-warning-amber/10 text-warning-amber border border-warning-amber/20">
                                            <span class="material-symbols-outlined" style="font-size:11px;">schedule</span>&nbsp;Upcoming
                                        </span>
                                    </td>
                                </tr>
                                <tr class="hover:bg-surface-container-lowest/50 transition-colors">
                                    <td class="py-3 px-4 font-mono text-xs text-on-surface-variant">16:00–17:00</td>
                                    <td class="py-3 px-4">
                                        <div class="font-semibold text-on-surface text-sm">CS-201 (C)</div>
                                        <div class="text-on-surface-variant text-xs">40 students</div>
                                    </td>
                                    <td class="py-3 px-4 text-on-surface-variant text-xs hidden sm:table-cell">OOP Concepts</td>
                                    <td class="py-3 px-4 text-xs hidden md:table-cell">Lab 1</td>
                                    <td class="py-3 px-4 text-right">
                                        <span class="badge bg-surface-container-high text-on-surface-variant text-[10px]">Scheduled</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="px-5 py-3 border-t border-surface-border bg-surface-card/30 flex items-center justify-between">
                        <span class="text-xs text-on-surface-variant">3 of 4 completed today</span>
                        <a href="{{ route('teacher.classes.start') }}" class="bg-primary text-on-primary text-xs font-semibold py-1.5 px-4 rounded-lg hover:bg-primary-container transition-colors flex items-center gap-1.5">
                            <span class="material-symbols-outlined" style="font-size:14px;">play_circle</span> Start Next Class
                        </a>
                    </div>
                </div>

                <!-- ASSIGNED BATCHES (2/5 col) -->
                <div id="assigned-batches" class="xl:col-span-2 glass-panel rounded-xl overflow-hidden flex flex-col">
                    <div class="flex items-center justify-between px-5 py-3.5 border-b border-surface-border bg-surface-card/60">
                        <h2 class="font-headline font-semibold text-base text-on-surface flex items-center gap-2">
                            <span class="material-symbols-outlined text-secondary" style="font-size:18px;">groups</span>
                            Assigned Batches
                        </h2>
                        <a href="{{ route('teacher.classes.batches') }}" class="text-secondary text-xs font-medium hover:underline">View All</a>
                    </div>
                    <div class="flex-1 p-4 flex flex-col gap-3">
                        <!-- Batch Item -->
                        <div class="p-3 rounded-lg bg-surface-container hover:bg-surface-container-high transition-colors cursor-pointer">
                            <div class="flex items-center justify-between mb-2">
                                <div>
                                    <div class="text-sm font-semibold text-on-surface">CS-101 (Batch A)</div>
                                    <div class="text-xs text-on-surface-variant">Intro to Programming</div>
                                </div>
                                <span class="badge bg-success-green/10 text-success-green border border-success-green/20 text-[10px]">Active</span>
                            </div>
                            <div class="flex items-center gap-3 text-xs text-on-surface-variant">
                                <span class="flex items-center gap-1"><span class="material-symbols-outlined" style="font-size:12px;">person</span>42 students</span>
                                <span class="flex items-center gap-1"><span class="material-symbols-outlined" style="font-size:12px;">percent</span>89% attend.</span>
                            </div>
                            <div class="progress-bar mt-2">
                                <div class="progress-fill bg-secondary" style="width:89%;"></div>
                            </div>
                        </div>
                        <div class="p-3 rounded-lg bg-surface-container hover:bg-surface-container-high transition-colors cursor-pointer">
                            <div class="flex items-center justify-between mb-2">
                                <div>
                                    <div class="text-sm font-semibold text-on-surface">CS-302 (Batch B)</div>
                                    <div class="text-xs text-on-surface-variant">Data Structures</div>
                                </div>
                                <span class="badge bg-success-green/10 text-success-green border border-success-green/20 text-[10px]">Active</span>
                            </div>
                            <div class="flex items-center gap-3 text-xs text-on-surface-variant">
                                <span class="flex items-center gap-1"><span class="material-symbols-outlined" style="font-size:12px;">person</span>38 students</span>
                                <span class="flex items-center gap-1"><span class="material-symbols-outlined" style="font-size:12px;">percent</span>82% attend.</span>
                            </div>
                            <div class="progress-bar mt-2">
                                <div class="progress-fill bg-primary" style="width:82%;"></div>
                            </div>
                        </div>
                        <div class="p-3 rounded-lg bg-surface-container hover:bg-surface-container-high transition-colors cursor-pointer">
                            <div class="flex items-center justify-between mb-2">
                                <div>
                                    <div class="text-sm font-semibold text-on-surface">CS-405 (Batch A)</div>
                                    <div class="text-xs text-on-surface-variant">Advanced Algorithms</div>
                                </div>
                                <span class="badge bg-warning-amber/10 text-warning-amber border border-warning-amber/20 text-[10px]">In Progress</span>
                            </div>
                            <div class="flex items-center gap-3 text-xs text-on-surface-variant">
                                <span class="flex items-center gap-1"><span class="material-symbols-outlined" style="font-size:12px;">person</span>35 students</span>
                                <span class="flex items-center gap-1"><span class="material-symbols-outlined" style="font-size:12px;">percent</span>91% attend.</span>
                            </div>
                            <div class="progress-bar mt-2">
                                <div class="progress-fill bg-warning-amber" style="width:91%;"></div>
                            </div>
                        </div>
                        <div class="p-3 rounded-lg bg-surface-container hover:bg-surface-container-high transition-colors cursor-pointer">
                            <div class="flex items-center justify-between mb-2">
                                <div>
                                    <div class="text-sm font-semibold text-on-surface">CS-201 (Batch C)</div>
                                    <div class="text-xs text-on-surface-variant">OOP Concepts</div>
                                </div>
                                <span class="badge bg-success-green/10 text-success-green border border-success-green/20 text-[10px]">Active</span>
                            </div>
                            <div class="flex items-center gap-3 text-xs text-on-surface-variant">
                                <span class="flex items-center gap-1"><span class="material-symbols-outlined" style="font-size:12px;">person</span>40 students</span>
                                <span class="flex items-center gap-1"><span class="material-symbols-outlined" style="font-size:12px;">percent</span>85% attend.</span>
                            </div>
                            <div class="progress-bar mt-2">
                                <div class="progress-fill bg-secondary" style="width:85%;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ─── GRID: STUDENT ATTENDANCE + PENDING ASSIGNMENTS ─── -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                <!-- STUDENT ATTENDANCE ANALYSIS -->
                <div id="student-attendance-section" class="glass-panel rounded-xl overflow-hidden">
                    <div class="flex items-center justify-between px-5 py-3.5 border-b border-surface-border bg-surface-card/60">
                        <h2 class="font-headline font-semibold text-base text-on-surface flex items-center gap-2">
                            <span class="material-symbols-outlined text-success-green" style="font-size:18px;">how_to_reg</span>
                            Student Attendance
                        </h2>
                        <div class="flex items-center gap-2">
                            <button onclick="showAttModal()" class="bg-primary/15 text-primary text-xs font-semibold py-1 px-3 rounded-lg hover:bg-primary/25 transition-colors flex items-center gap-1">
                                <span class="material-symbols-outlined" style="font-size:13px;">qr_code_2</span> Generate QR
                            </button>
                            <a href="{{ route('teacher.attendance.student') }}" class="text-secondary text-xs font-medium hover:underline">Full View</a>
                        </div>
                    </div>
                    <div class="p-5">
                        <div class="flex items-center gap-5 mb-5">
                            <!-- Donut Chart -->
                            <div class="relative shrink-0" style="width:100px;height:100px;">
                                <svg viewBox="0 0 36 36" width="100" height="100">
                                    <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                        fill="none" stroke="rgba(49,49,69,0.8)" stroke-width="4"/>
                                    <path class="attendance-ring" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                        fill="none" stroke="#22C55E" stroke-width="4" stroke-dasharray="87 100" stroke-linecap="round"/>
                                </svg>
                                <div class="absolute inset-0 flex flex-col items-center justify-center">
                                    <span class="text-lg font-headline font-bold text-success-green">87%</span>
                                    <span class="text-[9px] text-on-surface-variant">Overall</span>
                                </div>
                            </div>
                            <!-- Stats -->
                            <div class="flex-1 grid grid-cols-2 gap-3">
                                <div class="p-2.5 rounded-lg bg-surface-container text-center">
                                    <div class="text-xl font-headline font-bold text-success-green">104</div>
                                    <div class="text-[10px] text-on-surface-variant mt-0.5">Present Today</div>
                                </div>
                                <div class="p-2.5 rounded-lg bg-surface-container text-center">
                                    <div class="text-xl font-headline font-bold text-danger-red">16</div>
                                    <div class="text-[10px] text-on-surface-variant mt-0.5">Absent Today</div>
                                </div>
                                <div class="p-2.5 rounded-lg bg-surface-container text-center">
                                    <div class="text-xl font-headline font-bold text-warning-amber">5</div>
                                    <div class="text-[10px] text-on-surface-variant mt-0.5">Late Arrivals</div>
                                </div>
                                <div class="p-2.5 rounded-lg bg-surface-container text-center">
                                    <div class="text-xl font-headline font-bold text-primary">120</div>
                                    <div class="text-[10px] text-on-surface-variant mt-0.5">Total Students</div>
                                </div>
                            </div>
                        </div>
                        <!-- Batch-wise breakdown -->
                        <div class="space-y-2.5">
                            <div class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider mb-2">Batch-wise Attendance</div>
                            <div class="flex items-center gap-3">
                                <span class="text-xs text-on-surface w-28 shrink-0">CS-101 Batch A</span>
                                <div class="progress-bar flex-1"><div class="progress-fill bg-success-green" style="width:89%;"></div></div>
                                <span class="text-xs font-semibold text-success-green w-8 text-right">89%</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-xs text-on-surface w-28 shrink-0">CS-302 Batch B</span>
                                <div class="progress-bar flex-1"><div class="progress-fill bg-warning-amber" style="width:82%;"></div></div>
                                <span class="text-xs font-semibold text-warning-amber w-8 text-right">82%</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-xs text-on-surface w-28 shrink-0">CS-405 Batch A</span>
                                <div class="progress-bar flex-1"><div class="progress-fill bg-success-green" style="width:91%;"></div></div>
                                <span class="text-xs font-semibold text-success-green w-8 text-right">91%</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-xs text-on-surface w-28 shrink-0">CS-201 Batch C</span>
                                <div class="progress-bar flex-1"><div class="progress-fill bg-warning-amber" style="width:85%;"></div></div>
                                <span class="text-xs font-semibold text-warning-amber w-8 text-right">85%</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- PENDING ASSIGNMENTS -->
                <div id="pending-assignments" class="glass-panel rounded-xl overflow-hidden">
                    <div class="flex items-center justify-between px-5 py-3.5 border-b border-surface-border bg-surface-card/60">
                        <h2 class="font-headline font-semibold text-base text-on-surface flex items-center gap-2">
                            <span class="material-symbols-outlined text-warning-amber" style="font-size:18px;">pending_actions</span>
                            Pending Assignments
                            <span class="badge bg-danger-red/15 text-danger-red text-[10px] ml-1">18 Pending</span>
                        </h2>
                        <a href="{{ route('teacher.assignments') }}" class="text-secondary text-xs font-medium hover:underline">Manage All</a>
                    </div>
                    <div class="divide-y divide-surface-border">
                        <div class="flex items-start gap-3 px-5 py-3.5 hover:bg-surface-container-lowest/40 transition-colors">
                            <div class="p-2 rounded-lg bg-danger-red/10 shrink-0 mt-0.5">
                                <span class="material-symbols-outlined text-danger-red" style="font-size:16px;">assignment_late</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="text-sm font-semibold text-on-surface">CS-405 Mid-Term Project</div>
                                <div class="text-xs text-on-surface-variant mt-0.5">Advanced Algorithms · 35 submissions</div>
                                <div class="flex items-center gap-3 mt-1.5">
                                    <span class="badge bg-danger-red/10 text-danger-red text-[10px]">Due: Today</span>
                                    <span class="text-[10px] text-on-surface-variant">12 reviewed · 23 pending</span>
                                </div>
                            </div>
                            <a href="{{ route('teacher.assignments.submissions') }}" class="text-primary text-xs font-medium hover:underline shrink-0">Review</a>
                        </div>
                        <div class="flex items-start gap-3 px-5 py-3.5 hover:bg-surface-container-lowest/40 transition-colors">
                            <div class="p-2 rounded-lg bg-warning-amber/10 shrink-0 mt-0.5">
                                <span class="material-symbols-outlined text-warning-amber" style="font-size:16px;">assignment</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="text-sm font-semibold text-on-surface">CS-101 Quiz 3 Submissions</div>
                                <div class="text-xs text-on-surface-variant mt-0.5">Intro to Programming · 42 submissions</div>
                                <div class="flex items-center gap-3 mt-1.5">
                                    <span class="badge bg-warning-amber/10 text-warning-amber text-[10px]">Due: Tomorrow</span>
                                    <span class="text-[10px] text-on-surface-variant">30 reviewed · 12 pending</span>
                                </div>
                            </div>
                            <a href="{{ route('teacher.assignments.submissions') }}" class="text-primary text-xs font-medium hover:underline shrink-0">Review</a>
                        </div>
                        <div class="flex items-start gap-3 px-5 py-3.5 hover:bg-surface-container-lowest/40 transition-colors">
                            <div class="p-2 rounded-lg bg-primary/10 shrink-0 mt-0.5">
                                <span class="material-symbols-outlined text-primary" style="font-size:16px;">description</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="text-sm font-semibold text-on-surface">CS-302 Lab Report 5</div>
                                <div class="text-xs text-on-surface-variant mt-0.5">Data Structures · 38 submissions</div>
                                <div class="flex items-center gap-3 mt-1.5">
                                    <span class="badge bg-surface-container-high text-on-surface-variant text-[10px]">Due: 3 days</span>
                                    <span class="text-[10px] text-on-surface-variant">15 reviewed · 23 pending</span>
                                </div>
                            </div>
                            <a href="{{ route('teacher.assignments.submissions') }}" class="text-primary text-xs font-medium hover:underline shrink-0">Review</a>
                        </div>
                        <div class="flex items-start gap-3 px-5 py-3.5 hover:bg-surface-container-lowest/40 transition-colors">
                            <div class="p-2 rounded-lg bg-primary/10 shrink-0 mt-0.5">
                                <span class="material-symbols-outlined text-primary" style="font-size:16px;">quiz</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="text-sm font-semibold text-on-surface">CS-201 Assignment 7</div>
                                <div class="text-xs text-on-surface-variant mt-0.5">OOP Concepts · 40 submissions</div>
                                <div class="flex items-center gap-3 mt-1.5">
                                    <span class="badge bg-surface-container-high text-on-surface-variant text-[10px]">Due: 5 days</span>
                                    <span class="text-[10px] text-on-surface-variant">5 reviewed · 35 pending</span>
                                </div>
                            </div>
                            <a href="{{ route('teacher.assignments.submissions') }}" class="text-primary text-xs font-medium hover:underline shrink-0">Review</a>
                        </div>
                    </div>
                    <div class="px-5 py-3 border-t border-surface-border bg-surface-card/30">
                        <a href="{{ route('teacher.assignments') }}" class="w-full flex items-center justify-center gap-2 text-xs text-secondary font-medium hover:underline">
                            View all 18 pending assignments <span class="material-symbols-outlined" style="font-size:14px;fill:0;">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- ─── CLASS MANAGEMENT QUICK ACTIONS ─── -->
            <div class="glass-panel rounded-xl p-5">
                <h2 class="font-headline font-semibold text-base text-on-surface flex items-center gap-2 mb-4">
                    <span class="material-symbols-outlined text-tertiary" style="font-size:18px;">manage_accounts</span>
                    Class Management – Quick Actions
                </h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
                    <a href="{{ route('teacher.classes.batches') }}" class="flex flex-col items-center gap-2 p-4 rounded-xl bg-surface-container hover:bg-surface-container-high border border-surface-border hover:border-primary/40 transition-all group">
                        <div class="p-2.5 rounded-lg bg-secondary/15 group-hover:bg-secondary/25 transition-colors">
                            <span class="material-symbols-outlined text-secondary" style="font-size:22px;">groups</span>
                        </div>
                        <span class="text-xs font-medium text-on-surface-variant group-hover:text-on-surface text-center">Batch-wise Classes</span>
                    </a>
                    <a href="{{ route('teacher.classes.schedule') }}" class="flex flex-col items-center gap-2 p-4 rounded-xl bg-surface-container hover:bg-surface-container-high border border-surface-border hover:border-primary/40 transition-all group">
                        <div class="p-2.5 rounded-lg bg-primary/15 group-hover:bg-primary/25 transition-colors">
                            <span class="material-symbols-outlined text-primary" style="font-size:22px;">calendar_month</span>
                        </div>
                        <span class="text-xs font-medium text-on-surface-variant group-hover:text-on-surface text-center">Class Schedule</span>
                    </a>
                    <a href="{{ route('teacher.classes.start') }}" class="flex flex-col items-center gap-2 p-4 rounded-xl bg-surface-container hover:bg-surface-container-high border border-surface-border hover:border-success-green/40 transition-all group">
                        <div class="p-2.5 rounded-lg bg-success-green/15 group-hover:bg-success-green/25 transition-colors">
                            <span class="material-symbols-outlined text-success-green" style="font-size:22px;">play_circle</span>
                        </div>
                        <span class="text-xs font-medium text-on-surface-variant group-hover:text-on-surface text-center">Start Class</span>
                    </a>
                    <a href="{{ route('teacher.attendance.student') }}" class="flex flex-col items-center gap-2 p-4 rounded-xl bg-surface-container hover:bg-surface-container-high border border-surface-border hover:border-primary/40 transition-all group">
                        <div class="p-2.5 rounded-lg bg-primary/15 group-hover:bg-primary/25 transition-colors">
                            <span class="material-symbols-outlined text-primary" style="font-size:22px;">qr_code_2</span>
                        </div>
                        <span class="text-xs font-medium text-on-surface-variant group-hover:text-on-surface text-center">Generate QR</span>
                    </a>
                    <a href="{{ route('teacher.progress.marks') }}" class="flex flex-col items-center gap-2 p-4 rounded-xl bg-surface-container hover:bg-surface-container-high border border-surface-border hover:border-warning-amber/40 transition-all group">
                        <div class="p-2.5 rounded-lg bg-warning-amber/15 group-hover:bg-warning-amber/25 transition-colors">
                            <span class="material-symbols-outlined text-warning-amber" style="font-size:22px;">edit_note</span>
                        </div>
                        <span class="text-xs font-medium text-on-surface-variant group-hover:text-on-surface text-center">Marks Entry</span>
                    </a>
                    <a href="{{ route('teacher.tests.create') }}" class="flex flex-col items-center gap-2 p-4 rounded-xl bg-surface-container hover:bg-surface-container-high border border-surface-border hover:border-tertiary/40 transition-all group">
                        <div class="p-2.5 rounded-lg bg-tertiary/15 group-hover:bg-tertiary/25 transition-colors">
                            <span class="material-symbols-outlined text-tertiary" style="font-size:22px;">add_circle</span>
                        </div>
                        <span class="text-xs font-medium text-on-surface-variant group-hover:text-on-surface text-center">Create Test</span>
                    </a>
                </div>
            </div>

        </div>
    </main>
</div>

<!-- QR MODAL -->
<div id="qr-modal" class="fixed inset-0 z-[200] flex items-center justify-center p-4" style="display:none!important;">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="hideAttModal()"></div>
    <div class="glass-panel rounded-2xl w-full max-w-sm z-10 p-6 text-center relative">
        <button onclick="hideAttModal()" class="absolute top-3 right-3 p-1.5 rounded-lg hover:bg-surface-container-high transition-colors">
            <span class="material-symbols-outlined text-on-surface-variant" style="font-size:18px;fill:0;">close</span>
        </button>
        <div class="w-10 h-10 rounded-xl bg-primary/15 flex items-center justify-center mx-auto mb-3">
            <span class="material-symbols-outlined text-primary" style="font-size:22px;">qr_code_2</span>
        </div>
        <h3 class="font-headline font-bold text-lg text-on-surface mb-1">Student Attendance QR</h3>
        <p class="text-xs text-on-surface-variant mb-4">QR refreshes every 5 minutes. Students scan to mark attendance.</p>
        <!-- QR Placeholder -->
        <div class="w-48 h-48 mx-auto rounded-xl bg-white flex items-center justify-center mb-4 relative overflow-hidden">
            <svg viewBox="0 0 100 100" width="160" height="160">
                <rect x="10" y="10" width="30" height="30" fill="none" stroke="#1E1E2E" stroke-width="3"/>
                <rect x="15" y="15" width="20" height="20" fill="#1E1E2E"/>
                <rect x="60" y="10" width="30" height="30" fill="none" stroke="#1E1E2E" stroke-width="3"/>
                <rect x="65" y="15" width="20" height="20" fill="#1E1E2E"/>
                <rect x="10" y="60" width="30" height="30" fill="none" stroke="#1E1E2E" stroke-width="3"/>
                <rect x="15" y="65" width="20" height="20" fill="#1E1E2E"/>
                <rect x="50" y="50" width="5" height="5" fill="#1E1E2E"/>
                <rect x="60" y="50" width="5" height="5" fill="#1E1E2E"/>
                <rect x="70" y="50" width="5" height="5" fill="#1E1E2E"/>
                <rect x="80" y="50" width="5" height="5" fill="#1E1E2E"/>
                <rect x="55" y="55" width="5" height="5" fill="#1E1E2E"/>
                <rect x="75" y="55" width="5" height="5" fill="#1E1E2E"/>
                <rect x="50" y="60" width="5" height="5" fill="#1E1E2E"/>
                <rect x="65" y="65" width="5" height="5" fill="#1E1E2E"/>
                <rect x="85" y="65" width="5" height="5" fill="#1E1E2E"/>
                <rect x="50" y="70" width="5" height="5" fill="#1E1E2E"/>
                <rect x="60" y="70" width="5" height="5" fill="#1E1E2E"/>
                <rect x="70" y="70" width="5" height="5" fill="#1E1E2E"/>
                <rect x="80" y="70" width="5" height="5" fill="#1E1E2E"/>
                <rect x="55" y="75" width="5" height="5" fill="#1E1E2E"/>
                <rect x="75" y="80" width="5" height="5" fill="#1E1E2E"/>
                <rect x="85" y="85" width="5" height="5" fill="#1E1E2E"/>
            </svg>
        </div>
        <!-- Countdown -->
        <div class="flex items-center justify-center gap-2 mb-4">
            <span class="material-symbols-outlined text-warning-amber" style="font-size:16px;">timer</span>
            <span class="text-sm font-mono text-on-surface">Valid for: <span id="qr-countdown" class="text-warning-amber font-bold">05:00</span></span>
        </div>
        <div class="flex gap-2">
            <button onclick="resetQRTimer()" class="flex-1 bg-primary text-on-primary text-sm font-semibold py-2.5 rounded-xl hover:bg-primary-container transition-colors flex items-center justify-center gap-2">
                <span class="material-symbols-outlined" style="font-size:16px;">refresh</span> Refresh QR
            </button>
            <a href="{{ route('teacher.attendance.student') }}" class="flex-1 bg-surface-container border border-surface-border text-on-surface text-sm font-medium py-2.5 rounded-xl hover:bg-surface-container-high transition-colors flex items-center justify-center gap-1">
                Full Page
            </a>
        </div>
    </div>
</div>

<script>
    // Live time
    function updateTime() {
        const el = document.getElementById('live-time');
        const now = new Date();
        el.textContent = now.toLocaleTimeString('en-IN', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
    }
    setInterval(updateTime, 1000); updateTime();

    // Today's date
    document.getElementById('today-date').textContent = new Date().toLocaleDateString('en-IN', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });

    // Sidebar
    function openSidebar() {
        document.getElementById('sidebar').classList.add('open');
        document.getElementById('mobile-overlay').classList.add('open');
    }
    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('mobile-overlay').classList.remove('open');
    }

    // Submenu
    function toggleSubmenu(id) {
        const menu = document.getElementById(id);
        const chevron = document.getElementById('chevron-' + id);
        menu.classList.toggle('open');
        chevron.classList.toggle('open');
    }

    // Scroll to section
    function scrollToSection(id) {
        document.getElementById(id)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    // QR Modal
    let qrTimerInterval = null;
    function showAttModal() {
        const modal = document.getElementById('qr-modal');
        modal.style.setProperty('display', 'flex', 'important');
        resetQRTimer();
    }
    function hideAttModal() {
        const modal = document.getElementById('qr-modal');
        modal.style.setProperty('display', 'none', 'important');
        if (qrTimerInterval) clearInterval(qrTimerInterval);
    }
    function resetQRTimer() {
        if (qrTimerInterval) clearInterval(qrTimerInterval);
        let seconds = 300;
        function tick() {
            const m = Math.floor(seconds / 60).toString().padStart(2, '0');
            const s = (seconds % 60).toString().padStart(2, '0');
            document.getElementById('qr-countdown').textContent = m + ':' + s;
            if (seconds <= 0) { clearInterval(qrTimerInterval); document.getElementById('qr-countdown').textContent = 'Expired'; }
            seconds--;
        }
        tick();
        qrTimerInterval = setInterval(tick, 1000);
    }
</script>
</body>
</html>