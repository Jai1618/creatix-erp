@extends('student._layout')

@section('title', 'My Profile')
@section('breadcrumb', 'My Profile')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Profile Card --}}
    <div class="lg:col-span-1 space-y-5">
        <div class="glass-panel rounded-2xl p-6 flex flex-col items-center text-center">
            <div class="relative mb-4">
                <div class="w-24 h-24 rounded-full bg-gradient-to-br from-primary to-secondary p-0.5">
                    <div class="w-full h-full rounded-full bg-surface-container flex items-center justify-center text-3xl font-headline font-bold text-primary">AS</div>
                </div>
                <div class="absolute bottom-0 right-0 w-6 h-6 rounded-full bg-success-green border-2 border-background flex items-center justify-center">
                    <span class="material-symbols-outlined text-white" style="font-size:12px;">check</span>
                </div>
            </div>
            <h2 class="text-lg font-headline font-bold text-on-surface">Aryan Sharma</h2>
            <p class="text-sm text-on-surface-variant mb-1">EN2024001</p>
            <span class="badge bg-primary/10 text-primary border border-primary/20 mb-4">Active Student</span>
            <div class="w-full space-y-2 text-left">
                @foreach([
                    ['icon'=>'school','label'=>'Course','val'=>'B.Tech Computer Science'],
                    ['icon'=>'layers','label'=>'Semester','val'=>'3rd Semester'],
                    ['icon'=>'groups','label'=>'Batch','val'=>'2024-28 · Section A'],
                    ['icon'=>'calendar_today','label'=>'Admitted','val'=>'July 2024'],
                ] as $info)
                <div class="flex items-center gap-3 p-2.5 rounded-lg bg-surface-container border border-surface-border">
                    <span class="material-symbols-outlined text-primary" style="font-size:16px;">{{ $info['icon'] }}</span>
                    <div>
                        <div class="text-[9px] text-on-surface-variant uppercase tracking-wider">{{ $info['label'] }}</div>
                        <div class="text-xs font-medium text-on-surface">{{ $info['val'] }}</div>
                    </div>
                </div>
                @endforeach
            </div>
            <button class="mt-4 w-full flex items-center justify-center gap-2 bg-primary/10 hover:bg-primary/20 border border-primary/20 text-primary text-xs font-semibold py-2.5 rounded-lg transition-colors">
                <span class="material-symbols-outlined" style="font-size:16px;">edit</span> Edit Profile
            </button>
        </div>

        {{-- Contact Info --}}
        <div class="glass-panel rounded-2xl p-5">
            <h3 class="text-sm font-headline font-semibold text-on-surface mb-4">Contact Information</h3>
            <div class="space-y-3">
                @foreach([
                    ['icon'=>'email','label'=>'Email','val'=>'aryan.sharma@creatix.edu'],
                    ['icon'=>'phone','label'=>'Phone','val'=>'+91 98765 43210'],
                    ['icon'=>'home','label'=>'Address','val'=>'123 MG Road, Pune 411001'],
                    ['icon'=>'emergency','label'=>'Emergency','val'=>'+91 98700 12345'],
                ] as $c)
                <div class="flex items-start gap-3">
                    <span class="material-symbols-outlined text-on-surface-variant mt-0.5" style="font-size:16px;">{{ $c['icon'] }}</span>
                    <div>
                        <div class="text-[9px] text-on-surface-variant uppercase tracking-wider">{{ $c['label'] }}</div>
                        <div class="text-xs text-on-surface">{{ $c['val'] }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Right: Academic Details --}}
    <div class="lg:col-span-2 space-y-5">

        {{-- Academic Summary --}}
        <div class="glass-panel rounded-2xl p-5">
            <h3 class="text-sm font-headline font-semibold text-on-surface mb-4">Academic Summary</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-5">
                @foreach([
                    ['label'=>'CGPA','val'=>'8.4','sub'=>'Current','col'=>'primary'],
                    ['label'=>'Attendance','val'=>'92%','sub'=>'Overall','col'=>'secondary'],
                    ['label'=>'Credits','val'=>'72','sub'=>'Earned','col'=>'tertiary'],
                    ['label'=>'Rank','val'=>'#12','sub'=>'In Batch','col'=>'primary'],
                ] as $s)
                <div class="bg-surface-container rounded-xl p-3 border border-surface-border text-center">
                    <div class="text-xl font-headline font-bold text-{{ $s['col'] }}">{{ $s['val'] }}</div>
                    <div class="text-[9px] text-on-surface-variant uppercase tracking-wider mt-0.5">{{ $s['sub'] }}</div>
                    <div class="text-[10px] font-semibold text-on-surface mt-0.5">{{ $s['label'] }}</div>
                </div>
                @endforeach
            </div>

            {{-- Semester Grades --}}
            <h4 class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider mb-3">Semester-wise GPA</h4>
            <div class="space-y-2">
                @foreach([
                    ['sem'=>'Semester 1','gpa'=>8.2,'max'=>10],
                    ['sem'=>'Semester 2','gpa'=>8.6,'max'=>10],
                    ['sem'=>'Semester 3 (Current)','gpa'=>8.4,'max'=>10],
                ] as $s)
                <div class="flex items-center gap-3">
                    <span class="text-xs text-on-surface-variant w-36 shrink-0">{{ $s['sem'] }}</span>
                    <div class="flex-1 progress-bar">
                        <div class="progress-fill bg-gradient-to-r from-primary to-secondary" style="width:{{ ($s['gpa']/$s['max'])*100 }}%"></div>
                    </div>
                    <span class="text-xs font-semibold text-on-surface w-8 text-right">{{ $s['gpa'] }}</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Enrolled Subjects --}}
        <div class="glass-panel rounded-2xl p-5">
            <h3 class="text-sm font-headline font-semibold text-on-surface mb-4">Current Semester Subjects</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-xs">
                    <thead>
                        <tr class="text-on-surface-variant border-b border-surface-border">
                            <th class="text-left py-2 font-semibold uppercase tracking-wider text-[10px] pb-3">Code</th>
                            <th class="text-left py-2 font-semibold uppercase tracking-wider text-[10px] pb-3">Subject</th>
                            <th class="text-left py-2 font-semibold uppercase tracking-wider text-[10px] pb-3">Teacher</th>
                            <th class="text-center py-2 font-semibold uppercase tracking-wider text-[10px] pb-3">Credits</th>
                            <th class="text-center py-2 font-semibold uppercase tracking-wider text-[10px] pb-3">Attendance</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-border">
                        @foreach([
                            ['code'=>'CS301','name'=>'Data Structures & Algorithms','teacher'=>'Dr. Alan Turing','credits'=>4,'att'=>95],
                            ['code'=>'EE205','name'=>'Digital Logic Design','teacher'=>'Prof. Ada Lovelace','credits'=>3,'att'=>88],
                            ['code'=>'MA201','name'=>'Discrete Mathematics','teacher'=>'Prof. R. Kumar','credits'=>4,'att'=>92],
                            ['code'=>'CS205','name'=>'Database Management','teacher'=>'Dr. J. Smith','credits'=>3,'att'=>90],
                            ['code'=>'CS290','name'=>'Communication Skills','teacher'=>'Ms. Priya R.','credits'=>2,'att'=>97],
                        ] as $sub)
                        <tr class="hover:bg-surface-container transition-colors">
                            <td class="py-3"><span class="badge bg-primary/10 text-primary border border-primary/20">{{ $sub['code'] }}</span></td>
                            <td class="py-3 font-medium text-on-surface">{{ $sub['name'] }}</td>
                            <td class="py-3 text-on-surface-variant">{{ $sub['teacher'] }}</td>
                            <td class="py-3 text-center font-semibold text-on-surface">{{ $sub['credits'] }}</td>
                            <td class="py-3 text-center">
                                <span class="font-semibold {{ $sub['att'] >= 90 ? 'text-success-green' : ($sub['att'] >= 75 ? 'text-warning-amber' : 'text-danger-red') }}">{{ $sub['att'] }}%</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Documents --}}
        <div class="glass-panel rounded-2xl p-5">
            <h3 class="text-sm font-headline font-semibold text-on-surface mb-4">My Documents</h3>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                @foreach([
                    ['icon'=>'badge','name'=>'Student ID Card','type'=>'PDF'],
                    ['icon'=>'description','name'=>'Admission Letter','type'=>'PDF'],
                    ['icon'=>'receipt_long','name'=>'Fee Receipt - Sem 3','type'=>'PDF'],
                    ['icon'=>'workspace_premium','name'=>'Course Completion - Sem 2','type'=>'PDF'],
                    ['icon'=>'photo_camera','name'=>'Passport Photo','type'=>'JPG'],
                    ['icon'=>'article','name'=>'Bonafide Certificate','type'=>'PDF'],
                ] as $doc)
                <div class="flex items-center gap-3 p-3 rounded-lg bg-surface-container border border-surface-border hover:border-primary/30 transition-colors cursor-pointer group">
                    <span class="material-symbols-outlined text-primary" style="font-size:20px;">{{ $doc['icon'] }}</span>
                    <div class="flex-1 min-w-0">
                        <div class="text-[11px] font-medium text-on-surface truncate group-hover:text-primary transition-colors">{{ $doc['name'] }}</div>
                        <div class="text-[9px] text-on-surface-variant">{{ $doc['type'] }}</div>
                    </div>
                    <span class="material-symbols-outlined text-on-surface-variant group-hover:text-primary transition-colors" style="font-size:16px;font-variation-settings:'FILL' 0;">download</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
