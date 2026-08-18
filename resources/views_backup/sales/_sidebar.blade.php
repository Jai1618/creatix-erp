{{-- ============================================================
     Creatix ERP – Sales Sidebar
     Usage: @include('sales._sidebar', ['activePage' => 'dashboard'])
     ============================================================ --}}

<aside id="adminSidebar"
    class="fixed left-0 top-0 h-full w-64 bg-[#16213E] border-r border-white/10 flex flex-col pt-4 pb-6 z-50 transition-all duration-300 ease-in-out overflow-y-auto sidebar-scroll">

    {{-- Brand --}}
    <div class="px-5 mb-6 flex items-center gap-3">
        <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-violet-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-500/20 shrink-0">
            <span class="material-symbols-outlined text-white text-xl">school</span>
        </div>
        <div>
            <h1 class="font-headline font-extrabold text-base text-primary tracking-tight leading-tight">Creatix ERP</h1>
            <p class="text-[10px] uppercase tracking-widest text-slate-500 font-bold">Sales Console</p>
        </div>
        {{-- Mobile close button --}}
        <button id="sidebarClose" class="ml-auto lg:hidden text-slate-400 hover:text-white">
            <span class="material-symbols-outlined">close</span>
        </button>
    </div>

    {{-- Role Badge --}}
    <div class="mx-3 mb-4 p-3 rounded-xl bg-[#1A1A2E] border border-white/5 flex items-center gap-3">
        <div class="w-9 h-9 rounded-full bg-gradient-to-tr from-indigo-500 to-cyan-400 p-[2px] shrink-0">
            <div class="w-full h-full rounded-full border-2 border-[#16213E] bg-indigo-600 flex items-center justify-center">
                <span class="material-symbols-outlined text-white text-sm">manage_accounts</span>
            </div>
        </div>
        <div class="flex-1 min-w-0">
            <span class="text-xs font-bold text-slate-100 block">{{ $adminName ?? 'Sales Executive' }}</span>
            <span class="text-[10px] text-indigo-400 font-semibold">{{ $adminRole ?? 'Sales Team' }}</span>
        </div>
        <span class="flex h-2 w-2 relative shrink-0">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-400"></span>
        </span>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 px-2 space-y-0.5">

        {{-- 1. Dashboard --}}
        <a href="{{ route('sales.dashboard') }}"
            class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 group {{ ($activePage ?? '') === 'dashboard' ? 'bg-primary/10 text-primary border-r-[3px] border-primary' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
            <span class="material-symbols-outlined text-[20px] shrink-0">dashboard</span>
            <span class="text-sm font-semibold">Dashboard</span>
        </a>

        {{-- 2. Lead Management --}}
        <div x-data="{ open: {{ in_array($activePage ?? '', ['leads','leads-new','leads-status','leads-notes','leads-followup']) ? 'true' : 'false' }} }">
            <button @click="open = !open"
                class="w-full nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 group {{ in_array($activePage ?? '', ['leads','leads-new','leads-status','leads-notes','leads-followup']) ? 'bg-violet-500/10 text-violet-400' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                <span class="material-symbols-outlined text-[20px] shrink-0">hub</span>
                <span class="text-sm font-semibold flex-1 text-left">Lead Management</span>
                <span class="material-symbols-outlined text-sm transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
            </button>
            <div x-show="open" x-transition class="pl-8 mt-0.5 space-y-0.5">
                <a href="{{ route('sales.leads') }}" class="sub-item flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition-all {{ ($activePage ?? '') === 'leads' ? 'text-violet-400 bg-violet-500/10' : 'text-slate-500 hover:text-white hover:bg-white/5' }}">
                    <span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>All Leads
                </a>
                <a href="{{ route('sales.leads.new') }}" class="sub-item flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition-all {{ ($activePage ?? '') === 'leads-new' ? 'text-violet-400 bg-violet-500/10' : 'text-slate-500 hover:text-white hover:bg-white/5' }}">
                    <span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>New Lead
                </a>
                <a href="{{ route('sales.leads.status') }}" class="sub-item flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition-all {{ ($activePage ?? '') === 'leads-status' ? 'text-violet-400 bg-violet-500/10' : 'text-slate-500 hover:text-white hover:bg-white/5' }}">
                    <span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>Lead Status
                </a>
                <a href="{{ route('sales.leads.notes') }}" class="sub-item flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition-all {{ ($activePage ?? '') === 'leads-notes' ? 'text-violet-400 bg-violet-500/10' : 'text-slate-500 hover:text-white hover:bg-white/5' }}">
                    <span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>Call Notes
                </a>
                <a href="{{ route('sales.leads.followup') }}" class="sub-item flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition-all {{ ($activePage ?? '') === 'leads-followup' ? 'text-violet-400 bg-violet-500/10' : 'text-slate-500 hover:text-white hover:bg-white/5' }}">
                    <span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>Next Follow-up
                </a>
            </div>
        </div>

        {{-- 3. Admission Management --}}
        <div x-data="{ open: {{ in_array($activePage ?? '', ['admission','admission-reg','admission-docs','admission-fees','admission-discount','admission-receipt']) ? 'true' : 'false' }} }">
            <button @click="open = !open"
                class="w-full nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 group {{ in_array($activePage ?? '', ['admission','admission-reg','admission-docs','admission-fees','admission-discount','admission-receipt']) ? 'bg-cyan-500/10 text-cyan-400' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                <span class="material-symbols-outlined text-[20px] shrink-0">person_add</span>
                <span class="text-sm font-semibold flex-1 text-left">Admissions</span>
                <span class="material-symbols-outlined text-sm transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
            </button>
            <div x-show="open" x-transition class="pl-8 mt-0.5 space-y-0.5">
                <a href="{{ route('sales.admission') }}" class="sub-item flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition-all {{ ($activePage ?? '') === 'admission' ? 'text-cyan-400 bg-cyan-500/10' : 'text-slate-500 hover:text-white hover:bg-white/5' }}">
                    <span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>Overview
                </a>
                <a href="{{ route('sales.admission.register') }}" class="sub-item flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition-all {{ ($activePage ?? '') === 'admission-reg' ? 'text-cyan-400 bg-cyan-500/10' : 'text-slate-500 hover:text-white hover:bg-white/5' }}">
                    <span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>Student Registration
                </a>
                <a href="{{ route('sales.admission.documents') }}" class="sub-item flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition-all {{ ($activePage ?? '') === 'admission-docs' ? 'text-cyan-400 bg-cyan-500/10' : 'text-slate-500 hover:text-white hover:bg-white/5' }}">
                    <span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>Document Upload
                </a>
                <a href="{{ route('sales.admission.fees') }}" class="sub-item flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition-all {{ ($activePage ?? '') === 'admission-fees' ? 'text-cyan-400 bg-cyan-500/10' : 'text-slate-500 hover:text-white hover:bg-white/5' }}">
                    <span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>Fee Entry
                </a>
                <a href="{{ route('sales.admission.discount') }}" class="sub-item flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition-all {{ ($activePage ?? '') === 'admission-discount' ? 'text-cyan-400 bg-cyan-500/10' : 'text-slate-500 hover:text-white hover:bg-white/5' }}">
                    <span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>Discount / Scholarship
                </a>
                <a href="{{ route('sales.admission.receipt') }}" class="sub-item flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition-all {{ ($activePage ?? '') === 'admission-receipt' ? 'text-cyan-400 bg-cyan-500/10' : 'text-slate-500 hover:text-white hover:bg-white/5' }}">
                    <span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>Receipt Generation
                </a>
            </div>
        </div>
        
        {{-- 4. Student Management --}}
        <div x-data="{ open: {{ in_array($activePage ?? '', ['students','students-profile','students-courses','students-fees']) ? 'true' : 'false' }} }">
            <button @click="open = !open"
                class="w-full nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 group {{ in_array($activePage ?? '', ['students','students-profile','students-courses','students-fees']) ? 'bg-emerald-500/10 text-emerald-400' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                <span class="material-symbols-outlined text-[20px] shrink-0">group</span>
                <span class="text-sm font-semibold flex-1 text-left">Student Mgmt</span>
                <span class="material-symbols-outlined text-sm transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
            </button>
            <div x-show="open" x-transition class="pl-8 mt-0.5 space-y-0.5">
                <a href="{{ route('sales.students') }}" class="sub-item flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition-all {{ ($activePage ?? '') === 'students' ? 'text-emerald-400 bg-emerald-500/10' : 'text-slate-500 hover:text-white hover:bg-white/5' }}">
                    <span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>All Students
                </a>
                <a href="{{ route('sales.students.profile') }}" class="sub-item flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition-all {{ ($activePage ?? '') === 'students-profile' ? 'text-emerald-400 bg-emerald-500/10' : 'text-slate-500 hover:text-white hover:bg-white/5' }}">
                    <span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>Student Profile
                </a>
                <a href="{{ route('sales.students.courses') }}" class="sub-item flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition-all {{ ($activePage ?? '') === 'students-courses' ? 'text-emerald-400 bg-emerald-500/10' : 'text-slate-500 hover:text-white hover:bg-white/5' }}">
                    <span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>Course Allocation
                </a>
                <a href="{{ route('sales.students.fees') }}" class="sub-item flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition-all {{ ($activePage ?? '') === 'students-fees' ? 'text-emerald-400 bg-emerald-500/10' : 'text-slate-500 hover:text-white hover:bg-white/5' }}">
                    <span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>Fee Status
                </a>
            </div>
        </div>

        {{-- 5. Reports & Analytics --}}
        <div x-data="{ open: {{ in_array($activePage ?? '', ['reports','reports-leads','reports-admission','reports-sales']) ? 'true' : 'false' }} }">
            <button @click="open = !open"
                class="w-full nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 group {{ in_array($activePage ?? '', ['reports','reports-leads','reports-admission','reports-sales']) ? 'bg-orange-500/10 text-orange-400' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                <span class="material-symbols-outlined text-[20px] shrink-0">analytics</span>
                <span class="text-sm font-semibold flex-1 text-left">Reports</span>
                <span class="material-symbols-outlined text-sm transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
            </button>
            <div x-show="open" x-transition class="pl-8 mt-0.5 space-y-0.5">
                <a href="{{ route('sales.reports') }}" class="sub-item flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition-all {{ ($activePage ?? '') === 'reports' ? 'text-orange-400 bg-orange-500/10' : 'text-slate-500 hover:text-white hover:bg-white/5' }}">
                    <span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>Overview
                </a>
                <a href="{{ route('sales.reports.leads') }}" class="sub-item flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition-all {{ ($activePage ?? '') === 'reports-leads' ? 'text-orange-400 bg-orange-500/10' : 'text-slate-500 hover:text-white hover:bg-white/5' }}">
                    <span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>Lead Conversion Report
                </a>
                <a href="{{ route('sales.reports.admission') }}" class="sub-item flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition-all {{ ($activePage ?? '') === 'reports-admission' ? 'text-orange-400 bg-orange-500/10' : 'text-slate-500 hover:text-white hover:bg-white/5' }}">
                    <span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>Admission Report
                </a>
                <a href="{{ route('sales.reports.sales') }}" class="sub-item flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition-all {{ ($activePage ?? '') === 'reports-sales' ? 'text-orange-400 bg-orange-500/10' : 'text-slate-500 hover:text-white hover:bg-white/5' }}">
                    <span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>Sales Performance Report
                </a>
            </div>
        </div>

    </nav>

    {{-- Footer --}}
    <div class="px-2 pt-3 mt-3 border-t border-white/5 space-y-0.5">
        <a href="#" class="flex items-center gap-3 px-3 py-2 rounded-lg text-slate-500 hover:text-white hover:bg-white/5 text-sm transition-all">
            <span class="material-symbols-outlined text-[18px]">help</span>
            <span class="font-medium">Help Center</span>
        </a>
        <a href="{{ route('login') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-red-400 hover:bg-red-500/10 text-sm transition-all">
            <span class="material-symbols-outlined text-[18px]">logout</span>
            <span class="font-medium">Logout</span>
        </a>
    </div>
</aside>

{{-- Mobile Overlay --}}
<div id="sidebarOverlay" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-40 hidden lg:hidden" onclick="closeSidebar()"></div>
