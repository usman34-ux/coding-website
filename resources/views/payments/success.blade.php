@extends('layout')

@section('title', 'Payment Created')
@section('content')
<section class="relative py-24 px-4 sm:px-6 md:px-12 overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_12%_18%,rgba(34,211,238,.18),transparent_34%),radial-gradient(circle_at_88%_15%,rgba(59,130,246,.14),transparent_36%)]"></div>
    <div class="relative max-w-4xl mx-auto">
        <div class="rounded-3xl border border-white/10 bg-white/5 p-6 md:p-8 fade-scroll">
            <div class="text-center">
                <p class="inline-flex rounded-full bg-emerald-500/20 border border-emerald-300/40 px-4 py-1 text-xs uppercase tracking-[0.2em] text-emerald-200">Order Created</p>
                <h1 class="text-4xl md:text-5xl font-extrabold mt-5">Payment Order Submitted Successfully</h1>
                <p class="text-gray-300 mt-4">Your payment request has been saved. Please share transaction proof so we can verify and start your project quickly.</p>
            </div>

            <div class="mt-8 grid md:grid-cols-2 gap-4">
                <div class="rounded-2xl bg-slate-900/70 border border-slate-700 p-5">
                    <p class="text-xs uppercase text-cyan-200 tracking-[0.2em]">Order ID</p>
                    <p class="text-xl font-bold mt-2">#{{ $order->id }}</p>
                </div>
                <div class="rounded-2xl bg-slate-900/70 border border-slate-700 p-5">
                    <p class="text-xs uppercase text-cyan-200 tracking-[0.2em]">Reference</p>
                    <p class="text-xl font-bold mt-2 break-all">{{ $order->gateway_reference }}</p>
                </div>
                <div class="rounded-2xl bg-slate-900/70 border border-slate-700 p-5">
                    <p class="text-xs uppercase text-cyan-200 tracking-[0.2em]">Package</p>
                    <p class="text-lg font-semibold mt-2">{{ $order->package_name }}</p>
                </div>
                <div class="rounded-2xl bg-slate-900/70 border border-slate-700 p-5">
                    <p class="text-xs uppercase text-cyan-200 tracking-[0.2em]">Amount</p>
                    <p class="text-lg font-semibold mt-2">{{ $order->currency }} {{ number_format($order->amount, 2) }}</p>
                </div>
                <div class="rounded-2xl bg-slate-900/70 border border-slate-700 p-5 md:col-span-2">
                    <p class="text-xs uppercase text-cyan-200 tracking-[0.2em]">Status</p>
                    <p class="text-lg font-semibold mt-2">{{ ucfirst($order->status) }}</p>
                </div>
            </div>

            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="{{ route('contact') }}" class="rounded-full bg-cyan-400 px-6 py-3 font-semibold text-slate-900 hover:bg-cyan-300 transition">Send Payment Proof</a>
                <a href="{{ route('payment.create') }}" class="rounded-full border border-cyan-300 px-6 py-3 font-semibold text-cyan-100 hover:bg-cyan-300 hover:text-slate-900 transition">Create Another Order</a>
                <a href="{{ route('home') }}" class="rounded-full border border-slate-600 px-6 py-3 font-semibold hover:border-slate-400 transition">Back Home</a>
            </div>
        </div>
    </div>
</section>
@endsection
