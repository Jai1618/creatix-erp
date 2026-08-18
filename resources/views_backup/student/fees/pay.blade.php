@extends('student._layout')

@section('title', 'Online Fee Payment')
@section('breadcrumb', 'Online Fee Payment')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Payment Form --}}
    <div class="lg:col-span-2 space-y-5">

        {{-- Due Amount --}}
        <div class="glass-panel rounded-2xl p-5 border border-danger-red/20 bg-danger-red/5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-on-surface-variant uppercase tracking-wider mb-1">Outstanding Balance</p>
                    <div class="text-3xl font-headline font-bold text-danger-red">₹5,000</div>
                    <p class="text-xs text-on-surface-variant mt-1">Tuition Fee – Second Half · Due: 15 Aug 2024</p>
                </div>
                <span class="material-symbols-outlined text-danger-red opacity-30" style="font-size:48px;">account_balance_wallet</span>
            </div>
        </div>

        {{-- Payment Method --}}
        <div class="glass-panel rounded-2xl p-5">
            <h2 class="text-base font-headline font-semibold text-on-surface mb-4">Select Payment Method</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-5">
                @foreach([
                    ['id'=>'upi','icon'=>'smartphone','label'=>'UPI'],
                    ['id'=>'card','icon'=>'credit_card','label'=>'Credit/Debit Card'],
                    ['id'=>'netbanking','icon'=>'account_balance','label'=>'Net Banking'],
                    ['id'=>'emi','icon'=>'calendar_month','label'=>'EMI'],
                ] as $m)
                <label class="flex flex-col items-center gap-2 p-4 rounded-xl bg-surface-container border border-surface-border hover:border-primary/40 cursor-pointer transition-all has-[:checked]:border-primary has-[:checked]:bg-primary/10 has-[:checked]:shadow-[0_0_15px_rgba(129,140,248,0.1)]">
                    <input type="radio" name="paymentMethod" value="{{ $m['id'] }}" class="sr-only" {{ $m['id'] === 'upi' ? 'checked' : '' }}>
                    <span class="material-symbols-outlined text-on-surface-variant peer-checked:text-primary" style="font-size:24px;">{{ $m['icon'] }}</span>
                    <span class="text-[10px] font-semibold text-on-surface text-center">{{ $m['label'] }}</span>
                </label>
                @endforeach
            </div>

            {{-- UPI Form --}}
            <div id="form-upi" class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-on-surface-variant uppercase tracking-wider mb-2">UPI ID</label>
                    <input type="text" placeholder="yourname@upi" class="w-full bg-surface-container border border-surface-border text-on-surface text-sm rounded-xl px-4 py-3 focus:outline-none focus:border-primary/60 placeholder:text-on-surface-variant transition-colors">
                </div>
                <div class="grid grid-cols-3 gap-3">
                    @foreach(['GPay','PhonePe','Paytm'] as $app)
                    <button class="p-3 rounded-xl bg-surface-container border border-surface-border hover:border-primary/30 text-xs font-semibold text-on-surface transition-colors">
                        {{ $app }}
                    </button>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Amount to Pay --}}
        <div class="glass-panel rounded-2xl p-5">
            <h2 class="text-base font-headline font-semibold text-on-surface mb-4">Payment Details</h2>
            <div class="space-y-3">
                @foreach([
                    ['label'=>'Tuition Fee – Second Half','val'=>'₹5,000'],
                    ['label'=>'Convenience Fee (0%)','val'=>'₹0'],
                    ['label'=>'GST (0%)','val'=>'₹0'],
                ] as $row)
                <div class="flex justify-between text-sm">
                    <span class="text-on-surface-variant">{{ $row['label'] }}</span>
                    <span class="font-semibold text-on-surface">{{ $row['val'] }}</span>
                </div>
                @endforeach
                <div class="border-t border-surface-border pt-3 flex justify-between">
                    <span class="font-headline font-bold text-on-surface">Total Payable</span>
                    <span class="font-headline font-bold text-primary text-lg">₹5,000</span>
                </div>
            </div>
        </div>

        {{-- Pay Button --}}
        <button class="w-full flex items-center justify-center gap-3 py-4 px-6 rounded-xl bg-gradient-to-r from-primary to-primary/80 text-white font-headline font-bold text-base hover:opacity-90 transition-opacity shadow-lg shadow-primary/20">
            <span class="material-symbols-outlined" style="font-size:20px;">lock</span>
            Pay Securely ₹5,000
        </button>
        <p class="text-center text-[10px] text-on-surface-variant flex items-center justify-center gap-1">
            <span class="material-symbols-outlined" style="font-size:12px;">verified_user</span>
            256-bit SSL encrypted · Secured by RazorPay
        </p>
    </div>

    {{-- Right: Order Summary + Info --}}
    <div class="space-y-5">
        <div class="glass-panel rounded-2xl p-5">
            <h3 class="text-sm font-headline font-semibold text-on-surface mb-3">Student Details</h3>
            <div class="space-y-2">
                @foreach([
                    ['label'=>'Name','val'=>'Aryan Sharma'],
                    ['label'=>'Roll No.','val'=>'EN2024001'],
                    ['label'=>'Course','val'=>'B.Tech CS – Sem 3'],
                    ['label'=>'Batch','val'=>'2024–28 · Section A'],
                ] as $d)
                <div class="flex justify-between text-xs">
                    <span class="text-on-surface-variant">{{ $d['label'] }}</span>
                    <span class="font-semibold text-on-surface">{{ $d['val'] }}</span>
                </div>
                @endforeach
            </div>
        </div>

        <div class="glass-panel rounded-2xl p-5">
            <h3 class="text-sm font-headline font-semibold text-on-surface mb-3">Accepted Payment Methods</h3>
            <div class="grid grid-cols-3 gap-2">
                @foreach(['GPay','PhonePe','Paytm','VISA','Mastercard','UPI'] as $pm)
                <div class="p-2 rounded-lg bg-surface-container border border-surface-border text-center text-[10px] font-semibold text-on-surface-variant">{{ $pm }}</div>
                @endforeach
            </div>
        </div>

        <div class="glass-panel rounded-2xl p-5">
            <h3 class="text-sm font-headline font-semibold text-on-surface mb-3">Need Help?</h3>
            <div class="space-y-2 text-xs text-on-surface-variant">
                <p>For payment issues, contact the Accounts department.</p>
                <div class="flex items-center gap-2 text-primary">
                    <span class="material-symbols-outlined" style="font-size:14px;">email</span>
                    accounts@creatix.edu
                </div>
                <div class="flex items-center gap-2 text-primary">
                    <span class="material-symbols-outlined" style="font-size:14px;">phone</span>
                    +91 20 1234 5678
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
