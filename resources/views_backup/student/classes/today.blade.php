@extends('student._layout')

@section('title', 'Today\'s Classes')
@section('breadcrumb', "Today's Classes")

@section('content')

{{-- Date Header --}}
<div class="glass-panel rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h2 class="text-lg font-headline font-bold text-on-surface">Today's Schedule</h2>
        <p class="text-xs text-on-surface-variant mt-0.5" id="todayDate">Loading date...</p>
    </div>
    <div class="flex items-center gap-3">
        <div class="flex items-center gap-2 px-4 py-2 rounded-xl bg-secondary/10 border border-secondary/20">
            <span class="w-2 h-2 rounded-full bg-secondary animate-pulse"></span>
            <span class="text-xs font-semibold text-secondary">1 Class Live Now</span>
        </div>
        <div class="flex items-center gap-2 px-4 py-2 rounded-xl bg-surface-container border border-surface-border">
            <span class="material-symbols-outlined text-on-surface-variant" style="font-size:16px;">schedule</span>
            <span class="text-xs text-on-surface-variant" id="currentTime">--:--</span>
        </div>
    </div>
</div>

{{-- Timeline --}}
<div class="glass-panel rounded-2xl p-5">
    <div class="relative">
        {{-- Vertical Line --}}
        <div class="absolute left-[107px] top-0 bottom-0 w-px bg-surface-border hidden sm:block"></div>

        <div class="space-y-4">
            @php
            $classes = [
                ['time'=>'9:00 AM','end'=>'10:00 AM','name'=>'Discrete Mathematics','code'=>'MA201','teacher'=>'Prof. R. Kumar','room'=>'Room 101','status'=>'done','type'=>'Lecture'],
                ['time'=>'10:00 AM','end'=>'11:30 AM','name'=>'Database Management Systems','code'=>'CS205','teacher'=>'Dr. J. Smith','room'=>'Room 304','status'=>'live','type'=>'Lecture'],
                ['time'=>'12:00 PM','end'=>'1:00 PM','name'=>'Lunch Break','code'=>'','teacher'=>'','room'=>'Cafeteria','status'=>'break','type'=>'Break'],
                ['time'=>'2:00 PM','end'=>'3:00 PM','name'=>'Data Structures & Algorithms Lab','code'=>'CS301','teacher'=>'Dr. Alan Turing','room'=>'Lab 2','status'=>'upcoming','type'=>'Lab'],
                ['time'=>'3:30 PM','end'=>'4:30 PM','name'=>'Digital Logic Design','code'=>'EE205','teacher'=>'Prof. Ada Lovelace','room'=>'Room 201','status'=>'upcoming','type'=>'Lecture'],
                ['time'=>'4:30 PM','end'=>'5:00 PM','name'=>'Communication Skills','code'=>'CS290','teacher'=>'Ms. Priya R.','room'=>'Room 105','status'=>'upcoming','type'=>'Tutorial'],
            ];
            @endphp

            @foreach($classes as $cls)
            <div class="flex gap-4 sm:gap-6">
                {{-- Time Column --}}
                <div class="w-24 sm:w-24 shrink-0 text-right pt-3">
                    <div class="text-[10px] font-semibold {{ $cls['status'] === 'live' ? 'text-secondary' : 'text-on-surface-variant' }}">{{ $cls['time'] }}</div>
                    <div class="text-[9px] text-on-surface-variant">{{ $cls['end'] }}</div>
                </div>

                {{-- Dot --}}
                <div class="relative flex items-start justify-center w-4 shrink-0 pt-3.5 hidden sm:flex">
                    @if($cls['status'] === 'live')
                        <div class="w-3.5 h-3.5 rounded-full bg-secondary border-2 border-secondary/50 shadow-[0_0_8px_rgba(52,211,153,0.5)] animate-pulse z-10"></div>
                    @elseif($cls['status'] === 'done')
                        <div class="w-3.5 h-3.5 rounded-full bg-primary/30 border-2 border-primary/50 flex items-center justify-center z-10">
                            <div class="w-1.5 h-1.5 rounded-full bg-primary"></div>
                        </div>
                    @elseif($cls['status'] === 'break')
                        <div class="w-3.5 h-3.5 rounded-full bg-surface-container-high border-2 border-surface-border z-10"></div>
                    @else
                        <div class="w-3.5 h-3.5 rounded-full bg-surface-container border-2 border-surface-border z-10"></div>
                    @endif
                </div>

                {{-- Card --}}
                <div class="flex-1">
                    @if($cls['status'] === 'break')
                    <div class="p-3 rounded-xl bg-surface-container border border-surface-border border-dashed opacity-50">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-on-surface-variant" style="font-size:16px;">restaurant</span>
                            <span class="text-xs text-on-surface-variant">{{ $cls['name'] }} · {{ $cls['room'] }}</span>
                        </div>
                    </div>
                    @else
                    <div class="p-4 rounded-xl border transition-all
                        {{ $cls['status'] === 'live' ? 'bg-secondary/5 border-secondary/30 shadow-[0_0_20px_rgba(52,211,153,0.08)]' :
                           ($cls['status'] === 'done' ? 'bg-surface-container border-surface-border opacity-60' :
                           'bg-surface-container border-surface-border hover:border-primary/20') }}">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 rounded-xl {{ $cls['status'] === 'live' ? 'bg-secondary/15 border-secondary/30' : 'bg-primary/10 border-primary/20' }} border flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined {{ $cls['status'] === 'live' ? 'text-secondary' : 'text-primary' }}" style="font-size:20px;">
                                        {{ $cls['type'] === 'Lab' ? 'science' : ($cls['type'] === 'Tutorial' ? 'record_voice_over' : 'school') }}
                                    </span>
                                </div>
                                <div>
                                    <div class="flex items-center gap-2 flex-wrap mb-0.5">
                                        <h3 class="text-sm font-headline font-semibold {{ $cls['status'] === 'live' ? 'text-on-surface' : 'text-on-surface' }}">{{ $cls['name'] }}</h3>
                                        @if($cls['status'] === 'live')
                                            <span class="badge bg-secondary/10 text-secondary border border-secondary/20 text-[9px] animate-pulse">● LIVE</span>
                                        @elseif($cls['status'] === 'done')
                                            <span class="badge bg-surface-container-high text-on-surface-variant border border-surface-border text-[9px]">Completed</span>
                                        @endif
                                        <span class="badge bg-primary/10 text-primary border border-primary/20 text-[9px]">{{ $cls['type'] }}</span>
                                    </div>
                                    <div class="flex items-center gap-3 text-[11px] text-on-surface-variant flex-wrap">
                                        @if($cls['code'])
                                            <span class="font-semibold text-primary">{{ $cls['code'] }}</span>
                                        @endif
                                        @if($cls['teacher'])
                                            <span>· {{ $cls['teacher'] }}</span>
                                        @endif
                                        <span class="flex items-center gap-1">
                                            <span class="material-symbols-outlined" style="font-size:12px;font-variation-settings:'FILL' 0;">location_on</span>
                                            {{ $cls['room'] }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            @if($cls['status'] === 'live')
                            <button class="flex items-center gap-2 px-4 py-2 rounded-lg bg-secondary text-on-secondary text-xs font-bold hover:opacity-90 transition-opacity shrink-0">
                                <span class="material-symbols-outlined" style="font-size:16px;">videocam</span> Join Class
                            </button>
                            @elseif($cls['status'] === 'upcoming')
                            <button class="flex items-center gap-2 px-4 py-2 rounded-lg bg-surface-container-high border border-surface-border text-on-surface-variant text-xs font-medium hover:border-primary/20 transition-colors shrink-0">
                                <span class="material-symbols-outlined" style="font-size:16px;">alarm</span> Set Reminder
                            </button>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

@endsection

@section('extra-script')
const d = new Date();
const opts = {weekday:'long', year:'numeric', month:'long', day:'numeric'};
document.getElementById('todayDate').textContent = d.toLocaleDateString('en-IN', opts);
function updateTime(){
    const now = new Date();
    document.getElementById('currentTime').textContent = now.toLocaleTimeString('en-IN', {hour:'2-digit',minute:'2-digit'});
}
updateTime();
setInterval(updateTime, 1000);
@endsection
