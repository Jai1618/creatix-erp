import React, { useState } from 'react';
import { Head, usePage, router } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import { CheckCircle2, Save, Sparkles, Phone, Globe, SlidersHorizontal, Search, Shield } from 'lucide-react';

export default function SiteSettings({ settingsGroups = {} }) {
    const { props: { flash } } = usePage();
    const [activeTab, setActiveTab] = useState('stats');
    const [isLoading, setIsLoading] = useState(false);

    // Flatten or group settings into an editable dictionary
    // settingsGroups: { stats: [ { id, key, value, type, label, description }, ... ], contact: [...], ... }
    const [formValues, setFormValues] = useState(() => {
        const initial = {};
        Object.values(settingsGroups).forEach(groupArray => {
            groupArray.forEach(item => {
                initial[item.key] = item.value || '';
            });
        });
        return initial;
    });

    const handleInputChange = (key, val) => {
        setFormValues(prev => ({
            ...prev,
            [key]: val,
        }));
    };

    const handleSubmit = (e) => {
        e.preventDefault();
        setIsLoading(true);
        router.post(route('admin.website.settings.update'), { settings: formValues }, {
            onFinish: () => setIsLoading(false),
            preserveScroll: true,
        });
    };

    const tabs = [
        { id: 'stats', label: 'Stats & Metrics', icon: Sparkles, desc: 'Key figures displayed on hero counters & impact sections' },
        { id: 'contact', label: 'Contact & Inquiries', icon: Phone, desc: 'Public contact info, email addresses & WhatsApp line' },
        { id: 'social', label: 'Social Media', icon: Globe, desc: 'Social channels and public profiles' },
        { id: 'general', label: 'General Info', icon: SlidersHorizontal, desc: 'Institute name, branding tagline and identity' },
        { id: 'seo', label: 'SEO & Metadata', icon: Search, desc: 'Search engine optimization tags and descriptions' },
    ];

    const currentItems = settingsGroups[activeTab] || [];

    return (
        <AdminLayout activePage="website" pageTitle="Website Settings">
            <Head title="Website Settings — Creatix ERP" />

            {/* Flash Message */}
            {flash?.success && (
                <div className="mb-6 px-4 py-3 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-sm flex items-center gap-2">
                    <CheckCircle2 className="w-4 h-4" />
                    <span>{flash.success}</span>
                </div>
            )}

            {/* Header */}
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                <div>
                    <h1 className="text-2xl font-bold text-white font-headline">Website Site Settings</h1>
                    <p className="text-slate-400 text-sm mt-1">Manage global metrics, social links, SEO tags, and institute contact parameters in real-time.</p>
                </div>
                <button
                    onClick={handleSubmit}
                    disabled={isLoading}
                    className="flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-semibold text-sm rounded-xl shadow-lg shadow-indigo-600/20 transition-all disabled:opacity-50"
                >
                    <Save className="w-4 h-4" />
                    {isLoading ? 'Saving Changes...' : 'Save All Settings'}
                </button>
            </div>

            <div className="flex flex-col lg:flex-row gap-6 items-start">
                {/* Navigation Tabs */}
                <div className="w-full lg:w-72 shrink-0 glass-card rounded-2xl p-2.5 space-y-1.5 sticky top-24">
                    {tabs.map((tab) => {
                        const Icon = tab.icon;
                        const isActive = activeTab === tab.id;
                        return (
                            <button
                                key={tab.id}
                                onClick={() => setActiveTab(tab.id)}
                                className={`w-full flex items-center gap-3 px-4 py-3 rounded-xl text-left transition-all ${
                                    isActive
                                        ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30'
                                        : 'text-slate-400 hover:text-white hover:bg-white/5'
                                }`}
                            >
                                <Icon className={`w-4 h-4 ${isActive ? 'text-white' : 'text-indigo-400'}`} />
                                <span className="font-semibold text-sm">{tab.label}</span>
                            </button>
                        );
                    })}
                </div>

                {/* Main Settings Form Panel */}
                <div className="flex-1 w-full">
                    <form onSubmit={handleSubmit} className="glass-card rounded-2xl p-6 lg:p-8 space-y-6">
                        <div className="border-b border-white/5 pb-4">
                            <h2 className="text-xl font-bold text-white capitalize">{tabs.find(t => t.id === activeTab)?.label}</h2>
                            <p className="text-slate-400 text-xs mt-1">{tabs.find(t => t.id === activeTab)?.desc}</p>
                        </div>

                        {currentItems.length === 0 ? (
                            <p className="text-slate-500 text-sm py-4">No configuration items defined in this group.</p>
                        ) : (
                            <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                                {currentItems.map((item) => {
                                    const isFullWidth = item.type === 'text' && (item.key.includes('description') || item.key.includes('address'));
                                    return (
                                        <div key={item.key} className={isFullWidth ? 'md:col-span-2 space-y-2' : 'space-y-2'}>
                                            <div className="flex items-center justify-between">
                                                <label className="text-xs font-semibold text-slate-300 uppercase tracking-wider">
                                                    {item.label}
                                                </label>
                                                <span className="text-[10px] text-slate-500 font-mono bg-white/5 px-2 py-0.5 rounded">
                                                    {item.key}
                                                </span>
                                            </div>

                                            {isFullWidth ? (
                                                <textarea
                                                    rows={3}
                                                    value={formValues[item.key] || ''}
                                                    onChange={(e) => handleInputChange(item.key, e.target.value)}
                                                    className="w-full bg-[#13192B] border border-white/10 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors"
                                                    placeholder={`Enter ${item.label.toLowerCase()}...`}
                                                />
                                            ) : (
                                                <input
                                                    type="text"
                                                    value={formValues[item.key] || ''}
                                                    onChange={(e) => handleInputChange(item.key, e.target.value)}
                                                    className="w-full bg-[#13192B] border border-white/10 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500 transition-colors"
                                                    placeholder={`Enter ${item.label.toLowerCase()}...`}
                                                />
                                            )}

                                            {item.description && (
                                                <p className="text-[11px] text-slate-400">{item.description}</p>
                                            )}
                                        </div>
                                    );
                                })}
                            </div>
                        )}

                        <div className="pt-6 border-t border-white/5 flex items-center justify-end">
                            <button
                                type="submit"
                                disabled={isLoading}
                                className="flex items-center gap-2 px-6 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-sm rounded-xl transition-all shadow-lg shadow-indigo-600/20 disabled:opacity-50"
                            >
                                <Save className="w-4 h-4" />
                                {isLoading ? 'Saving...' : 'Save All Changes'}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </AdminLayout>
    );
}
