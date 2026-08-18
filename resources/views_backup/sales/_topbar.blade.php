{{-- ============================================================
     Creatix ERP – Sales Topbar
     Usage: @include('sales._topbar', ['pageTitle' => 'Dashboard'])
     ============================================================ --}}

<header class="fixed top-0 left-0 lg:left-64 right-0 h-16 bg-[#0F0F1A]/90 backdrop-blur-md border-b border-white/10 flex items-center justify-between px-4 lg:px-8 z-40 transition-all duration-300">
    {{-- Left: Hamburger + Search --}}
    <div class="flex items-center gap-4 flex-1">
        {{-- Mobile Hamburger --}}
        <button id="sidebarToggle" class="lg:hidden p-2 text-slate-400 hover:text-white hover:bg-white/5 rounded-lg transition-all" onclick="openSidebar()">
            <span class="material-symbols-outlined">menu</span>
        </button>

        {{-- Search --}}
        <div class="relative group hidden md:block">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[18px] group-focus-within:text-primary transition-colors">search</span>
            <input type="text" id="globalSearch" placeholder="Search leads, students, fees... (Ctrl+K)"
                class="w-72 lg:w-96 bg-white/5 border border-white/10 rounded-lg pl-10 pr-4 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-1 focus:ring-primary/50 focus:border-primary/40 transition-all">
        </div>
    </div>

    {{-- Center: Page Title on mobile --}}
    <div class="lg:hidden absolute left-1/2 -translate-x-1/2">
        <span class="text-sm font-bold font-headline text-white">{{ $pageTitle ?? 'Dashboard' }}</span>
    </div>

    {{-- Right: Actions + Profile --}}
    <div class="flex items-center gap-2 lg:gap-4">
        {{-- Notifications --}}
        <button class="relative p-2 text-slate-400 hover:text-white hover:bg-white/5 rounded-lg transition-all" id="notifBtn" onclick="toggleNotifications()">
            <span class="material-symbols-outlined text-[20px]">notifications</span>
            <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-indigo-500 rounded-full border-2 border-[#0F0F1A]"></span>
        </button>

        {{-- Notification Dropdown --}}
        <div id="notifDropdown" class="hidden absolute top-16 right-16 w-80 bg-[#1A1A2E] border border-white/10 rounded-xl shadow-2xl z-50 overflow-hidden">
            <div class="px-4 py-3 border-b border-white/10 flex items-center justify-between">
                <h4 class="text-sm font-bold text-white">Notifications</h4>
                <span class="text-xs text-primary font-semibold cursor-pointer">Mark all read</span>
            </div>
            <div class="max-h-72 overflow-y-auto divide-y divide-white/5">
                @foreach([['hub','New Lead Assigned','You have been assigned 3 new leads','10 min ago','indigo'],['event','Follow-up Reminder','Call Rahul for MERN Stack details','30 min ago','amber'],['payments','Payment Verified','Ankit paid ₹12,000 for Python batch','2 hr ago','emerald']] as [$icon,$title,$desc,$time,$color])
                <div class="px-4 py-3 hover:bg-white/5 cursor-pointer transition-colors">
                    <div class="flex gap-3 items-start">
                        <div class="w-8 h-8 rounded-full bg-{{ $color }}-500/20 flex items-center justify-center shrink-0 mt-0.5">
                            <span class="material-symbols-outlined text-{{ $color }}-400 text-sm">{{ $icon }}</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-bold text-slate-200">{{ $title }}</p>
                            <p class="text-[11px] text-slate-500 mt-0.5 leading-snug">{{ $desc }}</p>
                        </div>
                        <span class="text-[10px] text-slate-600 shrink-0">{{ $time }}</span>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="px-4 py-3 border-t border-white/10 text-center">
                <a href="#" class="text-xs text-primary font-semibold hover:underline">View All Notifications</a>
            </div>
        </div>

        {{-- Create New --}}
        <button class="hidden lg:flex items-center gap-1.5 px-3 py-1.5 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 hover:scale-[1.02] active:scale-95 transition-all shadow-lg shadow-indigo-500/20" onclick="window.location='{{ route('sales.leads') }}#new'">
            <span class="material-symbols-outlined text-[16px]">add</span>
            New Lead
        </button>

        {{-- Divider --}}
        <div class="hidden lg:block w-px h-6 bg-white/10"></div>

        {{-- Profile --}}
        <div class="relative" id="profileMenu">
            <button onclick="toggleProfile()" class="flex items-center gap-2 group">
                <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-indigo-500 to-cyan-400 p-[2px]">
                    <div class="w-full h-full rounded-full border-2 border-[#0F0F1A] bg-indigo-600 flex items-center justify-center">
                        <span class="material-symbols-outlined text-white text-sm">person</span>
                    </div>
                </div>
                <span class="hidden lg:block text-sm font-semibold group-hover:text-primary transition-colors">{{ $adminName ?? 'Sales Rep' }}</span>
                <span class="material-symbols-outlined text-slate-500 text-sm hidden lg:block">expand_more</span>
            </button>
            <div id="profileDropdown" class="hidden absolute top-12 right-0 w-52 bg-[#1A1A2E] border border-white/10 rounded-xl shadow-2xl z-50 overflow-hidden">
                <div class="px-4 py-3 border-b border-white/10">
                    <p class="text-xs font-bold text-white">{{ $adminName ?? 'Sales Rep' }}</p>
                    <p class="text-[10px] text-indigo-400">{{ $adminRole ?? 'Sales Team' }}</p>
                </div>
                @foreach([['manage_accounts','My Profile','#'],['help','Help Center','#']] as [$icon,$label,$href])
                <a href="{{ $href }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-400 hover:text-white hover:bg-white/5 transition-colors">
                    <span class="material-symbols-outlined text-[16px]">{{ $icon }}</span>{{ $label }}
                </a>
                @endforeach
                <div class="border-t border-white/10">
                    <a href="{{ route('login') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-red-400 hover:bg-red-500/10 transition-colors">
                        <span class="material-symbols-outlined text-[16px]">logout</span>Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>
