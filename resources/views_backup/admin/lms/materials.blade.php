@extends('admin.layout')
@section('title', 'Study Materials')
@php $activePage = 'lms-materials'; $pageTitle = 'Study Materials'; @endphp
@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h2 class="font-headline text-2xl font-bold text-white">Upload Study Materials & Notes</h2>
        <p class="text-slate-400 text-sm mt-1">Upload and manage PDFs, notes, slide decks, and mock code resources</p>
    </div>
    <button onclick="document.getElementById('uploadMaterialModal').classList.remove('hidden')" class="flex items-center gap-2 px-4 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all">
        <span class="material-symbols-outlined text-[16px]">upload_file</span>Upload File
    </button>
</div>

<div class="glass-card rounded-xl overflow-hidden">
    <div class="px-5 py-4 border-b border-white/10 bg-surface1/50">
        <h4 class="font-headline font-bold text-white text-sm">Study Materials Library</h4>
    </div>
    <table class="w-full text-left text-xs">
        <thead>
            <tr class="bg-surface1/30 border-b border-white/5">
                @foreach(['Resource Title','Course','Module','Format','Size','Action'] as $h)
                <th class="px-5 py-3 font-bold uppercase tracking-wider text-slate-400">{{ $h }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @foreach([
                ['HTML5 structure outline notes','Full Stack Dev','Web Foundations','PDF','2.4 MB'],
                ['Tailwind selectors guidelines','Full Stack Dev','Web Foundations','PDF','1.1 MB'],
                ['Python Data Structures Slides','Data Science Pro','Intro to Python','Slide Deck','4.8 MB']
            ] as [$name,$course,$mod,$type,$size])
            <tr class="hover:bg-white/3">
                <td class="px-5 py-3.5 font-bold text-white flex items-center gap-2"><span class="material-symbols-outlined text-[16px] text-slate-400">picture_as_pdf</span>{{ $name }}</td>
                <td class="px-5 py-3.5 text-slate-400">{{ $course }}</td>
                <td class="px-5 py-3.5 text-slate-400">{{ $mod }}</td>
                <td class="px-5 py-3.5 text-slate-500 font-mono">{{ $type }}</td>
                <td class="px-5 py-3.5 text-slate-500 font-mono">{{ $size }}</td>
                <td class="px-5 py-3.5">
                    <button onclick="showToast('File downloaded!','success')" class="text-xs text-primary hover:underline font-bold">Download</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- UPLOAD MODAL --}}
<div id="uploadMaterialModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0" onclick="document.getElementById('uploadMaterialModal').classList.add('hidden')"></div>
    <div class="relative w-full max-w-md bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
        <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
            <h3 class="font-headline font-bold text-white text-base">Upload Study Resource</h3>
            <button onclick="document.getElementById('uploadMaterialModal').classList.add('hidden')" class="text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-white/5"><span class="material-symbols-outlined">close</span></button>
        </div>
        <div class="px-6 py-5 space-y-4">
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Resource Title *</label>
                <input type="text" placeholder="e.g. Intro to CSS" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Select Course</label>
                <select class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white"><option>Full Stack Dev</option><option>Data Science Pro</option></select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">File *</label>
                <div class="border-2 border-dashed border-white/10 rounded-xl p-5 text-center hover:border-primary/40 transition-all cursor-pointer">
                    <span class="material-symbols-outlined text-3xl text-slate-500 mb-2">cloud_upload</span>
                    <p class="text-xs text-slate-400 font-bold">PDF, Slide Deck, ZIP up to 10MB</p>
                </div>
            </div>
        </div>
        <div class="flex justify-between px-6 py-4 border-t border-white/10">
            <button onclick="document.getElementById('uploadMaterialModal').classList.add('hidden')" class="px-4 py-2 text-sm text-slate-400 hover:text-white rounded-lg">Cancel</button>
            <button onclick="showToast('Resource uploaded!','success'); document.getElementById('uploadMaterialModal').classList.add('hidden')" class="px-5 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Upload</button>
        </div>
    </div>
</div>
@endsection

