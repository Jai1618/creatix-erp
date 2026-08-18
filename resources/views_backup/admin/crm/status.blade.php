@extends('admin.layout')
@section('title', 'Admission Status')
@php $activePage = 'admission-status'; $pageTitle = 'Admission Status'; @endphp
@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h2 class="font-headline text-2xl font-bold text-white">Admission Status Pipeline</h2>
        <p class="text-slate-400 text-sm mt-1">Track prospective student leads through stages</p>
    </div>
    <button onclick="window.location='{{ route('admin.crm.leads') }}'" class="flex items-center gap-2 px-4 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all">
        <span class="material-symbols-outlined text-[16px]">hub</span>View All Leads
    </button>
</div>

{{-- Pipeline Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-6 gap-4 mb-8">
    @foreach([
        ['New Enquiry', $stats['total'] ?? 0, 'fiber_new', 'indigo'],
        ['Contacted', count($groupedLeads['contacted'] ?? []), 'schedule', 'cyan'],
        ['Interested', $stats['interested'] ?? 0, 'thumb_up', 'amber'],
        ['Not Interested', count($groupedLeads['not_interested'] ?? []), 'thumb_down', 'slate'],
        ['Converted', $stats['converted'] ?? 0, 'check_circle', 'emerald'],
        ['Lost', $stats['lost'] ?? 0, 'cancel', 'red']
    ] as [$l, $v, $i, $c])
    <div class="glass-card rounded-xl p-4 text-center">
        <div class="w-10 h-10 bg-{{ $c }}-500/10 rounded-xl flex items-center justify-center mx-auto mb-2">
            <span class="material-symbols-outlined text-{{ $c }}-400">{{ $i }}</span>
        </div>
        <h3 class="font-headline text-2xl font-bold text-white">{{ $v }}</h3>
        <p class="text-[11px] text-slate-400 font-semibold mt-1 uppercase tracking-wider">{{ $l }}</p>
    </div>
    @endforeach
</div>

{{-- Kanban Columns --}}
<div class="grid grid-cols-1 md:grid-cols-3 xl:grid-cols-6 gap-4">
    @foreach(['new' => 'New', 'contacted' => 'Contacted', 'interested' => 'Interested', 'not_interested' => 'Not Interested', 'converted' => 'Converted', 'lost' => 'Lost'] as $statusKey => $statusLabel)
    @php
        $leadsInStage = $groupedLeads[$statusKey] ?? collect();
        $sc = match($statusKey) {
            'new' => 'indigo',
            'contacted' => 'cyan',
            'interested' => 'amber',
            'converted' => 'emerald',
            'lost', 'not_interested' => 'red',
            default => 'slate'
        };
    @endphp
    <div class="bg-surface1/40 border border-white/5 rounded-xl p-3 flex flex-col min-h-[400px]">
        <div class="flex items-center justify-between pb-3 border-b border-white/5 mb-3">
            <span class="text-xs font-bold text-white uppercase tracking-wider">{{ $statusLabel }}</span>
            <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-{{ $sc }}-500/20 text-{{ $sc }}-400">{{ count($leadsInStage) }}</span>
        </div>
        <div class="space-y-3 flex-1 overflow-y-auto max-h-[600px] pr-1">
            @forelse($leadsInStage as $lead)
            <div class="glass-card rounded-lg p-3 hover:border-white/20 transition-all text-left">
                <p class="text-xs font-bold text-white">{{ $lead->name }}</p>
                <p class="text-[10px] text-slate-400 mt-1">📞 {{ $lead->phone }}</p>
                @if($lead->course)
                <span class="inline-block mt-2 px-2 py-0.5 bg-surface2 text-[9px] text-slate-300 rounded">
                    {{ $lead->course->name }}
                </span>
                @endif
                <div class="mt-3 pt-2 border-t border-white/5 flex items-center justify-between text-[10px] text-slate-500">
                    <span>{{ $lead->created_at->diffForHumans() }}</span>
                    <form method="POST" action="{{ route('admin.crm.leads.update', $lead->id) }}">
                        @csrf
                        @method('PUT')
                        <select name="status" onchange="this.form.submit()" class="bg-surface1 border border-white/10 text-[9px] text-slate-300 rounded px-1 py-0.5">
                            @foreach(['new', 'contacted', 'interested', 'not_interested', 'converted', 'lost'] as $st)
                                <option value="{{ $st }}" {{ $lead->status === $st ? 'selected' : '' }}>Move to {{ ucfirst($st) }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>
            </div>
            @empty
            <p class="text-[11px] text-slate-600 text-center py-6">No leads in this stage.</p>
            @endforelse
        </div>
    </div>
    @endforeach
</div>
@endsection
