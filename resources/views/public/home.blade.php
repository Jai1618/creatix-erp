<!DOCTYPE html>

<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Creatix ERP - Manage Your Institute with AI-Powered Intelligence</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&amp;family=Inter:wght@400;500;600&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "outline-variant": "#c7c4d7",
                        "secondary-container": "#57dffe",
                        "secondary-fixed": "#acedff",
                        "tertiary-container": "#6a758a",
                        "primary": "#4648d4",
                        "on-secondary-fixed-variant": "#004e5c",
                        "primary-fixed-dim": "#c0c1ff",
                        "inverse-primary": "#c0c1ff",
                        "surface-container-low": "#eff4ff",
                        "on-tertiary-fixed-variant": "#3c475a",
                        "surface": "#f8f9ff",
                        "tertiary-fixed": "#d8e3fb",
                        "secondary": "#00687a",
                        "outline": "#767586",
                        "surface-tint": "#494bd6",
                        "on-background": "#0b1c30",
                        "on-surface": "#0b1c30",
                        "on-secondary-fixed": "#001f26",
                        "on-primary": "#ffffff",
                        "on-tertiary-fixed": "#111c2d",
                        "tertiary": "#515c71",
                        "on-surface-variant": "#464554",
                        "on-primary-fixed-variant": "#2f2ebe",
                        "on-primary-container": "#fffbff",
                        "surface-variant": "#d3e4fe",
                        "on-secondary-container": "#006172",
                        "surface-container": "#e5eeff",
                        "inverse-on-surface": "#eaf1ff",
                        "error": "#ba1a1a",
                        "on-primary-fixed": "#07006c",
                        "surface-bright": "#f8f9ff",
                        "error-container": "#ffdad6",
                        "primary-fixed": "#e1e0ff",
                        "on-error-container": "#93000a",
                        "on-tertiary-container": "#fefcff",
                        "on-secondary": "#ffffff",
                        "surface-container-highest": "#d3e4fe",
                        "surface-container-high": "#dce9ff",
                        "surface-container-lowest": "#ffffff",
                        "tertiary-fixed-dim": "#bcc7de",
                        "secondary-fixed-dim": "#4cd7f6",
                        "surface-dim": "#cbdbf5",
                        "inverse-surface": "#213145",
                        "primary-container": "#6063ee",
                        "background": "#f8f9ff",
                        "on-tertiary": "#ffffff",
                        "on-error": "#ffffff"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "container-max": "1280px",
                        "gutter": "24px",
                        "section-gap-md": "80px",
                        "section-gap-lg": "120px",
                        "margin-desktop": "48px",
                        "margin-mobile": "16px",
                        "stack-gap": "16px"
                    },
                    "fontFamily": {
                        "display-xl": ["Poppins"],
                        "label-md": ["Inter"],
                        "body-md": ["Inter"],
                        "body-lg": ["Inter"],
                        "headline-lg": ["Poppins"],
                        "display-xl-mobile": ["Poppins"],
                        "headline-lg-mobile": ["Poppins"],
                        "headline-md": ["Poppins"]
                    },
                    "fontSize": {
                        "display-xl": ["60px", { "lineHeight": "72px", "letterSpacing": "-0.02em", "fontWeight": "700" }],
                        "label-md": ["14px", { "lineHeight": "20px", "letterSpacing": "0.05em", "fontWeight": "600" }],
                        "body-md": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
                        "body-lg": ["18px", { "lineHeight": "28px", "fontWeight": "400" }],
                        "headline-lg": ["36px", { "lineHeight": "44px", "letterSpacing": "-0.01em", "fontWeight": "600" }],
                        "display-xl-mobile": ["40px", { "lineHeight": "48px", "letterSpacing": "-0.01em", "fontWeight": "700" }],
                        "headline-lg-mobile": ["28px", { "lineHeight": "36px", "fontWeight": "600" }],
                        "headline-md": ["24px", { "lineHeight": "32px", "fontWeight": "600" }]
                    }
                }
            }
        }
    </script>
<style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9ff; color: #0b1c30; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Poppins', sans-serif; }
        .ambient-shadow { box-shadow: 0px 10px 30px rgba(0, 0, 0, 0.04); }
        .hover-lift:hover { transform: translateY(-4px); box-shadow: 0px 15px 35px rgba(0, 0, 0, 0.06); }
        .glass-panel { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(12px); }
        .gradient-mesh { background: radial-gradient(circle at 10% 20%, rgba(96, 99, 238, 0.05) 0%, transparent 20%), radial-gradient(circle at 90% 80%, rgba(87, 223, 254, 0.05) 0%, transparent 20%); }
    </style>
</head>
<body class="bg-background text-on-background antialiased relative gradient-mesh overflow-x-hidden">
<!-- Top Navigation (Shared Component) -->
<nav class="fixed top-0 w-full z-50 bg-surface/80 dark:bg-surface-dim/80 backdrop-blur-md shadow-sm border-b border-outline-variant/30">
<div class="flex justify-between items-center px-gutter max-w-container-max mx-auto h-20">
<!-- Brand -->
<a class="text-headline-md font-headline-md font-bold text-primary dark:text-primary-fixed-dim hover:opacity-80 transition-opacity" href="#">
                Creatix ERP
            </a>
<!-- Navigation Links -->
<ul class="hidden md:flex space-x-8">
<li><a class="font-body-md text-body-md font-label-md text-label-md text-primary dark:text-primary-fixed-dim font-bold border-b-2 border-primary pb-1" href="#">Features</a></li>
<li><a class="font-body-md text-body-md font-label-md text-label-md text-on-surface-variant dark:text-on-surface-variant hover:text-primary transition-colors pb-1" href="#">Solutions</a></li>
<li><a class="font-body-md text-body-md font-label-md text-label-md text-on-surface-variant dark:text-on-surface-variant hover:text-primary transition-colors pb-1" href="#">Pricing</a></li>
<li><a class="font-body-md text-body-md font-label-md text-label-md text-on-surface-variant dark:text-on-surface-variant hover:text-primary transition-colors pb-1" href="#">About</a></li>
</ul>
<!-- Actions -->
<div class="hidden md:flex items-center space-x-4">
<a href="{{ route('login') }}" class="font-label-md text-label-md text-primary hover:bg-primary-container/10 transition-all duration-300 px-4 py-2 rounded-lg scale-95 active:scale-90 transition-transform flex items-center justify-center">
                    Login
                </a>
<a href="{{ route('login') }}" class="font-label-md text-label-md bg-primary text-on-primary hover:bg-primary/90 transition-all duration-300 px-6 py-2.5 rounded-lg shadow-sm hover:shadow-md scale-95 active:scale-90 transition-transform flex items-center justify-center">
                    Get Started
                </a>
</div>
<!-- Mobile Menu Toggle -->
<button class="md:hidden text-on-surface p-2">
<span class="material-symbols-outlined">menu</span>
</button>
</div>
</nav>
<!-- Hero Section -->
<section class="pt-32 pb-section-gap-md md:pt-40 md:pb-section-gap-lg px-gutter max-w-container-max mx-auto relative z-10">
<div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
<!-- Text Content -->
<div class="space-y-6 md:space-y-8">
<h1 class="font-display-xl-mobile text-display-xl-mobile md:font-display-xl md:text-display-xl text-on-surface">
                    Manage Your Institute with <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-secondary-container">AI-Powered Intelligence</span>
</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant max-w-lg">
                    The complete ERP solution for modern educational institutions. Streamline administration, empower educators, and enhance student success with our unified platform.
                </p>
<div class="flex flex-col sm:flex-row gap-4 pt-4">
<a href="{{ route('login') }}" class="font-label-md text-label-md bg-gradient-to-r from-primary to-primary/80 text-on-primary px-8 py-4 rounded-xl shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300 flex justify-center items-center gap-2">
                        Start Free Trial
                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
<button class="font-label-md text-label-md bg-surface text-primary border border-outline-variant/50 px-8 py-4 rounded-xl hover:bg-surface-variant/50 hover:-translate-y-0.5 transition-all duration-300 flex justify-center items-center gap-2">
<span class="material-symbols-outlined text-[18px]">play_circle</span>
                        Watch Demo
                    </button>
</div>
</div>
<!-- Image/Mockup -->
<div class="relative w-full h-[400px] md:h-[600px] rounded-2xl overflow-hidden shadow-2xl border border-outline-variant/20 bg-surface-container-lowest">
<img alt="Creatix ERP Dashboard Interface" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCPvx0XTJJWB4TT97y2mlbN2UPLtRZ4eZ0sPrKNgk219MKaZm7N6fAyv9JMYeOK0PYLIvW7LImRn1FIP_p4QKdG_L6FQ0gCzo56yBIeuvPq6uwtxLuiXRiGycByFB-HHxqlyPrecRWeJ5M1u2cpwLCBDlUTowyc5BOawJWPM2jmzxCV8Df0KL08ktqp7LTlO-37DQ7LQAeRtnD__qSBHczkRuIdYBt8udOZibPh2AnWTQRv1jjnZbfFLkhI83iN92d8zNegQmEiEWg"/>
<!-- Decorative Elements -->
<div class="absolute -top-10 -right-10 w-40 h-40 bg-primary/20 rounded-full blur-3xl mix-blend-multiply pointer-events-none"></div>
<div class="absolute -bottom-10 -left-10 w-40 h-40 bg-secondary-container/20 rounded-full blur-3xl mix-blend-multiply pointer-events-none"></div>
</div>
</div>
</section>
<!-- Stats Strip -->
<section class="py-12 bg-surface-container-lowest border-y border-outline-variant/20 relative z-20">
<div class="max-w-container-max mx-auto px-gutter grid grid-cols-2 md:grid-cols-4 gap-8 divide-x-0 md:divide-x divide-outline-variant/30">
<div class="text-center px-4 flex flex-col items-center gap-2">
<div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center text-primary mb-2">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">domain</span>
</div>
<h3 class="font-headline-lg-mobile text-headline-lg-mobile md:font-headline-md md:text-headline-md text-on-surface">500+</h3>
<p class="font-body-md text-body-md text-on-surface-variant">Institutes</p>
</div>
<div class="text-center px-4 flex flex-col items-center gap-2">
<div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center text-primary mb-2">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">groups</span>
</div>
<h3 class="font-headline-lg-mobile text-headline-lg-mobile md:font-headline-md md:text-headline-md text-on-surface">1M+</h3>
<p class="font-body-md text-body-md text-on-surface-variant">Students</p>
</div>
<div class="text-center px-4 flex flex-col items-center gap-2">
<div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center text-primary mb-2">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">verified</span>
</div>
<h3 class="font-headline-lg-mobile text-headline-lg-mobile md:font-headline-md md:text-headline-md text-on-surface">98%</h3>
<p class="font-body-md text-body-md text-on-surface-variant">Uptime</p>
</div>
<div class="text-center px-4 flex flex-col items-center gap-2">
<div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center text-primary mb-2">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
<h3 class="font-headline-lg-mobile text-headline-lg-mobile md:font-headline-md md:text-headline-md text-on-surface">4.9/5</h3>
<p class="font-body-md text-body-md text-on-surface-variant">Rating</p>
</div>
</div>
</section>
<!-- Features Section -->
<section class="py-section-gap-md md:py-section-gap-lg px-gutter max-w-container-max mx-auto">
<div class="text-center mb-16 max-w-2xl mx-auto space-y-4">
<span class="inline-block px-3 py-1 rounded-full bg-primary/10 text-primary font-label-md text-label-md uppercase tracking-wider">Capabilities</span>
<h2 class="font-headline-lg-mobile text-headline-lg-mobile md:font-headline-lg md:text-headline-lg text-on-surface">Everything you need to run your institute smoothly</h2>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
<!-- Feature Card 1 -->
<div class="bg-surface-container-lowest p-8 rounded-2xl border border-outline-variant/30 ambient-shadow hover:border-primary hover-lift transition-all duration-300 group cursor-pointer">
<div class="w-14 h-14 rounded-xl bg-surface-variant flex items-center justify-center text-primary mb-6 group-hover:scale-110 transition-transform">
<span class="material-symbols-outlined text-[28px]">school</span>
</div>
<h3 class="font-headline-md text-[20px] text-on-surface mb-3 font-medium">Student Management</h3>
<p class="font-body-md text-body-md text-on-surface-variant line-clamp-3">Comprehensive profiles, academic history, and communication tools to manage student life cycles effortlessly from admission to alumni.</p>
</div>
<!-- Feature Card 2 -->
<div class="bg-surface-container-lowest p-8 rounded-2xl border border-outline-variant/30 ambient-shadow hover:border-primary hover-lift transition-all duration-300 group cursor-pointer">
<div class="w-14 h-14 rounded-xl bg-surface-variant flex items-center justify-center text-primary mb-6 group-hover:scale-110 transition-transform">
<span class="material-symbols-outlined text-[28px]">qr_code_scanner</span>
</div>
<h3 class="font-headline-md text-[20px] text-on-surface mb-3 font-medium">Attendance &amp; QR</h3>
<p class="font-body-md text-body-md text-on-surface-variant line-clamp-3">Lightning-fast attendance tracking using dynamic QR codes, RFID integration, or mobile app check-ins with automated alerts to parents.</p>
</div>
<!-- Feature Card 3 -->
<div class="bg-surface-container-lowest p-8 rounded-2xl border border-outline-variant/30 ambient-shadow hover:border-primary hover-lift transition-all duration-300 group cursor-pointer">
<div class="w-14 h-14 rounded-xl bg-surface-variant flex items-center justify-center text-primary mb-6 group-hover:scale-110 transition-transform">
<span class="material-symbols-outlined text-[28px]">account_balance_wallet</span>
</div>
<h3 class="font-headline-md text-[20px] text-on-surface mb-3 font-medium">Fee Management</h3>
<p class="font-body-md text-body-md text-on-surface-variant line-clamp-3">Automated fee collection, customized payment plans, online gateway integration, and detailed reconciliation reports.</p>
</div>
<!-- Feature Card 4 -->
<div class="bg-surface-container-lowest p-8 rounded-2xl border border-outline-variant/30 ambient-shadow hover:border-primary hover-lift transition-all duration-300 group cursor-pointer">
<div class="w-14 h-14 rounded-xl bg-surface-variant flex items-center justify-center text-primary mb-6 group-hover:scale-110 transition-transform">
<span class="material-symbols-outlined text-[28px]">smart_toy</span>
</div>
<h3 class="font-headline-md text-[20px] text-on-surface mb-3 font-medium">AI Assignment Generator</h3>
<p class="font-body-md text-body-md text-on-surface-variant line-clamp-3">Empower teachers with AI that instantly generates differentiated assignments, quizzes, and grading rubrics based on curriculum standards.</p>
</div>
<!-- Feature Card 5 -->
<div class="bg-surface-container-lowest p-8 rounded-2xl border border-outline-variant/30 ambient-shadow hover:border-primary hover-lift transition-all duration-300 group cursor-pointer">
<div class="w-14 h-14 rounded-xl bg-surface-variant flex items-center justify-center text-primary mb-6 group-hover:scale-110 transition-transform">
<span class="material-symbols-outlined text-[28px]">bar_chart</span>
</div>
<h3 class="font-headline-md text-[20px] text-on-surface mb-3 font-medium">Reports &amp; Analytics</h3>
<p class="font-body-md text-body-md text-on-surface-variant line-clamp-3">Interactive dashboards providing deep insights into academic performance, financial health, and operational efficiency across the institute.</p>
</div>
<!-- Feature Card 6 -->
<div class="bg-surface-container-lowest p-8 rounded-2xl border border-outline-variant/30 ambient-shadow hover:border-primary hover-lift transition-all duration-300 group cursor-pointer">
<div class="w-14 h-14 rounded-xl bg-surface-variant flex items-center justify-center text-primary mb-6 group-hover:scale-110 transition-transform">
<span class="material-symbols-outlined text-[28px]">hub</span>
</div>
<h3 class="font-headline-md text-[20px] text-on-surface mb-3 font-medium">Multi-Branch Support</h3>
<p class="font-body-md text-body-md text-on-surface-variant line-clamp-3">Centralized control panel for managing multiple campuses, standardizing processes while allowing local administrative flexibility.</p>
</div>
</div>
</section>
<!-- How It Works Section -->
<section class="py-section-gap-md md:py-section-gap-lg px-gutter max-w-container-max mx-auto bg-surface-container/30 rounded-[2.5rem] border border-outline-variant/20 my-12">
<div class="text-center mb-16 max-w-2xl mx-auto space-y-4">
<span class="inline-block px-3 py-1 rounded-full bg-primary/10 text-primary font-label-md text-label-md uppercase tracking-wider">Process</span>
<h2 class="font-headline-lg-mobile text-headline-lg-mobile md:font-headline-lg md:text-headline-lg text-on-surface">Seamless Integration in 3 Steps</h2>
</div>
<div class="flex flex-col md:flex-row justify-center items-start gap-12 relative px-4 md:px-12">
<!-- Connecting Line (Desktop) -->
<div class="hidden md:block absolute top-12 left-[15%] right-[15%] h-[2px] bg-outline-variant/30 z-0"></div>
<!-- Step 1 -->
<div class="flex-1 relative z-10 flex flex-col items-center text-center group">
<div class="w-24 h-24 rounded-full bg-surface-container-lowest border-4 border-surface flex items-center justify-center shadow-md mb-6 relative">
<div class="absolute -top-2 -right-2 w-8 h-8 rounded-full bg-primary text-on-primary flex items-center justify-center font-bold text-sm shadow-sm">1</div>
<span class="material-symbols-outlined text-primary text-[40px]">dataset</span>
</div>
<h3 class="font-headline-md text-[20px] text-on-surface mb-3 font-semibold group-hover:text-primary transition-colors">Import Data</h3>
<p class="font-body-md text-body-md text-on-surface-variant">Securely migrate your existing student, staff, and financial records with our assisted onboarding tools.</p>
</div>
<!-- Step 2 -->
<div class="flex-1 relative z-10 flex flex-col items-center text-center group">
<div class="w-24 h-24 rounded-full bg-surface-container-lowest border-4 border-surface flex items-center justify-center shadow-md mb-6 relative">
<div class="absolute -top-2 -right-2 w-8 h-8 rounded-full bg-primary text-on-primary flex items-center justify-center font-bold text-sm shadow-sm">2</div>
<span class="material-symbols-outlined text-primary text-[40px]">settings_suggest</span>
</div>
<h3 class="font-headline-md text-[20px] text-on-surface mb-3 font-semibold group-hover:text-primary transition-colors">Configure System</h3>
<p class="font-body-md text-body-md text-on-surface-variant">Customize modules, set up fee structures, define user roles, and adapt the system to your institute's workflow.</p>
</div>
<!-- Step 3 -->
<div class="flex-1 relative z-10 flex flex-col items-center text-center group">
<div class="w-24 h-24 rounded-full bg-surface-container-lowest border-4 border-surface flex items-center justify-center shadow-md mb-6 relative">
<div class="absolute -top-2 -right-2 w-8 h-8 rounded-full bg-primary text-on-primary flex items-center justify-center font-bold text-sm shadow-sm">3</div>
<span class="material-symbols-outlined text-primary text-[40px]">rocket_launch</span>
</div>
<h3 class="font-headline-md text-[20px] text-on-surface mb-3 font-semibold group-hover:text-primary transition-colors">Go Live</h3>
<p class="font-body-md text-body-md text-on-surface-variant">Train your staff with our intuitive guides and launch the platform to students and parents with instant access.</p>
</div>
</div>
</section>
<!-- CTA Banner -->
<section class="py-20 px-gutter max-w-[1400px] mx-auto mb-section-gap-lg">
<div class="bg-gradient-to-br from-primary to-primary-container rounded-[2rem] p-12 md:p-20 text-center shadow-2xl relative overflow-hidden">
<!-- Decorative Background elements -->
<div class="absolute top-0 left-0 w-full h-full opacity-10 bg-[url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyMCIgaGVpZ2h0PSIyMCI+PGNpcmNsZSBjeD0iMiIgY3k9IjIiIHI9IjIiIGZpbGw9IiNmZmYiLz48L3N2Zz4=')]"></div>
<div class="absolute -top-24 -right-24 w-96 h-96 bg-white/10 rounded-full blur-3xl"></div>
<div class="absolute -bottom-24 -left-24 w-96 h-96 bg-white/10 rounded-full blur-3xl"></div>
<div class="relative z-10 max-w-3xl mx-auto space-y-8">
<h2 class="font-headline-lg-mobile text-headline-lg-mobile md:font-display-xl md:text-display-xl text-on-primary">Ready to transform your institute?</h2>
<p class="font-body-lg text-body-lg text-on-primary/90 max-w-2xl mx-auto">
                    Join over 500 institutions that trust Creatix ERP to streamline operations and enhance educational outcomes.
                </p>
<div class="pt-4 flex flex-col sm:flex-row justify-center gap-4">
<button class="font-label-md text-label-md bg-surface text-primary px-8 py-4 rounded-xl shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300 font-bold text-[16px]">
                        Get Started Now
                    </button>
<button class="font-label-md text-label-md bg-transparent text-on-primary border border-on-primary/30 hover:bg-on-primary/10 px-8 py-4 rounded-xl transition-all duration-300">
                        Contact Sales
                    </button>
</div>
</div>
</div>
</section>
<!-- Footer (Shared Component) -->
<footer class="w-full py-section-gap-md bg-surface-container-lowest dark:bg-inverse-surface border-t border-outline-variant/20">
<div class="grid grid-cols-1 md:grid-cols-4 gap-stack-gap max-w-container-max mx-auto px-gutter">
<!-- Brand Column -->
<div class="space-y-4">
<div class="text-headline-md font-headline-md font-bold text-on-surface dark:text-on-surface">
                    Creatix ERP
                </div>
<p class="font-body-md text-body-md text-on-surface-variant">
                    Empowering modern education with intelligent management solutions.
                </p>
</div>
<!-- Links Columns -->
<div class="space-y-4">
<h4 class="font-label-md text-label-md text-on-surface font-semibold uppercase tracking-wider">Product</h4>
<ul class="space-y-2 font-body-md text-body-md">
<li><a class="text-on-surface-variant dark:text-on-surface-variant hover:text-primary transition-colors opacity-80 hover:opacity-100 hover:translate-x-1 inline-block duration-200" href="#">Features</a></li>
<li><a class="text-on-surface-variant dark:text-on-surface-variant hover:text-primary transition-colors opacity-80 hover:opacity-100 hover:translate-x-1 inline-block duration-200" href="#">Solutions</a></li>
<li><a class="text-on-surface-variant dark:text-on-surface-variant hover:text-primary transition-colors opacity-80 hover:opacity-100 hover:translate-x-1 inline-block duration-200" href="#">Pricing</a></li>
</ul>
</div>
<div class="space-y-4">
<h4 class="font-label-md text-label-md text-on-surface font-semibold uppercase tracking-wider">Company</h4>
<ul class="space-y-2 font-body-md text-body-md">
<li><a class="text-on-surface-variant dark:text-on-surface-variant hover:text-primary transition-colors opacity-80 hover:opacity-100 hover:translate-x-1 inline-block duration-200" href="#">About Us</a></li>
<li><a class="text-on-surface-variant dark:text-on-surface-variant hover:text-primary transition-colors opacity-80 hover:opacity-100 hover:translate-x-1 inline-block duration-200" href="#">Careers</a></li>
<li><a class="text-on-surface-variant dark:text-on-surface-variant hover:text-primary transition-colors opacity-80 hover:opacity-100 hover:translate-x-1 inline-block duration-200" href="#">Contact</a></li>
</ul>
</div>
<div class="space-y-4">
<h4 class="font-label-md text-label-md text-on-surface font-semibold uppercase tracking-wider">Legal</h4>
<ul class="space-y-2 font-body-md text-body-md">
<li><a class="text-on-surface-variant dark:text-on-surface-variant hover:text-primary transition-colors opacity-80 hover:opacity-100 hover:translate-x-1 inline-block duration-200" href="#">Privacy Policy</a></li>
<li><a class="text-on-surface-variant dark:text-on-surface-variant hover:text-primary transition-colors opacity-80 hover:opacity-100 hover:translate-x-1 inline-block duration-200" href="#">Terms of Service</a></li>
</ul>
</div>
</div>
<div class="max-w-container-max mx-auto px-gutter mt-12 pt-8 border-t border-outline-variant/20">
<p class="font-body-md text-body-md text-on-surface-variant text-center md:text-left">
                © 2024 Creatix ERP. All rights reserved.
            </p>
</div>
</footer>
</body></html>