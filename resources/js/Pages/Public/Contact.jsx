import React, { useState } from 'react';
import { Head } from '@inertiajs/react';
import PublicLayout from '@/Layouts/PublicLayout';
import { 
    MapPin, 
    Phone, 
    Mail, 
    Sparkles, 
    Send, 
    CheckCircle2, 
    Building2, 
    Clock, 
    Globe, 
    MessageSquare 
} from 'lucide-react';

export default function Contact({ branches = [], siteContact = {} }) {
    const [submitted, setSubmitted] = useState(false);
    const [formData, setFormData] = useState({
        name: '',
        email: '',
        phone: '',
        course_name: 'General Inquiry',
        message: ''
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        fetch('/inquiry', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
            },
            body: JSON.stringify(formData)
        }).catch(() => {});
        setSubmitted(true);
    };

    return (
        <PublicLayout>
            <Head title="Campuses & Contact Us | Creatix Institute" />

            {/* Header */}
            <section className="relative py-20 bg-[#FFF5F5] dark:bg-[#0B0E14] border-b border-red-500/15 overflow-hidden">
                <div className="absolute top-0 right-1/4 w-96 h-96 bg-red-600/10 rounded-full blur-3xl pointer-events-none"></div>

                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                    <div className="max-w-3xl space-y-4">
                        <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold text-[#DE2027] bg-red-600/15 border border-red-500/25">
                            <Sparkles className="w-3.5 h-3.5 text-[#FACC15]" /> 24/7 Admissions Helpline
                        </span>
                        <h1 className="font-headline font-black text-4xl sm:text-5xl text-slate-900 dark:text-white tracking-tight leading-tight">
                            Get in Touch with Our Academic Advisors
                        </h1>
                        <p className="text-base text-slate-600 dark:text-slate-300 leading-relaxed">
                            Have questions about batches, curriculum, fees, or want to schedule a campus tour at Mansarovar or Pratap Nagar? Reach out today.
                        </p>
                    </div>
                </div>
            </section>

            {/* Contact Details & Form */}
            <section className="py-16 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
                <div className="grid grid-cols-1 lg:grid-cols-12 gap-12">
                    
                    {/* Left Info Column */}
                    <div className="lg:col-span-5 space-y-8">
                        <div className="rounded-2xl p-8 border border-red-500/15 dark:border-white/10 bg-white dark:bg-[#141824] space-y-6 shadow-sm">
                            <h3 className="font-headline font-bold text-2xl text-slate-900 dark:text-white">Jaipur Campuses</h3>
                            
                            <div className="space-y-6">
                                {branches && branches.length > 0 ? (
                                    branches.map((branch, idx) => (
                                        <div key={branch.id || idx} className="flex items-start gap-4">
                                            <div className="w-10 h-10 rounded-xl bg-red-600/10 border border-red-500/30 text-[#DE2027] flex items-center justify-center shrink-0">
                                                <MapPin className="w-5 h-5" />
                                            </div>
                                            <div className="space-y-1">
                                                <h4 className="font-headline font-bold text-base text-slate-900 dark:text-white">{branch.name}</h4>
                                                <p className="text-xs text-slate-500">{branch.address || branch.city || 'Jaipur Tech Campus'}</p>
                                                {branch.phone && <p className="text-xs text-[#DE2027] font-mono font-semibold">{branch.phone}</p>}
                                            </div>
                                        </div>
                                    ))
                                ) : (
                                    <>
                                        <div className="flex items-start gap-4">
                                            <div className="w-10 h-10 rounded-xl bg-red-600/10 border border-red-500/30 text-[#DE2027] flex items-center justify-center shrink-0">
                                                <MapPin className="w-5 h-5" />
                                            </div>
                                            <div className="space-y-1">
                                                <h4 className="font-headline font-bold text-base text-slate-900 dark:text-white">Mansarovar Campus (Jaipur)</h4>
                                                <p className="text-xs text-slate-500">Madhyam Marg, Mansarovar, Jaipur, Rajasthan 302020</p>
                                                <p className="text-xs text-[#DE2027] font-mono font-semibold">+91 88548 00811</p>
                                            </div>
                                        </div>

                                        <div className="flex items-start gap-4">
                                            <div className="w-10 h-10 rounded-xl bg-[#FACC15]/20 border border-[#FACC15]/40 text-[#DE2027] flex items-center justify-center shrink-0">
                                                <MapPin className="w-5 h-5" />
                                            </div>
                                            <div className="space-y-1">
                                                <h4 className="font-headline font-bold text-base text-slate-900 dark:text-white">Pratap Nagar Campus (Jaipur)</h4>
                                                <p className="text-xs text-slate-500">Near Haldi Ghati Marg, Pratap Nagar, Jaipur, Rajasthan 302033</p>
                                                <p className="text-xs text-[#DE2027] font-mono font-semibold">+91 88548 00811</p>
                                            </div>
                                        </div>
                                    </>
                                )}

                                <div className="flex items-start gap-4 border-t border-slate-100 dark:border-white/8 pt-4">
                                    <div className="w-10 h-10 rounded-xl bg-red-600/10 border border-red-500/30 text-[#DE2027] flex items-center justify-center shrink-0">
                                        <Mail className="w-5 h-5" />
                                    </div>
                                    <div className="space-y-1">
                                        <h4 className="font-headline font-bold text-base text-slate-900 dark:text-white">Admissions & Support Email</h4>
                                        <p className="text-xs text-slate-600 dark:text-slate-300 font-mono">{siteContact.contact_email || 'info@creatix-institute.com'}</p>
                                        <p className="text-xs text-[#DE2027] font-mono font-semibold">Tel: {siteContact.contact_phone || '+91 88548 00811'}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {/* Right Form Column */}
                    <div className="lg:col-span-7">
                        <div className="rounded-2xl p-8 border border-red-500/15 dark:border-white/10 bg-white dark:bg-[#141824] shadow-xl">
                            {submitted ? (
                                <div className="text-center py-12 space-y-4">
                                    <div className="w-16 h-16 rounded-full bg-emerald-500/20 text-emerald-500 mx-auto flex items-center justify-center border border-emerald-500/40">
                                        <CheckCircle2 className="w-8 h-8" />
                                    </div>
                                    <h3 className="font-headline font-bold text-2xl text-slate-900 dark:text-white">Message Sent Successfully!</h3>
                                    <p className="text-sm text-slate-600 dark:text-slate-300 max-w-sm mx-auto">
                                        Thank you, <strong>{formData.name}</strong>. Our academic counselor will call you back shortly.
                                    </p>
                                </div>
                            ) : (
                                <form onSubmit={handleSubmit} className="space-y-4">
                                    <h3 className="font-headline font-bold text-2xl text-slate-900 dark:text-white mb-2">Send an Inquiry / Message</h3>
                                    
                                    <div>
                                        <label className="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Your Full Name *</label>
                                        <input 
                                            required
                                            type="text" 
                                            value={formData.name}
                                            onChange={e => setFormData({ ...formData, name: e.target.value })}
                                            placeholder="e.g. Rahul Sharma" 
                                            className="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-white/15 focus:border-[#DE2027] text-sm text-slate-900 dark:text-white placeholder-slate-400 outline-none" 
                                        />
                                    </div>

                                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div>
                                            <label className="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Email Address *</label>
                                            <input 
                                                required
                                                type="email" 
                                                value={formData.email}
                                                onChange={e => setFormData({ ...formData, email: e.target.value })}
                                                placeholder="rahul@example.com" 
                                                className="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-white/15 focus:border-[#DE2027] text-sm text-slate-900 dark:text-white placeholder-slate-400 outline-none" 
                                            />
                                        </div>
                                        <div>
                                            <label className="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Phone Number *</label>
                                            <input 
                                                required
                                                type="tel" 
                                                value={formData.phone}
                                                onChange={e => setFormData({ ...formData, phone: e.target.value })}
                                                placeholder="+91 88548 00811" 
                                                className="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-white/15 focus:border-[#DE2027] text-sm text-slate-900 dark:text-white placeholder-slate-400 outline-none" 
                                            />
                                        </div>
                                    </div>

                                    <div>
                                        <label className="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Your Message or Questions</label>
                                        <textarea 
                                            rows="4"
                                            value={formData.message}
                                            onChange={e => setFormData({ ...formData, message: e.target.value })}
                                            placeholder="Tell us about the courses you're interested in..." 
                                            className="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-white/15 focus:border-[#DE2027] text-sm text-slate-900 dark:text-white placeholder-slate-400 outline-none" 
                                        ></textarea>
                                    </div>

                                    <button 
                                        type="submit"
                                        className="w-full py-3.5 rounded-xl bg-[#DE2027] hover:bg-[#BE1218] font-bold text-sm text-white shadow-xl shadow-red-600/30 flex items-center justify-center gap-2 transition-all"
                                    >
                                        <Send className="w-4 h-4 text-[#FACC15]" />
                                        <span>Submit Inquiry</span>
                                    </button>
                                </form>
                            )}
                        </div>
                    </div>

                </div>
            </section>

        </PublicLayout>
    );
}
