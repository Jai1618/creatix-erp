@extends('admin.layout')
@section('title', 'Certificates')
@php $activePage = 'certificates'; $pageTitle = 'Certificates'; @endphp
@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h2 class="font-headline text-2xl font-bold text-white">Student Certificates</h2>
        <p class="text-slate-400 text-sm mt-1">Issue and verify course completion certificates</p>
    </div>
    <button onclick="document.getElementById('issueCertModal').classList.remove('hidden')"
        class="flex items-center gap-2 px-4 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all">
        <span class="material-symbols-outlined text-[16px]">workspace_premium</span>Issue Certificate
    </button>
</div>

{{-- Layout --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Left: Verification / Action --}}
    <div class="glass-card rounded-xl p-5 h-fit">
        <h4 class="font-headline font-bold text-white text-sm border-b border-white/10 pb-3 mb-4">Verify Certificate</h4>
        <div class="space-y-4">
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Certificate ID *</label>
                <input type="text" placeholder="e.g. CRT-998812" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50 placeholder-slate-600">
            </div>
            <button onclick="showToast('Certificate Verified! Valid for Arjun Kapoor.','success')" class="w-full py-2.5 bg-primary/10 border border-primary/30 text-primary text-sm font-bold rounded-lg hover:bg-primary/20 transition-all flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-[18px]">verified</span>Verify Details
            </button>
        </div>
    </div>

    {{-- Right: Certificate List Table --}}
    <div class="glass-card rounded-xl overflow-hidden lg:col-span-2">
        <div class="px-5 py-4 border-b border-white/10 bg-surface1/50 flex items-center justify-between">
            <h4 class="font-headline font-bold text-white text-sm">Issued Certificates</h4>
        </div>
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="bg-surface1/30 border-b border-white/5">
                    @foreach(['Cert ID','Student','Course','Issued On','Verification Link','Actions'] as $h)
                    <th class="px-5 py-3 font-bold uppercase tracking-wider text-slate-400">{{ $h }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @foreach([
                    ['CRT-998812','Ravi Kumar','Full Stack Dev','12 May 2026','verify/998812'],
                    ['CRT-998811','Sneha Sen','Data Science Pro','10 May 2026','verify/998811']
                ] as [$id,$name,$course,$date,$link])
                <tr class="hover:bg-white/3">
                    <td class="px-5 py-3.5 font-mono text-indigo-400 font-bold">{{ $id }}</td>
                    <td class="px-5 py-3.5 font-bold text-white">{{ $name }}</td>
                    <td class="px-5 py-3.5 text-slate-400">{{ $course }}</td>
                    <td class="px-5 py-3.5 text-slate-500">{{ $date }}</td>
                    <td class="px-5 py-3.5 text-slate-500 font-mono">{{ $link }}</td>
                    <td class="px-5 py-3.5">
                        <button onclick="showToast('Certificate downloaded!','success')" class="text-xs text-primary hover:underline font-bold">Download PDF</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- ISSUE CERTIFICATE MODAL --}}
<div id="issueCertModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0" onclick="document.getElementById('issueCertModal').classList.add('hidden')"></div>
    <div class="relative w-full max-w-md bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
        <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
            <h3 class="font-headline font-bold text-white text-base">Issue Completion Certificate</h3>
            <button onclick="document.getElementById('issueCertModal').classList.add('hidden')" class="text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-white/5"><span class="material-symbols-outlined">close</span></button>
        </div>
        <div class="px-6 py-5 space-y-4">
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Select Graduating Student</label>
                <select class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50"><option>Arjun Kapoor (CX-23001)</option><option>Priya Sharma (CX-23042)</option></select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Course Completion Title</label>
                <select class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50"><option>Advanced Data Science Professional</option><option>Certified Full Stack Developer</option></select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Grade / Remarks</label>
                <input type="text" placeholder="e.g. Grade A+ with Honors" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50 placeholder-slate-600">
            </div>
        </div>
        <div class="flex justify-between px-6 py-4 border-t border-white/10">
            <button onclick="document.getElementById('issueCertModal').classList.add('hidden')" class="px-4 py-2 text-sm text-slate-400 hover:text-white rounded-lg">Cancel</button>
            <button onclick="showToast('Certificate issued and queued!','success'); document.getElementById('issueCertModal').classList.add('hidden')" class="px-5 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Issue</button>
        </div>
    </div>
</div>
@endsection
