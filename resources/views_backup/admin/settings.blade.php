@extends('admin.layout')
@section('title', 'Settings & Configuration')
@php $activePage = 'settings'; $pageTitle = 'Settings & Configuration'; @endphp
@section('content')
<div x-data="{ activeTab: 'general' }" class="flex flex-col lg:flex-row gap-6 items-start">
    <!-- LEFT COLUMN: Categories Navigation -->
    <div class="w-full lg:w-1/4 shrink-0 glass-card rounded-xl p-2 sticky top-24 z-10">
        <ul class="space-y-1">
            <li>
                <button @click="activeTab = 'general'" :class="activeTab === 'general' ? 'bg-primary/10 text-primary border-primary/20 shadow-[0_0_10px_rgba(99,102,241,0.1)]' : 'text-slate-400 hover:text-white hover:bg-white/5'" class="w-full flex items-center gap-3 px-4 py-3 rounded-lg border border-transparent transition-all text-left">
                    <span class="material-symbols-outlined text-[20px]" :class="activeTab === 'general' && 'fill'">settings</span>
                    <span class="font-semibold text-sm">General Settings</span>
                </button>
            </li>
            <li>
                <button @click="activeTab = 'branding'" :class="activeTab === 'branding' ? 'bg-primary/10 text-primary border-primary/20 shadow-[0_0_10px_rgba(99,102,241,0.1)]' : 'text-slate-400 hover:text-white hover:bg-white/5'" class="w-full flex items-center gap-3 px-4 py-3 rounded-lg border border-transparent transition-all text-left">
                    <span class="material-symbols-outlined text-[20px]" :class="activeTab === 'branding' && 'fill'">palette</span>
                    <span class="font-semibold text-sm">Branding</span>
                </button>
            </li>
            <li>
                <button @click="activeTab = 'roles'" :class="activeTab === 'roles' ? 'bg-primary/10 text-primary border-primary/20 shadow-[0_0_10px_rgba(99,102,241,0.1)]' : 'text-slate-400 hover:text-white hover:bg-white/5'" class="w-full flex items-center gap-3 px-4 py-3 rounded-lg border border-transparent transition-all text-left">
                    <span class="material-symbols-outlined text-[20px]" :class="activeTab === 'roles' && 'fill'">group</span>
                    <span class="font-semibold text-sm">User &amp; Roles</span>
                </button>
            </li>
            <li>
                <button @click="activeTab = 'permissions'" :class="activeTab === 'permissions' ? 'bg-primary/10 text-primary border-primary/20 shadow-[0_0_10px_rgba(99,102,241,0.1)]' : 'text-slate-400 hover:text-white hover:bg-white/5'" class="w-full flex items-center gap-3 px-4 py-3 rounded-lg border border-transparent transition-all text-left">
                    <span class="material-symbols-outlined text-[20px]" :class="activeTab === 'permissions' && 'fill'">key</span>
                    <span class="font-semibold text-sm">Permissions</span>
                </button>
            </li>
            <li>
                <button @click="activeTab = 'notifications'" :class="activeTab === 'notifications' ? 'bg-primary/10 text-primary border-primary/20 shadow-[0_0_10px_rgba(99,102,241,0.1)]' : 'text-slate-400 hover:text-white hover:bg-white/5'" class="w-full flex items-center gap-3 px-4 py-3 rounded-lg border border-transparent transition-all text-left">
                    <span class="material-symbols-outlined text-[20px]" :class="activeTab === 'notifications' && 'fill'">notifications</span>
                    <span class="font-semibold text-sm">Notifications Config</span>
                </button>
            </li>
            <li>
                <button @click="activeTab = 'api'" :class="activeTab === 'api' ? 'bg-primary/10 text-primary border-primary/20 shadow-[0_0_10px_rgba(99,102,241,0.1)]' : 'text-slate-400 hover:text-white hover:bg-white/5'" class="w-full flex items-center gap-3 px-4 py-3 rounded-lg border border-transparent transition-all text-left">
                    <span class="material-symbols-outlined text-[20px]" :class="activeTab === 'api' && 'fill'">api</span>
                    <span class="font-semibold text-sm">API Integrations</span>
                </button>
            </li>
            <li>
                <button @click="activeTab = 'ai'" :class="activeTab === 'ai' ? 'bg-primary/10 text-primary border-primary/20 shadow-[0_0_10px_rgba(99,102,241,0.1)]' : 'text-slate-400 hover:text-white hover:bg-white/5'" class="w-full flex items-center gap-3 px-4 py-3 rounded-lg border border-transparent transition-all text-left">
                    <span class="material-symbols-outlined text-[20px] text-secondary" :class="activeTab === 'ai' && 'fill'">smart_toy</span>
                    <span class="font-semibold text-sm text-transparent bg-clip-text bg-gradient-to-r from-secondary to-indigo-400">AI Settings</span>
                </button>
            </li>
            <li>
                <button @click="activeTab = 'security'" :class="activeTab === 'security' ? 'bg-primary/10 text-primary border-primary/20 shadow-[0_0_10px_rgba(99,102,241,0.1)]' : 'text-slate-400 hover:text-white hover:bg-white/5'" class="w-full flex items-center gap-3 px-4 py-3 rounded-lg border border-transparent transition-all text-left">
                    <span class="material-symbols-outlined text-[20px]" :class="activeTab === 'security' && 'fill'">security</span>
                    <span class="font-semibold text-sm">Security</span>
                </button>
            </li>
            <li>
                <button @click="activeTab = 'branch'" :class="activeTab === 'branch' ? 'bg-primary/10 text-primary border-primary/20 shadow-[0_0_10px_rgba(99,102,241,0.1)]' : 'text-slate-400 hover:text-white hover:bg-white/5'" class="w-full flex items-center gap-3 px-4 py-3 rounded-lg border border-transparent transition-all text-left">
                    <span class="material-symbols-outlined text-[20px]" :class="activeTab === 'branch' && 'fill'">location_city</span>
                    <span class="font-semibold text-sm">Branch Config</span>
                </button>
            </li>
            <li>
                <a href="{{ route('admin.audit') }}" class="w-full flex items-center gap-3 px-4 py-3 rounded-lg text-slate-400 hover:text-white hover:bg-white/5 border border-transparent transition-all">
                    <span class="material-symbols-outlined text-[20px]">assignment</span>
                    <span class="font-semibold text-sm">Audit &amp; Logs</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- RIGHT COLUMN: Content Canvas -->
    <div class="w-full lg:w-3/4 flex flex-col gap-6 pb-24">
        <!-- GENERAL SETTINGS -->
        <div x-show="activeTab === 'general'" class="glass-card rounded-xl overflow-hidden">
            <div class="p-6 border-b border-white/5 bg-surface1/35">
                <h2 class="font-headline text-xl font-bold text-white mb-1">General Settings</h2>
                <p class="text-slate-400 text-xs">Manage your institution's core details and fundamental configurations.</p>
            </div>
            <div class="p-6 space-y-6">
                <!-- Logo Upload -->
                <div class="flex items-start gap-6 pb-6 border-b border-white/5">
                    <div class="w-24 h-24 rounded-xl border-2 border-dashed border-white/20 bg-surface2 flex items-center justify-center flex-col gap-1 cursor-pointer hover:border-primary/50 hover:bg-primary/5 transition-colors group">
                        <span class="material-symbols-outlined text-slate-400 group-hover:text-primary transition-colors">add_photo_alternate</span>
                        <span class="text-[10px] text-slate-500 uppercase tracking-wider font-semibold">Upload</span>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-sm font-semibold text-white mb-1">Institution Logo</h3>
                        <p class="text-xs text-slate-400 mb-3">Recommended size 512x512px, transparent PNG. Max size 2MB.</p>
                        <button type="button" class="px-3 py-1.5 text-xs font-semibold rounded bg-white/5 border border-white/10 text-white hover:bg-white/10 transition-colors">Browse Files</button>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-slate-300 font-bold mb-2">Institution Name</label>
                            <input class="w-full bg-[#16213E] border border-white/15 rounded-lg px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-primary/50 focus:ring-1 focus:ring-primary/50 transition-all" type="text" value="Creatix Global Academy"/>
                        </div>
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-slate-300 font-bold mb-2">Tagline</label>
                            <input class="w-full bg-[#16213E] border border-white/15 rounded-lg px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-primary/50 focus:ring-1 focus:ring-primary/50 transition-all" type="text" value="Empowering Future Leaders"/>
                        </div>
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-slate-300 font-bold mb-2">Website URL</label>
                            <input class="w-full bg-[#16213E] border border-white/15 rounded-lg px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-primary/50 focus:ring-1 focus:ring-primary/50 transition-all" type="url" value="https://creatix.edu"/>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs uppercase tracking-wider text-slate-300 font-bold mb-2">Full Address</label>
                            <textarea class="w-full bg-[#16213E] border border-white/15 rounded-lg px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-primary/50 focus:ring-1 focus:ring-primary/50 transition-all resize-none" rows="3">123 Education Boulevard, Tech Park Sector 5.</textarea>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs uppercase tracking-wider text-slate-300 font-bold mb-2">Timezone</label>
                                <select class="w-full bg-[#16213E] border border-white/15 rounded-lg px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-primary/50 focus:ring-1">
                                    <option>(GMT+05:30) Mumbai, Kolkata</option>
                                    <option>(GMT+00:00) London</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs uppercase tracking-wider text-slate-300 font-bold mb-2">Currency</label>
                                <select class="w-full bg-[#16213E] border border-white/15 rounded-lg px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-primary/50 focus:ring-1">
                                    <option>INR (₹)</option>
                                    <option>USD ($)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="pt-6 border-t border-white/10 flex justify-end gap-3">
                    <button type="button" @click="showToast('Changes cancelled','info')" class="px-4 py-2 rounded-lg font-semibold text-sm border border-white/15 text-white hover:bg-white/5 transition-colors">Cancel</button>
                    <button type="button" @click="showToast('General settings saved successfully!','success')" class="px-5 py-2 rounded-lg font-bold text-sm bg-primary text-white hover:bg-indigo-600 transition-colors shadow-lg shadow-indigo-500/20">Save Configuration</button>
                </div>
            </div>
        </div>

        <!-- BRANDING -->
        <div x-show="activeTab === 'branding'" class="glass-card rounded-xl overflow-hidden" x-cloak>
            <div class="p-6 border-b border-white/5 bg-surface1/35">
                <h2 class="font-headline text-xl font-bold text-white mb-1">Branding Config</h2>
                <p class="text-slate-400 text-xs">Configure institute colors, styling themes, and design layouts.</p>
            </div>
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-slate-300 font-bold mb-2">Primary Theme Color</label>
                        <div class="flex items-center gap-3">
                            <input type="color" value="#6366f1" class="w-10 h-10 bg-transparent border-0 rounded cursor-pointer">
                            <span class="text-sm font-mono text-slate-300">#6366F1 (Indigo)</span>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-slate-300 font-bold mb-2">Accent Theme Color</label>
                        <div class="flex items-center gap-3">
                            <input type="color" value="#06b6d4" class="w-10 h-10 bg-transparent border-0 rounded cursor-pointer">
                            <span class="text-sm font-mono text-slate-300">#06B6D4 (Cyan)</span>
                        </div>
                    </div>
                </div>
                <div class="pt-6 border-t border-white/10 flex justify-end gap-3">
                    <button type="button" @click="showToast('Branding settings saved successfully!','success')" class="px-5 py-2.5 rounded-lg font-bold text-sm bg-primary text-white hover:bg-indigo-600 shadow-lg shadow-indigo-500/20">Save Colors</button>
                </div>
            </div>
        </div>

        <!-- USER & ROLES -->
        <div x-show="activeTab === 'roles'" class="glass-card rounded-xl overflow-hidden" x-cloak>
            <div class="p-6 border-b border-white/5 bg-surface1/35 flex justify-between items-center">
                <div>
                    <h2 class="font-headline text-xl font-bold text-white mb-1">User &amp; Roles</h2>
                    <p class="text-slate-400 text-xs">Configure platform administration users and system privileges.</p>
                </div>
                <button type="button" @click="showToast('Add user modal shown','info')" class="flex items-center gap-1.5 px-3 py-1.5 bg-primary text-white text-xs font-bold rounded-lg hover:bg-indigo-600"><span class="material-symbols-outlined text-sm">person_add</span>Add User</button>
            </div>
            <div class="p-0">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-surface1/30 border-b border-white/5 text-slate-400 font-bold uppercase tracking-wider">
                            <th class="px-6 py-3">Name</th>
                            <th class="px-6 py-3">Email</th>
                            <th class="px-6 py-3">Assigned Role</th>
                            <th class="px-6 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5 text-slate-300">
                        <tr>
                            <td class="px-6 py-4 font-bold text-white">Amit Sharma</td>
                            <td class="px-6 py-4">admin@creatix.edu</td>
                            <td class="px-6 py-4"><span class="px-2 py-0.5 bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 text-[10px] font-bold rounded-full">Super Admin</span></td>
                            <td class="px-6 py-4"><span class="text-emerald-400 font-semibold flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>Active</span></td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 font-bold text-white">Sneha Gupta</td>
                            <td class="px-6 py-4">director@creatix.edu</td>
                            <td class="px-6 py-4"><span class="px-2 py-0.5 bg-violet-500/10 text-violet-400 border border-violet-500/20 text-[10px] font-bold rounded-full">Director</span></td>
                            <td class="px-6 py-4"><span class="text-emerald-400 font-semibold flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>Active</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- PERMISSIONS -->
        <div x-show="activeTab === 'permissions'" class="glass-card rounded-xl overflow-hidden" x-cloak>
            <div class="p-6 border-b border-white/5 bg-surface1/35">
                <h2 class="font-headline text-xl font-bold text-white mb-1">Role Permissions Matrix</h2>
                <p class="text-slate-400 text-xs">Configure granular resource access privileges per user role.</p>
            </div>
            <div class="p-6 space-y-4">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-surface1/30 border-b border-white/5 text-slate-400 font-bold uppercase tracking-wider">
                            <th class="px-6 py-3">Permission Area</th>
                            <th class="px-6 py-3 text-center">Super Admin</th>
                            <th class="px-6 py-3 text-center">Director</th>
                            <th class="px-6 py-3 text-center">Teacher</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5 text-slate-300">
                        <tr>
                            <td class="px-6 py-4 font-bold text-white">Manage CRM Leads</td>
                            <td class="px-6 py-4 text-center"><input type="checkbox" checked disabled class="rounded bg-surface2 border-white/10 text-primary"></td>
                            <td class="px-6 py-4 text-center"><input type="checkbox" checked class="rounded bg-surface2 border-white/10 text-primary"></td>
                            <td class="px-6 py-4 text-center"><input type="checkbox" class="rounded bg-surface2 border-white/10 text-primary"></td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 font-bold text-white">View Financial Reports</td>
                            <td class="px-6 py-4 text-center"><input type="checkbox" checked disabled class="rounded bg-surface2 border-white/10 text-primary"></td>
                            <td class="px-6 py-4 text-center"><input type="checkbox" checked class="rounded bg-surface2 border-white/10 text-primary"></td>
                            <td class="px-6 py-4 text-center"><input type="checkbox" class="rounded bg-surface2 border-white/10 text-primary"></td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 font-bold text-white">Configure Integration Keys</td>
                            <td class="px-6 py-4 text-center"><input type="checkbox" checked disabled class="rounded bg-surface2 border-white/10 text-primary"></td>
                            <td class="px-6 py-4 text-center"><input type="checkbox" class="rounded bg-surface2 border-white/10 text-primary"></td>
                            <td class="px-6 py-4 text-center"><input type="checkbox" class="rounded bg-surface2 border-white/10 text-primary"></td>
                        </tr>
                    </tbody>
                </table>
                <div class="pt-6 border-t border-white/5 flex justify-end">
                    <button type="button" @click="showToast('Role permissions updated successfully!','success')" class="px-4 py-2 rounded-lg font-semibold text-sm bg-primary text-white hover:bg-indigo-600">Save Matrix</button>
                </div>
            </div>
        </div>

        <!-- NOTIFICATIONS CONFIG -->
        <div x-show="activeTab === 'notifications'" class="glass-card rounded-xl overflow-hidden" x-cloak>
            <div class="p-6 border-b border-white/5 bg-surface1/35">
                <h2 class="font-headline text-xl font-bold text-white mb-1">Notifications Configuration</h2>
                <p class="text-slate-400 text-xs">Enable/disable core system alerts, transactional SMS, and emails.</p>
            </div>
            <div class="p-6 space-y-4">
                <div class="space-y-3">
                    <div class="flex items-center justify-between p-3 bg-surface1/50 border border-white/5 rounded-lg">
                        <div>
                            <p class="text-xs font-bold text-white">Transactional Admissions Email</p>
                            <p class="text-[10px] text-slate-500">Send confirmation email to students upon registration</p>
                        </div>
                        <input type="checkbox" checked class="rounded bg-surface2 border-white/10 text-primary">
                    </div>
                    <div class="flex items-center justify-between p-3 bg-surface1/50 border border-white/5 rounded-lg">
                        <div>
                            <p class="text-xs font-bold text-white">Fee Dues SMS Alerts</p>
                            <p class="text-[10px] text-slate-500">Automated SMS reminder on unpaid installments</p>
                        </div>
                        <input type="checkbox" checked class="rounded bg-surface2 border-white/10 text-primary">
                    </div>
                </div>
                <div class="pt-6 border-t border-white/5 flex justify-end">
                    <button type="button" @click="showToast('Notification triggers configured!','success')" class="px-4 py-2 rounded-lg font-semibold text-sm bg-primary text-white hover:bg-indigo-600">Save Configuration</button>
                </div>
            </div>
        </div>

        <!-- API INTEGRATIONS -->
        <div x-show="activeTab === 'api'" class="glass-card rounded-xl overflow-hidden" x-cloak>
            <div class="p-6 border-b border-white/5 bg-surface1/35">
                <h2 class="font-headline text-xl font-bold text-white mb-1">API Integrations</h2>
                <p class="text-slate-400 text-xs">Configure third-party payment gateways, SMS gateways, and cloud storage.</p>
            </div>
            <div class="p-6 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-slate-300 font-bold mb-2">Payment Gateway Public Key (Stripe)</label>
                        <input type="text" value="pk_test_51N8x..." class="w-full bg-[#16213E] border border-white/15 rounded-lg px-3.5 py-2.5 text-sm text-white font-mono focus:outline-none focus:border-primary/50 focus:ring-1 focus:ring-primary/50 transition-all">
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-slate-300 font-bold mb-2">SMS Gateway API Key (Msg91)</label>
                        <input type="password" value="1234567890abcdef" class="w-full bg-[#16213E] border border-white/15 rounded-lg px-3.5 py-2.5 text-sm text-white font-mono focus:outline-none focus:border-primary/50 focus:ring-1 focus:ring-primary/50 transition-all">
                    </div>
                </div>
                <div class="pt-6 border-t border-white/10 flex justify-end">
                    <button type="button" @click="showToast('API gateway tokens stored!','success')" class="px-5 py-2.5 rounded-lg font-bold text-sm bg-primary text-white hover:bg-indigo-600 shadow-lg shadow-indigo-500/20">Save Credentials</button>
                </div>
            </div>
        </div>

        <!-- AI SETTINGS -->
        <div x-show="activeTab === 'ai'" class="glass-card rounded-xl overflow-hidden" x-cloak>
            <div class="p-6 border-b border-white/5 bg-surface1/35">
                <h2 class="font-headline text-xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-secondary to-indigo-400 flex items-center gap-2">Gemini AI Engine Settings</h2>
                <p class="text-slate-400 text-xs">Configure model engines, parameters, and key validations.</p>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-xs uppercase tracking-wider text-slate-300 font-bold mb-2">Gemini API Key</label>
                    <input type="password" value="••••••••••••••••" class="w-full bg-[#16213E] border border-white/15 rounded-lg px-3.5 py-2.5 text-sm text-white font-mono focus:outline-none focus:border-secondary/50 focus:ring-1 focus:ring-secondary/50 transition-all">
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-slate-300 font-bold mb-2">AI Engine Prompt Context</label>
                    <textarea class="w-full bg-[#16213E] border border-white/15 rounded-lg px-3.5 py-2.5 text-sm text-white resize-none focus:outline-none focus:border-secondary/50 focus:ring-1 focus:ring-secondary/50 transition-all" rows="3">You are Creatix ERP Virtual AI Assistant. Assist teachers with grading guidelines, student notes creation, and course outlines...</textarea>
                </div>
                <div class="pt-6 border-t border-white/10 flex justify-end">
                    <button type="button" @click="showToast('Gemini engine config saved!','success')" class="px-5 py-2.5 rounded-lg font-bold text-sm bg-secondary text-white hover:bg-violet-600 shadow-lg shadow-violet-500/20">Save AI Configuration</button>
                </div>
            </div>
        </div>

        <!-- SECURITY -->
        <div x-show="activeTab === 'security'" class="glass-card rounded-xl overflow-hidden" x-cloak>
            <div class="p-6 border-b border-white/5 bg-surface1/35">
                <h2 class="font-headline text-xl font-bold text-white mb-1">Security &amp; Privacy</h2>
                <p class="text-slate-400 text-xs">Configure login policies, session durations, and multi-factor credentials.</p>
            </div>
            <div class="p-6 space-y-4">
                <div class="flex items-center justify-between p-3 bg-surface1/50 border border-white/5 rounded-lg">
                    <div>
                        <p class="text-xs font-bold text-white">Enforce Multi-Factor Authentication (MFA)</p>
                        <p class="text-[10px] text-slate-500">Require all Admin and Director profiles to authenticate via TOTP</p>
                    </div>
                    <input type="checkbox" class="rounded bg-surface2 border-white/10 text-primary">
                </div>
                <div class="pt-6 border-t border-white/5 flex justify-end">
                    <button type="button" @click="showToast('Security policy updated!','success')" class="px-4 py-2 rounded-lg font-semibold text-sm bg-primary text-white hover:bg-indigo-600">Save Policy</button>
                </div>
            </div>
        </div>

        <!-- BRANCH CONFIG -->
        <div x-show="activeTab === 'branch'" class="glass-card rounded-xl overflow-hidden" x-cloak>
            <div class="p-6 border-b border-white/5 bg-surface1/35 flex justify-between items-center">
                <div>
                    <h2 class="font-headline text-xl font-bold text-white mb-1">Institute Branch Mappings</h2>
                    <p class="text-slate-400 text-xs">Map database transactions and user groups across branches.</p>
                </div>
                <a href="{{ route('admin.branches.index') }}" class="flex items-center gap-1.5 px-3 py-1.5 bg-primary text-white text-xs font-bold rounded-lg hover:bg-indigo-600">Manage Branches</a>
            </div>
            <div class="p-6 space-y-4">
                <div class="p-3 bg-surface1/50 border border-white/5 rounded-lg flex justify-between items-center">
                    <div>
                        <p class="text-xs font-bold text-white">Mumbai Corporate Campus</p>
                        <p class="text-[10px] text-slate-400">Andheri West, Mumbai | Active</p>
                    </div>
                    <span class="text-emerald-400 text-[10px] font-bold border border-emerald-500/20 bg-emerald-500/10 px-2.5 py-0.5 rounded-full">Primary</span>
                </div>
                <div class="p-3 bg-surface1/50 border border-white/5 rounded-lg flex justify-between items-center">
                    <div>
                        <p class="text-xs font-bold text-white">Delhi Corporate Campus</p>
                        <p class="text-[10px] text-slate-400">Connaught Place, Delhi | Active</p>
                    </div>
                    <span class="text-slate-400 text-[10px] font-bold border border-white/10 bg-white/5 px-2.5 py-0.5 rounded-full">Secondary</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
