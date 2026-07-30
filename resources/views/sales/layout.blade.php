{{-- ============================================================
     Creatix ERP – Sales Master Layout
     Usage: @extends('sales.layout')
     ============================================================ --}}
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <title>@yield('title', 'Sales Dashboard') – Creatix ERP</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    {{-- Alpine.js for accordions/dropdowns --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary:    '#6366F1',
                        secondary:  '#8B5CF6',
                        accent:     '#06B6D4',
                        background: '#0F0F1A',
                        surface1:   '#1A1A2E',
                        surface2:   '#16213E',
                        success:    '#10B981',
                        warning:    '#F59E0B',
                        danger:     '#EF4444',
                    },
                    fontFamily: {
                        headline: ['Plus Jakarta Sans', 'sans-serif'],
                        body:     ['Inter', 'sans-serif'],
                        label:    ['Inter', 'sans-serif'],
                    },
                    animation: {
                        'fade-in':     'fadeIn 0.3s ease-out',
                        'slide-up':    'slideUp 0.3s ease-out',
                        'pulse-slow':  'pulse 3s infinite',
                    },
                    keyframes: {
                        fadeIn:  { '0%': { opacity: '0' }, '100%': { opacity: '1' } },
                        slideUp: { '0%': { opacity: '0', transform: 'translateY(12px)' }, '100%': { opacity: '1', transform: 'translateY(0)' } },
                    }
                }
            }
        }
    </script>
    <style>
        :root { color-scheme: dark; }
        body { background-color: #0F0F1A; color: #F8FAFC; overflow-x: hidden; }
        .glass-card { background: rgba(26,26,46,0.6); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.08); transition: transform 0.2s ease, border-color 0.2s ease; }
        .glass-card:hover { transform: translateY(-2px); }
        .sidebar-scroll::-webkit-scrollbar { width: 4px; }
        .sidebar-scroll::-webkit-scrollbar-thumb { background: rgba(99,102,241,0.2); border-radius: 10px; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #0F0F1A; }
        ::-webkit-scrollbar-thumb { background: #16213E; border-radius: 3px; }
        /* Modal backdrop */
        .modal-backdrop { background: rgba(0,0,0,0.7); backdrop-filter: blur(6px); }
        /* Toast */
        .toast { animation: slideUp 0.3s ease-out; }
        /* Page transition */
        main { animation: fadeIn 0.3s ease-out; }
        /* Active nav glow */
        .active-glow { box-shadow: inset 0 0 20px rgba(99,102,241,0.1); }
        /* Table row hover */
        tbody tr { transition: background-color 0.15s ease; }
        /* Input focus */
        input:focus, select:focus, textarea:focus { outline: none; }
    </style>
    @yield('head')
</head>
<body class="font-body antialiased min-h-screen flex">

    {{-- Sidebar --}}
    @include('sales._sidebar', ['activePage' => $activePage ?? ''])

    {{-- Main wrapper --}}
    <div class="flex-1 lg:ml-64 flex flex-col min-h-screen transition-all duration-300">

        {{-- Topbar --}}
        @include('sales._topbar', ['pageTitle' => $pageTitle ?? 'Dashboard'])

        {{-- Main Content --}}
        <main class="flex-1 mt-16 p-4 lg:p-8 max-w-[1440px] mx-auto w-full">
            @yield('content')
        </main>

    </div>

    {{-- Toast Container --}}
    <div id="toastContainer" class="fixed bottom-6 right-6 z-[100] space-y-3 pointer-events-none"></div>

    {{-- Global JS --}}
    <script>
        // Sidebar Toggle (Mobile)
        function openSidebar() {
            document.getElementById('adminSidebar').classList.remove('-translate-x-full');
            document.getElementById('sidebarOverlay').classList.remove('hidden');
        }
        function closeSidebar() {
            document.getElementById('adminSidebar').classList.add('-translate-x-full');
            document.getElementById('sidebarOverlay').classList.add('hidden');
        }

        // Mobile sidebar init
        if(window.innerWidth < 1024) {
            document.getElementById('adminSidebar').classList.add('-translate-x-full');
        }

        // Notifications Toggle
        function toggleNotifications() {
            const d = document.getElementById('notifDropdown');
            d.classList.toggle('hidden');
            document.getElementById('profileDropdown')?.classList.add('hidden');
        }

        // Profile Toggle
        function toggleProfile() {
            const d = document.getElementById('profileDropdown');
            d.classList.toggle('hidden');
            document.getElementById('notifDropdown')?.classList.add('hidden');
        }

        // Close dropdowns on outside click
        document.addEventListener('click', (e) => {
            if (!e.target.closest('#notifBtn') && !e.target.closest('#notifDropdown')) {
                document.getElementById('notifDropdown')?.classList.add('hidden');
            }
            if (!e.target.closest('#profileMenu')) {
                document.getElementById('profileDropdown')?.classList.add('hidden');
            }
        });

        // Global Toast
        function showToast(msg, type = 'success') {
            const colors = { success: 'bg-emerald-500', error: 'bg-red-500', warning: 'bg-amber-500', info: 'bg-indigo-500' };
            const icons  = { success: 'check_circle', error: 'cancel', warning: 'warning', info: 'info' };
            const t = document.createElement('div');
            t.className = `toast flex items-center gap-3 px-4 py-3 rounded-xl ${colors[type]} text-white text-sm font-semibold shadow-xl pointer-events-auto max-w-sm`;
            t.innerHTML = `<span class="material-symbols-outlined text-lg">${icons[type]}</span><span>${msg}</span>`;
            document.getElementById('toastContainer').appendChild(t);
            setTimeout(() => t.remove(), 3500);
        }

        // Global Search Kbd
        document.addEventListener('keydown', (e) => {
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                document.getElementById('globalSearch')?.focus();
            }
        });

        // Open Create Modal (if defined on page)
        function openCreateModal() {
            const m = document.getElementById('createModal');
            if(m) m.classList.remove('hidden');
        }

        // Responsive: handle resize
        window.addEventListener('resize', () => {
            if(window.innerWidth >= 1024) {
                document.getElementById('adminSidebar').classList.remove('-translate-x-full');
                document.getElementById('sidebarOverlay').classList.add('hidden');
            } else {
                document.getElementById('adminSidebar').classList.add('-translate-x-full');
            }
        });
    </script>
    @yield('scripts')
</body>
</html>
