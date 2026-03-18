@extends('layout')

@section('title', 'Payment')
@section('meta_description', 'Securely start your project payment with UsmanTech.')

@section('content')
<section class="relative py-24 px-4 sm:px-6 md:px-12 overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_12%_18%,rgba(34,211,238,.2),transparent_32%),radial-gradient(circle_at_90%_12%,rgba(59,130,246,.14),transparent_36%)]"></div>
    <div class="relative max-w-6xl mx-auto text-center fade-scroll">
        <p class="inline-flex rounded-full bg-cyan-500/20 border border-cyan-300/40 px-4 py-1 text-xs uppercase tracking-[0.2em] text-cyan-100">Payment</p>
        <h1 class="mt-5 text-4xl sm:text-5xl md:text-6xl font-extrabold">Secure Project <span class="text-cyan-300">Payment</span></h1>
        <p class="text-gray-300 mt-4 max-w-3xl mx-auto text-lg">Choose package and method to create your payment order. We will confirm quickly after submission.</p>
    </div>
</section>

<section class="px-4 sm:px-6 md:px-12 pb-20">
    <div class="max-w-6xl mx-auto grid lg:grid-cols-5 gap-8 items-start">
        <div class="lg:col-span-3 fade-scroll">
            <form action="{{ route('payment.store') }}" method="POST" class="rounded-3xl border border-white/10 bg-white/5 p-6 md:p-8 space-y-5">
                @csrf

                @if($errors->any())
                    <div class="rounded-lg bg-red-500/20 border border-red-400/40 p-3 text-red-200">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm text-cyan-100 mb-1">Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-xl bg-slate-900/70 border border-slate-700 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-cyan-400">
                    </div>
                    <div>
                        <label class="block text-sm text-cyan-100 mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-xl bg-slate-900/70 border border-slate-700 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-cyan-400">
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm text-cyan-100 mb-1">Phone (optional)</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" class="w-full rounded-xl bg-slate-900/70 border border-slate-700 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-cyan-400">
                    </div>
                    <div>
                        <label class="block text-sm text-cyan-100 mb-1">Package</label>
                        <select id="packageField" name="package" required class="w-full rounded-xl bg-slate-900/70 border border-slate-700 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-cyan-400">
                            <option value="">Choose package</option>
                            @foreach($packages as $key => $package)
                                <option value="{{ $key }}" data-name="{{ $package['name'] }}" data-amount="{{ $package['amount'] }}" {{ old('package') === $key ? 'selected' : '' }}>
                                    {{ $package['name'] }} - {{ $currency }} {{ number_format($package['amount']) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm text-cyan-100 mb-2">Payment Method</label>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-sm">
                        @foreach(['jazzcash' => 'JazzCash', 'easypaisa' => 'EasyPaisa', 'stripe' => 'Stripe', 'paypal' => 'PayPal'] as $key => $label)
                            <label class="rounded-xl border border-slate-600 px-3 py-3 cursor-pointer bg-slate-900/40 hover:border-cyan-300/50 transition">
                                <input type="radio" name="payment_method" value="{{ $key }}" {{ old('payment_method') === $key ? 'checked' : '' }} required>
                                <span class="ml-1">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <button type="submit" class="w-full rounded-full bg-cyan-400 text-slate-900 py-4 font-bold hover:bg-cyan-300 transition">
                    Proceed to Payment
                </button>
            </form>
        </div>

        <aside class="lg:col-span-2 fade-scroll space-y-5">
            <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                <p class="text-xs uppercase tracking-[0.2em] text-cyan-200">Order Summary</p>
                <h2 id="summaryName" class="text-2xl font-bold mt-3">Select a package</h2>
                <p id="summaryAmount" class="text-cyan-100 mt-2">{{ $currency }} 0</p>
                <p class="text-slate-300 text-sm mt-4">After creating the order, share your transaction proof on contact or WhatsApp for quick confirmation.</p>
            </div>
            <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                <h3 class="text-xl font-bold">Payment Support</h3>
                <p class="text-slate-300 text-sm mt-3">Need help choosing package or method? Contact us directly before payment.</p>
                <a href="{{ route('contact') }}" class="inline-flex mt-4 rounded-full border border-cyan-300 px-5 py-2 text-cyan-100 font-semibold hover:bg-cyan-300 hover:text-slate-900 transition">Talk to Support</a>
            </div>
        </aside>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const packageField = document.getElementById('packageField');
    const summaryName = document.getElementById('summaryName');
    const summaryAmount = document.getElementById('summaryAmount');

    const refreshSummary = () => {
        if (!packageField || !summaryName || !summaryAmount) return;
        const selected = packageField.options[packageField.selectedIndex];
        const pkgName = selected?.dataset?.name;
        const amount = Number(selected?.dataset?.amount || 0);

        if (!pkgName) {
            summaryName.textContent = 'Select a package';
            summaryAmount.textContent = '{{ $currency }} 0';
            return;
        }

        summaryName.textContent = pkgName;
        summaryAmount.textContent = '{{ $currency }} ' + amount.toLocaleString();
    };

    if (packageField) {
        packageField.addEventListener('change', refreshSummary);
        refreshSummary();
    }
});
</script>
@endsection
