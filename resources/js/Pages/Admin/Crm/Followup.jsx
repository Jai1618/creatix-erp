import React, { useState } from 'react';
import { useForm } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Followup({ followups = { data: [] }, stats = {}, leads = [] }) {
    const [isAddOpen, setIsAddOpen] = useState(false);
    const followupList = followups?.data || (Array.isArray(followups) ? followups : []);
    const leadList = leads?.data || (Array.isArray(leads) ? leads : []);

    const addForm = useForm({
        lead_id: '',
        type: 'call',
        outcome: 'callback',
        next_followup_date: '',
        notes: '',
    });

    const handleAddSubmit = (e) => {
        e.preventDefault();
        addForm.post('/admin/crm/followup', {
            onSuccess: () => {
                setIsAddOpen(false);
                addForm.reset();
            },
        });
    };

    return (
        <AdminLayout activePage="followup" pageTitle="Follow-up Management">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Follow-up Management</h2>
                    <p className="text-slate-400 text-sm mt-1">Track and schedule follow-ups with prospective students</p>
                </div>
                <button
                    onClick={() => setIsAddOpen(true)}
                    className="flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all"
                >
                    <span className="material-symbols-outlined text-[16px]">add</span>Add Follow-up
                </button>
            </div>

            {/* Pending Follow-ups Table */}
            <div className="glass-card rounded-xl overflow-hidden mb-8">
                <div className="px-5 py-4 border-b border-white/10 flex items-center justify-between bg-[#1A1A2E]/50">
                    <h4 className="font-headline font-bold text-white">Pending &amp; Logged Follow-ups</h4>
                    <span className="px-2.5 py-1 bg-amber-500/10 text-amber-400 text-xs font-bold rounded-full border border-amber-500/20">
                        Due Today: {stats.followup_due || 0}
                    </span>
                </div>
                <table className="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr className="bg-[#1A1A2E]/30 border-b border-white/5 text-slate-400 font-bold uppercase tracking-wider">
                            <th className="px-5 py-3.5">Lead Student</th>
                            <th className="px-5 py-3.5">Mode / Type</th>
                            <th className="px-5 py-3.5">Outcome</th>
                            <th className="px-5 py-3.5">Logged By</th>
                            <th className="px-5 py-3.5">Followed Up At</th>
                            <th className="px-5 py-3.5">Next Follow-up</th>
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-white/5 text-slate-300">
                        {followupList.map((fu, idx) => {
                            const ic = fu.type === 'call' ? 'call' : fu.type === 'whatsapp' ? 'chat' : fu.type === 'email' ? 'mail' : fu.type === 'walk_in' ? 'directions_walk' : 'schedule';
                            const oc = fu.outcome === 'converted' ? 'emerald' : fu.outcome === 'interested' ? 'amber' : fu.outcome === 'not_interested' ? 'red' : 'cyan';
                            return (
                                <tr key={fu.id || idx} className="hover:bg-white/3 transition-colors">
                                    <td className="px-5 py-4">
                                        <div className="flex items-center gap-3">
                                            <div className="w-8 h-8 rounded-full bg-indigo-500/20 text-indigo-400 flex items-center justify-center font-bold">
                                                {(fu.lead?.name || 'L').substring(0, 1).toUpperCase()}
                                            </div>
                                            <div>
                                                <p className="font-bold text-white text-xs">{fu.lead?.name || 'Unknown Lead'}</p>
                                                <p className="text-[10px] text-slate-500">{fu.lead?.phone} • {fu.lead?.course?.name || 'Course'}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td className="px-5 py-4">
                                        <span className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#1A1A2E] text-slate-300 border border-white/10 capitalize">
                                            <span className="material-symbols-outlined text-[14px]">{ic}</span>
                                            {fu.type}
                                        </span>
                                    </td>
                                    <td className="px-5 py-4">
                                        <span className={`px-2.5 py-1 text-xs font-bold rounded-full bg-${oc}-500/10 text-${oc}-400 border border-${oc}-500/20 capitalize`}>
                                            {(fu.outcome || 'callback').replace('_', ' ')}
                                        </span>
                                    </td>
                                    <td className="px-5 py-4 text-slate-400">{fu.doneBy?.name || 'Staff'}</td>
                                    <td className="px-5 py-4 text-slate-400">{fu.followed_up_at ? new Date(fu.followed_up_at).toLocaleString() : 'Recently'}</td>
                                    <td className="px-5 py-4 text-slate-400">{fu.next_followup_date ? String(fu.next_followup_date).substring(0, 10) : '—'}</td>
                                </tr>
                            );
                        })}
                        {followupList.length === 0 && (
                            <tr>
                                <td colSpan="6" className="px-5 py-8 text-center text-slate-500">No follow-ups recorded yet. Click "Add Follow-up" to log one.</td>
                            </tr>
                        )}
                    </tbody>
                </table>
            </div>

            {/* ADD FOLLOW-UP MODAL */}
            {isAddOpen && (
                <div className="fixed inset-0 z-[60] flex items-center justify-center p-4">
                    <div className="modal-backdrop absolute inset-0 bg-black/60" onClick={() => setIsAddOpen(false)}></div>
                    <div className="relative w-full max-w-md bg-[#16213E] border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
                        <form onSubmit={handleAddSubmit}>
                            <div className="flex items-center justify-between px-6 py-4 border-b border-white/10">
                                <h3 className="font-headline font-bold text-white text-base">Schedule / Record Follow-up</h3>
                                <button type="button" onClick={() => setIsAddOpen(false)} className="text-slate-400 hover:text-white p-1.5 rounded-lg"><span className="material-symbols-outlined">close</span></button>
                            </div>
                            <div className="px-6 py-5 space-y-4">
                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Select Lead *</label>
                                    <select
                                        required
                                        value={addForm.data.lead_id}
                                        onChange={(e) => addForm.setData('lead_id', e.target.value)}
                                        className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white"
                                    >
                                        <option value="">Choose lead...</option>
                                        {leadList.map((l) => (
                                            <option key={l.id} value={l.id}>{l.name} ({l.phone})</option>
                                        ))}
                                    </select>
                                </div>
                                <div className="grid grid-cols-2 gap-4">
                                    <div>
                                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Interaction Mode *</label>
                                        <select
                                            required
                                            value={addForm.data.type}
                                            onChange={(e) => addForm.setData('type', e.target.value)}
                                            className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white"
                                        >
                                            <option value="call">Call</option>
                                            <option value="whatsapp">WhatsApp</option>
                                            <option value="email">Email</option>
                                            <option value="walk_in">Walk-in</option>
                                            <option value="sms">SMS</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Outcome</label>
                                        <select
                                            value={addForm.data.outcome}
                                            onChange={(e) => addForm.setData('outcome', e.target.value)}
                                            className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white"
                                        >
                                            <option value="callback">Callback Required</option>
                                            <option value="interested">Interested</option>
                                            <option value="converted">Converted</option>
                                            <option value="not_interested">Not Interested</option>
                                            <option value="no_response">No Response</option>
                                        </select>
                                    </div>
                                </div>
                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Next Follow-up Date</label>
                                    <input
                                        type="date"
                                        value={addForm.data.next_followup_date}
                                        onChange={(e) => addForm.setData('next_followup_date', e.target.value)}
                                        className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white"
                                    />
                                </div>
                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Discussion Notes</label>
                                    <textarea
                                        rows="3"
                                        value={addForm.data.notes}
                                        onChange={(e) => addForm.setData('notes', e.target.value)}
                                        placeholder="Agenda or discussion summary..."
                                        className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white resize-none"
                                    ></textarea>
                                </div>
                            </div>
                            <div className="flex justify-between px-6 py-4 border-t border-white/10">
                                <button type="button" onClick={() => setIsAddOpen(false)} className="px-4 py-2 text-sm font-semibold text-slate-400 hover:text-white rounded-lg">Cancel</button>
                                <button type="submit" disabled={addForm.processing} className="px-5 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500">Save Follow-up</button>
                            </div>
                        </form>
                    </div>
                </div>
            )}
        </AdminLayout>
    );
}
