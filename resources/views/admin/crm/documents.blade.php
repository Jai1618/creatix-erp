@extends('admin.layout')
@section('title', 'Document Verification')
@php $activePage = 'documents'; $pageTitle = 'Document Verification'; @endphp
@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h2 class="font-headline text-2xl font-bold text-white">Document Verification</h2>
        <p class="text-slate-400 text-sm mt-1">Review and verify student admission documents</p>
    </div>
    <button onclick="document.getElementById('uploadDocModal').classList.remove('hidden')"
        class="flex items-center gap-2 px-4 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all">
        <span class="material-symbols-outlined text-[16px]">upload</span>Upload Document
    </button>
</div>

<div class="grid grid-cols-3 gap-4 mb-8">
    <div class="glass-card rounded-xl p-5 flex items-center gap-4">
        <div class="w-12 h-12 bg-amber-500/10 rounded-xl flex items-center justify-center"><span class="material-symbols-outlined text-amber-400 text-2xl">warning</span></div>
        <div><p class="text-xs font-bold uppercase tracking-wider text-slate-400">Pending Review</p><p class="font-headline text-2xl font-bold text-white">18</p></div>
    </div>
    <div class="glass-card rounded-xl p-5 flex items-center gap-4">
        <div class="w-12 h-12 bg-emerald-500/10 rounded-xl flex items-center justify-center"><span class="material-symbols-outlined text-emerald-400 text-2xl">verified</span></div>
        <div><p class="text-xs font-bold uppercase tracking-wider text-slate-400">Verified</p><p class="font-headline text-2xl font-bold text-white">142</p></div>
    </div>
    <div class="glass-card rounded-xl p-5 flex items-center gap-4">
        <div class="w-12 h-12 bg-red-500/10 rounded-xl flex items-center justify-center"><span class="material-symbols-outlined text-red-400 text-2xl">cancel</span></div>
        <div><p class="text-xs font-bold uppercase tracking-wider text-slate-400">Rejected</p><p class="font-headline text-2xl font-bold text-white">6</p></div>
    </div>
</div>

<div class="glass-card rounded-xl overflow-hidden">
    <div class="px-5 py-4 border-b border-white/10 flex items-center justify-between bg-surface1/50">
        <h4 class="font-headline font-bold text-white">Pending &amp; Enrolled Student Documents</h4>
    </div>
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-surface1/30 border-b border-white/5 text-slate-400 text-[11px] font-bold uppercase tracking-wider">
                <th class="px-5 py-3.5">Student Name</th>
                <th class="px-5 py-3.5">Course</th>
                <th class="px-5 py-3.5">Branch</th>
                <th class="px-5 py-3.5">Document Status</th>
                <th class="px-5 py-3.5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @forelse($convertedLeads as $lead)
            <tr class="hover:bg-white/3 transition-colors">
                <td class="px-5 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-indigo-500/20 text-indigo-400 font-bold flex items-center justify-center text-xs">
                            {{ strtoupper(substr($lead->name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="text-sm font-bold text-white">{{ $lead->name }}</p>
                            <p class="text-xs text-slate-500">{{ $lead->phone }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-5 py-4 text-sm text-slate-300">{{ $lead->course?->name ?? '—' }}</td>
                <td class="px-5 py-4 text-xs text-slate-400">{{ $lead->branch?->name ?? '—' }}</td>
                <td class="px-5 py-4">
                    <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                        Converted
                    </span>
                </td>
                <td class="px-5 py-4 text-right">
                    <button onclick="openViewDocModal('{{ addslashes($lead->name) }}', 'Admission Form &amp; ID Proof')" class="px-2.5 py-1.5 text-xs font-bold text-slate-400 hover:text-white bg-surface1 hover:bg-white/5 rounded-lg transition-all inline-flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px]">visibility</span>View Docs
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-5 py-8 text-center text-slate-500 text-sm">No documents pending review.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- UPLOAD DOCUMENT MODAL --}}
<div id="uploadDocModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0 bg-black/60" onclick="document.getElementById('uploadDocModal').classList.add('hidden')"></div>
    <div class="relative w-full max-w-md bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
        <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
            <h3 class="font-headline font-bold text-white">Upload Student Document</h3>
            <button onclick="document.getElementById('uploadDocModal').classList.add('hidden')" class="text-slate-400 hover:text-white p-1.5 rounded-lg"><span class="material-symbols-outlined">close</span></button>
        </div>
        <div class="px-6 py-5 space-y-4">
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Student</label>
                <select class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white">
                    <option value="">Select student...</option>
                    @foreach($convertedLeads as $l)
                        <option value="{{ $l->id }}">{{ $l->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Document Type</label>
                <select class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white">
                    <option>Aadhar Card</option>
                    <option>10th Marksheet</option>
                    <option>12th Marksheet</option>
                    <option>Passport Photo</option>
                    <option>Income Certificate</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">File</label>
                <div class="border-2 border-dashed border-white/10 rounded-xl p-6 text-center hover:border-primary/40 cursor-pointer">
                    <span class="material-symbols-outlined text-3xl text-slate-500 mb-2">upload_file</span>
                    <p class="text-sm text-slate-400">Click to select file (PDF, JPG, PNG)</p>
                </div>
            </div>
        </div>
        <div class="flex justify-between px-6 py-4 border-t border-white/10">
            <button onclick="document.getElementById('uploadDocModal').classList.add('hidden')" class="px-4 py-2 text-sm text-slate-400 hover:text-white rounded-lg">Cancel</button>
            <button onclick="showToast('Document uploaded!','success'); document.getElementById('uploadDocModal').classList.add('hidden')" class="px-5 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Upload</button>
        </div>
    </div>
</div>

{{-- VIEW DOCUMENT MODAL --}}
<div id="viewDocModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0 bg-black/60" onclick="document.getElementById('viewDocModal').classList.add('hidden')"></div>
    <div class="relative w-full max-w-lg bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10">
        <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
            <h3 class="font-headline font-bold text-white">View Document – <span id="viewDocTitle"></span></h3>
            <button onclick="document.getElementById('viewDocModal').classList.add('hidden')" class="text-slate-400 hover:text-white p-1.5 rounded-lg"><span class="material-symbols-outlined">close</span></button>
        </div>
        <div class="p-6">
            <div class="bg-surface1 rounded-xl h-64 flex items-center justify-center border border-white/10">
                <div class="text-center"><span class="material-symbols-outlined text-6xl text-slate-600">description</span><p class="text-slate-400 text-sm mt-2">Admission Document Preview</p></div>
            </div>
            <div class="flex gap-3 mt-4">
                <button class="flex-1 flex items-center justify-center gap-2 py-2.5 bg-emerald-500/10 text-emerald-400 text-sm font-bold rounded-lg hover:bg-emerald-500/20" onclick="showToast('Document verified!','success'); document.getElementById('viewDocModal').classList.add('hidden')"><span class="material-symbols-outlined text-[16px]">verified</span>Verify</button>
                <button class="flex-1 flex items-center justify-center gap-2 py-2.5 bg-red-500/10 text-red-400 text-sm font-bold rounded-lg hover:bg-red-500/20" onclick="showToast('Document rejected','error'); document.getElementById('viewDocModal').classList.add('hidden')"><span class="material-symbols-outlined text-[16px]">cancel</span>Reject</button>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
function openViewDocModal(name, docType) {
    document.getElementById('viewDocTitle').textContent = name + ' – ' + docType;
    document.getElementById('viewDocModal').classList.remove('hidden');
}
</script>
@endsection
