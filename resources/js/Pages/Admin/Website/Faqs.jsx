import React, { useState } from 'react';
import { Head, usePage } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import CrudTable from '@/Components/Admin/CrudTable';
import CrudModal from '@/Components/Admin/CrudModal';
import { useAdminCrud } from '@/hooks/useAdminCrud';
import { Plus, CheckCircle2 } from 'lucide-react';

const CATEGORIES = ['general', 'admission', 'fee', 'course', 'placement'];
const CATEGORY_COLORS = { general: 'text-slate-400', admission: 'text-blue-400', fee: 'text-amber-400', course: 'text-indigo-400', placement: 'text-emerald-400' };
const EMPTY_FORM = { question: '', answer: '', category: 'general', sort_order: 0, is_active: true };

export default function Faqs({ faqs = [], categories = [] }) {
    const { props: { flash } } = usePage();
    const [form, setForm] = useState(EMPTY_FORM);
    const [filterCat, setFilterCat] = useState('all');

    const { modalOpen, editItem, isLoading, openAdd, openEdit, closeModal, handleStore, handleUpdate, handleDelete, handleToggle } =
        useAdminCrud({ endpoint: '/admin/website/faqs', initialData: faqs });

    const onOpenEdit = (item) => { setForm({ ...EMPTY_FORM, ...item }); openEdit(item); };
    const onOpenAdd  = () => { setForm(EMPTY_FORM); openAdd(); };
    const onSubmit   = (e) => { e.preventDefault(); editItem ? handleUpdate(editItem.id, form) : handleStore(form); };

    const filtered = filterCat === 'all' ? faqs : faqs.filter(f => f.category === filterCat);

    const columns = [
        { key: 'sort_order', label: '#', render: (item) => <span className="text-slate-500 text-xs">#{item.sort_order}</span> },
        { key: 'question', label: 'Question', render: (item) => <span className="font-medium text-white text-sm line-clamp-2">{item.question}</span> },
        { key: 'category', label: 'Category', render: (item) => <span className={`text-xs font-semibold uppercase tracking-wider ${CATEGORY_COLORS[item.category]}`}>{item.category}</span> },
        { key: 'is_active', label: 'Status', render: (item) => item.is_active ? <span className="text-xs text-emerald-400">Active</span> : <span className="text-xs text-slate-500">Inactive</span> },
    ];

    return (
        <AdminLayout activePage="website" pageTitle="FAQs">
            <Head title="FAQs — Website Management" />
            {flash?.success && <div className="mb-4 px-4 py-3 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-sm flex items-center gap-2"><CheckCircle2 className="w-4 h-4" />{flash.success}</div>}

            <div className="flex items-center justify-between mb-6">
                <div>
                    <h1 className="text-2xl font-bold text-white">FAQs</h1>
                    <p className="text-slate-400 text-sm mt-1">Frequently asked questions shown on the homepage and admissions page.</p>
                </div>
                <button onClick={onOpenAdd} className="flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold rounded-xl transition-colors">
                    <Plus className="w-4 h-4" /> Add FAQ
                </button>
            </div>

            {/* Category filter pills */}
            <div className="flex flex-wrap gap-2 mb-4">
                {['all', ...CATEGORIES].map(cat => (
                    <button key={cat} onClick={() => setFilterCat(cat)}
                        className={`px-3 py-1.5 rounded-lg text-xs font-semibold capitalize transition-colors border ${filterCat === cat ? 'bg-indigo-600 border-indigo-500 text-white' : 'border-white/10 text-slate-400 hover:text-white hover:bg-white/5'}`}
                    >{cat}</button>
                ))}
            </div>

            <CrudTable columns={columns} data={filtered} onEdit={onOpenEdit} onDelete={handleDelete} onToggle={handleToggle} emptyMessage="No FAQs in this category." />

            <CrudModal isOpen={modalOpen} onClose={closeModal} title={editItem ? 'Edit FAQ' : 'Add FAQ'} onSubmit={onSubmit} isLoading={isLoading}>
                <F label="Question *">
                    <input type="text" value={form.question} onChange={e => setForm(p=>({...p,question:e.target.value}))} className="form-input" required placeholder="What is the duration of your courses?" />
                </F>
                <F label="Answer *">
                    <textarea value={form.answer} onChange={e => setForm(p=>({...p,answer:e.target.value}))} className="form-input" rows={5} required placeholder="Detailed answer..." />
                </F>
                <div className="grid grid-cols-2 gap-4">
                    <F label="Category *">
                        <select value={form.category} onChange={e => setForm(p=>({...p,category:e.target.value}))} className="form-input" required>
                            {CATEGORIES.map(cat => <option key={cat} value={cat}>{cat.charAt(0).toUpperCase()+cat.slice(1)}</option>)}
                        </select>
                    </F>
                    <F label="Sort Order">
                        <input type="number" value={form.sort_order} onChange={e => setForm(p=>({...p,sort_order:+e.target.value}))} className="form-input" min="0" />
                    </F>
                </div>
                <label className="flex items-center gap-2 text-sm text-slate-300 cursor-pointer pt-2">
                    <input type="checkbox" checked={form.is_active} onChange={e => setForm(p=>({...p,is_active:e.target.checked}))} className="rounded" /> Active (visible on website)
                </label>
            </CrudModal>
        </AdminLayout>
    );
}
function F({ label, children }) { return <div><label className="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">{label}</label>{children}</div>; }
