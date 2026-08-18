import React, { useState } from 'react';
import { useForm, router } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Index({ branches = { data: [] }, stats = {} }) {
    const [isCreateOpen, setIsCreateOpen] = useState(false);
    const [editBranch, setEditBranch] = useState(null);
    const [deleteBranch, setDeleteBranch] = useState(null);

    const branchList = branches?.data || (Array.isArray(branches) ? branches : []);

    const createForm = useForm({
        name: '',
        code: '',
        city: '',
        state: '',
        address: '',
        phone: '',
        email: '',
    });

    const editForm = useForm({
        name: '',
        code: '',
        city: '',
        address: '',
        is_active: '1',
    });

    const handleCreateSubmit = (e) => {
        e.preventDefault();
        createForm.post('/admin/branches', {
            onSuccess: () => {
                setIsCreateOpen(false);
                createForm.reset();
            },
        });
    };

    const openEdit = (b) => {
        setEditBranch(b);
        editForm.setData({
            name: b.name || '',
            code: b.code || '',
            city: b.city || '',
            address: b.address || '',
            is_active: b.is_active ? '1' : '0',
        });
    };

    const handleEditSubmit = (e) => {
        e.preventDefault();
        if (!editBranch) return;
        editForm.put(`/admin/branches/${editBranch.id}`, {
            onSuccess: () => {
                setEditBranch(null);
            },
        });
    };

    const handleDeleteSubmit = (e) => {
        e.preventDefault();
        if (!deleteBranch) return;
        router.delete(`/admin/branches/${deleteBranch.id}`, {
            onSuccess: () => {
                setDeleteBranch(null);
            },
        });
    };

    return (
        <AdminLayout activePage="branches" pageTitle="Branch Management">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Branch Management</h2>
                    <p className="text-slate-400 text-sm mt-1">Configure and monitor active institute branches</p>
                </div>
                <button
                    onClick={() => setIsCreateOpen(true)}
                    className="flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all"
                >
                    <span className="material-symbols-outlined text-[16px]">add</span>Add Branch
                </button>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 mb-8">
                {branchList.map((b) => (
                    <div key={b.id} className="glass-card rounded-xl p-5 hover:border-indigo-500/30 transition-all group flex flex-col justify-between">
                        <div>
                            <div className="flex justify-between items-start mb-3">
                                <div>
                                    <h4 className="font-headline font-bold text-white text-base group-hover:text-indigo-400 transition-colors">{b.name}</h4>
                                    <p className="text-xs text-slate-400 font-mono mt-0.5">Code: {b.code}</p>
                                </div>
                                <span className={`px-2.5 py-0.5 ${b.is_active ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20' : 'bg-slate-500/10 text-slate-400 border-slate-500/20'} text-[10px] font-bold rounded-full border capitalize`}>
                                    {b.is_active ? 'Active' : 'Inactive'}
                                </span>
                            </div>
                            <p className="text-xs text-slate-400 mb-3 leading-relaxed">{b.address || b.city || 'Campus center'}</p>
                            <div className="flex items-center gap-4 text-xs text-slate-500 mb-4">
                                <span>👥 {b.users_count || 0} Staff/Users</span>
                                <span>📚 {b.courses_count || 0} Courses</span>
                                <span>🎯 {b.leads_count || 0} Leads</span>
                            </div>
                        </div>
                        <div className="flex gap-2 border-t border-white/5 pt-3">
                            <button onClick={() => openEdit(b)} className="flex-1 py-1.5 bg-[#1A1A2E] hover:bg-white/5 text-slate-300 text-xs font-semibold rounded transition-all">
                                Edit Branch
                            </button>
                            <button onClick={() => setDeleteBranch(b)} className="py-1.5 px-3 bg-red-500/10 hover:bg-red-500/20 text-red-400 text-xs font-semibold rounded transition-all">
                                Delete
                            </button>
                        </div>
                    </div>
                ))}
                {branchList.length === 0 && (
                    <div className="col-span-full glass-card p-8 text-center text-slate-500 text-sm">
                        No branches configured yet. Click "Add Branch" to create your first campus.
                    </div>
                )}
            </div>

            {/* CREATE BRANCH MODAL */}
            {isCreateOpen && (
                <div className="fixed inset-0 z-[60] flex items-center justify-center p-4">
                    <div className="modal-backdrop absolute inset-0 bg-black/60" onClick={() => setIsCreateOpen(false)}></div>
                    <div className="relative w-full max-w-md bg-[#16213E] border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
                        <form onSubmit={handleCreateSubmit}>
                            <div className="flex items-center justify-between px-6 py-4 border-b border-white/10">
                                <h3 className="font-headline font-bold text-white text-base">Add New Branch</h3>
                                <button type="button" onClick={() => setIsCreateOpen(false)} className="text-slate-400 hover:text-white p-1.5 rounded-lg"><span className="material-symbols-outlined">close</span></button>
                            </div>
                            <div className="px-6 py-5 space-y-4">
                                <div className="grid grid-cols-2 gap-4">
                                    <div>
                                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Branch Name *</label>
                                        <input
                                            type="text"
                                            required
                                            value={createForm.data.name}
                                            onChange={(e) => createForm.setData('name', e.target.value)}
                                            placeholder="e.g. Pune Campus"
                                            className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"
                                        />
                                    </div>
                                    <div>
                                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Branch Code *</label>
                                        <input
                                            type="text"
                                            required
                                            value={createForm.data.code}
                                            onChange={(e) => createForm.setData('code', e.target.value)}
                                            placeholder="e.g. PUN-01"
                                            className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"
                                        />
                                    </div>
                                </div>
                                <div className="grid grid-cols-2 gap-4">
                                    <div>
                                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">City</label>
                                        <input
                                            type="text"
                                            value={createForm.data.city}
                                            onChange={(e) => createForm.setData('city', e.target.value)}
                                            placeholder="e.g. Pune"
                                            className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"
                                        />
                                    </div>
                                    <div>
                                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">State</label>
                                        <input
                                            type="text"
                                            value={createForm.data.state}
                                            onChange={(e) => createForm.setData('state', e.target.value)}
                                            placeholder="e.g. Maharashtra"
                                            className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"
                                        />
                                    </div>
                                </div>
                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Full Address</label>
                                    <textarea
                                        rows="2"
                                        value={createForm.data.address}
                                        onChange={(e) => createForm.setData('address', e.target.value)}
                                        placeholder="Full campus address details..."
                                        className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white resize-none"
                                    ></textarea>
                                </div>
                            </div>
                            <div className="flex justify-between px-6 py-4 border-t border-white/10">
                                <button type="button" onClick={() => setIsCreateOpen(false)} className="px-4 py-2 text-sm text-slate-400 hover:text-white rounded-lg">Cancel</button>
                                <button type="submit" disabled={createForm.processing} className="px-5 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Save Branch</button>
                            </div>
                        </form>
                    </div>
                </div>
            )}

            {/* EDIT BRANCH MODAL */}
            {editBranch && (
                <div className="fixed inset-0 z-[60] flex items-center justify-center p-4">
                    <div className="modal-backdrop absolute inset-0 bg-black/60" onClick={() => setEditBranch(null)}></div>
                    <div className="relative w-full max-w-md bg-[#16213E] border border-white/10 rounded-2xl shadow-2xl z-10">
                        <form onSubmit={handleEditSubmit}>
                            <div className="flex items-center justify-between px-6 py-4 border-b border-white/10">
                                <h3 className="font-headline font-bold text-white text-base">Edit Branch</h3>
                                <button type="button" onClick={() => setEditBranch(null)} className="text-slate-400 hover:text-white p-1.5 rounded-lg"><span className="material-symbols-outlined">close</span></button>
                            </div>
                            <div className="px-6 py-5 space-y-4">
                                <div className="grid grid-cols-2 gap-4">
                                    <div>
                                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Branch Name *</label>
                                        <input
                                            type="text"
                                            required
                                            value={editForm.data.name}
                                            onChange={(e) => editForm.setData('name', e.target.value)}
                                            className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"
                                        />
                                    </div>
                                    <div>
                                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Branch Code *</label>
                                        <input
                                            type="text"
                                            required
                                            value={editForm.data.code}
                                            onChange={(e) => editForm.setData('code', e.target.value)}
                                            className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"
                                        />
                                    </div>
                                </div>
                                <div className="grid grid-cols-2 gap-4">
                                    <div>
                                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">City</label>
                                        <input
                                            type="text"
                                            value={editForm.data.city}
                                            onChange={(e) => editForm.setData('city', e.target.value)}
                                            className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"
                                        />
                                    </div>
                                    <div>
                                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Status</label>
                                        <select
                                            value={editForm.data.is_active}
                                            onChange={(e) => editForm.setData('is_active', e.target.value)}
                                            className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white"
                                        >
                                            <option value="1">Active</option>
                                            <option value="0">Inactive</option>
                                        </select>
                                    </div>
                                </div>
                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Full Address</label>
                                    <textarea
                                        rows="2"
                                        value={editForm.data.address}
                                        onChange={(e) => editForm.setData('address', e.target.value)}
                                        className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2 text-sm text-white resize-none"
                                    ></textarea>
                                </div>
                            </div>
                            <div className="flex justify-between px-6 py-4 border-t border-white/10">
                                <button type="button" onClick={() => setEditBranch(null)} className="px-4 py-2 text-sm text-slate-400 hover:text-white rounded-lg">Cancel</button>
                                <button type="submit" disabled={editForm.processing} className="px-5 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Update Branch</button>
                            </div>
                        </form>
                    </div>
                </div>
            )}

            {/* DELETE BRANCH MODAL */}
            {deleteBranch && (
                <div className="fixed inset-0 z-[60] flex items-center justify-center p-4">
                    <div className="modal-backdrop absolute inset-0 bg-black/60" onClick={() => setDeleteBranch(null)}></div>
                    <div className="relative w-full max-w-sm bg-[#16213E] border border-white/10 rounded-2xl shadow-2xl z-10 text-center p-6">
                        <form onSubmit={handleDeleteSubmit}>
                            <div className="w-14 h-14 bg-red-500/10 rounded-full flex items-center justify-center mx-auto mb-4">
                                <span className="material-symbols-outlined text-red-400 text-3xl">delete_forever</span>
                            </div>
                            <h3 className="font-headline font-bold text-white text-lg mb-2">Delete Branch?</h3>
                            <p className="text-slate-400 text-sm mb-6">Are you sure you want to delete <strong className="text-white">{deleteBranch.name}</strong>?</p>
                            <div className="flex gap-3">
                                <button type="button" onClick={() => setDeleteBranch(null)} className="flex-1 py-2.5 text-sm font-semibold text-slate-400 hover:text-white rounded-lg border border-white/10">Cancel</button>
                                <button type="submit" className="flex-1 py-2.5 bg-red-500 text-white text-sm font-bold rounded-lg hover:bg-red-600">Delete</button>
                            </div>
                        </form>
                    </div>
                </div>
            )}
        </AdminLayout>
    );
}
