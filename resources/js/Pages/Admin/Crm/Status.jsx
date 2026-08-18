import React from 'react';
import { Link, router } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Status({ groupedLeads = {}, stats = {} }) {
    const stageMap = {
        new: 'New',
        contacted: 'Contacted',
        interested: 'Interested',
        not_interested: 'Not Interested',
        converted: 'Converted',
        lost: 'Lost',
    };

    const handleStatusChange = (leadId, newStatus) => {
        router.put(`/admin/crm/leads/${leadId}`, { status: newStatus }, { preserveScroll: true });
    };

    return (
        <AdminLayout activePage="admission-status" pageTitle="Admission Status">
            <div className="flex items-center justify-between mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Admission Status Pipeline</h2>
                    <p className="text-slate-400 text-sm mt-1">Track prospective student leads through stages</p>
                </div>
                <Link
                    href="/admin/crm/leads"
                    className="flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all"
                >
                    <span className="material-symbols-outlined text-[16px]">hub</span>View All Leads
                </Link>
            </div>

            {/* Pipeline Stats */}
            <div className="grid grid-cols-2 lg:grid-cols-6 gap-4 mb-8">
                {[
                    ['New Enquiry', stats.total || 0, 'fiber_new', 'indigo'],
                    ['Contacted', (groupedLeads.contacted || []).length, 'schedule', 'cyan'],
                    ['Interested', stats.interested || 0, 'thumb_up', 'amber'],
                    ['Not Interested', (groupedLeads.not_interested || []).length, 'thumb_down', 'slate'],
                    ['Converted', stats.converted || 0, 'check_circle', 'emerald'],
                    ['Lost', stats.lost || 0, 'cancel', 'red'],
                ].map(([l, v, i, c], idx) => (
                    <div key={idx} className="glass-card rounded-xl p-4 text-center">
                        <div className={`w-10 h-10 bg-${c}-500/10 rounded-xl flex items-center justify-center mx-auto mb-2`}>
                            <span className={`material-symbols-outlined text-${c}-400`}>{i}</span>
                        </div>
                        <h3 className="font-headline text-2xl font-bold text-white">{v}</h3>
                        <p className="text-[11px] text-slate-400 font-semibold mt-1 uppercase tracking-wider">{l}</p>
                    </div>
                ))}
            </div>

            {/* Kanban Columns */}
            <div className="grid grid-cols-1 md:grid-cols-3 xl:grid-cols-6 gap-4">
                {Object.entries(stageMap).map(([statusKey, statusLabel]) => {
                    const leadsInStage = groupedLeads[statusKey] || [];
                    const sc = statusKey === 'new' ? 'indigo' : statusKey === 'contacted' ? 'cyan' : statusKey === 'interested' ? 'amber' : statusKey === 'converted' ? 'emerald' : 'red';

                    return (
                        <div key={statusKey} className="bg-[#1A1A2E]/40 border border-white/5 rounded-xl p-3 flex flex-col min-h-[400px]">
                            <div className="flex items-center justify-between pb-3 border-b border-white/5 mb-3">
                                <span className="text-xs font-bold text-white uppercase tracking-wider">{statusLabel}</span>
                                <span className={`px-2 py-0.5 text-[10px] font-bold rounded-full bg-${sc}-500/20 text-${sc}-400`}>{leadsInStage.length}</span>
                            </div>
                            <div className="space-y-3 flex-1 overflow-y-auto max-h-[600px] pr-1">
                                {leadsInStage.map((lead) => (
                                    <div key={lead.id} className="glass-card rounded-lg p-3 hover:border-white/20 transition-all text-left">
                                        <p className="text-xs font-bold text-white">{lead.name}</p>
                                        <p className="text-[10px] text-slate-400 mt-1">📞 {lead.phone}</p>
                                        {lead.course && (
                                            <span className="inline-block mt-2 px-2 py-0.5 bg-[#16213E] text-[9px] text-slate-300 rounded">
                                                {lead.course.name}
                                            </span>
                                        )}
                                        <div className="mt-3 pt-2 border-t border-white/5 flex items-center justify-between text-[10px] text-slate-500">
                                            <span>Active</span>
                                            <select
                                                value={lead.status}
                                                onChange={(e) => handleStatusChange(lead.id, e.target.value)}
                                                className="bg-[#1A1A2E] border border-white/10 text-[9px] text-slate-300 rounded px-1 py-0.5"
                                            >
                                                {Object.keys(stageMap).map((st) => (
                                                    <option key={st} value={st}>Move to {st}</option>
                                                ))}
                                            </select>
                                        </div>
                                    </div>
                                ))}
                                {leadsInStage.length === 0 && (
                                    <p className="text-[11px] text-slate-600 text-center py-6">No leads in this stage.</p>
                                )}
                            </div>
                        </div>
                    );
                })}
            </div>
        </AdminLayout>
    );
}
