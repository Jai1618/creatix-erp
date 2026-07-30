{{-- ============================================================
     Creatix ERP – Admin Topbar (Shared Partial)
     Usage: @include('admin._topbar', ['pageTitle' => 'Dashboard'])
     ============================================================ --}}

@php
    $currentUser = auth()->user();
    $displayName = $currentUser?->name ?? ($adminName ?? 'Administrator');
    $displayRole = $currentUser?->role === 'admin' ? 'Super Admin' : ucfirst($currentUser?->role ?? 'Admin');
    $branchName  = $currentUser?->branch?->name ?? 'Main Branch';
@endphp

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
            <input type="text" id="globalSearch" placeholder="Search students, courses, fees... (Ctrl+K)"
                class="w-72 lg:w-96 bg-white/5 border border-white/10 rounded-lg pl-10 pr-4 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-1 focus:ring-primary/50 focus:border-primary/40 transition-all">
        </div>
    </div>

    {{-- Center: Page Title on mobile --}}
    <div class="lg:hidden absolute left-1/2 -translate-x-1/2">
        <span class="text-sm font-bold font-headline text-white">{{ $pageTitle ?? 'Dashboard' }}</span>
    </div>

    {{-- Right: Branch + Actions + Profile --}}
    <div class="flex items-center gap-2 lg:gap-4">
        {{-- Branch Selector --}}
        <button class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-lg bg-[#1A1A2E] border border-white/10 hover:bg-white/5 transition-all">
            <span class="material-symbols-outlined text-cyan-400 text-[16px]">location_on</span>
            <span class="text-xs font-semibold text-slate-300 hidden lg:block">{{ $branchName }}</span>
            <span class="material-symbols-outlined text-slate-500 text-[14px]">expand_more</span>
        </button>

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
                @foreach([['payment','Payment Received','Amit Sharma paid ₹15,000 - Q1 Fee','2 min ago','emerald'],['person_add','New Lead Added','Priya Mehta enquired for Python course','15 min ago','indigo'],['warning','Attendance Alert','Batch DS-Oct23 below 75% threshold','1 hr ago','amber'],['assignment','Quiz Published','Mid-term quiz for Web Dev 101 live','2 hr ago','violet']] as [$icon,$title,$desc,$time,$color])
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
        <button class="hidden lg:flex items-center gap-1.5 px-3 py-1.5 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 hover:scale-[1.02] active:scale-95 transition-all shadow-lg shadow-indigo-500/20" onclick="openCreateModal()">
            <span class="material-symbols-outlined text-[16px]">add</span>
            Create New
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
                <span class="hidden lg:block text-sm font-semibold group-hover:text-primary transition-colors">{{ $displayName }}</span>
                <span class="material-symbols-outlined text-slate-500 text-sm hidden lg:block">expand_more</span>
            </button>
            <div id="profileDropdown" class="hidden absolute top-12 right-0 w-52 bg-[#1A1A2E] border border-white/10 rounded-xl shadow-2xl z-50 overflow-hidden">
                <div class="px-4 py-3 border-b border-white/10">
                    <p class="text-xs font-bold text-white">{{ $displayName }}</p>
                    <p class="text-[10px] text-indigo-400">{{ $displayRole }}</p>
                </div>
                @foreach([['manage_accounts','My Profile','#'],['settings','Settings',route('admin.settings')],['help','Help Center','#']] as [$icon,$label,$href])
                <a href="{{ $href }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-400 hover:text-white hover:bg-white/5 transition-colors">
                    <span class="material-symbols-outlined text-[16px]">{{ $icon }}</span>{{ $label }}
                </a>
                @endforeach
                <div class="border-t border-white/10">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 text-sm text-red-400 hover:bg-red-500/10 transition-colors">
                            <span class="material-symbols-outlined text-[16px]">logout</span>Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
