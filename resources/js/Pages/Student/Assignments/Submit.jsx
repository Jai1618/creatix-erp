import React, { useState } from 'react';
import StudentLayout from '@/Layouts/StudentLayout';
import { Link } from '@inertiajs/react';

export default function SubmitAssignment() {
    const [selectedAssignment, setSelectedAssignment] = useState('1');
    const [githubUrl, setGithubUrl] = useState('');
    const [liveUrl, setLiveUrl] = useState('');
    const [remarks, setRemarks] = useState('');
    const [fileName, setFileName] = useState('');
    const [isSubmitting, setIsSubmitting] = useState(false);
    const [isSuccess, setIsSuccess] = useState(false);

    const handleFileChange = (e) => {
        if (e.target.files && e.target.files[0]) {
            setFileName(e.target.files[0].name);
        }
    };

    const handleSubmit = (e) => {
        e.preventDefault();
        setIsSubmitting(true);
        setTimeout(() => {
            setIsSubmitting(false);
            setIsSuccess(true);
        }, 1200);
    };

    return (
        <StudentLayout activePage="assignments.submit" pageTitle="Submit Project / Assignment">
            <div className="space-y-8 pb-8 max-w-4xl mx-auto w-full">
                {/* Header */}
                <div className="p-6 sm:p-7 rounded-2xl bg-gradient-to-r from-[#0F172A] via-[#1E293B] to-[#0F172A] border border-slate-700/80 shadow-lg flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <div className="flex items-center gap-2 mb-1.5">
                            <span className="text-indigo-400 text-xs font-bold uppercase tracking-wider font-mono">PORTAL UPLOADER</span>
                            <span className="text-slate-600 text-xs">•</span>
                            <span className="text-slate-300 text-xs">Direct Evaluation Engine</span>
                        </div>
                        <h2 className="text-2xl sm:text-3xl font-headline font-black text-white tracking-tight">Assignment Submission Portal</h2>
                        <p className="text-slate-300 text-xs sm:text-sm mt-1">Submit source code, Git repository links, and build artifacts for grading.</p>
                    </div>

                    <Link 
                        href="/student/assignments" 
                        className="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-bold text-xs border border-slate-700 flex items-center gap-2 transition-all shrink-0"
                    >
                        <span className="material-symbols-outlined text-[18px]">list_alt</span>
                        Back to All Tasks
                    </Link>
                </div>

                {isSuccess ? (
                    <div className="bg-[#0F172A] border border-emerald-500/50 rounded-2xl p-8 sm:p-12 shadow-2xl text-center space-y-5 animate-in zoom-in-95 duration-200">
                        <div className="w-16 h-16 rounded-full bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 flex items-center justify-center mx-auto shadow-lg shadow-emerald-500/20">
                            <span className="material-symbols-outlined text-3xl">check_circle</span>
                        </div>
                        <div className="space-y-2">
                            <h3 className="text-2xl font-headline font-black text-white">Assignment Submitted Successfully!</h3>
                            <p className="text-slate-300 text-sm max-w-md mx-auto">
                                Your submission has been securely recorded with timestamp and assigned to the faculty for review.
                            </p>
                        </div>
                        <div className="p-4 rounded-xl bg-slate-800/80 border border-slate-700 max-w-sm mx-auto text-xs text-left space-y-1 font-mono">
                            <div className="flex justify-between text-slate-400">
                                <span>Tracking ID:</span>
                                <span className="text-indigo-400 font-bold">SUB-2026-8891</span>
                            </div>
                            <div className="flex justify-between text-slate-400">
                                <span>Status:</span>
                                <span className="text-emerald-400 font-bold">Under Review</span>
                            </div>
                        </div>
                        <div className="flex justify-center gap-3 pt-4">
                            <Link 
                                href="/student/assignments" 
                                className="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs shadow-lg shadow-indigo-600/30 transition-all"
                            >
                                Return to Assignments
                            </Link>
                            <button 
                                onClick={() => { setIsSuccess(false); setGithubUrl(''); setLiveUrl(''); setRemarks(''); setFileName(''); }}
                                className="px-6 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-bold"
                            >
                                Submit Another Task
                            </button>
                        </div>
                    </div>
                ) : (
                    <form onSubmit={handleSubmit} className="bg-[#0F172A] border border-slate-700/80 rounded-2xl p-6 sm:p-8 shadow-lg space-y-6">
                        <div className="border-b border-slate-800 pb-4">
                            <h3 className="font-headline font-bold text-white text-base">Select Assessment & Upload Deliverables</h3>
                            <p className="text-xs text-slate-400 mt-0.5">Please ensure all URLs are public and code builds without errors.</p>
                        </div>

                        <div className="space-y-5">
                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Assignment Topic *</label>
                                <select 
                                    value={selectedAssignment}
                                    onChange={(e) => setSelectedAssignment(e.target.value)}
                                    className="w-full bg-slate-800 border border-slate-700 focus:border-indigo-500 rounded-xl px-4 py-2.5 text-sm text-white font-medium outline-none"
                                >
                                    <option value="1">HTML Responsive Developer Portfolio (CS-101) · Due: 28 Aug 2026</option>
                                    <option value="2">React Custom Hooks & Global State Machine (CS-201) · Due: 02 Sep 2026</option>
                                    <option value="3">RESTful Product API with Express (CS-202) · Due: 05 Sep 2026</option>
                                </select>
                            </div>

                            <div className="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">GitHub / GitLab Repository URL *</label>
                                    <div className="relative">
                                        <span className="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">code</span>
                                        <input 
                                            type="url" 
                                            required
                                            placeholder="https://github.com/username/project-repo"
                                            value={githubUrl}
                                            onChange={(e) => setGithubUrl(e.target.value)}
                                            className="w-full bg-slate-800 border border-slate-700 focus:border-indigo-500 rounded-xl pl-10 pr-4 py-2.5 text-sm text-white outline-none"
                                        />
                                    </div>
                                </div>

                                <div>
                                    <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Live Deployed URL (Optional)</label>
                                    <div className="relative">
                                        <span className="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">language</span>
                                        <input 
                                            type="url" 
                                            placeholder="https://my-project.vercel.app"
                                            value={liveUrl}
                                            onChange={(e) => setLiveUrl(e.target.value)}
                                            className="w-full bg-slate-800 border border-slate-700 focus:border-indigo-500 rounded-xl pl-10 pr-4 py-2.5 text-sm text-white outline-none"
                                        />
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Upload Archive / Documentation (.ZIP / .PDF)</label>
                                <div className="p-6 rounded-2xl border-2 border-dashed border-slate-700 hover:border-indigo-500 bg-slate-800/40 text-center space-y-2 cursor-pointer transition-colors relative">
                                    <input 
                                        type="file" 
                                        accept=".zip,.rar,.pdf,.tar.gz"
                                        onChange={handleFileChange}
                                        className="absolute inset-0 opacity-0 cursor-pointer w-full h-full"
                                    />
                                    <span className="material-symbols-outlined text-indigo-400 text-3xl">cloud_upload</span>
                                    <div className="text-xs font-bold text-white">
                                        {fileName ? `Selected: ${fileName}` : 'Drag and drop project zip file, or Browse Computer'}
                                    </div>
                                    <div className="text-[10px] text-slate-400">Supported formats: .ZIP, .RAR, .PDF (Max file size: 25MB)</div>
                                </div>
                            </div>

                            <div>
                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Student Notes & Technical Highlights</label>
                                <textarea 
                                    rows="3"
                                    placeholder="Explain how you approached the challenge, key features implemented, or instructions for running the code..."
                                    value={remarks}
                                    onChange={(e) => setRemarks(e.target.value)}
                                    className="w-full bg-slate-800 border border-slate-700 focus:border-indigo-500 rounded-xl p-3.5 text-sm text-white outline-none"
                                />
                            </div>
                        </div>

                        <div className="flex items-center justify-between pt-4 border-t border-slate-800">
                            <span className="text-xs text-slate-400">Submission will be signed with your student token.</span>
                            <button 
                                type="submit"
                                disabled={isSubmitting}
                                className="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-sm shadow-lg shadow-indigo-600/30 transition-all flex items-center gap-2 disabled:opacity-50"
                            >
                                {isSubmitting ? (
                                    <>
                                        <span className="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></span>
                                        Uploading Submission...
                                    </>
                                ) : (
                                    <>
                                        <span className="material-symbols-outlined text-[18px]">send</span>
                                        Confirm & Submit Now
                                    </>
                                )}
                            </button>
                        </div>
                    </form>
                )}
            </div>
        </StudentLayout>
    );
}
