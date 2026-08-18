<!DOCTYPE html>

<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Creatix ERP - Unified Login</title>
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
                        dark: "#0F0F1A",
                        surface1: "#1A1A2E",
                        surface2: "#16213E"
                    },
                    fontFamily: {
                        headline: ["Plus Jakarta Sans", "sans-serif"],
                        body: ["Inter", "sans-serif"],
                        label: ["Inter", "sans-serif"]
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-dark text-white font-body min-h-screen flex antialiased">
<!-- LEFT PANEL: Brand & Abstract Graphic -->
<div class="hidden lg:flex lg:w-3/5 relative bg-dark overflow-hidden flex-col justify-between p-12">
<!-- Background Graphic overlay -->
<div class="absolute inset-0 z-0">
<img alt="Abstract ERP Visualization" class="w-full h-full object-cover opacity-60 mix-blend-screen" src="https://lh3.googleusercontent.com/aida/AP1WRLuWeQzlnj-n6NfCPvab9DCK21o2YyUXjcheHv8L_dBbKi9oy0pSUfhyavDeEw28gW7cMEb6zSoJsW4A_h5alajivh9ir7ztrOJUGrNnHk9egdzRn-dsrIoghVh6dMA1cSlp0UJWiiLosQJpCk7F5EVKwqLZObk3CMc5IE9yLfmja28jYccNhyQctDr8vcCHjsU-sQBBAyq1W_OPNE9kTwumB-SMRBHk2drgilXqoOBp4Y378iaiP_0Ghbo"/>
<div class="absolute inset-0 bg-gradient-to-r from-dark/90 via-dark/50 to-transparent"></div>
</div>
<!-- Header Content -->
<div class="relative z-10 space-y-4">
<div class="flex items-center space-x-3">
<span class="material-symbols-outlined text-primary text-4xl" style="font-variation-settings: 'FILL' 1;">dashboard</span>
<span class="font-headline font-bold text-3xl tracking-tight text-white">Creatix ERP</span>
</div>
<h1 class="font-headline text-5xl font-bold leading-tight mt-12 max-w-lg">
                One Login.<br/>
<span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-secondary">Your World.</span>
</h1>
<p class="text-slate-400 text-lg max-w-md">
                Unified enterprise education platform. Access your personalized dashboard instantly with intelligent role-based routing.
            </p>
</div>
<!-- Role Highlights Floating Cards (Visual) -->
<div class="relative z-10 mt-auto grid grid-cols-2 gap-4 max-w-2xl opacity-90">
<div class="bg-surface1/60 backdrop-blur-md border border-white/10 rounded-xl p-4 flex items-center space-x-4 transform -rotate-1 hover:rotate-0 transition-transform">
<div class="w-10 h-10 rounded-lg bg-secondary/20 text-secondary flex items-center justify-center">
<span class="material-symbols-outlined">shield</span>
</div>
<div>
<h3 class="font-headline font-semibold text-sm">Super Admin</h3>
<p class="text-xs text-slate-400">System control</p>
</div>
</div>
<div class="bg-surface1/60 backdrop-blur-md border border-white/10 rounded-xl p-4 flex items-center space-x-4 transform rotate-1 hover:rotate-0 transition-transform translate-y-4">
<div class="w-10 h-10 rounded-lg bg-accent/20 text-accent flex items-center justify-center">
<span class="material-symbols-outlined">school</span>
</div>
<div>
<h3 class="font-headline font-semibold text-sm">Teacher</h3>
<p class="text-xs text-slate-400">Academic portal</p>
</div>
</div>
</div>
<!-- Footer info -->
<div class="relative z-10 mt-12 flex items-center space-x-2 text-xs text-slate-500 font-label">
<span class="material-symbols-outlined text-[16px]">lock</span>
<span>SSL Secured Connection • Enterpise Grade Encryption</span>
</div>
</div>
<!-- RIGHT PANEL: Login Form -->
<div class="w-full lg:w-2/5 flex items-center justify-center p-6 sm:p-12 bg-surface1 relative">
<!-- Mobile background texture -->
<div class="lg:hidden absolute inset-0 z-0 opacity-20">
<img alt="Abstract background" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida/AP1WRLuWeQzlnj-n6NfCPvab9DCK21o2YyUXjcheHv8L_dBbKi9oy0pSUfhyavDeEw28gW7cMEb6zSoJsW4A_h5alajivh9ir7ztrOJUGrNnHk9egdzRn-dsrIoghVh6dMA1cSlp0UJWiiLosQJpCk7F5EVKwqLZObk3CMc5IE9yLfmja28jYccNhyQctDr8vcCHjsU-sQBBAyq1W_OPNE9kTwumB-SMRBHk2drgilXqoOBp4Y378iaiP_0Ghbo"/>
</div>
<div class="w-full max-w-md relative z-10">
<!-- Mobile Logo -->
<div class="flex lg:hidden items-center justify-center space-x-3 mb-8">
<span class="material-symbols-outlined text-primary text-3xl" style="font-variation-settings: 'FILL' 1;">dashboard</span>
<span class="font-headline font-bold text-2xl tracking-tight text-white">Creatix ERP</span>
</div>
<!-- Login Card -->
<div class="bg-surface2/80 backdrop-blur-xl border border-white/10 rounded-2xl p-8 shadow-2xl">
<div class="text-center mb-8">
<h2 class="font-headline text-2xl font-bold mb-2">Sign In</h2>
<p class="text-slate-400 text-sm">Select your role to access your dashboard</p>
</div>
<!-- Role Selector -->
<div class="mb-8">
<div class="grid grid-cols-3 sm:grid-cols-6 gap-2 bg-dark/50 p-1.5 rounded-lg border border-white/5 relative">
<!-- Active Indicator (Visual only, CSS handled) -->
<button class="flex flex-col items-center justify-center py-2 rounded bg-primary/20 text-primary border border-primary/30 transition-colors group">
<span class="material-symbols-outlined text-lg mb-1 group-hover:scale-110 transition-transform">shield</span>
<span class="text-[10px] uppercase font-semibold font-label tracking-wider">Admin</span>
</button>
<button class="flex flex-col items-center justify-center py-2 rounded text-slate-400 hover:text-white hover:bg-white/5 transition-colors group">
<span class="material-symbols-outlined text-lg mb-1 group-hover:scale-110 transition-transform">build</span>
<span class="text-[10px] uppercase font-semibold font-label tracking-wider">Staff</span>
</button>
<button class="flex flex-col items-center justify-center py-2 rounded text-slate-400 hover:text-white hover:bg-white/5 transition-colors group">
<span class="material-symbols-outlined text-lg mb-1 group-hover:scale-110 transition-transform">transition_chop</span>
<span class="text-[10px] uppercase font-semibold font-label tracking-wider">Tchr</span>
</button>
<button class="flex flex-col items-center justify-center py-2 rounded text-slate-400 hover:text-white hover:bg-white/5 transition-colors group">
<span class="material-symbols-outlined text-lg mb-1 group-hover:scale-110 transition-transform">menu_book</span>
<span class="text-[10px] uppercase font-semibold font-label tracking-wider">Stdt</span>
</button>
<button class="flex flex-col items-center justify-center py-2 rounded text-slate-400 hover:text-white hover:bg-white/5 transition-colors group">
<span class="material-symbols-outlined text-lg mb-1 group-hover:scale-110 transition-transform">business_center</span>
<span class="text-[10px] uppercase font-semibold font-label tracking-wider">HR</span>
</button>
<button class="flex flex-col items-center justify-center py-2 rounded text-slate-400 hover:text-white hover:bg-white/5 transition-colors group">
<span class="material-symbols-outlined text-lg mb-1 group-hover:scale-110 transition-transform">point_of_sale</span>
<span class="text-[10px] uppercase font-semibold font-label tracking-wider">Sales</span>
</button>
</div>
</div>
<!-- Error & Success Alerts -->
@if(session('error'))
<div class="mb-4 p-3 rounded-lg bg-red-500/20 border border-red-500/30 text-red-300 text-sm flex items-center gap-2">
    <span class="material-symbols-outlined text-[18px]">error</span>
    <span>{{ session('error') }}</span>
</div>
@endif
@if(session('success'))
<div class="mb-4 p-3 rounded-lg bg-green-500/20 border border-green-500/30 text-green-300 text-sm flex items-center gap-2">
    <span class="material-symbols-outlined text-[18px]">check_circle</span>
    <span>{{ session('success') }}</span>
</div>
@endif
@if($errors->any())
<div class="mb-4 p-3 rounded-lg bg-red-500/20 border border-red-500/30 text-red-300 text-sm">
    <ul class="list-disc list-inside space-y-1">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<!-- Form -->
<form method="POST" action="{{ route('login.post') }}" class="space-y-5">
@csrf
<input type="hidden" name="role" id="roleInput" value="admin">

<div>
<label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 font-label mb-2">Email or Username</label>
<div class="relative">
<span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-500 pointer-events-none">
<span class="material-symbols-outlined text-[20px]">person</span>
</span>
<input name="email" id="emailInput" class="w-full bg-dark/80 border border-white/10 rounded-lg pl-10 pr-4 py-3 text-sm focus:ring-2 focus:ring-primary focus:border-transparent transition-shadow placeholder-slate-600 text-white" placeholder="admin@creatix.edu" type="email" value="{{ old('email', 'admin@creatix.edu') }}" required/>
</div>
</div>
<div>
<label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 font-label mb-2">Password</label>
<div class="relative">
<span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-500 pointer-events-none">
<span class="material-symbols-outlined text-[20px]">key</span>
</span>
<input name="password" id="passwordInput" class="w-full bg-dark/80 border border-white/10 rounded-lg pl-10 pr-10 py-3 text-sm focus:ring-2 focus:ring-primary focus:border-transparent transition-shadow placeholder-slate-600 text-white" placeholder="••••••••" type="password" value="Admin@123" required/>
<button type="button" onclick="const p = document.getElementById('passwordInput'); p.type = p.type === 'password' ? 'text' : 'password';" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-500 hover:text-white">
<span class="material-symbols-outlined text-[20px]">visibility</span>
</button>
</div>
</div>
<div class="flex items-center justify-between mt-2">
<label class="flex items-center space-x-2 cursor-pointer">
<input name="remember" class="rounded border-white/20 bg-dark text-primary focus:ring-primary focus:ring-offset-dark" type="checkbox"/>
<span class="text-sm text-slate-300">Remember me</span>
</label>
<a class="text-sm text-primary hover:text-indigo-400 transition-colors" href="#">Forgot Password?</a>
</div>

<button type="submit" class="w-full py-3 px-4 bg-gradient-to-r from-primary to-secondary text-white font-headline font-bold rounded-lg hover:opacity-90 transition-all shadow-lg shadow-primary/25 flex items-center justify-center space-x-2">
<span>Sign In to Dashboard</span>
<span class="material-symbols-outlined text-lg">arrow_forward</span>
</button>
</form>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const buttons = document.querySelectorAll('.grid-cols-3 button');
        const roleInput = document.getElementById('roleInput');
        const emailInput = document.getElementById('emailInput');
        const passwordInput = document.getElementById('passwordInput');

        const roleMap = {
            'admin': 'admin',
            'staff': 'staff',
            'tchr': 'teacher',
            'stdt': 'student',
            'hr': 'receptionist',
            'sales': 'sales'
        };

        const roleEmails = {
            'admin': 'admin@creatix.edu',
            'staff': 'staff@creatix.edu',
            'tchr': 'teacher@creatix.edu',
            'stdt': 'student@creatix.edu',
            'hr': 'receptionist@creatix.edu',
            'sales': 'sales@creatix.edu'
        };

        const rolePasswords = {
            'admin': 'Admin@123',
            'staff': 'Staff@123',
            'tchr': 'Teacher@123',
            'stdt': 'Student@123',
            'hr': 'Recept@123',
            'sales': 'Sales@123'
        };

        buttons.forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                buttons.forEach(b => {
                    b.className = "flex flex-col items-center justify-center py-2 rounded text-slate-400 hover:text-white hover:bg-white/5 transition-colors group";
                });
                btn.className = "flex flex-col items-center justify-center py-2 rounded bg-primary/20 text-primary border border-primary/30 transition-colors group";
                
                const roleKey = btn.querySelector('span:last-child').textContent.toLowerCase();
                const actualRole = roleMap[roleKey] || 'admin';
                if (roleInput) roleInput.value = actualRole;
                if (emailInput && roleEmails[roleKey]) emailInput.value = roleEmails[roleKey];
                if (passwordInput && rolePasswords[roleKey]) passwordInput.value = rolePasswords[roleKey];
            });
        });
    });
</script>
</body></html>