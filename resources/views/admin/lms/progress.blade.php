@extends('admin.layout')
@section('title', 'Student Progress')
@php $activePage = 'lms-progress'; $pageTitle = 'Student Progress'; @endphp
@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
    <div>
        <h2 class="font-headline text-2xl font-bold text-white">LMS Course Progress Tracking</h2>
        <p class="text-slate-400 text-sm mt-1">Monitor learning path, watches, and assignment submission progress for students</p>
    </div>
</div>

<div class="glass-card rounded-xl overflow-hidden">
    <div class="px-5 py-4 border-b border-white/10 bg-surface1/50 flex justify-between items-center">
        <h4 class="font-headline font-bold text-white text-sm">Student Performance Index</h4>
    </div>
    <table class="w-full text-left text-xs">
        <thead>
            <tr class="bg-surface1/30 border-b border-white/5">
                @foreach(['Student Name','Enrolled Course','Video Lessons Watched','Submitted Assignments','Completed Quizzes'] as $h)
                <th class="px-5 py-3 font-bold uppercase tracking-wider text-slate-400">{{ $h }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @foreach([
                ['Arjun Kapoor','Data Science Pro','18 / 20','4 / 4','3 / 3','emerald'],
                ['Priya Sharma','Full Stack Dev','12 / 24','2 / 3','1 / 2','amber'],
                ['Rahul Menon','Data Science Pro','4 / 20','1 / 4','0 / 3','red']
            ] as [$name,$course,$video,$assign,$quiz,$c])
            <tr class="hover:bg-white/3">
                <td class="px-5 py-3.5 font-bold text-white">{{ $name }}</td>
                <td class="px-5 py-3.5 text-slate-400">{{ $course }}</td>
                <td class="px-5 py-3.5 font-mono text-slate-300">{{ $video }}</td>
                <td class="px-5 py-3.5 font-mono text-slate-300">{{ $assign }}</td>
                <td class="px-5 py-3.5"><span class="px-2.5 py-1 text-xs font-bold rounded bg-{{ $c }}-500/10 text-{{ $c }}-400 border border-{{ $c }}-500/20 capitalize font-mono">{{ $quiz }}</span></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

