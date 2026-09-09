import React, { useState } from 'react';
import { Head, usePage } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import CrudTable from '@/Components/Admin/CrudTable';
import CrudModal from '@/Components/Admin/CrudModal';
import { useAdminCrud } from '@/hooks/useAdminCrud';
import { Plus, Image, Layers, CheckCircle2, XCircle } from 'lucide-react';

const EMPTY_FORM = {
    title: '', headline: '', highlight_text: '', subtitle: '',
    tag_text: '', badge_text: '', bg_image_url: '', accent_color: '#DE2027',
    tech_badges: '', next_batch_date: '', rating_text: '', course_id: '',
    is_active: true, sort_order: 0,
    stats: [{ label: '', value: '' }, { label: '', value: '' }, { label: '', value: '' }],
};

export default function HeroSlides({ slides = [], courses = [] }) {
    const { props: { flash } } = usePage();
    const [form, setForm] = useState(EMPTY_FORM);

    const { modalOpen, editItem, isLoading, openAdd, openEdit, closeModal, handleStore, handleUpdate, handleDelete, handleToggle } =
        useAdminCrud({ endpoint: '/admin/website/hero-slides', initialData: slides });

    const onOpenEdit = (item) => {
        setForm({
            ...item,
            tech_badges: Array.isArray(item.tech_badges) ? item.tech_badges.join(', ') : '',
            stats: item.stats?.length ? item.stats : EMPTY_FORM.stats,
        });
        openEdit(item);
    };

    const onOpenAdd = () => { setForm(EMPTY_FORM); openAdd(); };

    const onSubmit = (e) => {
        e.preventDefault();
        const payload = {
            ...form,
            stats: form.stats.filter(s => s.label && s.value),
        };
        if (editItem) {
            handleUpdate(editItem.id, payload);
        } else {
            handleStore(payload);
        }
    };

    const columns = [
        {
            key: 'bg_image_url', label: 'Preview',
            render: (item) => item.bg_image_url
                ? <img src={item.bg_image_url} alt="" className="w-16 h-10 rounded object-cover opacity-80" />
                : <div className="w-16 h-10 rounded bg-white/5 flex items-center justify-center"><Image className="w-4 h-4 text-slate-500" /></div>
        },
        { key: 'title', label: 'Title', render: (item) => <span className="font-medium text-white line-clamp-1">{item.title}</span> },
        { key: 'tag_text', label: 'Tag', render: (item) => <span className="text-xs text-slate-400 line-clamp-1">{item.tag_text || '—'}</span> },
        { key: 'next_batch_date', label: 'Next Batch', render: (item) => <span className="text-xs text-cyan-400">{item.next_batch_date || '—'}</span> },
        { key: 'sort_order', label: 'Order', render: (item) => <span className="text-xs text-slate-500">#{item.sort_order}</span> },
        {
            key: 'is_active', label: 'Status',
            render: (item) => item.is_active
                ? <span className="inline-flex items-center gap-1 text-xs text-emerald-400"><CheckCircle2 className="w-3 h-3" />Active</span>
                : <span className="inline-flex items-center gap-1 text-xs text-slate-500"><XCircle className="w-3 h-3" />Inactive</span>
        },
    ];

    return (
        <AdminLayout activePage="website" pageTitle="Hero Slides">
            <Head title="Hero Slides — Website Management" />

            {/* Flash */}
            {flash?.success && (
                <div className="mb-4 px-4 py-3 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-sm flex items-center gap-2">
                    <CheckCircle2 className="w-4 h-4" /> {flash.success}
                </div>
            )}

            {/* Header */}
            <div className="flex items-center justify-between mb-6">
                <div>
                    <h1 className="text-2xl font-bold text-white">Hero Slides</h1>
                    <p className="text-slate-400 text-sm mt-1">Manage the rotating slides on the public homepage hero section.</p>
                </div>
                <button onClick={onOpenAdd} className="flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold rounded-xl transition-colors">
                    <Plus className="w-4 h-4" /> Add Slide
                </button>
            </div>

            {/* Stats Bar */}
            <div className="grid grid-cols-3 gap-4 mb-6">
                {[
                    { label: 'Total Slides', value: slides.length, icon: Layers },
                    { label: 'Active', value: slides.filter(s => s.is_active).length, icon: CheckCircle2 },
                    { label: 'Inactive', value: slides.filter(s => !s.is_active).length, icon: XCircle },
                ].map(({ label, value, icon: Icon }) => (
                    <div key={label} className="glass-card rounded-xl p-4 flex items-center gap-3">
                        <Icon className="w-8 h-8 text-indigo-400 opacity-60" />
                        <div>
                            <p className="text-2xl font-bold text-white">{value}</p>
                            <p className="text-xs text-slate-400">{label}</p>
                        </div>
                    </div>
                ))}
            </div>

            {/* Table */}
            <CrudTable
                columns={columns}
                data={slides}
                onEdit={onOpenEdit}
                onDelete={handleDelete}
                onToggle={handleToggle}
                emptyMessage="No hero slides yet. Click 'Add Slide' to create the first one."
            />

            {/* Modal */}
            <CrudModal
                isOpen={modalOpen}
                onClose={closeModal}
                title={editItem ? 'Edit Hero Slide' : 'Add Hero Slide'}
                onSubmit={onSubmit}
                isLoading={isLoading}
                size="xl"
            >
                <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <Field label="Title *" required>
                        <input type="text" value={form.title} onChange={e => setForm(p => ({ ...p, title: e.target.value }))} className="form-input" placeholder="Master Full-Stack & GenAI..." required />
                    </Field>
                    <Field label="Headline *" required>
                        <input type="text" value={form.headline} onChange={e => setForm(p => ({ ...p, headline: e.target.value }))} className="form-input" required />
                    </Field>
                    <Field label="Highlight Text (colored)">
                        <input type="text" value={form.highlight_text} onChange={e => setForm(p => ({ ...p, highlight_text: e.target.value }))} className="form-input" placeholder="GenAI Architecture" />
                    </Field>
                    <Field label="Tag Text">
                        <input type="text" value={form.tag_text} onChange={e => setForm(p => ({ ...p, tag_text: e.target.value }))} className="form-input" placeholder="🚀 Flagship Bootcamp 2026" />
                    </Field>
                    <Field label="Badge Text">
                        <input type="text" value={form.badge_text} onChange={e => setForm(p => ({ ...p, badge_text: e.target.value }))} className="form-input" placeholder="98.4% Placement Track Record" />
                    </Field>
                    <Field label="Accent Color">
                        <div className="flex items-center gap-2">
                            <input type="color" value={form.accent_color} onChange={e => setForm(p => ({ ...p, accent_color: e.target.value }))} className="w-10 h-10 rounded cursor-pointer bg-transparent border-0" />
                            <input type="text" value={form.accent_color} onChange={e => setForm(p => ({ ...p, accent_color: e.target.value }))} className="form-input flex-1" />
                        </div>
                    </Field>
                    <Field label="Background Image URL">
                        <input type="url" value={form.bg_image_url} onChange={e => setForm(p => ({ ...p, bg_image_url: e.target.value }))} className="form-input" placeholder="https://..." />
                    </Field>
                    <Field label="Next Batch Date">
                        <input type="text" value={form.next_batch_date} onChange={e => setForm(p => ({ ...p, next_batch_date: e.target.value }))} className="form-input" placeholder="Sep 1, 2026" />
                    </Field>
                    <Field label="Rating Text">
                        <input type="text" value={form.rating_text} onChange={e => setForm(p => ({ ...p, rating_text: e.target.value }))} className="form-input" placeholder="4.95/5 (420+ Reviews)" />
                    </Field>
                    <Field label="Sort Order">
                        <input type="number" value={form.sort_order} onChange={e => setForm(p => ({ ...p, sort_order: +e.target.value }))} className="form-input" min="0" />
                    </Field>
                </div>
                <Field label="Subtitle" className="mt-0">
                    <textarea value={form.subtitle} onChange={e => setForm(p => ({ ...p, subtitle: e.target.value }))} className="form-input" rows={3} placeholder="Detailed description for the slide..." />
                </Field>
                <Field label="Tech Badges (comma-separated)">
                    <input type="text" value={form.tech_badges} onChange={e => setForm(p => ({ ...p, tech_badges: e.target.value }))} className="form-input" placeholder="React 19, Node.js, Docker, AWS" />
                </Field>

                {/* Stats */}
                <div>
                    <label className="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Stats (up to 3)</label>
                    {form.stats.map((stat, idx) => (
                        <div key={idx} className="flex gap-2 mb-2">
                            <input type="text" value={stat.label} onChange={e => { const s = [...form.stats]; s[idx] = { ...s[idx], label: e.target.value }; setForm(p => ({ ...p, stats: s })); }} className="form-input flex-1" placeholder="Highest Package" />
                            <input type="text" value={stat.value} onChange={e => { const s = [...form.stats]; s[idx] = { ...s[idx], value: e.target.value }; setForm(p => ({ ...p, stats: s })); }} className="form-input w-32" placeholder="32.5 LPA" />
                        </div>
                    ))}
                </div>

                <div className="flex items-center gap-2 pt-2">
                    <input type="checkbox" id="slide-active" checked={form.is_active} onChange={e => setForm(p => ({ ...p, is_active: e.target.checked }))} className="rounded" />
                    <label htmlFor="slide-active" className="text-sm text-slate-300">Active (visible on homepage)</label>
                </div>
            </CrudModal>
        </AdminLayout>
    );
}

function Field({ label, children, required, className = '' }) {
    return (
        <div className={className}>
            <label className="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">
                {label}{required && <span className="text-red-400 ml-1">*</span>}
            </label>
            {children}
        </div>
    );
}
