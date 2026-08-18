@extends('admin.layout')
@section('title', 'AI Assistant')
@php $activePage = 'ai-assistant'; $pageTitle = 'AI Assistant'; @endphp
@section('content')
<div x-data="{
    messages: [
        { sender: 'ai', text: 'Hello! I am your Creatix ERP AI Assistant. How can I assist you today with student records, attendance analytics, fee collection data, or timetable schedules?' },
        { sender: 'user', text: 'Show me a draft email to parent for fee reminder.' },
        { sender: 'ai', text: 'Here is a draft:\n\nSubject: Urgent: Pending Course Fee Installment Reminder\n\nDear Parent,\nThis is a friendly reminder that the course fee installment of ₹15,000 for your ward is currently overdue. Please complete the online payment at your earliest convenience.\n\nWarm regards,\nCreatix Administration' }
    ],
    userInput: '',
    sendMessage() {
        if (!this.userInput.trim()) return;
        this.messages.push({ sender: 'user', text: this.userInput });
        let userQ = this.userInput.toLowerCase();
        this.userInput = '';
        
        setTimeout(() => {
            let aiText = 'I have received your request. Let me analyze the ERP database and get back to you shortly.';
            if (userQ.includes('attendance') || userQ.includes('present')) {
                aiText = 'The weekly average student attendance is currently at 87%. Batch A is leading with 91%, while Batch B shows a slight drop to 82% this week.';
            } else if (userQ.includes('fee') || userQ.includes('pending') || userQ.includes('payment')) {
                aiText = 'There is currently ₹1.23L in pending fee collection across 24 overdue installments. The primary overdue invoice is ₹15,000 for Rahul Verma (Full Stack Dev course).';
            } else if (userQ.includes('student') || userQ.includes('admission')) {
                aiText = 'We registered 12 new enrollments today, all 100% KYC verified. Total student count is now 2,847.';
            }
            this.messages.push({ sender: 'ai', text: aiText });
        }, 800);
    }
}" class="glass-card rounded-2xl overflow-hidden flex flex-col md:flex-row h-[650px]">
    <!-- Left panel: Chat history list -->
    <aside class="w-full md:w-[320px] shrink-0 border-r border-white/10 bg-surface1/40 flex flex-col h-full">
        <!-- New chat button -->
        <div class="p-4 border-b border-white/10 space-y-3">
            <button @click="messages = [{ sender: 'ai', text: 'Starting a new session. How can I help you today?' }]" class="w-full bg-secondary hover:bg-violet-600 text-white font-bold py-2.5 px-4 rounded-xl shadow-lg shadow-violet-500/20 border border-white/10 flex items-center justify-center gap-2 transition-all">
                <span class="material-symbols-outlined text-[18px]">add</span>New Chat
            </button>
            <div class="relative">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-500 text-sm">search</span>
                <input type="text" placeholder="Search past prompts..." class="w-full bg-surface1 border border-white/10 rounded-lg py-1.5 pl-9 pr-4 text-xs text-white">
            </div>
        </div>
        <!-- History list items -->
        <div class="flex-1 overflow-y-auto p-3 space-y-4">
            <div>
                <h4 class="text-[9px] font-bold text-slate-500 uppercase tracking-widest px-3 mb-2">Recent Prompts</h4>
                <div class="space-y-1">
                    <button @click="messages = [
                        { sender: 'ai', text: 'Hello! Ready to analyze attendance metrics.' },
                        { sender: 'user', text: 'Summarize attendance patterns' },
                        { sender: 'ai', text: 'The weekly average student attendance is currently at 87%. Batch A is leading with 91%, while Batch B shows a slight drop to 82% this week.' }
                    ]" class="w-full text-left px-3 py-2 rounded-lg bg-surface2 border border-secondary/20 relative overflow-hidden flex items-start gap-3">
                        <span class="material-symbols-outlined text-secondary text-base mt-0.5">chat_bubble</span>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-semibold text-white truncate">Q1 Attendance summary</p>
                            <p class="text-[10px] text-slate-400 truncate">Weekly analytics requested</p>
                        </div>
                    </button>
                    <button @click="messages = [
                        { sender: 'ai', text: 'Hello! Ready to analyze fee collections.' },
                        { sender: 'user', text: 'Overdue installments analysis' },
                        { sender: 'ai', text: 'There is currently ₹1.23L in pending fee collection across 24 overdue installments. The primary overdue invoice is ₹15,000 for Rahul Verma (Full Stack Dev course).' }
                    ]" class="w-full text-left px-3 py-2 rounded-lg hover:bg-white/3 flex items-start gap-3">
                        <span class="material-symbols-outlined text-slate-500 text-base mt-0.5">payments</span>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-semibold text-slate-300 truncate">Fee Collection Analysis</p>
                            <p class="text-[10px] text-slate-500 truncate">Overdue installments lists</p>
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </aside>

    <!-- Right panel: Chat Message Area -->
    <div class="flex-1 flex flex-col h-full bg-[#16213E]/30">
        <!-- Chat header with model status -->
        <div class="px-6 py-3.5 border-b border-white/10 bg-[#1A1A2E]/60 flex justify-between items-center">
            <div class="flex items-center gap-2.5">
                <div class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse shadow-lg shadow-emerald-500/50"></div>
                <div>
                    <h4 class="font-headline font-bold text-white text-xs">Creatix AI Assistant</h4>
                    <p class="text-[9px] text-slate-400 font-medium">Powered by Gemini 1.5 Pro</p>
                </div>
            </div>
            <div class="text-[10px] text-slate-400 font-mono">Token usage: <span class="text-white">8,420 / 100k</span></div>
        </div>

        <!-- Chat history content area -->
        <div class="flex-grow p-6 overflow-y-auto space-y-4">
            <template x-for="msg in messages">
                <div class="flex" :class="msg.sender === 'user' ? 'justify-end' : 'justify-start'">
                    <div class="max-w-[80%] rounded-xl p-4 text-xs leading-relaxed" 
                         :class="msg.sender === 'user' ? 'bg-primary text-white font-semibold shadow-md' : 'text-slate-200'"
                         :style="msg.sender === 'user' ? '' : 'background-color: #252538; border: 1px solid rgba(255,255,255,0.15); box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);'">
                        <p x-text="msg.text" class="whitespace-pre-line"></p>
                    </div>
                </div>
            </template>
        </div>

        <!-- Prompt Suggestions -->
        <div class="px-6 py-3 bg-[#16213E]/50 border-t border-white/10 flex gap-2 overflow-x-auto">
            <button @click="userInput = 'Generate Q1 student attendance stats'; sendMessage()" class="px-3.5 py-1.5 bg-[#1A1A2E] hover:bg-white/5 border border-white/15 text-slate-200 text-[11px] font-bold rounded-full shrink-0 transition-all hover:scale-[1.02] active:scale-95 shadow-sm">Show Attendance Summary</button>
            <button @click="userInput = 'List all pending fees and dues'; sendMessage()" class="px-3.5 py-1.5 bg-[#1A1A2E] hover:bg-white/5 border border-white/15 text-slate-200 text-[11px] font-bold rounded-full shrink-0 transition-all hover:scale-[1.02] active:scale-95 shadow-sm">Analyze Pending Fees</button>
        </div>

        <!-- Text Input & Submit -->
        <div class="p-4 border-t border-white/10 bg-[#1A1A2E]/80">
            <form @submit.prevent="sendMessage()" class="flex items-center gap-3">
                <input type="text" x-model="userInput" placeholder="Ask AI Assistant about student attendance, fees collection, batch allocations..." class="flex-1 bg-[#16213E] border border-white/15 rounded-xl px-4 py-3 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-secondary/50 focus:ring-1 focus:ring-secondary/50 transition-all">
                <button type="submit" class="p-3 bg-secondary text-white rounded-xl hover:bg-violet-600 transition-all shadow-lg shadow-violet-500/20 shrink-0 flex items-center justify-center hover:scale-[1.02] active:scale-95">
                    <span class="material-symbols-outlined text-[18px]">send</span>
                </button>
            </form>
        </div>
    </div>
</div>
@endsection