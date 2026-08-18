<!DOCTYPE html>

<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Creatix ERP - Grading Interface</title>
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&amp;family=Plus+Jakarta+Sans:wght@600;700;800&amp;display=swap" rel="stylesheet"/>
<!-- Material Symbols -->
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<!-- Tailwind Config -->
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        brand: {
                            bg: '#0F0F1A',
                            surface1: '#1A1A2E',
                            surface2: '#16213E',
                            primary: '#6366F1',
                            secondary: '#8B5CF6',
                            accent: '#06B6D4',
                            border: 'rgba(255,255,255,0.08)'
                        }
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
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .icon-fill {
            font-variation-settings: 'FILL' 1;
        }
    </style>
</head>
<body class="bg-brand-bg text-slate-200 font-body flex h-screen overflow-hidden selection:bg-brand-primary/30">
<!-- SideNavBar -->
<nav id="sidebar" class="flex flex-col h-screen py-4 bg-[#1E1E2E] border-r border-white/10 fixed left-0 top-0 w-60 z-50 overflow-y-auto shadow-xl" style="font-family:'Inter',sans-serif;">
    <div class="px-5 mb-4 flex items-center gap-3 shrink-0">
        <div class="w-8 h-8 rounded-lg bg-[#c0c1ff]/20 border border-[#c0c1ff]/30 flex items-center justify-center">
            <span class="material-symbols-outlined text-[#c0c1ff]" style="font-size:18px;">school</span>
        </div>
        <div><div class="text-[#c0c1ff] font-bold text-base leading-tight">Creatix ERP</div><div class="text-slate-500 text-[10px] tracking-wider">Teacher Portal</div></div>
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
        <a href="{{ route('teacher.assignments') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all text-sm font-medium"><span class="material-symbols-outlined" style="font-size:17px;">upload_file</span> Upload Assignments</a>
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
        <a href="{{ route('teacher.grading') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg bg-[#6366F1]/10 text-[#c0c1ff] border-r-2 border-[#c0c1ff] transition-all text-sm font-semibold"><span class="material-symbols-outlined" style="font-size:17px;">grade</span> Grade Book</a>
        <a href="{{ route('admin.settings') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all text-sm font-medium"><span class="material-symbols-outlined" style="font-size:17px;">settings</span> Settings</a>
    </div>
</nav>

<!-- Main Content Wrapper -->
<div class="flex-1 flex flex-col h-screen overflow-hidden">
<!-- TopNavBar (Shared Component) -->
<header class="bg-[#0F0F1A]/80 backdrop-blur-md sticky top-0 w-full z-40 border-b border-white/10 shadow-sm flex justify-between items-center h-16 px-8 shrink-0">
<div class="flex items-center gap-6">
<!-- Breadcrumbs -->
<nav class="flex items-center gap-2 font-body text-sm">
<a class="text-slate-500 hover:text-[#6366F1] transition-colors" href="#">ERP</a>
<span class="material-symbols-outlined text-slate-600 text-sm">chevron_right</span>
<span class="text-white font-semibold">Assignments</span>
</nav>
</div>
<div class="flex items-center gap-4">
<button class="text-slate-400 hover:text-white transition-colors relative">
<span class="material-symbols-outlined">notifications</span>
<span class="absolute top-0 right-0 w-2 h-2 bg-brand-accent rounded-full"></span>
</button>
<button class="text-slate-400 hover:text-white transition-colors">
<span class="material-symbols-outlined">help_outline</span>
</button>
<div class="w-8 h-8 rounded-full bg-slate-700 border border-brand-border overflow-hidden cursor-pointer">
<img class="w-full h-full object-cover" data-alt="A professional headshot of a corporate user, dimly lit with subtle neon accents in the background, sharp focus, high quality, suitable for a dark mode enterprise application profile picture." src="https://lh3.googleusercontent.com/aida-public/AB6AXuB43fAm_oMJP-8nLv5egd__vSg7G5Ar8HqOxHSZGW3sMeBeJjcv9xkL6Gs4aq4c5GFAwoBFh0l7JgtdcyoGXVVp8H_ZpXmNTEgfmBWJe6vLj7cPvHpyx76JxvulKDfhlmkFhCreS960djEgWXG3wY8fqJVpeZAZBaoK7M9jTYNeRaijPRXwX956mS9sazq9hqjpyXm7lUfzR-stcFJcTOB_gMiTms8E5HXA8XjWwMYMW5Fn5jHdDPGBKTT6PQ5CTCqOQ3VrxDOBGIk"/>
</div>
</div>
</header>
<!-- Application Area -->
<main class="flex-1 flex overflow-hidden">
<!-- Left Submission List Panel -->
<aside class="w-80 bg-brand-surface1 border-r border-brand-border flex flex-col shrink-0">
<div class="p-4 border-b border-brand-border flex flex-col gap-3">
<h2 class="font-headline font-semibold text-white">Data Structures 101</h2>
<div class="relative">
<span class="material-symbols-outlined absolute left-3 top-2.5 text-slate-400 text-sm">search</span>
<input class="w-full bg-brand-surface2 border border-brand-border rounded-lg pl-9 pr-3 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-brand-primary focus:ring-1 focus:ring-brand-primary transition-all" placeholder="Search students..." type="text"/>
</div>
</div>
<div class="flex-1 overflow-y-auto">
<!-- List Item (Graded) -->
<div class="p-4 border-b border-brand-border/50 hover:bg-white/5 cursor-pointer transition-colors flex items-start justify-between">
<div class="flex gap-3">
<div class="w-9 h-9 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center font-semibold text-sm border border-emerald-500/30">JS</div>
<div>
<p class="text-sm font-medium text-slate-200">John Smith</p>
<p class="text-xs text-slate-500">ID: STU-2023-041</p>
<p class="text-xs text-slate-500 mt-1">Submitted 2 hrs ago</p>
</div>
</div>
<span class="px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-400 text-[10px] font-semibold uppercase tracking-wider border border-emerald-500/20">Graded</span>
</div>
<!-- List Item (Active) -->
<div class="p-4 border-b border-brand-border/50 bg-brand-primary/10 border-l-2 border-l-brand-primary cursor-pointer flex items-start justify-between">
<div class="flex gap-3">
<div class="w-9 h-9 rounded-full bg-brand-surface2 text-white flex items-center justify-center font-semibold text-sm border border-brand-border">AW</div>
<div>
<p class="text-sm font-medium text-brand-primary">Alice Wong</p>
<p class="text-xs text-slate-400">ID: STU-2023-088</p>
<p class="text-xs text-brand-accent mt-1">Submitted 5 mins ago</p>
</div>
</div>
<span class="px-2 py-0.5 rounded-full bg-amber-500/10 text-amber-400 text-[10px] font-semibold uppercase tracking-wider border border-amber-500/20">Pending</span>
</div>
<!-- List Item (Pending) -->
<div class="p-4 border-b border-brand-border/50 hover:bg-white/5 cursor-pointer transition-colors flex items-start justify-between">
<div class="flex gap-3">
<div class="w-9 h-9 rounded-full bg-brand-surface2 text-slate-300 flex items-center justify-center font-semibold text-sm border border-brand-border">MJ</div>
<div>
<p class="text-sm font-medium text-slate-200">Michael Johnson</p>
<p class="text-xs text-slate-500">ID: STU-2023-112</p>
<p class="text-xs text-slate-500 mt-1">Submitted 1 day ago</p>
</div>
</div>
<span class="px-2 py-0.5 rounded-full bg-amber-500/10 text-amber-400 text-[10px] font-semibold uppercase tracking-wider border border-amber-500/20">Pending</span>
</div>
</div>
</aside>
<!-- PDF Preview Area -->
<section class="flex-1 flex flex-col bg-brand-bg relative">
<!-- Toolbar -->
<div class="h-14 border-b border-brand-border bg-brand-surface1/50 backdrop-blur flex items-center justify-between px-6">
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-brand-primary">description</span>
<span class="text-sm font-medium text-slate-300">hw1_binary_trees_AWong.pdf</span>
</div>
<div class="flex items-center gap-2">
<button class="p-1.5 rounded hover:bg-white/10 text-slate-400 transition-colors"><span class="material-symbols-outlined text-sm">remove</span></button>
<span class="text-xs text-slate-400 font-medium w-12 text-center">100%</span>
<button class="p-1.5 rounded hover:bg-white/10 text-slate-400 transition-colors"><span class="material-symbols-outlined text-sm">add</span></button>
<div class="w-px h-4 bg-brand-border mx-2"></div>
<button class="p-1.5 rounded hover:bg-white/10 text-slate-400 transition-colors"><span class="material-symbols-outlined text-sm">download</span></button>
</div>
</div>
<!-- Canvas -->
<div class="flex-1 overflow-auto p-8 flex justify-center items-start bg-[#0a0a12]">
<!-- Dummy PDF Page -->
<div class="w-[800px] h-[1130px] bg-white rounded shadow-2xl flex flex-col p-12 shrink-0">
<div class="w-1/3 h-6 bg-slate-200 rounded mb-8"></div>
<div class="w-full h-4 bg-slate-100 rounded mb-3"></div>
<div class="w-full h-4 bg-slate-100 rounded mb-3"></div>
<div class="w-5/6 h-4 bg-slate-100 rounded mb-8"></div>
<div class="w-full h-64 bg-slate-50 rounded mb-8 border border-slate-200 flex items-center justify-center">
<span class="material-symbols-outlined text-4xl text-slate-300">account_tree</span>
</div>
<div class="w-full h-4 bg-slate-100 rounded mb-3"></div>
<div class="w-full h-4 bg-slate-100 rounded mb-3"></div>
<div class="w-3/4 h-4 bg-slate-100 rounded"></div>
</div>
</div>
</section>
<!-- Grading Panel (Right) -->
<aside class="w-[400px] bg-brand-surface1 border-l border-brand-border flex flex-col shrink-0 shadow-[-10px_0_30px_rgba(0,0,0,0.2)] z-10">
<div class="p-6 border-b border-brand-border flex items-center justify-between">
<h3 class="font-headline text-lg font-bold text-white">Evaluation</h3>
<span class="text-xs font-medium text-slate-400 bg-brand-surface2 px-2 py-1 rounded border border-brand-border">Draft</span>
</div>
<div class="flex-1 overflow-y-auto p-6 flex flex-col gap-8">
<!-- Score Input -->
<div>
<label class="block font-label text-xs uppercase tracking-wider font-semibold text-slate-400 mb-3">Final Score</label>
<div class="flex items-end gap-3">
<div class="relative">
<input class="w-24 bg-brand-surface2 border border-brand-primary rounded-lg px-4 py-3 text-3xl font-headline font-bold text-white text-center focus:outline-none focus:ring-2 focus:ring-brand-primary/50 transition-all appearance-none" type="number" value="85"/>
</div>
<span class="text-2xl font-headline font-bold text-slate-500 mb-1">/ 100</span>
</div>
</div>
<div class="w-full h-px bg-brand-border"></div>
<!-- Rubric -->
<div>
<label class="block font-label text-xs uppercase tracking-wider font-semibold text-slate-400 mb-4 flex items-center justify-between">
                            Rubric Criteria
                            <button class="text-brand-primary hover:text-brand-primary/80 lowercase text-[10px] font-medium tracking-normal">edit rubric</button>
</label>
<div class="space-y-3">
<!-- Criteria 1 -->
<label class="flex items-start gap-3 p-3 rounded-lg border border-brand-border bg-brand-surface2/50 cursor-pointer hover:bg-brand-surface2 transition-colors">
<div class="relative flex items-center justify-center mt-0.5">
<input checked="" class="peer appearance-none w-4 h-4 rounded border border-slate-500 checked:bg-brand-primary checked:border-brand-primary transition-all" type="checkbox"/>
<span class="material-symbols-outlined absolute text-[12px] text-white opacity-0 peer-checked:opacity-100 pointer-events-none icon-fill">check</span>
</div>
<div class="flex-1">
<p class="text-sm font-medium text-slate-200">Algorithm Correctness</p>
<p class="text-xs text-slate-500 mt-1">Implementation passes all edge case tests.</p>
</div>
<span class="text-sm font-semibold text-brand-primary">+40</span>
</label>
<!-- Criteria 2 -->
<label class="flex items-start gap-3 p-3 rounded-lg border border-brand-border bg-brand-surface2/50 cursor-pointer hover:bg-brand-surface2 transition-colors">
<div class="relative flex items-center justify-center mt-0.5">
<input checked="" class="peer appearance-none w-4 h-4 rounded border border-slate-500 checked:bg-brand-primary checked:border-brand-primary transition-all" type="checkbox"/>
<span class="material-symbols-outlined absolute text-[12px] text-white opacity-0 peer-checked:opacity-100 pointer-events-none icon-fill">check</span>
</div>
<div class="flex-1">
<p class="text-sm font-medium text-slate-200">Code Quality</p>
<p class="text-xs text-slate-500 mt-1">Proper naming conventions, modularity.</p>
</div>
<span class="text-sm font-semibold text-brand-primary">+30</span>
</label>
<!-- Criteria 3 -->
<label class="flex items-start gap-3 p-3 rounded-lg border border-brand-border bg-brand-surface2/50 cursor-pointer hover:bg-brand-surface2 transition-colors">
<div class="relative flex items-center justify-center mt-0.5">
<input class="peer appearance-none w-4 h-4 rounded border border-slate-500 checked:bg-brand-primary checked:border-brand-primary transition-all" type="checkbox"/>
<span class="material-symbols-outlined absolute text-[12px] text-white opacity-0 peer-checked:opacity-100 pointer-events-none icon-fill">check</span>
</div>
<div class="flex-1">
<p class="text-sm font-medium text-slate-200">Documentation</p>
<p class="text-xs text-slate-500 mt-1">Inline comments and overall logic explanation.</p>
</div>
<span class="text-sm font-semibold text-slate-500">+15</span>
</label>
</div>
</div>
<div class="w-full h-px bg-brand-border"></div>
<!-- Feedback Section -->
<div class="flex flex-col flex-1">
<div class="flex items-center justify-between mb-3">
<label class="font-label text-xs uppercase tracking-wider font-semibold text-slate-400">Written Feedback</label>
<button class="bg-gradient-to-r from-brand-secondary to-brand-primary text-white text-xs font-semibold px-3 py-1.5 rounded flex items-center gap-1.5 hover:shadow-[0_0_15px_rgba(139,92,246,0.4)] transition-all">
<span class="material-symbols-outlined text-[14px]">auto_awesome</span>
                                AI Suggest
                            </button>
</div>
<textarea class="w-full flex-1 min-h-[120px] bg-brand-surface2 border border-brand-border rounded-lg p-3 text-sm text-slate-300 focus:outline-none focus:border-brand-primary focus:ring-1 focus:ring-brand-primary transition-all resize-none placeholder-slate-600">The core algorithm implementation is solid and efficient. However, the documentation is sparse. Consider adding comments explaining the Big O time complexity for the traversal methods to ensure full understanding. Great work otherwise.</textarea>
</div>
</div>
<!-- Footer Action -->
<div class="p-6 border-t border-brand-border bg-brand-surface1 mt-auto">
<button class="w-full bg-brand-primary hover:bg-indigo-500 text-white font-semibold py-3 px-4 rounded-lg transition-colors flex items-center justify-center gap-2 shadow-lg shadow-brand-primary/20">
<span class="material-symbols-outlined text-sm">send</span>
                        Submit Grade
                    </button>
</div>
</aside>
</main>
</div>
</body></html>