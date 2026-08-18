<!DOCTYPE html>

<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Creatix ERP - Notification Center</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700&amp;family=JetBrains+Mono:wght@400;500&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "error-container": "#93000a",
                        "surface": "#051424",
                        "outline": "#908fa0",
                        "primary-fixed-dim": "#c0c1ff",
                        "surface-tint": "#c0c1ff",
                        "tertiary-fixed": "#e3e0f7",
                        "surface-container-lowest": "#010f1f",
                        "inverse-on-surface": "#233143",
                        "on-error-container": "#ffdad6",
                        "surface-container-highest": "#273647",
                        "on-primary-fixed": "#07006c",
                        "on-tertiary-fixed": "#1a1a2a",
                        "primary-fixed": "#e1e0ff",
                        "surface-container": "#122131",
                        "secondary": "#c7c5d5",
                        "on-background": "#d4e4fa",
                        "on-secondary-container": "#b9b7c6",
                        "on-tertiary-fixed-variant": "#464557",
                        "tertiary": "#c6c4da",
                        "primary": "#c0c1ff",
                        "surface-variant": "#273647",
                        "inverse-surface": "#d4e4fa",
                        "surface-container-low": "#0d1c2d",
                        "surface-bright": "#2c3a4c",
                        "inverse-primary": "#494bd6",
                        "background": "#051424",
                        "on-surface": "#d4e4fa",
                        "tertiary-container": "#767589",
                        "error": "#ffb4ab",
                        "on-tertiary-container": "#040411",
                        "on-primary-fixed-variant": "#2f2ebe",
                        "surface-container-high": "#1c2b3c",
                        "on-secondary": "#302f3b",
                        "on-secondary-fixed-variant": "#464552",
                        "outline-variant": "#464554",
                        "on-primary": "#1000a9",
                        "on-error": "#690005",
                        "primary-container": "#8083ff",
                        "on-tertiary": "#2f2f40",
                        "secondary-container": "#484855",
                        "secondary-fixed": "#e3e0f1",
                        "on-primary-container": "#0d0096",
                        "on-surface-variant": "#c7c4d7",
                        "on-secondary-fixed": "#1b1a26",
                        "surface-dim": "#051424",
                        "secondary-fixed-dim": "#c7c5d5",
                        "tertiary-fixed-dim": "#c6c4da"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "stack-tight": "4px",
                        "unit": "4px",
                        "item-gap": "12px",
                        "container-padding": "24px",
                        "stack-loose": "16px"
                    },
                    "fontFamily": {
                        "body-md": ["Geist"],
                        "headline-md-mobile": ["Geist"],
                        "headline-md": ["Geist"],
                        "display-sm": ["Geist"],
                        "body-sm": ["Geist"],
                        "label-mono": ["JetBrains Mono"]
                    },
                    "fontSize": {
                        "body-md": ["14px", {"lineHeight": "20px", "fontWeight": "400"}],
                        "headline-md-mobile": ["18px", {"lineHeight": "24px", "fontWeight": "500"}],
                        "headline-md": ["20px", {"lineHeight": "28px", "letterSpacing": "-0.01em", "fontWeight": "500"}],
                        "display-sm": ["30px", {"lineHeight": "38px", "letterSpacing": "-0.02em", "fontWeight": "600"}],
                        "body-sm": ["13px", {"lineHeight": "18px", "fontWeight": "400"}],
                        "label-mono": ["12px", {"lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "500"}]
                    }
                }
            }
        }
    </script>
<style>
        body { background-color: #0F0F1A; }
        .glass-panel {
            background-color: #161625;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .active-glow {
            border: 1px solid theme('colors.primary');
            box-shadow: 0 0 10px rgba(192, 193, 255, 0.2);
        }
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.1);
            border-radius: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.3);
        }
        .input-dark {
            @apply bg-surface-container-high border-outline-variant text-on-surface focus:border-primary focus:ring-1 focus:ring-primary rounded-DEFAULT w-full font-body-sm text-body-sm placeholder-on-surface-variant;
        }
        .priority-normal { @apply bg-tertiary-container text-on-tertiary-container; }
        .priority-high { @apply bg-secondary-container text-on-secondary-container; }
        .priority-urgent { @apply bg-error-container text-on-error-container; }
        
        .priority-bar-normal { border-left: 3px solid theme('colors.tertiary'); }
        .priority-bar-high { border-left: 3px solid theme('colors.secondary'); }
        .priority-bar-urgent { border-left: 3px solid theme('colors.error'); }
    </style>
</head>
<body class="text-on-surface font-body-md h-screen flex overflow-hidden selection:bg-primary-container selection:text-on-primary-container">
<!-- SideNavBar (JSON Component) -->
<nav class="h-screen w-64 fixed left-0 top-0 border-r border-outline-variant bg-surface dark:bg-surface text-primary dark:text-primary font-body-sm text-body-sm z-50 flex flex-col gap-unit p-stack-loose custom-scrollbar overflow-y-auto hidden md:flex">
<div class="mb-8 px-2 mt-4">
<h1 class="font-headline-md text-headline-md font-black text-on-surface tracking-tight">Creatix ERP</h1>
<p class="text-on-surface-variant font-label-mono text-label-mono uppercase tracking-widest mt-1 opacity-70">Enterprise Hub</p>
</div>
<button class="mb-6 w-full bg-primary text-on-primary py-2 px-4 rounded-lg font-body-sm text-body-sm font-medium hover:bg-primary-fixed transition-colors flex items-center justify-center gap-2 border-t border-white/20 shadow-[0_2px_10px_rgba(192,193,255,0.15)] group">
<span class="material-symbols-outlined text-[18px] group-hover:scale-110 transition-transform">add</span>
            New Message
        </button>
<div class="flex flex-col gap-1 w-full">
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:bg-surface-container-highest transition-all duration-200 ease-in-out group" href="{{ route('login') }}">
<span class="material-symbols-outlined text-[20px] opacity-80 group-hover:opacity-100">dashboard</span>
<span>Dashboard</span>
</a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:bg-surface-container-highest transition-all duration-200 ease-in-out group" href="{{ route('admin.students') }}">
<span class="material-symbols-outlined text-[20px] opacity-80 group-hover:opacity-100">person</span>
<span>Students</span>
</a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:bg-surface-container-highest transition-all duration-200 ease-in-out group" href="{{ route('admin.teachers') }}">
<span class="material-symbols-outlined text-[20px] opacity-80 group-hover:opacity-100">school</span>
<span>Teachers</span>
</a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:bg-surface-container-highest transition-all duration-200 ease-in-out group" href="{{ route('crm') }}">
<span class="material-symbols-outlined text-[20px] opacity-80 group-hover:opacity-100">leaderboard</span>
<span>Sales CRM</span>
</a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:bg-surface-container-highest transition-all duration-200 ease-in-out group" href="{{ route('admin.courses') }}">
<span class="material-symbols-outlined text-[20px] opacity-80 group-hover:opacity-100">menu_book</span>
<span>Courses</span>
</a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:bg-surface-container-highest transition-all duration-200 ease-in-out group" href="{{ route('attendance') }}">
<span class="material-symbols-outlined text-[20px] opacity-80 group-hover:opacity-100">calendar_today</span>
<span>Attendance</span>
</a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:bg-surface-container-highest transition-all duration-200 ease-in-out group" href="{{ route('admin.fees') }}">
<span class="material-symbols-outlined text-[20px] opacity-80 group-hover:opacity-100">payments</span>
<span>Fees</span>
</a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:bg-surface-container-highest transition-all duration-200 ease-in-out group" href="{{ route('teacher.assignments') }}">
<span class="material-symbols-outlined text-[20px] opacity-80 group-hover:opacity-100">assignment</span>
<span>Assignments</span>
</a>
<!-- Injected active state conceptually matching 'Notifications' intent -->
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-secondary-container text-on-secondary-container font-bold transition-all duration-200 ease-in-out relative overflow-hidden group" href="#">
<div class="absolute inset-0 bg-primary/10 opacity-0 group-hover:opacity-100 transition-opacity"></div>
<div class="absolute left-0 top-0 bottom-0 w-1 bg-primary"></div>
<span class="material-symbols-outlined text-[20px] relative z-10" style="font-variation-settings: 'FILL' 1;">notifications</span>
<span class="relative z-10">Notifications</span>
</a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:bg-surface-container-highest transition-all duration-200 ease-in-out group" href="{{ route('ai.assistant') }}">
<span class="material-symbols-outlined text-[20px] opacity-80 group-hover:opacity-100">smart_toy</span>
<span>AI Assistant</span>
</a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:bg-surface-container-highest transition-all duration-200 ease-in-out group" href="{{ route('admin.reports') }}">
<span class="material-symbols-outlined text-[20px] opacity-80 group-hover:opacity-100">assessment</span>
<span>Reports</span>
</a>
<a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-on-surface-variant hover:bg-surface-container-high hover:bg-surface-container-highest transition-all duration-200 ease-in-out group mt-auto" href="{{ route('admin.settings') }}">
<span class="material-symbols-outlined text-[20px] opacity-80 group-hover:opacity-100">settings</span>
<span>Settings</span>
</a>
</div>
</nav>
<!-- Main Content Area -->
<main class="flex-1 ml-0 md:ml-64 flex flex-col h-full overflow-hidden bg-[#0F0F1A] relative">
<!-- Header -->
<header class="h-20 shrink-0 border-b border-white/5 bg-[#0F0F1A]/80 backdrop-blur-md px-8 flex items-center justify-between z-10">
<div>
<h2 class="font-display-sm text-display-sm text-on-surface">Notification Center</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Multi-channel communication hub</p>
</div>
<!-- TopNavBar styled trailing icons -->
<div class="flex items-center gap-4 text-on-surface-variant">
<button class="p-2 rounded-full hover:bg-surface-variant transition-colors cursor-pointer active:scale-95 text-on-surface-variant">
<span class="material-symbols-outlined">search</span>
</button>
<div class="w-px h-6 bg-outline-variant mx-2"></div>
<button class="p-2 rounded-full hover:bg-surface-variant transition-colors cursor-pointer active:scale-95 text-primary relative">
<span class="absolute top-2 right-2 w-2 h-2 bg-error rounded-full animate-pulse"></span>
<span class="material-symbols-outlined">notifications</span>
</button>
<button class="p-2 rounded-full hover:bg-surface-variant transition-colors cursor-pointer active:scale-95">
<span class="material-symbols-outlined">help</span>
</button>
<div class="w-8 h-8 rounded-full bg-surface-container-high border border-outline-variant overflow-hidden cursor-pointer ml-2">
<img class="w-full h-full object-cover" data-alt="A stylized geometric user avatar featuring a glowing indigo core set against a deep obsidian background, minimalist sci-fi digital art style, perfect symmetrical framing." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDnZLR4cZvmVKBE1C_xyfs-73vcvImRlh5c52OnzVcyCVrX4D59oA03Q4HpalGQcdZuKSnHFHOLY6LOUIldUBypBBEifwRiHhYb4UpRwipBxhoG3VMBCchsc4WCJhrtSwFdGffO9tIa1oRaaf11YvzubagXbNX93eBFuCiXP1xo8w87vPDfQX6y6tlds6JFOoaQzXsazYPT1JMI4r6Mwn4YjU4Pmi9gjM_fj_MR5hLeeQGwTm3xPSse3VmAagyRGq92Kr3R_JmImUs"/>
</div>
</div>
</header>
<!-- Layout Grid -->
<div class="flex-1 flex flex-col lg:flex-row overflow-hidden p-6 gap-6">
<!-- LEFT PANEL: Compose Notification -->
<div class="w-full lg:w-[35%] flex flex-col gap-4 h-full">
<div class="glass-panel rounded-lg flex-1 flex flex-col overflow-hidden shadow-lg relative">
<!-- Subtle top highlight for depth -->
<div class="absolute top-0 left-0 right-0 h-[1px] bg-white/10"></div>
<div class="p-5 border-b border-white/5 bg-surface-container-lowest/50 shrink-0">
<h3 class="font-headline-md text-headline-md text-on-surface flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[20px]">edit_square</span>
                            Compose
                        </h3>
</div>
<div class="p-5 flex-1 overflow-y-auto custom-scrollbar flex flex-col gap-6">
<!-- Channels -->
<div class="space-y-2">
<label class="font-label-mono text-label-mono text-on-surface-variant uppercase tracking-wider">Channel</label>
<div class="flex gap-2">
<button class="flex-1 py-2 px-3 rounded-DEFAULT border border-primary bg-primary/10 text-primary flex items-center justify-center gap-2 active-glow transition-all">
<span class="material-symbols-outlined text-[18px]">mail</span>
<span class="font-body-sm text-body-sm font-medium">Email</span>
</button>
<button class="flex-1 py-2 px-3 rounded-DEFAULT border border-outline-variant bg-surface-container-lowest text-on-surface-variant hover:bg-surface-variant transition-all flex items-center justify-center gap-2">
<span class="material-symbols-outlined text-[18px]">sms</span>
<span class="font-body-sm text-body-sm">SMS</span>
</button>
<button class="flex-1 py-2 px-3 rounded-DEFAULT border border-outline-variant bg-surface-container-lowest text-on-surface-variant hover:bg-surface-variant transition-all flex items-center justify-center gap-2">
<span class="material-symbols-outlined text-[18px]">chat</span>
<span class="font-body-sm text-body-sm">App</span>
</button>
</div>
</div>
<!-- Audience -->
<div class="space-y-2">
<label class="font-label-mono text-label-mono text-on-surface-variant uppercase tracking-wider">Target Audience</label>
<div class="relative">
<select class="input-dark appearance-none pr-10 cursor-pointer">
<option>Specific Batch</option>
<option>All Students</option>
<option>Specific Course</option>
<option>All Teachers</option>
<option>Individual User</option>
</select>
<span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none text-on-surface-variant text-[20px]">expand_more</span>
</div>
<!-- Conditional Batch Select -->
<div class="relative mt-2">
<select class="input-dark appearance-none pr-10 cursor-pointer bg-surface-container-lowest border-dashed">
<option>Select Batch...</option>
<option>Batch 2024 - A</option>
<option>Batch 2024 - B</option>
</select>
<span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none text-on-surface-variant text-[20px]">expand_more</span>
</div>
</div>
<!-- Message Setup -->
<div class="space-y-4 border-t border-white/5 pt-4">
<div class="space-y-2">
<label class="font-label-mono text-label-mono text-on-surface-variant uppercase tracking-wider flex justify-between">
                                    Subject
                                    <span class="text-error font-normal">*</span>
</label>
<input class="input-dark" placeholder="Enter notification title..." type="text"/>
</div>
<div class="space-y-2 flex flex-col h-48">
<label class="font-label-mono text-label-mono text-on-surface-variant uppercase tracking-wider">Message Body</label>
<div class="border border-outline-variant rounded-DEFAULT bg-surface-container-lowest flex flex-col flex-1 overflow-hidden focus-within:border-primary focus-within:ring-1 focus-within:ring-primary transition-all">
<!-- Toolbar -->
<div class="bg-surface-container border-b border-outline-variant p-1.5 flex gap-1 shrink-0">
<button class="w-7 h-7 flex items-center justify-center rounded hover:bg-surface-variant text-on-surface-variant transition-colors"><span class="material-symbols-outlined text-[16px]">format_bold</span></button>
<button class="w-7 h-7 flex items-center justify-center rounded hover:bg-surface-variant text-on-surface-variant transition-colors"><span class="material-symbols-outlined text-[16px]">format_italic</span></button>
<div class="w-px h-4 bg-outline-variant my-auto mx-1"></div>
<button class="w-7 h-7 flex items-center justify-center rounded hover:bg-surface-variant text-on-surface-variant transition-colors"><span class="material-symbols-outlined text-[16px]">link</span></button>
<button class="w-7 h-7 flex items-center justify-center rounded hover:bg-surface-variant text-on-surface-variant transition-colors"><span class="material-symbols-outlined text-[16px]">sentiment_satisfied</span></button>
</div>
<textarea class="flex-1 w-full bg-transparent border-none resize-none text-body-sm font-body-sm text-on-surface p-3 focus:ring-0" placeholder="Type your message here... You can use {{Name}} for personalization."></textarea>
</div>
<div class="flex justify-between items-center mt-1">
<button class="text-primary font-body-sm text-body-sm flex items-center gap-1 hover:underline">
<span class="material-symbols-outlined text-[16px]">attach_file</span> Attach File
                                    </button>
<span class="font-label-mono text-[10px] text-on-surface-variant">0/500</span>
</div>
</div>
</div>
<!-- Priority & Schedule -->
<div class="grid grid-cols-2 gap-4 border-t border-white/5 pt-4">
<div class="space-y-2">
<label class="font-label-mono text-label-mono text-on-surface-variant uppercase tracking-wider">Priority</label>
<div class="relative">
<select class="input-dark appearance-none pr-10 pl-8 cursor-pointer">
<option>Normal</option>
<option>High</option>
<option>Urgent</option>
</select>
<div class="absolute left-3 top-1/2 -translate-y-1/2 w-2 h-2 rounded-full bg-tertiary pointer-events-none"></div>
<span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none text-on-surface-variant text-[20px]">expand_more</span>
</div>
</div>
<div class="space-y-2">
<label class="font-label-mono text-label-mono text-on-surface-variant uppercase tracking-wider">Schedule</label>
<div class="relative flex items-center bg-surface-container-high rounded-DEFAULT border border-outline-variant h-[38px] p-1">
<div class="w-1/2 h-full bg-surface-variant rounded flex items-center justify-center text-body-sm font-medium shadow-sm">Now</div>
<div class="w-1/2 h-full rounded flex items-center justify-center text-body-sm text-on-surface-variant cursor-pointer hover:text-on-surface">Later</div>
</div>
</div>
</div>
</div>
<!-- Footer Actions -->
<div class="p-5 border-t border-white/5 bg-surface-container-lowest/80 shrink-0 flex gap-3">
<button class="px-4 py-2 rounded-DEFAULT border border-outline-variant text-on-surface font-body-sm font-medium hover:bg-surface-variant transition-colors flex-1 flex justify-center items-center gap-2">
<span class="material-symbols-outlined text-[18px]">visibility</span> Preview
                        </button>
<button class="px-4 py-2 rounded-DEFAULT bg-primary text-on-primary font-body-sm font-bold hover:bg-primary-fixed transition-colors flex-[2] flex justify-center items-center gap-2 shadow-[inset_0_1px_0_rgba(255,255,255,0.4),0_2px_8px_rgba(192,193,255,0.2)]">
<span class="material-symbols-outlined text-[18px]">send</span> Send Now
                        </button>
</div>
</div>
</div>
<!-- MAIN PANEL: Feed & History -->
<div class="w-full lg:w-[65%] flex flex-col h-full overflow-hidden">
<!-- Tab Navigation (Bento Header) -->
<div class="glass-panel rounded-lg p-2 flex gap-1 mb-4 shrink-0 overflow-x-auto custom-scrollbar">
<button class="px-5 py-2 rounded-DEFAULT bg-surface-variant text-on-surface font-body-sm font-medium whitespace-nowrap active-glow transition-all shadow-[0_2px_8px_rgba(0,0,0,0.2)]">Sent History</button>
<button class="px-5 py-2 rounded-DEFAULT text-on-surface-variant font-body-sm hover:bg-surface-container-high transition-colors whitespace-nowrap">Scheduled <span class="bg-primary/20 text-primary px-1.5 py-0.5 rounded text-[10px] ml-1">3</span></button>
<button class="px-5 py-2 rounded-DEFAULT text-on-surface-variant font-body-sm hover:bg-surface-container-high transition-colors whitespace-nowrap">Templates</button>
<button class="px-5 py-2 rounded-DEFAULT text-on-surface-variant font-body-sm hover:bg-surface-container-high transition-colors whitespace-nowrap flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">bolt</span> Automations
                    </button>
</div>
<!-- Table Container -->
<div class="glass-panel rounded-lg flex-1 flex flex-col overflow-hidden shadow-lg relative">
<div class="absolute top-0 left-0 right-0 h-[1px] bg-white/10"></div>
<!-- Table Header Controls -->
<div class="p-4 border-b border-white/5 flex justify-between items-center bg-surface-container-lowest/50">
<div class="relative w-64">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">search</span>
<input class="input-dark pl-9 h-9" placeholder="Search broadcasts..." type="text"/>
</div>
<button class="p-1.5 rounded border border-outline-variant text-on-surface-variant hover:bg-surface-variant transition-colors">
<span class="material-symbols-outlined text-[20px]">filter_list</span>
</button>
</div>
<!-- Main Table -->
<div class="flex-1 overflow-auto custom-scrollbar">
<table class="w-full text-left border-collapse">
<thead class="sticky top-0 bg-[#161625] z-10 shadow-[0_1px_0_rgba(255,255,255,0.05)]">
<tr>
<th class="py-3 px-4 font-label-mono text-label-mono text-on-surface-variant uppercase tracking-wider w-1/3">Campaign</th>
<th class="py-3 px-4 font-label-mono text-label-mono text-on-surface-variant uppercase tracking-wider">Target</th>
<th class="py-3 px-4 font-label-mono text-label-mono text-on-surface-variant uppercase tracking-wider">Metrics</th>
<th class="py-3 px-4 font-label-mono text-label-mono text-on-surface-variant uppercase tracking-wider">Date</th>
<th class="py-3 px-4 font-label-mono text-label-mono text-on-surface-variant uppercase tracking-wider text-right">Status</th>
</tr>
</thead>
<tbody class="divide-y divide-white/5 font-body-sm text-body-sm">
<!-- Row 1 -->
<tr class="hover:bg-white/[0.02] transition-colors group">
<td class="py-3 px-4">
<div class="flex flex-col relative pl-4 priority-bar-urgent">
<span class="font-medium text-on-surface truncate pr-4">Final Semester Exam Schedule Update</span>
<div class="flex items-center gap-2 mt-1">
<div class="flex bg-surface-container-lowest rounded px-1 py-0.5 border border-white/5">
<span class="material-symbols-outlined text-[12px] text-primary">mail</span>
<span class="material-symbols-outlined text-[12px] text-primary ml-1">sms</span>
</div>
<span class="text-on-surface-variant text-[11px]">By Admin</span>
</div>
</div>
</td>
<td class="py-3 px-4">
<span class="bg-surface-container-high px-2 py-1 rounded text-on-surface text-[12px]">All Students</span>
</td>
<td class="py-3 px-4">
<div class="flex flex-col gap-1">
<div class="flex items-center justify-between text-[11px] w-24">
<span class="text-on-surface-variant">Delivered</span>
<span class="text-[#4ade80]">99.2%</span>
</div>
<div class="w-24 h-1 bg-surface-container-highest rounded-full overflow-hidden">
<div class="h-full bg-[#4ade80]" style="width: 99.2%"></div>
</div>
</div>
</td>
<td class="py-3 px-4 text-on-surface-variant whitespace-nowrap">Today, 09:41</td>
<td class="py-3 px-4 text-right">
<span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-[#4ade80]/10 text-[#4ade80] border border-[#4ade80]/20">
                                            Completed
                                        </span>
</td>
</tr>
<!-- Row 2 -->
<tr class="hover:bg-white/[0.02] transition-colors group">
<td class="py-3 px-4">
<div class="flex flex-col relative pl-4 priority-bar-normal">
<span class="font-medium text-on-surface truncate pr-4">Monthly Fee Reminder - Batch A</span>
<div class="flex items-center gap-2 mt-1">
<div class="flex bg-surface-container-lowest rounded px-1 py-0.5 border border-white/5">
<span class="material-symbols-outlined text-[12px] text-primary">mail</span>
</div>
<span class="text-on-surface-variant text-[11px]">Automated</span>
</div>
</div>
</td>
<td class="py-3 px-4">
<span class="bg-surface-container-high px-2 py-1 rounded text-on-surface text-[12px]">Parents - Batch A</span>
</td>
<td class="py-3 px-4">
<div class="flex flex-col gap-1">
<div class="flex items-center justify-between text-[11px] w-24">
<span class="text-on-surface-variant">Delivered</span>
<span class="text-[#4ade80]">94.5%</span>
</div>
<div class="w-24 h-1 bg-surface-container-highest rounded-full overflow-hidden">
<div class="h-full bg-[#4ade80]" style="width: 94.5%"></div>
</div>
</div>
</td>
<td class="py-3 px-4 text-on-surface-variant whitespace-nowrap">Yesterday, 14:00</td>
<td class="py-3 px-4 text-right">
<span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-[#4ade80]/10 text-[#4ade80] border border-[#4ade80]/20">
                                            Completed
                                        </span>
</td>
</tr>
<!-- Row 3 -->
<tr class="hover:bg-white/[0.02] transition-colors group">
<td class="py-3 px-4">
<div class="flex flex-col relative pl-4 priority-bar-high">
<span class="font-medium text-on-surface truncate pr-4">System Maintenance Downtime</span>
<div class="flex items-center gap-2 mt-1">
<div class="flex bg-surface-container-lowest rounded px-1 py-0.5 border border-white/5">
<span class="material-symbols-outlined text-[12px] text-primary">chat</span>
</div>
<span class="text-on-surface-variant text-[11px]">By Admin</span>
</div>
</div>
</td>
<td class="py-3 px-4">
<span class="bg-surface-container-high px-2 py-1 rounded text-on-surface text-[12px]">All Users</span>
</td>
<td class="py-3 px-4">
<div class="flex flex-col gap-1">
<div class="flex items-center justify-between text-[11px] w-24">
<span class="text-on-surface-variant">Delivered</span>
<span class="text-secondary">42.1%</span>
</div>
<div class="w-24 h-1 bg-surface-container-highest rounded-full overflow-hidden">
<div class="h-full bg-secondary" style="width: 42.1%"></div>
</div>
</div>
</td>
<td class="py-3 px-4 text-on-surface-variant whitespace-nowrap">Oct 24, 08:30</td>
<td class="py-3 px-4 text-right">
<span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-secondary/10 text-secondary border border-secondary/20">
                                            Sending...
                                        </span>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Table Footer Pagination -->
<div class="p-3 border-t border-white/5 flex justify-between items-center bg-surface-container-lowest/30 shrink-0">
<span class="text-body-sm text-on-surface-variant">Showing 1-3 of 156 broadcasts</span>
<div class="flex gap-1">
<button class="w-8 h-8 rounded border border-outline-variant flex items-center justify-center text-on-surface-variant hover:bg-surface-variant disabled:opacity-50"><span class="material-symbols-outlined text-[18px]">chevron_left</span></button>
<button class="w-8 h-8 rounded border border-outline-variant flex items-center justify-center text-on-surface-variant hover:bg-surface-variant"><span class="material-symbols-outlined text-[18px]">chevron_right</span></button>
</div>
</div>
</div>
</div>
</div>
</main>
</body></html>