import React, { useState } from 'react';
import { Link } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Settings() {
    const [activeTab, setActiveTab] = useState('general');

    return (
        <AdminLayout activePage="settings" pageTitle="Settings & Configuration">
            <div className="flex flex-col lg:flex-row gap-6 items-start">
                {/* LEFT COLUMN: Categories Navigation */}
                <div className="w-full lg:w-1/4 shrink-0 glass-card rounded-xl p-2 sticky top-24 z-10">
                    <ul className="space-y-1">
                        {[
                            ['general', 'settings', 'General Settings'],
                            ['branding', 'palette', 'Branding'],
                            ['roles', 'group', 'User & Roles'],
                            ['permissions', 'key', 'Permissions'],
                            ['notifications', 'notifications', 'Notifications Config'],
                            ['api', 'api', 'API Integrations'],
                            ['ai', 'smart_toy', 'AI Settings', true],
                            ['security', 'security', 'Security'],
                            ['branch', 'location_city', 'Branch Config'],
                        ].map(([tabKey, icon, label, isAi]) => (
                            <li key={tabKey}>
                                <button
                                    onClick={() => setActiveTab(tabKey)}
                                    className={`w-full flex items-center gap-3 px-4 py-3 rounded-lg border border-transparent transition-all text-left ${
                                        activeTab === tabKey
                                            ? 'bg-indigo-500/10 text-indigo-400 border-indigo-500/20 shadow-[0_0_10px_rgba(99,102,241,0.1)]'
                                            : 'text-slate-400 hover:text-white hover:bg-white/5'
                                    }`}
                                >
                                    <span className={`material-symbols-outlined text-[20px] ${isAi ? 'text-purple-400' : ''}`}>
                                        {icon}
                                    </span>
                                    <span className={`font-semibold text-sm ${isAi ? 'text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-indigo-400' : ''}`}>
                                        {label}
                                    </span>
                                </button>
                            </li>
                        ))}
                        <li>
                            <Link
                                href="/admin/audit"
                                className="w-full flex items-center gap-3 px-4 py-3 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 border border-transparent transition-all"
                            >
                                <span className="material-symbols-outlined text-[20px]">assignment</span>
                                <span className="font-semibold text-sm">Audit &amp; Logs</span>
                            </Link>
                        </li>
                    </ul>
                </div>

                {/* RIGHT COLUMN: Content Canvas */}
                <div className="w-full lg:w-3/4 flex flex-col gap-6 pb-24">
                    {/* GENERAL SETTINGS */}
                    {activeTab === 'general' && (
                        <div className="glass-card rounded-xl overflow-hidden">
                            <div className="p-6 border-b border-white/5 bg-[#1A1A2E]/35">
                                <h2 className="font-headline text-xl font-bold text-white mb-1">General Settings</h2>
                                <p className="text-slate-400 text-xs">Manage your institution's core details and fundamental configurations.</p>
                            </div>
                            <div className="p-6 space-y-6">
                                <div className="flex items-start gap-6 pb-6 border-b border-white/5">
                                    <div className="w-24 h-24 rounded-xl border-2 border-dashed border-white/20 bg-[#16213E] flex items-center justify-center flex-col gap-1 cursor-pointer hover:border-indigo-500/50 hover:bg-indigo-500/5 transition-colors group">
                                        <span className="material-symbols-outlined text-slate-400 group-hover:text-indigo-400 transition-colors">add_photo_alternate</span>
                                        <span className="text-[10px] text-slate-500 uppercase tracking-wider font-semibold">Upload</span>
                                    </div>
                                    <div className="flex-1">
                                        <h3 className="text-sm font-semibold text-white mb-1">Institution Logo</h3>
                                        <p className="text-xs text-slate-400 mb-3">Recommended size 512x512px, transparent PNG. Max size 2MB.</p>
                                        <button type="button" className="px-3 py-1.5 text-xs font-semibold rounded bg-white/5 border border-white/10 text-white hover:bg-white/10 transition-colors">
                                            Browse Files
                                        </button>
                                    </div>
                                </div>
                                <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div className="space-y-4">
                                        <div>
                                            <label className="block text-xs uppercase tracking-wider text-slate-300 font-bold mb-2">Institution Name</label>
                                            <input className="w-full bg-[#16213E] border border-white/15 rounded-lg px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500/50 focus:ring-1 focus:ring-indigo-500/50 transition-all" type="text" defaultValue="Creatix Global Academy"/>
                                        </div>
                                        <div>
                                            <label className="block text-xs uppercase tracking-wider text-slate-300 font-bold mb-2">Tagline</label>
                                            <input className="w-full bg-[#16213E] border border-white/15 rounded-lg px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500/50 focus:ring-1 focus:ring-indigo-500/50 transition-all" type="text" defaultValue="Empowering Future Leaders"/>
                                        </div>
                                        <div>
                                            <label className="block text-xs uppercase tracking-wider text-slate-300 font-bold mb-2">Website URL</label>
                                            <input className="w-full bg-[#16213E] border border-white/15 rounded-lg px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500/50 focus:ring-1 focus:ring-indigo-500/50 transition-all" type="url" defaultValue="https://creatix.edu"/>
                                        </div>
                                    </div>
                                    <div className="space-y-4">
                                        <div>
                                            <label className="block text-xs uppercase tracking-wider text-slate-300 font-bold mb-2">Full Address</label>
                                            <textarea className="w-full bg-[#16213E] border border-white/15 rounded-lg px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500/50 focus:ring-1 focus:ring-indigo-500/50 transition-all resize-none" rows="3" defaultValue="123 Education Boulevard, Tech Park Sector 5."></textarea>
                                        </div>
                                        <div className="grid grid-cols-2 gap-4">
                                            <div>
                                                <label className="block text-xs uppercase tracking-wider text-slate-300 font-bold mb-2">Timezone</label>
                                                <select className="w-full bg-[#16213E] border border-white/15 rounded-lg px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500/50 focus:ring-1">
                                                    <option>(GMT+05:30) Mumbai, Kolkata</option>
                                                    <option>(GMT+00:00) London</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label className="block text-xs uppercase tracking-wider text-slate-300 font-bold mb-2">Currency</label>
                                                <select className="w-full bg-[#16213E] border border-white/15 rounded-lg px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500/50 focus:ring-1">
                                                    <option>INR (₹)</option>
                                                    <option>USD ($)</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div className="pt-6 border-t border-white/10 flex justify-end gap-3">
                                    <button type="button" className="px-4 py-2 rounded-lg font-semibold text-sm border border-white/15 text-white hover:bg-white/5 transition-colors">Cancel</button>
                                    <button type="button" className="px-5 py-2 rounded-lg font-bold text-sm bg-indigo-600 text-white hover:bg-indigo-500 transition-colors shadow-lg shadow-indigo-500/20">Save Configuration</button>
                                </div>
                            </div>
                        </div>
                    )}

                    {/* BRANDING */}
                    {activeTab === 'branding' && (
                        <div className="glass-card rounded-xl overflow-hidden">
                            <div className="p-6 border-b border-white/5 bg-[#1A1A2E]/35">
                                <h2 className="font-headline text-xl font-bold text-white mb-1">Branding Config</h2>
                                <p className="text-slate-400 text-xs">Configure institute colors, styling themes, and design layouts.</p>
                            </div>
                            <div className="p-6 space-y-6">
                                <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label className="block text-xs uppercase tracking-wider text-slate-300 font-bold mb-2">Primary Theme Color</label>
                                        <div className="flex items-center gap-3">
                                            <input type="color" defaultValue="#6366f1" className="w-10 h-10 bg-transparent border-0 rounded cursor-pointer"/>
                                            <span className="text-sm font-mono text-slate-300">#6366F1 (Indigo)</span>
                                        </div>
                                    </div>
                                    <div>
                                        <label className="block text-xs uppercase tracking-wider text-slate-300 font-bold mb-2">Accent Theme Color</label>
                                        <div className="flex items-center gap-3">
                                            <input type="color" defaultValue="#06b6d4" className="w-10 h-10 bg-transparent border-0 rounded cursor-pointer"/>
                                            <span className="text-sm font-mono text-slate-300">#06B6D4 (Cyan)</span>
                                        </div>
                                    </div>
                                </div>
                                <div className="pt-6 border-t border-white/10 flex justify-end gap-3">
                                    <button type="button" className="px-5 py-2.5 rounded-lg font-bold text-sm bg-indigo-600 text-white hover:bg-indigo-500 shadow-lg shadow-indigo-500/20">Save Colors</button>
                                </div>
                            </div>
                        </div>
                    )}

                    {/* USER & ROLES */}
                    {activeTab === 'roles' && (
                        <div className="glass-card rounded-xl overflow-hidden">
                            <div className="p-6 border-b border-white/5 bg-[#1A1A2E]/35 flex justify-between items-center">
                                <div>
                                    <h2 className="font-headline text-xl font-bold text-white mb-1">User &amp; Roles</h2>
                                    <p className="text-slate-400 text-xs">Configure platform administration users and system privileges.</p>
                                </div>
                                <Link href="/admin/users" className="flex items-center gap-1.5 px-3 py-1.5 bg-indigo-600 text-white text-xs font-bold rounded-lg hover:bg-indigo-500">
                                    <span className="material-symbols-outlined text-sm">person_add</span>Manage Users
                                </Link>
                            </div>
                            <div className="p-0">
                                <table className="w-full text-left text-xs">
                                    <thead>
                                        <tr className="bg-[#1A1A2E]/30 border-b border-white/5 text-slate-400 font-bold uppercase tracking-wider">
                                            <th className="px-6 py-3">Name</th>
                                            <th className="px-6 py-3">Email</th>
                                            <th className="px-6 py-3">Assigned Role</th>
                                            <th className="px-6 py-3">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody className="divide-y divide-white/5 text-slate-300">
                                        <tr>
                                            <td className="px-6 py-4 font-bold text-white">Amit Sharma</td>
                                            <td className="px-6 py-4">admin@creatix.edu</td>
                                            <td className="px-6 py-4"><span className="px-2 py-0.5 bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 text-[10px] font-bold rounded-full">Super Admin</span></td>
                                            <td className="px-6 py-4"><span className="text-emerald-400 font-semibold flex items-center gap-1.5"><span className="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>Active</span></td>
                                        </tr>
                                        <tr>
                                            <td className="px-6 py-4 font-bold text-white">Sneha Gupta</td>
                                            <td className="px-6 py-4">director@creatix.edu</td>
                                            <td className="px-6 py-4"><span className="px-2 py-0.5 bg-purple-500/10 text-purple-400 border border-purple-500/20 text-[10px] font-bold rounded-full">Director</span></td>
                                            <td className="px-6 py-4"><span className="text-emerald-400 font-semibold flex items-center gap-1.5"><span className="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>Active</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    )}

                    {/* PERMISSIONS */}
                    {activeTab === 'permissions' && (
                        <div className="glass-card rounded-xl overflow-hidden">
                            <div className="p-6 border-b border-white/5 bg-[#1A1A2E]/35">
                                <h2 className="font-headline text-xl font-bold text-white mb-1">Role Permissions Matrix</h2>
                                <p className="text-slate-400 text-xs">Configure granular resource access privileges per user role.</p>
                            </div>
                            <div className="p-6 space-y-4">
                                <table className="w-full text-left text-xs">
                                    <thead>
                                        <tr className="bg-[#1A1A2E]/30 border-b border-white/5 text-slate-400 font-bold uppercase tracking-wider">
                                            <th className="px-6 py-3">Permission Area</th>
                                            <th className="px-6 py-3 text-center">Super Admin</th>
                                            <th className="px-6 py-3 text-center">Director</th>
                                            <th className="px-6 py-3 text-center">Teacher</th>
                                        </tr>
                                    </thead>
                                    <tbody className="divide-y divide-white/5 text-slate-300">
                                        <tr>
                                            <td className="px-6 py-4 font-bold text-white">Manage CRM Leads</td>
                                            <td className="px-6 py-4 text-center"><input type="checkbox" defaultChecked disabled className="rounded bg-[#16213E] border-white/10 text-indigo-500"/></td>
                                            <td className="px-6 py-4 text-center"><input type="checkbox" defaultChecked className="rounded bg-[#16213E] border-white/10 text-indigo-500"/></td>
                                            <td className="px-6 py-4 text-center"><input type="checkbox" className="rounded bg-[#16213E] border-white/10 text-indigo-500"/></td>
                                        </tr>
                                        <tr>
                                            <td className="px-6 py-4 font-bold text-white">View Financial Reports</td>
                                            <td className="px-6 py-4 text-center"><input type="checkbox" defaultChecked disabled className="rounded bg-[#16213E] border-white/10 text-indigo-500"/></td>
                                            <td className="px-6 py-4 text-center"><input type="checkbox" defaultChecked className="rounded bg-[#16213E] border-white/10 text-indigo-500"/></td>
                                            <td className="px-6 py-4 text-center"><input type="checkbox" className="rounded bg-[#16213E] border-white/10 text-indigo-500"/></td>
                                        </tr>
                                    </tbody>
                                </table>
                                <div className="pt-6 border-t border-white/5 flex justify-end">
                                    <button type="button" className="px-4 py-2 rounded-lg font-semibold text-sm bg-indigo-600 text-white hover:bg-indigo-500">Save Matrix</button>
                                </div>
                            </div>
                        </div>
                    )}

                    {/* NOTIFICATIONS CONFIG */}
                    {activeTab === 'notifications' && (
                        <div className="glass-card rounded-xl overflow-hidden">
                            <div className="p-6 border-b border-white/5 bg-[#1A1A2E]/35">
                                <h2 className="font-headline text-xl font-bold text-white mb-1">Notifications Configuration</h2>
                                <p className="text-slate-400 text-xs">Enable/disable core system alerts, transactional SMS, and emails.</p>
                            </div>
                            <div className="p-6 space-y-4">
                                <div className="space-y-3">
                                    <div className="flex items-center justify-between p-3 bg-[#1A1A2E]/50 border border-white/5 rounded-lg">
                                        <div>
                                            <p className="text-xs font-bold text-white">Transactional Admissions Email</p>
                                            <p className="text-[10px] text-slate-500">Send confirmation email to students upon registration</p>
                                        </div>
                                        <input type="checkbox" defaultChecked className="rounded bg-[#16213E] border-white/10 text-indigo-500"/>
                                    </div>
                                    <div className="flex items-center justify-between p-3 bg-[#1A1A2E]/50 border border-white/5 rounded-lg">
                                        <div>
                                            <p className="text-xs font-bold text-white">Fee Dues SMS Alerts</p>
                                            <p className="text-[10px] text-slate-500">Automated SMS reminder on unpaid installments</p>
                                        </div>
                                        <input type="checkbox" defaultChecked className="rounded bg-[#16213E] border-white/10 text-indigo-500"/>
                                    </div>
                                </div>
                                <div className="pt-6 border-t border-white/5 flex justify-end">
                                    <button type="button" className="px-4 py-2 rounded-lg font-semibold text-sm bg-indigo-600 text-white hover:bg-indigo-500">Save Configuration</button>
                                </div>
                            </div>
                        </div>
                    )}

                    {/* API INTEGRATIONS */}
                    {activeTab === 'api' && (
                        <div className="glass-card rounded-xl overflow-hidden">
                            <div className="p-6 border-b border-white/5 bg-[#1A1A2E]/35">
                                <h2 className="font-headline text-xl font-bold text-white mb-1">API Integrations</h2>
                                <p className="text-slate-400 text-xs">Configure third-party payment gateways, SMS gateways, and cloud storage.</p>
                            </div>
                            <div className="p-6 space-y-4">
                                <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label className="block text-xs uppercase tracking-wider text-slate-300 font-bold mb-2">Payment Gateway Public Key (Stripe)</label>
                                        <input type="text" defaultValue="pk_test_51N8x..." className="w-full bg-[#16213E] border border-white/15 rounded-lg px-3.5 py-2.5 text-sm text-white font-mono focus:outline-none focus:border-indigo-500/50 focus:ring-1 focus:ring-indigo-500/50 transition-all"/>
                                    </div>
                                    <div>
                                        <label className="block text-xs uppercase tracking-wider text-slate-300 font-bold mb-2">SMS Gateway API Key (Msg91)</label>
                                        <input type="password" defaultValue="1234567890abcdef" className="w-full bg-[#16213E] border border-white/15 rounded-lg px-3.5 py-2.5 text-sm text-white font-mono focus:outline-none focus:border-indigo-500/50 focus:ring-1 focus:ring-indigo-500/50 transition-all"/>
                                    </div>
                                </div>
                                <div className="pt-6 border-t border-white/10 flex justify-end">
                                    <button type="button" className="px-5 py-2.5 rounded-lg font-bold text-sm bg-indigo-600 text-white hover:bg-indigo-500 shadow-lg shadow-indigo-500/20">Save Credentials</button>
                                </div>
                            </div>
                        </div>
                    )}

                    {/* AI SETTINGS */}
                    {activeTab === 'ai' && (
                        <div className="glass-card rounded-xl overflow-hidden">
                            <div className="p-6 border-b border-white/5 bg-[#1A1A2E]/35">
                                <h2 className="font-headline text-xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-indigo-400 flex items-center gap-2">Gemini AI Engine Settings</h2>
                                <p className="text-slate-400 text-xs">Configure model engines, parameters, and key validations.</p>
                            </div>
                            <div className="p-6 space-y-4">
                                <div>
                                    <label className="block text-xs uppercase tracking-wider text-slate-300 font-bold mb-2">Gemini API Key</label>
                                    <input type="password" defaultValue="••••••••••••••••" className="w-full bg-[#16213E] border border-white/15 rounded-lg px-3.5 py-2.5 text-sm text-white font-mono focus:outline-none focus:border-purple-500/50 focus:ring-1 focus:ring-purple-500/50 transition-all"/>
                                </div>
                                <div>
                                    <label className="block text-xs uppercase tracking-wider text-slate-300 font-bold mb-2">AI Engine Prompt Context</label>
                                    <textarea className="w-full bg-[#16213E] border border-white/15 rounded-lg px-3.5 py-2.5 text-sm text-white resize-none focus:outline-none focus:border-purple-500/50 focus:ring-1 focus:ring-purple-500/50 transition-all" rows="3" defaultValue="You are Creatix ERP Virtual AI Assistant. Assist teachers with grading guidelines, student notes creation, and course outlines..."></textarea>
                                </div>
                                <div className="pt-6 border-t border-white/10 flex justify-end">
                                    <button type="button" className="px-5 py-2.5 rounded-lg font-bold text-sm bg-purple-600 text-white hover:bg-purple-500 shadow-lg shadow-purple-500/20">Save AI Configuration</button>
                                </div>
                            </div>
                        </div>
                    )}

                    {/* SECURITY */}
                    {activeTab === 'security' && (
                        <div className="glass-card rounded-xl overflow-hidden">
                            <div className="p-6 border-b border-white/5 bg-[#1A1A2E]/35">
                                <h2 className="font-headline text-xl font-bold text-white mb-1">Security &amp; Privacy</h2>
                                <p className="text-slate-400 text-xs">Configure login policies, session durations, and multi-factor credentials.</p>
                            </div>
                            <div className="p-6 space-y-4">
                                <div className="flex items-center justify-between p-3 bg-[#1A1A2E]/50 border border-white/5 rounded-lg">
                                    <div>
                                        <p className="text-xs font-bold text-white">Enforce Multi-Factor Authentication (MFA)</p>
                                        <p className="text-[10px] text-slate-500">Require all Admin and Director profiles to authenticate via TOTP</p>
                                    </div>
                                    <input type="checkbox" className="rounded bg-[#16213E] border-white/10 text-indigo-500"/>
                                </div>
                                <div className="pt-6 border-t border-white/5 flex justify-end">
                                    <button type="button" className="px-4 py-2 rounded-lg font-semibold text-sm bg-indigo-600 text-white hover:bg-indigo-500">Save Policy</button>
                                </div>
                            </div>
                        </div>
                    )}

                    {/* BRANCH CONFIG */}
                    {activeTab === 'branch' && (
                        <div className="glass-card rounded-xl overflow-hidden">
                            <div className="p-6 border-b border-white/5 bg-[#1A1A2E]/35 flex justify-between items-center">
                                <div>
                                    <h2 className="font-headline text-xl font-bold text-white mb-1">Institute Branch Mappings</h2>
                                    <p className="text-slate-400 text-xs">Map database transactions and user groups across branches.</p>
                                </div>
                                <Link href="/admin/branches" className="flex items-center gap-1.5 px-3 py-1.5 bg-indigo-600 text-white text-xs font-bold rounded-lg hover:bg-indigo-500">Manage Branches</Link>
                            </div>
                            <div className="p-6 space-y-4">
                                <div className="p-3 bg-[#1A1A2E]/50 border border-white/5 rounded-lg flex justify-between items-center">
                                    <div>
                                        <p className="text-xs font-bold text-white">Mumbai Corporate Campus</p>
                                        <p className="text-[10px] text-slate-400">Andheri West, Mumbai | Active</p>
                                    </div>
                                    <span className="text-emerald-400 text-[10px] font-bold border border-emerald-500/20 bg-emerald-500/10 px-2.5 py-0.5 rounded-full">Primary</span>
                                </div>
                            </div>
                        </div>
                    )}
                </div>
            </div>
        </AdminLayout>
    );
}
