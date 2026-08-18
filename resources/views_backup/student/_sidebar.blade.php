{{-- Shared Student Sidebar Partial --}}
{{-- Usage: @include('student._sidebar', ['active' => 'route-key']) --}}

<nav id="sidebar" class="flex flex-col h-screen py-4 bg-surface-card border-r border-surface-border fixed left-0 top-0 w-60 z-50 overflow-y-auto" style="font-family:'Inter',sans-serif;">
    <div class="px-5 mb-5 flex items-center gap-3 shrink-0">
        <div class="w-8 h-8 rounded-lg bg-primary/20 border border-primary/30 flex items-center justify-center">
            <span class="material-symbols-outlined text-primary" style="font-size:18px;">school</span>
        </div>
        <div>
            <div class="text-primary font-headline font-bold text-base leading-tight">Creatix ERP</div>
            <div class="text-on-surface-variant text-[10px] tracking-wider">Student Portal</div>
        </div>
    </div>

    <div class="mx-4 mb-4 p-3 rounded-xl bg-surface-container border border-surface-border flex items-center gap-3">
        <div class="w-9 h-9 rounded-full bg-primary/20 border border-primary/30 flex items-center justify-center shrink-0 font-headline font-bold text-primary text-sm">AS</div>
        <div class="min-w-0">
            <div class="text-on-surface text-xs font-semibold truncate">Aryan Sharma</div>
            <div class="text-on-surface-variant text-[10px] truncate">EN2024001 · Sem 3</div>
        </div>
    </div>

    <div class="flex-1 px-3 flex flex-col gap-0.5 overflow-y-auto">

        <div class="sidebar-section">Main</div>
        <a href="{{ route('student.dashboard') }}" class="sidebar-link {{ ($active??'')==='dashboard'?'active':'' }}">
            <span class="material-symbols-outlined" style="font-size:18px;">dashboard</span> Dashboard
        </a>
        <a href="{{ route('student.profile') }}" class="sidebar-link {{ ($active??'')==='profile'?'active':'' }}">
            <span class="material-symbols-outlined" style="font-size:18px;">person</span> My Profile
        </a>

        <div class="sidebar-section">Academics</div>
        <div>
            <button onclick="toggleSubmenu('sub-progress')" class="sidebar-link w-full justify-between">
                <span class="flex items-center gap-2.5">
                    <span class="material-symbols-outlined" style="font-size:18px;">trending_up</span> Course Progress
                </span>
                <span id="chevron-sub-progress" class="material-symbols-outlined chevron {{ in_array($active??'', ['progress','progress.completed','progress.overall'])?'open':'' }}" style="font-size:16px;font-variation-settings:'FILL' 0;">expand_more</span>
            </button>
            <div id="sub-progress" class="submenu {{ in_array($active??'', ['progress','progress.completed','progress.overall'])?'open':'' }}">
                <a href="{{ route('student.progress') }}" class="submenu-link {{ ($active??'')==='progress'?'active':'' }}">
                    <span class="material-symbols-outlined" style="font-size:14px;font-variation-settings:'FILL' 0;">bar_chart</span> Overview
                </a>
                <a href="{{ route('student.progress.completed') }}" class="submenu-link {{ ($active??'')==='progress.completed'?'active':'' }}">
                    <span class="material-symbols-outlined" style="font-size:14px;font-variation-settings:'FILL' 0;">check_circle</span> Completed Modules
                </a>
                <a href="{{ route('student.progress.overall') }}" class="submenu-link {{ ($active??'')==='progress.overall'?'active':'' }}">
                    <span class="material-symbols-outlined" style="font-size:14px;font-variation-settings:'FILL' 0;">insights</span> Overall Progress
                </a>
            </div>
        </div>

        <div>
            <button onclick="toggleSubmenu('sub-attendance')" class="sidebar-link w-full justify-between">
                <span class="flex items-center gap-2.5">
                    <span class="material-symbols-outlined" style="font-size:18px;">how_to_reg</span> Attendance
                </span>
                <span id="chevron-sub-attendance" class="material-symbols-outlined chevron {{ in_array($active??'', ['attendance','attendance.record','attendance.percentage'])?'open':'' }}" style="font-size:16px;font-variation-settings:'FILL' 0;">expand_more</span>
            </button>
            <div id="sub-attendance" class="submenu {{ in_array($active??'', ['attendance','attendance.record','attendance.percentage'])?'open':'' }}">
                <a href="{{ route('student.attendance') }}" class="submenu-link {{ ($active??'')==='attendance'?'active':'' }}">
                    <span class="material-symbols-outlined" style="font-size:14px;font-variation-settings:'FILL' 0;">calendar_month</span> Overview
                </a>
                <a href="{{ route('student.attendance.record') }}" class="submenu-link {{ ($active??'')==='attendance.record'?'active':'' }}">
                    <span class="material-symbols-outlined" style="font-size:14px;font-variation-settings:'FILL' 0;">event_note</span> Attendance Record
                </a>
                <a href="{{ route('student.attendance.percentage') }}" class="submenu-link {{ ($active??'')==='attendance.percentage'?'active':'' }}">
                    <span class="material-symbols-outlined" style="font-size:14px;font-variation-settings:'FILL' 0;">donut_large</span> Percentage
                </a>
            </div>
        </div>

        <a href="{{ route('student.classes.today') }}" class="sidebar-link {{ ($active??'')==='classes.today'?'active':'' }}">
            <span class="material-symbols-outlined" style="font-size:18px;">today</span> Today's Classes
        </a>

        <div>
            <button onclick="toggleSubmenu('sub-assignments')" class="sidebar-link w-full justify-between">
                <span class="flex items-center gap-2.5">
                    <span class="material-symbols-outlined" style="font-size:18px;">assignment</span> Assignments
                </span>
                <span id="chevron-sub-assignments" class="material-symbols-outlined chevron {{ in_array($active??'', ['assignments','assignments.submit'])?'open':'' }}" style="font-size:16px;font-variation-settings:'FILL' 0;">expand_more</span>
            </button>
            <div id="sub-assignments" class="submenu {{ in_array($active??'', ['assignments','assignments.submit'])?'open':'' }}">
                <a href="{{ route('student.assignments') }}" class="submenu-link {{ ($active??'')==='assignments'?'active':'' }}">
                    <span class="material-symbols-outlined" style="font-size:14px;font-variation-settings:'FILL' 0;">list_alt</span> View Assignments
                </a>
                <a href="{{ route('student.assignments.submit') }}" class="submenu-link {{ ($active??'')==='assignments.submit'?'active':'' }}">
                    <span class="material-symbols-outlined" style="font-size:14px;font-variation-settings:'FILL' 0;">upload_file</span> Submit Assignment
                </a>
            </div>
        </div>

        <div class="sidebar-section">Finance</div>
        <div>
            <button onclick="toggleSubmenu('sub-fees')" class="sidebar-link w-full justify-between">
                <span class="flex items-center gap-2.5">
                    <span class="material-symbols-outlined" style="font-size:18px;">payments</span> Fee Status
                </span>
                <span id="chevron-sub-fees" class="material-symbols-outlined chevron {{ in_array($active??'', ['fees','fees.history','fees.pay'])?'open':'' }}" style="font-size:16px;font-variation-settings:'FILL' 0;">expand_more</span>
            </button>
            <div id="sub-fees" class="submenu {{ in_array($active??'', ['fees','fees.history','fees.pay'])?'open':'' }}">
                <a href="{{ route('student.fees') }}" class="submenu-link {{ ($active??'')==='fees'?'active':'' }}">
                    <span class="material-symbols-outlined" style="font-size:14px;font-variation-settings:'FILL' 0;">receipt_long</span> Fee Status
                </a>
                <a href="{{ route('student.fees.history') }}" class="submenu-link {{ ($active??'')==='fees.history'?'active':'' }}">
                    <span class="material-symbols-outlined" style="font-size:14px;font-variation-settings:'FILL' 0;">history</span> Payment History
                </a>
                <a href="{{ route('student.fees.pay') }}" class="submenu-link {{ ($active??'')==='fees.pay'?'active':'' }}">
                    <span class="material-symbols-outlined" style="font-size:14px;font-variation-settings:'FILL' 0;">credit_card</span> Pay Online
                </a>
            </div>
        </div>

        <div class="sidebar-section">Other</div>
        <a href="{{ route('student.notifications') }}" class="sidebar-link {{ ($active??'')==='notifications'?'active':'' }}">
            <span class="material-symbols-outlined" style="font-size:18px;">notifications</span> Notifications
            <span class="ml-auto bg-danger-red text-white text-[9px] font-bold px-1.5 py-0.5 rounded-full">3</span>
        </a>
        <a href="{{ route('student.certificates') }}" class="sidebar-link {{ ($active??'')==='certificates'?'active':'' }}">
            <span class="material-symbols-outlined" style="font-size:18px;">workspace_premium</span> Certificates
        </a>

    </div>

    <div class="px-3 pt-3 border-t border-surface-border mt-2 flex flex-col gap-0.5 shrink-0">
        <a href="{{ route('login') }}" class="sidebar-link text-danger-red hover:text-red-400">
            <span class="material-symbols-outlined" style="font-size:18px;">logout</span> Logout
        </a>
    </div>
</nav>
