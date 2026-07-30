<!DOCTYPE html>

<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Creatix ERP - Assignments</title>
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
        color: #F8FAFC;
        font-family: 'Inter', sans-serif;
      }
      .glass-card {
        background: rgba(26, 26, 46, 0.7);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.08);
      }
    </style>
</head>
<body class="flex h-screen overflow-hidden">
<!-- SideNavBar -->
<nav id="sidebar" class="flex flex-col h-screen py-4 bg-[#1E1E2E] border-r border-white/10 fixed left-0 top-0 w-60 z-50 overflow-y-auto shadow-xl" style="font-family:'Inter',sans-serif;">
    <div class="px-5 mb-4 flex items-center gap-3 shrink-0">
        <div class="w-8 h-8 rounded-lg bg-[#c0c1ff]/20 border border-[#c0c1ff]/30 flex items-center justify-center">
            <span class="material-symbols-outlined text-[#c0c1ff]" style="font-size:18px;">school</span>
        </div>
        <div>
            <div class="text-[#c0c1ff] font-bold text-base leading-tight">Creatix ERP</div>
            <div class="text-slate-500 text-[10px] tracking-wider">Teacher Portal</div>
        </div>
    </div>
    <div class="mx-4 mb-4 p-3 rounded-xl bg-white/5 border border-white/10 flex items-center gap-2">
        <div class="w-8 h-8 rounded-full bg-[#c0c1ff]/20 flex items-center justify-center text-xs font-bold text-[#c0c1ff] shrink-0">PS</div>
        <div class="min-w-0"><div class="text-white text-xs font-semibold truncate">Dr. Priya Sharma</div><div class="text-slate-400 text-[10px] truncate">Senior Faculty – CS</div></div>
    </div>
    <div class="flex-1 px-3 overflow-y-auto flex flex-col gap-0.5">
        <div style="font-size:10px;font-weight:700;letter-spacing:.08em;color:#64748b;padding:12px 12px 4px;text-transform:uppercase;">Main</div>
        <a href="{{ route('teacher.dashboard') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all text-sm font-medium"><span class="material-symbols-outlined" style="font-size:17px;">dashboard</span> Dashboard</a>
        <div style="font-size:10px;font-weight:700;letter-spacing:.08em;color:#64748b;padding:12px 12px 4px;text-transform:uppercase;">Class Management</div>
        <a href="{{ route('teacher.classes.batches') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all text-sm font-medium"><span class="material-symbols-outlined" style="font-size:17px;">groups</span> Batch-wise Classes</a>
        <a href="{{ route('teacher.classes.schedule') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all text-sm font-medium"><span class="material-symbols-outlined" style="font-size:17px;">calendar_month</span> Class Schedule</a>
        <a href="{{ route('teacher.classes.start') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all text-sm font-medium"><span class="material-symbols-outlined" style="font-size:17px;">play_circle</span> Start Class</a>
        <div style="font-size:10px;font-weight:700;letter-spacing:.08em;color:#64748b;padding:12px 12px 4px;text-transform:uppercase;">Attendance</div>
        <a href="{{ route('teacher.attendance.student') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all text-sm font-medium"><span class="material-symbols-outlined" style="font-size:17px;">how_to_reg</span> Student Attendance</a>
        <a href="{{ route('teacher.attendance.teacher-checkin') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all text-sm font-medium"><span class="material-symbols-outlined" style="font-size:17px;">badge</span> Teacher Attendance</a>
        <div style="font-size:10px;font-weight:700;letter-spacing:.08em;color:#64748b;padding:12px 12px 4px;text-transform:uppercase;">Assignments</div>
        <a href="{{ route('teacher.assignments') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg bg-[#6366F1]/10 text-[#c0c1ff] border-r-2 border-[#c0c1ff] transition-all text-sm font-semibold"><span class="material-symbols-outlined" style="font-size:17px;">upload_file</span> Upload Assignments</a>
        <a href="{{ route('teacher.assignments.submissions') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all text-sm font-medium"><span class="material-symbols-outlined" style="font-size:17px;">task_alt</span> View Submissions</a>
        <div style="font-size:10px;font-weight:700;letter-spacing:.08em;color:#64748b;padding:12px 12px 4px;text-transform:uppercase;">Student Progress</div>
        <a href="{{ route('teacher.progress.marks') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all text-sm font-medium"><span class="material-symbols-outlined" style="font-size:17px;">edit_note</span> Marks Entry</a>
        <a href="{{ route('teacher.progress.remarks') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all text-sm font-medium"><span class="material-symbols-outlined" style="font-size:17px;">rate_review</span> Remarks</a>
        <a href="{{ route('teacher.progress.tracking') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all text-sm font-medium"><span class="material-symbols-outlined" style="font-size:17px;">insights</span> Progress Tracking</a>
        <div style="font-size:10px;font-weight:700;letter-spacing:.08em;color:#64748b;padding:12px 12px 4px;text-transform:uppercase;">Test & Assessment</div>
        <a href="{{ route('teacher.tests.create') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all text-sm font-medium"><span class="material-symbols-outlined" style="font-size:17px;">add_circle</span> Create Tests</a>
        <a href="{{ route('teacher.tests.results') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all text-sm font-medium"><span class="material-symbols-outlined" style="font-size:17px;">leaderboard</span> Manage Results</a>
    </div>
    <div class="px-3 pt-3 border-t border-white/10 mt-2 flex flex-col gap-0.5 shrink-0">
        <a href="{{ route('teacher.grading') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all text-sm font-medium"><span class="material-symbols-outlined" style="font-size:17px;">grade</span> Grade Book</a>
        <a href="{{ route('admin.settings') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all text-sm font-medium"><span class="material-symbols-outlined" style="font-size:17px;">settings</span> Settings</a>
    </div>
</nav>
<div class="px-6 mb-8 flex items-center gap-3">
<div class="w-8 h-8 rounded bg-primary/20 flex items-center justify-center border border-primary/30">
<span class="material-symbols-outlined text-primary font-bold">school</span>
</div>
<!-- Main Content -->

<main class="flex-1 flex flex-col h-full overflow-hidden relative">
<!-- TopNavBar -->
<header class="flex justify-between items-center h-16 px-8 sticky top-0 w-full z-40 bg-[#0F0F1A]/80 backdrop-blur-md border-b border-white/10 shadow-sm font-body text-sm">
<div class="flex items-center gap-4">
<div class="md:hidden flex items-center gap-2">
<div class="w-8 h-8 rounded bg-primary/20 flex items-center justify-center border border-primary/30">
<span class="material-symbols-outlined text-primary font-bold text-sm">school</span>
</div>
</div>
<nav class="hidden md:flex items-center gap-6">
<a class="text-slate-500 hover:text-[#6366F1] transition-colors" href="#">ERP</a>
<span class="text-slate-600">/</span>
<a class="text-white font-semibold hover:text-[#6366F1] transition-colors" href="{{ route('teacher.assignments') }}">Assignments</a>
</nav>
</div>
<div class="flex items-center gap-6">
<div class="relative focus-within:ring-2 focus-within:ring-[#6366F1]/50 rounded-lg">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">search</span>
<input class="bg-surface1 border border-white/10 rounded-lg pl-9 pr-4 py-1.5 text-sm w-64 focus:outline-none text-white placeholder-slate-500" placeholder="Search assignments..." type="text"/>
</div>
<div class="flex items-center gap-4 border-l border-white/10 pl-4">
<button class="text-slate-400 hover:text-white relative">
<span class="material-symbols-outlined" data-icon="notifications">notifications</span>
<span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full border border-background"></span>
</button>
<button class="text-slate-400 hover:text-white">
<span class="material-symbols-outlined" data-icon="help_outline">help_outline</span>
</button>
<div class="w-8 h-8 rounded-full bg-surface2 border border-white/20 overflow-hidden ml-2 cursor-pointer">
<img class="w-full h-full object-cover" data-alt="Professional headshot of a teacher or administrator in a modern office setting. High contrast, cinematic lighting, corporate style portrait suitable for an enterprise software profile picture." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDCs1W0pGHZE0v0tHLWEmHDRMI-deLgA49QbOqo97bdSigXdf8GATQpg1MB59ZIBVHNfoLYsFY3FsAxhaQy7tchsILhPfLRKFCkZnCEQN8r5p7wIspW9RBJQI1D7Ti1hk7QoTJM0JjmpbkJf8MNwd8qwv7Tka4MaL8fuf5EAknyjk9Q5CozxYcBXQyh5zqDZzKMQB8IUQN8vJVdAw_HPo1KxRzkjRnnxwYmCV0s0fwita0iSfaYSwGIX4iUCYgOJcyClUktfjcoJEk"/>
</div>
</div>
</div>
</header>
<!-- Page Content -->
<div class="flex-1 overflow-y-auto p-8 bg-background">
<div class="max-w-[1440px] mx-auto">
<!-- Header & Tabs -->
<div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
<div>
<h1 class="text-[28px] font-headline font-bold text-white mb-2 tracking-tight">Assignments Overview</h1>
<p class="text-slate-400 text-sm">Manage curriculum, review submissions, and generate AI assignments.</p>
</div>
<button class="bg-primary hover:bg-primary/90 text-white px-5 py-2.5 rounded-lg font-semibold text-sm transition-colors flex items-center gap-2 shadow-lg shadow-primary/20">
<span class="material-symbols-outlined text-[18px]">add</span> Create Assignment
                    </button>
</div>
<!-- Custom Tabs -->
<div class="flex items-center gap-8 border-b border-white/10 mb-8 overflow-x-auto pb-px">
<button class="text-primary border-b-2 border-primary pb-3 font-semibold text-sm whitespace-nowrap">
                        My Assignments
                    </button>
<button class="text-slate-400 hover:text-slate-200 pb-3 font-medium text-sm transition-colors flex items-center gap-2 whitespace-nowrap">
                        Grading Queue 
                        <span class="bg-surface2 border border-white/10 px-2 py-0.5 rounded-full text-[10px] font-bold">13 pending</span>
</button>
<button class="text-secondary hover:text-secondary/80 pb-3 font-medium text-sm transition-colors flex items-center gap-1.5 whitespace-nowrap">
<span class="material-symbols-outlined text-[16px]">auto_awesome</span> AI Generate
                    </button>
<button class="text-slate-400 hover:text-slate-200 pb-3 font-medium text-sm transition-colors whitespace-nowrap">
                        Analytics
                    </button>
</div>
<!-- Filters Toolbar -->
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
<div class="flex gap-2">
<select class="bg-surface1 border border-white/10 rounded-lg px-3 py-1.5 text-sm text-slate-200 focus:ring-1 focus:ring-primary focus:border-primary outline-none cursor-pointer">
<option>All Subjects</option>
<option>Computer Science</option>
<option>Mathematics</option>
</select>
<select class="bg-surface1 border border-white/10 rounded-lg px-3 py-1.5 text-sm text-slate-200 focus:ring-1 focus:ring-primary focus:border-primary outline-none cursor-pointer">
<option>All Batches</option>
<option>DS-Oct23</option>
<option>FS-Nov23</option>
</select>
</div>
<div class="flex items-center gap-2 bg-surface1 p-1 rounded-lg border border-white/10">
<button class="p-1.5 bg-surface2 rounded shadow-sm text-white"><span class="material-symbols-outlined text-[18px]">grid_view</span></button>
<button class="p-1.5 text-slate-400 hover:text-white"><span class="material-symbols-outlined text-[18px]">format_list_bulleted</span></button>
</div>
</div>
<!-- Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
<!-- Card 1 -->
<div class="glass-card rounded-xl p-5 hover:border-primary/50 transition-all duration-300 group flex flex-col">
<div class="flex justify-between items-start mb-4">
<span class="bg-blue-500/10 text-blue-400 border border-blue-500/20 px-2 py-1 rounded text-[10px] font-label font-semibold uppercase tracking-wider">Computer Science</span>
<span class="bg-yellow-500/10 text-yellow-500 border border-yellow-500/20 px-2 py-1 rounded-full text-xs font-medium flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">schedule</span> Due in 2 days
                            </span>
</div>
<h3 class="font-headline font-bold text-lg mb-1 group-hover:text-primary transition-colors line-clamp-1">Advanced React Hooks &amp; Context</h3>
<div class="flex gap-2 mb-6 text-xs text-slate-400 font-medium">
<span class="bg-surface2 px-2 py-0.5 rounded">FS-Nov23</span>
<span class="bg-surface2 px-2 py-0.5 rounded">WD-Jan24</span>
</div>
<div class="mt-auto space-y-4">
<div>
<div class="flex justify-between text-xs mb-1.5">
<span class="text-slate-400">Submissions</span>
<span class="font-medium text-white">28 / 45</span>
</div>
<div class="w-full bg-surface2 rounded-full h-1.5 overflow-hidden">
<div class="bg-accent h-full rounded-full" style="width: 62%"></div>
</div>
</div>
<div class="flex items-center justify-between pt-4 border-t border-white/5">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-green-400 text-[16px]">trending_up</span>
<span class="text-sm font-semibold text-slate-200">Avg: 84%</span>
</div>
<button class="bg-primary/10 text-primary border border-primary/30 hover:bg-primary hover:text-white px-4 py-1.5 rounded-lg text-sm font-semibold transition-all">
                                    Grade (12)
                                </button>
</div>
</div>
</div>
<!-- Card 2 -->
<div class="glass-card rounded-xl p-5 hover:border-primary/50 transition-all duration-300 group flex flex-col">
<div class="flex justify-between items-start mb-4">
<span class="bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 px-2 py-1 rounded text-[10px] font-label font-semibold uppercase tracking-wider">Mathematics</span>
<span class="bg-red-500/10 text-red-500 border border-red-500/20 px-2 py-1 rounded-full text-xs font-medium flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">error</span> Overdue
                            </span>
</div>
<h3 class="font-headline font-bold text-lg mb-1 group-hover:text-primary transition-colors line-clamp-1">Linear Algebra Set 1</h3>
<div class="flex gap-2 mb-6 text-xs text-slate-400 font-medium">
<span class="bg-surface2 px-2 py-0.5 rounded">DS-Oct23</span>
</div>
<div class="mt-auto space-y-4">
<div>
<div class="flex justify-between text-xs mb-1.5">
<span class="text-slate-400">Submissions</span>
<span class="font-medium text-white">42 / 42</span>
</div>
<div class="w-full bg-surface2 rounded-full h-1.5 overflow-hidden">
<div class="bg-green-500 h-full rounded-full" style="width: 100%"></div>
</div>
</div>
<div class="flex items-center justify-between pt-4 border-t border-white/5">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-red-400 text-[16px]">trending_down</span>
<span class="text-sm font-semibold text-slate-200">Avg: 68%</span>
</div>
<button class="bg-surface2 text-slate-300 border border-white/10 hover:border-white/30 px-4 py-1.5 rounded-lg text-sm font-semibold transition-all">
                                    Review
                                </button>
</div>
</div>
</div>
<!-- Card 3 -->
<div class="glass-card rounded-xl p-5 hover:border-primary/50 transition-all duration-300 group flex flex-col">
<div class="flex justify-between items-start mb-4">
<span class="bg-purple-500/10 text-purple-400 border border-purple-500/20 px-2 py-1 rounded text-[10px] font-label font-semibold uppercase tracking-wider">Machine Learning</span>
<span class="bg-green-500/10 text-green-400 border border-green-500/20 px-2 py-1 rounded-full text-xs font-medium flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">event</span> Due in 7 days
                            </span>
</div>
<h3 class="font-headline font-bold text-lg mb-1 group-hover:text-primary transition-colors line-clamp-1">Neural Networks Project</h3>
<div class="flex gap-2 mb-6 text-xs text-slate-400 font-medium">
<span class="bg-surface2 px-2 py-0.5 rounded">AI-Dec23</span>
</div>
<div class="mt-auto space-y-4">
<div>
<div class="flex justify-between text-xs mb-1.5">
<span class="text-slate-400">Submissions</span>
<span class="font-medium text-white">5 / 30</span>
</div>
<div class="w-full bg-surface2 rounded-full h-1.5 overflow-hidden">
<div class="bg-accent h-full rounded-full" style="width: 16%"></div>
</div>
</div>
<div class="flex items-center justify-between pt-4 border-t border-white/5">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-slate-500 text-[16px]">horizontal_rule</span>
<span class="text-sm font-semibold text-slate-400">Avg: N/A</span>
</div>
<button class="bg-primary/10 text-primary border border-primary/30 hover:bg-primary hover:text-white px-4 py-1.5 rounded-lg text-sm font-semibold transition-all">
                                    View
                                </button>
</div>
</div>
</div>
</div>
</div>
</div>
</main>
</body></html>