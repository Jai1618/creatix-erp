@extends('student._layout')

@section('title', 'Certificates')
@section('breadcrumb', 'Certificates')

@section('content')

{{-- Header --}}
<div class="glass-panel rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h2 class="text-lg font-headline font-bold text-on-surface">My Certificates</h2>
        <p class="text-xs text-on-surface-variant mt-0.5">Download official certificates issued by Creatix Institute</p>
    </div>
    <div class="flex items-center gap-2 px-4 py-2 rounded-xl bg-primary/10 border border-primary/20">
        <span class="material-symbols-outlined text-primary" style="font-size:18px;">workspace_premium</span>
        <span class="text-sm font-bold text-primary">6 Certificates Available</span>
    </div>
</div>

{{-- Certificate Grid --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
    @php
    $certificates = [
        ['icon'=>'workspace_premium','title'=>'Course Completion – Sem 1','subtitle'=>'B.Tech Computer Science · Semester 1','issued'=>'Jan 15, 2024','grade'=>'8.2 GPA','type'=>'Semester','available'=>true,'col'=>'primary'],
        ['icon'=>'workspace_premium','title'=>'Course Completion – Sem 2','subtitle'=>'B.Tech Computer Science · Semester 2','issued'=>'Jun 20, 2024','grade'=>'8.6 GPA','type'=>'Semester','available'=>true,'col'=>'secondary'],
        ['icon'=>'badge','title'=>'Bonafide Certificate','subtitle'=>'Issued for scholarship / visa purpose','issued'=>'Jul 1, 2024','grade'=>'Valid 6 months','type'=>'Bonafide','available'=>true,'col'=>'tertiary'],
        ['icon'=>'description','title'=>'Character Certificate','subtitle'=>'Official character certificate','issued'=>'Jul 5, 2024','grade'=>'Clearance: Full','type'=>'Character','available'=>true,'col'=>'primary'],
        ['icon'=>'military_tech','title'=>'Hackathon Participation 2023','subtitle'=>'Annual College Hackathon · Nov 2023','issued'=>'Nov 20, 2023','grade'=>'2nd Place','type'=>'Achievement','available'=>true,'col'=>'warning-amber'],
        ['icon'=>'workspace_premium','title'=>'Course Completion – Sem 3','subtitle'=>'B.Tech Computer Science · Semester 3','issued'=>'Expected: Dec 2024','grade'=>'In Progress','type'=>'Semester','available'=>false,'col'=>'on-surface-variant'],
    ];
    @endphp

    @foreach($certificates as $cert)
    <div class="glass-panel rounded-2xl overflow-hidden group border {{ $cert['available'] ? 'hover:border-'.$cert['col'].'/40' : 'opacity-60' }} transition-all">
        {{-- Certificate Preview --}}
        <div class="relative h-36 bg-gradient-to-br
            {{ $cert['type'] === 'Semester' ? 'from-primary/15 to-primary/5' :
               ($cert['type'] === 'Bonafide' ? 'from-tertiary/15 to-tertiary/5' :
               ($cert['type'] === 'Achievement' ? 'from-warning-amber/15 to-warning-amber/5' :
               'from-surface-container to-surface-container-low')) }}
            flex items-center justify-center border-b border-surface-border">
            <div class="absolute inset-0 flex items-center justify-center opacity-5">
                <span class="material-symbols-outlined" style="font-size:120px;">{{ $cert['icon'] }}</span>
            </div>
            {{-- Certificate-like design --}}
            <div class="relative text-center px-6">
                <div class="w-14 h-14 rounded-full bg-{{ $cert['col'] }}/20 border-2 border-{{ $cert['col'] }}/30 flex items-center justify-center mx-auto mb-2">
                    <span class="material-symbols-outlined text-{{ $cert['col'] }}" style="font-size:28px;">{{ $cert['icon'] }}</span>
                </div>
                <div class="text-[9px] font-bold uppercase tracking-widest text-{{ $cert['col'] }}">Creatix Institute</div>
                <div class="text-xs font-headline font-bold text-on-surface mt-0.5">Certificate of {{ $cert['type'] }}</div>
            </div>
            {{-- Available Badge --}}
            @if($cert['available'])
            <div class="absolute top-3 right-3">
                <span class="badge bg-success-green/20 text-success-green border border-success-green/30 text-[9px]">Available</span>
            </div>
            @else
            <div class="absolute top-3 right-3">
                <span class="badge bg-surface-container text-on-surface-variant border border-surface-border text-[9px]">Pending</span>
            </div>
            @endif
        </div>

        {{-- Info --}}
        <div class="p-4">
            <h3 class="text-sm font-headline font-semibold text-on-surface mb-0.5 group-hover:text-{{ $cert['col'] }} transition-colors">{{ $cert['title'] }}</h3>
            <p class="text-[11px] text-on-surface-variant mb-3">{{ $cert['subtitle'] }}</p>

            <div class="flex items-center justify-between text-[10px] mb-4">
                <div class="flex flex-col">
                    <span class="text-on-surface-variant uppercase tracking-wider">Issued</span>
                    <span class="font-semibold text-on-surface">{{ $cert['issued'] }}</span>
                </div>
                <div class="flex flex-col items-end">
                    <span class="text-on-surface-variant uppercase tracking-wider">Grade / Status</span>
                    <span class="font-semibold text-{{ $cert['col'] }}">{{ $cert['grade'] }}</span>
                </div>
            </div>

            @if($cert['available'])
            <div class="flex gap-2">
                <button class="flex-1 flex items-center justify-center gap-1.5 py-2.5 rounded-lg bg-{{ $cert['col'] }}/10 hover:bg-{{ $cert['col'] }}/20 border border-{{ $cert['col'] }}/20 text-{{ $cert['col'] }} text-xs font-semibold transition-colors">
                    <span class="material-symbols-outlined" style="font-size:14px;font-variation-settings:'FILL' 0;">download</span> Download PDF
                </button>
                <button class="p-2.5 rounded-lg bg-surface-container hover:bg-surface-container-high border border-surface-border transition-colors" title="Preview">
                    <span class="material-symbols-outlined text-on-surface-variant" style="font-size:16px;font-variation-settings:'FILL' 0;">visibility</span>
                </button>
            </div>
            @else
            <button disabled class="w-full flex items-center justify-center gap-1.5 py-2.5 rounded-lg bg-surface-container border border-surface-border text-on-surface-variant text-xs font-semibold cursor-not-allowed opacity-60">
                <span class="material-symbols-outlined" style="font-size:14px;font-variation-settings:'FILL' 0;">lock</span> Not Yet Available
            </button>
            @endif
        </div>
    </div>
    @endforeach
</div>

{{-- Request Certificate --}}
<div class="glass-panel rounded-2xl p-5 border border-primary/10">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="text-sm font-headline font-semibold text-on-surface">Need a Different Certificate?</h3>
            <p class="text-xs text-on-surface-variant mt-0.5">Request a migration certificate, conduct certificate, or any other official document.</p>
        </div>
        <button class="flex items-center gap-2 px-5 py-2.5 rounded-xl bg-primary/10 hover:bg-primary/20 border border-primary/20 text-primary text-sm font-semibold transition-colors shrink-0">
            <span class="material-symbols-outlined" style="font-size:18px;font-variation-settings:'FILL' 0;">add_circle</span>
            Request Certificate
        </button>
    </div>
</div>
@endsection
