import React, { useState } from 'react';
import { Link, useForm, router } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Courses({ courses = [], stats = {}, branches = [] }) {
    const [isCreateOpen, setIsCreateOpen] = useState(false);
    const [editCourse, setEditCourse] = useState(null);
    const [deleteCourse, setDeleteCourse] = useState(null);

    const createForm = useForm({
        name: '',
        code: '',
        description: '',
        duration_weeks: '',
        total_fee: '',
        branch_id: '',
    });

    const editForm = useForm({
        name: '',
        code: '',
        description: '',
        duration_weeks: '',
        total_fee: '',
    });

    const handleCreateSubmit = (e) => {
        e.preventDefault();
        createForm.post('/admin/courses', {
            onSuccess: () => {
                setIsCreateOpen(false);
                createForm.reset();
            },
        });
    };

    const openEdit = (c) => {
        setEditCourse(c);
        editForm.setData({
            name: c.name || '',
            code: c.code || '',
            description: c.description || '',
            duration_weeks: c.duration_weeks || '',
            total_fee: c.total_fee || '',
        });
    };

    const handleEditSubmit = (e) => {
        e.preventDefault();
        if (!editCourse) return;
        editForm.put(`/admin/courses/${editCourse.id}`, {
            onSuccess: () => {
                setEditCourse(null);
            },
        });
    };

    const handleDeleteSubmit = (e) => {
        e.preventDefault();
        if (!deleteCourse) return;
        router.delete(`/admin/courses/${deleteCourse.id}`, {
            onSuccess: () => {
                setDeleteCourse(null);
            },
        });
    };

    return (
        <AdminLayout activePage="courses" pageTitle="Manage Courses">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Course Management</h2>
                    <p className="text-slate-400 text-sm mt-1">Create and manage all institute courses</p>
                </div>
                <button
                    onClick={() => setIsCreateOpen(true)}
                    className="flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all"
                >
                    <span className="material-symbols-outlined text-[16px]">add</span>Create Course
                </button>
            </div>

            {/* Stats */}
            <div className="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                <div className="glass-card rounded-xl p-5 flex items-center gap-4">
                    <div className="p-2.5 bg-indigo-500/10 rounded-xl"><span className="material-symbols-outlined text-indigo-400 text-[22px]">layers</span></div>
                    <div><p className="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Courses</p><h3 className="font-headline text-2xl font-bold text-white">{stats.total_courses || 0}</h3></div>
                </div>
                <div className="glass-card rounded-xl p-5 flex items-center gap-4">
                    <div className="p-2.5 bg-emerald-500/10 rounded-xl"><span className="material-symbols-outlined text-emerald-400 text-[22px]">check_circle</span></div>
                    <div><p className="text-[11px] font-bold uppercase tracking-wider text-slate-400">Active Batches</p><h3 className="font-headline text-2xl font-bold text-white">{stats.active_batches || 0}</h3></div>
                </div>
                <div className="glass-card rounded-xl p-5 flex items-center gap-4">
                    <div className="p-2.5 bg-cyan-500/10 rounded-xl"><span className="material-symbols-outlined text-cyan-400 text-[22px]">group_work</span></div>
                    <div><p className="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Batches</p><h3 className="font-headline text-2xl font-bold text-white">{stats.total_batches || 0}</h3></div>
                </div>
                <div className="glass-card rounded-xl p-5 flex items-center gap-4">
                    <div className="p-2.5 bg-amber-500/10 rounded-xl"><span className="material-symbols-outlined text-amber-400 text-[22px]">schedule</span></div>
                    <div><p className="text-[11px] font-bold uppercase tracking-wider text-slate-400">Modules</p><h3 className="font-headline text-2xl font-bold text-white">Active</h3></div>
                </div>
            </div>

            {/* Course Cards Grid */}
            <div className="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                {courses.map((c) => (
                    <div key={c.id} className="glass-card rounded-xl overflow-hidden hover:border-indigo-500/30 transition-all group">
                        <div className="h-2 bg-gradient-to-r from-indigo-600 to-indigo-400"></div>
                        <div className="p-5">
                            <div className="flex items-start justify-between mb-3">
                                <div className="flex items-center gap-3">
                                    <div className="w-10 h-10 bg-indigo-500/10 rounded-xl flex items-center justify-center shrink-0">
                                        <span className="material-symbols-outlined text-indigo-400 text-[20px]">layers</span>
                                    </div>
                                    <div>
                                        <Link href={`/admin/courses/${c.id}`}>
                                            <h4 className="font-headline font-bold text-white text-sm hover:text-indigo-400 transition-colors cursor-pointer">{c.name}</h4>
                                        </Link>
                                        <span className="text-[10px] text-slate-400 font-mono">{c.code} • {c.duration_weeks ? `${c.duration_weeks} wks` : 'Flexible'}</span>
                                    </div>
                                </div>
                                <div className="flex gap-1">
                                    <button onClick={() => openEdit(c)} className="p-1 text-slate-500 hover:text-white hover:bg-white/5 rounded transition-all"><span className="material-symbols-outlined text-[14px]">edit</span></button>
                                    <button onClick={() => setDeleteCourse(c)} className="p-1 text-slate-500 hover:text-red-400 hover:bg-red-500/10 rounded transition-all"><span className="material-symbols-outlined text-[14px]">delete</span></button>
                                </div>
                            </div>
                            <p className="text-xs text-slate-400 mb-4 leading-relaxed line-clamp-2">{c.description || 'No detailed description provided.'}</p>
                            <div className="grid grid-cols-3 gap-2 mb-4">
                                <div className="bg-[#1A1A2E] rounded-lg p-2 text-center">
                                    <span className="material-symbols-outlined text-slate-500 text-[14px] block mb-1">group</span>
                                    <p className="text-xs font-bold text-white">{c.student_profiles_count || 0}</p>
                                    <p className="text-[9px] text-slate-500">Students</p>
                                </div>
                                <div className="bg-[#1A1A2E] rounded-lg p-2 text-center">
                                    <span className="material-symbols-outlined text-slate-500 text-[14px] block mb-1">group_work</span>
                                    <p className="text-xs font-bold text-white">{c.batches_count || 0}</p>
                                    <p className="text-[9px] text-slate-500">Batches</p>
                                </div>
                                <div className="bg-[#1A1A2E] rounded-lg p-2 text-center">
                                    <span className="material-symbols-outlined text-slate-500 text-[14px] block mb-1">payments</span>
                                    <p className="text-xs font-bold text-white">₹{Number(c.total_fee || 0).toLocaleString()}</p>
                                    <p className="text-[9px] text-slate-500">Fee</p>
                                </div>
                            </div>
                            <div className="flex items-center justify-between">
                                <span className={`px-2 py-0.5 ${c.is_active ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20' : 'bg-slate-500/10 text-slate-400 border-slate-500/20'} text-xs font-bold rounded-full border`}>
                                    {c.is_active ? 'Active' : 'Inactive'}
                                </span>
                            </div>
                        </div>
                    </div>
                ))}
                {courses.length === 0 && (
                    <div className="col-span-full glass-card p-8 text-center text-slate-500 text-sm">
                        No courses defined yet. Click "Create Course" to add one.
                    </div>
                )}
            </div>

            {/* CREATE COURSE MODAL */}
            {isCreateOpen && (
                <div className="fixed inset-0 z-[60] flex items-center justify-center p-4">
                    <div className="modal-backdrop absolute inset-0 bg-black/60" onClick={() => setIsCreateOpen(false)}></div>
                    <div className="relative w-full max-w-xl bg-[#16213E] border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
                        <form onSubmit={handleCreateSubmit}>
                            <div className="flex items-center justify-between px-6 py-4 border-b border-white/10">
                                <div className="flex items-center gap-3">
                                    <div className="w-9 h-9 bg-indigo-500/10 rounded-lg flex items-center justify-center">
                                        <span className="material-symbols-outlined text-indigo-400 text-[20px]">layers</span>
                                    </div>
                                    <div>
                                        <h3 className="font-headline font-bold text-white text-base">Create New Course</h3>
                                        <p className="text-xs text-slate-500">Define course details and pricing</p>
                                    </div>
                                </div>
                                <button type="button" onClick={() => setIsCreateOpen(false)} className="text-slate-400 hover:text-white p-1.5 rounded-lg"><span className="material-symbols-outlined">close</span></button>
                            </div>
                            <div className="px-6 py-5 space-y-4">
                                <div className="grid grid-cols-2 gap-4">
                                    <div>
                                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Course Name *</label>
                                        <input
                                            type="text"
                                            required
                                            value={createForm.data.name}
                                            onChange={(e) => createForm.setData('name', e.target.value)}
                                            placeholder="e.g. Full Stack Development"
                                            className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-indigo-500/50"
                                        />
                                    </div>
                                    <div>
                                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Course Code *</label>
                                        <input
                                            type="text"
                                            required
                                            value={createForm.data.code}
                                            onChange={(e) => createForm.setData('code', e.target.value)}
                                            placeholder="e.g. FSD-101"
                                            className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-indigo-500/50"
                                        />
                                    </div>
                                </div>
                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Description</label>
                                    <textarea
                                        rows="2"
                                        value={createForm.data.description}
                                        onChange={(e) => createForm.setData('description', e.target.value)}
                                        placeholder="Course overview and objectives..."
                                        className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-indigo-500/50 resize-none"
                                    ></textarea>
                                </div>
                                <div className="grid grid-cols-3 gap-4">
                                    <div>
                                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Duration (Weeks)</label>
                                        <input
                                            type="number"
                                            value={createForm.data.duration_weeks}
                                            onChange={(e) => createForm.setData('duration_weeks', e.target.value)}
                                            placeholder="24"
                                            className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-indigo-500/50"
                                        />
                                    </div>
                                    <div>
                                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Total Fee (₹)</label>
                                        <input
                                            type="number"
                                            value={createForm.data.total_fee}
                                            onChange={(e) => createForm.setData('total_fee', e.target.value)}
                                            placeholder="35000"
                                            className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-indigo-500/50"
                                        />
                                    </div>
                                    <div>
                                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Branch</label>
                                        <select
                                            value={createForm.data.branch_id}
                                            onChange={(e) => createForm.setData('branch_id', e.target.value)}
                                            className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-indigo-500/50"
                                        >
                                            <option value="">All Branches</option>
                                            {branches.map((b) => (
                                                <option key={b.id} value={b.id}>{b.name}</option>
                                            ))}
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div className="flex justify-between px-6 py-4 border-t border-white/10">
                                <button type="button" onClick={() => setIsCreateOpen(false)} className="px-4 py-2 text-sm font-semibold text-slate-400 hover:text-white rounded-lg">Cancel</button>
                                <button type="submit" disabled={createForm.processing} className="px-5 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20">Create Course</button>
                            </div>
                        </form>
                    </div>
                </div>
            )}

            {/* EDIT COURSE MODAL */}
            {editCourse && (
                <div className="fixed inset-0 z-[60] flex items-center justify-center p-4">
                    <div className="modal-backdrop absolute inset-0 bg-black/60" onClick={() => setEditCourse(null)}></div>
                    <div className="relative w-full max-w-lg bg-[#16213E] border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
                        <form onSubmit={handleEditSubmit}>
                            <div className="flex items-center justify-between px-6 py-4 border-b border-white/10">
                                <h3 className="font-headline font-bold text-white text-base">Edit Course</h3>
                                <button type="button" onClick={() => setEditCourse(null)} className="text-slate-400 hover:text-white p-1.5 rounded-lg"><span className="material-symbols-outlined">close</span></button>
                            </div>
                            <div className="px-6 py-5 space-y-4">
                                <div className="grid grid-cols-2 gap-4">
                                    <div>
                                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Course Name *</label>
                                        <input
                                            type="text"
                                            required
                                            value={editForm.data.name}
                                            onChange={(e) => editForm.setData('name', e.target.value)}
                                            className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white"
                                        />
                                    </div>
                                    <div>
                                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Course Code *</label>
                                        <input
                                            type="text"
                                            required
                                            value={editForm.data.code}
                                            onChange={(e) => editForm.setData('code', e.target.value)}
                                            className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white"
                                        />
                                    </div>
                                </div>
                                <div className="grid grid-cols-2 gap-4">
                                    <div>
                                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Duration (Weeks)</label>
                                        <input
                                            type="number"
                                            value={editForm.data.duration_weeks}
                                            onChange={(e) => editForm.setData('duration_weeks', e.target.value)}
                                            className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white"
                                        />
                                    </div>
                                    <div>
                                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Total Fee (₹)</label>
                                        <input
                                            type="number"
                                            value={editForm.data.total_fee}
                                            onChange={(e) => editForm.setData('total_fee', e.target.value)}
                                            className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white"
                                        />
                                    </div>
                                </div>
                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Description</label>
                                    <textarea
                                        rows="3"
                                        value={editForm.data.description}
                                        onChange={(e) => editForm.setData('description', e.target.value)}
                                        className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white resize-none"
                                    ></textarea>
                                </div>
                            </div>
                            <div className="flex justify-between px-6 py-4 border-t border-white/10">
                                <button type="button" onClick={() => setEditCourse(null)} className="px-4 py-2 text-sm font-semibold text-slate-400 hover:text-white rounded-lg">Cancel</button>
                                <button type="submit" disabled={editForm.processing} className="px-5 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Save Changes</button>
                            </div>
                        </form>
                    </div>
                </div>
            )}

            {/* DELETE CONFIRM */}
            {deleteCourse && (
                <div className="fixed inset-0 z-[60] flex items-center justify-center p-4">
                    <div className="modal-backdrop absolute inset-0 bg-black/60" onClick={() => setDeleteCourse(null)}></div>
                    <div className="relative w-full max-w-sm bg-[#16213E] border border-white/10 rounded-2xl shadow-2xl z-10 text-center p-6">
                        <form onSubmit={handleDeleteSubmit}>
                            <div className="w-14 h-14 bg-red-500/10 rounded-full flex items-center justify-center mx-auto mb-4"><span class="material-symbols-outlined text-red-400 text-3xl">delete_forever</span></div>
                            <h3 className="font-headline font-bold text-white text-lg mb-2">Delete Course?</h3>
                            <p className="text-slate-400 text-sm mb-6">Are you sure you want to delete <strong className="text-white">{deleteCourse.name}</strong>?</p>
                            <div className="flex gap-3">
                                <button type="button" onClick={() => setDeleteCourse(null)} className="flex-1 py-2.5 text-sm font-semibold text-slate-400 hover:text-white border border-white/10 rounded-lg">Cancel</button>
                                <button type="submit" className="flex-1 py-2.5 bg-red-500 text-white text-sm font-bold rounded-lg hover:bg-red-600">Delete</button>
                            </div>
                        </form>
                    </div>
                </div>
            )}
        </AdminLayout>
    );
}
