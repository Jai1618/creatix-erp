@extends('admin.layout')
@section('title', 'Student Resume')
@php $activePage = 'placement-resume'; $pageTitle = 'Student Resumes'; @endphp
@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h2 class="font-headline text-2xl font-bold text-white">Student Resume Repository</h2>
        <p class="text-slate-400 text-sm mt-1">Review and approve student resumes for placement drives</p>
    </div>
</div>

<div class="glass-card rounded-xl overflow-hidden">
    <div class="px-5 py-4 border-b border-white/10 bg-surface1/50">
        <h4 class="font-headline font-bold text-white text-sm">Resumes Queue</h4>
    </div>
    <table class="w-full text-left text-xs">
        <thead>
            <tr class="bg-surface1/30 border-b border-white/5">
                @foreach(['Student','Course','Resume File','Status','Actions'] as $h)
                <th class="px-5 py-3 font-bold uppercase tracking-wider text-slate-400">{{ $h }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @foreach([
                ['Arjun Kapoor','Data Science Pro','Arjun_Resume_v2.pdf','approved','emerald'],
                ['Priya Sharma','Full Stack Dev','Priya_Dev_Resume.pdf','pending','amber'],
                ['Rahul Menon','Data Science Pro','Rahul_Menon.pdf','rejected','red']
            ] as [$name,$course,$file,$status,$c])
            <tr class="hover:bg-white/3">
                <td class="px-5 py-3.5 font-bold text-white">{{ $name }}</td>
                <td class="px-5 py-3.5 text-slate-400">{{ $course }}</td>
                <td class="px-5 py-3.5 text-slate-300 font-mono flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px] text-slate-400">description</span>{{ $file }}</td>
                <td class="px-5 py-3.5"><span class="px-2 py-0.5 rounded-full font-bold text-[10px] bg-{{ $c }}-500/10 text-{{ $c }}-400 border border-{{ $c }}-500/20 capitalize">{{ $status }}</span></td>
                <td class="px-5 py-3.5">
                    <div class="flex gap-2">
                        <button onclick="showToast('Resume Approved!','success')" class="text-xs text-emerald-400 hover:underline">Approve</button>
                        <button onclick="showToast('Resume Rejected','error')" class="text-xs text-red-400 hover:underline">Reject</button>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

