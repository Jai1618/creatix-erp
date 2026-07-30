@extends('admin.layout')
@section('title', 'Branch Management')
@php $activePage = 'branches'; $pageTitle = 'Branch Management'; @endphp

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
    <div>
        <h2 class="font-headline text-2xl font-bold text-white">Branch Management</h2>
        <p class="text-slate-400 text-sm mt-1">Configure and monitor active institute branches</p>
    </div>
    <button onclick="document.getElementById('createBranchModal').classList.remove('hidden')" class="flex items-center gap-2 px-4 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all">
        <span class="material-symbols-outlined text-[16px]">add</span>Add Branch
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

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 mb-8">
    @forelse($branches as $b)
    <div class="glass-card rounded-xl p-5 hover:border-primary/30 transition-all group flex flex-col justify-between">
        <div>
            <div class="flex justify-between items-start mb-3">
                <div>
                    <h4 class="font-headline font-bold text-white text-base group-hover:text-primary transition-colors">{{ $b->name }}</h4>
                    <p class="text-xs text-slate-400 font-mono mt-0.5">Code: {{ $b->code }}</p>
                </div>
                <span class="px-2.5 py-0.5 {{ $b->is_active ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20' : 'bg-slate-500/10 text-slate-400 border-slate-500/20' }} text-[10px] font-bold rounded-full border capitalize">
                    {{ $b->is_active ? 'Active' : 'Inactive' }}
                </span>
            </div>
            <p class="text-xs text-slate-400 mb-3 leading-relaxed">{{ $b->address ?? $b->city ?? 'Campus center' }}</p>
            <div class="flex items-center gap-4 text-xs text-slate-500 mb-4">
                <span>👥 {{ $b->users_count ?? 0 }} Staff/Users</span>
                <span>📚 {{ $b->courses_count ?? 0 }} Courses</span>
                <span>🎯 {{ $b->leads_count ?? 0 }} Leads</span>
            </div>
        </div>
        <div class="flex gap-2 border-t border-white/5 pt-3">
            <button onclick="openEditBranchModal({{ json_encode($b) }})" class="flex-1 py-1.5 bg-surface1 hover:bg-white/5 text-slate-300 text-xs font-semibold rounded transition-all">Edit Branch</button>
            <button onclick="confirmDeleteBranch({{ $b->id }}, '{{ addslashes($b->name) }}')" class="py-1.5 px-3 bg-red-500/10 hover:bg-red-500/20 text-red-400 text-xs font-semibold rounded transition-all">Delete</button>
        </div>
    </div>
    @empty
    <div class="col-span-full glass-card p-8 text-center text-slate-500 text-sm">
        No branches configured yet. Click "Add Branch" to create your first campus.
    </div>
    @endforelse
</div>

@if($branches->hasPages())
<div class="p-4 glass-card rounded-xl">
    {{ $branches->withQueryString()->links() }}
</div>
@endif

{{-- CREATE BRANCH MODAL --}}
<div id="createBranchModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0 bg-black/60" onclick="document.getElementById('createBranchModal').classList.add('hidden')"></div>
    <div class="relative w-full max-w-md bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
        <form method="POST" action="{{ route('admin.branches.store') }}">
            @csrf
            <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
                <h3 class="font-headline font-bold text-white text-base">Add New Branch</h3>
                <button type="button" onclick="document.getElementById('createBranchModal').classList.add('hidden')" class="text-slate-400 hover:text-white p-1.5 rounded-lg"><span class="material-symbols-outlined">close</span></button>
            </div>
            <div class="px-6 py-5 space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Branch Name *</label>
                        <input type="text" name="name" required placeholder="e.g. Pune Campus" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Branch Code *</label>
                        <input type="text" name="code" required placeholder="e.g. PUN-01" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">City</label>
                        <input type="text" name="city" placeholder="e.g. Pune" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">State</label>
                        <input type="text" name="state" placeholder="e.g. Maharashtra" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Full Address</label>
                    <textarea name="address" rows="2" placeholder="Full campus address details..." class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white resize-none"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Phone</label>
                        <input type="tel" name="phone" placeholder="+91 9876543210" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Email</label>
                        <input type="email" name="email" placeholder="pune@creatix.edu" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white">
                    </div>
                </div>
            </div>
            <div class="flex justify-between px-6 py-4 border-t border-white/10">
                <button type="button" onclick="document.getElementById('createBranchModal').classList.add('hidden')" class="px-4 py-2 text-sm text-slate-400 hover:text-white rounded-lg">Cancel</button>
                <button type="submit" class="px-5 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Save Branch</button>
            </div>
        </form>
    </div>
</div>

{{-- EDIT BRANCH MODAL --}}
<div id="editBranchModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0 bg-black/60" onclick="document.getElementById('editBranchModal').classList.add('hidden')"></div>
    <div class="relative w-full max-w-md bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10">
        <form id="editBranchForm" method="POST">
            @csrf
            @method('PUT')
            <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
                <h3 class="font-headline font-bold text-white text-base">Edit Branch</h3>
                <button type="button" onclick="document.getElementById('editBranchModal').classList.add('hidden')" class="text-slate-400 hover:text-white p-1.5 rounded-lg"><span class="material-symbols-outlined">close</span></button>
            </div>
            <div class="px-6 py-5 space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Branch Name *</label>
                        <input type="text" id="edit_branch_name" name="name" required class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Branch Code *</label>
                        <input type="text" id="edit_branch_code" name="code" required class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">City</label>
                        <input type="text" id="edit_branch_city" name="city" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Status</label>
                        <select id="edit_branch_active" name="is_active" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Full Address</label>
                    <textarea id="edit_branch_address" name="address" rows="2" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white resize-none"></textarea>
                </div>
            </div>
            <div class="flex justify-between px-6 py-4 border-t border-white/10">
                <button type="button" onclick="document.getElementById('editBranchModal').classList.add('hidden')" class="px-4 py-2 text-sm text-slate-400 hover:text-white rounded-lg">Cancel</button>
                <button type="submit" class="px-5 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Update Branch</button>
            </div>
        </form>
    </div>
</div>

{{-- DELETE BRANCH MODAL --}}
<div id="deleteBranchModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0 bg-black/60" onclick="document.getElementById('deleteBranchModal').classList.add('hidden')"></div>
    <div class="relative w-full max-w-sm bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10 text-center p-6">
        <form id="deleteBranchForm" method="POST">
            @csrf
            @method('DELETE')
            <div class="w-14 h-14 bg-red-500/10 rounded-full flex items-center justify-center mx-auto mb-4">
                <span class="material-symbols-outlined text-red-400 text-3xl">delete_forever</span>
            </div>
            <h3 class="font-headline font-bold text-white text-lg mb-2">Delete Branch?</h3>
            <p class="text-slate-400 text-sm mb-6">Are you sure you want to delete <strong id="deleteBranchName" class="text-white"></strong>?</p>
            <div class="flex gap-3">
                <button type="button" onclick="document.getElementById('deleteBranchModal').classList.add('hidden')" class="flex-1 py-2.5 text-sm font-semibold text-slate-400 hover:text-white rounded-lg border border-white/10">Cancel</button>
                <button type="submit" class="flex-1 py-2.5 bg-red-500 text-white text-sm font-bold rounded-lg hover:bg-red-600">Delete</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openEditBranchModal(branch) {
        document.getElementById('editBranchForm').action = '/admin/branches/' + branch.id;
        document.getElementById('edit_branch_name').value = branch.name;
        document.getElementById('edit_branch_code').value = branch.code;
        document.getElementById('edit_branch_city').value = branch.city || '';
        document.getElementById('edit_branch_address').value = branch.address || '';
        document.getElementById('edit_branch_active').value = branch.is_active ? '1' : '0';
        document.getElementById('editBranchModal').classList.remove('hidden');
    }

    function confirmDeleteBranch(id, name) {
        document.getElementById('deleteBranchForm').action = '/admin/branches/' + id;
        document.getElementById('deleteBranchName').textContent = name;
        document.getElementById('deleteBranchModal').classList.remove('hidden');
    }
</script>
@endsection
