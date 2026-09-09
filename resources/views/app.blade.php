<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <title>Creatix Institute - Center of Tech & AI Excellence</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>

    <!-- Tailwind CDN with Forms and Container Queries -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        // Init theme immediately to prevent flashing
        if (localStorage.getItem('creatix_theme') === 'light') {
            document.documentElement.classList.remove('dark');
            document.documentElement.classList.add('light');
        } else {
            document.documentElement.classList.add('dark');
            document.documentElement.classList.remove('light');
        }
    </script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        creatix: {
                            cyan:    '#00A3FF',
                            sky:     '#0EA5E9',
                            red:     '#E52E2E',
                            crimson: '#EF4444',
                            yellow:  '#FACC15',
                            gold:    '#F59E0B',
                            dark:    '#0A0D14',
                            surface: '#111622',
                            card:    '#151C2B',
                        },
                        brand: {
                            cyan:    '#00A3FF',
                            red:     '#E52E2E',
                            yellow:  '#FACC15',
                        },
                        primary:    '#00A3FF',
                        secondary:  '#E52E2E',
                        accent:     '#FACC15',
                    },
                    fontFamily: {
                        sans:     ['Plus Jakarta Sans', 'sans-serif'],
                        headline: ['Outfit', 'sans-serif'],
                        mono:     ['JetBrains Mono', 'monospace'],
                    },
                    animation: {
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'float':      'float 6s ease-in-out infinite',
                        'glow':       'glow 3s ease-in-out infinite alternate',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%':      { transform: 'translateY(-8px)' },
                        },
                        glow: {
                            '0%':   { boxShadow: '0 0 20px rgba(0, 163, 255, 0.25)' },
                            '100%': { boxShadow: '0 0 35px rgba(229, 46, 46, 0.45)' },
                        }
                    }
                }
            }
        }
    </script>
    <style>
        :root {
            --bg-dark: #0A0D14;
            --surface-dark: rgba(17, 22, 34, 0.8);
            --border-dark: rgba(255, 255, 255, 0.08);
            --cyan-glow: rgba(0, 163, 255, 0.25);
            --red-glow: rgba(229, 46, 46, 0.25);
        }

        html, body {
            overflow-x: hidden;
            width: 100%;
            max-width: 100vw;
            scroll-behavior: smooth;
        }

        /* Dark Mode Glassmorphism & High Contrast Card System */
        .dark .glass-panel {
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(51, 65, 85, 0.7);
        }

        .dark .glass-card {
            background: linear-gradient(135deg, rgba(19, 30, 49, 0.95) 0%, rgba(15, 23, 42, 0.98) 100%);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(51, 65, 85, 0.7);
            box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.45);
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .dark .glass-card:hover {
            border-color: rgba(0, 163, 255, 0.6);
            box-shadow: 0 12px 30px -8px rgba(0, 163, 255, 0.25), 0 0 20px -5px rgba(229, 46, 46, 0.15);
            transform: translateY(-2px);
        }

        /* Light Mode Glassmorphism */
        .light .glass-panel {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(226, 232, 240, 0.85);
        }

        .light .glass-card {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.98) 0%, rgba(248, 250, 252, 0.9) 100%);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(226, 232, 240, 0.9);
            box-shadow: 0 4px 20px -4px rgba(0, 0, 0, 0.05);
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .light .glass-card:hover {
            border-color: rgba(0, 163, 255, 0.35);
            box-shadow: 0 12px 30px -10px rgba(0, 163, 255, 0.15);
            transform: translateY(-4px);
        }

        /* Creatix Dual Gradient Text */
        .creatix-gradient-text {
            background: linear-gradient(135deg, #00A3FF 0%, #38BDF8 40%, #E52E2E 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .cyan-gradient-text {
            background: linear-gradient(135deg, #00A3FF 0%, #38BDF8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .red-gradient-text {
            background: linear-gradient(135deg, #E52E2E 0%, #FF6B81 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        .dark ::-webkit-scrollbar-track {
            background: #0A0D14;
        }

        .dark ::-webkit-scrollbar-thumb {
            background: #1E2738;
            border-radius: 4px;
        }

        .dark ::-webkit-scrollbar-thumb:hover {
            background: #00A3FF;
        }

        .light ::-webkit-scrollbar-track {
            background: #F1F5F9;
        }

        .light ::-webkit-scrollbar-thumb {
            background: #CBD5E1;
            border-radius: 4px;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
    @viteReactRefresh
    @vite(['resources/js/app.jsx'])
    @inertiaHead
</head>
<body class="font-sans antialiased bg-[#0A0D14] text-slate-100 dark:bg-[#0A0D14] dark:text-slate-100 selection:bg-[#00A3FF] selection:text-white transition-colors duration-300">
    @inertia
</body>
</html>
