import React, { useState } from 'react';
import { Head, usePage } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import CrudTable from '@/Components/Admin/CrudTable';
import CrudModal from '@/Components/Admin/CrudModal';
import { useAdminCrud } from '@/hooks/useAdminCrud';
import { Plus, CheckCircle2, Image as ImageIcon } from 'lucide-react';

const CATEGORIES = ['campus', 'events', 'labs', 'placement', 'graduation'];
const EMPTY_FORM = { image_url: '', caption: '', category: 'campus', sort_order: 0, is_active: true };

export default function Gallery({ images = [], categories = [] }) {
    const { props: { flash } } = usePage();
    const [form, setForm] = useState(EMPTY_FORM);
    const [filterCat, setFilterCat] = useState('all');

    const { modalOpen, editItem, isLoading, openAdd, openEdit, closeModal, handleStore, handleUpdate, handleDelete, handleToggle } =
        useAdminCrud({ endpoint: '/admin/website/gallery', initialData: images });

    const onOpenEdit = (item) => { setForm({ ...EMPTY_FORM, ...item }); openEdit(item); };
    const onOpenAdd = () => { setForm(EMPTY_FORM); openAdd(); };
    const onSubmit = (e) => { e.preventDefault(); editItem ? handleUpdate(editItem.id, form) : handleStore(form); };

    const filtered = filterCat === 'all' ? images : images.filter(i => i.category === filterCat);

    const columns = [
        {
            key: 'image_url', label: 'Preview',
            render: (item) => item.image_url
                ? <img src={item.image_url} alt={item.caption} className="w-20 h-12 rounded object-cover opacity-80" />
                : <div className="w-20 h-12 rounded bg-white/5 flex items-center justify-center"><ImageIcon className="w-4 h-4 text-slate-500" /></div>
        },
        { key: 'caption', label: 'Caption', render: (item) => <span className="text-sm text-slate-300 line-clamp-2">{item.caption || '—'}</span> },
        { key: 'category', label: 'Category', render: (item) => <span className="text-xs font-semibold capitalize text-indigo-400">{item.category}</span> },
        { key: 'sort_order', label: 'Order', render: (item) => <span className="text-xs text-slate-500">#{item.sort_order}</span> },
        { key: 'is_active', label: 'Status', render: (item) => item.is_active ? <span className="text-xs text-emerald-400">Active</span> : <span className="text-xs text-slate-500">Inactive</span> },
    ];

    return (
        <AdminLayout activePage="website" pageTitle="Gallery">
            <Head title="Gallery — Website Management" />
            {flash?.success && <div className="mb-4 px-4 py-3 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-sm flex items-center gap-2"><CheckCircle2 className="w-4 h-4" />{flash.success}</div>}

            <div className="flex items-center justify-between mb-6">
                <div>
                    <h1 className="text-2xl font-bold text-white">Campus Gallery</h1>
                    <p className="text-slate-400 text-sm mt-1">Photos shown in the campus gallery section on the homepage.</p>
                </div>
                <button onClick={onOpenAdd} className="flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold rounded-xl transition-colors">
                    <Plus className="w-4 h-4" /> Add Image
                </button>
            </div>

            {/* Category filter */}
            <div className="flex flex-wrap gap-2 mb-4">
                {['all', ...CATEGORIES].map(cat => (
                    <button key={cat} onClick={() => setFilterCat(cat)}
                        className={`px-3 py-1.5 rounded-lg text-xs font-semibold capitalize transition-colors border ${filterCat === cat ? 'bg-indigo-600 border-indigo-500 text-white' : 'border-white/10 text-slate-400 hover:text-white hover:bg-white/5'}`}
                    >{cat}</button>
                ))}
            </div>

            {/* Grid preview */}
            {filtered.length > 0 && (
                <div className="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3 mb-6">
                    {filtered.slice(0, 10).map(img => (
                        <div key={img.id} className={`relative rounded-xl overflow-hidden aspect-video group cursor-pointer ${!img.is_active ? 'opacity-40' : ''}`} onClick={() => onOpenEdit(img)}>
                            <img src={img.image_url} alt={img.caption} className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" />
                            <div className="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                <span className="text-white text-xs font-semibold">Edit</span>
                            </div>
                        </div>
                    ))}
                </div>
            )}

            <CrudTable columns={columns} data={filtered} onEdit={onOpenEdit} onDelete={handleDelete} onToggle={handleToggle} emptyMessage="No gallery images yet." />

            <CrudModal isOpen={modalOpen} onClose={closeModal} title={editItem ? 'Edit Gallery Image' : 'Add Gallery Image'} onSubmit={onSubmit} isLoading={isLoading}>
                <F label="Image URL *">
                    <input type="url" value={form.image_url} onChange={e => setForm(p => ({ ...p, image_url: e.target.value }))} className="form-input" required placeholder="https://..." />
                </F>
                {form.image_url && <img src={form.image_url} alt="Preview" className="w-full h-40 object-cover rounded-xl opacity-80" onError={e => e.target.style.display = 'none'} />}
                <F label="Caption">
                    <input type="text" value={form.caption} onChange={e => setForm(p => ({ ...p, caption: e.target.value }))} className="form-input" placeholder="Main Lecture Hall — State-of-the-art learning environment" />
                </F>
                <div className="grid grid-cols-2 gap-4">
                    <F label="Category *">
                        <select value={form.category} onChange={e => setForm(p => ({ ...p, category: e.target.value }))} className="form-input" required>
                            {CATEGORIES.map(cat => <option key={cat} value={cat}>{cat.charAt(0).toUpperCase() + cat.slice(1)}</option>)}
                        </select>
                    </F>
                    <F label="Sort Order"><input type="number" value={form.sort_order} onChange={e => setForm(p => ({ ...p, sort_order: +e.target.value }))} className="form-input" min="0" /></F>
                </div>
                <label className="flex items-center gap-2 text-sm text-slate-300 cursor-pointer pt-2">
                    <input type="checkbox" checked={form.is_active} onChange={e => setForm(p => ({ ...p, is_active: e.target.checked }))} className="rounded" /> Active (visible on website)
                </label>
            </CrudModal>
        </AdminLayout>
    );
}
function F({ label, children }) { return <div><label className="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">{label}</label>{children}</div>; }
