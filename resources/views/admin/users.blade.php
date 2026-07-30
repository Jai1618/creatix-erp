@extends('admin.layout')
@section('title', 'Users & Roles')
@php $activePage = 'users'; $pageTitle = 'Users & Roles'; @endphp

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
    <div>
        <h2 class="font-headline text-2xl font-bold text-white">User &amp; Roles Management</h2>
        <p class="text-slate-400 text-sm mt-1">Add administration users, select branches, and configure credentials</p>
    </div>
    <div class="flex items-center gap-3">
        <button onclick="document.getElementById('createUserModal').classList.remove('hidden')" class="flex items-center gap-2 px-4 py-2 rounded-lg bg-primary text-white text-sm font-bold shadow-lg shadow-indigo-500/20 hover:scale-[1.02] active:scale-95 transition-all">
            <span class="material-symbols-outlined text-[16px]">person_add</span>Add New User
        </button>
    </div>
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

<div class="glass-card rounded-xl overflow-hidden">
    <div class="p-4 border-b border-white/10 bg-surface1/30 flex flex-col md:flex-row justify-between items-center gap-4">
        <div class="flex gap-2 overflow-x-auto w-full md:w-auto">
            @foreach(['all' => 'All Roles', 'admin' => 'Admins', 'teacher' => 'Teachers', 'student' => 'Students', 'sales' => 'Sales', 'staff' => 'Staff', 'receptionist' => 'Receptionist'] as $key => $label)
            <a href="{{ route('admin.users', ['role' => $key]) }}" 
                class="px-3.5 py-1.5 rounded-lg text-xs font-semibold {{ ($activeRole ?? 'all') === $key ? 'bg-primary/10 text-primary border border-primary/20' : 'text-slate-400 hover:text-white hover:bg-white/5' }} transition-all">
                {{ $label }} ({{ $roleCounts[$key] ?? 0 }})
            </a>
            @endforeach
        </div>
        <form method="GET" action="{{ route('admin.users') }}" class="relative w-full md:w-64">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-500 text-sm">search</span>
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search active users..." class="w-full bg-surface1 border border-white/10 rounded-lg py-1.5 pl-9 pr-4 text-xs text-white focus:ring-1 focus:ring-primary/50">
        </form>
    </div>
    <table class="w-full text-left text-xs border-collapse">
        <thead>
            <tr class="bg-surface1/20 border-b border-white/5 text-slate-400 font-bold uppercase tracking-wider">
                <th class="px-6 py-3.5">User Details</th>
                <th class="px-6 py-3.5">Role</th>
                <th class="px-6 py-3.5">Mapped Branch</th>
                <th class="px-6 py-3.5">Status</th>
                <th class="px-6 py-3.5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5 text-slate-300">
            @forelse($users as $u)
            <tr class="hover:bg-white/3">
                <td class="px-6 py-3.5">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-indigo-500/20 text-indigo-400 border border-indigo-500/30 flex items-center justify-center font-bold">
                            {{ strtoupper(substr($u->name, 0, 2)) }}
                        </div>
                        <div>
                            <p class="font-bold text-white text-xs">{{ $u->name }}</p>
                            <p class="text-[10px] text-slate-500">{{ $u->email }} {{ $u->phone ? '• '.$u->phone : '' }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-3.5">
                    <span class="px-2 py-0.5 bg-primary/10 text-primary border border-primary/20 text-[10px] font-bold rounded-full">
                        {{ ucfirst($u->role) }}
                    </span>
                </td>
                <td class="px-6 py-3.5">{{ $u->branch?->name ?? 'Creatix HQ' }}</td>
                <td class="px-6 py-3.5">
                    <form method="POST" action="{{ route('admin.users.toggle-status', $u->id) }}" class="inline">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="text-xs font-semibold flex items-center gap-1.5 {{ $u->status === 'active' ? 'text-emerald-400' : 'text-slate-500' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $u->status === 'active' ? 'bg-emerald-400' : 'bg-slate-500' }}"></span>
                            {{ ucfirst($u->status ?? 'active') }}
                        </button>
                    </form>
                </td>
                <td class="px-6 py-3.5 text-right">
                    <div class="flex items-center justify-end gap-1">
                        <button onclick="openEditUserModal({{ json_encode($u) }})" class="p-1.5 text-slate-400 hover:text-white hover:bg-white/5 rounded-lg" title="Edit">
                            <span class="material-symbols-outlined text-[16px]">edit</span>
                        </button>
                        @if($u->id !== auth()->id())
                        <button onclick="confirmDeleteUser({{ $u->id }}, '{{ addslashes($u->name) }}')" class="p-1.5 text-slate-400 hover:text-red-400 hover:bg-red-500/10 rounded-lg" title="Delete">
                            <span class="material-symbols-outlined text-[16px]">delete</span>
                        </button>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-8 text-center text-slate-500">No users found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @if($users->hasPages())
    <div class="p-4 border-t border-white/10">
        {{ $users->withQueryString()->links() }}
    </div>
    @endif
</div>

{{-- CREATE USER MODAL --}}
<div id="createUserModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0 bg-black/60" onclick="document.getElementById('createUserModal').classList.add('hidden')"></div>
    <div class="relative w-full max-w-md bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf
            <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
                <h3 class="font-headline font-bold text-white text-base">Add New Platform User</h3>
                <button type="button" onclick="document.getElementById('createUserModal').classList.add('hidden')" class="text-slate-400 hover:text-white p-1.5 rounded-lg">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <div class="px-6 py-5 space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">User Full Name *</label>
                    <input type="text" name="name" required placeholder="e.g. David Johnson" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white focus:ring-1 focus:ring-primary/50">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Email Address *</label>
                    <input type="email" name="email" required placeholder="e.g. david@creatix.edu" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white focus:ring-1 focus:ring-primary/50">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Phone</label>
                        <input type="tel" name="phone" placeholder="+91 9876543210" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Password *</label>
                        <input type="password" name="password" required placeholder="••••••••" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Role *</label>
                        <select name="role" required class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white">
                            <option value="admin">Admin</option>
                            <option value="teacher">Teacher</option>
                            <option value="student">Student</option>
                            <option value="staff">Staff</option>
                            <option value="sales">Sales</option>
                            <option value="receptionist">Receptionist</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Branch</label>
                        <select name="branch_id" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white">
                            <option value="">Headquarters / All</option>
                            @foreach($branches as $b)
                                <option value="{{ $b->id }}">{{ $b->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="flex justify-between px-6 py-4 border-t border-white/10">
                <button type="button" onclick="document.getElementById('createUserModal').classList.add('hidden')" class="px-4 py-2 text-sm text-slate-400 hover:text-white rounded-lg">Cancel</button>
                <button type="submit" class="px-5 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Create User</button>
            </div>
        </form>
    </div>
</div>

{{-- EDIT USER MODAL --}}
<div id="editUserModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0 bg-black/60" onclick="document.getElementById('editUserModal').classList.add('hidden')"></div>
    <div class="relative w-full max-w-md bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10">
        <form id="editUserForm" method="POST">
            @csrf
            @method('PUT')
            <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
                <h3 class="font-headline font-bold text-white text-base">Edit User Details</h3>
                <button type="button" onclick="document.getElementById('editUserModal').classList.add('hidden')" class="text-slate-400 hover:text-white p-1.5 rounded-lg">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <div class="px-6 py-5 space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">User Full Name *</label>
                    <input type="text" id="edit_user_name" name="name" required class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Email Address *</label>
                    <input type="email" id="edit_user_email" name="email" required class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Phone</label>
                        <input type="tel" id="edit_user_phone" name="phone" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Password (Leave blank to keep)</label>
                        <input type="password" name="password" placeholder="••••••••" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Role *</label>
                        <select id="edit_user_role" name="role" required class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white">
                            <option value="admin">Admin</option>
                            <option value="teacher">Teacher</option>
                            <option value="student">Student</option>
                            <option value="staff">Staff</option>
                            <option value="sales">Sales</option>
                            <option value="receptionist">Receptionist</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Branch</label>
                        <select id="edit_user_branch_id" name="branch_id" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2 text-sm text-white">
                            <option value="">Headquarters / All</option>
                            @foreach($branches as $b)
                                <option value="{{ $b->id }}">{{ $b->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="flex justify-between px-6 py-4 border-t border-white/10">
                <button type="button" onclick="document.getElementById('editUserModal').classList.add('hidden')" class="px-4 py-2 text-sm text-slate-400 hover:text-white rounded-lg">Cancel</button>
                <button type="submit" class="px-5 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Update User</button>
            </div>
        </form>
    </div>
</div>

{{-- DELETE USER MODAL --}}
<div id="deleteUserModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0 bg-black/60" onclick="document.getElementById('deleteUserModal').classList.add('hidden')"></div>
    <div class="relative w-full max-w-sm bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10 text-center p-6">
        <form id="deleteUserForm" method="POST">
            @csrf
            @method('DELETE')
            <div class="w-14 h-14 bg-red-500/10 rounded-full flex items-center justify-center mx-auto mb-4">
                <span class="material-symbols-outlined text-red-400 text-3xl">delete_forever</span>
            </div>
            <h3 class="font-headline font-bold text-white text-lg mb-2">Delete User?</h3>
            <p class="text-slate-400 text-sm mb-6">Are you sure you want to delete <strong id="deleteUserName" class="text-white"></strong>?</p>
            <div class="flex gap-3">
                <button type="button" onclick="document.getElementById('deleteUserModal').classList.add('hidden')" class="flex-1 py-2.5 text-sm font-semibold text-slate-400 hover:text-white rounded-lg border border-white/10">Cancel</button>
                <button type="submit" class="flex-1 py-2.5 bg-red-500 text-white text-sm font-bold rounded-lg hover:bg-red-600">Delete</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openEditUserModal(user) {
        document.getElementById('editUserForm').action = '/admin/users/' + user.id;
        document.getElementById('edit_user_name').value = user.name;
        document.getElementById('edit_user_email').value = user.email;
        document.getElementById('edit_user_phone').value = user.phone || '';
        document.getElementById('edit_user_role').value = user.role;
        document.getElementById('edit_user_branch_id').value = user.branch_id || '';
        document.getElementById('editUserModal').classList.remove('hidden');
    }

    function confirmDeleteUser(id, name) {
        document.getElementById('deleteUserForm').action = '/admin/users/' + id;
        document.getElementById('deleteUserName').textContent = name;
        document.getElementById('deleteUserModal').classList.remove('hidden');
    }
</script>
@endsection
