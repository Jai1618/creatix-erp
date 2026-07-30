@extends('admin.layout')
@section('title', 'Placement Status')
@php $activePage = 'placement-status'; $pageTitle = 'Placement Status'; @endphp
@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h2 class="font-headline text-2xl font-bold text-white">Placement Outcomes Status</h2>
        <p class="text-slate-400 text-sm mt-1">Track final corporate placement results and student selections</p>
    </div>
</div>

{{-- Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    @foreach([['Placed Students','42 Students','check_circle','emerald'],['Pending Offers','12 Cases','schedule','amber'],['Average Package','₹6.2 LPA','monetization_on','cyan'],['Highest Offer','₹12.0 LPA','workspace_premium','indigo']] as [$l,$v,$i,$c])
    <div class="glass-card rounded-xl p-5 flex items-center gap-4 cursor-default">
        <div class="p-2.5 bg-{{ $c }}-500/10 rounded-xl"><span class="material-symbols-outlined text-{{ $c }}-400 text-[22px]">{{ $i }}</span></div>
        <div><p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">{{ $l }}</p><h3 class="font-headline text-2xl font-bold text-white">{{ $v }}</h3></div>
    </div>
    @endforeach
</div>

{{-- Placements Table --}}
<div class="glass-card rounded-xl overflow-hidden">
    <div class="px-5 py-4 border-b border-white/10 bg-surface1/50">
        <h4 class="font-headline font-bold text-white text-sm">Corporate Selections</h4>
    </div>
    <table class="w-full text-left text-xs">
        <thead>
            <tr class="bg-surface1/30 border-b border-white/5">
                @foreach(['Student Name','Placed Company','Salary Package (LPA)','Designation','Status'] as $h)
                <th class="px-5 py-3 font-bold uppercase tracking-wider text-slate-400">{{ $h }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @foreach([
                ['Ravi Kumar','TCS Mumbai','₹5.4 LPA','Associate Developer','placed','emerald'],
                ['Sneha Sen','Wipro','₹6.2 LPA','Software Engineer','placed','emerald'],
                ['Arjun Kapoor','Infosys','₹6.0 LPA','System Engineer','offered','cyan'],
                ['Rahul Verma','Cognizant','—','Pending Technical Round','in progress','amber']
            ] as [$name,$comp,$lpa,$role,$status,$c])
            <tr class="hover:bg-white/3">
                <td class="px-5 py-3.5 font-bold text-white">{{ $name }}</td>
                <td class="px-5 py-3.5 text-slate-300 font-semibold">{{ $comp }}</td>
                <td class="px-5 py-3.5 text-white font-mono font-bold">{{ $lpa }}</td>
                <td class="px-5 py-3.5 text-slate-400">{{ $role }}</td>
                <td class="px-5 py-3.5"><span class="px-2.5 py-1 text-xs font-bold rounded-full bg-{{ $c }}-500/10 text-{{ $c }}-400 border border-{{ $c }}-500/20 capitalize">{{ $status }}</span></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

