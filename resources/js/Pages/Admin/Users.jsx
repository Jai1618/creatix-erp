import React, { useState } from 'react';
import { Link, useForm, router } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Users({ users, roleCounts = {}, activeRole = 'all', search = '', branches = [] }) {
    const [isCreateOpen, setIsCreateOpen] = useState(false);
    const [editUser, setEditUser] = useState(null);
    const [deleteUser, setDeleteUser] = useState(null);
    const [searchVal, setSearchVal] = useState(search);

    const createForm = useForm({
        name: '',
        email: '',
        phone: '',
        password: '',
        role: 'admin',
        branch_id: '',
    });

    const editForm = useForm({
        name: '',
        email: '',
        phone: '',
        password: '',
        role: 'admin',
        branch_id: '',
    });

    const handleSearchSubmit = (e) => {
        e.preventDefault();
        router.get('/admin/users', { role: activeRole, search: searchVal }, { preserveState: true });
    };

    const handleCreateSubmit = (e) => {
        e.preventDefault();
        createForm.post('/admin/users', {
            onSuccess: () => {
                setIsCreateOpen(false);
                createForm.reset();
            },
        });
    };

    const openEdit = (u) => {
        setEditUser(u);
        editForm.setData({
            name: u.name || '',
            email: u.email || '',
            phone: u.phone || '',
            password: '',
            role: u.role || 'admin',
            branch_id: u.branch_id || '',
        });
    };

    const handleEditSubmit = (e) => {
        e.preventDefault();
        if (!editUser) return;
        editForm.put(`/admin/users/${editUser.id}`, {
            onSuccess: () => {
                setEditUser(null);
            },
        });
    };

    const handleDeleteSubmit = (e) => {
        e.preventDefault();
        if (!deleteUser) return;
        router.delete(`/admin/users/${deleteUser.id}`, {
            onSuccess: () => {
                setDeleteUser(null);
            },
        });
    };

    const handleToggleStatus = (id) => {
        router.patch(`/admin/users/${id}/toggle-status`);
    };

    const userList = users?.data || users || [];

    return (
        <AdminLayout activePage="users" pageTitle="Users & Roles">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">User &amp; Roles Management</h2>
                    <p className="text-slate-400 text-sm mt-1">Add administration users, select branches, and configure credentials</p>
                </div>
                <div className="flex items-center gap-3">
                    <button
                        onClick={() => setIsCreateOpen(true)}
                        className="flex items-center gap-2 px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-bold shadow-lg shadow-indigo-500/20 hover:scale-[1.02] active:scale-95 transition-all"
                    >
                        <span className="material-symbols-outlined text-[16px]">person_add</span>Add New User
                    </button>
                </div>
            </div>

            <div className="glass-card rounded-xl overflow-hidden">
                <div className="p-4 border-b border-white/10 bg-[#1A1A2E]/30 flex flex-col md:flex-row justify-between items-center gap-4">
                    <div className="flex gap-2 overflow-x-auto w-full md:w-auto">
                        {[
                            ['all', 'All Roles'],
                            ['admin', 'Admins'],
                            ['teacher', 'Teachers'],
                            ['student', 'Students'],
                            ['sales', 'Sales'],
                            ['staff', 'Staff'],
                            ['receptionist', 'Receptionist'],
                        ].map(([key, label]) => (
                            <Link
                                key={key}
                                href={`/admin/users?role=${key}`}
                                className={`px-3.5 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap transition-all ${
                                    activeRole === key
                                        ? 'bg-indigo-500/10 text-indigo-400 border border-indigo-500/20'
                                        : 'text-slate-400 hover:text-white hover:bg-white/5'
                                }`}
                            >
                                {label} ({roleCounts[key] || 0})
                            </Link>
                        ))}
                    </div>
                    <form onSubmit={handleSearchSubmit} className="relative w-full md:w-64">
                        <span className="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-500 text-sm">search</span>
                        <input
                            type="text"
                            value={searchVal}
                            onChange={(e) => setSearchVal(e.target.value)}
                            placeholder="Search active users..."
                            className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg py-1.5 pl-9 pr-4 text-xs text-white focus:ring-1 focus:ring-indigo-500/50"
                        />
                    </form>
                </div>
                <table className="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-[#1A1A2E]/20 border-b border-white/5 text-slate-400 font-bold uppercase tracking-wider">
                            <th className="px-6 py-3.5">User Details</th>
                            <th className="px-6 py-3.5">Role</th>
                            <th className="px-6 py-3.5">Mapped Branch</th>
                            <th className="px-6 py-3.5">Status</th>
                            <th className="px-6 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-white/5 text-slate-300">
                        {userList.map((u) => (
                            <tr key={u.id} className="hover:bg-white/3">
                                <td className="px-6 py-3.5">
                                    <div className="flex items-center gap-3">
                                        <div className="w-8 h-8 rounded-full bg-indigo-500/20 text-indigo-400 border border-indigo-500/30 flex items-center justify-center font-bold">
                                            {(u.name || '').substring(0, 2).toUpperCase()}
                                        </div>
                                        <div>
                                            <p className="font-bold text-white text-xs">{u.name}</p>
                                            <p className="text-[10px] text-slate-500">{u.email} {u.phone ? `• ${u.phone}` : ''}</p>
                                        </div>
                                    </div>
                                </td>
                                <td className="px-6 py-3.5">
                                    <span className="px-2 py-0.5 bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 text-[10px] font-bold rounded-full">
                                        {(u.role || '').charAt(0).toUpperCase() + (u.role || '').slice(1)}
                                    </span>
                                </td>
                                <td className="px-6 py-3.5">{u.branch?.name || 'Creatix HQ'}</td>
                                <td className="px-6 py-3.5">
                                    <button
                                        onClick={() => handleToggleStatus(u.id)}
                                        className={`text-xs font-semibold flex items-center gap-1.5 ${u.status === 'active' ? 'text-emerald-400' : 'text-slate-500'}`}
                                    >
                                        <span className={`w-1.5 h-1.5 rounded-full ${u.status === 'active' ? 'bg-emerald-400' : 'bg-slate-500'}`}></span>
                                        {(u.status || 'active').charAt(0).toUpperCase() + (u.status || 'active').slice(1)}
                                    </button>
                                </td>
                                <td className="px-6 py-3.5 text-right">
                                    <div className="flex items-center justify-end gap-1">
                                        <button onClick={() => openEdit(u)} className="p-1.5 text-slate-400 hover:text-white hover:bg-white/5 rounded-lg" title="Edit">
                                            <span className="material-symbols-outlined text-[16px]">edit</span>
                                        </button>
                                        <button onClick={() => setDeleteUser(u)} className="p-1.5 text-slate-400 hover:text-red-400 hover:bg-red-500/10 rounded-lg" title="Delete">
                                            <span className="material-symbols-outlined text-[16px]">delete</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        ))}
                        {userList.length === 0 && (
                            <tr>
                                <td colSpan="5" className="px-6 py-8 text-center text-slate-500">No users found.</td>
                            </tr>
                        )}
                    </tbody>
                </table>
            </div>

            {/* CREATE USER MODAL */}
            {isCreateOpen && (
                <div className="fixed inset-0 z-[60] flex items-center justify-center p-4">
                    <div className="modal-backdrop absolute inset-0 bg-black/60" onClick={() => setIsCreateOpen(false)}></div>
                    <div className="relative w-full max-w-md bg-[#16213E] border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
                        <form onSubmit={handleCreateSubmit}>
                            <div className="flex items-center justify-between px-6 py-4 border-b border-white/10">
                                <h3 className="font-headline font-bold text-white text-base">Add New Platform User</h3>
                                <button type="button" onClick={() => setIsCreateOpen(false)} className="text-slate-400 hover:text-white p-1.5 rounded-lg">
                                    <span className="material-symbols-outlined">close</span>
                                </button>
                            </div>
                            <div className="px-6 py-5 space-y-4">
                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">User Full Name *</label>
                                    <input
                                        type="text"
                                        required
                                        value={createForm.data.name}
                                        onChange={(e) => createForm.setData('name', e.target.value)}
                                        placeholder="e.g. David Johnson"
                                        className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white focus:ring-1 focus:ring-indigo-500/50"
                                    />
                                </div>
                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Email Address *</label>
                                    <input
                                        type="email"
                                        required
                                        value={createForm.data.email}
                                        onChange={(e) => createForm.setData('email', e.target.value)}
                                        placeholder="e.g. david@creatix.edu"
                                        className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white focus:ring-1 focus:ring-indigo-500/50"
                                    />
                                </div>
                                <div className="grid grid-cols-2 gap-4">
                                    <div>
                                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Phone</label>
                                        <input
                                            type="tel"
                                            value={createForm.data.phone}
                                            onChange={(e) => createForm.setData('phone', e.target.value)}
                                            placeholder="+91 9876543210"
                                            className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"
                                        />
                                    </div>
                                    <div>
                                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Password *</label>
                                        <input
                                            type="password"
                                            required
                                            value={createForm.data.password}
                                            onChange={(e) => createForm.setData('password', e.target.value)}
                                            placeholder="••••••••"
                                            className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"
                                        />
                                    </div>
                                </div>
                                <div className="grid grid-cols-2 gap-4">
                                    <div>
                                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Role *</label>
                                        <select
                                            required
                                            value={createForm.data.role}
                                            onChange={(e) => createForm.setData('role', e.target.value)}
                                            className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"
                                        >
                                            <option value="admin">Admin</option>
                                            <option value="teacher">Teacher</option>
                                            <option value="student">Student</option>
                                            <option value="staff">Staff</option>
                                            <option value="sales">Sales</option>
                                            <option value="receptionist">Receptionist</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Branch</label>
                                        <select
                                            value={createForm.data.branch_id}
                                            onChange={(e) => createForm.setData('branch_id', e.target.value)}
                                            className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"
                                        >
                                            <option value="">Headquarters / All</option>
                                            {branches.map((b) => (
                                                <option key={b.id} value={b.id}>{b.name}</option>
                                            ))}
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div className="flex justify-between px-6 py-4 border-t border-white/10">
                                <button type="button" onClick={() => setIsCreateOpen(false)} className="px-4 py-2 text-sm text-slate-400 hover:text-white rounded-lg">Cancel</button>
                                <button type="submit" disabled={createForm.processing} className="px-5 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Create User</button>
                            </div>
                        </form>
                    </div>
                </div>
            )}

            {/* EDIT USER MODAL */}
            {editUser && (
                <div className="fixed inset-0 z-[60] flex items-center justify-center p-4">
                    <div className="modal-backdrop absolute inset-0 bg-black/60" onClick={() => setEditUser(null)}></div>
                    <div className="relative w-full max-w-md bg-[#16213E] border border-white/10 rounded-2xl shadow-2xl z-10">
                        <form onSubmit={handleEditSubmit}>
                            <div className="flex items-center justify-between px-6 py-4 border-b border-white/10">
                                <h3 className="font-headline font-bold text-white text-base">Edit User Details</h3>
                                <button type="button" onClick={() => setEditUser(null)} className="text-slate-400 hover:text-white p-1.5 rounded-lg">
                                    <span className="material-symbols-outlined">close</span>
                                </button>
                            </div>
                            <div className="px-6 py-5 space-y-4">
                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">User Full Name *</label>
                                    <input
                                        type="text"
                                        required
                                        value={editForm.data.name}
                                        onChange={(e) => editForm.setData('name', e.target.value)}
                                        className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"
                                    />
                                </div>
                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Email Address *</label>
                                    <input
                                        type="email"
                                        required
                                        value={editForm.data.email}
                                        onChange={(e) => editForm.setData('email', e.target.value)}
                                        className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"
                                    />
                                </div>
                                <div className="grid grid-cols-2 gap-4">
                                    <div>
                                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Phone</label>
                                        <input
                                            type="tel"
                                            value={editForm.data.phone}
                                            onChange={(e) => editForm.setData('phone', e.target.value)}
                                            className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"
                                        />
                                    </div>
                                    <div>
                                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Password</label>
                                        <input
                                            type="password"
                                            value={editForm.data.password}
                                            onChange={(e) => editForm.setData('password', e.target.value)}
                                            placeholder="••••••••"
                                            className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"
                                        />
                                    </div>
                                </div>
                                <div className="grid grid-cols-2 gap-4">
                                    <div>
                                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Role *</label>
                                        <select
                                            required
                                            value={editForm.data.role}
                                            onChange={(e) => editForm.setData('role', e.target.value)}
                                            className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"
                                        >
                                            <option value="admin">Admin</option>
                                            <option value="teacher">Teacher</option>
                                            <option value="student">Student</option>
                                            <option value="staff">Staff</option>
                                            <option value="sales">Sales</option>
                                            <option value="receptionist">Receptionist</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Branch</label>
                                        <select
                                            value={editForm.data.branch_id}
                                            onChange={(e) => editForm.setData('branch_id', e.target.value)}
                                            className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"
                                        >
                                            <option value="">Headquarters / All</option>
                                            {branches.map((b) => (
                                                <option key={b.id} value={b.id}>{b.name}</option>
                                            ))}
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div className="flex justify-between px-6 py-4 border-t border-white/10">
                                <button type="button" onClick={() => setEditUser(null)} className="px-4 py-2 text-sm text-slate-400 hover:text-white rounded-lg">Cancel</button>
                                <button type="submit" disabled={editForm.processing} className="px-5 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Update User</button>
                            </div>
                        </form>
                    </div>
                </div>
            )}

            {/* DELETE USER MODAL */}
            {deleteUser && (
                <div className="fixed inset-0 z-[60] flex items-center justify-center p-4">
                    <div className="modal-backdrop absolute inset-0 bg-black/60" onClick={() => setDeleteUser(null)}></div>
                    <div className="relative w-full max-w-sm bg-[#16213E] border border-white/10 rounded-2xl shadow-2xl z-10 text-center p-6">
                        <form onSubmit={handleDeleteSubmit}>
                            <div className="w-14 h-14 bg-red-500/10 rounded-full flex items-center justify-center mx-auto mb-4">
                                <span className="material-symbols-outlined text-red-400 text-3xl">delete_forever</span>
                            </div>
                            <h3 className="font-headline font-bold text-white text-lg mb-2">Delete User?</h3>
                            <p className="text-slate-400 text-sm mb-6">Are you sure you want to delete <strong className="text-white">{deleteUser.name}</strong>?</p>
                            <div className="flex gap-3">
                                <button type="button" onClick={() => setDeleteUser(null)} className="flex-1 py-2.5 text-sm font-semibold text-slate-400 hover:text-white rounded-lg border border-white/10">Cancel</button>
                                <button type="submit" className="flex-1 py-2.5 bg-red-500 text-white text-sm font-bold rounded-lg hover:bg-red-600">Delete</button>
                            </div>
                        </form>
                    </div>
                </div>
            )}
        </AdminLayout>
    );
}
