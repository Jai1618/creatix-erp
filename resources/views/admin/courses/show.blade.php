@extends('admin.layout')
@section('title', 'Course Details')
@php $activePage = 'courses'; $pageTitle = 'Course Details'; @endphp
@section('content')

<!-- Course Header -->
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.courses') }}" class="text-slate-400 hover:text-white transition-colors">
            <span class="material-symbols-outlined text-[20px]">arrow_back</span>
        </a>
        <div>
            <h2 class="font-headline text-2xl font-bold text-white">Full Stack Development</h2>
            <div class="flex items-center gap-2 text-slate-400 text-xs mt-0.5">
                <span class="flex items-center gap-1 text-amber-400"><span class="material-symbols-outlined text-[14px]" style="font-variation-settings: 'FILL' 1;">star</span> 4.8</span>
                <span>(1,234 ratings)</span>
                <span>•</span>
                <span>12,456 students</span>
            </div>
        </div>
    </div>
    <div class="flex items-center gap-3">
        <div class="text-right">
            <div class="text-xs text-slate-400 mb-1">Your Progress</div>
            <div class="flex items-center gap-2">
                <div class="w-32 h-1.5 bg-white/10 rounded-full overflow-hidden">
                    <div class="h-full bg-primary w-1/3"></div>
                </div>
                <span class="text-xs font-bold text-white">33%</span>
            </div>
        </div>
        <button class="px-4 py-2 bg-white/5 hover:bg-white/10 border border-white/10 rounded-xl text-sm font-medium text-white transition-colors">
            Leave a rating
        </button>
    </div>
</div>

<div class="flex flex-col xl:flex-row gap-6" x-data="{ 
    activeLesson: 'Introduction to HTML5 structures',
    activeTab: 'overview',
    sidebarOpen: true
}">

    {{-- Main Active Lesson workspace (Left) --}}
    <div class="flex-1 flex flex-col min-w-0">
        {{-- Video Player --}}
        <div class="relative bg-black rounded-xl overflow-hidden aspect-video border border-white/10 group mb-6 shadow-2xl">
            <div class="absolute inset-0 bg-cover bg-center opacity-40 transition-opacity duration-500" style="background-image: url('https://images.unsplash.com/photo-1517694712202-14dd9538aa97?q=80&w=1200');"></div>
            
            {{-- Top Controls --}}
            <div class="absolute top-0 left-0 right-0 p-4 bg-gradient-to-b from-black/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity z-10 flex justify-between items-center">
                <h3 class="text-white font-medium text-sm drop-shadow-md" x-text="activeLesson"></h3>
            </div>

            {{-- Play Button Center --}}
            <div class="absolute inset-0 flex items-center justify-center z-10">
                <div class="w-20 h-20 bg-primary/90 hover:bg-primary rounded-full flex items-center justify-center text-white shadow-[0_0_30px_rgba(var(--color-primary),0.5)] hover:scale-105 transition-all cursor-pointer backdrop-blur-sm">
                    <span class="material-symbols-outlined text-5xl ml-2" style="font-variation-settings: 'FILL' 1;">play_arrow</span>
                </div>
            </div>
            
            {{-- Bottom Controls --}}
            <div class="absolute bottom-0 left-0 right-0 p-4 bg-gradient-to-t from-black/90 via-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity z-10 flex flex-col gap-2">
                {{-- Progress Bar --}}
                <div class="w-full h-1 bg-white/20 rounded-full cursor-pointer relative group/progress">
                    <div class="absolute inset-0 h-full bg-primary w-1/3 rounded-full relative">
                        <div class="absolute right-0 top-1/2 -translate-y-1/2 w-3 h-3 bg-white rounded-full shadow opacity-0 group-hover/progress:opacity-100 scale-0 group-hover/progress:scale-100 transition-all"></div>
                    </div>
                </div>
                {{-- Controls Row --}}
                <div class="flex justify-between items-center text-white mt-1">
                    <div class="flex items-center gap-4">
                        <button class="hover:text-primary transition-colors"><span class="material-symbols-outlined">pause</span></button>
                        <div class="flex items-center gap-2 group/volume">
                            <button class="hover:text-primary transition-colors"><span class="material-symbols-outlined">volume_up</span></button>
                            <div class="w-0 group-hover/volume:w-16 h-1 bg-white/20 rounded-full transition-all duration-300 overflow-hidden cursor-pointer">
                                <div class="w-3/4 h-full bg-primary"></div>
                            </div>
                        </div>
                        <span class="text-xs font-medium font-mono">04:12 / 24:00</span>
                    </div>
                    <div class="flex items-center gap-4">
                        <button class="text-xs font-bold hover:text-primary transition-colors">1x</button>
                        <button class="hover:text-primary transition-colors"><span class="material-symbols-outlined text-[20px]">closed_caption</span></button>
                        <button class="hover:text-primary transition-colors"><span class="material-symbols-outlined text-[20px]">settings</span></button>
                        <button class="hover:text-primary transition-colors"><span class="material-symbols-outlined text-[20px]">fullscreen</span></button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabs --}}
        <div class="border-b border-white/10 mb-6 flex overflow-x-auto no-scrollbar">
            <button @click="activeTab = 'overview'" :class="activeTab === 'overview' ? 'border-primary text-white' : 'border-transparent text-slate-400 hover:text-white'" class="px-6 py-4 text-sm font-bold border-b-2 transition-colors whitespace-nowrap">Overview</button>
            <button @click="activeTab = 'qa'" :class="activeTab === 'qa' ? 'border-primary text-white' : 'border-transparent text-slate-400 hover:text-white'" class="px-6 py-4 text-sm font-bold border-b-2 transition-colors whitespace-nowrap flex items-center gap-2">Q&A <span class="bg-primary/20 text-primary text-[10px] px-1.5 py-0.5 rounded-full">12</span></button>
            <button @click="activeTab = 'notes'" :class="activeTab === 'notes' ? 'border-primary text-white' : 'border-transparent text-slate-400 hover:text-white'" class="px-6 py-4 text-sm font-bold border-b-2 transition-colors whitespace-nowrap">Notes</button>
            <button @click="activeTab = 'announcements'" :class="activeTab === 'announcements' ? 'border-primary text-white' : 'border-transparent text-slate-400 hover:text-white'" class="px-6 py-4 text-sm font-bold border-b-2 transition-colors whitespace-nowrap">Announcements</button>
            <button @click="activeTab = 'reviews'" :class="activeTab === 'reviews' ? 'border-primary text-white' : 'border-transparent text-slate-400 hover:text-white'" class="px-6 py-4 text-sm font-bold border-b-2 transition-colors whitespace-nowrap">Reviews</button>
        </div>

        {{-- Tab Content --}}
        <div class="glass-card rounded-xl p-6 lg:p-8 mb-6 xl:mb-0">
            <div x-show="activeTab === 'overview'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                <h3 class="text-xl font-bold text-white mb-4">About this course</h3>
                <p class="text-slate-300 text-sm leading-relaxed mb-6">This class will introduce you to the core structures of modern HTML5 documents. We will study semantic markup components such as header, footer, article, and section. You will learn how semantic tagging assists search engine crawlers and accessible devices in navigating your website.</p>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-6 border-t border-white/10">
                    <div>
                        <h4 class="text-sm font-bold text-white mb-3">By the numbers</h4>
                        <ul class="space-y-2 text-sm text-slate-400">
                            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[16px]">schedule</span> Skill level: Beginner Level</li>
                            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[16px]">group</span> Students: 12,456</li>
                            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[16px]">translate</span> Languages: English</li>
                            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[16px]">subtitles</span> Captions: Yes</li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-white mb-3">Features</h4>
                        <ul class="space-y-2 text-sm text-slate-400">
                            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[16px]">devices</span> Available on iOS and Android</li>
                            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[16px]">military_tech</span> Certificate of completion</li>
                            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[16px]">code</span> 14 Coding exercises</li>
                            <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[16px]">download</span> 20 Downloadable resources</li>
                        </ul>
                    </div>
                </div>

                <div class="mt-8 border-t border-white/10 pt-6">
                    <div class="flex items-start gap-4">
                        <img src="https://ui-avatars.com/api/?name=John+Doe&background=random" class="w-12 h-12 rounded-full border border-white/10" alt="Instructor">
                        <div>
                            <h4 class="text-sm font-bold text-white">John Doe</h4>
                            <p class="text-xs text-slate-400 mb-2">Senior Full Stack Developer & Instructor</p>
                            <p class="text-xs text-slate-300 leading-relaxed max-w-2xl">John has been a professional developer for over 10 years, working on massive enterprise applications for Fortune 500 companies. He loves teaching and has helped over 100,000 students learn how to code.</p>
                            <div class="flex items-center gap-4 mt-3">
                                <a href="#" class="text-xs text-primary hover:underline flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">public</span> Website</a>
                                <a href="#" class="text-xs text-primary hover:underline flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">play_circle</span> YouTube</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div x-show="activeTab === 'qa'" x-cloak>
                <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mb-6">
                    <div class="relative w-full sm:w-96">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[20px]">search</span>
                        <input type="text" placeholder="Search all course questions" class="w-full bg-white/5 border border-white/10 rounded-xl pl-10 pr-4 py-2 text-sm text-white focus:outline-none focus:border-primary/50 focus:bg-white/10 transition-colors placeholder:text-slate-500">
                    </div>
                    <button class="w-full sm:w-auto px-4 py-2 bg-primary hover:bg-primary/90 rounded-xl text-sm font-medium text-white shadow-lg shadow-primary/20 transition-all flex items-center justify-center gap-2">
                        Ask a new question
                    </button>
                </div>
                
                <div class="space-y-4">
                    {{-- Q&A Item --}}
                    <div class="p-4 bg-white/5 border border-white/10 rounded-xl hover:bg-white/10 transition-colors cursor-pointer group">
                        <div class="flex gap-4">
                            <img src="https://ui-avatars.com/api/?name=Alice+Smith&background=random" class="w-10 h-10 rounded-full mt-1 shrink-0" alt="Student">
                            <div class="flex-1 min-w-0">
                                <h4 class="text-sm font-bold text-white group-hover:text-primary transition-colors">Why use semantic tags instead of just divs?</h4>
                                <p class="text-xs text-slate-400 mt-1 line-clamp-2">I am confused about why we need header, footer, etc when we can just use div tags with classes. Does it really make a difference for modern browsers?</p>
                                <div class="flex items-center gap-4 mt-3 text-[11px] font-medium text-slate-500">
                                    <span class="text-primary flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">check_circle</span> Instructor replied</span>
                                    <span>Alice Smith</span>
                                    <span>2 days ago</span>
                                    <span>Lesson 1.1</span>
                                    <div class="flex items-center gap-1 ml-auto">
                                        <span class="material-symbols-outlined text-[14px]">forum</span> 3
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[14px]">thumb_up</span> 14
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Q&A Item --}}
                    <div class="p-4 bg-white/5 border border-white/10 rounded-xl hover:bg-white/10 transition-colors cursor-pointer group">
                        <div class="flex gap-4">
                            <img src="https://ui-avatars.com/api/?name=Bob+Jones&background=random" class="w-10 h-10 rounded-full mt-1 shrink-0" alt="Student">
                            <div class="flex-1 min-w-0">
                                <h4 class="text-sm font-bold text-white group-hover:text-primary transition-colors">Visual Studio Code Extensions?</h4>
                                <p class="text-xs text-slate-400 mt-1 line-clamp-2">Which extensions are you using in this video? The syntax highlighting looks different from my default setup.</p>
                                <div class="flex items-center gap-4 mt-3 text-[11px] font-medium text-slate-500">
                                    <span>Bob Jones</span>
                                    <span>1 week ago</span>
                                    <span>Lesson 1.2</span>
                                    <div class="flex items-center gap-1 ml-auto">
                                        <span class="material-symbols-outlined text-[14px]">forum</span> 1
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[14px]">thumb_up</span> 2
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-4 text-center">
                    <button class="text-xs font-bold text-slate-400 hover:text-white transition-colors border border-white/10 px-4 py-2 rounded-lg bg-white/5">Load more questions</button>
                </div>
            </div>

            <div x-show="activeTab === 'notes'" x-cloak class="flex flex-col items-center justify-center py-12 text-center">
                 <div class="w-16 h-16 bg-white/5 rounded-full flex items-center justify-center mb-4">
                     <span class="material-symbols-outlined text-3xl text-slate-400">edit_note</span>
                 </div>
                 <h4 class="text-lg font-bold text-white mb-2">Create a new note</h4>
                 <p class="text-sm text-slate-400 max-w-md mb-6">Click the "Create a new note" box or the "+" button while watching a video to add a note at that specific timestamp.</p>
                 <button class="px-6 py-2 border-2 border-white/20 hover:border-white/40 rounded-xl text-sm font-bold text-white transition-all flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">add</span> Create new note at 04:12
                 </button>
            </div>
            
            <div x-show="activeTab === 'announcements'" x-cloak>
                 <div class="space-y-6">
                    <div class="flex gap-4">
                        <img src="https://ui-avatars.com/api/?name=John+Doe&background=random" class="w-12 h-12 rounded-full border border-white/10 shrink-0" alt="Instructor">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <h4 class="text-sm font-bold text-white">John Doe</h4>
                                <span class="bg-primary/20 text-primary text-[10px] px-2 py-0.5 rounded-full font-bold">Instructor</span>
                            </div>
                            <p class="text-xs text-slate-400 mb-3">Posted an announcement • 2 weeks ago</p>
                            <h3 class="text-lg font-bold text-white mb-2">New bonus module added: Web3 & Smart Contracts!</h3>
                            <div class="prose prose-invert max-w-none text-sm text-slate-300">
                                <p>Hey everyone, I just wanted to let you know that I've added a brand new bonus module to the course covering the basics of Web3 and interacting with smart contracts using ethers.js.</p>
                                <p>You can find it at the very end of the syllabus. Enjoy!</p>
                            </div>
                        </div>
                    </div>
                 </div>
            </div>
            
            <div x-show="activeTab === 'reviews'" x-cloak>
                 <div class="flex items-center gap-8 mb-8 border-b border-white/10 pb-8">
                     <div class="text-center shrink-0">
                         <div class="text-5xl font-bold text-white mb-2">4.8</div>
                         <div class="flex text-amber-400 text-lg mb-1">
                             <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
                             <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
                             <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
                             <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
                             <span class="material-symbols-outlined">star_half</span>
                         </div>
                         <div class="text-xs font-bold text-slate-400">Course Rating</div>
                     </div>
                     <div class="flex-1 space-y-2">
                         @foreach([['5', 75], ['4', 15], ['3', 5], ['2', 3], ['1', 2]] as $rating)
                         <div class="flex items-center gap-3">
                             <div class="w-12 text-xs font-bold text-slate-400 text-right">{{ $rating[0] }} stars</div>
                             <div class="flex-1 h-2 bg-white/5 rounded-full overflow-hidden">
                                 <div class="h-full bg-slate-400" style="width: {{ $rating[1] }}%"></div>
                             </div>
                             <div class="w-8 text-xs text-slate-500">{{ $rating[1] }}%</div>
                         </div>
                         @endforeach
                     </div>
                 </div>
                 
                 <div class="space-y-6">
                    <div class="border-b border-white/10 pb-6">
                        <div class="flex items-start gap-4 mb-3">
                            <div class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center text-white font-bold shrink-0">MK</div>
                            <div>
                                <h4 class="text-sm font-bold text-white">Mike K.</h4>
                                <div class="flex items-center gap-2 mt-0.5">
                                    <div class="flex text-amber-400 text-[14px]">
                                         <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
                                         <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
                                         <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
                                         <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
                                         <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
                                    </div>
                                    <span class="text-xs text-slate-500">2 days ago</span>
                                </div>
                            </div>
                        </div>
                        <p class="text-sm text-slate-300">Fantastic course! John explains everything very clearly and the exercises are perfect for solidifying the concepts. Highly recommended for beginners.</p>
                    </div>
                 </div>
            </div>

        </div>
    </div>

    {{-- Course Content Sidebar (Right) --}}
    <div class="xl:w-[400px] shrink-0" x-show="sidebarOpen">
        <div class="glass-card rounded-xl border border-white/10 overflow-hidden sticky top-24 max-h-[calc(100vh-120px)] flex flex-col">
            {{-- Header --}}
            <div class="p-4 border-b border-white/10 bg-white/5 flex items-center justify-between">
                <h4 class="font-headline font-bold text-white text-base">Course Content</h4>
                <button @click="sidebarOpen = false" class="xl:hidden text-slate-400 hover:text-white transition-colors">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            
            {{-- Accordion --}}
            <div class="overflow-y-auto flex-1 custom-scrollbar pb-4" x-data="{ openSection: 1 }">
                
                {{-- Section 1 --}}
                <div class="border-b border-white/5">
                    <button @click="openSection = openSection === 1 ? 0 : 1" class="w-full p-4 flex flex-col gap-1 text-left hover:bg-white/5 transition-colors bg-white/5">
                        <div class="flex items-center justify-between w-full">
                            <span class="text-sm font-bold text-white">Section 1: Web Foundations</span>
                            <span class="material-symbols-outlined text-slate-400 transition-transform duration-300" :class="openSection === 1 ? 'rotate-180' : ''">expand_more</span>
                        </div>
                        <div class="text-xs text-slate-400 flex items-center gap-1">
                            3 / 3 | 42min
                        </div>
                    </button>
                    
                    <div x-show="openSection === 1" x-collapse>
                        <div class="py-2">
                            @foreach([
                                ['title' => 'Introduction to HTML5 structures', 'dur' => '12min', 'type' => 'play_circle', 'done' => true],
                                ['title' => 'CSS3 selectors & layouts', 'dur' => '15min', 'type' => 'play_circle', 'done' => true],
                                ['title' => 'Responsive design & Media queries', 'dur' => '15min', 'type' => 'play_circle', 'done' => true],
                            ] as $t)
                            <div @click="activeLesson = '{{ $t['title'] }}'" :class="activeLesson === '{{ $t['title'] }}' ? 'bg-primary/10' : 'hover:bg-white/5'" class="w-full px-4 py-3 flex gap-3 cursor-pointer transition-colors group">
                                <div class="mt-0.5 shrink-0">
                                    <div class="w-4 h-4 rounded border {{ $t['done'] ? 'border-primary bg-primary flex items-center justify-center' : 'border-white/30 group-hover:border-white/50' }}">
                                        @if($t['done'])
                                        <span class="material-symbols-outlined text-[12px] text-white" style="font-variation-settings: 'wght' 700;">check</span>
                                        @endif
                                    </div>
                                </div>
                                <div>
                                    <div :class="activeLesson === '{{ $t['title'] }}' ? 'text-white font-bold' : 'text-slate-300 group-hover:text-white'" class="text-sm mb-1 leading-snug">{{ $loop->iteration }}. {{ $t['title'] }}</div>
                                    <div class="flex items-center gap-1.5 text-xs text-slate-500">
                                        <span class="material-symbols-outlined text-[14px]">{{ $t['type'] }}</span> {{ $t['dur'] }}
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Section 2 --}}
                <div class="border-b border-white/5">
                    <button @click="openSection = openSection === 2 ? 0 : 2" class="w-full p-4 flex flex-col gap-1 text-left hover:bg-white/5 transition-colors">
                        <div class="flex items-center justify-between w-full">
                            <span class="text-sm font-bold text-slate-200">Section 2: JavaScript Dev</span>
                            <span class="material-symbols-outlined text-slate-400 transition-transform duration-300" :class="openSection === 2 ? 'rotate-180' : ''">expand_more</span>
                        </div>
                        <div class="text-xs text-slate-400 flex items-center gap-1">
                            0 / 4 | 1hr 15min
                        </div>
                    </button>
                    
                    <div x-show="openSection === 2" x-collapse>
                        <div class="py-2">
                            @foreach([
                                ['title' => 'JS variables & basic logic flow', 'dur' => '18min', 'type' => 'play_circle', 'done' => false],
                                ['title' => 'DOM manipulation & Event handling', 'dur' => '22min', 'type' => 'play_circle', 'done' => false],
                                ['title' => 'Arrays and Objects Deep Dive', 'dur' => '20min', 'type' => 'play_circle', 'done' => false],
                                ['title' => 'Asynchronous JS: Promises & APIs', 'dur' => '15min', 'type' => 'play_circle', 'done' => false],
                            ] as $idx => $t)
                            <div @click="activeLesson = '{{ $t['title'] }}'" :class="activeLesson === '{{ $t['title'] }}' ? 'bg-primary/10' : 'hover:bg-white/5'" class="w-full px-4 py-3 flex gap-3 cursor-pointer transition-colors group">
                                <div class="mt-0.5 shrink-0">
                                    <div class="w-4 h-4 rounded border {{ $t['done'] ? 'border-primary bg-primary flex items-center justify-center' : 'border-white/30 group-hover:border-white/50' }}">
                                        @if($t['done'])
                                        <span class="material-symbols-outlined text-[12px] text-white" style="font-variation-settings: 'wght' 700;">check</span>
                                        @endif
                                    </div>
                                </div>
                                <div>
                                    <div :class="activeLesson === '{{ $t['title'] }}' ? 'text-white font-bold' : 'text-slate-300 group-hover:text-white'" class="text-sm mb-1 leading-snug">{{ $idx + 4 }}. {{ $t['title'] }}</div>
                                    <div class="flex items-center gap-1.5 text-xs text-slate-500">
                                        <span class="material-symbols-outlined text-[14px]">{{ $t['type'] }}</span> {{ $t['dur'] }}
                                    </div>
                                </div>
                            </div>
                            @endforeach
                            
                            {{-- Extra Resources --}}
                            <div class="w-full px-4 py-3 flex gap-3 hover:bg-white/5 cursor-pointer transition-colors group">
                                <div class="mt-0.5 shrink-0">
                                    <div class="w-4 h-4 rounded border border-white/30 group-hover:border-white/50"></div>
                                </div>
                                <div>
                                    <div class="text-slate-300 group-hover:text-white text-sm mb-1 leading-snug">8. Challenge: To-Do App</div>
                                    <div class="flex items-center gap-1.5 text-xs text-slate-500">
                                        <span class="material-symbols-outlined text-[14px]">code</span> Exercise
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Section 3 --}}
                <div class="border-b border-white/5">
                    <button @click="openSection = openSection === 3 ? 0 : 3" class="w-full p-4 flex flex-col gap-1 text-left hover:bg-white/5 transition-colors">
                        <div class="flex items-center justify-between w-full">
                            <span class="text-sm font-bold text-slate-200">Section 3: React Fundamentals</span>
                            <span class="material-symbols-outlined text-slate-400 transition-transform duration-300" :class="openSection === 3 ? 'rotate-180' : ''">expand_more</span>
                        </div>
                        <div class="text-xs text-slate-400 flex items-center gap-1">
                            0 / 5 | 1hr 45min
                        </div>
                    </button>
                    <div x-show="openSection === 3" x-collapse>
                        <div class="py-4 px-8 text-xs text-slate-500 text-center">
                            Content hidden for preview
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Custom Scrollbar for the sidebar */
.custom-scrollbar::-webkit-scrollbar {
    width: 6px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.02);
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.1);
    border-radius: 10px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: rgba(255, 255, 255, 0.2);
}
/* Hide scrollbar for horizontal tabs */
.no-scrollbar::-webkit-scrollbar {
    display: none;
}
.no-scrollbar {
    -ms-overflow-style: none;  /* IE and Edge */
    scrollbar-width: none;  /* Firefox */
}
</style>
@endsection
