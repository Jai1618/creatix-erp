import React, { useState } from 'react';
import { useForm, router } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Leads({ leads = { data: [] }, stats = {}, courses = [], branches = [], search = '', status = 'all', courseId = '' }) {
    const [isCreateOpen, setIsCreateOpen] = useState(false);
    const [editLead, setEditLead] = useState(null);
    const [followupLead, setFollowupLead] = useState(null);
    const [convertLead, setConvertLead] = useState(null);
    const [deleteLead, setDeleteLead] = useState(null);

    const [searchVal, setSearchVal] = useState(search);
    const [statusVal, setStatusVal] = useState(status);
    const [courseVal, setCourseVal] = useState(courseId);

    const leadList = leads?.data || (Array.isArray(leads) ? leads : []);

    const createForm = useForm({
        name: '',
        phone: '',
        email: '',
        city: '',
        branch_id: branches[0]?.id || '',
        course_id: '',
        source: 'Walk-in',
        next_followup_date: '',
        notes: '',
    });

    const editForm = useForm({
        name: '',
        phone: '',
        status: 'new',
        next_followup_date: '',
        notes: '',
    });

    const followupForm = useForm({
        lead_id: '',
        type: 'call',
        outcome: 'callback',
        next_followup_date: '',
        notes: '',
    });

    const convertForm = useForm({
        branch_id: '',
        course_id: '',
        password: '',
    });

    const handleFilterSubmit = (e) => {
        e.preventDefault();
        router.get('/admin/crm/leads', { search: searchVal, status: statusVal, course_id: courseVal }, { preserveState: true });
    };

    const handleCreateSubmit = (e) => {
        e.preventDefault();
        createForm.post('/admin/crm/leads', {
            onSuccess: () => {
                setIsCreateOpen(false);
                createForm.reset();
            },
        });
    };

    const openEdit = (l) => {
        setEditLead(l);
        editForm.setData({
            name: l.name || '',
            phone: l.phone || '',
            status: l.status || 'new',
            next_followup_date: l.next_followup_date ? String(l.next_followup_date).substring(0, 10) : '',
            notes: l.notes || '',
        });
    };

    const handleEditSubmit = (e) => {
        e.preventDefault();
        if (!editLead) return;
        editForm.put(`/admin/crm/leads/${editLead.id}`, {
            onSuccess: () => {
                setEditLead(null);
            },
        });
    };

    const openFollowup = (l) => {
        setFollowupLead(l);
        followupForm.setData('lead_id', l.id);
    };

    const handleFollowupSubmit = (e) => {
        e.preventDefault();
        followupForm.post('/admin/crm/followup', {
            onSuccess: () => {
                setFollowupLead(null);
                followupForm.reset();
            },
        });
    };

    const openConvert = (l) => {
        setConvertLead(l);
        convertForm.setData({
            branch_id: l.branch_id || branches[0]?.id || '',
            course_id: l.course_id || '',
            password: '',
        });
    };

    const handleConvertSubmit = (e) => {
        e.preventDefault();
        if (!convertLead) return;
        convertForm.post(`/admin/crm/leads/${convertLead.id}/convert`, {
            onSuccess: () => {
                setConvertLead(null);
            },
        });
    };

    const handleDeleteSubmit = (e) => {
        e.preventDefault();
        if (!deleteLead) return;
        router.delete(`/admin/crm/leads/${deleteLead.id}`, {
            onSuccess: () => {
                setDeleteLead(null);
            },
        });
    };

    return (
        <AdminLayout activePage="leads" pageTitle="Lead Management">
            {/* Header */}
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Lead Management</h2>
                    <p className="text-slate-400 text-sm mt-1">Track &amp; convert prospective student inquiries</p>
                </div>
                <button
                    onClick={() => setIsCreateOpen(true)}
                    className="flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all"
                >
                    <span className="material-symbols-outlined text-[16px]">add</span>Add New Lead
                </button>
            </div>

            {/* Stats Row */}
            <div className="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                <div className="glass-card rounded-xl p-4">
                    <div className="flex items-center justify-between">
                        <div>
                            <p className="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Leads</p>
                            <h3 className="font-headline text-3xl font-bold text-white mt-1">{stats.total || 0}</h3>
                        </div>
                        <div className="p-2.5 bg-indigo-500/10 rounded-xl"><span className="material-symbols-outlined text-indigo-400 text-[20px]">hub</span></div>
                    </div>
                </div>
                <div className="glass-card rounded-xl p-4">
                    <div className="flex items-center justify-between">
                        <div>
                            <p className="text-[11px] font-bold uppercase tracking-wider text-slate-400">New Today</p>
                            <h3 className="font-headline text-3xl font-bold text-white mt-1">{stats.new_today || 0}</h3>
                        </div>
                        <div className="p-2.5 bg-cyan-500/10 rounded-xl"><span className="material-symbols-outlined text-cyan-400 text-[20px]">fiber_new</span></div>
                    </div>
                </div>
                <div className="glass-card rounded-xl p-4">
                    <div className="flex items-center justify-between">
                        <div>
                            <p className="text-[11px] font-bold uppercase tracking-wider text-slate-400">Follow-Up Due</p>
                            <h3 className="font-headline text-3xl font-bold text-white mt-1">{stats.followup_due || 0}</h3>
                        </div>
                        <div className="p-2.5 bg-amber-500/10 rounded-xl"><span className="material-symbols-outlined text-amber-400 text-[20px]">schedule</span></div>
                    </div>
                </div>
                <div className="glass-card rounded-xl p-4">
                    <div className="flex items-center justify-between">
                        <div>
                            <p className="text-[11px] font-bold uppercase tracking-wider text-slate-400">Converted</p>
                            <h3 className="font-headline text-3xl font-bold text-white mt-1">{stats.converted || 0}</h3>
                        </div>
                        <div className="p-2.5 bg-emerald-500/10 rounded-xl"><span className="material-symbols-outlined text-emerald-400 text-[20px]">check_circle</span></div>
                    </div>
                </div>
            </div>

            {/* Filter Bar */}
            <form onSubmit={handleFilterSubmit} className="glass-card rounded-xl p-4 mb-6 flex flex-wrap gap-3 items-center">
                <div className="relative flex-1 min-w-[200px]">
                    <span className="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[16px]">search</span>
                    <input
                        type="text"
                        value={searchVal}
                        onChange={(e) => setSearchVal(e.target.value)}
                        placeholder="Search leads by name, email, phone..."
                        className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg pl-9 pr-3 py-2 text-sm text-white placeholder-slate-500 focus:ring-1 focus:ring-indigo-500/50"
                    />
                </div>
                <select value={statusVal} onChange={(e) => setStatusVal(e.target.value)} className="bg-[#1A1A2E] border border-white/10 text-slate-300 text-sm rounded-lg px-3 py-2">
                    <option value="all">All Status</option>
                    {['new', 'contacted', 'interested', 'not_interested', 'converted', 'lost'].map((st) => (
                        <option key={st} value={st}>{st.charAt(0).toUpperCase() + st.slice(1).replace('_', ' ')}</option>
                    ))}
                </select>
                <select value={courseVal} onChange={(e) => setCourseVal(e.target.value)} className="bg-[#1A1A2E] border border-white/10 text-slate-300 text-sm rounded-lg px-3 py-2">
                    <option value="">All Courses</option>
                    {courses.map((c) => (
                        <option key={c.id} value={c.id}>{c.name}</option>
                    ))}
                </select>
                <button type="submit" className="flex items-center gap-2 px-4 py-2 bg-[#1A1A2E] border border-white/10 text-slate-300 text-sm font-semibold rounded-lg hover:bg-white/5 transition-all">
                    <span className="material-symbols-outlined text-[16px]">filter_list</span>Filter
                </button>
            </form>

            {/* Leads Table */}
            <div className="glass-card rounded-xl overflow-hidden">
                <table className="w-full text-left border-collapse">
                    <thead>
                        <tr className="bg-[#1A1A2E]/80 border-b border-white/5">
                            <th className="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">Lead</th>
                            <th className="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">Course</th>
                            <th className="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">Branch</th>
                            <th className="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">Source</th>
                            <th className="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">Status</th>
                            <th className="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">Follow-up</th>
                            <th className="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider text-slate-400 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-white/5">
                        {leadList.map((lead) => {
                            const sc = lead.status === 'new' ? 'indigo' : lead.status === 'contacted' ? 'cyan' : lead.status === 'interested' ? 'amber' : lead.status === 'converted' ? 'emerald' : 'red';
                            return (
                                <tr key={lead.id} className="hover:bg-white/3 transition-colors group">
                                    <td className="px-5 py-4">
                                        <div className="flex items-center gap-3">
                                            <div className="w-9 h-9 rounded-full bg-indigo-500/20 flex items-center justify-center text-sm font-bold text-indigo-400 shrink-0">
                                                {(lead.name || '').substring(0, 1).toUpperCase()}
                                            </div>
                                            <div>
                                                <p className="text-sm font-bold text-white group-hover:text-indigo-400 transition-colors">{lead.name}</p>
                                                <p className="text-xs text-slate-500">{lead.phone} {lead.email ? `• ${lead.email}` : ''}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td className="px-5 py-4 text-sm text-slate-300">{lead.course?.name || '—'}</td>
                                    <td className="px-5 py-4 text-sm text-slate-400">{lead.branch?.name || '—'}</td>
                                    <td className="px-5 py-4"><span className="px-2 py-1 bg-[#1A1A2E] text-xs text-slate-400 rounded-full font-medium">{lead.source || 'Walk-in'}</span></td>
                                    <td className="px-5 py-4">
                                        <span className={`px-2.5 py-1 text-xs font-bold rounded-full bg-${sc}-500/10 text-${sc}-400 border border-${sc}-500/20 capitalize`}>
                                            {(lead.status || '').replace('_', ' ')}
                                        </span>
                                    </td>
                                    <td className="px-5 py-4 text-sm text-slate-400">{lead.next_followup_date ? String(lead.next_followup_date).substring(0, 10) : '—'}</td>
                                    <td className="px-5 py-4 text-right">
                                        <div className="flex items-center justify-end gap-1">
                                            <button onClick={() => openEdit(lead)} className="p-1.5 text-slate-400 hover:text-white hover:bg-white/5 rounded-lg transition-all" title="Edit">
                                                <span className="material-symbols-outlined text-[16px]">edit</span>
                                            </button>
                                            <button onClick={() => openFollowup(lead)} className="p-1.5 text-slate-400 hover:text-cyan-400 hover:bg-cyan-500/10 rounded-lg transition-all" title="Add Follow-up">
                                                <span className="material-symbols-outlined text-[16px]">call</span>
                                            </button>
                                            {lead.status !== 'converted' && (
                                                <button onClick={() => openConvert(lead)} className="p-1.5 text-slate-400 hover:text-emerald-400 hover:bg-emerald-500/10 rounded-lg transition-all" title="Convert to Student">
                                                    <span className="material-symbols-outlined text-[16px]">how_to_reg</span>
                                                </button>
                                            )}
                                            <button onClick={() => setDeleteLead(lead)} className="p-1.5 text-slate-400 hover:text-red-400 hover:bg-red-500/10 rounded-lg transition-all" title="Delete">
                                                <span className="material-symbols-outlined text-[16px]">delete</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            );
                        })}
                        {leadList.length === 0 && (
                            <tr>
                                <td colSpan="7" className="px-5 py-8 text-center text-slate-500 text-sm">No leads found matching criteria.</td>
                            </tr>
                        )}
                    </tbody>
                </table>
            </div>

            {/* CREATE LEAD MODAL */}
            {isCreateOpen && (
                <div className="fixed inset-0 z-[60] flex items-center justify-center p-4">
                    <div className="modal-backdrop absolute inset-0 bg-black/60" onClick={() => setIsCreateOpen(false)}></div>
                    <div className="relative w-full max-w-lg bg-[#16213E] border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
                        <form onSubmit={handleCreateSubmit}>
                            <div className="flex items-center justify-between px-6 py-4 border-b border-white/10">
                                <div className="flex items-center gap-3">
                                    <div className="w-9 h-9 bg-purple-500/10 rounded-lg flex items-center justify-center">
                                        <span className="material-symbols-outlined text-purple-400 text-[20px]">hub</span>
                                    </div>
                                    <div>
                                        <h3 className="font-headline font-bold text-white text-base">Add New Lead</h3>
                                        <p className="text-xs text-slate-500">Register a new prospective student</p>
                                    </div>
                                </div>
                                <button type="button" onClick={() => setIsCreateOpen(false)} className="text-slate-400 hover:text-white p-1.5 rounded-lg"><span className="material-symbols-outlined">close</span></button>
                            </div>
                            <div className="px-6 py-5 space-y-4">
                                <div className="grid grid-cols-2 gap-4">
                                    <div>
                                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Name *</label>
                                        <input
                                            type="text"
                                            required
                                            value={createForm.data.name}
                                            onChange={(e) => createForm.setData('name', e.target.value)}
                                            placeholder="Full Name"
                                            className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white"
                                        />
                                    </div>
                                    <div>
                                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Phone *</label>
                                        <input
                                            type="tel"
                                            required
                                            value={createForm.data.phone}
                                            onChange={(e) => createForm.setData('phone', e.target.value)}
                                            placeholder="+91 9876543210"
                                            className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white"
                                        />
                                    </div>
                                </div>
                                <div className="grid grid-cols-2 gap-4">
                                    <div>
                                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Branch *</label>
                                        <select
                                            required
                                            value={createForm.data.branch_id}
                                            onChange={(e) => createForm.setData('branch_id', e.target.value)}
                                            className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white"
                                        >
                                            {branches.map((b) => (
                                                <option key={b.id} value={b.id}>{b.name}</option>
                                            ))}
                                        </select>
                                    </div>
                                    <div>
                                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Course Interest</label>
                                        <select
                                            value={createForm.data.course_id}
                                            onChange={(e) => createForm.setData('course_id', e.target.value)}
                                            className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white"
                                        >
                                            <option value="">Select Course</option>
                                            {courses.map((c) => (
                                                <option key={c.id} value={c.id}>{c.name}</option>
                                            ))}
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div className="flex justify-between px-6 py-4 border-t border-white/10">
                                <button type="button" onClick={() => setIsCreateOpen(false)} className="px-4 py-2 text-sm text-slate-400 hover:text-white rounded-lg">Cancel</button>
                                <button type="submit" disabled={createForm.processing} className="px-5 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Save Lead</button>
                            </div>
                        </form>
                    </div>
                </div>
            )}

            {/* EDIT LEAD MODAL */}
            {editLead && (
                <div className="fixed inset-0 z-[60] flex items-center justify-center p-4">
                    <div className="modal-backdrop absolute inset-0 bg-black/60" onClick={() => setEditLead(null)}></div>
                    <div className="relative w-full max-w-lg bg-[#16213E] border border-white/10 rounded-2xl shadow-2xl z-10">
                        <form onSubmit={handleEditSubmit}>
                            <div className="flex items-center justify-between px-6 py-4 border-b border-white/10">
                                <h3 className="font-headline font-bold text-white text-base">Edit Lead</h3>
                                <button type="button" onClick={() => setEditLead(null)} className="text-slate-400 hover:text-white p-1.5 rounded-lg"><span className="material-symbols-outlined">close</span></button>
                            </div>
                            <div className="px-6 py-5 space-y-4">
                                <div className="grid grid-cols-2 gap-4">
                                    <div>
                                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Name *</label>
                                        <input type="text" required value={editForm.data.name} onChange={(e) => editForm.setData('name', e.target.value)} className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white"/>
                                    </div>
                                    <div>
                                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Phone *</label>
                                        <input type="text" required value={editForm.data.phone} onChange={(e) => editForm.setData('phone', e.target.value)} className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white"/>
                                    </div>
                                </div>
                            </div>
                            <div className="flex justify-between px-6 py-4 border-t border-white/10">
                                <button type="button" onClick={() => setEditLead(null)} className="px-4 py-2 text-sm text-slate-400 hover:text-white rounded-lg">Cancel</button>
                                <button type="submit" disabled={editForm.processing} className="px-5 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Update Lead</button>
                            </div>
                        </form>
                    </div>
                </div>
            )}

            {/* ADD FOLLOWUP MODAL */}
            {followupLead && (
                <div className="fixed inset-0 z-[60] flex items-center justify-center p-4">
                    <div className="modal-backdrop absolute inset-0 bg-black/60" onClick={() => setFollowupLead(null)}></div>
                    <div className="relative w-full max-w-md bg-[#16213E] border border-white/10 rounded-2xl shadow-2xl z-10">
                        <form onSubmit={handleFollowupSubmit}>
                            <div className="flex items-center justify-between px-6 py-4 border-b border-white/10">
                                <h3 className="font-headline font-bold text-white text-base">Record Follow-up – <span>{followupLead.name}</span></h3>
                                <button type="button" onClick={() => setFollowupLead(null)} className="text-slate-400 hover:text-white p-1.5 rounded-lg"><span className="material-symbols-outlined">close</span></button>
                            </div>
                            <div className="px-6 py-5 space-y-4">
                                <div className="grid grid-cols-2 gap-4">
                                    <div>
                                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Interaction Type</label>
                                        <select value={followupForm.data.type} onChange={(e) => followupForm.setData('type', e.target.value)} className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white">
                                            <option value="call">Call</option>
                                            <option value="whatsapp">WhatsApp</option>
                                            <option value="email">Email</option>
                                            <option value="walk_in">Walk-in</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Outcome</label>
                                        <select value={followupForm.data.outcome} onChange={(e) => followupForm.setData('outcome', e.target.value)} className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white">
                                            <option value="callback">Callback Required</option>
                                            <option value="interested">Interested</option>
                                            <option value="converted">Converted</option>
                                            <option value="not_interested">Not Interested</option>
                                        </select>
                                    </div>
                                </div>
                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Next Follow-up Date</label>
                                    <input type="date" value={followupForm.data.next_followup_date} onChange={(e) => followupForm.setData('next_followup_date', e.target.value)} className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white"/>
                                </div>
                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Notes</label>
                                    <textarea rows="3" value={followupForm.data.notes} onChange={(e) => followupForm.setData('notes', e.target.value)} placeholder="Log discussion details..." className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white resize-none"></textarea>
                                </div>
                            </div>
                            <div className="flex justify-between px-6 py-4 border-t border-white/10">
                                <button type="button" onClick={() => setFollowupLead(null)} className="px-4 py-2 text-sm text-slate-400 hover:text-white rounded-lg">Cancel</button>
                                <button type="submit" disabled={followupForm.processing} className="px-5 py-2 bg-cyan-600 text-white text-sm font-bold rounded-lg hover:bg-cyan-500">Save Follow-up</button>
                            </div>
                        </form>
                    </div>
                </div>
            )}

            {/* CONVERT TO STUDENT MODAL */}
            {convertLead && (
                <div className="fixed inset-0 z-[60] flex items-center justify-center p-4">
                    <div className="modal-backdrop absolute inset-0 bg-black/60" onClick={() => setConvertLead(null)}></div>
                    <div className="relative w-full max-w-md bg-[#16213E] border border-white/10 rounded-2xl shadow-2xl z-10">
                        <form onSubmit={handleConvertSubmit}>
                            <div className="flex items-center justify-between px-6 py-4 border-b border-white/10">
                                <h3 className="font-headline font-bold text-white text-base">Convert Lead to Student</h3>
                                <button type="button" onClick={() => setConvertLead(null)} className="text-slate-400 hover:text-white p-1.5 rounded-lg"><span className="material-symbols-outlined">close</span></button>
                            </div>
                            <div className="px-6 py-5 space-y-4">
                                <p className="text-xs text-slate-300">Converting <strong className="text-white">{convertLead.name}</strong> will create a new Student User account.</p>
                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Branch</label>
                                    <select value={convertForm.data.branch_id} onChange={(e) => convertForm.setData('branch_id', e.target.value)} className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white">
                                        {branches.map((b) => (
                                            <option key={b.id} value={b.id}>{b.name}</option>
                                        ))}
                                    </select>
                                </div>
                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Course Enrolled</label>
                                    <select value={convertForm.data.course_id} onChange={(e) => convertForm.setData('course_id', e.target.value)} className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white">
                                        <option value="">Select Course</option>
                                        {courses.map((c) => (
                                            <option key={c.id} value={c.id}>{c.name}</option>
                                        ))}
                                    </select>
                                </div>
                            </div>
                            <div className="flex justify-between px-6 py-4 border-t border-white/10">
                                <button type="button" onClick={() => setConvertLead(null)} className="px-4 py-2 text-sm text-slate-400 hover:text-white rounded-lg">Cancel</button>
                                <button type="submit" disabled={convertForm.processing} className="px-5 py-2 bg-emerald-600 text-white text-sm font-bold rounded-lg hover:bg-emerald-500">Confirm Conversion</button>
                            </div>
                        </form>
                    </div>
                </div>
            )}

            {/* DELETE MODAL */}
            {deleteLead && (
                <div className="fixed inset-0 z-[60] flex items-center justify-center p-4">
                    <div className="modal-backdrop absolute inset-0 bg-black/60" onClick={() => setDeleteLead(null)}></div>
                    <div className="relative w-full max-w-sm bg-[#16213E] border border-white/10 rounded-2xl shadow-2xl z-10 text-center p-6">
                        <form onSubmit={handleDeleteSubmit}>
                            <div className="w-14 h-14 bg-red-500/10 rounded-full flex items-center justify-center mx-auto mb-4"><span className="material-symbols-outlined text-red-400 text-3xl">delete_forever</span></div>
                            <h3 className="font-headline font-bold text-white text-lg mb-2">Delete Lead?</h3>
                            <p className="text-slate-400 text-sm mb-6">This will remove <strong className="text-white">{deleteLead.name}</strong>'s lead record.</p>
                            <div className="flex gap-3">
                                <button type="button" onClick={() => setDeleteLead(null)} className="flex-1 py-2.5 text-sm font-semibold text-slate-400 hover:text-white border border-white/10 rounded-lg">Cancel</button>
                                <button type="submit" className="flex-1 py-2.5 bg-red-500 text-white text-sm font-bold rounded-lg hover:bg-red-600">Yes, Delete</button>
                            </div>
                        </form>
                    </div>
                </div>
            )}
        </AdminLayout>
    );
}
