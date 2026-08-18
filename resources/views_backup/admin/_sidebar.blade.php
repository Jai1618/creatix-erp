{{-- ============================================================
     Creatix ERP – Admin Sidebar (Shared Partial)
     Usage: @include('admin._sidebar', ['activePage' => 'dashboard'])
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
            <p class="text-[10px] uppercase tracking-widest text-slate-500 font-bold">Admin Console</p>
        </div>
        {{-- Mobile close button --}}
        <button id="sidebarClose" class="ml-auto lg:hidden text-slate-400 hover:text-white">
            <span class="material-symbols-outlined">close</span>
        </button>
    </div>

    @php
        $sidebarUser = auth()->user();
        $sidebarName = $sidebarUser?->name ?? ($adminName ?? 'Administrator');
        $sidebarRole = $sidebarUser?->role === 'admin' ? 'Super Admin' : ucfirst($sidebarUser?->role ?? 'Admin');
    @endphp

    {{-- Role Badge --}}
    <div class="mx-3 mb-4 p-3 rounded-xl bg-[#1A1A2E] border border-white/5 flex items-center gap-3">
        <div class="w-9 h-9 rounded-full bg-gradient-to-tr from-indigo-500 to-cyan-400 p-[2px] shrink-0">
            <div class="w-full h-full rounded-full border-2 border-[#16213E] bg-indigo-600 flex items-center justify-center">
                <span class="material-symbols-outlined text-white text-sm">manage_accounts</span>
            </div>
        </div>
        <div class="flex-1 min-w-0">
            <span class="text-xs font-bold text-slate-100 block truncate">{{ $sidebarName }}</span>
            <span class="text-[10px] text-indigo-400 font-semibold">{{ $sidebarRole }}</span>
        </div>
        <span class="flex h-2 w-2 relative shrink-0">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-400"></span>
        </span>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 px-2 space-y-0.5">

        {{-- 1. Dashboard --}}
        <a href="{{ route('admin.dashboard') }}"
            class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 group {{ ($activePage ?? '') === 'dashboard' ? 'bg-primary/10 text-primary border-r-[3px] border-primary' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
            <span class="material-symbols-outlined text-[20px] shrink-0">dashboard</span>
            <span class="text-sm font-semibold">Dashboard</span>
        </a>

        {{-- 2. Admission & CRM --}}
        <div x-data="{ open: {{ in_array($activePage ?? '', ['leads','followup','registration','documents','admission-status']) ? 'true' : 'false' }} }">
            <button @click="open = !open"
                class="w-full nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 group {{ in_array($activePage ?? '', ['leads','followup','registration','documents','admission-status']) ? 'bg-violet-500/10 text-violet-400' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                <span class="material-symbols-outlined text-[20px] shrink-0">hub</span>
                <span class="text-sm font-semibold flex-1 text-left">Admission & CRM</span>
                <span class="material-symbols-outlined text-sm transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
            </button>
            <div x-show="open" x-transition class="pl-8 mt-0.5 space-y-0.5">
                @foreach([['leads','Leads', 'admin.crm.leads'],['followup','Follow-up', 'admin.crm.followup'],['registration','Registration', 'admin.crm.registration'],['documents','Doc Verification', 'admin.crm.documents'],['admission-status','Admission Status', 'admin.crm.status']] as [$key, $label, $route])
                <a href="{{ route($route) }}" class="sub-item flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition-all {{ ($activePage ?? '') === $key ? 'text-violet-400 bg-violet-500/10' : 'text-slate-500 hover:text-white hover:bg-white/5' }}">
                    <span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>{{ $label }}
                </a>
                @endforeach
            </div>
        </div>

        {{-- 3. Student Management --}}
        <div x-data="{ open: {{ in_array($activePage ?? '', ['students','student-profile','batch-allocation','student-attendance','student-progress','certificates','student-documents']) ? 'true' : 'false' }} }">
            <button @click="open = !open"
                class="w-full nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 group {{ in_array($activePage ?? '', ['students','student-profile','batch-allocation','student-attendance','student-progress','certificates','student-documents']) ? 'bg-cyan-500/10 text-cyan-400' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                <span class="material-symbols-outlined text-[20px] shrink-0">group</span>
                <span class="text-sm font-semibold flex-1 text-left">Students</span>
                <span class="material-symbols-outlined text-sm transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
            </button>
            <div x-show="open" x-transition class="pl-8 mt-0.5 space-y-0.5">
                @foreach([['students','All Students','admin.students'],['student-profile','Student Profile','admin.students.profile'],['batch-allocation','Batch Allocation','admin.students.batch'],['student-attendance','Attendance Report','admin.students.attendance'],['student-progress','Progress Report','admin.students.progress'],['certificates','Certificates','admin.students.certificates'],['student-documents','Documents','admin.students.documents']] as [$key,$label,$route])
                <a href="{{ route($route) }}" class="sub-item flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition-all {{ ($activePage ?? '') === $key ? 'text-cyan-400 bg-cyan-500/10' : 'text-slate-500 hover:text-white hover:bg-white/5' }}">
                    <span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>{{ $label }}
                </a>
                @endforeach
            </div>
        </div>

        {{-- 4. Teacher & Staff --}}
        <div x-data="{ open: {{ in_array($activePage ?? '', ['teachers','staff-profile','qr-attendance','staff-leave','performance']) ? 'true' : 'false' }} }">
            <button @click="open = !open"
                class="w-full nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 group {{ in_array($activePage ?? '', ['teachers','staff-profile','qr-attendance','staff-leave','performance']) ? 'bg-emerald-500/10 text-emerald-400' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                <span class="material-symbols-outlined text-[20px] shrink-0">record_voice_over</span>
                <span class="text-sm font-semibold flex-1 text-left">Teacher & Staff</span>
                <span class="material-symbols-outlined text-sm transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
            </button>
            <div x-show="open" x-transition class="pl-8 mt-0.5 space-y-0.5">
                @foreach([['teachers','Teacher Profile','admin.teachers'],['staff-profile','Staff Profile','admin.staff.profile'],['qr-attendance','QR Attendance','admin.staff.qr'],['staff-leave','Leave Management','admin.staff.leave'],['performance','Performance','admin.staff.performance']] as [$key,$label,$route])
                <a href="{{ route($route) }}" class="sub-item flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition-all {{ ($activePage ?? '') === $key ? 'text-emerald-400 bg-emerald-500/10' : 'text-slate-500 hover:text-white hover:bg-white/5' }}">
                    <span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>{{ $label }}
                </a>
                @endforeach
            </div>
        </div>

        {{-- 5. Course & Batch --}}
        <div x-data="{ open: {{ in_array($activePage ?? '', ['courses','batches','timetable','teacher-allocation']) ? 'true' : 'false' }} }">
            <button @click="open = !open"
                class="w-full nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 group {{ in_array($activePage ?? '', ['courses','batches','timetable','teacher-allocation']) ? 'bg-orange-500/10 text-orange-400' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                <span class="material-symbols-outlined text-[20px] shrink-0">layers</span>
                <span class="text-sm font-semibold flex-1 text-left">Courses & Batches</span>
                <span class="material-symbols-outlined text-sm transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
            </button>
            <div x-show="open" x-transition class="pl-8 mt-0.5 space-y-0.5">
                @foreach([['courses','Manage Courses','admin.courses'],['batches','Batch Management','admin.courses.batches'],['timetable','Timetable','admin.courses.timetable'],['teacher-allocation','Teacher Allocation','admin.courses.teacher-allocation']] as [$key,$label,$route])
                <a href="{{ route($route) }}" class="sub-item flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition-all {{ ($activePage ?? '') === $key ? 'text-orange-400 bg-orange-500/10' : 'text-slate-500 hover:text-white hover:bg-white/5' }}">
                    <span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>{{ $label }}
                </a>
                @endforeach
            </div>
        </div>

        {{-- 6. Fee Management --}}
        <div x-data="{ open: {{ in_array($activePage ?? '', ['fees','pending-fees','discounts','receipts','online-payments']) ? 'true' : 'false' }} }">
            <button @click="open = !open"
                class="w-full nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 group {{ in_array($activePage ?? '', ['fees','pending-fees','discounts','receipts','online-payments']) ? 'bg-amber-500/10 text-amber-400' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                <span class="material-symbols-outlined text-[20px] shrink-0">payments</span>
                <span class="text-sm font-semibold flex-1 text-left">Fee Management</span>
                <span class="material-symbols-outlined text-sm transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
            </button>
            <div x-show="open" x-transition class="pl-8 mt-0.5 space-y-0.5">
                @foreach([['fees','Fee Collection','admin.fees'],['pending-fees','Pending Dues','admin.fees.pending'],['discounts','Discount/Scholarship','admin.fees.discounts'],['receipts','Receipts & Invoices','admin.fees.receipts'],['online-payments','Online Payments','admin.fees.online']] as [$key,$label,$route])
                <a href="{{ route($route) }}" class="sub-item flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition-all {{ ($activePage ?? '') === $key ? 'text-amber-400 bg-amber-500/10' : 'text-slate-500 hover:text-white hover:bg-white/5' }}">
                    <span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>{{ $label }}
                </a>
                @endforeach
            </div>
        </div>

        {{-- 7. Attendance --}}
        <div x-data="{ open: {{ in_array($activePage ?? '', ['student-att','staff-att','att-reports']) ? 'true' : 'false' }} }">
            <button @click="open = !open"
                class="w-full nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 group {{ in_array($activePage ?? '', ['student-att','staff-att','att-reports']) ? 'bg-teal-500/10 text-teal-400' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                <span class="material-symbols-outlined text-[20px] shrink-0">event_available</span>
                <span class="text-sm font-semibold flex-1 text-left">Attendance</span>
                <span class="material-symbols-outlined text-sm transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
            </button>
            <div x-show="open" x-transition class="pl-8 mt-0.5 space-y-0.5">
                @foreach([['student-att','Student Attendance','admin.attendance.student'],['staff-att','Staff Attendance','admin.attendance.staff'],['att-reports','Reports','admin.attendance.reports']] as [$key,$label,$route])
                <a href="{{ route($route) }}" class="sub-item flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition-all {{ ($activePage ?? '') === $key ? 'text-teal-400 bg-teal-500/10' : 'text-slate-500 hover:text-white hover:bg-white/5' }}">
                    <span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>{{ $label }}
                </a>
                @endforeach
            </div>
        </div>

        {{-- 8. LMS --}}
        <div x-data="{ open: {{ in_array($activePage ?? '', ['lms-modules','lms-materials','lms-assignments','lms-quizzes','lms-progress']) ? 'true' : 'false' }} }">
            <button @click="open = !open"
                class="w-full nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 group {{ in_array($activePage ?? '', ['lms-modules','lms-materials','lms-assignments','lms-quizzes','lms-progress']) ? 'bg-blue-500/10 text-blue-400' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                <span class="material-symbols-outlined text-[20px] shrink-0">auto_stories</span>
                <span class="text-sm font-semibold flex-1 text-left">LMS</span>
                <span class="material-symbols-outlined text-sm transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
            </button>
            <div x-show="open" x-transition class="pl-8 mt-0.5 space-y-0.5">
                @foreach([['lms-modules','Course Modules','admin.lms.modules'],['lms-materials','Study Materials','admin.lms.materials'],['lms-assignments','Assignments','admin.lms.assignments'],['lms-quizzes','Tests & Quizzes','admin.lms.quizzes'],['lms-progress','Student Progress','admin.lms.progress']] as [$key,$label,$route])
                <a href="{{ route($route) }}" class="sub-item flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition-all {{ ($activePage ?? '') === $key ? 'text-blue-400 bg-blue-500/10' : 'text-slate-500 hover:text-white hover:bg-white/5' }}">
                    <span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>{{ $label }}
                </a>
                @endforeach
            </div>
        </div>

        {{-- 9. Placement --}}
        <div x-data="{ open: {{ in_array($activePage ?? '', ['placement-resume','interviews','placement-status','companies']) ? 'true' : 'false' }} }">
            <button @click="open = !open"
                class="w-full nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 group {{ in_array($activePage ?? '', ['placement-resume','interviews','placement-status','companies']) ? 'bg-pink-500/10 text-pink-400' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                <span class="material-symbols-outlined text-[20px] shrink-0">work</span>
                <span class="text-sm font-semibold flex-1 text-left">Placement</span>
                <span class="material-symbols-outlined text-sm transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
            </button>
            <div x-show="open" x-transition class="pl-8 mt-0.5 space-y-0.5">
                @foreach([['placement-resume','Student Resume','admin.placement.resume'],['interviews','Interview Tracking','admin.placement.interviews'],['placement-status','Placement Status','admin.placement.status'],['companies','Company Records','admin.placement.companies']] as [$key,$label,$route])
                <a href="{{ route($route) }}" class="sub-item flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition-all {{ ($activePage ?? '') === $key ? 'text-pink-400 bg-pink-500/10' : 'text-slate-500 hover:text-white hover:bg-white/5' }}">
                    <span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>{{ $label }}
                </a>
                @endforeach
            </div>
        </div>

        {{-- AI Assistant --}}
        <a href="{{ route('ai.assistant') }}"
            class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 group {{ ($activePage ?? '') === 'ai-assistant' ? 'bg-purple-500/10 text-purple-400 border-r-[3px] border-purple-500' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
            <div class="relative">
                <span class="material-symbols-outlined text-[20px] text-secondary group-hover:scale-110 transition-transform">smart_toy</span>
                <div class="absolute -top-1 -right-1 w-1.5 h-1.5 bg-secondary rounded-full animate-pulse"></div>
            </div>
            <span class="text-sm font-semibold text-transparent bg-clip-text bg-gradient-to-r from-secondary to-indigo-400">AI Assistant</span>
        </a>

        {{-- 10. Reports & Analytics --}}
        <a href="{{ route('admin.reports') }}"
            class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 group {{ ($activePage ?? '') === 'reports' ? 'bg-primary/10 text-primary border-r-[3px] border-primary' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
            <span class="material-symbols-outlined text-[20px] shrink-0">analytics</span>
            <span class="text-sm font-semibold">Reports & Analytics</span>
        </a>

        {{-- 11. Settings --}}
        <div x-data="{ open: {{ in_array($activePage ?? '', ['settings','users','branches']) ? 'true' : 'false' }} }">
            <button @click="open = !open"
                class="w-full nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 group {{ in_array($activePage ?? '', ['settings','users','branches']) ? 'bg-slate-500/10 text-slate-300' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                <span class="material-symbols-outlined text-[20px] shrink-0">settings</span>
                <span class="text-sm font-semibold flex-1 text-left">Settings</span>
                <span class="material-symbols-outlined text-sm transition-transform" :class="open ? 'rotate-180' : ''">expand_more</span>
            </button>
            <div x-show="open" x-transition class="pl-8 mt-0.5 space-y-0.5">
                @foreach([['users','User & Roles','admin.users'],['branches','Branch Management','admin.branches.index'],['settings','System Settings','admin.settings']] as [$key,$label,$route])
                <a href="{{ route($route) }}" class="sub-item flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition-all {{ ($activePage ?? '') === $key ? 'text-slate-200 bg-slate-500/10' : 'text-slate-500 hover:text-white hover:bg-white/5' }}">
                    <span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>{{ $label }}
                </a>
                @endforeach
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
