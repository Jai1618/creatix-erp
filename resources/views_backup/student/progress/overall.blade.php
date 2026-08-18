@extends('student._layout')

@section('title', 'Overall Progress')
@section('breadcrumb', 'Overall Progress')

@section('content')

{{-- CGPA Trend --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    <div class="lg:col-span-2 glass-panel rounded-2xl p-5">
        <h2 class="text-base font-headline font-semibold text-on-surface mb-4">CGPA Trend</h2>
        <div class="flex items-end gap-3 h-36 mb-2">
            @foreach([
                ['sem'=>'Sem 1','gpa'=>8.2,'max'=>10],
                ['sem'=>'Sem 2','gpa'=>8.6,'max'=>10],
                ['sem'=>'Sem 3','gpa'=>8.4,'max'=>10,'current'=>true],
            ] as $s)
            @php $h = round(($s['gpa']/$s['max'])*100); @endphp
            <div class="flex-1 flex flex-col items-center gap-2">
                <span class="text-xs font-bold {{ isset($s['current']) ? 'text-primary' : 'text-on-surface-variant' }}">{{ $s['gpa'] }}</span>
                <div class="w-full rounded-t-lg {{ isset($s['current']) ? 'bg-gradient-to-t from-primary to-primary/60' : 'bg-surface-container-high' }} transition-all"
                    style="height:{{ $h }}%"></div>
                <span class="text-[10px] text-on-surface-variant">{{ $s['sem'] }}</span>
            </div>
            @endforeach
        </div>
        <div class="border-t border-surface-border pt-3 flex items-center justify-between text-xs text-on-surface-variant">
            <span>Current CGPA: <span class="font-bold text-primary">8.4</span></span>
            <span>Target: <span class="font-bold text-secondary">9.0</span></span>
            <span>Rank: <span class="font-bold text-on-surface">#12 / 80</span></span>
        </div>
    </div>

    {{-- Academic Standing --}}
    <div class="glass-panel rounded-2xl p-5">
        <h2 class="text-base font-headline font-semibold text-on-surface mb-4">Academic Standing</h2>
        <div class="space-y-3">
            @foreach([
                ['label'=>'Current CGPA','val'=>'8.4 / 10','col'=>'primary','icon'=>'grade'],
                ['label'=>'Class Rank','val'=>'#12 / 80','col'=>'secondary','icon'=>'leaderboard'],
                ['label'=>'Credits Earned','val'=>'72 / 120','col'=>'tertiary','icon'=>'workspace_premium'],
                ['label'=>'Backlogs','val'=>'None','col'=>'success-green','icon'=>'check_circle'],
                ['label'=>'Attendance','val'=>'92%','col'=>'secondary','icon'=>'how_to_reg'],
            ] as $s)
            <div class="flex items-center gap-3 p-3 rounded-lg bg-surface-container border border-surface-border">
                <span class="material-symbols-outlined text-{{ $s['col'] }}" style="font-size:18px;">{{ $s['icon'] }}</span>
                <div class="flex-1">
                    <div class="text-[9px] text-on-surface-variant uppercase tracking-wider">{{ $s['label'] }}</div>
                    <div class="text-xs font-bold text-on-surface">{{ $s['val'] }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Subject-wise Grades --}}
<div class="glass-panel rounded-2xl p-5">
    <h2 class="text-base font-headline font-semibold text-on-surface mb-4">Current Semester Grade Summary</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-xs">
            <thead>
                <tr class="border-b border-surface-border">
                    <th class="text-left py-3 text-[10px] font-semibold text-on-surface-variant uppercase tracking-wider pb-3">Subject</th>
                    <th class="text-center py-3 text-[10px] font-semibold text-on-surface-variant uppercase tracking-wider pb-3">Internal (40)</th>
                    <th class="text-center py-3 text-[10px] font-semibold text-on-surface-variant uppercase tracking-wider pb-3">Mid-Sem (30)</th>
                    <th class="text-center py-3 text-[10px] font-semibold text-on-surface-variant uppercase tracking-wider pb-3">End-Sem (30)</th>
                    <th class="text-center py-3 text-[10px] font-semibold text-on-surface-variant uppercase tracking-wider pb-3">Total (100)</th>
                    <th class="text-center py-3 text-[10px] font-semibold text-on-surface-variant uppercase tracking-wider pb-3">Grade</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-surface-border">
                @foreach([
                    ['code'=>'CS301','name'=>'Data Structures & Algorithms','int'=>36,'mid'=>27,'end'=>'—','total'=>'—','grade'=>'Ongoing'],
                    ['code'=>'EE205','name'=>'Digital Logic Design','int'=>32,'mid'=>24,'end'=>'—','total'=>'—','grade'=>'Ongoing'],
                    ['code'=>'MA201','name'=>'Discrete Mathematics','int'=>38,'mid'=>28,'end'=>'—','total'=>'—','grade'=>'Ongoing'],
                    ['code'=>'CS205','name'=>'Database Management','int'=>33,'mid'=>25,'end'=>'—','total'=>'—','grade'=>'Ongoing'],
                    ['code'=>'CS290','name'=>'Communication Skills','int'=>39,'mid'=>29,'end'=>'—','total'=>'—','grade'=>'Ongoing'],
                    ['code'=>'CS201','name'=>'OOP with Java (Sem 2)','int'=>37,'mid'=>26,'end'=>28,'total'=>91,'grade'=>'O'],
                    ['code'=>'MA101','name'=>'Engineering Mathematics (Sem 1)','int'=>35,'mid'=>25,'end'=>26,'total'=>86,'grade'=>'A+'],
                ] as $g)
                <tr class="hover:bg-surface-container transition-colors">
                    <td class="py-3">
                        <span class="text-[9px] font-bold bg-primary/10 text-primary border border-primary/20 px-1.5 py-0.5 rounded mr-2">{{ $g['code'] }}</span>
                        <span class="font-medium text-on-surface">{{ $g['name'] }}</span>
                    </td>
                    <td class="py-3 text-center font-semibold text-on-surface">{{ $g['int'] }}</td>
                    <td class="py-3 text-center font-semibold text-on-surface">{{ $g['mid'] }}</td>
                    <td class="py-3 text-center text-on-surface-variant">{{ $g['end'] }}</td>
                    <td class="py-3 text-center font-bold text-on-surface">{{ $g['total'] }}</td>
                    <td class="py-3 text-center">
                        @if($g['grade'] === 'Ongoing')
                            <span class="badge bg-warning-amber/10 text-warning-amber border border-warning-amber/20 text-[9px]">Ongoing</span>
                        @else
                            <span class="badge {{ $g['grade'] === 'O' ? 'bg-success-green/10 text-success-green border-success-green/20' : 'bg-primary/10 text-primary border-primary/20' }} border text-[10px] font-bold">{{ $g['grade'] }}</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Skills Progress --}}
<div class="glass-panel rounded-2xl p-5">
    <h2 class="text-base font-headline font-semibold text-on-surface mb-4">Skill Competency</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        @foreach([
            ['skill'=>'Programming (C++/Java)','pct'=>82,'col'=>'primary'],
            ['skill'=>'Data Structures','pct'=>75,'col'=>'secondary'],
            ['skill'=>'Mathematics','pct'=>88,'col'=>'tertiary'],
            ['skill'=>'Digital Electronics','pct'=>65,'col'=>'primary'],
            ['skill'=>'Database & SQL','pct'=>72,'col'=>'secondary'],
            ['skill'=>'Communication','pct'=>91,'col'=>'success-green'],
        ] as $sk)
        <div>
            <div class="flex justify-between text-xs mb-1">
                <span class="text-on-surface font-medium">{{ $sk['skill'] }}</span>
                <span class="font-bold text-{{ $sk['col'] }}">{{ $sk['pct'] }}%</span>
            </div>
            <div class="progress-bar h-2">
                <div class="progress-fill bg-{{ $sk['col'] }}" style="width:{{ $sk['pct'] }}%"></div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
