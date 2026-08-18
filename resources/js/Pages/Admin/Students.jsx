import React, { useState } from 'react';
import { Link, router } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Students({ students = [] }) {
    const [searchVal, setSearchVal] = useState('');
    const studentList = Array.isArray(students) ? students : (students.data || []);
    const totalSt = studentList.length;

    const handleSearchSubmit = (e) => {
        e.preventDefault();
        router.get('/admin/students', { search: searchVal }, { preserveState: true });
    };

    return (
        <AdminLayout activePage="students" pageTitle="Student Management">
            <div className="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
                <div>
                    <h1 className="font-headline text-2xl lg:text-3xl font-bold text-white tracking-tight">Student Management</h1>
                    <p className="text-slate-400 text-sm mt-1">Manage enrollments, track performance, and handle student records.</p>
                </div>
                <div className="flex flex-wrap items-center gap-3">
                    <form onSubmit={handleSearchSubmit} className="relative">
                        <span className="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">search</span>
                        <input
                            type="text"
                            value={searchVal}
                            onChange={(e) => setSearchVal(e.target.value)}
                            className="bg-[#1A1A2E] border border-white/10 rounded-lg pl-9 pr-4 py-2 text-sm text-white placeholder-slate-500 focus:ring-1 focus:ring-indigo-500 w-[250px] transition-all"
                            placeholder="Search students..."
                        />
                    </form>
                    <button className="p-2 text-slate-400 hover:text-white hover:bg-white/10 rounded-lg transition-colors border border-white/10" title="Export PDF">
                        <span className="material-symbols-outlined text-[18px]">picture_as_pdf</span>
                    </button>
                    <Link
                        href="/admin/crm/leads"
                        className="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg text-sm font-semibold transition-colors flex items-center gap-2 shadow-lg shadow-indigo-500/20"
                    >
                        <span className="material-symbols-outlined text-[18px]">add</span>Create New
                    </Link>
                </div>
            </div>

            {/* Stats Row Bento Grid */}
            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                {[
                    ['Total Students', totalSt || '2,847', 'groups', 'emerald', '+12% vs last month'],
                    ['Active', totalSt || '2,641', 'verified_user', 'emerald', '+8% vs last month'],
                    ['Pending Admissions', '48', 'pending_actions', 'amber', '-2% vs last month'],
                    ['Inactive', '158', 'person_off', 'rose', '+5% vs last month']
                ].map(([l, v, i, c, s], idx) => {
                    const iconColor = c === 'rose' ? 'red' : c === 'emerald' ? 'indigo' : 'amber';
                    const textColor = c === 'rose' ? 'text-red-400' : c === 'emerald' ? 'text-emerald-400' : 'text-amber-400';
                    return (
                        <div key={idx} className="glass-card rounded-xl p-5 relative overflow-hidden group cursor-default">
                            <div className={`absolute top-0 right-0 w-24 h-24 bg-${iconColor}-500/10 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110`}></div>
                            <div className="flex justify-between items-start mb-4 relative z-10">
                                <div>
                                    <p className="font-label text-xs uppercase tracking-wider text-slate-400 font-medium">{l}</p>
                                    <h3 className="font-headline text-3xl font-bold text-white mt-1">{v}</h3>
                                </div>
                                <div className={`w-10 h-10 rounded-lg bg-${iconColor}-500/20 flex items-center justify-center text-${iconColor}-400`}>
                                    <span className="material-symbols-outlined" style={{ fontVariationSettings: "'FILL' 1" }}>{i}</span>
                                </div>
                            </div>
                            <div className={`flex items-center gap-2 text-xs font-medium ${textColor} relative z-10`}>
                                <span className="material-symbols-outlined text-[14px]">trending_up</span>
                                <span>{s}</span>
                            </div>
                        </div>
                    );
                })}
            </div>

            {/* Data Table Section */}
            <div className="glass-card rounded-xl border border-white/5 flex flex-col overflow-hidden">
                <div className="p-4 border-b border-white/10 flex justify-between items-center bg-[#1A1A2E]/50">
                    <h2 className="font-headline text-lg font-semibold text-white">Student Directory</h2>
                    <span className="text-xs text-slate-500">Total: {studentList.length} Records</span>
                </div>
                <div className="overflow-x-auto">
                    <table className="w-full text-left border-collapse whitespace-nowrap">
                        <thead>
                            <tr className="bg-[#1A1A2E] border-b border-white/10">
                                <th className="py-3 px-5 text-[11px] uppercase tracking-wider font-semibold text-slate-400">Student</th>
                                <th className="py-3 px-5 text-[11px] uppercase tracking-wider font-semibold text-slate-400">Roll No / Code</th>
                                <th className="py-3 px-5 text-[11px] uppercase tracking-wider font-semibold text-slate-400">Branch</th>
                                <th className="py-3 px-5 text-[11px] uppercase tracking-wider font-semibold text-slate-400">Status</th>
                                <th className="py-3 px-5 text-[11px] uppercase tracking-wider font-semibold text-slate-400 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-white/5 font-body text-sm">
                            {studentList.map((st, idx) => (
                                <tr key={st.id || idx} className="hover:bg-white/3 transition-colors group">
                                    <td className="py-4 px-5">
                                        <div className="flex items-center gap-3">
                                            <div className="w-9 h-9 rounded-full bg-indigo-500/20 text-indigo-400 flex items-center justify-center font-bold text-xs shrink-0">
                                                {(st.name || '').substring(0, 2).toUpperCase()}
                                            </div>
                                            <div>
                                                <Link href="/admin/students/profile" className="font-bold text-white hover:text-indigo-400 transition-colors">{st.name}</Link>
                                                <p className="text-xs text-slate-500">{st.email}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td className="py-4 px-5 text-slate-300 font-mono text-xs">{st.studentProfile?.student_code || `CX-${23000 + (st.id || idx)}`}</td>
                                    <td className="py-4 px-5 text-slate-400">{st.branch?.name || 'Creatix HQ'}</td>
                                    <td className="py-4 px-5">
                                        <span className="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[11px] font-medium bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                            <span className="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> {(st.status || 'active').charAt(0).toUpperCase() + (st.status || 'active').slice(1)}
                                        </span>
                                    </td>
                                    <td className="py-4 px-5 text-right">
                                        <div className="flex items-center justify-end gap-2">
                                            <Link href="/admin/students/profile" className="p-1.5 text-slate-400 hover:text-white hover:bg-white/5 rounded transition-all">
                                                <span className="material-symbols-outlined text-[16px]">visibility</span>
                                            </Link>
                                        </div>
                                    </td>
                                </tr>
                            ))}
                            {studentList.length === 0 && (
                                <tr>
                                    <td colSpan="5" className="py-8 text-center text-slate-500">No student records found.</td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
            </div>
        </AdminLayout>
    );
}
