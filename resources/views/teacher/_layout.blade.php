<!DOCTYPE html>
<html class="dark" lang="en">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Creatix ERP – @yield('title', 'Teacher')</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet"/>
@yield('extra-head')
<script id="tailwind-config">
    tailwind.config = {
        darkMode: "class",
        theme: { extend: { colors: {
            "primary":"#c0c1ff","primary-container":"#8083ff","on-primary":"#1000a9","on-primary-container":"#0d0096",
            "secondary":"#4cd7f6","secondary-container":"#03b5d3","on-secondary":"#003640",
            "tertiary":"#ffb783","tertiary-container":"#d97721",
            "background":"#12121d","surface":"#12121d","surface-card":"#1E1E2E",
            "surface-container":"#1f1e2a","surface-container-low":"#1b1a26","surface-container-high":"#292935","surface-container-highest":"#343440",
            "surface-variant":"#343440","surface-border":"#313145","surface-bright":"#383845",
            "on-surface":"#e3e0f1","on-surface-variant":"#c7c4d7","on-background":"#e3e0f1",
            "outline":"#908fa0","outline-variant":"#464554","surface-tint":"#c0c1ff","inverse-primary":"#494bd6",
            "success-green":"#22C55E","danger-red":"#EF4444","warning-amber":"#F59E0B","text-muted":"#94A3B8"
        }, fontFamily: { "body":["Inter","sans-serif"], "headline":["Poppins","sans-serif"] } } }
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
    .progress-bar { height:5px; border-radius:999px; overflow:hidden; background:rgba(49,49,69,0.8); }
    .progress-fill { height:100%; border-radius:999px; transition:width .6s ease; }
    .submenu { overflow:hidden; max-height:0; transition:max-height .25s ease; }
    .submenu.open { max-height:200px; }
    .submenu-link { display:flex; align-items:center; gap:8px; padding:6px 12px 6px 36px; border-radius:6px; color:#c7c4d7; font-size:12px; font-weight:500; text-decoration:none; transition:all .18s; }
    .submenu-link:hover { color:#c0c1ff; background:rgba(41,41,53,0.7); }
    .submenu-link.active { color:#4cd7f6; }
    .chevron { transition:transform .25s; }
    .chevron.open { transform: rotate(180deg); }
    ::-webkit-scrollbar { width:4px; } ::-webkit-scrollbar-track { background:transparent; } ::-webkit-scrollbar-thumb { background:#464554; border-radius:4px; }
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

@include('teacher._sidebar', ['active' => $active ?? ''])

<div id="main-content" class="flex-1 flex flex-col md:ml-60 h-screen overflow-hidden">
    <!-- HEADER -->
    <header class="flex justify-between items-center px-5 md:px-8 h-14 z-40 bg-surface/80 backdrop-blur-xl border-b border-surface-border sticky top-0 shrink-0">
        <div class="flex items-center gap-3">
            <button class="md:hidden p-1.5 rounded-lg hover:bg-surface-container-high transition-colors" onclick="openSidebar()">
                <span class="material-symbols-outlined text-on-surface-variant" style="font-size:20px;">menu</span>
            </button>
            <nav class="flex items-center gap-1.5 text-xs text-on-surface-variant">
                <a href="{{ route('teacher.dashboard') }}" class="hover:text-primary transition-colors">Dashboard</a>
                <span class="material-symbols-outlined" style="font-size:14px;fill:0;">chevron_right</span>
                <span class="text-on-surface font-medium">@yield('breadcrumb')</span>
            </nav>
        </div>
        <div class="flex items-center gap-2">
            @yield('header-actions')
            <button class="relative p-1.5 rounded-lg hover:bg-surface-container-high transition-colors">
                <span class="material-symbols-outlined text-on-surface-variant" style="font-size:20px;">notifications</span>
                <span class="absolute top-1 right-1 w-2 h-2 bg-danger-red rounded-full border border-background"></span>
            </button>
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
