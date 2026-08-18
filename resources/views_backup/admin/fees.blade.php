@extends('admin.layout')
@section('title', 'Fee Collection')
@php $activePage = 'fees'; $pageTitle = 'Fee Collection'; @endphp
@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
    <div><h2 class="font-headline text-2xl font-bold text-white">Fee Collection</h2>
    <p class="text-slate-400 text-sm mt-1">Collect fees and manage payment records</p></div>
    <div class="flex gap-3">
        <button onclick="document.getElementById('collectFeeModal').classList.remove('hidden')"
            class="flex items-center gap-2 px-4 py-2 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 shadow-lg shadow-indigo-500/20 transition-all">
            <span class="material-symbols-outlined text-[16px]">payments</span>Collect Fee
        </button>
        <button class="flex items-center gap-2 px-4 py-2 bg-surface1 border border-white/10 text-slate-300 text-sm font-semibold rounded-lg hover:bg-white/5 transition-all">
            <span class="material-symbols-outlined text-[16px]">download</span>Export
        </button>
    </div>
</div>

{{-- Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    @foreach([
        ['Today Collected','₹48,500','today','emerald'],
        ['Monthly Revenue','₹4.82L','account_balance','indigo'],
        ['Pending Dues','₹1.23L','pending_actions','amber'],
        ['Overdue','24','warning','red']
    ] as [$l,$v,$i,$c])
    <div class="glass-card rounded-xl p-5">
        <div class="flex items-center justify-between">
            <div><p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">{{ $l }}</p><h3 class="font-headline text-2xl font-bold text-white mt-1.5">{{ $v }}</h3></div>
            <div class="p-2.5 bg-{{ $c }}-500/10 rounded-xl"><span class="material-symbols-outlined text-{{ $c }}-400 text-[22px]">{{ $i }}</span></div>
        </div>
    </div>
    @endforeach
</div>

{{-- Recent Payments Table --}}
<div class="glass-card rounded-xl overflow-hidden">
    <div class="px-5 py-4 border-b border-white/10 bg-surface1/50 flex flex-wrap gap-3">
        <h4 class="font-headline font-bold text-white flex-1">Recent Transactions</h4>
        <div class="relative"><span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[16px]">search</span>
            <input type="text" placeholder="Search..." class="bg-surface1 border border-white/10 rounded-lg pl-9 pr-3 py-2 text-sm text-white placeholder-slate-600 focus:ring-1 focus:ring-primary/50"></div>
        <select class="bg-surface1 border border-white/10 text-sm text-slate-300 rounded-lg px-3 py-2"><option>All Methods</option><option>Cash</option><option>Online</option><option>UPI</option></select>
        <input type="date" class="bg-surface1 border border-white/10 text-sm text-slate-300 rounded-lg px-3 py-2">
    </div>
    <table class="w-full text-left">
        <thead><tr class="bg-surface1/30 border-b border-white/5">
            @foreach(['Receipt #','Student','Course','Amount','Method','Date','Status','Actions'] as $h)
            <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider text-slate-400 {{ $h==='Actions' ? 'text-right':'' }}">{{ $h }}</th>
            @endforeach
        </tr></thead>
        <tbody class="divide-y divide-white/5">
            @foreach([
                ['CX-88219','Amit Sharma','Full Stack Dev','₹15,000','Cash','Today, 10:30','paid'],
                ['CX-88218','Priya Mehta','Python','₹8,500','UPI','Today, 09:15','paid'],
                ['CX-88217','Arjun Kapoor','Data Science','₹12,000','Online','Yesterday','paid'],
                ['CX-88216','Sneha Gupta','UI/UX','₹6,500','Cash','Yesterday','partial'],
                ['CX-88215','Rahul Verma','Full Stack Dev','₹15,000','UPI','22 Jul','pending'],
            ] as [$ref,$name,$course,$amount,$method,$date,$status])
            @php $sc = match($status) { 'paid'=>'emerald','partial'=>'amber','pending'=>'red',default=>'slate' }; @endphp
            <tr class="hover:bg-white/3 transition-colors">
                <td class="px-5 py-4 font-mono text-xs text-indigo-400">{{ $ref }}</td>
                <td class="px-5 py-4"><div class="flex items-center gap-2"><div class="w-7 h-7 rounded-full bg-indigo-500/20 flex items-center justify-center text-xs font-bold text-indigo-400">{{ strtoupper(substr($name,0,1)) }}</div><span class="text-sm font-bold text-white">{{ $name }}</span></div></td>
                <td class="px-5 py-4 text-sm text-slate-400">{{ $course }}</td>
                <td class="px-5 py-4 text-sm font-bold text-white">{{ $amount }}</td>
                <td class="px-5 py-4"><span class="px-2 py-0.5 bg-surface1 text-xs text-slate-400 rounded font-medium">{{ $method }}</span></td>
                <td class="px-5 py-4 text-xs text-slate-500">{{ $date }}</td>
                <td class="px-5 py-4"><span class="px-2.5 py-1 text-xs font-bold rounded-full bg-{{ $sc }}-500/10 text-{{ $sc }}-400 border border-{{ $sc }}-500/20 capitalize">{{ $status }}</span></td>
                <td class="px-5 py-4 text-right">
                    <div class="flex items-center justify-end gap-1">
                        <button onclick="openReceiptModal('{{ $ref }}')" class="p-1.5 text-slate-400 hover:text-white hover:bg-white/5 rounded-lg transition-all" title="View Receipt"><span class="material-symbols-outlined text-[16px]">receipt_long</span></button>
                        @if($status === 'pending')<button onclick="openEditFeeModal('{{ $name }}')" class="p-1.5 text-amber-400 hover:bg-amber-500/10 rounded-lg transition-all"><span class="material-symbols-outlined text-[16px]">edit</span></button>@endif
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- COLLECT FEE MODAL --}}
<div id="collectFeeModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0" onclick="document.getElementById('collectFeeModal').classList.add('hidden')"></div>
    <div class="relative w-full max-w-lg bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
        <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-emerald-500/10 rounded-lg flex items-center justify-center"><span class="material-symbols-outlined text-emerald-400 text-[20px]">payments</span></div>
                <div><h3 class="font-headline font-bold text-white text-base">Collect Fee Payment</h3><p class="text-xs text-slate-500">Record a new fee payment</p></div>
            </div>
            <button onclick="document.getElementById('collectFeeModal').classList.add('hidden')" class="text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-white/5 transition-all"><span class="material-symbols-outlined">close</span></button>
        </div>
        <div class="px-6 py-5 space-y-4">
            <div><label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Student *</label>
                <div class="relative"><span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[16px]">search</span>
                    <input type="text" placeholder="Search student by name or ID..." class="w-full bg-surface1 border border-white/10 rounded-lg pl-9 pr-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50 transition-all placeholder-slate-600"></div></div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Fee Type *</label>
                    <select class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50 transition-all"><option>Tuition Fee</option><option>Exam Fee</option><option>Lab Fee</option><option>Certificate Fee</option></select></div>
                <div><label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Amount (₹) *</label>
                    <input type="number" placeholder="15000" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50 transition-all placeholder-slate-600"></div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Payment Method *</label>
                    <select class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50 transition-all"><option>Cash</option><option>UPI</option><option>Online Transfer</option><option>Cheque</option><option>Card</option></select></div>
                <div><label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Payment Date</label>
                    <input type="date" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50 transition-all"></div>
            </div>
            <div><label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Transaction / Reference #</label>
                <input type="text" placeholder="UTR / transaction ID" class="w-full bg-surface1 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:ring-1 focus:ring-primary/50 transition-all placeholder-slate-600"></div>
            <div class="p-3 bg-emerald-500/5 border border-emerald-500/20 rounded-xl">
                <div class="flex justify-between text-sm"><span class="text-slate-400">Total Due:</span><span class="font-bold text-white">₹15,000</span></div>
                <div class="flex justify-between text-sm mt-1"><span class="text-slate-400">Paying Now:</span><span class="font-bold text-emerald-400">₹15,000</span></div>
                <div class="flex justify-between text-sm mt-1"><span class="text-slate-400">Balance:</span><span class="font-bold text-emerald-400">₹0</span></div>
            </div>
        </div>
        <div class="flex justify-between px-6 py-4 border-t border-white/10">
            <button onclick="document.getElementById('collectFeeModal').classList.add('hidden')" class="px-4 py-2 text-sm font-semibold text-slate-400 hover:text-white hover:bg-white/5 rounded-lg transition-all">Cancel</button>
            <button onclick="showToast('Payment recorded! Receipt generated.','success'); document.getElementById('collectFeeModal').classList.add('hidden')" class="px-5 py-2 bg-emerald-500 text-white text-sm font-bold rounded-lg hover:bg-emerald-600 shadow-lg shadow-emerald-500/20 transition-all flex items-center gap-2"><span class="material-symbols-outlined text-[16px]">check_circle</span>Collect & Receipt</button>
        </div>
    </div>
</div>

{{-- VIEW RECEIPT MODAL --}}
<div id="receiptModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0" onclick="document.getElementById('receiptModal').classList.add('hidden')"></div>
    <div class="relative w-full max-w-md bg-surface2 border border-white/10 rounded-2xl shadow-2xl z-10 animate-slide-up">
        <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
            <h3 class="font-headline font-bold text-white">Receipt – <span id="receiptRef"></span></h3>
            <button onclick="document.getElementById('receiptModal').classList.add('hidden')" class="text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-white/5 transition-all"><span class="material-symbols-outlined">close</span></button>
        </div>
        <div class="p-6">
            <div class="text-center mb-5"><div class="w-14 h-14 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-3"><span class="material-symbols-outlined text-primary text-3xl">receipt_long</span></div>
            <h4 class="font-headline font-bold text-white text-lg">Creatix Institute ERP</h4><p class="text-xs text-slate-500">Official Fee Receipt</p></div>
            <div class="space-y-2 bg-surface1 rounded-xl p-4 border border-white/5">
                @foreach([['Receipt #','CX-88219'],['Student','Amit Sharma'],['Course','Full Stack Dev'],['Amount','₹15,000'],['Method','Cash'],['Date','19 Jul 2024'],['Status','PAID']] as [$l,$v])
                <div class="flex justify-between py-1.5 border-b border-white/5 last:border-0 last:pb-0">
                    <span class="text-xs text-slate-400">{{ $l }}</span>
                    <span class="text-xs font-bold text-white">{{ $v }}</span>
                </div>
                @endforeach
            </div>
            <div class="flex gap-3 mt-4">
                <button onclick="showToast('Receipt printed!','success')" class="flex-1 py-2.5 bg-surface1 border border-white/10 text-slate-300 text-sm font-semibold rounded-lg hover:bg-white/5 transition-all flex items-center justify-center gap-2"><span class="material-symbols-outlined text-[16px]">print</span>Print</button>
                <button onclick="showToast('Receipt downloaded!','success')" class="flex-1 py-2.5 bg-primary text-white text-sm font-bold rounded-lg hover:bg-indigo-500 transition-all flex items-center justify-center gap-2"><span class="material-symbols-outlined text-[16px]">download</span>Download PDF</button>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
function openReceiptModal(ref){document.getElementById('receiptRef').textContent=ref;document.getElementById('receiptModal').classList.remove('hidden');}
function openEditFeeModal(n){showToast('Edit fee for '+n,'info');}
</script>
@endsection