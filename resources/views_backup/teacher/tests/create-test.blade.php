@php $active = 'tests.create'; @endphp
@extends('teacher._layout')

@section('title', 'Create Test')
@section('breadcrumb', 'Create Tests')

@section('extra-style')
.question-card { background: rgba(31,30,42,0.8); border: 1px solid rgba(49,49,69,0.8); border-radius: 12px; padding: 16px; }
.option-input { background: rgba(31,30,42,0.8); border: 1px solid rgba(49,49,69,0.8); border-radius: 8px; color: #e3e0f1; font-size: 13px; padding: 8px 12px; width: 100%; transition: all .18s; }
.option-input:focus { outline: none; border-color: #c0c1ff; }
@endsection

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
    <div>
        <h1 class="font-headline font-bold text-2xl text-on-surface">Create Test</h1>
        <p class="text-on-surface-variant text-sm mt-0.5">Build assessments with MCQ, short-answer, and descriptive questions</p>
    </div>
    <!-- Steps indicator -->
    <div class="flex items-center gap-2">
        <div class="flex items-center gap-1.5">
            <div id="step1-dot" class="w-7 h-7 rounded-full bg-primary text-on-primary flex items-center justify-center text-xs font-bold">1</div>
            <span class="text-xs text-primary font-medium hidden sm:block">Setup</span>
        </div>
        <div class="w-8 h-px bg-surface-border"></div>
        <div class="flex items-center gap-1.5">
            <div id="step2-dot" class="w-7 h-7 rounded-full bg-surface-container-high text-on-surface-variant flex items-center justify-center text-xs font-bold border border-surface-border">2</div>
            <span class="text-xs text-on-surface-variant hidden sm:block">Questions</span>
        </div>
        <div class="w-8 h-px bg-surface-border"></div>
        <div class="flex items-center gap-1.5">
            <div id="step3-dot" class="w-7 h-7 rounded-full bg-surface-container-high text-on-surface-variant flex items-center justify-center text-xs font-bold border border-surface-border">3</div>
            <span class="text-xs text-on-surface-variant hidden sm:block">Review</span>
        </div>
    </div>
</div>

<!-- STEP 1: Test Setup -->
<div id="step1" class="glass-panel rounded-xl p-6 space-y-5">
    <h2 class="font-headline font-semibold text-base text-on-surface flex items-center gap-2">
        <span class="material-symbols-outlined text-primary" style="font-size:18px;">settings</span>
        Test Configuration
    </h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="text-xs font-semibold text-on-surface-variant block mb-1.5">Test Title</label>
            <input type="text" placeholder="e.g. CS-405 Unit Test 3" class="w-full bg-surface-container border border-surface-border rounded-xl py-2.5 px-4 text-sm text-on-surface placeholder:text-on-surface-variant focus:outline-none focus:border-primary transition-colors"/>
        </div>
        <div>
            <label class="text-xs font-semibold text-on-surface-variant block mb-1.5">Subject / Batch</label>
            <select class="w-full bg-surface-container border border-surface-border rounded-xl py-2.5 px-4 text-sm text-on-surface focus:outline-none focus:border-primary appearance-none">
                <option>CS-405 (Batch A)</option><option>CS-101 (Batch A)</option><option>CS-302 (Batch B)</option>
            </select>
        </div>
        <div>
            <label class="text-xs font-semibold text-on-surface-variant block mb-1.5">Total Marks</label>
            <input type="number" value="100" class="w-full bg-surface-container border border-surface-border rounded-xl py-2.5 px-4 text-sm text-on-surface focus:outline-none focus:border-primary transition-colors"/>
        </div>
        <div>
            <label class="text-xs font-semibold text-on-surface-variant block mb-1.5">Duration (minutes)</label>
            <input type="number" value="60" class="w-full bg-surface-container border border-surface-border rounded-xl py-2.5 px-4 text-sm text-on-surface focus:outline-none focus:border-primary transition-colors"/>
        </div>
        <div>
            <label class="text-xs font-semibold text-on-surface-variant block mb-1.5">Scheduled Date</label>
            <input type="date" class="w-full bg-surface-container border border-surface-border rounded-xl py-2.5 px-4 text-sm text-on-surface focus:outline-none focus:border-primary transition-colors"/>
        </div>
        <div>
            <label class="text-xs font-semibold text-on-surface-variant block mb-1.5">Scheduled Time</label>
            <input type="time" class="w-full bg-surface-container border border-surface-border rounded-xl py-2.5 px-4 text-sm text-on-surface focus:outline-none focus:border-primary transition-colors"/>
        </div>
    </div>
    <div>
        <label class="text-xs font-semibold text-on-surface-variant block mb-1.5">Instructions for Students</label>
        <textarea rows="2" placeholder="e.g. All questions are compulsory. Use blue pen only..." class="w-full bg-surface-container border border-surface-border rounded-xl py-2.5 px-4 text-sm text-on-surface placeholder:text-on-surface-variant focus:outline-none focus:border-primary transition-colors resize-none"></textarea>
    </div>
    <div class="flex gap-3 pt-2">
        <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" checked class="accent-primary"/><span class="text-xs text-on-surface">Randomize question order</span></label>
        <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" class="accent-primary"/><span class="text-xs text-on-surface">Show results immediately</span></label>
        <label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" checked class="accent-primary"/><span class="text-xs text-on-surface">Allow review</span></label>
    </div>
</div>

<!-- STEP 2: Questions -->
<div class="glass-panel rounded-xl p-6 space-y-5">
    <div class="flex items-center justify-between">
        <h2 class="font-headline font-semibold text-base text-on-surface flex items-center gap-2">
            <span class="material-symbols-outlined text-secondary" style="font-size:18px;">quiz</span>
            Questions <span class="badge bg-primary/10 text-primary text-xs ml-1">3 Added</span>
        </h2>
        <div class="flex gap-2">
            <button onclick="addQuestion('mcq')" class="text-xs py-1.5 px-3 bg-primary/15 text-primary rounded-lg hover:bg-primary/25 transition-colors border border-primary/20 flex items-center gap-1">
                <span class="material-symbols-outlined" style="font-size:13px;fill:0;">radio_button_checked</span> MCQ
            </button>
            <button onclick="addQuestion('short')" class="text-xs py-1.5 px-3 bg-secondary/15 text-secondary rounded-lg hover:bg-secondary/25 transition-colors border border-secondary/20 flex items-center gap-1">
                <span class="material-symbols-outlined" style="font-size:13px;fill:0;">short_text</span> Short Answer
            </button>
            <button onclick="addQuestion('long')" class="text-xs py-1.5 px-3 bg-tertiary/15 text-tertiary rounded-lg hover:bg-tertiary/25 transition-colors border border-tertiary/20 flex items-center gap-1">
                <span class="material-symbols-outlined" style="font-size:13px;fill:0;">subject</span> Descriptive
            </button>
        </div>
    </div>

    <!-- Sample Questions -->
    <div class="space-y-4" id="questions-container">
        <!-- Q1: MCQ -->
        <div class="question-card">
            <div class="flex items-start justify-between gap-3 mb-3">
                <div class="flex items-center gap-2">
                    <span class="badge bg-primary/10 text-primary text-[10px]">Q1</span>
                    <span class="badge bg-primary/10 text-primary text-[10px]">MCQ</span>
                    <span class="badge bg-surface-container-high text-on-surface-variant text-[10px]">5 marks</span>
                </div>
                <button class="p-1 rounded hover:bg-surface-container-high"><span class="material-symbols-outlined text-danger-red" style="font-size:15px;fill:0;">delete</span></button>
            </div>
            <input type="text" value="Which data structure uses LIFO principle?" class="option-input mb-3 font-medium"/>
            <div class="space-y-2 pl-2">
                @foreach(['Array','Stack','Queue','Linked List'] as $i => $opt)
                <div class="flex items-center gap-2">
                    <input type="radio" name="q1" {{ $i===1?'checked':'' }} class="accent-primary shrink-0"/>
                    <input type="text" value="{{ $opt }}" class="option-input flex-1 text-sm"/>
                    @if($i===1)<span class="text-success-green text-[10px] font-bold shrink-0">✓ Correct</span>@endif
                </div>
                @endforeach
            </div>
        </div>

        <!-- Q2: Short Answer -->
        <div class="question-card">
            <div class="flex items-start justify-between gap-3 mb-3">
                <div class="flex items-center gap-2">
                    <span class="badge bg-secondary/10 text-secondary text-[10px]">Q2</span>
                    <span class="badge bg-secondary/10 text-secondary text-[10px]">Short Answer</span>
                    <span class="badge bg-surface-container-high text-on-surface-variant text-[10px]">10 marks</span>
                </div>
                <button class="p-1 rounded hover:bg-surface-container-high"><span class="material-symbols-outlined text-danger-red" style="font-size:15px;fill:0;">delete</span></button>
            </div>
            <input type="text" value="Explain the difference between BFS and DFS with examples." class="option-input mb-3 font-medium"/>
            <div class="bg-surface-container/50 rounded-lg p-3">
                <label class="text-xs text-on-surface-variant mb-1.5 block">Sample Answer / Keywords</label>
                <input type="text" placeholder="Enter expected keywords..." class="option-input text-sm"/>
            </div>
        </div>

        <!-- Q3: Descriptive -->
        <div class="question-card">
            <div class="flex items-start justify-between gap-3 mb-3">
                <div class="flex items-center gap-2">
                    <span class="badge bg-tertiary/10 text-tertiary text-[10px]">Q3</span>
                    <span class="badge bg-tertiary/10 text-tertiary text-[10px]">Descriptive</span>
                    <span class="badge bg-surface-container-high text-on-surface-variant text-[10px]">15 marks</span>
                </div>
                <button class="p-1 rounded hover:bg-surface-container-high"><span class="material-symbols-outlined text-danger-red" style="font-size:15px;fill:0;">delete</span></button>
            </div>
            <input type="text" value="Implement Dijkstra's algorithm and explain its time complexity." class="option-input font-medium"/>
        </div>
    </div>

    <div class="flex justify-between items-center pt-2 border-t border-surface-border">
        <div class="text-xs text-on-surface-variant flex items-center gap-1">
            <span class="material-symbols-outlined" style="font-size:14px;">info</span>
            Total: 30/100 marks assigned
        </div>
        <button onclick="publishTest()" class="bg-primary text-on-primary text-sm font-semibold py-2.5 px-6 rounded-xl hover:bg-primary-container transition-colors flex items-center gap-2">
            <span class="material-symbols-outlined" style="font-size:18px;">publish</span> Publish Test
        </button>
    </div>
</div>

<!-- Publish Modal -->
<div id="publish-modal" class="fixed inset-0 z-[200] items-center justify-center p-4 hidden">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="hidePublishModal()"></div>
    <div class="glass-panel rounded-2xl w-full max-w-sm z-10 p-8 text-center relative">
        <div class="w-16 h-16 rounded-full bg-success-green/15 flex items-center justify-center mx-auto mb-4">
            <span class="material-symbols-outlined text-success-green" style="font-size:36px;">task_alt</span>
        </div>
        <h3 class="font-headline font-bold text-xl text-on-surface mb-2">Test Published!</h3>
        <p class="text-on-surface-variant text-sm mb-5">Your test has been scheduled and students will be notified.</p>
        <div class="flex gap-3">
            <a href="{{ route('teacher.tests.results') }}" class="flex-1 bg-primary text-on-primary text-sm font-semibold py-2.5 rounded-xl hover:bg-primary-container transition-colors">View Results</a>
            <button onclick="hidePublishModal()" class="flex-1 bg-surface-container border border-surface-border text-on-surface text-sm py-2.5 rounded-xl hover:bg-surface-container-high transition-colors">Close</button>
        </div>
    </div>
</div>
@endsection

@section('extra-script')
function addQuestion(type) {
    const types = { mcq:'MCQ', short:'Short Answer', long:'Descriptive' };
    const colors = { mcq:'primary', short:'secondary', long:'tertiary' };
    const count = document.querySelectorAll('.question-card').length + 1;
    const div = document.createElement('div');
    div.className = 'question-card';
    div.innerHTML = `<div class="flex items-start justify-between gap-3 mb-3">
        <div class="flex items-center gap-2">
            <span class="badge bg-${colors[type]}/10 text-${colors[type]} text-[10px]">Q${count}</span>
            <span class="badge bg-${colors[type]}/10 text-${colors[type]} text-[10px]">${types[type]}</span>
        </div>
        <button onclick="this.closest('.question-card').remove()" class="p-1 rounded hover:bg-surface-container-high"><span class="material-symbols-outlined text-danger-red" style="font-size:15px;fill:0;">delete</span></button>
    </div>
    <input type="text" placeholder="Enter your question here..." class="option-input font-medium"/>`;
    document.getElementById('questions-container').appendChild(div);
}
function publishTest() {
    document.getElementById('publish-modal').classList.remove('hidden');
    document.getElementById('publish-modal').classList.add('flex');
}
function hidePublishModal() {
    document.getElementById('publish-modal').classList.add('hidden');
    document.getElementById('publish-modal').classList.remove('flex');
}
@endsection
