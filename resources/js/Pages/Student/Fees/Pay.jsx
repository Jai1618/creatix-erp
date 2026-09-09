import React, { useState } from 'react';
import StudentLayout from '@/Layouts/StudentLayout';
import { Link, usePage } from '@inertiajs/react';

export default function Pay() {
    const { auth } = usePage().props;
    const userName = auth?.user?.name || 'Rahul Sharma';

    const [paymentMethod, setPaymentMethod] = useState('upi');
    const [couponCode, setCouponCode] = useState('');
    const [discount, setDiscount] = useState(0);
    const [couponApplied, setCouponApplied] = useState(false);
    const [isProcessing, setIsProcessing] = useState(false);
    const [paymentSuccess, setPaymentSuccess] = useState(false);

    const baseAmount = 15000;
    const totalPayable = baseAmount - discount;

    const handleApplyCoupon = (e) => {
        e.preventDefault();
        if (couponCode.toUpperCase() === 'CREATIX10') {
            setDiscount(1500);
            setCouponApplied(true);
        } else {
            alert('Invalid coupon code. Try "CREATIX10" for scholarship discount.');
        }
    };

    const handleProceedPayment = (e) => {
        e.preventDefault();
        setIsProcessing(true);
        setTimeout(() => {
            setIsProcessing(false);
            setPaymentSuccess(true);
        }, 1500);
    };

    return (
        <StudentLayout activePage="fees.pay" pageTitle="Pay Installment Fees Online">
            <div className="space-y-8 pb-8 max-w-5xl mx-auto w-full">
                {/* Header */}
                <div className="p-6 sm:p-7 rounded-2xl bg-gradient-to-r from-[#0F172A] via-[#1E293B] to-[#0F172A] border border-slate-700/80 shadow-lg flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <div className="flex items-center gap-2 mb-1.5">
                            <span className="text-emerald-400 text-xs font-bold uppercase tracking-wider font-mono">SECURE PAYMENT GATEWAY</span>
                            <span className="text-slate-600 text-xs">•</span>
                            <span className="text-slate-300 text-xs">256-Bit SSL Encrypted</span>
                        </div>
                        <h2 className="text-2xl sm:text-3xl font-headline font-black text-white tracking-tight">Tuition Fee Checkout</h2>
                        <p className="text-slate-300 text-xs sm:text-sm mt-1">Instant electronic receipt and automated ERP account clearance.</p>
                    </div>

                    <Link 
                        href="/student/fees" 
                        className="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-bold text-xs border border-slate-700 flex items-center gap-2 transition-all shrink-0"
                    >
                        <span className="material-symbols-outlined text-[18px]">arrow_back</span>
                        Back to Overview
                    </Link>
                </div>

                {paymentSuccess ? (
                    <div className="bg-[#0F172A] border border-emerald-500/50 rounded-3xl p-8 sm:p-12 shadow-2xl text-center space-y-6 animate-in zoom-in-95 duration-200">
                        <div className="w-20 h-20 rounded-full bg-emerald-500/20 text-emerald-400 border-2 border-emerald-500/40 flex items-center justify-center mx-auto shadow-xl shadow-emerald-500/20">
                            <span className="material-symbols-outlined text-4xl">verified</span>
                        </div>
                        <div className="space-y-2">
                            <h3 className="text-2xl sm:text-3xl font-headline font-black text-white">Payment Successful!</h3>
                            <p className="text-slate-300 text-sm max-w-md mx-auto">
                                Transaction of <strong className="text-emerald-400">₹{totalPayable.toLocaleString()}</strong> has been completed. Your installment status is now cleared.
                            </p>
                        </div>

                        <div className="p-5 rounded-2xl bg-slate-800/80 border border-slate-700 max-w-md mx-auto text-xs text-left space-y-2 font-mono">
                            <div className="flex justify-between text-slate-400">
                                <span>Receipt Reference:</span>
                                <span className="text-indigo-400 font-bold">REC-2026-091</span>
                            </div>
                            <div className="flex justify-between text-slate-400">
                                <span>Transaction ID:</span>
                                <span className="text-white font-semibold">TXN_UPI_9901847120</span>
                            </div>
                            <div className="flex justify-between text-slate-400">
                                <span>Payer:</span>
                                <span className="text-white font-semibold">{userName} (EN2024001)</span>
                            </div>
                            <div className="flex justify-between text-slate-400">
                                <span>Timestamp:</span>
                                <span className="text-white font-semibold">{new Date().toLocaleString()}</span>
                            </div>
                        </div>

                        <div className="flex flex-wrap justify-center gap-3 pt-4">
                            <Link 
                                href="/student/fees/history" 
                                className="px-6 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs shadow-lg shadow-indigo-600/30 transition-all flex items-center gap-1.5"
                            >
                                <span className="material-symbols-outlined text-[18px]">receipt</span>
                                View Invoices & Receipts
                            </Link>
                            <Link 
                                href="/student/fees" 
                                className="px-6 py-3 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-bold"
                            >
                                Return to Fee Status
                            </Link>
                        </div>
                    </div>
                ) : (
                    <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        {/* Left 2 Cols: Payment Methods */}
                        <div className="lg:col-span-2 space-y-6">
                            <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl p-6 sm:p-7 shadow-lg space-y-6">
                                <div className="border-b border-slate-800 pb-4">
                                    <h3 className="font-headline font-bold text-white text-base">Select Payment Method</h3>
                                    <p className="text-xs text-slate-400 mt-0.5">All major digital payment modes are supported without additional surcharge.</p>
                                </div>

                                <div className="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                    {[
                                        { id: 'upi', label: 'UPI / QR Code', icon: 'qr_code_scanner', sub: 'GPay, PhonePe, Paytm' },
                                        { id: 'card', label: 'Debit / Credit Card', icon: 'credit_card', sub: 'Visa, MasterCard, RuPay' },
                                        { id: 'netbanking', label: 'Net Banking', icon: 'account_balance', sub: 'All Indian Banks' },
                                    ].map(method => (
                                        <button
                                            key={method.id}
                                            type="button"
                                            onClick={() => setPaymentMethod(method.id)}
                                            className={`p-4 rounded-xl border text-left transition-all flex flex-col justify-between gap-2 ${
                                                paymentMethod === method.id
                                                    ? 'bg-indigo-500/15 border-indigo-500 text-white shadow-lg shadow-indigo-500/15'
                                                    : 'bg-slate-800/60 border-slate-700 text-slate-300 hover:border-slate-600'
                                            }`}
                                        >
                                            <span className={`material-symbols-outlined text-[24px] ${paymentMethod === method.id ? 'text-indigo-400' : 'text-slate-400'}`}>
                                                {method.icon}
                                            </span>
                                            <div>
                                                <div className="text-xs font-bold text-white">{method.label}</div>
                                                <div className="text-[10px] text-slate-400 mt-0.5">{method.sub}</div>
                                            </div>
                                        </button>
                                    ))}
                                </div>

                                {/* Payment Method Details */}
                                {paymentMethod === 'upi' && (
                                    <div className="p-6 rounded-2xl bg-slate-800/40 border border-slate-700/80 space-y-4">
                                        <div className="flex flex-col sm:flex-row items-center gap-6">
                                            <div className="w-36 h-36 bg-white p-2 rounded-2xl flex flex-col items-center justify-center shrink-0 shadow-lg">
                                                <div className="w-full h-full border-2 border-dashed border-slate-800 flex flex-col items-center justify-center p-2 text-center text-slate-900 font-mono">
                                                    <span className="material-symbols-outlined text-indigo-600 text-4xl">qr_code_2</span>
                                                    <span className="text-[9px] font-bold mt-1">SCAN VIA ANY UPI APP</span>
                                                </div>
                                            </div>
                                            <div className="space-y-2 text-center sm:text-left flex-1">
                                                <h4 className="font-bold text-white text-sm">Instant UPI Dynamic QR</h4>
                                                <p className="text-xs text-slate-300">Scan using Google Pay, PhonePe, Paytm or BHIM to pay instantly.</p>
                                                <div className="pt-2">
                                                    <label className="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Or enter VPA / UPI ID</label>
                                                    <input 
                                                        type="text" 
                                                        placeholder="username@okhdfcbank" 
                                                        className="w-full bg-slate-800 border border-slate-700 focus:border-indigo-500 rounded-xl px-4 py-2 text-xs text-white outline-none font-mono"
                                                    />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                )}

                                {paymentMethod === 'card' && (
                                    <div className="p-6 rounded-2xl bg-slate-800/40 border border-slate-700/80 space-y-4">
                                        <div>
                                            <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Card Number</label>
                                            <input 
                                                type="text" 
                                                placeholder="4532 •••• •••• 8891" 
                                                className="w-full bg-slate-800 border border-slate-700 focus:border-indigo-500 rounded-xl px-4 py-2.5 text-sm text-white font-mono outline-none"
                                            />
                                        </div>
                                        <div className="grid grid-cols-2 gap-4">
                                            <div>
                                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Expiry Date</label>
                                                <input 
                                                    type="text" 
                                                    placeholder="MM / YY" 
                                                    className="w-full bg-slate-800 border border-slate-700 focus:border-indigo-500 rounded-xl px-4 py-2.5 text-sm text-white font-mono outline-none"
                                                />
                                            </div>
                                            <div>
                                                <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">CVV / CVC</label>
                                                <input 
                                                    type="password" 
                                                    placeholder="•••" 
                                                    maxLength="4"
                                                    className="w-full bg-slate-800 border border-slate-700 focus:border-indigo-500 rounded-xl px-4 py-2.5 text-sm text-white font-mono outline-none"
                                                />
                                            </div>
                                        </div>
                                    </div>
                                )}

                                {paymentMethod === 'netbanking' && (
                                    <div className="p-6 rounded-2xl bg-slate-800/40 border border-slate-700/80 space-y-4">
                                        <label className="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Select Your Bank</label>
                                        <select className="w-full bg-slate-800 border border-slate-700 focus:border-indigo-500 rounded-xl px-4 py-2.5 text-sm text-white outline-none">
                                            <option>HDFC Bank</option>
                                            <option>State Bank of India (SBI)</option>
                                            <option>ICICI Bank</option>
                                            <option>Axis Bank</option>
                                            <option>Kotak Mahindra Bank</option>
                                            <option>Punjab National Bank</option>
                                        </select>
                                    </div>
                                )}
                            </div>
                        </div>

                        {/* Right 1 Col: Summary & Checkout Button */}
                        <div className="space-y-6">
                            <div className="bg-[#0F172A] border border-slate-700/80 rounded-2xl p-6 shadow-lg space-y-5">
                                <h3 className="font-headline font-bold text-white text-base border-b border-slate-800 pb-3">Order Summary</h3>

                                <div className="space-y-3 text-xs">
                                    <div className="flex justify-between text-slate-300">
                                        <span>Installment #3 (Final Term)</span>
                                        <span className="font-bold text-white">₹{baseAmount.toLocaleString()}</span>
                                    </div>
                                    <div className="flex justify-between text-slate-400">
                                        <span>Convenience & Gateway Fee</span>
                                        <span className="text-emerald-400 font-bold">FREE (₹0)</span>
                                    </div>
                                    {discount > 0 && (
                                        <div className="flex justify-between text-emerald-400 font-bold">
                                            <span>Scholarship Discount (CREATIX10)</span>
                                            <span>- ₹{discount.toLocaleString()}</span>
                                        </div>
                                    )}
                                </div>

                                {/* Coupon input */}
                                <form onSubmit={handleApplyCoupon} className="pt-2 border-t border-slate-800">
                                    <div className="flex gap-2">
                                        <input 
                                            type="text" 
                                            placeholder="Promo / Voucher Code" 
                                            value={couponCode}
                                            onChange={(e) => setCouponCode(e.target.value)}
                                            className="flex-1 bg-slate-800 border border-slate-700 focus:border-indigo-500 rounded-xl px-3 py-2 text-xs text-white uppercase font-mono outline-none"
                                        />
                                        <button 
                                            type="submit"
                                            className="px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-indigo-400 font-bold text-xs border border-slate-700"
                                        >
                                            Apply
                                        </button>
                                    </div>
                                    {couponApplied && (
                                        <span className="text-[10px] text-emerald-400 font-bold mt-1 block">✓ 10% Discount applied!</span>
                                    )}
                                </form>

                                <div className="border-t border-slate-800 pt-4 flex justify-between items-baseline">
                                    <span className="text-xs uppercase font-bold text-slate-400">Total Payable</span>
                                    <span className="text-2xl font-headline font-black text-emerald-400">₹{totalPayable.toLocaleString()}</span>
                                </div>

                                <button
                                    onClick={handleProceedPayment}
                                    disabled={isProcessing}
                                    className="w-full py-3.5 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-sm shadow-lg shadow-emerald-600/30 transition-all flex items-center justify-center gap-2 disabled:opacity-50"
                                >
                                    {isProcessing ? (
                                        <>
                                            <span className="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></span>
                                            Processing Payment...
                                        </>
                                    ) : (
                                        <>
                                            <span className="material-symbols-outlined text-[18px]">lock</span>
                                            Pay ₹{totalPayable.toLocaleString()} Securely
                                        </>
                                    )}
                                </button>
                            </div>
                        </div>
                    </div>
                )}
            </div>
        </StudentLayout>
    );
}
