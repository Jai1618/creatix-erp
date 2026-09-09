import React, { useState } from 'react';
import { Head, usePage } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import CrudTable from '@/Components/Admin/CrudTable';
import CrudModal from '@/Components/Admin/CrudModal';
import { useAdminCrud } from '@/hooks/useAdminCrud';
import { Plus, Star, CheckCircle2, XCircle } from 'lucide-react';

const EMPTY_FORM = { name: '', role: '', company: '', avatar_url: '', content: '', rating: 5.0, batch_year: '', course_id: '', is_featured: false, is_active: true, sort_order: 0 };

export default function Testimonials({ testimonials = [], courses = [] }) {
    const { props: { flash } } = usePage();
    const [form, setForm] = useState(EMPTY_FORM);

    const { modalOpen, editItem, isLoading, openAdd, openEdit, closeModal, handleStore, handleUpdate, handleDelete, handleToggle } =
        useAdminCrud({ endpoint: '/admin/website/testimonials', initialData: testimonials });

    const onOpenEdit  = (item) => { setForm({ ...EMPTY_FORM, ...item }); openEdit(item); };
    const onOpenAdd   = () => { setForm(EMPTY_FORM); openAdd(); };
    const onSubmit    = (e) => { e.preventDefault(); editItem ? handleUpdate(editItem.id, form) : handleStore(form); };

    const columns = [
        { key: 'avatar_url', label: '', render: (item) => item.avatar_url ? <img src={item.avatar_url} alt="" className="w-9 h-9 rounded-full object-cover" /> : <div className="w-9 h-9 rounded-full bg-indigo-500/20 flex items-center justify-center text-indigo-400 font-bold text-sm">{item.name?.[0]}</div> },
        { key: 'name', label: 'Name', render: (item) => <div><p className="font-medium text-white text-sm">{item.name}</p><p className="text-xs text-slate-500">{item.role} {item.company ? `@ ${item.company}` : ''}</p></div> },
        { key: 'rating', label: 'Rating', render: (item) => <div className="flex items-center gap-1 text-amber-400"><Star className="w-3.5 h-3.5 fill-current" /><span className="text-sm">{item.rating}</span></div> },
        { key: 'batch_year', label: 'Year', render: (item) => <span className="text-xs text-slate-400">{item.batch_year || '—'}</span> },
        { key: 'is_featured', label: 'Featured', render: (item) => item.is_featured ? <span className="text-xs text-amber-400 font-semibold">⭐ Featured</span> : <span className="text-xs text-slate-600">No</span> },
        { key: 'is_active', label: 'Status', render: (item) => item.is_active ? <span className="text-xs text-emerald-400">Active</span> : <span className="text-xs text-slate-500">Inactive</span> },
    ];

    return (
        <AdminLayout activePage="website" pageTitle="Testimonials">
            <Head title="Testimonials — Website Management" />
            {flash?.success && <div className="mb-4 px-4 py-3 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-sm flex items-center gap-2"><CheckCircle2 className="w-4 h-4" />{flash.success}</div>}

            <div className="flex items-center justify-between mb-6">
                <div>
                    <h1 className="text-2xl font-bold text-white">Testimonials</h1>
                    <p className="text-slate-400 text-sm mt-1">Student & alumni reviews shown on the public homepage.</p>
                </div>
                <button onClick={onOpenAdd} className="flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold rounded-xl transition-colors">
                    <Plus className="w-4 h-4" /> Add Testimonial
                </button>
            </div>

            <CrudTable columns={columns} data={testimonials} onEdit={onOpenEdit} onDelete={handleDelete} onToggle={handleToggle} emptyMessage="No testimonials yet." />

            <CrudModal isOpen={modalOpen} onClose={closeModal} title={editItem ? 'Edit Testimonial' : 'Add Testimonial'} onSubmit={onSubmit} isLoading={isLoading}>
                <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <F label="Name *"><input type="text" value={form.name} onChange={e => setForm(p=>({...p,name:e.target.value}))} className="form-input" required /></F>
                    <F label="Role / Designation"><input type="text" value={form.role} onChange={e => setForm(p=>({...p,role:e.target.value}))} className="form-input" placeholder="Senior SDE at Google" /></F>
                    <F label="Company"><input type="text" value={form.company} onChange={e => setForm(p=>({...p,company:e.target.value}))} className="form-input" /></F>
                    <F label="Batch Year"><input type="number" value={form.batch_year} onChange={e => setForm(p=>({...p,batch_year:e.target.value}))} className="form-input" min="2000" max="2100" placeholder="2025" /></F>
                    <F label="Avatar Image URL"><input type="url" value={form.avatar_url} onChange={e => setForm(p=>({...p,avatar_url:e.target.value}))} className="form-input" placeholder="https://..." /></F>
                    <F label="Rating (1–5)"><input type="number" value={form.rating} onChange={e => setForm(p=>({...p,rating:+e.target.value}))} className="form-input" min="1" max="5" step="0.1" /></F>
                    <F label="Course">
                        <select value={form.course_id} onChange={e => setForm(p=>({...p,course_id:e.target.value}))} className="form-input">
                            <option value="">-- No Specific Course --</option>
                            {courses.map(c => <option key={c.id} value={c.id}>{c.name}</option>)}
                        </select>
                    </F>
                    <F label="Sort Order"><input type="number" value={form.sort_order} onChange={e => setForm(p=>({...p,sort_order:+e.target.value}))} className="form-input" min="0" /></F>
                </div>
                <F label="Testimonial Content *">
                    <textarea value={form.content} onChange={e => setForm(p=>({...p,content:e.target.value}))} className="form-input" rows={4} required placeholder="Write the testimonial content..." />
                </F>
                <div className="flex items-center gap-6 pt-2">
                    <label className="flex items-center gap-2 text-sm text-slate-300 cursor-pointer"><input type="checkbox" checked={form.is_featured} onChange={e => setForm(p=>({...p,is_featured:e.target.checked}))} className="rounded" /> Featured (highlighted)</label>
                    <label className="flex items-center gap-2 text-sm text-slate-300 cursor-pointer"><input type="checkbox" checked={form.is_active} onChange={e => setForm(p=>({...p,is_active:e.target.checked}))} className="rounded" /> Active (visible)</label>
                </div>
            </CrudModal>
        </AdminLayout>
    );
}
function F({ label, children }) { return <div><label className="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">{label}</label>{children}</div>; }
