import React, { useState } from 'react';
import { router } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Teachers({ teachers = [] }) {
    const [searchVal, setSearchVal] = useState('');
    const totalT = Array.isArray(teachers) ? teachers.length : 0;

    const handleSearchSubmit = (e) => {
        e.preventDefault();
        router.get('/admin/teachers', { search: searchVal }, { preserveState: true });
    };

    return (
        <AdminLayout activePage="teachers" pageTitle="Teacher Profiles">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                <div>
                    <h2 className="font-headline text-2xl font-bold text-white">Teacher Profiles</h2>
                    <p className="text-slate-400 text-sm mt-1">Manage all teaching staff profiles and assignments</p>
                </div>
                <button className="flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all">
                    <span className="material-symbols-outlined text-[16px]">person_add</span>Add Teacher
                </button>
            </div>

            {/* Stats */}
            <div className="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                {[
                    ['Total Teachers', totalT || 48, 'record_voice_over', 'indigo'],
                    ['Active', totalT || 46, 'check_circle', 'emerald'],
                    ['On Leave', '2', 'beach_access', 'amber'],
                    ['New This Month', '3', 'fiber_new', 'cyan']
                ].map(([l, v, i, c], idx) => (
                    <div key={idx} className="glass-card rounded-xl p-5 flex items-center gap-4 cursor-default">
                        <div className={`p-2.5 bg-${c}-500/10 rounded-xl`}>
                            <span className={`material-symbols-outlined text-${c}-400 text-[22px]`}>{i}</span>
                        </div>
                        <div>
                            <p className="text-[11px] font-bold uppercase tracking-wider text-slate-400">{l}</p>
                            <h3 className="font-headline text-2xl font-bold text-white">{v}</h3>
                        </div>
                    </div>
                ))}
            </div>

            {/* Filter + Search */}
            <div className="glass-card rounded-xl p-4 mb-6 flex flex-wrap gap-3">
                <form onSubmit={handleSearchSubmit} className="relative flex-1 min-w-[200px]">
                    <span className="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[16px]">search</span>
                    <input
                        type="text"
                        value={searchVal}
                        onChange={(e) => setSearchVal(e.target.value)}
                        placeholder="Search teacher by name or subject..."
                        className="w-full bg-[#1A1A2E] border border-white/10 rounded-lg pl-9 pr-3 py-2 text-sm text-white placeholder-slate-500 focus:ring-1 focus:ring-indigo-500/50"
                    />
                </form>
                <select className="bg-[#1A1A2E] border border-white/10 text-sm text-slate-300 rounded-lg px-3 py-2"><option>All Departments</option><option>Development</option><option>Design</option><option>Data Science</option></select>
                <select className="bg-[#1A1A2E] border border-white/10 text-sm text-slate-300 rounded-lg px-3 py-2"><option>All Status</option><option>Active</option><option>On Leave</option><option>Inactive</option></select>
            </div>

            {/* Teacher Table */}
            <div className="glass-card rounded-xl overflow-hidden">
                <table className="w-full text-left">
                    <thead>
                        <tr className="bg-[#1A1A2E]/50 border-b border-white/10">
                            <th className="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">Teacher</th>
                            <th className="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">Subject / Dept</th>
                            <th className="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">Branch</th>
                            <th className="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">Status</th>
                            <th className="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider text-slate-400 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-white/5">
                        {teachers.map((teacher, idx) => (
                            <tr key={teacher.id || idx} className="hover:bg-white/3 transition-colors group">
                                <td className="px-5 py-4">
                                    <div className="flex items-center gap-3">
                                        <div className="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-violet-600 flex items-center justify-center text-sm font-bold text-white shrink-0">
                                            {(teacher.name || '').substring(0, 1).toUpperCase()}
                                        </div>
                                        <div>
                                            <p className="text-sm font-bold text-white group-hover:text-indigo-400 transition-colors">{teacher.name}</p>
                                            <p className="text-xs text-slate-500">{teacher.email}</p>
                                        </div>
                                    </div>
                                </td>
                                <td className="px-5 py-4 text-sm text-slate-300">{teacher.teacherProfile?.qualification || 'Faculty'}</td>
                                <td className="px-5 py-4 text-sm text-slate-400">{teacher.branch?.name || 'Main Branch'}</td>
                                <td className="px-5 py-4">
                                    <span className="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-400/10 text-emerald-400 border border-emerald-400/20">
                                        {(teacher.status || 'active').charAt(0).toUpperCase() + (teacher.status || 'active').slice(1)}
                                    </span>
                                </td>
                                <td className="px-5 py-4 text-right">
                                    <button className="p-1.5 text-slate-400 hover:text-white hover:bg-white/10 rounded-lg transition-all">
                                        <span className="material-symbols-outlined text-[18px]">edit</span>
                                    </button>
                                </td>
                            </tr>
                        ))}
                        {teachers.length === 0 && (
                            <tr>
                                <td colSpan="5" className="px-5 py-8 text-center text-slate-500">No teachers found.</td>
                            </tr>
                        )}
                    </tbody>
                </table>
            </div>
        </AdminLayout>
    );
}
