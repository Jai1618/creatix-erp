@extends('admin.layout')
@section('title', 'Audit Logs')
@php $activePage = 'audit'; $pageTitle = 'Audit Logs'; @endphp
@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h2 class="font-headline text-2xl font-bold text-white">System Audit & Security Logs</h2>
        <p class="text-slate-400 text-sm mt-1">Review system edits, user sessions, and database changes logs</p>
    </div>
</div>

<div class="glass-card rounded-xl overflow-hidden">
    <div class="px-5 py-4 border-b border-white/10 bg-surface1/50 flex items-center justify-between">
        <h4 class="font-headline font-bold text-white text-sm">Security Logs Queue</h4>
        <span class="text-xs text-slate-400">Total Entries: {{ $logs->total() }}</span>
    </div>
    <table class="w-full text-left text-xs">
        <thead>
            <tr class="bg-surface1/30 border-b border-white/5">
                @foreach(['Timestamp','Administrator','Event','URL / Details','IP Address'] as $h)
                <th class="px-5 py-3 font-bold uppercase tracking-wider text-slate-400">{{ $h }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @forelse($logs as $log)
            <tr class="hover:bg-white/3">
                <td class="px-5 py-3.5 text-slate-500 font-mono">{{ $log->created_at ? $log->created_at->format('d M, h:i A') : 'N/A' }}</td>
                <td class="px-5 py-3.5 font-bold text-white">{{ $log->user?->name ?? 'System' }}</td>
                <td class="px-5 py-3.5 text-slate-300 font-semibold">
                    <span class="px-2 py-0.5 rounded-full text-[10px] bg-primary/10 text-primary border border-primary/20">
                        {{ ucfirst($log->event) }}
                    </span>
                </td>
                <td class="px-5 py-3.5 text-slate-400 leading-relaxed">{{ $log->url ?? ($log->model_type ? $log->model_type . ' #' . $log->model_id : 'System action') }}</td>
                <td class="px-5 py-3.5 text-slate-500 font-mono">{{ $log->ip_address ?? '127.0.0.1' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-5 py-8 text-center text-slate-500">No security audit logs recorded yet.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @if($logs->hasPages())
    <div class="p-4 border-t border-white/10">
        {{ $logs->links() }}
    </div>
    @endif
</div>
@endsection
