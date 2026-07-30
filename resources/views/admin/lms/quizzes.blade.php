@extends('admin.layout')
@section('title', 'Tests & Quizzes')
@php $activePage = 'lms-quizzes'; $pageTitle = 'Tests & Quizzes'; @endphp
@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h2 class="font-headline text-2xl font-bold text-white">Tests & Quizzes Console</h2>
        <p class="text-slate-400 text-sm mt-1">Configure automated quizzes and evaluate mock tests</p>
    </div>
    <button onclick="document.getElementById('createQuizModal').classList.remove('hidden')" class="flex items-center gap-2 px-4 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all">
        <span class="material-symbols-outlined text-[16px]">add</span>Create Quiz
    </button>
</div>

<div class="glass-card rounded-xl overflow-hidden">
    <div class="px-5 py-4 border-b border-white/10 bg-surface1/50">
        <h4 class="font-headline font-bold text-white text-sm">Configured Tests List</h4>
    </div>
    <table class="w-full text-left text-xs">
        <thead>
            <tr class="bg-surface1/30 border-b border-white/5">
                @foreach(['Quiz Title','Associated Course','Total Questions','Duration','Pass Rate','Action'] as $h)
                <th class="px-5 py-3 font-bold uppercase tracking-wider text-slate-400">{{ $h }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @foreach([
                ['Python Functions & Dicts MCQ','Data Science Pro','20 Qs','30 Mins','85%'],
                ['CSS Flexbox Layout Test','Full Stack Dev','15 Qs','20 Mins','92%'],
                ['SQL Joins Assessment','Data Science Pro','25 Qs','45 Mins','78%']
            ] as [$name,$course,$qs,$dur,$rate])
            <tr class="hover:bg-white/3">
                <td class="px-5 py-3.5 font-bold text-white flex items-center gap-2"><span class="material-symbols-outlined text-[16px] text-slate-400">quiz</span>{{ $name }}</td>
                <td class="px-5 py-3.5 text-slate-400">{{ $course }}</td>
                <td class="px-5 py-3.5 text-slate-400 font-mono">{{ $qs }}</td>
                <td class="px-5 py-3.5 text-slate-500 font-mono">{{ $dur }}</td>
                <td class="px-5 py-3.5 text-emerald-400 font-bold font-mono">{{ $rate }}</td>
                <td class="px-5 py-3.5">
                    <button onclick="showToast('Loading quiz analytics...','info')" class="text-xs text-primary hover:underline font-bold">Analytics</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- CREATE QUIZ MODAL --}}
<div id="createQuizModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0" onclick="document.getElementById('createQuizModal').classList.add('hidden')"></div>
    <div class="relative w-full max-w-md bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
        <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
            <h3 class="font-headline font-bold text-white text-base">Configure New Quiz</h3>
            <button onclick="document.getElementById('createQuizModal').classList.add('hidden')" class="text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-white/5"><span class="material-symbols-outlined">close</span></button>
        </div>
        <div class="px-6 py-5 space-y-4">
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Quiz Title *</label>
                <input type="text" placeholder="e.g. JavaScript Async Quiz" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Total Questions *</label>
                    <input type="number" placeholder="20" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Time Limit (mins)</label>
                    <input type="number" placeholder="30" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white">
                </div>
            </div>
        </div>
        <div class="flex justify-between px-6 py-4 border-t border-white/10">
            <button onclick="document.getElementById('createQuizModal').classList.add('hidden')" class="px-4 py-2 text-sm text-slate-400 hover:text-white rounded-lg">Cancel</button>
            <button onclick="showToast('Quiz created successfully!','success'); document.getElementById('createQuizModal').classList.add('hidden')" class="px-5 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Create</button>
        </div>
    </div>
</div>
@endsection

