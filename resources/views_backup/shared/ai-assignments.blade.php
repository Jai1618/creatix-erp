<!DOCTYPE html>

<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>AI Assignment Generation - Creatix ERP</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@500;600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
  tailwind.config = {
    darkMode: "class",
    theme: {
      extend: {
        "colors": {
            "primary": "#6366F1",
            "secondary": "#8B5CF6",
            "accent": "#06B6D4",
            "background": "#0F0F1A",
            "surface-1": "#1A1A2E",
            "surface-2": "#16213E"
        },
        "borderRadius": {
                "DEFAULT": "0.25rem",
                "lg": "0.5rem",
                "xl": "0.75rem",
                "full": "9999px"
        },
        "fontFamily": {
                "headline": [
                        "Plus Jakarta Sans", "sans-serif"
                ],
                "display": [
                        "Plus Jakarta Sans", "sans-serif"
                ],
                "body": [
                        "Inter", "sans-serif"
                ],
                "label": [
                        "Inter", "sans-serif"
                ]
        }
      }
    }
  }
</script>
<style>
    body {
        background-color: #0F0F1A;
        color: #e2e8f0;
    }
    
    .glass-panel {
        background: rgba(26, 26, 46, 0.7);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.08);
    }
    
    .ai-glow {
        box-shadow: 0 0 20px rgba(99, 102, 241, 0.4), 0 0 40px rgba(139, 92, 246, 0.2);
        animation: pulse-glow 3s infinite alternate;
    }
    
    @keyframes pulse-glow {
        0% { box-shadow: 0 0 15px rgba(99, 102, 241, 0.3), 0 0 30px rgba(139, 92, 246, 0.1); }
        100% { box-shadow: 0 0 25px rgba(99, 102, 241, 0.6), 0 0 50px rgba(139, 92, 246, 0.4); }
    }
    
    .custom-scrollbar::-webkit-scrollbar {
        width: 6px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background-color: rgba(255, 255, 255, 0.1);
        border-radius: 10px;
    }
</style>
</head>
<body class="flex h-screen overflow-hidden bg-background font-body text-slate-300">
<!-- SideNavBar -->
<nav class="h-screen w-[240px] sticky left-0 top-0 bg-[#16213E] border-r border-white/10 shadow-xl flex flex-col py-6 z-50 transition-all duration-300 md:flex hidden flex-shrink-0">
<div class="px-6 mb-8 flex items-center space-x-3">
<div class="w-8 h-8 rounded-lg bg-gradient-to-br from-primary to-secondary flex items-center justify-center">
<span class="material-symbols-outlined text-white text-xl">school</span>
</div>
<div>
<div class="text-xl font-headline font-bold text-[#6366F1]">Creatix ERP</div>
<div class="text-[10px] text-slate-400 font-label uppercase tracking-wider">Enterprise Education</div>
</div>
</div>
<div class="flex-1 overflow-y-auto custom-scrollbar px-3 space-y-1">
<a class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 active:scale-95 group" href="{{ route('login') }}">
<span class="material-symbols-outlined group-hover:text-primary transition-colors text-[20px]">dashboard</span>
<span class="font-headline text-sm font-semibold tracking-tight">Dashboard</span>
</a>
<a class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 active:scale-95 group" href="{{ route('admin.students') }}">
<span class="material-symbols-outlined group-hover:text-primary transition-colors text-[20px]">group</span>
<span class="font-headline text-sm font-semibold tracking-tight">Students</span>
</a>
<a class="flex items-center space-x-3 px-3 py-2.5 rounded-lg bg-[#6366F1]/10 text-[#6366F1] border-r-2 border-[#6366F1] transition-all duration-200 active:scale-95 group relative" href="{{ route('teacher.assignments') }}">
<span class="material-symbols-outlined text-[20px]">assignment</span>
<span class="font-headline text-sm font-semibold tracking-tight">Assignments</span>
<div class="absolute right-3 w-2 h-2 rounded-full bg-accent animate-pulse"></div>
</a>
<a class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 transition-all duration-200 active:scale-95 group" href="{{ route('ai.assistant') }}">
<span class="material-symbols-outlined group-hover:text-primary transition-colors text-[20px]">smart_toy</span>
<span class="font-headline text-sm font-semibold tracking-tight">AI Assistant</span>
</a>
</div>
<div class="px-4 mt-auto">
<button class="w-full py-2.5 bg-gradient-to-r from-primary/20 to-secondary/20 border border-primary/30 rounded-lg text-primary text-sm font-headline font-semibold flex items-center justify-center space-x-2 hover:bg-primary/30 transition-all duration-300">
<span class="material-symbols-outlined text-[18px]">auto_awesome</span>
<span>AI Insights</span>
</button>
</div>
</nav>
<!-- Main Content Area -->
<div class="flex-1 flex flex-col min-w-0 overflow-hidden relative">
<!-- TopNavBar -->
<header class="sticky top-0 w-full z-40 bg-[#0F0F1A]/80 backdrop-blur-md border-b border-white/10 shadow-sm flex justify-between items-center h-16 px-8 flex-shrink-0">
<div class="flex items-center space-x-6">
<!-- Breadcrumbs -->
<div class="hidden md:flex items-center space-x-2 font-body text-sm">
<span class="text-slate-500 hover:text-[#6366F1] transition-colors cursor-pointer">ERP</span>
<span class="material-symbols-outlined text-slate-600 text-[16px]">chevron_right</span>
<span class="text-slate-500 hover:text-[#6366F1] transition-colors cursor-pointer">Assignments</span>
<span class="material-symbols-outlined text-slate-600 text-[16px]">chevron_right</span>
<span class="text-white font-semibold flex items-center gap-1.5"><span class="material-symbols-outlined text-secondary text-[16px]">smart_toy</span> Generate AI Assignment</span>
</div>
</div>
<div class="flex items-center space-x-4">
<button class="w-9 h-9 rounded-full hover:bg-white/5 flex items-center justify-center text-slate-400 hover:text-white transition-colors relative">
<span class="material-symbols-outlined">notifications</span>
<span class="absolute top-2 right-2 w-1.5 h-1.5 bg-accent rounded-full"></span>
</button>
<div class="w-8 h-8 rounded-full overflow-hidden border border-white/10 cursor-pointer hover:border-primary/50 transition-colors">
<img alt="User Profile" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC8vE7HC1MmjWa14K1Y67_18Pw4DbZK5dSiQXgtcZGQBeIB4k1ieoBlA1254kKye_hVRzMFPmbO8q5zAmP17TIHDfm2NhGO-lKv-3-To6gMFO-0BBAtyh1nmm3b7LvzS_3jeEU2SyZFwwvf6i1EkaJ3lew3il4QJ6hTmljiKQEB8KDYzyBECgHnAL6qIQJZEKzfqsG4Rf98bYpf-qRs3eDyulA8y_u09KLTembrUP6SukSrAyAu3f0olagDvFECycou0_595_htZUA"/>
</div>
</div>
</header>
<!-- Canvas -->
<main class="flex-1 overflow-y-auto custom-scrollbar p-6 lg:p-10 relative">
<!-- Ambient Background Glow -->
<div class="absolute top-1/4 left-1/4 w-96 h-96 bg-primary/10 rounded-full blur-[100px] pointer-events-none"></div>
<div class="absolute bottom-1/4 right-1/4 w-80 h-80 bg-secondary/10 rounded-full blur-[100px] pointer-events-none"></div>
<div class="max-w-6xl mx-auto w-full relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8">
<!-- Left Column: Generator Form (8 cols) -->
<div class="lg:col-span-7 flex flex-col space-y-6">
<div class="mb-2">
<h1 class="font-headline text-3xl font-bold text-white mb-2 flex items-center gap-3">
                             Assignment Co-Pilot
                             <span class="px-2.5 py-0.5 rounded-full bg-secondary/20 text-secondary text-xs font-label uppercase tracking-wider border border-secondary/30">Beta</span>
</h1>
<p class="font-body text-sm text-slate-400">Configure parameters to generate structured assignments using curriculum-aligned AI.</p>
</div>
<!-- Configuration Panel -->
<div class="glass-panel rounded-xl p-6 relative overflow-hidden group">
<!-- Decorative edge -->
<div class="absolute left-0 top-0 bottom-0 w-1 bg-gradient-to-b from-primary to-secondary"></div>
<form class="space-y-6">
<!-- Topic / Subject -->
<div class="space-y-2">
<label class="block font-label text-xs uppercase tracking-wider text-slate-400 font-semibold">Topic / Subject Matter</label>
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute left-3 text-slate-500 text-[20px]">subject</span>
<input class="w-full bg-[#0F0F1A] border border-white/10 rounded-lg py-2.5 pl-10 pr-4 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-primary/50 focus:ring-1 focus:ring-primary/50 transition-all font-body" placeholder="e.g. Advanced Calculus: Integration by Parts" type="text"/>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<!-- Assignment Type -->
<div class="space-y-2">
<label class="block font-label text-xs uppercase tracking-wider text-slate-400 font-semibold">Format</label>
<div class="grid grid-cols-3 gap-2">
<label class="cursor-pointer">
<input checked="" class="peer sr-only" name="format" type="radio"/>
<div class="text-center py-2 px-3 border border-white/10 rounded-lg text-xs font-body text-slate-400 peer-checked:bg-primary/20 peer-checked:border-primary/50 peer-checked:text-primary transition-all hover:bg-white/5">Quiz</div>
</label>
<label class="cursor-pointer">
<input class="peer sr-only" name="format" type="radio"/>
<div class="text-center py-2 px-3 border border-white/10 rounded-lg text-xs font-body text-slate-400 peer-checked:bg-primary/20 peer-checked:border-primary/50 peer-checked:text-primary transition-all hover:bg-white/5">Problem Set</div>
</label>
<label class="cursor-pointer">
<input class="peer sr-only" name="format" type="radio"/>
<div class="text-center py-2 px-3 border border-white/10 rounded-lg text-xs font-body text-slate-400 peer-checked:bg-primary/20 peer-checked:border-primary/50 peer-checked:text-primary transition-all hover:bg-white/5">Essay</div>
</label>
</div>
</div>
<!-- Difficulty -->
<div class="space-y-2">
<label class="block font-label text-xs uppercase tracking-wider text-slate-400 font-semibold">Difficulty Level</label>
<div class="relative">
<select class="w-full bg-[#0F0F1A] border border-white/10 rounded-lg py-2.5 px-4 text-sm text-white appearance-none focus:outline-none focus:border-primary/50 focus:ring-1 focus:ring-primary/50 transition-all font-body cursor-pointer">
<option>Beginner (101)</option>
<option selected="">Intermediate (201)</option>
<option>Advanced (301)</option>
<option>Expert (401+)</option>
</select>
<span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 pointer-events-none">expand_more</span>
</div>
</div>
</div>
<!-- Generation Parameters -->
<div class="space-y-2">
<label class="block font-label text-xs uppercase tracking-wider text-slate-400 font-semibold">Learning Objectives &amp; Focus</label>
<textarea class="w-full bg-[#0F0F1A] border border-white/10 rounded-lg p-3 text-sm text-white placeholder-slate-600 focus:outline-none focus:border-secondary/50 focus:ring-1 focus:ring-secondary/50 transition-all font-body resize-none custom-scrollbar" placeholder="Specify key concepts to assess, preferred question styles, or constraints..." rows="3"></textarea>
</div>
<!-- File Upload -->
<div class="space-y-2">
<label class="block font-label text-xs uppercase tracking-wider text-slate-400 font-semibold">Reference Material Context (Optional)</label>
<div class="border-2 border-dashed border-white/10 rounded-xl p-6 text-center hover:border-primary/50 hover:bg-primary/5 transition-all cursor-pointer group">
<div class="w-12 h-12 rounded-full bg-surface-2 flex items-center justify-center mx-auto mb-3 group-hover:bg-primary/20 transition-colors">
<span class="material-symbols-outlined text-slate-400 group-hover:text-primary text-[24px]">cloud_upload</span>
</div>
<p class="font-body text-sm text-white font-medium mb-1">Drag &amp; drop syllabus or reading materials</p>
<p class="font-body text-xs text-slate-500">PDF, DOCX, or TXT up to 10MB</p>
</div>
</div>
</form>
</div>
<!-- Generate Button -->
<button class="w-full py-4 bg-gradient-to-r from-primary to-secondary rounded-xl text-white font-headline font-bold text-lg flex items-center justify-center space-x-3 ai-glow hover:opacity-90 transition-opacity active:scale-[0.98]">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">generating_tokens</span>
<span>Synthesize Assignment</span>
</button>
</div>
<!-- Right Column: Preview / Output (4 cols) -->
<div class="lg:col-span-5 flex flex-col h-[calc(100vh-140px)] sticky top-6">
<div class="glass-panel rounded-xl flex-1 flex flex-col overflow-hidden border border-white/10">
<!-- Header -->
<div class="p-4 border-b border-white/10 bg-surface-1/50 flex justify-between items-center flex-shrink-0">
<div class="flex items-center space-x-2">
<span class="material-symbols-outlined text-accent text-[18px]">preview</span>
<h3 class="font-headline text-sm font-semibold text-white">Live Preview</h3>
</div>
<div class="flex items-center space-x-2 opacity-50">
<button class="w-7 h-7 rounded bg-white/5 hover:bg-white/10 flex items-center justify-center transition-colors"><span class="material-symbols-outlined text-[16px]">content_copy</span></button>
<button class="w-7 h-7 rounded bg-white/5 hover:bg-white/10 flex items-center justify-center transition-colors"><span class="material-symbols-outlined text-[16px]">download</span></button>
</div>
</div>
<!-- Content Area (Empty State initially, mimicking generation) -->
<div class="flex-1 p-6 overflow-y-auto custom-scrollbar relative">
<!-- Placeholder State -->
<div class="absolute inset-0 flex flex-col items-center justify-center text-center p-8 opacity-40">
<span class="material-symbols-outlined text-[48px] text-slate-600 mb-4 font-thin">document_scanner</span>
<p class="font-body text-sm text-slate-400">Awaiting parameters to generate content structure. The AI output will render here formatted for direct export.</p>
</div>
</div>
</div>
</div>
</div>
</main>
</div>
</body></html>