import React, { useState } from 'react';
import { Link } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';

const section1Lessons = [
    { title: 'Introduction to HTML5 structures', dur: '12min', type: 'play_circle', done: true },
    { title: 'CSS3 selectors & layouts', dur: '15min', type: 'play_circle', done: true },
    { title: 'Responsive design & Media queries', dur: '15min', type: 'play_circle', done: true },
];
const section2Lessons = [
    { title: 'JS variables & basic logic flow', dur: '18min', type: 'play_circle', done: false },
    { title: 'DOM manipulation & Event handling', dur: '22min', type: 'play_circle', done: false },
    { title: 'Arrays and Objects Deep Dive', dur: '20min', type: 'play_circle', done: false },
    { title: 'Asynchronous JS: Promises & APIs', dur: '15min', type: 'play_circle', done: false },
];

export default function Show({ course = null }) {
    const [activeLesson, setActiveLesson] = useState('Introduction to HTML5 structures');
    const [activeTab, setActiveTab] = useState('overview');
    const [openSection, setOpenSection] = useState(1);

    const toggleSection = (n) => setOpenSection(prev => prev === n ? 0 : n);

    return (
        <AdminLayout activePage="courses" pageTitle="Course Details">
            {/* Course Header */}
            <div className="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
                <div className="flex items-center gap-3">
                    <Link href="/admin/courses" className="text-slate-400 hover:text-white transition-colors">
                        <span className="material-symbols-outlined text-[20px]">arrow_back</span>
                    </Link>
                    <div>
                        <h2 className="font-headline text-2xl font-bold text-white">{course?.name || 'Full Stack Development'}</h2>
                        <div className="flex items-center gap-2 text-slate-400 text-xs mt-0.5">
                            <span className="flex items-center gap-1 text-amber-400">
                                <span className="material-symbols-outlined text-[14px]" style={{fontVariationSettings:"'FILL' 1"}}>star</span> 4.8
                            </span>
                            <span>(1,234 ratings)</span>
                            <span>•</span>
                            <span>12,456 students</span>
                        </div>
                    </div>
                </div>
                <div className="flex items-center gap-3">
                    <div className="text-right">
                        <div className="text-xs text-slate-400 mb-1">Your Progress</div>
                        <div className="flex items-center gap-2">
                            <div className="w-32 h-1.5 bg-white/10 rounded-full overflow-hidden">
                                <div className="h-full bg-indigo-600 w-1/3"></div>
                            </div>
                            <span className="text-xs font-bold text-white">33%</span>
                        </div>
                    </div>
                    <button className="px-4 py-2 bg-white/5 hover:bg-white/10 border border-white/10 rounded-xl text-sm font-medium text-white transition-colors">
                        Leave a rating
                    </button>
                </div>
            </div>

            <div className="flex flex-col xl:flex-row gap-6">
                {/* Main Lesson Area (Left) */}
                <div className="flex-1 flex flex-col min-w-0">
                    {/* Video Player */}
                    <div className="relative bg-black rounded-xl overflow-hidden aspect-video border border-white/10 group mb-6 shadow-2xl">
                        <div className="absolute inset-0 bg-cover bg-center opacity-40" style={{backgroundImage:"url('https://images.unsplash.com/photo-1517694712202-14dd9538aa97?q=80&w=1200')"}}></div>

                        {/* Top Controls (hover) */}
                        <div className="absolute top-0 left-0 right-0 p-4 bg-gradient-to-b from-black/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity z-10 flex justify-between items-center">
                            <h3 className="text-white font-medium text-sm drop-shadow-md">{activeLesson}</h3>
                        </div>

                        {/* Play Button */}
                        <div className="absolute inset-0 flex items-center justify-center z-10">
                            <div className="w-20 h-20 bg-indigo-600/90 hover:bg-indigo-600 rounded-full flex items-center justify-center text-white cursor-pointer shadow-[0_0_30px_rgba(99,102,241,0.5)] hover:scale-105 transition-all backdrop-blur-sm">
                                <span className="material-symbols-outlined text-5xl ml-2" style={{fontVariationSettings:"'FILL' 1"}}>play_arrow</span>
                            </div>
                        </div>

                        {/* Bottom Controls (hover) */}
                        <div className="absolute bottom-0 left-0 right-0 p-4 bg-gradient-to-t from-black/90 via-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity z-10 flex flex-col gap-2">
                            <div className="w-full h-1 bg-white/20 rounded-full cursor-pointer relative">
                                <div className="h-full bg-indigo-500 w-1/3 rounded-full relative">
                                    <div className="absolute right-0 top-1/2 -translate-y-1/2 w-3 h-3 bg-white rounded-full shadow"></div>
                                </div>
                            </div>
                            <div className="flex justify-between items-center text-white mt-1">
                                <div className="flex items-center gap-4">
                                    <button className="hover:text-indigo-400 transition-colors"><span className="material-symbols-outlined">pause</span></button>
                                    <div className="flex items-center gap-2">
                                        <button className="hover:text-indigo-400 transition-colors"><span className="material-symbols-outlined">volume_up</span></button>
                                        <div className="w-16 h-1 bg-white/20 rounded-full cursor-pointer">
                                            <div className="w-3/4 h-full bg-indigo-500"></div>
                                        </div>
                                    </div>
                                    <span className="text-xs font-medium font-mono">04:12 / 24:00</span>
                                </div>
                                <div className="flex items-center gap-4">
                                    <button className="text-xs font-bold hover:text-indigo-400 transition-colors">1x</button>
                                    <button className="hover:text-indigo-400 transition-colors"><span className="material-symbols-outlined text-[20px]">closed_caption</span></button>
                                    <button className="hover:text-indigo-400 transition-colors"><span className="material-symbols-outlined text-[20px]">settings</span></button>
                                    <button className="hover:text-indigo-400 transition-colors"><span className="material-symbols-outlined text-[20px]">fullscreen</span></button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {/* Tabs */}
                    <div className="border-b border-white/10 mb-6 flex overflow-x-auto">
                        {[
                            { key: 'overview', label: 'Overview' },
                            { key: 'qa', label: 'Q&A', badge: '12' },
                            { key: 'notes', label: 'Notes' },
                            { key: 'announcements', label: 'Announcements' },
                            { key: 'reviews', label: 'Reviews' },
                        ].map(({ key, label, badge }) => (
                            <button
                                key={key}
                                onClick={() => setActiveTab(key)}
                                className={`px-6 py-4 text-sm font-bold border-b-2 transition-colors whitespace-nowrap flex items-center gap-2 ${activeTab === key ? 'border-indigo-500 text-white' : 'border-transparent text-slate-400 hover:text-white'}`}
                            >
                                {label}
                                {badge && <span className="bg-indigo-500/20 text-indigo-400 text-[10px] px-1.5 py-0.5 rounded-full">{badge}</span>}
                            </button>
                        ))}
                    </div>

                    {/* Tab Content */}
                    <div className="glass-card rounded-xl p-6 lg:p-8 mb-6 xl:mb-0">
                        {/* Overview Tab */}
                        {activeTab === 'overview' && (
                            <div>
                                <h3 className="text-xl font-bold text-white mb-4">About this course</h3>
                                <p className="text-slate-300 text-sm leading-relaxed mb-6">
                                    {course?.description || 'This class will introduce you to the core structures of modern HTML5 documents. We will study semantic markup components such as header, footer, article, and section. You will learn how semantic tagging assists search engine crawlers and accessible devices in navigating your website.'}
                                </p>
                                <div className="grid grid-cols-1 md:grid-cols-2 gap-6 pt-6 border-t border-white/10">
                                    <div>
                                        <h4 className="text-sm font-bold text-white mb-3">By the numbers</h4>
                                        <ul className="space-y-2 text-sm text-slate-400">
                                            <li className="flex items-center gap-2"><span className="material-symbols-outlined text-[16px]">schedule</span> Skill level: Beginner Level</li>
                                            <li className="flex items-center gap-2"><span className="material-symbols-outlined text-[16px]">group</span> Students: 12,456</li>
                                            <li className="flex items-center gap-2"><span className="material-symbols-outlined text-[16px]">translate</span> Languages: English</li>
                                            <li className="flex items-center gap-2"><span className="material-symbols-outlined text-[16px]">subtitles</span> Captions: Yes</li>
                                        </ul>
                                    </div>
                                    <div>
                                        <h4 className="text-sm font-bold text-white mb-3">Features</h4>
                                        <ul className="space-y-2 text-sm text-slate-400">
                                            <li className="flex items-center gap-2"><span className="material-symbols-outlined text-[16px]">devices</span> Available on iOS and Android</li>
                                            <li className="flex items-center gap-2"><span className="material-symbols-outlined text-[16px]">military_tech</span> Certificate of completion</li>
                                            <li className="flex items-center gap-2"><span className="material-symbols-outlined text-[16px]">code</span> 14 Coding exercises</li>
                                            <li className="flex items-center gap-2"><span className="material-symbols-outlined text-[16px]">download</span> 20 Downloadable resources</li>
                                        </ul>
                                    </div>
                                </div>
                                <div className="mt-8 border-t border-white/10 pt-6">
                                    <div className="flex items-start gap-4">
                                        <div className="w-12 h-12 rounded-full bg-indigo-500/20 text-indigo-400 flex items-center justify-center font-bold text-lg border border-white/10">JD</div>
                                        <div>
                                            <h4 className="text-sm font-bold text-white">John Doe</h4>
                                            <p className="text-xs text-slate-400 mb-2">Senior Full Stack Developer & Instructor</p>
                                            <p className="text-xs text-slate-300 leading-relaxed max-w-2xl">John has been a professional developer for over 10 years, working on massive enterprise applications for Fortune 500 companies. He loves teaching and has helped over 100,000 students learn how to code.</p>
                                            <div className="flex items-center gap-4 mt-3">
                                                <a href="#" className="text-xs text-indigo-400 hover:underline flex items-center gap-1"><span className="material-symbols-outlined text-[14px]">public</span> Website</a>
                                                <a href="#" className="text-xs text-indigo-400 hover:underline flex items-center gap-1"><span className="material-symbols-outlined text-[14px]">play_circle</span> YouTube</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        )}

                        {/* Q&A Tab */}
                        {activeTab === 'qa' && (
                            <div>
                                <div className="flex flex-col sm:flex-row items-center justify-between gap-4 mb-6">
                                    <div className="relative w-full sm:w-96">
                                        <span className="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[20px]">search</span>
                                        <input type="text" placeholder="Search all course questions" className="w-full bg-white/5 border border-white/10 rounded-xl pl-10 pr-4 py-2 text-sm text-white focus:outline-none focus:border-indigo-500/50 transition-colors placeholder:text-slate-500"/>
                                    </div>
                                    <button className="w-full sm:w-auto px-4 py-2 bg-indigo-600 hover:bg-indigo-500 rounded-xl text-sm font-medium text-white shadow-lg transition-all flex items-center justify-center gap-2">
                                        Ask a new question
                                    </button>
                                </div>
                                <div className="space-y-4">
                                    {[
                                        { avatar: 'AS', name: 'Alice Smith', q: 'Why use semantic tags instead of just divs?', body: 'I am confused about why we need header, footer, etc when we can just use div tags with classes. Does it really make a difference for modern browsers?', lesson: 'Lesson 1.1', time: '2 days ago', answers: 3, likes: 14, hasInstructor: true },
                                        { avatar: 'BJ', name: 'Bob Jones', q: 'Visual Studio Code Extensions?', body: 'Which extensions are you using in this video? The syntax highlighting looks different from my default setup.', lesson: 'Lesson 1.2', time: '1 week ago', answers: 1, likes: 2, hasInstructor: false },
                                    ].map((item, idx) => (
                                        <div key={idx} className="p-4 bg-white/5 border border-white/10 rounded-xl hover:bg-white/10 transition-colors cursor-pointer group">
                                            <div className="flex gap-4">
                                                <div className="w-10 h-10 rounded-full bg-indigo-500/20 text-indigo-400 flex items-center justify-center font-bold text-xs shrink-0">{item.avatar}</div>
                                                <div className="flex-1 min-w-0">
                                                    <h4 className="text-sm font-bold text-white group-hover:text-indigo-400 transition-colors">{item.q}</h4>
                                                    <p className="text-xs text-slate-400 mt-1 line-clamp-2">{item.body}</p>
                                                    <div className="flex items-center gap-4 mt-3 text-[11px] font-medium text-slate-500">
                                                        {item.hasInstructor && <span className="text-indigo-400 flex items-center gap-1"><span className="material-symbols-outlined text-[14px]">check_circle</span> Instructor replied</span>}
                                                        <span>{item.name}</span>
                                                        <span>{item.time}</span>
                                                        <span>{item.lesson}</span>
                                                        <div className="flex items-center gap-1 ml-auto"><span className="material-symbols-outlined text-[14px]">forum</span> {item.answers}</div>
                                                        <div className="flex items-center gap-1"><span className="material-symbols-outlined text-[14px]">thumb_up</span> {item.likes}</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    ))}
                                </div>
                                <div className="mt-4 text-center">
                                    <button className="text-xs font-bold text-slate-400 hover:text-white transition-colors border border-white/10 px-4 py-2 rounded-lg bg-white/5">Load more questions</button>
                                </div>
                            </div>
                        )}

                        {/* Notes Tab */}
                        {activeTab === 'notes' && (
                            <div className="flex flex-col items-center justify-center py-12 text-center">
                                <div className="w-16 h-16 bg-white/5 rounded-full flex items-center justify-center mb-4">
                                    <span className="material-symbols-outlined text-3xl text-slate-400">edit_note</span>
                                </div>
                                <h4 className="text-lg font-bold text-white mb-2">Create a new note</h4>
                                <p className="text-sm text-slate-400 max-w-md mb-6">Click the "Create a new note" box or the "+" button while watching a video to add a note at that specific timestamp.</p>
                                <button className="px-6 py-2 border-2 border-white/20 hover:border-white/40 rounded-xl text-sm font-bold text-white transition-all flex items-center gap-2">
                                    <span className="material-symbols-outlined text-[18px]">add</span> Create new note at 04:12
                                </button>
                            </div>
                        )}

                        {/* Announcements Tab */}
                        {activeTab === 'announcements' && (
                            <div className="space-y-6">
                                <div className="flex gap-4">
                                    <div className="w-12 h-12 rounded-full bg-indigo-500/20 text-indigo-400 flex items-center justify-center font-bold border border-white/10 shrink-0">JD</div>
                                    <div>
                                        <div className="flex items-center gap-2 mb-1">
                                            <h4 className="text-sm font-bold text-white">John Doe</h4>
                                            <span className="bg-indigo-500/20 text-indigo-400 text-[10px] px-2 py-0.5 rounded-full font-bold">Instructor</span>
                                        </div>
                                        <p className="text-xs text-slate-400 mb-3">Posted an announcement • 2 weeks ago</p>
                                        <h3 className="text-lg font-bold text-white mb-2">New bonus module added: Web3 & Smart Contracts!</h3>
                                        <div className="text-sm text-slate-300 space-y-2">
                                            <p>Hey everyone, I just wanted to let you know that I've added a brand new bonus module to the course covering the basics of Web3 and interacting with smart contracts using ethers.js.</p>
                                            <p>You can find it at the very end of the syllabus. Enjoy!</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        )}

                        {/* Reviews Tab */}
                        {activeTab === 'reviews' && (
                            <div>
                                <div className="flex items-center gap-8 mb-8 border-b border-white/10 pb-8">
                                    <div className="text-center shrink-0">
                                        <div className="text-5xl font-bold text-white mb-2">4.8</div>
                                        <div className="flex text-amber-400 text-lg mb-1">
                                            {[...Array(4)].map((_, i) => <span key={i} className="material-symbols-outlined" style={{fontVariationSettings:"'FILL' 1"}}>star</span>)}
                                            <span className="material-symbols-outlined">star_half</span>
                                        </div>
                                        <div className="text-xs font-bold text-slate-400">Course Rating</div>
                                    </div>
                                    <div className="flex-1 space-y-2">
                                        {[['5', 75], ['4', 15], ['3', 5], ['2', 3], ['1', 2]].map(([star, pct], i) => (
                                            <div key={i} className="flex items-center gap-3">
                                                <div className="w-12 text-xs font-bold text-slate-400 text-right">{star} stars</div>
                                                <div className="flex-1 h-2 bg-white/5 rounded-full overflow-hidden">
                                                    <div className="h-full bg-slate-400" style={{width:`${pct}%`}}></div>
                                                </div>
                                                <div className="w-8 text-xs text-slate-500">{pct}%</div>
                                            </div>
                                        ))}
                                    </div>
                                </div>
                                <div className="space-y-6">
                                    <div className="border-b border-white/10 pb-6">
                                        <div className="flex items-start gap-4 mb-3">
                                            <div className="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center text-white font-bold shrink-0">MK</div>
                                            <div>
                                                <h4 className="text-sm font-bold text-white">Mike K.</h4>
                                                <div className="flex items-center gap-2 mt-0.5">
                                                    <div className="flex text-amber-400 text-[14px]">
                                                        {[...Array(5)].map((_, i) => <span key={i} className="material-symbols-outlined" style={{fontVariationSettings:"'FILL' 1"}}>star</span>)}
                                                    </div>
                                                    <span className="text-xs text-slate-500">2 days ago</span>
                                                </div>
                                            </div>
                                        </div>
                                        <p className="text-sm text-slate-300">Fantastic course! John explains everything very clearly and the exercises are perfect for solidifying the concepts. Highly recommended for beginners.</p>
                                    </div>
                                </div>
                            </div>
                        )}
                    </div>
                </div>

                {/* Course Content Sidebar (Right) */}
                <div className="xl:w-[400px] shrink-0">
                    <div className="glass-card rounded-xl border border-white/10 overflow-hidden sticky top-24 max-h-[calc(100vh-120px)] flex flex-col">
                        <div className="p-4 border-b border-white/10 bg-white/5 flex items-center justify-between">
                            <h4 className="font-headline font-bold text-white text-base">Course Content</h4>
                        </div>
                        <div className="overflow-y-auto flex-1 pb-4">
                            {/* Section 1 */}
                            <div className="border-b border-white/5">
                                <button onClick={() => toggleSection(1)} className="w-full p-4 flex flex-col gap-1 text-left hover:bg-white/5 transition-colors bg-white/5">
                                    <div className="flex items-center justify-between w-full">
                                        <span className="text-sm font-bold text-white">Section 1: Web Foundations</span>
                                        <span className={`material-symbols-outlined text-slate-400 transition-transform duration-300 ${openSection === 1 ? 'rotate-180' : ''}`}>expand_more</span>
                                    </div>
                                    <div className="text-xs text-slate-400">3 / 3 | 42min</div>
                                </button>
                                {openSection === 1 && (
                                    <div className="py-2">
                                        {section1Lessons.map((t, idx) => (
                                            <div key={idx} onClick={() => setActiveLesson(t.title)} className={`w-full px-4 py-3 flex gap-3 cursor-pointer transition-colors group ${activeLesson === t.title ? 'bg-indigo-600/10' : 'hover:bg-white/5'}`}>
                                                <div className="mt-0.5 shrink-0">
                                                    <div className={`w-4 h-4 rounded border ${t.done ? 'border-indigo-500 bg-indigo-500 flex items-center justify-center' : 'border-white/30'}`}>
                                                        {t.done && <span className="material-symbols-outlined text-[12px] text-white" style={{fontVariationSettings:"'wght' 700"}}>check</span>}
                                                    </div>
                                                </div>
                                                <div>
                                                    <div className={`text-sm mb-1 leading-snug ${activeLesson === t.title ? 'text-white font-bold' : 'text-slate-300 group-hover:text-white'}`}>{idx + 1}. {t.title}</div>
                                                    <div className="flex items-center gap-1.5 text-xs text-slate-500">
                                                        <span className="material-symbols-outlined text-[14px]">{t.type}</span> {t.dur}
                                                    </div>
                                                </div>
                                            </div>
                                        ))}
                                    </div>
                                )}
                            </div>

                            {/* Section 2 */}
                            <div className="border-b border-white/5">
                                <button onClick={() => toggleSection(2)} className="w-full p-4 flex flex-col gap-1 text-left hover:bg-white/5 transition-colors">
                                    <div className="flex items-center justify-between w-full">
                                        <span className="text-sm font-bold text-slate-200">Section 2: JavaScript Dev</span>
                                        <span className={`material-symbols-outlined text-slate-400 transition-transform duration-300 ${openSection === 2 ? 'rotate-180' : ''}`}>expand_more</span>
                                    </div>
                                    <div className="text-xs text-slate-400">0 / 4 | 1hr 15min</div>
                                </button>
                                {openSection === 2 && (
                                    <div className="py-2">
                                        {section2Lessons.map((t, idx) => (
                                            <div key={idx} onClick={() => setActiveLesson(t.title)} className={`w-full px-4 py-3 flex gap-3 cursor-pointer transition-colors group ${activeLesson === t.title ? 'bg-indigo-600/10' : 'hover:bg-white/5'}`}>
                                                <div className="mt-0.5 shrink-0">
                                                    <div className="w-4 h-4 rounded border border-white/30 group-hover:border-white/50"></div>
                                                </div>
                                                <div>
                                                    <div className={`text-sm mb-1 leading-snug ${activeLesson === t.title ? 'text-white font-bold' : 'text-slate-300 group-hover:text-white'}`}>{idx + 4}. {t.title}</div>
                                                    <div className="flex items-center gap-1.5 text-xs text-slate-500">
                                                        <span className="material-symbols-outlined text-[14px]">{t.type}</span> {t.dur}
                                                    </div>
                                                </div>
                                            </div>
                                        ))}
                                        <div className="w-full px-4 py-3 flex gap-3 hover:bg-white/5 cursor-pointer transition-colors group">
                                            <div className="mt-0.5 shrink-0"><div className="w-4 h-4 rounded border border-white/30"></div></div>
                                            <div>
                                                <div className="text-slate-300 group-hover:text-white text-sm mb-1 leading-snug">8. Challenge: To-Do App</div>
                                                <div className="flex items-center gap-1.5 text-xs text-slate-500">
                                                    <span className="material-symbols-outlined text-[14px]">code</span> Exercise
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                )}
                            </div>

                            {/* Section 3 */}
                            <div className="border-b border-white/5">
                                <button onClick={() => toggleSection(3)} className="w-full p-4 flex flex-col gap-1 text-left hover:bg-white/5 transition-colors">
                                    <div className="flex items-center justify-between w-full">
                                        <span className="text-sm font-bold text-slate-200">Section 3: React Fundamentals</span>
                                        <span className={`material-symbols-outlined text-slate-400 transition-transform duration-300 ${openSection === 3 ? 'rotate-180' : ''}`}>expand_more</span>
                                    </div>
                                    <div className="text-xs text-slate-400">0 / 5 | 1hr 45min</div>
                                </button>
                                {openSection === 3 && (
                                    <div className="py-4 px-8 text-xs text-slate-500 text-center">Content hidden for preview</div>
                                )}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </AdminLayout>
    );
}
