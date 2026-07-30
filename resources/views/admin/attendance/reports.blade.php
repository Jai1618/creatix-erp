@extends('admin.layout')
@section('title', 'Attendance Reports')
@php $activePage = 'att-reports'; $pageTitle = 'Attendance Reports'; @endphp
@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
    <div>
        <h2 class="font-headline text-2xl font-bold text-white">Attendance Analytics & Reports</h2>
        <p class="text-slate-400 text-sm mt-1">Review average class attendance records and identify low percentages</p>
    </div>
</div>

<div class="glass-card rounded-xl overflow-hidden">
    <div class="px-5 py-4 border-b border-white/10 bg-surface1/50">
        <h4 class="font-headline font-bold text-white text-sm">Batch Attendance Averages</h4>
    </div>
    <table class="w-full text-left text-xs">
        <thead>
            <tr class="bg-surface1/30 border-b border-white/5">
                @foreach(['Batch Code','Course Title','Total Class Days','Average Attendance','Warning Cases'] as $h)
                <th class="px-5 py-3 font-bold uppercase tracking-wider text-slate-400">{{ $h }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @foreach([
                ['DS-Oct23','Data Science Pro','48 Days','92%','2 Students','emerald'],
                ['FS-Nov23','Full Stack Dev','32 Days','86%','4 Students','emerald'],
                ['UX-Dec23','UI/UX Design','18 Days','72%','6 Students','amber']
            ] as [$code,$course,$days,$rate,$warn,$c])
            <tr class="hover:bg-white/3">
                <td class="px-5 py-3.5 font-mono text-indigo-400 font-bold">{{ $code }}</td>
                <td class="px-5 py-3.5 font-bold text-white">{{ $course }}</td>
                <td class="px-5 py-3.5 text-slate-400 font-mono">{{ $days }}</td>
                <td class="px-5 py-3.5 text-{{ $c }}-400 font-bold font-mono text-sm">{{ $rate }}</td>
                <td class="px-5 py-3.5 text-red-400 font-semibold">{{ $warn }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

