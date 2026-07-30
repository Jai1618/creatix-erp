@extends('admin.layout')
@section('title', 'Course Modules')
@php $activePage = 'lms-modules'; $pageTitle = 'Course Modules'; @endphp
@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h2 class="font-headline text-2xl font-bold text-white">LMS Course Modules</h2>
        <p class="text-slate-400 text-sm mt-1">Structure and sequence learning modules for different course syllabi</p>
    </div>
    <button onclick="document.getElementById('createModuleModal').classList.remove('hidden')" class="flex items-center gap-2 px-4 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all">
        <span class="material-symbols-outlined text-[16px]">add</span>Create Module
    </button>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    {{-- Course select panel --}}
    <div class="glass-card rounded-xl p-5 h-fit">
        <h4 class="font-headline font-bold text-white text-sm border-b border-white/10 pb-3 mb-4">Select Course Syllabus</h4>
        <select class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white focus:ring-1 focus:ring-primary/50"><option>Full Stack Development</option><option>Data Science Pro</option></select>
    </div>

    {{-- Modules Outline --}}
    <div class="glass-card rounded-xl p-6 lg:col-span-2 space-y-4">
        <h4 class="font-headline font-bold text-white text-sm border-b border-white/10 pb-3 mb-4">Module Structure Outline</h4>
        @foreach([
            ['Module 1: Web Foundations','HTML5 tags, semantic styling, responsive design using Flexbox & grid.'],
            ['Module 2: JavaScript Dev','Variables, ES6, arrays, loops, DOM selection & basic API requests.'],
            ['Module 3: Server Side Logic','Node.js, Express framework routing, MongoDB schema modeling & APIs.']
        ] as [$title,$desc])
        <div class="bg-surface1 border border-white/5 rounded-xl p-4 flex justify-between items-start">
            <div>
                <h5 class="text-xs font-bold text-white mb-1">{{ $title }}</h5>
                <p class="text-[11px] text-slate-500 leading-relaxed">{{ $desc }}</p>
            </div>
            <button onclick="showToast('Edit module content','info')" class="text-xs text-primary font-bold hover:underline">Edit</button>
        </div>
        @endforeach
    </div>
</div>

{{-- CREATE MODULE MODAL --}}
<div id="createModuleModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0" onclick="document.getElementById('createModuleModal').classList.add('hidden')"></div>
    <div class="relative w-full max-w-md bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
        <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
            <h3 class="font-headline font-bold text-white text-base">Create Syllabus Module</h3>
            <button onclick="document.getElementById('createModuleModal').classList.add('hidden')" class="text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-white/5"><span class="material-symbols-outlined">close</span></button>
        </div>
        <div class="px-6 py-5 space-y-4">
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Module Name *</label>
                <input type="text" placeholder="e.g. Module 4: Deployment" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Brief Outline</label>
                <textarea rows="2" placeholder="Topics list..." class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white resize-none"></textarea>
            </div>
        </div>
        <div class="flex justify-between px-6 py-4 border-t border-white/10">
            <button onclick="document.getElementById('createModuleModal').classList.add('hidden')" class="px-4 py-2 text-sm text-slate-400 hover:text-white rounded-lg">Cancel</button>
            <button onclick="showToast('Module created successfully!','success'); document.getElementById('createModuleModal').classList.add('hidden')" class="px-5 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Create</button>
        </div>
    </div>
</div>
@endsection

