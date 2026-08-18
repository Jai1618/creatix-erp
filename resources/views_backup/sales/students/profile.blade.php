@extends('sales.layout')
@section('title', 'Student Profile')
@php $activePage = 'students-profile'; $pageTitle = 'Student Profile'; $adminName = 'Sales Executive'; $adminRole = 'Sales Team'; @endphp

@section('content')
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('sales.students') }}" class="p-2 rounded-lg bg-surface1 border border-white/10 text-slate-400 hover:text-white transition-all">
        <span class="material-symbols-outlined text-[18px]">arrow_back</span>
    </a>
    <div>
        <h2 class="font-headline text-2xl font-bold text-white">Student Profiles</h2>
        <p class="text-slate-400 text-sm mt-0.5">View and manage individual student details</p>
    </div>
</div>

{{-- Search --}}
<div class="glass-card rounded-xl p-4 mb-6">
    <div class="relative">
        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">search</span>
        <input type="text" placeholder="Search by student name, ID or phone number..."
            class="w-full bg-surface1 border border-white/10 rounded-lg pl-10 pr-4 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-1 focus:ring-primary/50">
    </div>
</div>

{{-- Student Cards --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
    @foreach([
        ['John Doe', 'STU-1001', 'Full Stack Development', 'Nov-24 Morning', 'john@example.com', '+91 98765 43210', 'Active', 'emerald', '100%', '₹ 45,000'],
        ['Sarah Smith', 'STU-1002', 'Data Science Pro', 'Oct-24 Evening', 'sarah@example.com', '+91 87654 32109', 'Active', 'emerald', '60%', '₹ 25,000 of ₹ 50,000'],
        ['Mike Johnson', 'STU-1003', 'UI/UX Design', 'Nov-24 Weekend', 'mike@example.com', '+91 76543 21098', 'Fee Overdue', 'red', '33%', '₹ 10,000 of ₹ 30,000'],
        ['Emma Davis', 'STU-1004', 'Python Programming', 'Dec-24 Morning', 'emma@example.com', '+91 65432 10987', 'Active', 'emerald', '100%', '₹ 20,000'],
        ['Raj Patel', 'STU-1005', 'Cloud Computing (AWS)', 'Nov-24 Evening', 'raj@example.com', '+91 54321 09876', 'Inactive', 'slate', '50%', '₹ 20,000 of ₹ 40,000'],
        ['Priya Sharma', 'STU-1006', 'Full Stack Development', 'Oct-24 Morning', 'priya@example.com', '+91 43210 98765', 'Active', 'emerald', '100%', '₹ 45,000'],
    ] as [$name, $id, $course, $batch, $email, $phone, $status, $color, $pct, $fees])
    <div class="glass-card rounded-2xl p-5 hover:border-white/20 border border-white/10 transition-all group">
        <div class="flex items-center gap-4 mb-4">
            <div class="w-12 h-12 rounded-full bg-primary/15 text-primary font-bold flex items-center justify-center text-base border border-primary/20">
                {{ substr($name, 0, 1) }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-bold text-white truncate">{{ $name }}</p>
                <p class="text-xs text-slate-500">{{ $id }}</p>
            </div>
            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-{{ $color }}-500/10 text-{{ $color }}-400 border border-{{ $color }}-500/20">{{ $status }}</span>
        </div>
        <div class="space-y-2 text-xs text-slate-400 mb-4">
            <p class="flex items-center gap-2"><span class="material-symbols-outlined text-[14px]">school</span>{{ $course }}</p>
            <p class="flex items-center gap-2"><span class="material-symbols-outlined text-[14px]">schedule</span>{{ $batch }}</p>
            <p class="flex items-center gap-2"><span class="material-symbols-outlined text-[14px]">phone</span>{{ $phone }}</p>
        </div>
        <div class="mb-1 flex justify-between text-[11px]">
            <span class="text-slate-500">Fees: {{ $fees }}</span>
            <span class="text-white font-semibold">{{ $pct }}</span>
        </div>
        <div class="w-full bg-white/5 h-1.5 rounded-full overflow-hidden mb-4">
            <div class="bg-{{ $color }}-400 h-full transition-all" style="width: {{ $pct }}"></div>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('sales.students.courses') }}" class="flex-1 text-center text-[11px] font-bold py-2 rounded-lg bg-primary/10 text-primary hover:bg-primary/20 transition-all">
                View Course
            </a>
            <a href="{{ route('sales.students.fees') }}" class="flex-1 text-center text-[11px] font-bold py-2 rounded-lg bg-white/5 text-slate-300 hover:text-white hover:bg-white/10 transition-all">
                View Fees
            </a>
        </div>
    </div>
    @endforeach
</div>
@endsection
