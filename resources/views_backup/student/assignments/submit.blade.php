@extends('student._layout')

@section('title', 'Submit Assignment')
@section('breadcrumb', 'Submit Assignment')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Submission Form --}}
    <div class="lg:col-span-2 space-y-5">

        {{-- Assignment Selector --}}
        <div class="glass-panel rounded-2xl p-5">
            <h2 class="text-base font-headline font-semibold text-on-surface mb-4">Select Assignment</h2>
            <div class="space-y-2">
                @foreach([
                    ['title'=>'Lab Report: Combinational Circuits','code'=>'EE205','due'=>'Today, 11:59 PM','urgent'=>true],
                    ['title'=>'Project Phase 1: BST Implementation','code'=>'CS301','due'=>'26 Jul 2024','urgent'=>false],
                    ['title'=>'Assignment 3: Graph Theory Problems','code'=>'MA201','due'=>'29 Jul 2024','urgent'=>false],
                ] as $idx => $a)
                <label class="flex items-center gap-4 p-3.5 rounded-xl bg-surface-container border border-surface-border hover:border-primary/30 cursor-pointer transition-all peer-checked:border-primary group">
                    <input type="radio" name="assignment" value="{{ $idx }}" class="w-4 h-4 accent-primary" {{ $idx === 0 ? 'checked' : '' }}>
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-0.5">
                            <span class="text-[9px] font-bold uppercase bg-primary/10 text-primary border border-primary/20 px-1.5 py-0.5 rounded">{{ $a['code'] }}</span>
                            @if($a['urgent'])<span class="badge bg-danger-red/10 text-danger-red border border-danger-red/20 text-[9px]">Urgent</span>@endif
                        </div>
                        <span class="text-sm font-medium text-on-surface">{{ $a['title'] }}</span>
                        <div class="text-[10px] text-on-surface-variant mt-0.5">Due: <span class="{{ $a['urgent'] ? 'text-danger-red font-semibold' : '' }}">{{ $a['due'] }}</span></div>
                    </div>
                </label>
                @endforeach
            </div>
        </div>

        {{-- File Upload --}}
        <div class="glass-panel rounded-2xl p-5">
            <h2 class="text-base font-headline font-semibold text-on-surface mb-4">Upload File</h2>
            <div id="dropZone" class="border-2 border-dashed border-surface-border rounded-xl p-8 flex flex-col items-center text-center cursor-pointer hover:border-primary/50 hover:bg-primary/5 transition-all"
                onclick="document.getElementById('fileInput').click()"
                ondragover="event.preventDefault();this.classList.add('border-primary/50','bg-primary/5')"
                ondragleave="this.classList.remove('border-primary/50','bg-primary/5')"
                ondrop="handleDrop(event)">
                <span class="material-symbols-outlined text-primary mb-3" style="font-size:40px;font-variation-settings:'FILL' 0;">cloud_upload</span>
                <h3 class="text-sm font-semibold text-on-surface mb-1">Drag & Drop your file here</h3>
                <p class="text-xs text-on-surface-variant mb-4">or click to browse from your computer</p>
                <span class="badge bg-surface-container border border-surface-border text-on-surface-variant text-[10px]">PDF, DOC, DOCX, ZIP – Max 50MB</span>
                <input type="file" id="fileInput" class="hidden" accept=".pdf,.doc,.docx,.zip,.rar" onchange="handleFileSelect(event)">
            </div>

            {{-- File Preview (hidden by default) --}}
            <div id="filePreview" class="hidden mt-3 p-4 rounded-xl bg-surface-container border border-surface-border">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-primary/10 border border-primary/20 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-primary" style="font-size:20px;">description</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div id="fileName" class="text-sm font-medium text-on-surface truncate">—</div>
                        <div id="fileSize" class="text-[10px] text-on-surface-variant">—</div>
                    </div>
                    <button onclick="removeFile()" class="p-1.5 rounded-lg hover:bg-danger-red/10 transition-colors">
                        <span class="material-symbols-outlined text-danger-red" style="font-size:18px;font-variation-settings:'FILL' 0;">delete</span>
                    </button>
                </div>
                <div class="mt-3 progress-bar">
                    <div id="uploadProgress" class="progress-fill bg-primary" style="width:0%"></div>
                </div>
            </div>
        </div>

        {{-- Notes --}}
        <div class="glass-panel rounded-2xl p-5">
            <h2 class="text-base font-headline font-semibold text-on-surface mb-3">Notes for Teacher <span class="text-on-surface-variant font-normal text-sm">(Optional)</span></h2>
            <textarea class="w-full bg-surface-container border border-surface-border text-on-surface text-sm rounded-xl p-4 focus:outline-none focus:border-primary/50 resize-none placeholder:text-on-surface-variant" rows="4" placeholder="Add any notes or comments for your teacher about this submission..."></textarea>
        </div>

        {{-- Submit Button --}}
        <button onclick="submitAssignment()" class="w-full flex items-center justify-center gap-3 py-3.5 px-6 rounded-xl bg-gradient-to-r from-primary to-primary/80 text-white font-headline font-bold text-sm hover:opacity-90 transition-opacity shadow-lg shadow-primary/20">
            <span class="material-symbols-outlined" style="font-size:20px;">send</span>
            Submit Assignment
        </button>
    </div>

    {{-- Right Panel --}}
    <div class="space-y-5">
        {{-- Submission Guidelines --}}
        <div class="glass-panel rounded-2xl p-5">
            <h3 class="text-sm font-headline font-semibold text-on-surface mb-3">Submission Guidelines</h3>
            <div class="space-y-3 text-xs text-on-surface-variant">
                @foreach([
                    ['icon'=>'check_circle','text'=>'Submit before the deadline to avoid late penalties.','col'=>'success-green'],
                    ['icon'=>'description','text'=>'File must be in PDF or Word format unless otherwise specified.','col'=>'primary'],
                    ['icon'=>'storage','text'=>'Maximum file size: 50MB per submission.','col'=>'secondary'],
                    ['icon'=>'content_paste','text'=>'Ensure your name and roll number are on the cover page.','col'=>'tertiary'],
                    ['icon'=>'warning','text'=>'Plagiarism will result in zero marks.','col'=>'danger-red'],
                ] as $g)
                <div class="flex items-start gap-2">
                    <span class="material-symbols-outlined text-{{ $g['col'] }} shrink-0 mt-0.5" style="font-size:14px;">{{ $g['icon'] }}</span>
                    <span>{{ $g['text'] }}</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Previous Submissions --}}
        <div class="glass-panel rounded-2xl p-5">
            <h3 class="text-sm font-headline font-semibold text-on-surface mb-3">Recent Submissions</h3>
            <div class="space-y-3">
                @foreach([
                    ['name'=>'SQL Queries Assignment','date'=>'9 Jul 2024','grade'=>'88/100'],
                    ['name'=>'Truth Table – Logic Gates','date'=>'4 Jul 2024','grade'=>'76/100'],
                    ['name'=>'Set Theory Problems','date'=>'28 Jun 2024','grade'=>'91/100'],
                ] as $s)
                <div class="p-3 rounded-lg bg-surface-container border border-surface-border">
                    <div class="text-xs font-medium text-on-surface mb-0.5">{{ $s['name'] }}</div>
                    <div class="flex justify-between items-center">
                        <span class="text-[10px] text-on-surface-variant">{{ $s['date'] }}</span>
                        <span class="text-[10px] font-bold text-success-green">{{ $s['grade'] }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@section('extra-script')
function handleFileSelect(event) {
    const file = event.target.files[0];
    if (!file) return;
    showFile(file);
}
function handleDrop(event) {
    event.preventDefault();
    document.getElementById('dropZone').classList.remove('border-primary/50','bg-primary/5');
    const file = event.dataTransfer.files[0];
    if (file) showFile(file);
}
function showFile(file) {
    document.getElementById('filePreview').classList.remove('hidden');
    document.getElementById('fileName').textContent = file.name;
    document.getElementById('fileSize').textContent = (file.size / 1024 / 1024).toFixed(2) + ' MB';
    let progress = 0;
    const interval = setInterval(() => {
        progress += 10;
        document.getElementById('uploadProgress').style.width = progress + '%';
        if (progress >= 100) clearInterval(interval);
    }, 100);
}
function removeFile() {
    document.getElementById('filePreview').classList.add('hidden');
    document.getElementById('fileInput').value = '';
    document.getElementById('uploadProgress').style.width = '0%';
}
function submitAssignment() {
    alert('Assignment submitted successfully!');
}
@endsection
