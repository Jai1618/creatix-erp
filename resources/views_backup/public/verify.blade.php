<!DOCTYPE html>

<html class="dark" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>2FA Verification | Creatix ERP</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@600;700;800&amp;display=swap" rel="stylesheet"/>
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
                        background: "#0F0F1A",
                        surface1: "#1A1A2E",
                        surface2: "#16213E",
                        border: "rgba(255,255,255,0.08)"
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    fontFamily: {
                        headline: ["Plus Jakarta Sans", "sans-serif"],
                        display: ["Plus Jakarta Sans", "sans-serif"],
                        body: ["Inter", "sans-serif"],
                        label: ["Inter", "sans-serif"]
                    }
                }
            }
        }
    </script>
<style>
        .glass-panel {
            background: rgba(26, 26, 46, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        .otp-input:focus {
            box-shadow: 0 0 15px rgba(99, 102, 241, 0.3);
            border-color: #6366F1;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .bg-mesh {
            background-image: radial-gradient(at 0% 0%, rgba(99, 102, 241, 0.15) 0px, transparent 50%),
                              radial-gradient(at 100% 100%, rgba(139, 92, 246, 0.15) 0px, transparent 50%);
        }
    </style>
</head>
<body class="bg-background text-slate-200 font-body antialiased min-h-screen flex flex-col overflow-hidden">
<!-- TopNavBar -->
<header class="fixed top-0 left-0 w-full z-50 flex justify-between items-center px-6 py-4 bg-[#0F0F1A] border-b border-white/5 backdrop-blur-md">
<div class="text-2xl font-headline font-black text-white">Creatix ERP</div>
<div class="flex items-center gap-6">
<button class="text-slate-400 hover:text-indigo-300 transition-colors active:scale-95 duration-200 flex items-center gap-2">
<span class="material-symbols-outlined">help</span>
<span class="hidden md:inline text-sm">Contact Support</span>
</button>
<button class="text-slate-400 hover:text-indigo-300 transition-colors active:scale-95 duration-200">
<span class="material-symbols-outlined">dark_mode</span>
</button>
</div>
</header>
<!-- Background Layer -->
<div class="fixed inset-0 z-0 overflow-hidden pointer-events-none">
<div class="absolute inset-0 bg-mesh"></div>
<div class="absolute inset-0 opacity-40 mix-blend-overlay" style="background-image: url('https://lh3.googleusercontent.com/aida/AP1WRLuWeQzlnj-n6NfCPvab9DCK21o2YyUXjcheHv8L_dBbKi9oy0pSUfhyavDeEw28gW7cMEb6zSoJsW4A_h5alajivh9ir7ztrOJUGrNnHk9egdzRn-dsrIoghVh6dMA1cSlp0UJWiiLosQJpCk7F5EVKwqLZObk3CMc5IE9yLfmja28jYccNhyQctDr8vcCHjsU-sQBBAyq1W_OPNE9kTwumB-SMRBHk2drgilXqoOBp4Y378iaiP_0Ghbo'); background-size: cover; background-position: center;"></div>
<div class="absolute inset-0 opacity-20" style="background-image: radial-gradient(circle at 2px 2px, rgba(255,255,255,0.05) 1px, transparent 0); background-size: 32px 32px;"></div>
</div>
<!-- Main Content -->
<main class="flex-grow flex items-center justify-center relative z-10 px-4 pt-20 pb-20">
<div class="w-full max-w-md animate-in fade-in slide-in-from-bottom-4 duration-700">
<div class="glass-panel p-8 md:p-10 rounded-2xl shadow-2xl relative overflow-hidden">
<!-- Decorative AI Glow -->
<div class="absolute -top-24 -right-24 w-48 h-48 bg-secondary/10 rounded-full blur-3xl"></div>
<!-- Header Icon & Text -->
<div class="flex flex-col items-center text-center mb-10">
<div class="w-16 h-16 rounded-2xl bg-primary/10 border border-primary/20 flex items-center justify-center mb-6">
<span class="material-symbols-outlined text-primary text-4xl" style="font-variation-settings: 'FILL' 1;">shield_person</span>
</div>
<h1 class="font-headline text-2xl md:text-3xl font-bold tracking-tight text-white mb-3">Two-Factor Authentication</h1>
<p class="text-slate-400 text-sm leading-relaxed max-w-xs">Enter the 6-digit code from your authenticator app to secure your account.</p>
</div>
<!-- Verification Form -->
<form class="space-y-8" id="otp-form">
<!-- OTP Input Group -->
<div class="flex justify-between gap-2 md:gap-3" id="otp-container">
<input class="otp-input w-12 h-14 md:w-14 md:h-16 text-center text-2xl font-bold bg-surface2 border border-white/10 rounded-xl text-white transition-all focus:outline-none focus:ring-2 focus:ring-primary/50" inputmode="numeric" maxlength="1" pattern="\d*" type="text"/>
<input class="otp-input w-12 h-14 md:w-14 md:h-16 text-center text-2xl font-bold bg-surface2 border border-white/10 rounded-xl text-white transition-all focus:outline-none focus:ring-2 focus:ring-primary/50" inputmode="numeric" maxlength="1" pattern="\d*" type="text"/>
<input class="otp-input w-12 h-14 md:w-14 md:h-16 text-center text-2xl font-bold bg-surface2 border border-white/10 rounded-xl text-white transition-all focus:outline-none focus:ring-2 focus:ring-primary/50" inputmode="numeric" maxlength="1" pattern="\d*" type="text"/>
<input class="otp-input w-12 h-14 md:w-14 md:h-16 text-center text-2xl font-bold bg-surface2 border border-white/10 rounded-xl text-white transition-all focus:outline-none focus:ring-2 focus:ring-primary/50" inputmode="numeric" maxlength="1" pattern="\d*" type="text"/>
<input class="otp-input w-12 h-14 md:w-14 md:h-16 text-center text-2xl font-bold bg-surface2 border border-white/10 rounded-xl text-white transition-all focus:outline-none focus:ring-2 focus:ring-primary/50" inputmode="numeric" maxlength="1" pattern="\d*" type="text"/>
<input class="otp-input w-12 h-14 md:w-14 md:h-16 text-center text-2xl font-bold bg-surface2 border border-white/10 rounded-xl text-white transition-all focus:outline-none focus:ring-2 focus:ring-primary/50" inputmode="numeric" maxlength="1" pattern="\d*" type="text"/>
</div>
<!-- Action Button -->
<button class="w-full py-4 px-6 bg-primary hover:bg-indigo-400 text-white font-bold rounded-xl transition-all active:scale-[0.98] shadow-lg shadow-primary/25 flex items-center justify-center gap-2 group" type="submit">
                        Verify Identity
                        <span class="material-symbols-outlined group-hover:translate-x-1 transition-transform">arrow_forward</span>
</button>
</form>
<!-- Secondary Actions -->
<div class="mt-8 space-y-4 text-center">
<div class="flex items-center justify-center gap-4 text-sm">
<button class="text-indigo-400 hover:text-indigo-300 font-medium transition-colors">Resend code</button>
<span class="w-1 h-1 rounded-full bg-white/20"></span>
<button class="text-indigo-400 hover:text-indigo-300 font-medium transition-colors">Try another method</button>
</div>
<a class="inline-flex items-center gap-2 text-slate-500 hover:text-white transition-colors text-sm pt-4 border-t border-white/5 w-full justify-center" href="#">
<span class="material-symbols-outlined text-lg">arrow_back</span>
                        Back to login
                    </a>
</div>
</div>
</div>
</main>
<!-- Footer -->
<footer class="fixed bottom-0 left-0 w-full flex flex-col md:flex-row justify-between items-center px-8 py-4 bg-[#0F0F1A] border-t border-white/5 z-50">
<p class="font-body text-xs text-slate-500">© 2024 Creatix ERP. All rights reserved.</p>
<div class="flex gap-4 mt-2 md:mt-0">
<a class="font-body text-xs text-slate-500 hover:text-indigo-400 transition-colors" href="#">Privacy Policy</a>
<a class="font-body text-xs text-slate-500 hover:text-indigo-400 transition-colors" href="#">Terms of Service</a>
<a class="font-body text-xs text-slate-500 hover:text-indigo-400 transition-colors" href="#">Security</a>
<a class="font-body text-xs text-slate-500 hover:text-indigo-400 transition-colors" href="#">Status</a>
</div>
</footer>
<script>
        // Micro-interactions for OTP Inputs
        const inputs = document.querySelectorAll('.otp-input');
        
        inputs.forEach((input, index) => {
            input.addEventListener('input', (e) => {
                if (e.target.value.length === 1 && index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }
            });

            input.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && !e.target.value && index > 0) {
                    inputs[index - 1].focus();
                }
            });

            // Prevent non-numeric characters
            input.addEventListener('keypress', (e) => {
                if (!/[0-9]/.test(e.key)) {
                    e.preventDefault();
                }
            });
        });

        // Form Submit Simulation
        document.getElementById('otp-form').addEventListener('submit', (e) => {
            e.preventDefault();
            const button = e.target.querySelector('button[type="submit"]');
            const originalText = button.innerHTML;
            
            button.disabled = true;
            button.innerHTML = '<span class="material-symbols-outlined animate-spin">progress_activity</span> Verifying...';
            
            setTimeout(() => {
                button.innerHTML = '<span class="material-symbols-outlined">check_circle</span> Verified';
                button.classList.replace('bg-primary', 'bg-emerald-500');
                
                setTimeout(() => {
                    // Simulation of redirect
                    console.log("Redirecting to dashboard...");
                }, 1000);
            }, 1500);
        });

        // Focus first input on load
        window.addEventListener('DOMContentLoaded', () => {
            inputs[0].focus();
        });
    </script>
</body></html>