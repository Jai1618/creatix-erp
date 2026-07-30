@extends('admin.layout')
@section('title', 'Online Payment Tracking')
@php $activePage = 'online-payments'; $pageTitle = 'Online Payment Tracking'; @endphp
@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h2 class="font-headline text-2xl font-bold text-white">Online Payment Gateway Logs</h2>
        <p class="text-slate-400 text-sm mt-1">Track and reconcile automated Razorpay / Stripe transactions</p>
    </div>
    <button onclick="showToast('Payment gateway reconciliation complete!','success')" class="flex items-center gap-2 px-4 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all">
        <span class="material-symbols-outlined text-[16px]">sync</span>Sync Transactions
    </button>
</div>

<div class="glass-card rounded-xl overflow-hidden">
    <div class="px-5 py-4 border-b border-white/10 bg-surface1/50 flex items-center justify-between">
        <h4 class="font-headline font-bold text-white text-sm">Automated Gateway Receipts</h4>
    </div>
    <table class="w-full text-left text-xs">
        <thead>
            <tr class="bg-surface1/30 border-b border-white/5">
                @foreach(['Transaction ID','Student','Amount','Gateway','Response Status','Completed At'] as $h)
                <th class="px-5 py-3 font-bold uppercase tracking-wider text-slate-400">{{ $h }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @foreach([
                ['tx_992100812','Amit Sharma','₹15,000','Razorpay UPI','success','emerald'],
                ['tx_992100811','Priya Mehta','₹8,500','Razorpay NetBanking','success','emerald'],
                ['tx_992100810','Arjun Kapoor','₹12,000','Razorpay Cards','success','emerald'],
                ['tx_992100809','Sneha Gupta','₹6,500','Stripe Credit','failed','red']
            ] as [$tx,$name,$amount,$gateway,$status,$c])
            <tr class="hover:bg-white/3">
                <td class="px-5 py-3.5 font-mono text-indigo-400 font-bold">{{ $tx }}</td>
                <td class="px-5 py-3.5 font-bold text-white">{{ $name }}</td>
                <td class="px-5 py-3.5 text-white font-mono font-bold">{{ $amount }}</td>
                <td class="px-5 py-3.5 text-slate-400 font-mono">{{ $gateway }}</td>
                <td class="px-5 py-3.5"><span class="px-2 py-0.5 rounded-full font-bold text-[10px] bg-{{ $c }}-500/10 text-{{ $c }}-400 border border-{{ $c }}-500/20 capitalize">{{ $status }}</span></td>
                <td class="px-5 py-3.5 text-slate-500 font-mono">Today, 09:15 AM</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

