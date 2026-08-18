@extends('admin.layout')
@section('title', 'Receipts & Invoices')
@php $activePage = 'receipts'; $pageTitle = 'Receipts & Invoices'; @endphp
@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h2 class="font-headline text-2xl font-bold text-white">Receipts & Invoices History</h2>
        <p class="text-slate-400 text-sm mt-1">Access, download, and email billing receipts for students</p>
    </div>
</div>

<div class="glass-card rounded-xl overflow-hidden">
    <div class="px-5 py-4 border-b border-white/10 bg-surface1/50 flex items-center justify-between">
        <h4 class="font-headline font-bold text-white text-sm">Issued Invoices & Payments Log</h4>
    </div>
    <table class="w-full text-left text-xs">
        <thead>
            <tr class="bg-surface1/30 border-b border-white/5">
                @foreach(['Receipt #','Student Name','Course','Paid Amount','Mode','Issued On','Action'] as $h)
                <th class="px-5 py-3 font-bold uppercase tracking-wider text-slate-400">{{ $h }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-white/5">
            @foreach([
                ['CX-88219','Amit Sharma','Full Stack Dev','₹15,000','Cash','Today'],
                ['CX-88218','Priya Mehta','Python Programming','₹8,500','UPI','Today'],
                ['CX-88217','Arjun Kapoor','Data Science Pro','₹12,000','Online Transfer','Yesterday'],
                ['CX-88216','Sneha Gupta','UI/UX Design','₹6,500','Cash','Yesterday']
            ] as [$ref,$name,$course,$amount,$method,$date])
            <tr class="hover:bg-white/3">
                <td class="px-5 py-3.5 font-mono text-indigo-400 font-bold">{{ $ref }}</td>
                <td class="px-5 py-3.5 font-bold text-white">{{ $name }}</td>
                <td class="px-5 py-3.5 text-slate-400">{{ $course }}</td>
                <td class="px-5 py-3.5 text-white font-mono font-bold">{{ $amount }}</td>
                <td class="px-5 py-3.5 text-slate-400 font-mono">{{ $method }}</td>
                <td class="px-5 py-3.5 text-slate-500 font-mono">{{ $date }}</td>
                <td class="px-5 py-3.5">
                    <div class="flex gap-2">
                        <button onclick="showToast('Downloading invoice...','success')" class="text-xs text-primary hover:underline font-bold">Download</button>
                        <button onclick="showToast('Invoice sent to parent email!','success')" class="text-xs text-slate-400 hover:text-white font-semibold">Email PDF</button>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
