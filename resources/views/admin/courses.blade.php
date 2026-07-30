@extends('admin.layout')
@section('title', 'Manage Courses')
@php $activePage = 'courses'; $pageTitle = 'Manage Courses'; @endphp

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
    <div>
        <h2 class="font-headline text-2xl font-bold text-white">Course Management</h2>
        <p class="text-slate-400 text-sm mt-1">Create and manage all institute courses</p>
    </div>
    <button onclick="document.getElementById('createCourseModal').classList.remove('hidden')"
        class="flex items-center gap-2 px-4 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all">
        <span class="material-symbols-outlined text-[16px]">add</span>Create Course
    </button>
</div>

@if(session('success'))
<div class="mb-6 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-sm font-semibold flex items-center gap-2">
    <span class="material-symbols-outlined text-[18px]">check_circle</span>
    {{ session('success') }}
</div>
@endif

@if($errors->any())
<div class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/20 text-red-400 text-sm font-semibold">
    <ul class="list-disc pl-5 space-y-1">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

{{-- Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="glass-card rounded-xl p-5 flex items-center gap-4">
        <div class="p-2.5 bg-indigo-500/10 rounded-xl"><span class="material-symbols-outlined text-indigo-400 text-[22px]">layers</span></div>
        <div><p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Courses</p><h3 class="font-headline text-2xl font-bold text-white">{{ $stats['total_courses'] ?? 0 }}</h3></div>
    </div>
    <div class="glass-card rounded-xl p-5 flex items-center gap-4">
        <div class="p-2.5 bg-emerald-500/10 rounded-xl"><span class="material-symbols-outlined text-emerald-400 text-[22px]">check_circle</span></div>
        <div><p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Active Batches</p><h3 class="font-headline text-2xl font-bold text-white">{{ $stats['active_batches'] ?? 0 }}</h3></div>
    </div>
    <div class="glass-card rounded-xl p-5 flex items-center gap-4">
        <div class="p-2.5 bg-cyan-500/10 rounded-xl"><span class="material-symbols-outlined text-cyan-400 text-[22px]">group_work</span></div>
        <div><p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Batches</p><h3 class="font-headline text-2xl font-bold text-white">{{ $stats['total_batches'] ?? 0 }}</h3></div>
    </div>
    <div class="glass-card rounded-xl p-5 flex items-center gap-4">
        <div class="p-2.5 bg-amber-500/10 rounded-xl"><span class="material-symbols-outlined text-amber-400 text-[22px]">schedule</span></div>
        <div><p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Modules</p><h3 class="font-headline text-2xl font-bold text-white">Active</h3></div>
    </div>
</div>

{{-- Course Cards Grid --}}
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
    @forelse($courses as $c)
    <div class="glass-card rounded-xl overflow-hidden hover:border-indigo-500/30 transition-all group">
        <div class="h-2 bg-gradient-to-r from-indigo-600 to-indigo-400"></div>
        <div class="p-5">
            <div class="flex items-start justify-between mb-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-indigo-500/10 rounded-xl flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-indigo-400 text-[20px]">layers</span>
                    </div>
                    <div>
                        <a href="{{ route('admin.courses.show', $c->id) }}">
                            <h4 class="font-headline font-bold text-white text-sm hover:text-[#6366F1] transition-colors cursor-pointer">{{ $c->name }}</h4>
                        </a>
                        <span class="text-[10px] text-slate-400 font-mono">{{ $c->code }} • {{ $c->duration_weeks ? $c->duration_weeks.' wks' : 'Flexible' }}</span>
                    </div>
                </div>
                <div class="flex gap-1">
                    <button onclick="openEditCourseModal({{ json_encode($c) }})" class="p-1 text-slate-500 hover:text-white hover:bg-white/5 rounded transition-all"><span class="material-symbols-outlined text-[14px]">edit</span></button>
                    <button onclick="confirmDeleteCourse({{ $c->id }}, '{{ addslashes($c->name) }}')" class="p-1 text-slate-500 hover:text-red-400 hover:bg-red-500/10 rounded transition-all"><span class="material-symbols-outlined text-[14px]">delete</span></button>
                </div>
            </div>
            <p class="text-xs text-slate-400 mb-4 leading-relaxed line-clamp-2">{{ $c->description ?? 'No detailed description provided.' }}</p>
            <div class="grid grid-cols-3 gap-2 mb-4">
                <div class="bg-surface1 rounded-lg p-2 text-center">
                    <span class="material-symbols-outlined text-slate-500 text-[14px] block mb-1">group</span>
                    <p class="text-xs font-bold text-white">{{ $c->student_profiles_count ?? 0 }}</p>
                    <p class="text-[9px] text-slate-500">Students</p>
                </div>
                <div class="bg-surface1 rounded-lg p-2 text-center">
                    <span class="material-symbols-outlined text-slate-500 text-[14px] block mb-1">group_work</span>
                    <p class="text-xs font-bold text-white">{{ $c->batches_count ?? 0 }}</p>
                    <p class="text-[9px] text-slate-500">Batches</p>
                </div>
                <div class="bg-surface1 rounded-lg p-2 text-center">
                    <span class="material-symbols-outlined text-slate-500 text-[14px] block mb-1">payments</span>
                    <p class="text-xs font-bold text-white">₹{{ number_format($c->total_fee ?? 0) }}</p>
                    <p class="text-[9px] text-slate-500">Fee</p>
                </div>
            </div>
            <div class="flex items-center justify-between">
                <span class="px-2 py-0.5 {{ $c->is_active ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20' : 'bg-slate-500/10 text-slate-400 border-slate-500/20' }} text-xs font-bold rounded-full border">
                    {{ $c->is_active ? 'Active' : 'Inactive' }}
                </span>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-full glass-card p-8 text-center text-slate-500 text-sm">
        No courses defined yet. Click "Create Course" to add one.
    </div>
    @endforelse
</div>

{{-- CREATE COURSE MODAL --}}
<div id="createCourseModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0 bg-black/60" onclick="document.getElementById('createCourseModal').classList.add('hidden')"></div>
    <div class="relative w-full max-w-xl bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
        <form method="POST" action="{{ route('admin.courses.store') }}">
            @csrf
            <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-primary/10 rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined text-primary text-[20px]">layers</span>
                    </div>
                    <div>
                        <h3 class="font-headline font-bold text-white text-base">Create New Course</h3>
                        <p class="text-xs text-slate-500">Define course details and pricing</p>
                    </div>
                </div>
                <button type="button" onclick="document.getElementById('createCourseModal').classList.add('hidden')" class="text-slate-400 hover:text-white p-1.5 rounded-lg"><span class="material-symbols-outlined">close</span></button>
            </div>
            <div class="px-6 py-5 space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Course Name *</label>
                        <input type="text" name="name" required placeholder="e.g. Full Stack Development" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Course Code *</label>
                        <input type="text" name="code" required placeholder="e.g. FSD-101" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Description</label>
                    <textarea name="description" rows="2" placeholder="Course overview and objectives..." class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50 resize-none"></textarea>
                </div>
                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Duration (Weeks)</label>
                        <input type="number" name="duration_weeks" placeholder="24" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Total Fee (₹)</label>
                        <input type="number" name="total_fee" placeholder="35000" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Branch</label>
                        <select name="branch_id" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50">
                            <option value="">All Branches</option>
                            @foreach($branches as $b)
                                <option value="{{ $b->id }}">{{ $b->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="flex justify-between px-6 py-4 border-t border-white/10">
                <button type="button" onclick="document.getElementById('createCourseModal').classList.add('hidden')" class="px-4 py-2 text-sm font-semibold text-slate-400 hover:text-white rounded-lg">Cancel</button>
                <button type="submit" class="px-5 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20">Create Course</button>
            </div>
        </form>
    </div>
</div>

{{-- EDIT COURSE MODAL --}}
<div id="editCourseModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0 bg-black/60" onclick="document.getElementById('editCourseModal').classList.add('hidden')"></div>
    <div class="relative w-full max-w-lg bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
        <form id="editCourseForm" method="POST">
            @csrf
            @method('PUT')
            <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
                <h3 class="font-headline font-bold text-white text-base">Edit Course</h3>
                <button type="button" onclick="document.getElementById('editCourseModal').classList.add('hidden')" class="text-slate-400 hover:text-white p-1.5 rounded-lg"><span class="material-symbols-outlined">close</span></button>
            </div>
            <div class="px-6 py-5 space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Course Name *</label>
                        <input type="text" id="edit_course_name" name="name" required class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Course Code *</label>
                        <input type="text" id="edit_course_code" name="code" required class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Duration (Weeks)</label>
                        <input type="number" id="edit_course_duration_weeks" name="duration_weeks" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Total Fee (₹)</label>
                        <input type="number" id="edit_course_total_fee" name="total_fee" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Description</label>
                    <textarea id="edit_course_description" name="description" rows="3" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white resize-none"></textarea>
                </div>
            </div>
            <div class="flex justify-between px-6 py-4 border-t border-white/10">
                <button type="button" onclick="document.getElementById('editCourseModal').classList.add('hidden')" class="px-4 py-2 text-sm font-semibold text-slate-400 hover:text-white rounded-lg">Cancel</button>
                <button type="submit" class="px-5 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Save Changes</button>
            </div>
        </form>
    </div>
</div>

{{-- DELETE CONFIRM --}}
<div id="deleteCourseModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0 bg-black/60" onclick="document.getElementById('deleteCourseModal').classList.add('hidden')"></div>
    <div class="relative w-full max-w-sm bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10 text-center p-6">
        <form id="deleteCourseForm" method="POST">
            @csrf
            @method('DELETE')
            <div class="w-14 h-14 bg-red-500/10 rounded-full flex items-center justify-center mx-auto mb-4"><span class="material-symbols-outlined text-red-400 text-3xl">delete_forever</span></div>
            <h3 class="font-headline font-bold text-white text-lg mb-2">Delete Course?</h3>
            <p class="text-slate-400 text-sm mb-6">Are you sure you want to delete <strong id="deleteCourseName" class="text-white"></strong>?</p>
            <div class="flex gap-3">
                <button type="button" onclick="document.getElementById('deleteCourseModal').classList.add('hidden')" class="flex-1 py-2.5 text-sm font-semibold text-slate-400 hover:text-white border border-white/10 rounded-lg">Cancel</button>
                <button type="submit" class="flex-1 py-2.5 bg-red-500 text-white text-sm font-bold rounded-lg hover:bg-red-600">Delete</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openEditCourseModal(c) {
        document.getElementById('editCourseForm').action = '/admin/courses/' + c.id;
        document.getElementById('edit_course_name').value = c.name;
        document.getElementById('edit_course_code').value = c.code;
        document.getElementById('edit_course_duration_weeks').value = c.duration_weeks || '';
        document.getElementById('edit_course_total_fee').value = c.total_fee || '';
        document.getElementById('edit_course_description').value = c.description || '';
        document.getElementById('editCourseModal').classList.remove('hidden');
    }

    function confirmDeleteCourse(id, name) {
        document.getElementById('deleteCourseForm').action = '/admin/courses/' + id;
        document.getElementById('deleteCourseName').textContent = name;
        document.getElementById('deleteCourseModal').classList.remove('hidden');
    }
</script>
@endsection