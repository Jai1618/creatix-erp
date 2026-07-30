<!DOCTYPE html>
<html class="dark" lang="en">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Creatix ERP – @yield('title', 'Student')</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet"/>
@yield('extra-head')
<script id="tailwind-config">
    tailwind.config = {
        darkMode: "class",
        theme: { extend: { colors: {
            "primary":"#818cf8","primary-container":"#6366f1","on-primary":"#ffffff","on-primary-container":"#e0e7ff",
            "secondary":"#34d399","secondary-container":"#059669","on-secondary":"#022c22",
            "tertiary":"#fb923c","tertiary-container":"#ea580c",
            "background":"#0d0d1a","surface":"#0d0d1a","surface-card":"#181828",
            "surface-container":"#1e1e30","surface-container-low":"#191927","surface-container-high":"#252538","surface-container-highest":"#2e2e45",
            "surface-variant":"#2e2e45","surface-border":"#2a2a40","surface-bright":"#35354e",
            "on-surface":"#e2e0f0","on-surface-variant":"#c4c2d8","on-background":"#e2e0f0",
            "outline":"#8886a0","outline-variant":"#42415a","surface-tint":"#818cf8","inverse-primary":"#4f46e5",
            "success-green":"#22C55E","danger-red":"#EF4444","warning-amber":"#F59E0B","text-muted":"#94A3B8"
        }, fontFamily: { "body":["Inter","sans-serif"], "headline":["Poppins","sans-serif"] } } }
    }
</script>
<style>
    * { box-sizing: border-box; }
    .material-symbols-outlined { font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 20; }
    .glass-panel { background: rgba(24,24,40,0.75); backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px); border: 1px solid rgba(42,42,64,0.8); }
    .sidebar-link { display:flex; align-items:center; gap:10px; padding:8px 12px; border-radius:8px; color:#c4c2d8; font-size:13px; font-weight:500; font-family:'Inter',sans-serif; transition:all .18s; cursor:pointer; text-decoration:none; }
    .sidebar-link:hover { background:rgba(40,40,58,0.9); color:#818cf8; }
    .sidebar-link.active { background:rgba(40,40,58,0.9); color:#818cf8; border-right:2px solid #818cf8; }
    .sidebar-section { font-size:10px; font-weight:700; letter-spacing:.08em; color:#8886a0; padding:14px 12px 4px; font-family:'Inter',sans-serif; text-transform:uppercase; }
    .badge { display:inline-flex; align-items:center; padding:2px 8px; border-radius:999px; font-size:11px; font-weight:600; }
    .progress-bar { height:5px; border-radius:999px; overflow:hidden; background:rgba(42,42,64,0.8); }
    .progress-fill { height:100%; border-radius:999px; transition:width .6s ease; }
    .submenu { overflow:hidden; max-height:0; transition:max-height .25s ease; }
    .submenu.open { max-height:300px; }
    .submenu-link { display:flex; align-items:center; gap:8px; padding:6px 12px 6px 36px; border-radius:6px; color:#c4c2d8; font-size:12px; font-weight:500; text-decoration:none; transition:all .18s; }
    .submenu-link:hover { color:#818cf8; background:rgba(40,40,58,0.7); }
    .submenu-link.active { color:#34d399; }
    .chevron { transition:transform .25s; }
    .chevron.open { transform: rotate(180deg); }
    ::-webkit-scrollbar { width:4px; } ::-webkit-scrollbar-track { background:transparent; } ::-webkit-scrollbar-thumb { background:#42415a; border-radius:4px; }
    .stat-card { background:rgba(24,24,40,0.75); border:1px solid rgba(42,42,64,0.8); border-radius:14px; padding:20px; transition:border-color .2s, box-shadow .2s; }
    .stat-card:hover { border-color:rgba(129,140,248,0.3); box-shadow:0 0 20px rgba(129,140,248,0.08); }
    @media(max-width:767px){
        #sidebar{transform:translateX(-100%);position:fixed;z-index:100;transition:transform .3s;}
        #sidebar.open{transform:translateX(0);}
        #main-content{margin-left:0!important;}
        #mobile-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:99;}
        #mobile-overlay.open{display:block;}
    }
    @yield('extra-style')
</style>
</head>
<body class="bg-background text-on-surface font-body antialiased flex h-screen overflow-hidden" style="font-family:'Inter',sans-serif;">

<div id="mobile-overlay" onclick="closeSidebar()"></div>

@include('student._sidebar', ['active' => $active ?? ''])

<div id="main-content" class="flex-1 flex flex-col md:ml-60 h-screen overflow-hidden">
    <!-- HEADER -->
    <header class="flex justify-between items-center px-5 md:px-8 h-14 z-40 bg-surface/80 backdrop-blur-xl border-b border-surface-border sticky top-0 shrink-0">
        <div class="flex items-center gap-3">
            <button class="md:hidden p-1.5 rounded-lg hover:bg-surface-container-high transition-colors" onclick="openSidebar()">
                <span class="material-symbols-outlined text-on-surface-variant" style="font-size:20px;">menu</span>
            </button>
            <nav class="flex items-center gap-1.5 text-xs text-on-surface-variant">
                <a href="{{ route('student.dashboard') }}" class="hover:text-primary transition-colors">Dashboard</a>
                <span class="material-symbols-outlined" style="font-size:14px;font-variation-settings:'FILL' 0;">chevron_right</span>
                <span class="text-on-surface font-medium">@yield('breadcrumb')</span>
            </nav>
        </div>
        <div class="flex items-center gap-2">
            @yield('header-actions')
            <a href="{{ route('student.notifications') }}" class="relative p-1.5 rounded-lg hover:bg-surface-container-high transition-colors">
                <span class="material-symbols-outlined text-on-surface-variant" style="font-size:20px;">notifications</span>
                <span class="absolute top-1 right-1 w-2 h-2 bg-danger-red rounded-full border border-background"></span>
            </a>
            <div class="flex items-center gap-2 pl-2 ml-1 border-l border-surface-border">
                <div class="w-7 h-7 rounded-full bg-primary/20 border border-primary/30 flex items-center justify-center font-headline font-bold text-primary text-xs">AS</div>
                <div class="hidden sm:block">
                    <div class="text-on-surface text-xs font-semibold leading-tight">Aryan Sharma</div>
                    <div class="text-on-surface-variant text-[10px]">Student · Sem 3</div>
                </div>
            </div>
        </div>
    </header>

    <!-- PAGE CONTENT -->
    <main class="flex-1 overflow-y-auto p-4 md:p-8 pb-20 md:pb-8">
        <div class="max-w-7xl mx-auto space-y-6">
            @yield('content')
        </div>
    </main>
</div>

@yield('modals')

<script>
function openSidebar(){document.getElementById('sidebar').classList.add('open');document.getElementById('mobile-overlay').classList.add('open');}
function closeSidebar(){document.getElementById('sidebar').classList.remove('open');document.getElementById('mobile-overlay').classList.remove('open');}
function toggleSubmenu(id){const m=document.getElementById(id);const c=document.getElementById('chevron-'+id);if(m){m.classList.toggle('open');}if(c){c.classList.toggle('open');}}
@yield('extra-script')
</script>
</body>
</html>
