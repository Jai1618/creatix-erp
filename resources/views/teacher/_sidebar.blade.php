{{-- Shared Teacher Sidebar Partial --}}
{{-- Usage: @include('teacher._sidebar', ['active' => 'route-key']) --}}

<nav id="sidebar" class="flex flex-col h-screen py-4 bg-surface-card border-r border-surface-border fixed left-0 top-0 w-60 z-50 overflow-y-auto" style="font-family:'Inter',sans-serif;">
    <div class="px-5 mb-5 flex items-center gap-3 shrink-0">
        <div class="w-8 h-8 rounded-lg bg-primary/20 border border-primary/30 flex items-center justify-center">
            <span class="material-symbols-outlined text-primary" style="font-size:18px;">school</span>
        </div>
        <div>
            <div class="text-primary font-headline font-bold text-base leading-tight">Creatix ERP</div>
            <div class="text-on-surface-variant text-[10px] tracking-wider">Teacher Portal</div>
        </div>
    </div>

    <div class="mx-4 mb-4 p-3 rounded-xl bg-surface-container border border-surface-border flex items-center gap-3">
        <div class="w-9 h-9 rounded-full bg-primary/20 border border-primary/30 flex items-center justify-center shrink-0 font-headline font-bold text-primary text-sm">PS</div>
        <div class="min-w-0">
            <div class="text-on-surface text-xs font-semibold truncate">Dr. Priya Sharma</div>
            <div class="text-on-surface-variant text-[10px] truncate">Senior Faculty – CS</div>
        </div>
    </div>

    <div class="flex-1 px-3 flex flex-col gap-0.5 overflow-y-auto">

        <div class="sidebar-section">Main</div>
        <a href="{{ route('teacher.dashboard') }}" class="sidebar-link {{ ($active??'')==='dashboard'?'active':'' }}">
            <span class="material-symbols-outlined" style="font-size:18px;">dashboard</span> Dashboard
        </a>

        <div class="sidebar-section">Class Management</div>
        <a href="{{ route('teacher.classes.batches') }}" class="sidebar-link {{ ($active??'')==='classes.batches'?'active':'' }}">
            <span class="material-symbols-outlined" style="font-size:18px;">groups</span> Batch-wise Classes
        </a>
        <a href="{{ route('teacher.classes.schedule') }}" class="sidebar-link {{ ($active??'')==='classes.schedule'?'active':'' }}">
            <span class="material-symbols-outlined" style="font-size:18px;">calendar_month</span> Class Schedule
        </a>
        <a href="{{ route('teacher.classes.start') }}" class="sidebar-link {{ ($active??'')==='classes.start'?'active':'' }}">
            <span class="material-symbols-outlined" style="font-size:18px;">play_circle</span> Start Class
        </a>

        <div class="sidebar-section">Attendance</div>
        <div>
            <button onclick="toggleSubmenu('att-student')" class="sidebar-link w-full justify-between">
                <span class="flex items-center gap-2.5">
                    <span class="material-symbols-outlined" style="font-size:18px;">how_to_reg</span> Student Attendance
                </span>
                <span id="chevron-att-student" class="material-symbols-outlined chevron {{ in_array($active??'', ['attendance.student','attendance.student-report'])?'open':'' }}" style="font-size:16px;fill:0;">expand_more</span>
            </button>
            <div id="att-student" class="submenu {{ in_array($active??'', ['attendance.student','attendance.student-report'])?'open':'' }}">
                <a href="{{ route('teacher.attendance.student') }}" class="submenu-link {{ ($active??'')==='attendance.student'?'active':'' }}">
                    <span class="material-symbols-outlined" style="font-size:14px;fill:0;">qr_code_2</span> Generate QR Code
                </a>
                <a href="{{ route('teacher.attendance.student-report') }}" class="submenu-link {{ ($active??'')==='attendance.student-report'?'active':'' }}">
                    <span class="material-symbols-outlined" style="font-size:14px;fill:0;">bar_chart</span> Attendance Report
                </a>
            </div>
        </div>
        <div>
            <button onclick="toggleSubmenu('att-teacher')" class="sidebar-link w-full justify-between">
                <span class="flex items-center gap-2.5">
                    <span class="material-symbols-outlined" style="font-size:18px;">badge</span> Teacher Attendance
                </span>
                <span id="chevron-att-teacher" class="material-symbols-outlined chevron {{ in_array($active??'', ['attendance.teacher-checkin','attendance.teacher-checkout'])?'open':'' }}" style="font-size:16px;fill:0;">expand_more</span>
            </button>
            <div id="att-teacher" class="submenu {{ in_array($active??'', ['attendance.teacher-checkin','attendance.teacher-checkout'])?'open':'' }}">
                <a href="{{ route('teacher.attendance.teacher-checkin') }}" class="submenu-link {{ ($active??'')==='attendance.teacher-checkin'?'active':'' }}">
                    <span class="material-symbols-outlined" style="font-size:14px;fill:0;">login</span> QR Check-In
                </a>
                <a href="{{ route('teacher.attendance.teacher-checkout') }}" class="submenu-link {{ ($active??'')==='attendance.teacher-checkout'?'active':'' }}">
                    <span class="material-symbols-outlined" style="font-size:14px;fill:0;">logout</span> QR Check-Out
                </a>
            </div>
        </div>

        <div class="sidebar-section">Assignments</div>
        <a href="{{ route('teacher.assignments') }}" class="sidebar-link {{ ($active??'')==='assignments'?'active':'' }}">
            <span class="material-symbols-outlined" style="font-size:18px;">upload_file</span> Upload Assignments
        </a>
        <a href="{{ route('teacher.assignments.submissions') }}" class="sidebar-link {{ ($active??'')==='assignments.submissions'?'active':'' }}">
            <span class="material-symbols-outlined" style="font-size:18px;">task_alt</span> View Submissions
        </a>

        <div class="sidebar-section">Student Progress</div>
        <a href="{{ route('teacher.progress.marks') }}" class="sidebar-link {{ ($active??'')==='progress.marks'?'active':'' }}">
            <span class="material-symbols-outlined" style="font-size:18px;">edit_note</span> Marks Entry
        </a>
        <a href="{{ route('teacher.progress.remarks') }}" class="sidebar-link {{ ($active??'')==='progress.remarks'?'active':'' }}">
            <span class="material-symbols-outlined" style="font-size:18px;">rate_review</span> Remarks
        </a>
        <a href="{{ route('teacher.progress.tracking') }}" class="sidebar-link {{ ($active??'')==='progress.tracking'?'active':'' }}">
            <span class="material-symbols-outlined" style="font-size:18px;">insights</span> Progress Tracking
        </a>

        <div class="sidebar-section">Test & Assessment</div>
        <a href="{{ route('teacher.tests.create') }}" class="sidebar-link {{ ($active??'')==='tests.create'?'active':'' }}">
            <span class="material-symbols-outlined" style="font-size:18px;">add_circle</span> Create Tests
        </a>
        <a href="{{ route('teacher.tests.results') }}" class="sidebar-link {{ ($active??'')==='tests.results'?'active':'' }}">
            <span class="material-symbols-outlined" style="font-size:18px;">leaderboard</span> Manage Results
        </a>
    </div>

    <div class="px-3 pt-3 border-t border-surface-border mt-2 flex flex-col gap-0.5 shrink-0">
        <a href="{{ route('teacher.grading') }}" class="sidebar-link {{ ($active??'')==='grading'?'active':'' }}">
            <span class="material-symbols-outlined" style="font-size:18px;">grade</span> Grade Book
        </a>
        <a href="{{ route('admin.settings') }}" class="sidebar-link">
            <span class="material-symbols-outlined" style="font-size:18px;">settings</span> Settings
        </a>
    </div>
</nav>
