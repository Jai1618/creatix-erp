import React from 'react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Audit({ logs = { total: 0, data: [] } }) {
    const logList = logs?.data || (Array.isArray(logs) ? logs : []);
    const totalCount = logs?.total ?? logList.length;

    return (
        <AdminLayout activePage="audit" pageTitle="Audit Logs">
            <div className="flex items-center justify-between mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">System Audit &amp; Security Logs</h2>
                    <p className="text-slate-400 text-sm mt-1">Review system edits, user sessions, and database changes logs</p>
                </div>
            </div>

            <div className="glass-card rounded-xl overflow-hidden">
                <div className="px-5 py-4 border-b border-white/10 bg-[#1A1A2E]/50 flex items-center justify-between">
                    <h4 className="font-headline font-bold text-white text-sm">Security Logs Queue</h4>
                    <span className="text-xs text-slate-400">Total Entries: {totalCount}</span>
                </div>
                <table className="w-full text-left text-xs">
                    <thead>
                        <tr className="bg-[#1A1A2E]/30 border-b border-white/5">
                            {['Timestamp', 'Administrator', 'Event', 'URL / Details', 'IP Address'].map((h, idx) => (
                                <th key={idx} className="px-5 py-3 font-bold uppercase tracking-wider text-slate-400">{h}</th>
                            ))}
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-white/5">
                        {logList.map((log, idx) => (
                            <tr key={log.id || idx} className="hover:bg-white/3">
                                <td className="px-5 py-3.5 text-slate-500 font-mono">
                                    {log.created_at ? new Date(log.created_at).toLocaleString() : 'N/A'}
                                </td>
                                <td className="px-5 py-3.5 font-bold text-white">{log.user?.name || 'System'}</td>
                                <td className="px-5 py-3.5 text-slate-300 font-semibold">
                                    <span className="px-2 py-0.5 rounded-full text-[10px] bg-indigo-500/10 text-indigo-400 border border-indigo-500/20">
                                        {(log.event || '').charAt(0).toUpperCase() + (log.event || '').slice(1)}
                                    </span>
                                </td>
                                <td className="px-5 py-3.5 text-slate-400 leading-relaxed">
                                    {log.url || (log.model_type ? `${log.model_type} #${log.model_id}` : 'System action')}
                                </td>
                                <td className="px-5 py-3.5 text-slate-500 font-mono">{log.ip_address || '127.0.0.1'}</td>
                            </tr>
                        ))}
                        {logList.length === 0 && (
                            <tr>
                                <td colSpan="5" className="px-5 py-8 text-center text-slate-500">No security audit logs recorded yet.</td>
                            </tr>
                        )}
                    </tbody>
                </table>
            </div>
        </AdminLayout>
    );
}
