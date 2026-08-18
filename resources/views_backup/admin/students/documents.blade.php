@extends('admin.layout')
@section('title', 'Student Documents')
@php $activePage = 'student-documents'; $pageTitle = 'Student Documents'; @endphp
@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h2 class="font-headline text-2xl font-bold text-white">Student Documents Repository</h2>
        <p class="text-slate-400 text-sm mt-1">Manage and verify all uploaded student documentation</p>
    </div>
    <button onclick="document.getElementById('uploadDocModal').classList.remove('hidden')"
        class="flex items-center gap-2 px-4 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all">
        <span class="material-symbols-outlined text-[16px]">upload</span>Upload Document
    </button>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Left: Upload stats & guidance --}}
    <div class="glass-card rounded-xl p-5 h-fit">
        <h4 class="font-headline font-bold text-white text-sm border-b border-white/10 pb-3 mb-4">Document Verification Stats</h4>
        <div class="space-y-3.5 text-xs">
            <div class="flex justify-between"><span class="text-slate-400">Total Uploaded:</span><span class="text-white font-bold">12 Files</span></div>
            <div class="flex justify-between"><span class="text-slate-400">Verified:</span><span class="text-emerald-400 font-bold">8 Files</span></div>
            <div class="flex justify-between"><span class="text-slate-400">Pending Review:</span><span class="text-amber-400 font-bold">3 Files</span></div>
            <div class="flex justify-between"><span class="text-slate-400">Rejected:</span><span class="text-red-400 font-bold">1 File</span></div>
        </div>
    </div>

    {{-- Right: Documents Table --}}
    <div class="glass-card rounded-xl overflow-hidden lg:col-span-2">
        <div class="px-5 py-4 border-b border-white/10 bg-surface1/50 flex items-center justify-between">
            <h4 class="font-headline font-bold text-white text-sm">Uploaded Documents List</h4>
        </div>
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="bg-surface1/30 border-b border-white/5">
                    @foreach(['Document Name','Format','Size','Status','Actions'] as $h)
                    <th class="px-5 py-3 font-bold uppercase tracking-wider text-slate-400">{{ $h }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @foreach([
                    ['Arjun_Aadhar_Card.pdf','PDF','245 KB','verified','emerald'],
                    ['Arjun_10th_Marksheet.jpg','JPEG','1.2 MB','pending','amber'],
                    ['Arjun_SLC.pdf','PDF','512 KB','rejected','red'],
                    ['Passport_Photo.png','PNG','120 KB','verified','emerald']
                ] as [$file,$type,$size,$status,$c])
                <tr class="hover:bg-white/3">
                    <td class="px-5 py-3.5 font-bold text-white flex items-center gap-2"><span class="material-symbols-outlined text-[16px] text-slate-400">description</span>{{ $file }}</td>
                    <td class="px-5 py-3.5 text-slate-400">{{ $type }}</td>
                    <td class="px-5 py-3.5 text-slate-500 font-mono">{{ $size }}</td>
                    <td class="px-5 py-3.5"><span class="px-2 py-0.5 rounded-full font-bold text-[10px] bg-{{ $c }}-500/10 text-{{ $c }}-400 border border-{{ $c }}-500/20 capitalize">{{ $status }}</span></td>
                    <td class="px-5 py-3.5">
                        <div class="flex gap-2">
                            <button onclick="showToast('Downloading file...','success')" class="text-xs text-primary hover:underline font-bold">Download</button>
                            @if($status === 'pending')
                            <button onclick="showToast('Verified!','success')" class="text-xs text-emerald-400 hover:underline">Verify</button>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- UPLOAD DOCUMENT MODAL --}}
<div id="uploadDocModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0" onclick="document.getElementById('uploadDocModal').classList.add('hidden')"></div>
    <div class="relative w-full max-w-md bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
        <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
            <h3 class="font-headline font-bold text-white text-base">Upload Document</h3>
            <button onclick="document.getElementById('uploadDocModal').classList.add('hidden')" class="text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-white/5"><span class="material-symbols-outlined">close</span></button>
        </div>
        <div class="px-6 py-5 space-y-4">
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Document Title *</label>
                <input type="text" placeholder="e.g. Graduation Marksheet" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50 placeholder-slate-600">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Select File *</label>
                <div class="border-2 border-dashed border-white/10 rounded-xl p-6 text-center hover:border-primary/40 transition-all cursor-pointer">
                    <span class="material-symbols-outlined text-3xl text-slate-500 mb-2">cloud_upload</span>
                    <p class="text-xs text-slate-400">PDF, JPG, PNG up to 5MB</p>
                </div>
            </div>
        </div>
        <div class="flex justify-between px-6 py-4 border-t border-white/10">
            <button onclick="document.getElementById('uploadDocModal').classList.add('hidden')" class="px-4 py-2 text-sm text-slate-400 hover:text-white rounded-lg">Cancel</button>
            <button onclick="showToast('Document uploaded successfully!','success'); document.getElementById('uploadDocModal').classList.add('hidden')" class="px-5 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Upload</button>
        </div>
    </div>
</div>
@endsection
