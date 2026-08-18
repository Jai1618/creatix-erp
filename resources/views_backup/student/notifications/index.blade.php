@extends('student._layout')

@section('title', 'Notifications')
@section('breadcrumb', 'Notifications')

@section('header-actions')
<button class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-surface-container border border-surface-border text-on-surface-variant text-xs font-medium hover:border-primary/30 transition-colors">
    <span class="material-symbols-outlined" style="font-size:14px;font-variation-settings:'FILL' 0;">done_all</span>
    Mark All Read
</button>
@endsection

@section('content')

{{-- Category Tabs --}}
<div class="glass-panel rounded-xl p-1 flex gap-1 flex-wrap">
    @foreach(['All'=>'','Exam'=>'exam','Assignment'=>'assignment','Fee'=>'fee','General'=>'general'] as $label => $cat)
    <button onclick="filterNotif('{{ $cat }}')" id="notif-tab-{{ $cat }}"
        class="notif-tab px-4 py-2 rounded-lg text-xs font-semibold transition-all {{ $cat === '' ? 'bg-primary text-white' : 'text-on-surface-variant hover:text-on-surface' }}">
        {{ $label }}
        @if($cat === 'assignment')<span class="ml-1 bg-warning-amber text-white text-[9px] font-bold px-1.5 py-0.5 rounded-full">2</span>@endif
    </button>
    @endforeach
</div>

{{-- Notifications List --}}
<div class="space-y-3" id="notif-list">
    @php
    $notifications = [
        ['cat'=>'exam','icon'=>'quiz','col'=>'danger-red','title'=>'Mid-Semester Exam Schedule Published','body'=>'The mid-semester examination schedule for Semester 3 has been published. Check the notice board for subject-wise dates.','time'=>'2 hours ago','dept'=>'Exam Department','unread'=>true],
        ['cat'=>'assignment','icon'=>'assignment_late','col'=>'warning-amber','title'=>'Assignment Due Today: Lab Report EE205','body'=>'Your Lab Report on Combinational Circuits for EE205 is due today at 11:59 PM. Submit before the deadline.','time'=>'4 hours ago','dept'=>'Prof. Ada Lovelace','unread'=>true],
        ['cat'=>'assignment','icon'=>'assignment','col'=>'warning-amber','title'=>'New Assignment: Project Phase 1','body'=>'Dr. Alan Turing has posted a new assignment for CS301. Submission deadline is July 26, 2024.','time'=>'Yesterday','dept'=>'Dr. Alan Turing','unread'=>true],
        ['cat'=>'fee','icon'=>'payments','col'=>'success-green','title'=>'Fee Payment Received – ₹15,000','body'=>'Your fee payment of ₹15,000 (Hostel/Activity Fee) has been received and confirmed. Receipt RCP-2024-0089 generated.','time'=>'Aug 1, 2024','dept'=>'Accounts Department','unread'=>false],
        ['cat'=>'general','icon'=>'campaign','col'=>'primary','title'=>'Hackathon 2024 Registration Open','body'=>'The annual college hackathon is scheduled for August 15-17, 2024. Register your team through the Student Council portal.','time'=>'Yesterday','dept'=>'Student Council','unread'=>false],
        ['cat'=>'fee','icon'=>'account_balance_wallet','col'=>'warning-amber','title'=>'Fee Payment Reminder','body'=>'Your second half tuition fee of ₹5,000 is due on August 15, 2024. Please ensure timely payment to avoid late fees.','time'=>'2 days ago','dept'=>'Accounts Department','unread'=>false],
        ['cat'=>'exam','icon'=>'event','col'=>'secondary','title'=>'Internal Assessment Results – MA201','body'=>'Your Internal Assessment results for Discrete Mathematics (MA201) have been published. You scored 38/40.','time'=>'3 days ago','dept'=>'Prof. R. Kumar','unread'=>false],
        ['cat'=>'general','icon'=>'library_books','col'=>'tertiary','title'=>'New Study Material Uploaded','body'=>'Dr. Smith has uploaded new lecture notes and practice problems for Database Management (CS205) – Chapter 4.','time'=>'4 days ago','dept'=>'Dr. J. Smith','unread'=>false],
    ];
    @endphp

    @foreach($notifications as $n)
    <div class="notif-item glass-panel rounded-xl p-4 border transition-all hover:border-on-surface-variant/30 cursor-pointer group
        {{ $n['unread'] ? 'border-'.$n['col'].'/20 bg-'.$n['col'].'/3' : 'border-surface-border' }}"
        data-cat="{{ $n['cat'] }}">
        <div class="flex gap-4 items-start">
            {{-- Icon --}}
            <div class="w-10 h-10 rounded-xl shrink-0 bg-{{ $n['col'] }}/10 border border-{{ $n['col'] }}/20 flex items-center justify-center">
                <span class="material-symbols-outlined text-{{ $n['col'] }}" style="font-size:20px;">{{ $n['icon'] }}</span>
            </div>

            {{-- Content --}}
            <div class="flex-1 min-w-0">
                <div class="flex items-start justify-between gap-2 mb-1">
                    <div class="flex items-center gap-2 flex-wrap">
                        <h3 class="text-sm font-headline font-semibold text-on-surface group-hover:text-primary transition-colors">{{ $n['title'] }}</h3>
                        @if($n['unread'])
                        <span class="w-2 h-2 rounded-full bg-{{ $n['col'] }} shrink-0"></span>
                        @endif
                    </div>
                    <span class="text-[10px] text-on-surface-variant shrink-0">{{ $n['time'] }}</span>
                </div>
                <p class="text-xs text-on-surface-variant leading-relaxed mb-2">{{ $n['body'] }}</p>
                <div class="flex items-center gap-3">
                    <span class="text-[9px] font-semibold uppercase tracking-wider px-2 py-0.5 rounded bg-{{ $n['col'] }}/10 text-{{ $n['col'] }} border border-{{ $n['col'] }}/20">
                        {{ ucfirst($n['cat']) }}
                    </span>
                    <span class="text-[10px] text-on-surface-variant">{{ $n['dept'] }}</span>
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex gap-1 shrink-0">
                <button class="p-1.5 rounded-lg hover:bg-surface-container-high transition-colors opacity-0 group-hover:opacity-100" title="Delete">
                    <span class="material-symbols-outlined text-on-surface-variant hover:text-danger-red transition-colors" style="font-size:16px;font-variation-settings:'FILL' 0;">close</span>
                </button>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection

@section('extra-script')
function filterNotif(cat) {
    document.querySelectorAll('.notif-tab').forEach(b => {
        b.classList.remove('bg-primary','text-white');
        b.classList.add('text-on-surface-variant');
    });
    const activeTab = document.getElementById('notif-tab-' + cat);
    if (activeTab) { activeTab.classList.add('bg-primary','text-white'); activeTab.classList.remove('text-on-surface-variant'); }

    document.querySelectorAll('.notif-item').forEach(item => {
        if (!cat || item.dataset.cat === cat) item.style.display = '';
        else item.style.display = 'none';
    });
}
@endsection
