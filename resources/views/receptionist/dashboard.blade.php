<!DOCTYPE html>

<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Creatix ERP - Dashboard</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&amp;family=Poppins:wght@600&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "outline-variant": "#464554",
                        "on-surface-variant": "#c7c4d7",
                        "surface-container-low": "#1b1a26",
                        "on-tertiary-fixed": "#2a1700",
                        "on-primary-fixed-variant": "#2f2ebe",
                        "surface-container": "#1f1e2a",
                        "on-tertiary": "#472a00",
                        "surface": "#12121d",
                        "on-primary-container": "#0d0096",
                        "background": "#12121d",
                        "primary": "#c0c1ff",
                        "secondary-container": "#00a572",
                        "primary-fixed-dim": "#c0c1ff",
                        "secondary": "#4edea3",
                        "tertiary-container": "#ca8100",
                        "on-surface": "#e3e0f1",
                        "surface-dim": "#12121d",
                        "tertiary-fixed": "#ffddb8",
                        "on-tertiary-container": "#3e2400",
                        "primary-container": "#8083ff",
                        "on-tertiary-fixed-variant": "#653e00",
                        "on-background": "#e3e0f1",
                        "outline": "#908fa0",
                        "surface-container-lowest": "#0d0d18",
                        "tertiary-fixed-dim": "#ffb95f",
                        "on-primary": "#1000a9",
                        "surface-container-high": "#292935",
                        "surface-container-highest": "#343440",
                        "primary-fixed": "#e1e0ff",
                        "surface-tint": "#c0c1ff",
                        "on-primary-fixed": "#07006c",
                        "on-secondary-fixed": "#002113",
                        "on-error": "#690005",
                        "inverse-surface": "#e3e0f1",
                        "on-secondary": "#003824",
                        "secondary-fixed": "#6ffbbe",
                        "secondary-fixed-dim": "#4edea3",
                        "on-secondary-container": "#00311f",
                        "surface-variant": "#343440",
                        "inverse-on-surface": "#302f3b",
                        "tertiary": "#ffb95f",
                        "surface-bright": "#383845",
                        "error-container": "#93000a",
                        "on-secondary-fixed-variant": "#005236",
                        "inverse-primary": "#494bd6",
                        "on-error-container": "#ffdad6",
                        "error": "#ffb4ab",
                        "accent-indigo": "#6366F1",
                        "accent-success": "#10B981",
                        "accent-warning": "#F59E0B"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "container-padding": "24px",
                        "topbar-height": "64px",
                        "sidebar-width": "280px",
                        "stack-lg": "32px",
                        "stack-sm": "8px",
                        "gutter": "16px",
                        "stack-md": "16px"
                    },
                    "fontFamily": {
                        "body-lg": ["Inter"],
                        "data-mono": ["Inter"],
                        "label-sm": ["Inter"],
                        "headline-md": ["Poppins"],
                        "headline-lg": ["Poppins"],
                        "body-md": ["Inter"],
                        "headline-lg-mobile": ["Poppins"]
                    },
                    "fontSize": {
                        "body-lg": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
                        "data-mono": ["14px", { "lineHeight": "20px", "fontWeight": "600" }],
                        "label-sm": ["12px", { "lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "500" }],
                        "headline-md": ["20px", { "lineHeight": "28px", "fontWeight": "600" }],
                        "headline-lg": ["32px", { "lineHeight": "40px", "letterSpacing": "-0.02em", "fontWeight": "600" }],
                        "body-md": ["14px", { "lineHeight": "20px", "fontWeight": "400" }],
                        "headline-lg-mobile": ["24px", { "lineHeight": "32px", "letterSpacing": "-0.01em", "fontWeight": "600" }]
                    }
                }
            }
        }
    </script>
<style>
        body { background-color: #0F0F1A; }
        .glass-card {
            background-color: #1E1E2E;
            border-radius: 0.5rem;
        }
        .status-pill-success {
            background-color: rgba(16, 185, 129, 0.1);
            color: #10B981;
        }
        .status-pill-warning {
            background-color: rgba(245, 158, 11, 0.1);
            color: #F59E0B;
        }
        .status-pill-neutral {
            background-color: rgba(199, 196, 215, 0.1);
            color: #c7c4d7;
        }
    </style>
</head>
<body class="text-on-surface antialiased flex bg-background">
<!-- SideNavBar -->
<nav class="bg-surface-container dark:bg-surface-container w-[280px] h-screen fixed left-0 top-0 flex flex-col h-full py-stack-md px-stack-md border-r border-surface-container-high z-20">
<div class="mb-stack-lg px-4 flex items-center gap-3">
<div class="w-10 h-10 bg-primary/20 rounded-lg flex items-center justify-center text-primary font-headline-md">C</div>
<div>
<h1 class="font-headline-md text-headline-md font-bold text-primary dark:text-primary leading-tight">Creatix ERP</h1>
<p class="font-label-sm text-label-sm text-on-surface-variant">Enterprise Resource Planning</p>
</div>
</div>
<ul class="flex-1 space-y-2 font-body-md text-body-md overflow-y-auto">
<li>
<a class="flex items-center gap-3 px-4 py-3 rounded-lg bg-primary/10 text-primary font-bold border-r-4 border-primary transition-all duration-200 ease-in-out" href="{{ route('login') }}">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">dashboard</span>
                    Dashboard
                </a>
</li>
<li>
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-on-surface-variant hover:bg-surface-container-high transition-colors transition-all duration-200 ease-in-out" href="#">
<span class="material-symbols-outlined">person_search</span>
                    Walk-In Inquiries
                </a>
</li>
<li>
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-on-surface-variant hover:bg-surface-container-high transition-colors transition-all duration-200 ease-in-out" href="#">
<span class="material-symbols-outlined">school</span>
                    Student Enrollment
                </a>
</li>
<li>
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-on-surface-variant hover:bg-surface-container-high transition-colors transition-all duration-200 ease-in-out" href="#">
<span class="material-symbols-outlined">payments</span>
                    Fee Collection
                </a>
</li>
<li>
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-on-surface-variant hover:bg-surface-container-high transition-colors transition-all duration-200 ease-in-out" href="#">
<span class="material-symbols-outlined">group</span>
                    Visitor Log
                </a>
</li>
<li>
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-on-surface-variant hover:bg-surface-container-high transition-colors transition-all duration-200 ease-in-out" href="#">
<span class="material-symbols-outlined">call</span>
                    Call Log
                </a>
</li>
<li>
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-on-surface-variant hover:bg-surface-container-high transition-colors transition-all duration-200 ease-in-out" href="#">
<span class="material-symbols-outlined">calendar_month</span>
                    Appointments
                </a>
</li>
<li>
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-on-surface-variant hover:bg-surface-container-high transition-colors transition-all duration-200 ease-in-out" href="#">
<span class="material-symbols-outlined">campaign</span>
                    Notices &amp; Circulars
                </a>
</li>
<li>
<a class="flex items-center gap-3 px-4 py-3 rounded-lg text-on-surface-variant hover:bg-surface-container-high transition-colors transition-all duration-200 ease-in-out mt-8 border-t border-surface-container-high pt-4" href="#">
<span class="material-symbols-outlined">account_circle</span>
                    Profile
                </a>
</li>
</ul>
</nav>
<!-- Main Content Wrapper -->
<div class="ml-[280px] w-full flex flex-col min-h-screen">
<!-- TopAppBar -->
<header class="bg-surface dark:bg-surface h-[64px] fixed top-0 right-0 z-10 border-b border-outline-variant flex items-center justify-between w-[calc(100%-280px)] px-container-padding transition-colors">
<div class="flex items-center gap-4 text-on-surface-variant">
<span class="font-headline-md text-headline-md font-bold text-primary dark:text-primary">Creatix ERP</span>
</div>
<div class="flex items-center gap-6">
<div class="flex items-center gap-4 text-on-surface-variant">
<button class="hover:bg-surface-container-low transition-colors p-2 rounded-full cursor-pointer active:scale-95">
<span class="material-symbols-outlined">schedule</span>
</button>
<button class="hover:bg-surface-container-low transition-colors p-2 rounded-full cursor-pointer active:scale-95 relative">
<span class="material-symbols-outlined">notifications</span>
<span class="absolute top-1 right-1 w-2 h-2 bg-error rounded-full"></span>
</button>
</div>
<div class="flex items-center gap-3 border-l border-outline-variant pl-6 cursor-pointer active:scale-95 hover:bg-surface-container-low transition-colors p-2 rounded-lg">
<div class="text-right">
<div class="font-body-md text-body-md font-bold text-on-surface">Sneha Patel</div>
<div class="font-label-sm text-label-sm text-on-surface-variant">Receptionist</div>
</div>
<img alt="Sneha Patel" class="w-10 h-10 rounded-full object-cover border border-outline-variant" data-alt="A professional headshot of a young Indian woman, Sneha Patel, working as a receptionist. She is smiling warmly in a modern office environment with soft, cool lighting. The aesthetic is corporate and polished." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCKcUA4bcyRUMZhUynqxVCYrC0GuAqharjjWsywNbB41DkWqt1foOxYXLMKY-SdbYOvTEN6oP5VPp3Qs7pUu4VOexh3mvXvtCRocYPmmy6RThCF0qETimqCGi7tRMECWdByDjHLPfuIGkmMJsyWigEOb_c_VpHvlCToZzm8hLlEd9BcrW1L-p0uRG7r02vIZtJTgKTd9npHSleTatyuN6W_BauYxcEo4reMB7whSfH-MpVq66QE6he-1hPaEvmGER6MYkf2uZSZOjw"/>
</div>
</div>
</header>
<!-- Page Content -->
<main class="mt-[64px] p-container-padding flex-1">
<!-- Header -->
<div class="mb-stack-lg">
<h2 class="font-headline-lg text-headline-lg text-on-surface mb-2">Good Morning, Sneha!</h2>
<p class="font-body-md text-body-md text-on-surface-variant">Here is your daily overview for front desk operations.</p>
</div>
<!-- Hero Stats -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter mb-stack-lg">
<div class="glass-card p-6 border border-surface-container-high hover:bg-surface-container-high transition-colors">
<div class="flex items-center gap-3 mb-3 text-on-surface-variant">
<span class="material-symbols-outlined text-primary">person_search</span>
<span class="font-label-sm text-label-sm uppercase tracking-wider">Walk-In Inquiries</span>
</div>
<div class="font-headline-lg text-headline-lg text-on-surface">12</div>
<div class="font-label-sm text-label-sm text-on-surface-variant mt-2">Today</div>
</div>
<div class="glass-card p-6 border border-surface-container-high hover:bg-surface-container-high transition-colors">
<div class="flex items-center gap-3 mb-3 text-on-surface-variant">
<span class="material-symbols-outlined text-accent-success">payments</span>
<span class="font-label-sm text-label-sm uppercase tracking-wider">Fees Collected</span>
</div>
<div class="font-headline-lg text-headline-lg text-accent-success">Rs. 45,000</div>
<div class="font-label-sm text-label-sm text-on-surface-variant mt-2">Today</div>
</div>
<div class="glass-card p-6 border border-surface-container-high hover:bg-surface-container-high transition-colors">
<div class="flex items-center gap-3 mb-3 text-on-surface-variant">
<span class="material-symbols-outlined text-primary">school</span>
<span class="font-label-sm text-label-sm uppercase tracking-wider">New Enrollments</span>
</div>
<div class="font-headline-lg text-headline-lg text-on-surface">7</div>
<div class="font-label-sm text-label-sm text-on-surface-variant mt-2">This Week</div>
</div>
<div class="glass-card p-6 border border-surface-container-high hover:bg-surface-container-high transition-colors ring-1 ring-accent-warning/30">
<div class="flex items-center gap-3 mb-3 text-on-surface-variant">
<span class="material-symbols-outlined text-accent-warning">call</span>
<span class="font-label-sm text-label-sm uppercase tracking-wider text-accent-warning">Pending Follow-ups</span>
</div>
<div class="font-headline-lg text-headline-lg text-accent-warning">5</div>
<div class="font-label-sm text-label-sm text-accent-warning/70 mt-2">Require immediate action</div>
</div>
</div>
<!-- 3-Column Grid Layout -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter items-start">
<!-- Main Content (Left & Middle Columns) -->
<div class="lg:col-span-2 space-y-stack-lg">
<!-- Today's Walk-In Inquiries Table -->
<div class="glass-card overflow-hidden border border-surface-container-high">
<div class="p-6 border-b border-surface-container-high flex justify-between items-center bg-surface-container-low">
<h3 class="font-headline-md text-headline-md text-on-surface">Today's Walk-In Inquiries</h3>
<button class="font-label-sm text-label-sm text-primary hover:text-primary-fixed transition-colors">View All</button>
</div>
<div class="overflow-x-auto">
<table class="w-full text-left border-collapse">
<thead>
<tr class="border-b border-surface-container-high bg-surface-container-low/50">
<th class="p-4 font-label-sm text-label-sm text-on-surface-variant font-medium">Time</th>
<th class="p-4 font-label-sm text-label-sm text-on-surface-variant font-medium">Visitor Name</th>
<th class="p-4 font-label-sm text-label-sm text-on-surface-variant font-medium">Course</th>
<th class="p-4 font-label-sm text-label-sm text-on-surface-variant font-medium">Status</th>
<th class="p-4 font-label-sm text-label-sm text-on-surface-variant font-medium text-right">Actions</th>
</tr>
</thead>
<tbody class="font-body-md text-body-md text-on-surface divide-y divide-surface-container-high">
<tr class="hover:bg-surface-container-high/50 transition-colors">
<td class="p-4 text-on-surface-variant">09:15 AM</td>
<td class="p-4">
<div class="font-medium">Rahul Sharma</div>
<div class="text-sm text-on-surface-variant">+91 98765 43210</div>
</td>
<td class="p-4">B.Tech CS</td>
<td class="p-4">
<span class="inline-block px-2 py-1 rounded-full font-label-sm text-label-sm status-pill-success">Converted</span>
</td>
<td class="p-4 text-right">
<div class="flex justify-end gap-2 text-on-surface-variant">
<button class="p-1.5 hover:bg-surface-container-highest rounded transition-colors" title="Call"><span class="material-symbols-outlined text-sm">call</span></button>
<button class="p-1.5 hover:bg-surface-container-highest rounded transition-colors" title="Add Note"><span class="material-symbols-outlined text-sm">note_add</span></button>
</div>
</td>
</tr>
<tr class="hover:bg-surface-container-high/50 transition-colors">
<td class="p-4 text-on-surface-variant">10:30 AM</td>
<td class="p-4">
<div class="font-medium">Priya Singh</div>
<div class="text-sm text-on-surface-variant">+91 87654 32109</div>
</td>
<td class="p-4">MBA</td>
<td class="p-4">
<span class="inline-block px-2 py-1 rounded-full font-label-sm text-label-sm status-pill-warning">Pending</span>
</td>
<td class="p-4 text-right">
<div class="flex justify-end gap-2">
<button class="bg-accent-indigo text-white px-3 py-1.5 rounded font-label-sm text-label-sm hover:bg-accent-indigo/90 transition-colors">Convert</button>
<button class="p-1.5 text-on-surface-variant hover:bg-surface-container-highest rounded transition-colors" title="Add Note"><span class="material-symbols-outlined text-sm">note_add</span></button>
</div>
</td>
</tr>
<tr class="hover:bg-surface-container-high/50 transition-colors">
<td class="p-4 text-on-surface-variant">11:45 AM</td>
<td class="p-4">
<div class="font-medium">Amit Patel</div>
<div class="text-sm text-on-surface-variant">+91 76543 21098</div>
</td>
<td class="p-4">BBA</td>
<td class="p-4">
<span class="inline-block px-2 py-1 rounded-full font-label-sm text-label-sm status-pill-neutral">Callback</span>
</td>
<td class="p-4 text-right">
<div class="flex justify-end gap-2 text-on-surface-variant">
<button class="p-1.5 hover:bg-surface-container-highest rounded transition-colors" title="Call"><span class="material-symbols-outlined text-sm">call</span></button>
<button class="p-1.5 hover:bg-surface-container-highest rounded transition-colors" title="Add Note"><span class="material-symbols-outlined text-sm">note_add</span></button>
</div>
</td>
</tr>
</tbody>
</table>
</div>
</div>
<!-- Pending Follow-up Calls -->
<div class="glass-card p-6 border border-surface-container-high border-l-4 border-l-accent-warning">
<div class="flex justify-between items-center mb-6">
<h3 class="font-headline-md text-headline-md text-on-surface flex items-center gap-2">
<span class="material-symbols-outlined text-accent-warning">warning</span>
                                Pending Follow-up Calls
                            </h3>
</div>
<div class="space-y-4">
<!-- List Item -->
<div class="bg-surface-container-low p-4 rounded-lg border border-surface-container-high flex flex-col md:flex-row gap-4 items-start md:items-center justify-between">
<div class="flex-1">
<div class="flex items-center gap-3 mb-1">
<span class="font-body-md text-body-md font-medium text-on-surface">Vikram Desai</span>
<span class="font-label-sm text-label-sm text-on-surface-variant bg-surface-container px-2 py-0.5 rounded">B.Com</span>
</div>
<div class="font-body-md text-body-md text-on-surface-variant mb-2">+91 99887 76655</div>
<div class="text-sm text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">schedule</span> Callback at 02:00 PM
                                    </div>
<input class="mt-3 w-full bg-surface-container border border-outline-variant rounded px-3 py-1.5 font-body-md text-body-md text-on-surface placeholder:text-on-surface-variant/50 focus:border-accent-indigo focus:ring-1 focus:ring-accent-indigo outline-none" placeholder="Add quick note..." type="text"/>
</div>
<div class="w-full md:w-auto flex flex-row md:flex-col gap-2">
<button class="flex-1 md:flex-none border border-outline-variant bg-transparent text-on-surface px-4 py-2 rounded-lg font-label-sm text-label-sm hover:bg-surface-container-high transition-colors flex items-center justify-center gap-2">
<span class="material-symbols-outlined text-[18px]">call</span> Call Now
                                    </button>
<button class="flex-1 md:flex-none bg-surface-container-high text-primary px-4 py-2 rounded-lg font-label-sm text-label-sm hover:bg-surface-container-highest transition-colors">
                                        Mark Called
                                    </button>
</div>
</div>
<!-- List Item -->
<div class="bg-surface-container-low p-4 rounded-lg border border-surface-container-high flex flex-col md:flex-row gap-4 items-start md:items-center justify-between">
<div class="flex-1">
<div class="flex items-center gap-3 mb-1">
<span class="font-body-md text-body-md font-medium text-on-surface">Neha Gupta</span>
<span class="font-label-sm text-label-sm text-on-surface-variant bg-surface-container px-2 py-0.5 rounded">M.Sc</span>
</div>
<div class="font-body-md text-body-md text-on-surface-variant mb-2">+91 88776 65544</div>
<div class="text-sm text-on-surface-variant flex items-center gap-1 text-accent-warning">
<span class="material-symbols-outlined text-[16px]">schedule</span> Overdue (11:00 AM)
                                    </div>
</div>
<div class="w-full md:w-auto flex flex-row md:flex-col gap-2">
<button class="flex-1 md:flex-none border border-outline-variant bg-transparent text-on-surface px-4 py-2 rounded-lg font-label-sm text-label-sm hover:bg-surface-container-high transition-colors flex items-center justify-center gap-2">
<span class="material-symbols-outlined text-[18px]">call</span> Call Now
                                    </button>
<button class="flex-1 md:flex-none bg-surface-container-high text-primary px-4 py-2 rounded-lg font-label-sm text-label-sm hover:bg-surface-container-highest transition-colors">
                                        Mark Called
                                    </button>
</div>
</div>
</div>
</div>
</div>
<!-- Right Panel (Sidebar-style) -->
<div class="space-y-stack-lg">
<!-- Quick Fee Collection -->
<div class="glass-card p-6 border border-surface-container-high">
<h3 class="font-headline-md text-headline-md text-on-surface mb-4 flex items-center gap-2">
<span class="material-symbols-outlined text-primary">payments</span>
                            Quick Fee Collection
                        </h3>
<div class="space-y-4">
<div class="relative">
<span class="material-symbols-outlined absolute left-3 top-2.5 text-on-surface-variant text-[20px]">search</span>
<input class="w-full bg-surface-container border border-outline-variant rounded-lg pl-10 pr-4 py-2 font-body-md text-body-md text-on-surface placeholder:text-on-surface-variant/50 focus:border-accent-indigo focus:ring-1 focus:ring-accent-indigo outline-none" placeholder="Search student by ID or Name..." type="text"/>
</div>
<div class="bg-surface-container-low p-4 rounded-lg border border-surface-container-high">
<div class="flex justify-between items-center mb-2">
<span class="font-label-sm text-label-sm text-on-surface-variant">Pending Amount</span>
<span class="font-data-mono text-data-mono text-on-surface">Rs. 15,000</span>
</div>
<div class="flex justify-between items-center mb-4">
<span class="font-label-sm text-label-sm text-on-surface-variant">Late Fees</span>
<span class="font-data-mono text-data-mono text-accent-warning">Rs. 500</span>
</div>
<div class="border-t border-surface-container-high pt-2 flex justify-between items-center">
<span class="font-body-md text-body-md font-medium text-on-surface">Total Due</span>
<span class="font-headline-md text-headline-md text-primary">Rs. 15,500</span>
</div>
</div>
<div class="flex gap-2">
<button class="flex-1 bg-surface-container-high border border-outline-variant text-on-surface py-2 rounded-lg font-label-sm text-label-sm hover:bg-surface-container-highest transition-colors active:border-primary">Cash</button>
<button class="flex-1 bg-primary/20 border border-primary text-primary py-2 rounded-lg font-label-sm text-label-sm transition-colors">UPI</button>
<button class="flex-1 bg-surface-container-high border border-outline-variant text-on-surface py-2 rounded-lg font-label-sm text-label-sm hover:bg-surface-container-highest transition-colors">Card</button>
</div>
<button class="w-full bg-accent-indigo text-white py-3 rounded-lg font-body-md text-body-md font-medium hover:bg-accent-indigo/90 transition-colors shadow-lg shadow-accent-indigo/20 flex items-center justify-center gap-2">
                                Collect Payment <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
</button>
</div>
</div>
<!-- Upcoming Appointments -->
<div class="glass-card p-6 border border-surface-container-high">
<div class="flex justify-between items-center mb-4">
<h3 class="font-headline-md text-headline-md text-on-surface flex items-center gap-2">
<span class="material-symbols-outlined text-primary">calendar_month</span>
                                Appointments
                            </h3>
</div>
<div class="space-y-3">
<div class="flex items-start gap-3 p-3 rounded-lg hover:bg-surface-container-low transition-colors border border-transparent hover:border-surface-container-high">
<div class="w-12 h-12 rounded bg-surface-container-high flex flex-col items-center justify-center shrink-0">
<span class="font-label-sm text-label-sm text-on-surface-variant leading-none">PM</span>
<span class="font-data-mono text-data-mono text-on-surface leading-none mt-1">02:30</span>
</div>
<div>
<div class="font-body-md text-body-md font-medium text-on-surface">Dr. Mehta</div>
<div class="text-sm text-on-surface-variant">Vendor Meeting</div>
<span class="inline-block px-2 py-0.5 mt-1 rounded text-xs bg-surface-container-high text-on-surface-variant">Waiting</span>
</div>
</div>
<div class="flex items-start gap-3 p-3 rounded-lg hover:bg-surface-container-low transition-colors border border-transparent hover:border-surface-container-high">
<div class="w-12 h-12 rounded bg-surface-container-high flex flex-col items-center justify-center shrink-0">
<span class="font-label-sm text-label-sm text-on-surface-variant leading-none">PM</span>
<span class="font-data-mono text-data-mono text-on-surface leading-none mt-1">04:00</span>
</div>
<div>
<div class="font-body-md text-body-md font-medium text-on-surface">Mr. Verma</div>
<div class="text-sm text-on-surface-variant">Parent Consultation</div>
<span class="inline-block px-2 py-0.5 mt-1 rounded text-xs bg-primary/10 text-primary">Scheduled</span>
</div>
</div>
</div>
</div>
<!-- Visitor Log (Compact) -->
<div class="glass-card p-6 border border-surface-container-high">
<div class="flex justify-between items-center mb-4">
<h3 class="font-headline-md text-headline-md text-on-surface flex items-center gap-2">
<span class="material-symbols-outlined text-primary">group</span>
                                Recent Visitors
                            </h3>
<button class="p-1 text-on-surface-variant hover:text-primary transition-colors"><span class="material-symbols-outlined text-[20px]">add</span></button>
</div>
<div class="space-y-3">
<div class="flex justify-between items-center border-b border-surface-container-high pb-2">
<div>
<div class="font-body-md text-body-md text-on-surface">Sanjay Das</div>
<div class="text-xs text-on-surface-variant">Delivery</div>
</div>
<span class="font-data-mono text-xs text-on-surface-variant">In: 11:30 AM</span>
</div>
<div class="flex justify-between items-center pb-2">
<div>
<div class="font-body-md text-body-md text-on-surface">Kiran Roy</div>
<div class="text-xs text-on-surface-variant">Guest Speaker</div>
</div>
<span class="font-data-mono text-xs text-on-surface-variant">In: 10:15 AM</span>
</div>
</div>
</div>
</div>
</div>
</main>
</div>
</body></html>